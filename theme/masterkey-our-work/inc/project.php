<?php
/**
 * Données d'un projet : champs saisis dans WordPress, sinon textes préparés (inc/data.php), sinon anciens champs.
 */

defined('ABSPATH') || exit;

function mkow_data() {
    static $data = null;
    if ($data === null) $data = require MKOW_DIR . 'inc/data.php';
    return $data;
}

/** Texte de l'interface dans la langue voulue. */
function mkow_t($key, $lang = '') {
    $data = mkow_data();
    $lang = $lang ?: mkow_lang();
    return $data['ui'][$key][$lang] ?? '';
}

/** Langue de la page affichée : « en » ou « fr ». */
function mkow_lang() {
    $lang = function_exists('pll_current_language') ? pll_current_language() : '';
    if (!$lang) $lang = strpos((string) determine_locale(), 'fr') === 0 ? 'fr' : 'en';
    return $lang === 'fr' ? 'fr' : 'en';
}

/** Ligne préparée pour ce projet (null pour un projet ajouté plus tard). */
function mkow_row($post_id) {
    static $index = null;
    if ($index === null) {
        $index = [];
        foreach (mkow_data()['projects'] as $order => $row) {
            foreach (['en', 'fr'] as $l) $index[$row[$l]] = [$order, $l];
        }
    }
    if (!isset($index[$post_id])) return null;
    [$order, $lang] = $index[$post_id];
    return ['order' => $order, 'lang' => $lang] + mkow_data()['projects'][$order];
}

/** Fin de l'adresse publique d'un projet. */
function mkow_slug($post) {
    $row = mkow_row($post->ID);
    return $row ? $row['slug'][$row['lang']] : $post->post_name;
}

/** Langue d'un projet. */
function mkow_project_lang($post_id) {
    $lang = function_exists('pll_get_post_language') ? pll_get_post_language($post_id) : '';
    if (!$lang) { $row = mkow_row($post_id); $lang = $row ? $row['lang'] : mkow_lang(); }
    return $lang === 'fr' ? 'fr' : 'en';
}

/** Identifiant de la traduction d'un projet (0 si elle n'existe pas). */
function mkow_translation($post_id, $lang) {
    $id = function_exists('pll_get_post') ? (int) pll_get_post($post_id, $lang) : 0;
    if (!$id && ($row = mkow_row($post_id))) $id = (int) $row[$lang];
    return $id && get_post_status($id) === 'publish' ? $id : 0;
}

/** Identifiant d'une vidéo YouTube à partir de son adresse. */
function mkow_youtube_id($url) {
    return preg_match('~(?:youtu\.be/|[?&]v=|/embed/|/shorts/)([A-Za-z0-9_-]{11})~', (string) $url, $m) ? $m[1] : '';
}

/** Tout ce qu'il faut pour afficher un projet. */
function mkow_project($post_id) {
    static $cache = [];
    $post_id = (int) $post_id;
    if (isset($cache[$post_id])) return $cache[$post_id];

    $lang  = mkow_project_lang($post_id);
    $row   = mkow_row($post_id);
    $field = function ($name) use ($post_id) { return trim((string) get_post_meta($post_id, 'mkow_' . $name, true)); };
    $text  = function ($name, $key) use ($field, $row, $lang) { $v = $field($name); return $v !== '' ? $v : ($row[$key][$lang] ?? ''); };

    $gallery = get_post_meta($post_id, 'galerie', true);
    $gallery = is_array($gallery) ? array_values(array_filter(array_map('intval', $gallery), 'wp_attachment_is_image')) : [];
    $cover   = (int) $field('couverture') ?: (int) ($row['cover'] ?? 0);
    if (!$cover || !wp_attachment_is_image($cover)) $cover = $gallery[0] ?? (int) get_post_thumbnail_id($post_id);

    $where = $text('lieu', 'where');
    if ($where === '') $where = implode(', ', array_filter([get_post_meta($post_id, 'ville', true), get_post_meta($post_id, 'annee', true)]));

    $services = [];
    if ($field('prestations') !== '') {
        foreach (preg_split('/\R+/', $field('prestations')) as $line) {
            if (trim($line) !== '') $services[] = ['', trim($line)];
        }
    } elseif ($row) {
        foreach ($row['services'] as $s) $services[] = [$s[0], $s[$lang === 'fr' ? 2 : 1]];
    }

    $title = $text('titre', 'title');
    $line  = $text('accroche', 'text');
    $terms = get_the_terms($post_id, 'type_realisation');
    $slug  = $terms && !is_wp_error($terms) ? $terms[0]->slug : '';
    $size  = $cover ? wp_get_attachment_metadata($cover) : [];

    return $cache[$post_id] = [
        'id'       => $post_id,
        'lang'     => $lang,
        'url'      => get_permalink($post_id),
        'title'    => $title !== '' ? $title : get_the_title($post_id),
        'subtitle' => $text('soustitre', 'subtitle'),
        'where'    => $where,
        'text'     => $line !== '' ? $line : wp_strip_all_tags(get_post_field('post_excerpt', $post_id)),
        'services' => $services,
        'page'     => $row['page'] ?? '',
        'cat'      => $slug,
        'cover'    => $cover,
        'tall'     => !empty($size['width']) && !empty($size['height']) && $size['height'] > $size['width'] * 1.05,
        'gallery'  => $gallery ?: array_filter([$cover]),
        'video'    => mkow_youtube_id(get_post_meta($post_id, 'video_youtube', true)) ?: ($row['video'] ?? ''),
    ];
}

/** Projets publiés dans la langue voulue, dans l'ordre choisi ; un projet ajouté plus tard passe en premier. */
function mkow_projects($lang = '') {
    static $cache = [];
    $lang = $lang ?: mkow_lang();
    if (isset($cache[$lang])) return $cache[$lang];
    $args = ['post_type' => 'realisation', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'date', 'order' => 'DESC', 'fields' => 'ids', 'no_found_rows' => true];
    if (function_exists('pll_current_language')) $args['lang'] = $lang;
    $rank = [];
    foreach (get_posts($args) as $n => $id) {
        $row = mkow_row($id);
        $own = get_post_meta($id, 'mkow_ordre', true);
        $rank[$id] = $own !== '' && $own !== false && $own !== null ? (float) $own : ($row ? $row['order'] + 1 : -1000 + $n);
    }
    asort($rank, SORT_NUMERIC);
    return $cache[$lang] = array_keys($rank);
}

/**
 * Découpe une suite de photos en rangées de même hauteur : la somme des formes de chaque rangée est
 * la plus proche possible de $aim. Même calcul que rows() dans assets/our-work.js.
 */
function mkow_rows(array $ratios, $aim, $max) {
    $n = count($ratios); $best = [0]; $cut = [0];
    for ($i = 1; $i <= $n; $i++) {
        $best[$i] = INF;
        for ($j = $i - 1, $sum = 0; $j >= 0 && $i - $j <= $max; $j--) {
            $sum += $ratios[$j];
            $cost = $best[$j] + ($sum - $aim) * ($sum - $aim);
            if ($cost < $best[$i] - 1e-9) { $best[$i] = $cost; $cut[$i] = $j; }
        }
    }
    $rows = [];
    for ($i = $n; $i > 0; $i = $cut[$i]) array_unshift($rows, $i - $cut[$i]);
    return $rows;
}

/**
 * Taille de chaque photo en variables CSS : --r forme, --n nombre d'espaces de la rangée, --s part de la rangée ;
 * --mn, --ms, --mr pour le mobile quand deux photos partagent une rangée. $stop : numéro où la suite est coupée
 * par le bandeau. $wide : somme visée, nombre maximal de photos, et somme sous laquelle la rangée reste incomplète.
 * $square : sur mobile, deux photos côte à côte deviennent carrées. Même calcul dans assets/our-work.js.
 */
function mkow_layout(array $ratios, $stop = 0, $wide = [2.9, 3, 2.4], $small = [1.7, 2], $square = true) {
    $css = [];
    foreach (mkow_rows($ratios, $wide[0], $wide[1]) as $len) {
        $row = array_slice($ratios, count($css), $len);
        $sum = max($wide[2], array_sum($row));
        foreach ($row as $r) $css[] = '--r:' . mkow_num($r) . ';--n:' . ($len - 1) . ';--s:' . mkow_share($r / $sum);
    }
    foreach ($stop ? [array_slice($ratios, 0, $stop), array_slice($ratios, $stop)] : [$ratios] as $n => $part) {
        $at = $n ? $stop : 0;
        foreach (mkow_rows($part, $small[0], $small[1]) as $len) {
            $row = array_slice($ratios, $at, $len);
            foreach ($row as $k => $r) {
                if ($len > 1) $css[$at + $k] .= ';--mn:1;--ms:' . ($square ? '0.5;--mr:1' : mkow_share($r / array_sum($row)));
            }
            $at += $len;
        }
    }
    return $css;
}

/** Part d'une rangée, arrondie vers le bas pour que la rangée ne déborde jamais. */
function mkow_share($part) {
    return mkow_num(floor($part * 1e5 + 1e-6) / 1e5);
}

/** Attribut sizes : largeur de la photo ; un peu moins sur mobile, où les écrans très fins chargeraient trop lourd. */
function mkow_sizes($css) {
    $s  = preg_match('/--s:([\d.]+)/', $css, $m) ? (float) $m[1] : 1;
    $ms = preg_match('/--ms:([\d.]+)/', $css, $m) ? (float) $m[1] : 1;
    return '(max-width: 720px) ' . ceil($ms * 78) . 'vw, ' . ceil($s * 94) . 'vw';
}

function mkow_num($n) {
    return rtrim(rtrim(number_format((float) $n, 5, '.', ''), '0'), '.');
}

/** Description d'une photo dans la langue de la page. */
function mkow_photo_alt($photo_id, $lang) {
    $fixed = mkow_data()['alts'][$photo_id] ?? '';
    $std = trim((string) get_post_meta($photo_id, '_wp_attachment_image_alt', true));
    $fr  = trim((string) get_post_meta($photo_id, '_mk_alt_fr', true));
    if ($lang === 'fr') return $fr !== '' ? $fr : $std;
    return $fixed !== '' && $fr === '' ? $fixed : $std;
}

/** Balise image : chargement différé natif (immédiat pour la grande photo du haut), description dans la bonne langue. */
function mkow_img($photo_id, $lang, $sizes, $first = false, $alt = null) {
    $html = wp_get_attachment_image($photo_id, 'large', false, [
        'alt'          => $alt ?? mkow_photo_alt($photo_id, $lang),
        'class'        => 'mkow-img',
        'sizes'        => $sizes,
        'data-no-lazy' => '1', // LiteSpeed laisse le navigateur gérer
    ] + ($first ? ['loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'auto'] : ['loading' => 'lazy', 'decoding' => 'async']));
    // Largeur donnée par mkow_sizes(), et non mesurée par le navigateur : photos deux fois plus légères sur téléphone.
    $html = str_replace(' sizes="auto, ', ' sizes="', $html);
    // Photo décorative : le thème remplit les descriptions vides, on la vide de nouveau.
    return $alt === '' ? preg_replace('/ alt="[^"]*"/', ' alt=""', $html) : $html;
}

/** Titre et sous-titre d'un projet, sur deux lignes : chaque titre reste unique (« Palais Namaskar, H & D wedding »). */
function mkow_heading($p) {
    return esc_html($p['title']) . ($p['subtitle'] !== '' ? '<span class="screen-reader-text">, </span><span>' . esc_html($p['subtitle']) . '</span>' : '');
}
