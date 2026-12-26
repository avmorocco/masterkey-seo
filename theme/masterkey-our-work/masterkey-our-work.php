<?php
/**
 * Plugin Name:       Master Key : Our Work
 * Description:       Nouvelle page « Our Work / Nos réalisations » et une page par projet. Mode essai à l'activation : seuls les administrateurs voient la nouvelle page. Mise en ligne et retour à l'ancienne page dans le menu Réalisations → Nouvelle page.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Master Key Audiovisual
 *
 * Rien n'est modifié dans les pages, les photos ou le thème : l'ancienne page reste intacte et revient dès que
 * l'extension est repassée en mode essai ou désactivée.
 */

defined('ABSPATH') || exit;

define('MKOW_VERSION', '1.0.0');
define('MKOW_DIR', plugin_dir_path(__FILE__));
define('MKOW_URL', plugin_dir_url(__FILE__));

require MKOW_DIR . 'inc/project.php';
require MKOW_DIR . 'inc/routes.php';
require MKOW_DIR . 'inc/seo.php';
require MKOW_DIR . 'inc/admin.php';

/** Mise en ligne : non par défaut (mode essai). */
function mkow_is_live() {
    return get_option('mkow_live') === '1';
}

/** Le visiteur peut-il voir la nouvelle page ? En mode essai : administrateurs et éditeurs seulement. */
function mkow_visible() {
    return mkow_is_live() || current_user_can('edit_pages');
}

// Les adresses des projets sont recalculées par WordPress à la requête suivante.
register_activation_hook(__FILE__, function () {
    add_option('mkow_live', '0');
    delete_option('rewrite_rules');
});
register_deactivation_hook(__FILE__, function () {
    update_option('mkow_live', '0');
    delete_option('rewrite_rules');
});
