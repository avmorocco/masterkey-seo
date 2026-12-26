<?php
/** Invitation à demander un devis. Variable : $lang. */
defined('ABSPATH') || exit;
$phone = mkow_data()['phone'];
?>
    <section class="mkow-cta">
        <div>
            <h2><?= esc_html(mkow_t('cta_t', $lang)); ?></h2>
            <p><?= esc_html(mkow_t('cta_p', $lang)); ?></p>
        </div>
        <p class="mkow-acts">
            <a class="mkow-btn mkow-btn-white" href="<?= esc_url(mkow_link('contact', $lang)); ?>"><?= esc_html(mkow_t('cta_b', $lang)); ?></a>
            <a class="mkow-btn mkow-btn-line" href="<?= esc_url($phone[0], ['tel']); ?>"><?= esc_html($phone[1]); ?></a>
        </p>
    </section>
