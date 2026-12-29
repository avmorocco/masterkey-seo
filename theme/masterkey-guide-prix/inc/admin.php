<?php
/**
 * Page « Outils → Guide des prix » : résultat de la mise en ligne, liens, retour arrière. Et un état public, sans donnée privée.
 */

defined('ABSPATH') || exit;

add_action('admin_menu', function () {
    add_management_page('Guide des prix', 'Guide des prix', 'manage_options', 'mkgp', 'mkgp_admin_page');
});

// Après l'activation, ouvre directement le résultat.
add_action('admin_init', function () {
    if (wp_doing_ajax() || $_SERVER['REQUEST_METHOD'] !== 'GET' || !get_transient('mkgp_bienvenue') || !current_user_can('manage_options')) return;
    delete_transient('mkgp_bienvenue');
    if (isset($_GET['activate-multi'])) return;
    wp_safe_redirect(admin_url('tools.php?page=mkgp'));
    exit;
});

add_action('admin_post_mkgp', function () {
    if (!current_user_can('manage_options')) wp_die('Accès refusé.');
    check_admin_referer('mkgp');
    ($_POST['faire'] ?? '') === 'retirer' ? mkgp_undo() : mkgp_publish();
    wp_safe_redirect(admin_url('tools.php?page=mkgp'));
    exit;
});

function mkgp_admin_page() {
    $state = mkgp_state();
    echo '<div class="wrap"><h1>Guide « Prix d’une location audiovisuelle à Marrakech »</h1>';
    echo '<p style="font-size:15px"><strong>' . ($state['live'] ? 'Le guide est en ligne, en français et en anglais.' : 'Le guide n’est pas en ligne.') . '</strong></p>';
    if ($state['problems']) echo '<div class="notice notice-warning inline"><p>' . ($state['live'] ? 'À contrôler' : 'Rien n’a été mis en ligne. Il manque') . ' : ' . esc_html(implode(', ', $state['problems'])) . '.</p></div>';
    if ($state['live']) {
        echo '<p>';
        foreach (['fr' => 'Voir le guide en français', 'en' => 'Voir le guide en anglais'] as $lang => $label) echo '<a class="button" href="' . esc_url(get_permalink($state['posts'][$lang])) . '">' . $label . '</a> ';
        echo '</p>';
    }
    if ($state['pages']) {
        echo '<table class="widefat striped" style="max-width:760px"><thead><tr><th>Page</th><th>Changement</th><th>Résultat</th></tr></thead><tbody>';
        foreach ($state['pages'] as $id => $rows) foreach ($rows as [$what, $result]) echo '<tr><td><a href="' . esc_url(get_permalink($id)) . '">' . esc_html(mkgp_changes()[$id][1]) . '</a></td><td>' . esc_html($what) . '</td><td>' . esc_html(ucfirst($result)) . '</td></tr>';
        echo '</tbody></table>';
    }
    if ($state['live']) echo '<p>Vous pouvez désactiver puis supprimer cette extension : le guide, les liens et la photo restent en ligne.</p>';
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="margin-top:20px"><input type="hidden" name="action" value="mkgp"><input type="hidden" name="faire" value="' . ($state['live'] ? 'retirer' : 'publier') . '">';
    wp_nonce_field('mkgp');
    submit_button($state['live'] ? 'Retirer le guide et remettre les pages comme avant' : 'Mettre le guide en ligne', $state['live'] ? 'secondary' : 'primary', 'go', false);
    echo '</form></div>';
}

// État public pour le contrôle à distance : adresses déjà publiques, résultats, et si le serveur transmet l'en-tête de connexion.
add_action('rest_api_init', function () {
    register_rest_route('mkgp/v1', '/etat', ['methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => function () {
        $state = mkgp_state();
        $posts = [];
        foreach ($state['posts'] as $lang => $id) $posts[$lang] = ['id' => $id, 'statut' => get_post_status($id), 'adresse' => get_permalink($id)];
        $response = new WP_REST_Response([
            'version' => MKGP_VERSION, 'en_ligne' => $state['live'], 'articles' => $posts, 'photo' => $state['image'], 'pages' => $state['pages'], 'problemes' => $state['problems'],
            'connexion_transmise' => isset($_SERVER['HTTP_AUTHORIZATION']) || isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION']) || isset($_SERVER['PHP_AUTH_USER']),
        ]);
        $response->header('Cache-Control', 'no-store');
        return $response;
    }]);
});
