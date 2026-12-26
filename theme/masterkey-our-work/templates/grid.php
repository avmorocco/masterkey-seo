<?php
/**
 * Grille « Our Work / Nos réalisations » : photo d'ouverture, filtres, projets en rangées de même hauteur.
 */

defined('ABSPATH') || exit;

$data = mkow_data();
$lang = mkow_lang();
$ids  = mkow_projects($lang);
$hero = $data['hero'];
$band = in_array($data['band'][$lang], $ids, true) ? $data['band'][$lang] : 0;

// Le projet du bandeau n'est pas répété en carte ; un projet sans photo n'est pas affiché.
$cards  = array_values(array_filter($ids, function ($id) use ($band) { return $id !== $band && mkow_project($id)['cover']; }));
$ratios = array_map(function ($id) { return mkow_project($id)['tall'] ? 0.8 : 1.8; }, $cards);
$stop   = $band ? array_sum(array_slice(mkow_rows($ratios, 2.9, 3), 0, 3)) : 0;
$css    = mkow_layout($ratios, $stop);
$used   = array_unique(array_map(function ($id) { return mkow_project($id)['cat']; }, $ids));
$title  = get_the_title($data['pages'][$lang]);

get_header();
?>
<div id="primary" class="site-main mkow mkow-list mk-no-anim">

    <section class="mkow-crop mkow-hero">
        <?= mkow_img($hero['photo'], $lang, '100vw', true); ?>
        <div>
            <div>
                <h1><?= esc_html($title); ?></h1>
                <p><?= esc_html(mkow_t('intro', $lang)); ?></p>
            </div>
            <?php if (get_post_status($hero['project'][$lang]) === 'publish') : ?>
            <a href="<?= esc_url(get_permalink($hero['project'][$lang])); ?>"><?= esc_html(mkow_t('pictured', $lang)); ?></a>
            <?php endif; ?>
        </div>
    </section>

    <div class="mkow-work">
        <div class="mkow-filters">
            <div role="group" aria-label="<?= esc_attr(mkow_t('filter', $lang)); ?>">
                <button type="button" data-filter="" aria-pressed="true"><?= esc_html(mkow_t('all', $lang)); ?></button>
                <?php foreach ($data['filters'] as $f) : if (!in_array($f[$lang], $used, true)) continue; ?>
                <button type="button" data-filter="<?= esc_attr($f[$lang]); ?>" data-also="<?= esc_attr($f[$lang === 'fr' ? 'en' : 'fr']); ?>" aria-pressed="false"><?= esc_html($f['label'][$lang]); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="screen-reader-text" role="status" data-one="<?= esc_attr(mkow_t('shown1', $lang)); ?>" data-many="<?= esc_attr(mkow_t('shown', $lang)); ?>"></p>
        </div>

        <noscript><style>.mkow-filters { display: none; }</style></noscript>

        <ul class="mkow-grid" role="list">
            <?php foreach ($cards as $n => $id) : $p = mkow_project($id);
                if ($band && $n === $stop) include MKOW_DIR . 'templates/band.php'; ?>
            <li class="mkow-card" data-cat="<?= esc_attr($p['cat']); ?>" data-r="<?= esc_attr(mkow_num($ratios[$n])); ?>" style="<?= esc_attr($css[$n]); ?>">
                <div class="mkow-crop">
                    <?= mkow_img($p['cover'], $lang, mkow_sizes($css[$n])); ?>
                    <?php if ($p['video']) : ?><span><?= esc_html(mkow_t('video', $lang)); ?></span><?php endif; ?>
                </div>
                <h2><a href="<?= esc_url($p['url']); ?>"><?= mkow_heading($p); ?></a></h2>
                <?php if ($p['where'] !== '') : ?><p><?= esc_html($p['where']); ?></p><?php endif; ?>
            </li>
            <?php endforeach;
            if ($band && $stop >= count($cards)) include MKOW_DIR . 'templates/band.php'; ?>
        </ul>
    </div>

    <?php if (get_option('mkow_names') === '1') : ?>
    <section class="mkow-names">
        <h2><?= esc_html(mkow_t('names', $lang)); ?></h2>
        <ul role="list"><?php foreach ($data['names'] as $name) echo '<li>' . esc_html($name) . '</li>'; ?></ul>
    </section>
    <?php endif; ?>

    <nav class="mkow-services" aria-labelledby="mkow-services">
        <h2 id="mkow-services"><?= esc_html(mkow_t('services', $lang)); ?></h2>
        <ul><?php foreach (['sound', 'light', 'led', 'stage', 'interpret', 'video', 'production'] as $key) echo '<li><a href="' . esc_url(mkow_link($key, $lang)) . '">' . esc_html($data['links'][$key][$lang === 'fr' ? 3 : 2]) . '</a></li>'; ?></ul>
    </nav>

    <?php include MKOW_DIR . 'templates/cta.php'; ?>
</div>
<?php
get_footer();
