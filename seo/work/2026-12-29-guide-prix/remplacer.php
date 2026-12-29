<?php
// php remplacer.php <copie locale de WordPress> <dossier de l'extension du guide> : lit {id: contenu}, rend {id: [contenu, résultats, texte lisible]}.
$_SERVER['HTTP_HOST'] = 'localhost'; $_SERVER['REQUEST_URI'] = '/';
require $argv[1] . '/wp-load.php';
define('MKGP_DIR', $argv[2] . '/');
if (!function_exists('mkgp_replace')) { require MKGP_DIR . 'inc/textes.php'; require MKGP_DIR . 'inc/publier.php'; }
$out = [];
foreach (json_decode(stream_get_contents(STDIN), true) as $id => $content) {
    $results = [];
    foreach (mkgp_changes()[$id][2] as [$what, $old, $new]) { [$content, $result] = mkgp_replace($content, $old, $new); $results[] = "$what : $result"; }
    $out[$id] = [$content, $results, mkgp_words($content)];
}
echo json_encode($out, JSON_UNESCAPED_UNICODE);
