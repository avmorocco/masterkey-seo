<?php
/**
 * Mise en ligne et retour arrière. Chaque phrase est changée seulement si elle est présente une seule fois
 * et si tout le reste de la page reste identique ; sinon la page ne bouge pas et le tableau du résultat le dit.
 */

defined('ABSPATH') || exit;

const MKGP_IMAGE = 'guide-prix-regie-video-symposium-entendre-marrakech.webp';

/** État enregistré : live, posts [en, fr], image, pages [id => [[quoi, résultat], …]], problems. */
function mkgp_state() {
    return get_option('mkgp_etat') ?: ['live' => false, 'posts' => [], 'image' => 0, 'pages' => [], 'problems' => []];
}

function mkgp_save_state($state) {
    update_option('mkgp_etat', $state, false);
    return $state;
}

/** Contenu qui occupe déjà l'adresse d'un article, ou null. */
function mkgp_holder($article) {
    $found = get_posts(['name' => $article['slug'], 'post_type' => ['post', 'page'], 'post_status' => 'any', 'numberposts' => 1, 'lang' => '']);
    return $found ? $found[0] : null;
}

/** Ce qui empêche la mise en ligne (liste vide : tout est prêt). */
function mkgp_missing() {
    if (!function_exists('pll_save_post_translations')) return ['l’extension Polylang (langues du site)'];
    $missing = [];
    if (array_diff(['en', 'fr'], (array) pll_languages_list())) $missing[] = 'les langues français et anglais';
    if (count(mkgp_articles()) !== 2) $missing[] = 'le texte du guide';
    foreach (mkgp_articles() as $a) {
        $holder = mkgp_holder($a);
        if ($holder && $holder->post_title !== $a['title']) $missing[] = sprintf('une adresse libre (%s est déjà prise par le contenu n° %d)', $a['slug'], $holder->ID);
    }
    return $missing;
}

/** Met le guide en ligne. Sans effet s'il l'est déjà ; un second essai reprend les brouillons du premier. */
function mkgp_publish() {
    $state = mkgp_state();
    if ($state['live']) return $state;
    $state['problems'] = mkgp_missing();
    if ($state['problems']) return mkgp_save_state($state);

    foreach (mkgp_articles() as $lang => $a) {
        $holder = mkgp_holder($a);
        if ($holder) { $state['posts'][$lang] = $holder->ID; continue; }
        if (!wp_attachment_is_image($state['image'])) $state['image'] = mkgp_image();
        $id = $state['image'] ? mkgp_article($lang, $a, $state['image']) : new WP_Error('photo', 'l’enregistrement de la photo du guide');
        if (is_wp_error($id)) { $state['problems'][] = $id->get_error_message(); return mkgp_save_state($state); }
        $state['posts'][$lang] = $id;
        mkgp_save_state($state);
    }
    pll_save_post_translations($state['posts']);
    foreach ($state['posts'] as $lang => $id) {
        $done = wp_update_post(['ID' => $id, 'post_status' => 'publish'], true);
        if (is_wp_error($done)) $state['problems'][] = $done->get_error_message();
        elseif (get_post($id)->post_content !== mkgp_articles()[$lang]['content']) $state['problems'][] = $lang === 'fr' ? 'le texte français' : 'le texte anglais';
    }
    $state['live'] = true;
    foreach (mkgp_changes() as $id => $page) $state['pages'][$id] = mkgp_change_page($id, $page);
    do_action('litespeed_purge_all');
    return mkgp_save_state($state);
}

/** Retour arrière : les pages retrouvent leurs phrases d'avant, puis les deux articles repassent en brouillon. */
function mkgp_undo() {
    $state = mkgp_state();
    if (!$state['live']) return $state;
    foreach (mkgp_changes() as $id => $page) $state['pages'][$id] = mkgp_change_page($id, $page, true);
    foreach ($state['posts'] as $id) if (get_post_status($id) === 'publish') wp_update_post(['ID' => $id, 'post_status' => 'draft']);
    $state['live'] = false;
    $state['problems'] = [];
    do_action('litespeed_purge_all');
    return mkgp_save_state($state);
}

/** Enregistre la photo du guide dans la médiathèque, avec ses deux textes alternatifs. Renvoie 0 en cas d'échec. */
function mkgp_image() {
    $file = wp_upload_bits(MKGP_IMAGE, null, (string) file_get_contents(MKGP_DIR . 'assets/' . MKGP_IMAGE));
    if (!empty($file['error'])) return 0;
    $id = wp_insert_attachment(['post_mime_type' => 'image/webp', 'post_title' => 'Régie vidéo, Symposium Entendre, Marrakech', 'post_status' => 'inherit'], $file['file']);
    if (!$id) return 0;
    require_once ABSPATH . 'wp-admin/includes/image.php';
    wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $file['file']));
    update_post_meta($id, '_wp_attachment_image_alt', wp_slash(mkgp_articles()['en']['alt']));
    update_post_meta($id, '_mk_alt_fr', wp_slash(mkgp_articles()['fr']['alt']));
    return $id;
}

/** Crée un article en brouillon, réglé comme le guide « Choisir son prestataire » de la même langue. */
function mkgp_article($lang, $a, $image) {
    $model = get_post(mkgp_models()[$lang]);
    $id = wp_insert_post(wp_slash([
        'post_type' => 'post', 'post_status' => 'draft', 'post_title' => $a['title'], 'post_name' => $a['slug'], 'post_content' => $a['content'],
        'post_author' => $model ? (int) $model->post_author : get_current_user_id(), 'comment_status' => 'closed', 'ping_status' => 'closed',
    ]), true);
    if (is_wp_error($id)) return $id;
    pll_set_post_language($id, $lang);
    if ($model) wp_set_post_categories($id, wp_get_post_categories($model->ID));
    set_post_thumbnail($id, $image);
    update_post_meta($id, '_yoast_wpseo_title', wp_slash($a['seo_title']));
    update_post_meta($id, '_yoast_wpseo_metadesc', wp_slash($a['description']));
    return $id;
}

/** Change les phrases d'une page, ou les remet comme avant. Renvoie la liste [quoi, résultat]. */
function mkgp_change_page($id, $page, $undo = false) {
    [$slug, , $changes] = $page;
    $post = get_post($id);
    $found = $post && $post->post_name === $slug;
    $content = $found ? $post->post_content : '';
    $results = [];
    foreach ($changes as [$what, $old, $new]) {
        [$content, $result] = $found ? mkgp_replace($content, $old, $new, $undo) : ['', 'page introuvable'];
        $results[] = [$what, $result];
    }
    if (!$found || $content === $post->post_content) return $results;
    $done = wp_update_post(wp_slash(['ID' => $id, 'post_content' => $content]), true);
    if (is_wp_error($done) || mkgp_words(get_post($id)->post_content) !== mkgp_words($content)) $results[] = ['Enregistrement', 'à contrôler'];
    return $results;
}

/** Remplace $old par $new (ou l'inverse), dans du texte normal ou dans les données d'un bloc. Renvoie [contenu, résultat]. */
function mkgp_replace($content, $old, $new, $undo = false) {
    $done = (bool) preg_match(mkgp_pattern($new), $content);
    if ($done !== $undo) return [$content, $done ? 'déjà fait' : 'déjà comme avant'];
    [$from, $to] = $undo ? [$new, $old] : [$old, $new];
    $count = preg_match_all(mkgp_pattern($from), $content, $m, PREG_OFFSET_CAPTURE);
    if ($count !== 1) return [$content, $count ? 'phrase présente plusieurs fois, page inchangée' : 'phrase introuvable, page inchangée'];
    [$text, $at] = $m[0][0];
    $opened = strrpos(substr($content, 0, $at), '<!--');
    $closed = strrpos(substr($content, 0, $at), '-->');
    $in_block_data = $opened !== false && ($closed === false || $closed < $opened);
    $next = substr_replace($content, $in_block_data ? substr(serialize_block_attributes(['t' => $to]), 6, -2) : $to, $at, strlen($text));
    // Contrôle : une fois les deux phrases masquées, le texte lisible de toute la page doit être identique.
    $before = preg_replace(mkgp_pattern($from), "\0", mkgp_words($content), -1, $hidden_before);
    $after = preg_replace(mkgp_pattern($to), "\0", mkgp_words($next), -1, $hidden_after);
    if ($hidden_before !== 1 || $hidden_after !== 1 || $before !== $after) return [$content, 'contrôle non passé, page inchangée'];
    return [$next, $undo ? 'remis comme avant' : 'fait'];
}

/** Tout le texte d'un contenu, données des blocs comprises, une fois décodé. */
function mkgp_words($content) {
    $out = [];
    $walk = function ($blocks) use (&$walk, &$out) {
        foreach ($blocks as $b) {
            $attrs = is_array($b['attrs']) ? $b['attrs'] : ['bloc illisible' => 1];
            $out[] = 'bloc ' . $b['blockName'];
            array_walk_recursive($attrs, function ($v, $k) use (&$out) { $out[] = $k . '=' . (is_scalar($v) ? $v : ''); });
            $out[] = implode('', array_filter($b['innerContent'], 'is_string'));
            $walk($b['innerBlocks']);
        }
    };
    $walk(parse_blocks($content));
    return implode("\n", $out);
}

/** Expression qui retrouve une phrase quelle que soit l'écriture des accents, des espaces et des signes (texte, HTML ou données d'un bloc). */
function mkgp_pattern($text) {
    $re = '';
    foreach (preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) as $c) {
        if ($c === ' ' || $c === "\u{00A0}") { $re .= '(?:[\s\x{00A0}\x{202F}]|&nbsp;|&#160;|\\\\u00a0|\\\\u202f)+'; continue; }
        $forms = [preg_quote($c, '~')];
        if (!ctype_alnum($c)) {
            $forms[] = preg_quote(substr(json_encode($c, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), 1, -1), '~');
            $forms[] = preg_quote(htmlentities($c, ENT_QUOTES | ENT_HTML5, 'UTF-8'), '~');
            if ($c === '"') $forms[] = '\\\\"';
        }
        $re .= count($forms) > 1 ? '(?:' . implode('|', $forms) . ')' : $forms[0];
    }
    return '~' . $re . '~ui';
}
