<?php
/**
 * Adresses : /our-work/<projet>/ en anglais, /fr/nos-realisations/<projet>/ en français.
 */

defined('ABSPATH') || exit;

// Les fiches « Réalisations » existent déjà : on leur ouvre une page, sans toucher au thème.
add_filter('register_post_type_args', function ($args, $type) {
    if ($type !== 'realisation') return $args;
    return array_merge($args, ['public' => true, 'publicly_queryable' => true, 'query_var' => 'realisation', 'rewrite' => false, 'has_archive' => false, 'exclude_from_search' => true, 'show_in_nav_menus' => false]);
}, 20, 2);

function mkow_rules() {
    $rules = [];
    foreach (mkow_data()['bases'] as $lang => $base) {
        $rules['^' . $base . '/(?!(?:feed|embed|trackback|\d+)/?$)([^/]+)/?$'] = 'index.php?' . (function_exists('pll_current_language') ? 'lang=' . $lang . '&' : '') . 'realisation=$matches[1]';
    }
    return $rules;
}

add_action('init', function () {
    foreach (mkow_rules() as $rule => $to) add_rewrite_rule($rule, $to, 'top');
}, 20);

// Adresse courte (inc/data.php) → fiche WordPress correspondante.
add_filter('request', function ($vars) {
    // Pas de liste brute des fiches à l'adresse /?post_type=realisation, comme avant l'extension.
    if (!is_admin() && ($vars['post_type'] ?? '') === 'realisation' && empty($vars['realisation']) && empty($vars['p'])) unset($vars['post_type']);
    if (empty($vars['realisation']) || !is_string($vars['realisation'])) return $vars;
    $lang = ($vars['lang'] ?? '') === 'fr' ? 'fr' : 'en';
    foreach (mkow_data()['projects'] as $row) {
        if ($row['slug'][$lang] !== $vars['realisation']) continue;
        $post = get_post($row[$lang]);
        if ($post) $vars['realisation'] = $vars['name'] = $post->post_name;
        break;
    }
    return $vars;
});

// Si une autre extension a effacé nos adresses, WordPress les recalcule.
add_action('admin_init', function () {
    $stored = get_option('rewrite_rules');
    if (is_array($stored) && $stored && array_diff_key(mkow_rules(), $stored) && !get_transient('mkow_rules_checked')) {
        set_transient('mkow_rules_checked', 1, HOUR_IN_SECONDS);
        delete_option('rewrite_rules');
    }
});

add_filter('post_type_link', function ($link, $post) {
    if ($post->post_type !== 'realisation' || $post->post_name === '' || in_array($post->post_status, ['draft', 'pending', 'auto-draft', 'future'], true)) return $link;
    return home_url('/' . mkow_data()['bases'][mkow_project_lang($post->ID)] . '/' . mkow_slug($post) . '/');
}, 99, 2);

/** Page de la grille affichée ? Les administrateurs peuvent revoir l'ancienne page avec ?ancienne=1. */
function mkow_is_grid() {
    return is_page(array_values(mkow_data()['pages'])) && mkow_visible() && !post_password_required() && !(isset($_GET['ancienne']) && current_user_can('edit_pages'));
}

function mkow_is_project() {
    return is_singular('realisation') && mkow_visible();
}

// En mode essai, les fiches n'existent pas pour les visiteurs.
add_action('template_redirect', function () {
    if (!is_singular('realisation') || mkow_visible()) return;
    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    nocache_headers();
    add_filter('do_redirect_guess_404_permalink', '__return_false');
}, 0);

// Une seule adresse par fiche : toute autre forme est redirigée vers la bonne.
add_action('template_redirect', function () {
    if (!mkow_is_project() || is_preview() || is_feed() || is_embed()) return;
    $good = get_permalink(get_queried_object_id());
    $path = rawurldecode((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
    if ($path === '' || $path === wp_parse_url($good, PHP_URL_PATH)) return;
    $query = (string) wp_parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
    wp_safe_redirect($good . ($query !== '' && strpos($query, 'realisation=') === false ? '?' . $query : ''), 301);
    exit;
}, 1);

add_filter('template_include', function ($template) {
    if (mkow_is_grid()) return MKOW_DIR . 'templates/grid.php';
    if (mkow_is_project()) return MKOW_DIR . 'templates/project.php';
    return $template;
}, 99);

add_filter('body_class', function ($classes) {
    if (mkow_is_grid()) $classes[] = 'mkow-page';
    if (mkow_is_project()) { $classes[] = 'mkow-page'; $classes[] = 'mkow-page-project'; }
    return $classes;
});

// Dans le menu du site, « Our Work / Nos réalisations » reste souligné sur la page d'un projet.
add_filter('nav_menu_css_class', function ($classes, $item) {
    if (mkow_is_project() && (int) $item->object_id === mkow_data()['pages'][mkow_lang()] && $item->object === 'page') $classes[] = 'current_page_item';
    return $classes;
}, 10, 2);

add_action('wp_enqueue_scripts', function () {
    if (!mkow_is_grid() && !mkow_is_project()) return;
    $ver = function ($file) { return MKOW_VERSION . '.' . filemtime(MKOW_DIR . $file); };
    wp_enqueue_style('mkow', MKOW_URL . 'assets/our-work.css', wp_style_is('masterkey-style', 'registered') ? ['masterkey-style'] : [], $ver('assets/our-work.css'));
    wp_enqueue_script('mkow', MKOW_URL . 'assets/our-work.js', [], $ver('assets/our-work.js'), ['strategy' => 'defer', 'in_footer' => true]);
}, 30);

// Le sélecteur de langue et les balises hreflang mènent à la même fiche, même si le lien manque dans Polylang.
add_filter('pll_translation_url', function ($url, $lang) {
    if (!is_singular('realisation')) return $url;
    $id = mkow_translation(get_queried_object_id(), $lang);
    return $id ? get_permalink($id) : $url;
}, 10, 2);

add_filter('pll_rel_hreflang_attributes', function ($links) {
    if (!is_singular('realisation')) return $links;
    foreach (['en', 'fr'] as $lang) {
        $id = mkow_translation(get_queried_object_id(), $lang);
        if ($id) $links[$lang] = get_permalink($id);
    }
    return $links;
});

/** Adresse d'une page du site dans la langue voulue. */
function mkow_link($key, $lang) {
    $link = mkow_data()['links'][$key] ?? null;
    return $link ? home_url($link[$lang === 'fr' ? 1 : 0]) : '';
}
