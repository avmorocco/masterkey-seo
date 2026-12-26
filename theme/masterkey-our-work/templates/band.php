<?php
/** Bandeau « Vogue India », dans la suite des projets. Variables : $band, $lang, $data. */
defined('ABSPATH') || exit;
$b = mkow_project($band);
?>
            <li class="mkow-band" data-cat="<?= esc_attr($b['cat']); ?>">
                <div class="mkow-crop"><?= mkow_img($data['band']['photo'], $lang, '(max-width: 720px) 80vw, 56vw'); ?></div>
                <div>
                    <h2><?= esc_html(mkow_t('band_t', $lang)); ?></h2>
                    <p><?= esc_html(mkow_t('band_p', $lang)); ?></p>
                    <p class="mkow-acts">
                        <a class="mkow-btn" href="<?= esc_url($b['url']); ?>"><?= esc_html(mkow_t('band_1', $lang)); ?></a>
                        <a class="mkow-btn mkow-btn-line" href="<?= esc_url($data['band']['link']); ?>" target="_blank" rel="noopener"><?= esc_html(mkow_t('band_2', $lang)); ?></a>
                    </p>
                </div>
            </li>
