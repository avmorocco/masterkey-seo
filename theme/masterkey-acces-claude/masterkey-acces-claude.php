<?php
/**
 * Plugin Name:       Master Key : accès Claude
 * Description:       Donne à Claude un compte « Éditeur » séparé du vôtre, pour modifier les pages, les articles et les photos. À gérer dans Comptes → Accès Claude. Désactiver l’extension coupe l’accès.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Master Key Audiovisual
 *
 * Le code est un mot de passe d'application de WordPress. Il est lu dans un en-tête à part, X-Claude-Key :
 * certains hébergements retirent l'en-tête habituel (Authorization) avant qu'il arrive à WordPress.
 */

defined('ABSPATH') || exit;

/** Le compte de Claude, ou null s'il n'est pas créé. */
function mkac_user() {
    return get_user_by('id', (int) get_option('mkac_compte')) ?: null;
}

/** Le code en cours (nom, date, dernière utilisation), ou null. Le code lui-même n'est jamais relisible. */
function mkac_code() {
    $user = mkac_user();
    $codes = $user ? WP_Application_Passwords::get_user_application_passwords($user->ID) : [];
    return $codes ? end($codes) : null;
}

/** Crée le compte s'il manque, puis un code qui remplace l'ancien. Renvoie le code ou une erreur. */
function mkac_create() {
    $user = mkac_user();
    $id = $user ? $user->ID : wp_insert_user([
        'user_login' => username_exists('claude') ? 'claude-masterkey' : 'claude', 'display_name' => 'Claude',
        'user_pass' => wp_generate_password(40), 'role' => 'editor',
    ]);
    if (is_wp_error($id)) return $id;
    update_option('mkac_compte', $id, false);
    WP_Application_Passwords::delete_all_application_passwords($id);
    $new = WP_Application_Passwords::create_new_application_password($id, ['name' => 'Claude']);
    return is_wp_error($new) ? $new : $new[0];
}

/** Coupe l'accès : le code ne marche plus. */
function mkac_revoke() {
    if ($user = mkac_user()) WP_Application_Passwords::delete_all_application_passwords($user->ID);
}

// Connexion par l'en-tête X-Claude-Key, seulement pour les demandes à distance (API de WordPress) et pour ce compte.
add_filter('determine_current_user', function ($user_id) {
    if ($user_id || empty($_SERVER['HTTP_X_CLAUDE_KEY']) || !($user = mkac_user())) return $user_id;
    $checked = wp_authenticate_application_password(null, $user->user_login, wp_unslash($_SERVER['HTTP_X_CLAUDE_KEY']));
    return $checked instanceof WP_User ? $checked->ID : $user_id;
}, 15);

add_action('rest_api_init', function () {
    register_rest_route('mkac/v1', '/etat', ['methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => function () {
        // Pour le contrôle à distance : le code est-il créé, arrive-t-il jusqu'ici, est-il accepté ?
        return ['version' => '1.0.0', 'code_cree' => (bool) mkac_code(), 'code_recu' => !empty($_SERVER['HTTP_X_CLAUDE_KEY']), 'code_accepte' => mkac_user() && get_current_user_id() === mkac_user()->ID];
    }]);
    if (!function_exists('pll_save_post_translations')) return;
    // Langue d'un contenu et lien vers sa traduction : la version gratuite de Polylang ne les propose pas à distance.
    register_rest_field(['post', 'page', 'realisation'], 'mk_langue', [
        'schema' => ['type' => 'object', 'context' => ['edit'], 'properties' => ['langue' => ['type' => 'string', 'enum' => pll_languages_list()], 'traduction' => ['type' => 'integer']]],
        'get_callback' => function ($post) {
            $lang = pll_get_post_language($post['id']);
            return ['langue' => (string) $lang, 'traduction' => (int) current(array_diff_key(pll_get_post_translations($post['id']), [$lang => 1]))];
        },
        'update_callback' => function ($value, $post) {
            $lang = $value['langue'] ?? pll_get_post_language($post->ID);
            pll_set_post_language($post->ID, $lang);
            if (empty($value['traduction'])) return true;
            if (!current_user_can('edit_post', $value['traduction'])) return new WP_Error('mkac_traduction', 'Traduction introuvable.', ['status' => 400]);
            pll_save_post_translations([$lang => $post->ID, pll_get_post_language($value['traduction']) => $value['traduction']]);
            return true;
        },
    ]);
});

add_action('admin_menu', function () {
    add_users_page('Accès Claude', 'Accès Claude', 'create_users', 'mkac', 'mkac_page');
});

register_activation_hook(__FILE__, function () {
    set_transient('mkac_bienvenue', 1, 5 * MINUTE_IN_SECONDS);
});

// Après l'activation, ouvre directement la page de l'accès.
add_action('admin_init', function () {
    if (wp_doing_ajax() || $_SERVER['REQUEST_METHOD'] !== 'GET' || !get_transient('mkac_bienvenue') || !current_user_can('create_users')) return;
    delete_transient('mkac_bienvenue');
    if (isset($_GET['activate-multi'])) return;
    wp_safe_redirect(admin_url('users.php?page=mkac'));
    exit;
});

function mkac_page() {
    $new = null;
    if (isset($_POST['mkac'])) {
        check_admin_referer('mkac');
        if ($_POST['mkac'] === 'creer') $new = mkac_create();
        else mkac_revoke();
    }
    $code = mkac_code();
    echo '<div class="wrap"><h1>Accès Claude</h1>';
    if (is_wp_error($new)) echo '<div class="notice notice-error inline"><p>Le code n’a pas pu être créé : ' . esc_html($new->get_error_message()) . '</p></div>';
    elseif ($new) {
        echo '<div class="notice notice-success inline" style="padding:12px 16px;max-width:720px"><p style="font-size:15px"><strong>Voici le code. Copiez-le, puis collez-le dans le formulaire sécurisé ouvert dans votre discussion avec Claude.</strong></p>'
            . '<p><input type="text" readonly class="regular-text code" style="font-size:16px" value="' . esc_attr($new) . '" onclick="this.select()"> '
            . '<button type="button" class="button button-primary" onclick="this.previousElementSibling.select();document.execCommand(\'copy\');this.textContent=\'Copié\'">Copier le code</button></p>'
            . '<p>Il n’est affiché qu’une fois. Ne l’écrivez pas dans la discussion.</p></div>';
    }
    echo '<p style="font-size:15px"><strong>' . ($code ? 'L’accès est ouvert.' : 'L’accès est fermé.') . '</strong>'
        . ($code ? ' Dernière connexion de Claude : ' . ($code['last_used'] ? esc_html(wp_date('d/m/Y', $code['last_used'])) : 'aucune') . '.' : '') . '</p>';
    echo '<p style="max-width:720px">Claude a son propre compte, avec le rôle Éditeur : il peut modifier les pages, les articles et les photos. Il ne peut pas toucher aux extensions, au thème, aux réglages ni aux autres comptes.</p>';
    echo '<form method="post">';
    wp_nonce_field('mkac');
    echo '<button class="button ' . ($code ? '' : 'button-primary') . '" name="mkac" value="creer">' . ($code ? 'Créer un nouveau code (l’ancien ne marchera plus)' : 'Créer l’accès de Claude') . '</button> ';
    if ($code) echo '<button class="button" name="mkac" value="fermer">Fermer l’accès</button>';
    echo '</form></div>';
}

register_deactivation_hook(__FILE__, 'mkac_revoke');

register_uninstall_hook(__FILE__, 'mkac_uninstall');
/** Suppression : le compte de Claude part aussi, ses contenus passent au compte qui supprime l'extension. */
function mkac_uninstall() {
    if ($user = mkac_user()) wp_delete_user($user->ID, get_current_user_id());
    delete_option('mkac_compte');
}
