<?php
/**
 * Plugin Name:       Master Key : guide des prix
 * Description:       Met en ligne le guide « Prix d’une location audiovisuelle à Marrakech » (français et anglais), ajoute les liens vers lui et corrige une phrase des deux pages Location. Une fois le guide en ligne, l’extension peut être supprimée : le guide reste.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Master Key Audiovisual
 *
 * L'activation publie. Le résultat s'affiche dans Outils → Guide des prix, avec un bouton pour tout remettre comme avant.
 */

defined('ABSPATH') || exit;

define('MKGP_VERSION', '1.0.0');
define('MKGP_DIR', plugin_dir_path(__FILE__));

require MKGP_DIR . 'inc/textes.php';
require MKGP_DIR . 'inc/publier.php';
require MKGP_DIR . 'inc/admin.php';

register_activation_hook(__FILE__, function () {
    mkgp_publish();
    set_transient('mkgp_bienvenue', 1, 5 * MINUTE_IN_SECONDS);
});

register_uninstall_hook(__FILE__, 'mkgp_uninstall');
/** Suppression de l'extension : le guide, les liens et la photo restent, seule la mémoire de l'extension part. */
function mkgp_uninstall() {
    delete_option('mkgp_etat');
}
