<?php
/**
 * Réalisations (portfolio): custom post type + category taxonomy + ACF fields + "Réalisations" block.
 *
 * Admin: menu "Réalisations" — each project = title, city, year, category, photo gallery.
 * Front: block "Bloc Réalisations" (filters + grid of cards with cross-fading photos, lightbox on click).
 *
 * @package masterkey
 */

/* ---------------------------------------------------------------
   Post type + taxonomy
   --------------------------------------------------------------- */
add_action('init', function () {
    register_post_type('realisation', [
        'labels' => [
            'name'               => 'Réalisations',
            'singular_name'      => 'Réalisation',
            'add_new'            => 'Ajouter',
            'add_new_item'       => 'Ajouter une réalisation',
            'edit_item'          => 'Modifier la réalisation',
            'new_item'           => 'Nouvelle réalisation',
            'view_item'          => 'Voir la réalisation',
            'search_items'       => 'Rechercher une réalisation',
            'not_found'          => 'Aucune réalisation',
            'not_found_in_trash' => 'Aucune réalisation dans la corbeille',
            'all_items'          => 'Toutes les réalisations',
            'menu_name'          => 'Réalisations',
        ],
        'public'              => false,   // no single pages: projects are shown in the grid only
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'menu_position'       => 21,
        'menu_icon'           => 'dashicons-format-gallery',
        'supports'            => ['title', 'thumbnail', 'page-attributes', 'excerpt'],
        'has_archive'         => false,
        'exclude_from_search' => true,
    ]);

    register_taxonomy('type_realisation', 'realisation', [
        'labels' => [
            'name'          => 'Catégories',
            'singular_name' => 'Catégorie',
            'add_new_item'  => 'Ajouter une catégorie',
            'edit_item'     => 'Modifier la catégorie',
            'all_items'     => 'Toutes les catégories',
            'menu_name'     => 'Catégories',
        ],
        'public'            => false,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'hierarchical'      => true,
    ]);
});

// Translatable with Polylang (FR / EN)
add_filter('pll_get_post_types', function ($types, $is_settings) { $types['realisation'] = 'realisation'; return $types; }, 10, 2);
add_filter('pll_get_taxonomies', function ($tax, $is_settings) { $tax['type_realisation'] = 'type_realisation'; return $tax; }, 10, 2);

// Admin list: city / year columns, sorted by year (newest first)
add_filter('manage_realisation_posts_columns', function ($cols) {
    $new = [];
    foreach ($cols as $k => $v) {
        if ($k === 'date') { $new['mk_ville'] = 'Ville'; $new['mk_annee'] = 'Année'; $new['mk_photos'] = 'Photos'; }
        $new[$k] = $v;
    }
    return $new;
});
add_action('manage_realisation_posts_custom_column', function ($col, $post_id) {
    if ($col === 'mk_ville') echo esc_html(get_post_meta($post_id, 'ville', true));
    if ($col === 'mk_annee') echo esc_html(get_post_meta($post_id, 'annee', true));
    if ($col === 'mk_photos') { $g = get_post_meta($post_id, 'galerie', true); echo is_array($g) ? count($g) : 0; }
}, 10, 2);

/* ---------------------------------------------------------------
   ACF fields (stored in code, not in the database)
   --------------------------------------------------------------- */
add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'      => 'group_mk_realisation',
        'title'    => 'Détails de la réalisation',
        'fields'   => [
            ['key' => 'field_mk_real_ville', 'label' => 'Ville', 'name' => 'ville', 'type' => 'text', 'placeholder' => 'Marrakech', 'wrapper' => ['width' => 50]],
            ['key' => 'field_mk_real_annee', 'label' => 'Année', 'name' => 'annee', 'type' => 'number', 'placeholder' => date('Y'), 'min' => 2000, 'max' => 2100, 'wrapper' => ['width' => 50]],
            ['key' => 'field_mk_real_galerie', 'label' => 'Photos', 'name' => 'galerie', 'type' => 'gallery',
             'instructions' => 'La première photo est celle affichée en premier sur la carte. 3 à 8 photos conseillées.',
             'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all', 'min' => 1],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'realisation']]],
        'position' => 'acf_after_title',
    ]);

    acf_add_local_field_group([
        'key'      => 'group_mk_bloc_realisations',
        'title'    => 'Bloc Réalisations',
        'fields'   => [
            ['key' => 'field_mk_bloc_real_filters', 'label' => 'Afficher les filtres par catégorie', 'name' => 'afficher_filtres', 'type' => 'true_false', 'default_value' => 1, 'ui' => 1],
            ['key' => 'field_mk_bloc_real_limit', 'label' => 'Nombre maximum (0 = toutes)', 'name' => 'nombre', 'type' => 'number', 'default_value' => 0, 'min' => 0],
        ],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/bloc-realisations']]],
    ]);

    if (function_exists('acf_register_block_type')) {
        $dir = get_template_directory(); $uri = get_template_directory_uri();
        acf_register_block_type([
            'name'            => 'bloc-realisations',
            'title'           => __('Bloc Réalisations'),
            'description'     => __('Grille des réalisations avec filtres et galeries'),
            'render_template' => 'template-parts/blocks/bloc-realisations.php',
            'icon'            => 'format-gallery',
            'category'        => 'masterkey-blocs',
            'enqueue_assets'  => function () use ($dir, $uri) {
                wp_enqueue_style('mk-realisations', $uri . '/assets/css/realisations.css', ['masterkey-style'], filemtime($dir . '/assets/css/realisations.css'));
                if (!is_admin()) wp_enqueue_script('mk-realisations', $uri . '/assets/js/realisations.js', ['masterkey-fancybox-js'], filemtime($dir . '/assets/js/realisations.js'), true);
            },
        ]);
    }
});

/* ---------------------------------------------------------------
   Old addresses of the page → new ones (301)
   --------------------------------------------------------------- */
add_action('template_redirect', function () {
    if (!is_404()) return;
    $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $map  = ['events' => 1302, 'fr/evenements' => 1495];
    foreach ($map as $old => $page_id) {
        if (preg_match('#(^|/)' . preg_quote($old, '#') . '$#', $path) && get_post_status($page_id) === 'publish') {
            wp_safe_redirect(get_permalink($page_id), 301);
            exit;
        }
    }
});
