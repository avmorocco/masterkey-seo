<?php
$espace_desktop = get_field('space_desktop');
$espace_mobile = get_field('space_mobile');
// Numéro d'ordre dans la page : unique dans la page et identique à chaque visite.
// (uniqid() changeait le CSS à chaque visite et créait un nouveau fichier CSS dans le cache.)
$GLOBALS['mk_espace_n'] = ($GLOBALS['mk_espace_n'] ?? 0) + 1;
$id_personnalise = 'bloc-espace-' . $GLOBALS['mk_espace_n'];

// Condition pour afficher le bloc espace uniquement si les espaces existent
if($espace_desktop && $espace_mobile): ?>
    <style type="text/css">
        .acf-block-preview .block-espace--gute{
            background: #0000001a;
        }
        #<?php echo esc_attr($id_personnalise); ?> {
            height: <?php echo esc_html($espace_desktop); ?>px;
        }
        @media(max-width: 993px){
            #<?php echo esc_attr($id_personnalise); ?> {
                height: <?php echo esc_html($espace_mobile); ?>px;
            }
        }
    </style>
    <div id="<?php echo esc_attr($id_personnalise); ?>" class="block-espace--gute"></div>
<?php endif; ?>
