<?php
/**
 * Devis en étapes : charge mk-devis-etapes.js/.css sur le site public.
 * Le script ne fait rien sur les pages sans formulaire CF7 876 (EN) ou 1044 (FR).
 *
 * Installation : copier mk-devis-etapes.js dans assets/js/, mk-devis-etapes.css dans assets/css/,
 * ce fichier dans inc/, puis ajouter dans functions.php :
 *     require get_template_directory() . '/inc/inc-devis-etapes.php';
 * Retour arrière : retirer cette ligne de functions.php.
 *
 * @package masterkey
 */
add_action('wp_enqueue_scripts', function () {
    if (is_admin()) return;
    $dir = get_template_directory();
    $uri = get_template_directory_uri();
    $css = '/assets/css/mk-devis-etapes.css';
    $js  = '/assets/js/mk-devis-etapes.js';
    if (file_exists($dir . $css)) wp_enqueue_style('mk-devis-etapes', $uri . $css, [], filemtime($dir . $css));
    if (file_exists($dir . $js))  wp_enqueue_script('mk-devis-etapes', $uri . $js, [], filemtime($dir . $js), true);
}, 20);
