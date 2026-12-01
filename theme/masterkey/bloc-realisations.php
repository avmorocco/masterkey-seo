<?php
/**
 * Bloc Réalisations — filters + grid of project cards (cross-fading photos, lightbox on click).
 * Projects come from the "realisation" post type (current language with Polylang).
 */
$show_filters = get_field('afficher_filtres');
$show_filters = ($show_filters === null) ? true : (bool) $show_filters;
$limit = (int) get_field('nombre');
$lang  = function_exists('pll_current_language') ? pll_current_language() : '';
$is_fr = ($lang === 'fr');

$query_args = [
    'post_type'      => 'realisation',
    'post_status'    => 'publish',
    'posts_per_page' => $limit > 0 ? $limit : -1,
    'meta_query'     => ['annee_clause' => ['key' => 'annee', 'compare' => 'EXISTS']],
    'orderby'        => ['annee_clause' => 'DESC', 'menu_order' => 'ASC', 'date' => 'DESC'],
    'no_found_rows'  => true,
];
if ($lang) $query_args['lang'] = $lang;
$projects = new WP_Query($query_args);

// projects without a year are still listed (after the others)
if ($projects->post_count < ($limit > 0 ? $limit : PHP_INT_MAX)) {
    $no_year = get_posts(array_merge($query_args, [
        'meta_query' => [['key' => 'annee', 'compare' => 'NOT EXISTS']],
        'orderby'    => ['menu_order' => 'ASC', 'date' => 'DESC'],
        'fields'     => 'ids',
    ]));
} else {
    $no_year = [];
}
$ids = array_merge(wp_list_pluck($projects->posts, 'ID'), $no_year);
if ($limit > 0) $ids = array_slice($ids, 0, $limit);

$block_id = 'mk-real-' . ($block['id'] ?? uniqid());

if (!$ids) {
    if (!empty($is_preview)) echo '<p style="padding:20px;border:1px dashed #ccc">Aucune réalisation publiée pour cette langue. Ajoutez-en dans le menu « Réalisations ».</p>';
    return;
}

// Categories actually used by the listed projects
$used_terms = [];
foreach ($ids as $pid) {
    foreach ((array) get_the_terms($pid, 'type_realisation') as $t) {
        if ($t && !is_wp_error($t)) $used_terms[$t->slug] = $t->name;
    }
}
asort($used_terms);
?>
<?php
// Folders (fixed order) — always shown, even when empty
$folder_def = $is_fr
    ? ['mice-fr' => 'MICE', 'mariages' => 'Mariages', 'soirees-privees' => 'Soirées privées']
    : ['mice' => 'MICE', 'weddings' => 'Weddings', 'private-parties' => 'Private Parties'];
$folders = [];
foreach ($folder_def as $fslug => $fname) {
    $ft = get_term_by('slug', $fslug, 'type_realisation');
    $folders[$fslug] = ['name' => $ft ? $ft->name : $fname, 'count' => 0, 'cover' => 0];
}
foreach ($ids as $pid) {
    $pterms = get_the_terms($pid, 'type_realisation');
    if (!$pterms || is_wp_error($pterms)) continue;
    foreach ($pterms as $pt) {
        if (!isset($folders[$pt->slug])) continue;
        $folders[$pt->slug]['count']++;
        if (!$folders[$pt->slug]['cover']) {
            $ph = get_post_meta($pid, 'galerie', true);
            $ph = is_array($ph) ? array_values(array_filter(array_map('intval', $ph))) : [];
            $folders[$pt->slug]['cover'] = $ph ? $ph[0] : (int) get_post_thumbnail_id($pid);
        }
    }
}
$use_folders = $show_filters;
?>
<div class="bloc-realisations" id="<?= esc_attr($block_id); ?>">

    <?php if ($use_folders) : ?>
    <div class="mk-real-folders">
        <?php foreach ($folders as $fslug => $f) : ?>
        <button type="button" class="mk-real-folder<?= $f['count'] ? '' : ' is-empty'; ?>" data-folder="<?= esc_attr($fslug); ?>" data-name="<?= esc_attr($f['name']); ?>">
            <span class="mk-real-folder-cover"><?php if ($f['cover']) echo wp_get_attachment_image($f['cover'], 'large', false, ['loading' => 'lazy', 'alt' => '', 'sizes' => '(min-width: 1200px) 400px, (min-width: 768px) 50vw, 100vw']); ?></span>
            <span class="mk-real-folder-label">
                <span class="mk-real-folder-name"><?= esc_html($f['name']); ?></span>
                <span class="mk-real-folder-count"><?php
                    if ($f['count']) echo (int) $f['count'] . ' ' . ($is_fr ? ($f['count'] > 1 ? 'événements' : 'événement') : ($f['count'] > 1 ? 'events' : 'event'));
                    else echo $is_fr ? 'Bientôt' : 'Coming soon';
                ?></span>
            </span>
        </button>
        <?php endforeach; ?>
    </div>
    <div class="mk-real-folderbar" hidden>
        <button type="button" class="mk-real-back">&larr; <?= $is_fr ? 'Tous les dossiers' : 'All folders'; ?></button>
        <h2 class="mk-real-folder-title"></h2>
    </div>
    <p class="mk-real-empty" hidden><?= $is_fr ? 'De nouvelles réalisations arrivent bientôt dans ce dossier.' : 'New projects are coming soon in this folder.'; ?></p>
    <?php endif; ?>

    <div class="mk-real-grid"<?= $use_folders ? ' hidden' : ''; ?>>
        <?php foreach ($ids as $pid) :
            $photos = get_post_meta($pid, 'galerie', true);
            $photos = is_array($photos) ? array_values(array_filter(array_map('intval', $photos))) : [];
            if (!$photos && has_post_thumbnail($pid)) $photos = [get_post_thumbnail_id($pid)];
            if (!$photos) continue;

            $title = get_the_title($pid);
            $ville = get_post_meta($pid, 'ville', true);
            $annee = get_post_meta($pid, 'annee', true);
            $terms = get_the_terms($pid, 'type_realisation');
            $terms = ($terms && !is_wp_error($terms)) ? $terms : [];
            $cat_slugs = implode(' ', wp_list_pluck($terms, 'slug'));
            $cat_names = implode(' · ', wp_list_pluck($terms, 'name'));
            $meta = implode(' · ', array_filter([$ville, $annee]));
            $gallery = 'real-' . $pid;
        ?>
        <article class="mk-real-card" data-cat="<?= esc_attr($cat_slugs); ?>">
            <a class="mk-real-media" href="<?= esc_url(wp_get_attachment_image_url($photos[0], 'large')); ?>"
               data-fancybox="<?= esc_attr($gallery); ?>" data-caption="<?= esc_attr(trim($title . ($meta ? ' — ' . $meta : ''))); ?>"
               aria-label="<?= esc_attr(($is_fr ? 'Voir les photos : ' : 'View photos: ') . $title); ?>">
                <span class="mk-real-slides">
                    <?php foreach ($photos as $n => $img_id) :
                        echo wp_get_attachment_image($img_id, 'large', false, [
                            'class'   => 'mk-real-slide' . ($n === 0 ? ' is-active' : ''),
                            'alt'     => $n === 0 ? $title : '',
                            'loading' => 'lazy',
                            'sizes'   => '(min-width: 1200px) 400px, (min-width: 768px) 50vw, 100vw',
                        ]);
                    endforeach; ?>
                </span>
                <?php if (count($photos) > 1) : ?>
                <span class="mk-real-count" aria-hidden="true"><?= count($photos); ?> <?= $is_fr ? 'photos' : 'photos'; ?></span>
                <?php endif; ?>
            </a>
            <?php // the other photos of the gallery, for the lightbox only
            foreach (array_slice($photos, 1) as $img_id) : ?>
            <a href="<?= esc_url(wp_get_attachment_image_url($img_id, 'large')); ?>" data-fancybox="<?= esc_attr($gallery); ?>"
               data-caption="<?= esc_attr(trim($title . ($meta ? ' — ' . $meta : ''))); ?>" hidden></a>
            <?php endforeach; ?>

            <div class="mk-real-caption">
                <?php if ($cat_names) : ?><span class="mk-real-cat"><?= esc_html($cat_names); ?></span><?php endif; ?>
                <h3 class="mk-real-title"><?= esc_html($title); ?></h3>
                <?php if ($meta) : ?><p class="mk-real-meta"><?= esc_html($meta); ?></p><?php endif; ?>
                <?php $desc = has_excerpt($pid) ? wp_strip_all_tags(get_the_excerpt($pid)) : '';
                if ($desc) : ?><p class="mk-real-desc"><?= esc_html($desc); ?></p><?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</div>
