<?php
/**
 * Référencement (Yoast SEO). Une fiche reste hors de Google tant que « Texte relu » n'est pas coché.
 * Les titres et descriptions des deux pages de grille ne changent pas.
 */

defined('ABSPATH') || exit;

function mkow_is_approved($post_id) {
    return get_post_meta($post_id, 'mkow_google', true) === '1';
}

/** Titre pour Google : nom, sous-titre, lieu ; le lieu puis le sous-titre tombent si le tout est trop long. */
function mkow_seo_title($p) {
    $sep = $p['lang'] === 'fr' ? ' : ' : ': ';
    foreach ([[$p['subtitle'], $p['where']], [$p['subtitle']], [$p['where']]] as $parts) {
        $rest = implode(', ', array_filter($parts));
        $title = $p['title'] . ($rest !== '' ? $sep . $rest : '') . ' | Master Key';
        if (mb_strlen($title) <= 68) return $title;
    }
    return $title;
}

/** Description pour Google : la phrase du projet, puis les prestations tant qu'il reste de la place. */
function mkow_seo_description($p) {
    $text = $p['text'];
    $lead = ' ' . mkow_t('handled', $p['lang']) . ($p['lang'] === 'fr' ? ' : ' : ': ');
    $list = '';
    foreach ($p['services'] as $s) {
        $name = preg_match('/^\p{Lu}\p{Ll}/u', $s[1]) && !preg_match('/^(Pioneer|AlphaTheta)/', $s[1]) ? mb_strtolower(mb_substr($s[1], 0, 1)) . mb_substr($s[1], 1) : $s[1];
        if (mb_strlen($text . $lead . $list . ', ' . $name) > 155) break;
        $list .= ($list !== '' ? ', ' : '') . $name;
    }
    return $text . ($list !== '' ? $lead . $list . '.' : '');
}

function mkow_seo_current() {
    return is_singular('realisation') ? mkow_project(get_queried_object_id()) : null;
}

foreach (['wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title'] as $hook) {
    add_filter($hook, function ($title) { $p = mkow_seo_current(); return $p ? mkow_seo_title($p) : $title; }, 20);
}
foreach (['wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description'] as $hook) {
    add_filter($hook, function ($desc) { $p = mkow_seo_current(); return $p ? mkow_seo_description($p) : $desc; }, 20);
}
foreach (['wpseo_canonical', 'wpseo_opengraph_url'] as $hook) {
    add_filter($hook, function ($url) { $p = mkow_seo_current(); return $p ? $p['url'] : $url; }, 20);
}
// Sans Yoast, le titre de l'onglet reste correct.
add_filter('pre_get_document_title', function ($title) {
    $p = mkow_seo_current();
    return $p && !defined('WPSEO_VERSION') ? mkow_seo_title($p) : $title;
}, 20);

add_filter('wpseo_robots_array', function ($robots) {
    if (!is_singular('realisation') || (mkow_is_live() && mkow_is_approved(get_queried_object_id()))) return $robots;
    return ['index' => 'noindex', 'follow' => 'follow'];
}, 20);
add_filter('wp_robots', function ($robots) {
    if (defined('WPSEO_VERSION') || !is_singular('realisation') || (mkow_is_live() && mkow_is_approved(get_queried_object_id()))) return $robots;
    return ['noindex' => true, 'follow' => true];
}, 20);

/** Fiches relues, donc proposées à Google. */
function mkow_approved_ids() {
    if (!mkow_is_live()) return [];
    return get_posts(['post_type' => 'realisation', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'lang' => '', 'meta_key' => 'mkow_google', 'meta_value' => '1', 'no_found_rows' => true]);
}
add_filter('wpseo_sitemap_exclude_post_type', function ($exclude, $type) {
    return $type === 'realisation' ? !mkow_approved_ids() : $exclude;
}, 10, 2);
add_filter('wpseo_exclude_from_sitemap_by_post_ids', function ($ids) {
    if (!mkow_is_live()) return $ids;
    $all = get_posts(['post_type' => 'realisation', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'lang' => '', 'no_found_rows' => true]);
    return array_merge((array) $ids, array_diff($all, mkow_approved_ids()));
});

// Image de partage (WhatsApp, LinkedIn) : la couverture du projet. Celle des pages de grille ne change pas.
add_action('wpseo_add_opengraph_images', function ($images) {
    $p = mkow_seo_current();
    if ($p && $p['cover']) $images->add_image_by_id($p['cover']);
}, 5);

// Fil d'Ariane : Accueil > Nos réalisations > Projet.
add_filter('wpseo_breadcrumb_links', function ($crumbs) {
    $p = mkow_seo_current();
    if (!$p) return $crumbs;
    $page = mkow_data()['pages'][$p['lang']];
    $home = $crumbs[0] ?? ['url' => home_url('/'), 'text' => 'Home'];
    return [$home, ['url' => get_permalink($page), 'text' => get_the_title($page)], ['url' => $p['url'], 'text' => trim($p['title'] . ', ' . $p['subtitle'], ', ')]];
}, 20);
