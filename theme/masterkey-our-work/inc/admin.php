<?php
/**
 * Réglages : en ligne ou mode essai, noms de clients, textes relus, et champs facultatifs de la fiche projet.
 */

defined('ABSPATH') || exit;

add_action('admin_menu', function () {
    add_submenu_page('edit.php?post_type=realisation', 'Nouvelle page Our Work', 'Nouvelle page', 'manage_options', 'mkow', 'mkow_admin_page');
});

// Après l'activation (ou le remplacement de la version 1.0), ouvre directement la page de réglages.
add_action('admin_init', function () {
    if (wp_doing_ajax() || $_SERVER['REQUEST_METHOD'] !== 'GET' || !current_user_can('manage_options')) return;
    $first = get_option('mkow_version') === false;
    if ($first) mkow_start();
    if (!$first && !get_transient('mkow_bienvenue')) return;
    delete_transient('mkow_bienvenue');
    if (isset($_GET['activate-multi'])) return;
    wp_safe_redirect(admin_url('edit.php?post_type=realisation&page=mkow'));
    exit;
});

add_action('admin_post_mkow_switch', function () {
    if (!current_user_can('manage_options')) wp_die('Accès refusé.');
    check_admin_referer('mkow_switch');
    if (isset($_POST['live'])) {
        update_option('mkow_live', $_POST['live'] === '1' ? '1' : '0');
        delete_option('rewrite_rules');
    }
    if (isset($_POST['names'])) update_option('mkow_names', $_POST['names'] === '1' ? '1' : '0');
    if (isset($_POST['relu'])) { // fiches cochées « texte relu » dans le tableau
        $checked = array_map('intval', (array) $_POST['relu']);
        foreach (array_merge(mkow_projects('fr'), mkow_projects('en')) as $id) update_post_meta($id, 'mkow_google', in_array($id, $checked, true) ? '1' : '0');
    }
    do_action('litespeed_purge_all');
    wp_safe_redirect(admin_url('edit.php?post_type=realisation&page=mkow&fait=1'));
    exit;
});

function mkow_admin_page() {
    $live = mkow_is_live();
    $pages = mkow_data()['pages'];
    echo '<div class="wrap"><h1>Nouvelle page « Our Work / Nos réalisations »</h1>';
    if (isset($_GET['fait'])) echo '<div class="notice notice-success"><p>C’est enregistré.</p></div>';
    if (!$live && mkow_missing()) echo '<div class="notice notice-warning"><p>La nouvelle page n’est pas passée en ligne toute seule. Il manque : ' . esc_html(implode(', ', mkow_missing())) . '.</p></div>';
    echo '<p style="font-size:15px"><strong>' . ($live ? 'En ligne : tous les visiteurs voient la nouvelle page.' : 'Mode essai : vous seul (administrateur ou éditeur connecté) voyez la nouvelle page. Les visiteurs voient toujours l’ancienne.') . '</strong></p>';
    echo '<p><a class="button" href="' . esc_url(get_permalink($pages['fr'])) . '">Voir la page en français</a> <a class="button" href="' . esc_url(get_permalink($pages['en'])) . '">Voir la page en anglais</a> <a class="button" href="' . esc_url(add_query_arg('ancienne', '1', get_permalink($pages['fr']))) . '">Revoir l’ancienne page</a></p>';
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="mkow_switch"><input type="hidden" name="live" value="' . ($live ? '0' : '1') . '">';
    wp_nonce_field('mkow_switch');
    submit_button($live ? 'Remettre l’ancienne page' : 'Mettre la nouvelle page en ligne', $live ? 'secondary' : 'primary', 'go', false);
    echo '</form>';
    $names = get_option('mkow_names') === '1';
    echo '<h2 style="margin-top:32px">Ligne des noms de clients</h2><p>' . ($names ? 'Affichée' : 'Masquée') . ' sous la grille : ' . esc_html(implode(', ', mkow_data()['names'])) . '.</p>';
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="mkow_switch"><input type="hidden" name="names" value="' . ($names ? '0' : '1') . '">';
    wp_nonce_field('mkow_switch', '_wpnonce', true);
    submit_button($names ? 'Masquer cette ligne' : 'Afficher cette ligne', 'secondary', 'go', false);
    echo '</form><h2 style="margin-top:32px">Les projets</h2><p>Pour corriger un texte, ouvrez la fiche et remplissez la partie « Nouvelle page Our Work ». Une fiche reste hors de Google tant que « Texte relu » n’est pas coché.</p>';
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="mkow_switch"><input type="hidden" name="relu[]" value="0">';
    wp_nonce_field('mkow_switch', '_wpnonce', true);
    echo '<table class="widefat striped" style="max-width:1100px"><thead><tr><th>Projet</th><th>Lieu et année</th><th>Fiche française</th><th>Fiche anglaise</th></tr></thead><tbody>';
    foreach (mkow_projects('fr') as $id) {
        $p = mkow_project($id);
        $en = mkow_translation($id, 'en');
        $cell = function ($pid) {
            if (!$pid) return 'Traduction absente';
            return '<a href="' . esc_url(get_permalink($pid)) . '">Voir</a> · <a href="' . esc_url(get_edit_post_link($pid)) . '">Modifier</a><br><label><input type="checkbox" name="relu[]" value="' . (int) $pid . '"' . checked(mkow_is_approved($pid), true, false) . '> Texte relu</label>';
        };
        $missing = preg_match('/\b20\d\d\b/', $p['where']) ? '' : ' <em>(année à compléter)</em>';
        echo '<tr><td><strong>' . esc_html($p['title']) . '</strong><br>' . esc_html($p['subtitle']) . '</td><td>' . esc_html($p['where']) . $missing . '</td><td>' . $cell($id) . '</td><td>' . $cell($en) . '</td></tr>';
    }
    echo '</tbody></table>';
    submit_button('Enregistrer les textes relus', 'primary', 'go', false, ['style' => 'margin-top:16px']);
    echo '</form></div>';
}

// Rappel visible seulement par l'équipe, sur les nouvelles pages en mode essai.
add_action('wp_footer', function () {
    if (mkow_is_live() || (!mkow_is_grid() && !mkow_is_project())) return;
    echo '<p style="position:fixed;left:12px;bottom:12px;z-index:9999;margin:0;padding:8px 14px;background:#fff;color:#2d2e33;border:1px solid #2d2e33;font-size:14px;line-height:1.4">Mode essai : les visiteurs voient encore l’ancienne page.</p>';
}, 99);

// Champs facultatifs. Vides, ils laissent le texte préparé (affiché en gris).
add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) return;
    $f = function ($name, $label, $type, $more = []) { return array_merge(['key' => 'field_mkow_' . $name, 'name' => 'mkow_' . $name, 'label' => $label, 'type' => $type], $more); };
    acf_add_local_field_group([
        'key' => 'group_mkow', 'title' => 'Nouvelle page Our Work (facultatif)', 'menu_order' => 20,
        'fields' => [
            $f('titre', 'Titre court', 'text', ['instructions' => 'Le lieu pour un mariage, le nom de l’événement sinon. Vide : le texte gris est utilisé.', 'wrapper' => ['width' => 50]]),
            $f('soustitre', 'Sous-titre', 'text', ['wrapper' => ['width' => 50]]),
            $f('lieu', 'Lieu et année', 'text', ['wrapper' => ['width' => 50]]),
            $f('ordre', 'Position dans la grille', 'number', ['instructions' => '1 = en premier. Vide : ordre actuel.', 'wrapper' => ['width' => 50]]),
            $f('accroche', 'Phrase de présentation', 'textarea', ['rows' => 2, 'new_lines' => '']),
            $f('prestations', 'Prestations (une par ligne)', 'textarea', ['rows' => 6, 'new_lines' => '']),
            $f('couverture', 'Photo de couverture', 'image', ['return_format' => 'id', 'preview_size' => 'medium', 'instructions' => 'Vide : la photo déjà choisie.', 'wrapper' => ['width' => 50]]),
            $f('google', 'Texte relu : autoriser Google à montrer cette fiche', 'true_false', ['ui' => 1, 'default_value' => 0, 'wrapper' => ['width' => 50]]),
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'realisation']]],
    ]);
});

add_filter('acf/prepare_field', function ($field) {
    if (!is_array($field) || strpos((string) ($field['_name'] ?? ''), 'mkow_') !== 0 || !isset($field['placeholder'])) return $field;
    $id = get_the_ID();
    if (!$id || get_post_type($id) !== 'realisation') return $field;
    $p = mkow_project($id);
    $now = ['mkow_titre' => $p['title'], 'mkow_soustitre' => $p['subtitle'], 'mkow_lieu' => $p['where'], 'mkow_accroche' => $p['text'], 'mkow_prestations' => implode("\n", array_column($p['services'], 1))];
    if (isset($now[$field['_name']])) $field['placeholder'] = $now[$field['_name']];
    return $field;
});
