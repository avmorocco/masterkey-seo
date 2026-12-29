<?php
/**
 * Réglages utiles à tout le site, que la nouvelle page soit en ligne ou en mode essai :
 * photo montrée quand on partage un lien, et photo de bandeau que le thème charge sans l'afficher.
 */

defined('ABSPATH') || exit;

/**
 * Choisit la photo de partage d'une page (WhatsApp, LinkedIn) dans le champ prévu par Yoast : onglet « Réseaux sociaux »
 * de la page. Elle y reste visible et modifiable. Photo 0 : Yoast reprend son choix automatique.
 */
function mkow_set_share_photo($post_id, $photo) {
    if (!$photo) {
        delete_post_meta($post_id, '_yoast_wpseo_opengraph-image-id');
        delete_post_meta($post_id, '_yoast_wpseo_opengraph-image');
        return true;
    }
    if (!wp_attachment_is_image($photo)) return false;
    update_post_meta($post_id, '_yoast_wpseo_opengraph-image-id', (string) $photo);
    update_post_meta($post_id, '_yoast_wpseo_opengraph-image', wp_slash(wp_get_attachment_url($photo)));
    return true;
}

// Une seule fois, à la première page vue après l'installation : les pages listées dans data.php, sauf celles où une photo est déjà choisie.
add_action('wp_loaded', function () {
    if (get_option('mkow_partage') === '1') return;
    foreach (mkow_data()['share'] as $page => $photo) {
        if (get_post_type($page) === 'page' && !get_post_meta($page, '_yoast_wpseo_opengraph-image', true)) mkow_set_share_photo($page, $photo);
    }
    update_option('mkow_partage', '1');
});

// Pour changer cette photo plus tard sans nouvelle version. Lecture et écriture : comptes qui peuvent modifier la page.
add_action('rest_api_init', function () {
    register_rest_field(['page', 'post'], 'mk_partage', [
        'get_callback'    => function ($post) { return (int) get_post_meta($post['id'], '_yoast_wpseo_opengraph-image-id', true); },
        'update_callback' => function ($photo, $post) {
            return mkow_set_share_photo($post->ID, (int) $photo) ? true : new WP_Error('mk_partage', 'Cette photo n’existe pas dans la médiathèque.', ['status' => 400]);
        },
        'schema'          => ['description' => 'Photo de partage (numéro dans la médiathèque, 0 : choix automatique)', 'type' => 'integer', 'minimum' => 0, 'context' => ['edit']],
    ]);
});

// Le thème demande la photo de bandeau en priorité dès qu'une page a une « photo mise en avant ». Les guides, les fiches
// projet et la grille ne l'affichent pas : on retire cette demande (mk-bg), et rien d'autre.
add_action('wp_head', function () {
    if (!is_singular(['post', 'realisation']) && !mkow_is_grid()) return;
    ob_start(function ($html) {
        return preg_replace_callback('~<link\b[^>]*>\s*~i', function ($tag) {
            return strpos($tag[0], '/mk-bg/') !== false && stripos($tag[0], 'preload') !== false ? '' : $tag[0];
        }, $html) ?? $html;
    });
    $GLOBALS['mkow_head'] = ob_get_level();
}, 2);
add_action('wp_head', function () {
    if (isset($GLOBALS['mkow_head']) && ob_get_level() === $GLOBALS['mkow_head']) ob_end_flush();
    unset($GLOBALS['mkow_head']);
}, 5);
