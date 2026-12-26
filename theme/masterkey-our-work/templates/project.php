<?php
/**
 * Page d'un projet : grande photo, présentation, prestations, galerie, projet suivant.
 */

defined('ABSPATH') || exit;

$p     = mkow_project(get_queried_object_id());
$lang  = $p['lang'];
$data  = mkow_data();
$ids   = mkow_projects($lang);
$at    = array_search($p['id'], $ids, true);
$next  = count($ids) > 1 ? mkow_project($ids[($at === false ? 0 : $at + 1) % count($ids)]) : null;
$lead  = $p['id'] === $data['hero']['project'][$lang] ? $data['hero']['photo'] : $p['cover'];
$press = $p['id'] === $data['band'][$lang];
$total = count($p['gallery']);

$ratios = array_map(function ($photo) {
    $size = wp_get_attachment_metadata($photo);
    return !empty($size['width']) && !empty($size['height']) ? round($size['width'] / $size['height'], 3) : 1.5;
}, $p['gallery']);
$css = mkow_layout($ratios, 0, [3.2, 4, 1.95], [1.6, 2], false);

get_header();
?>
<div id="primary" class="site-main mkow mkow-project mk-no-anim">

    <p class="mkow-back"><a href="<?= esc_url(get_permalink($data['pages'][$lang])); ?>"><?= esc_html(mkow_t('back', $lang)); ?></a></p>

    <div<?= $p['tall'] ? ' class="mkow-tall"' : ''; ?>>
        <?php if ($lead) : ?>
        <div class="mkow-crop mkow-lead"><?= mkow_img($lead, $lang, '(max-width: 720px) 80vw, ' . ($p['tall'] ? '44vw' : '100vw'), true); ?></div>
        <?php endif; ?>

        <div class="mkow-about">
            <div>
                <h1><?= mkow_heading($p); ?></h1>
                <?php if ($p['where'] !== '') : ?><p class="mkow-where"><?= esc_html($p['where']); ?></p><?php endif; ?>
                <?php if ($p['text'] !== '') : ?><p class="mkow-text"><?= esc_html($p['text']); ?></p><?php endif; ?>
                <?php if ($p['video'] || $press) : ?>
                <p class="mkow-acts">
                    <?php if ($p['video']) : ?><a class="mkow-btn" href="https://www.youtube.com/watch?v=<?= esc_attr($p['video']); ?>" data-type="youtube" data-fancybox="mkow-video"><?= esc_html(mkow_t('watch', $lang)); ?></a><?php endif; ?>
                    <?php if ($press) : ?><a class="mkow-btn mkow-btn-line" href="<?= esc_url($data['band']['link']); ?>" target="_blank" rel="noopener"><?= esc_html(mkow_t('band_2', $lang)); ?></a><?php endif; ?>
                </p>
                <?php endif; ?>
            </div>
            <?php if ($p['services']) : ?>
            <div>
                <h2><?= esc_html(mkow_t('handled', $lang)); ?></h2>
                <ul role="list">
                    <?php foreach ($p['services'] as $s) : $link = $s[0] !== '' ? mkow_link($s[0], $lang) : ''; ?>
                    <li><?php if ($link) : ?><a href="<?= esc_url($link); ?>"><?= esc_html($s[1]); ?></a><?php else : ?><span><?= esc_html($s[1]); ?></span><?php endif; ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($p['page'] !== '') : ?><p class="mkow-more"><a href="<?= esc_url(mkow_link($p['page'], $lang)); ?>"><?= esc_html($data['links'][$p['page']][$lang === 'fr' ? 3 : 2]); ?></a></p><?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($total) : ?>
    <section>
        <h2 class="screen-reader-text"><?= esc_html(mkow_t('photos', $lang)); ?></h2>
        <ul class="mkow-gallery" role="list">
            <?php foreach ($p['gallery'] as $n => $photo) : ?>
            <li style="<?= esc_attr($css[$n]); ?>"><a href="<?= esc_url(wp_get_attachment_url($photo)); ?>" data-fancybox="mkow-photos" data-caption="<?= esc_attr(trim($p['title'] . ', ' . $p['subtitle'], ', ')); ?>"><span class="screen-reader-text"><?= esc_html(sprintf(mkow_t('open', $lang), $n + 1, $total)); ?></span><?= mkow_img($photo, $lang, mkow_sizes($css[$n])); ?></a></li>
            <?php endforeach; ?>
        </ul>
    </section>
    <?php endif; ?>

    <?php if ($next) : ?>
    <a class="mkow-crop mkow-next" href="<?= esc_url($next['url']); ?>">
        <?php if ($next['cover']) echo mkow_img($next['cover'], $lang, '100vw', false, ''); ?>
        <span><small><?= esc_html(mkow_t('next', $lang)); ?></small> <strong><?= esc_html($next['title']); ?></strong> <em><?= esc_html($next['subtitle']); ?></em></span>
    </a>
    <?php endif; ?>

    <?php include MKOW_DIR . 'templates/cta.php'; ?>
</div>
<?php
get_footer();
