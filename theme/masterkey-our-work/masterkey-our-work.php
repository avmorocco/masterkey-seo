<?php
/**
 * Plugin Name:       Master Key : Our Work
 * Description:       Nouvelle page « Our Work / Nos réalisations » et une page par projet. L'activation la met en ligne, la désactivation remet l'ancienne page. Réglages dans le menu Réalisations → Nouvelle page.
 * Version:           1.2.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Master Key Audiovisual
 *
 * Rien n'est modifié dans les textes, les photos ou le thème : l'ancienne page reste intacte et revient dès que
 * l'extension est repassée en mode essai ou désactivée. Seule écriture dans les pages : la photo de partage (inc/site.php).
 */

defined('ABSPATH') || exit;

define('MKOW_VERSION', '1.2.0');
define('MKOW_DIR', plugin_dir_path(__FILE__));
define('MKOW_URL', plugin_dir_url(__FILE__));

require MKOW_DIR . 'inc/project.php';
require MKOW_DIR . 'inc/routes.php';
require MKOW_DIR . 'inc/seo.php';
require MKOW_DIR . 'inc/site.php';
require MKOW_DIR . 'inc/admin.php';

/** La nouvelle page est-elle en ligne ? Sinon elle est en mode essai. */
function mkow_is_live() {
    return get_option('mkow_live') === '1';
}

/** Le visiteur peut-il voir la nouvelle page ? En mode essai : administrateurs et éditeurs seulement. */
function mkow_visible() {
    return mkow_is_live() || current_user_can('edit_pages');
}

/** Ce qui manque sur le site pour montrer la nouvelle page (liste vide : tout est en place). */
function mkow_missing() {
    $data = mkow_data();
    $missing = [];
    foreach (['fr' => 'la page « Nos réalisations »', 'en' => 'la page « Our Work »'] as $lang => $name) {
        if (get_post_status($data['pages'][$lang]) !== 'publish') $missing[] = $name;
        $lost = count($data['projects']) - count(mkow_projects($lang));
        if ($lost > 0) $missing[] = sprintf('%d projet(s) en %s', $lost, $lang === 'fr' ? 'français' : 'anglais');
    }
    if (!wp_attachment_is_image($data['hero']['photo'])) $missing[] = 'la grande photo du haut';
    return $missing;
}

/** Première activation : la page passe en ligne si tout est en place, sinon elle reste en mode essai. */
function mkow_start() {
    update_option('mkow_live', mkow_missing() ? '0' : '1');
    add_option('mkow_names', '1');
    update_option('mkow_version', MKOW_VERSION);
    delete_option('rewrite_rules'); // les adresses des projets sont recalculées à la requête suivante
    do_action('litespeed_purge_all');
}

register_activation_hook(__FILE__, function () {
    mkow_start();
    set_transient('mkow_bienvenue', 1, MINUTE_IN_SECONDS);
});
register_deactivation_hook(__FILE__, function () {
    update_option('mkow_live', '0');
    delete_option('rewrite_rules');
});

// En-tête du site entre 1200 et 1299 px de large : le menu français passait sur le logo et la page défilait de côté.
add_action('wp_head', function () {
    if (!mkow_is_live()) return;
    echo '<style id="mkow-entete">@media (min-width:1200px) and (max-width:1299px){'
        . '.main-wrapper>header .container{max-width:none;padding:0 24px}'
        . '.main-wrapper>header .container>.row{flex-wrap:nowrap}'
        . '.main-wrapper>header .logo-header{flex:0 0 auto;width:auto}'
        . '.main-wrapper>header .logo-header+div{flex:1 1 0;width:auto}'
        . '.main-wrapper>header .content-header{gap:14px}'
        . '.main-wrapper>header .navbar-nav>.nav-item{padding:0 7px}'
        . "}</style>\n";
}, 99);
