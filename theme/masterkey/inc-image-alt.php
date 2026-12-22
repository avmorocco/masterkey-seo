<?php
/**
 * Image alt texts (SEO + accessibility) in both languages.
 *
 * Polylang does not translate the media library here, so one image has one alt text.
 * This file adds:
 *  - a field "Texte alternatif (FR)" in the media library (next to the normal alt = English)
 *  - mk_alt($id): the alt of an image in the language of the current page
 *  - on display, images with an empty alt get the library alt of the current language,
 *    and on French pages the English library alt is replaced by the French one.
 *    An alt typed by hand in a page is never overwritten.
 *
 * @package masterkey
 */

const MK_ALT_FR_KEY = '_mk_alt_fr';

function mk_is_fr() {
    return function_exists('pll_current_language') && pll_current_language() === 'fr';
}

/** Alt text of an attachment in the language of the current page ('' if none). */
function mk_alt($attachment_id) {
    $attachment_id = (int) $attachment_id;
    if (!$attachment_id) return '';
    $en = trim((string) get_post_meta($attachment_id, '_wp_attachment_image_alt', true));
    if (mk_is_fr()) {
        $fr = trim((string) get_post_meta($attachment_id, MK_ALT_FR_KEY, true));
        if ($fr !== '') return $fr;
    }
    return $en;
}

/* ---------------------------------------------------------------
   Media library: "Texte alternatif (FR)" field
   --------------------------------------------------------------- */
add_filter('attachment_fields_to_edit', function ($fields, $post) {
    if (!wp_attachment_is_image($post->ID)) return $fields;
    $fields['mk_alt_fr'] = [
        'label' => 'Texte alternatif (FR)',
        'input' => 'text',
        'value' => get_post_meta($post->ID, MK_ALT_FR_KEY, true),
        'helps' => 'Utilisé sur les pages en français. Le champ « Texte alternatif » ci-dessus est utilisé en anglais.',
    ];
    return $fields;
}, 10, 2);

add_filter('attachment_fields_to_save', function ($post, $attachment) {
    if (isset($attachment['mk_alt_fr'])) {
        update_post_meta($post['ID'], MK_ALT_FR_KEY, sanitize_text_field(wp_unslash($attachment['mk_alt_fr'])));
    }
    return $post;
}, 10, 2);

/** REST: `meta._mk_alt_fr` on /wp/v2/media, to check and fill the French alt texts in batches. */
add_action('init', function () {
    register_post_meta('attachment', MK_ALT_FR_KEY, [
        'type' => 'string',
        'single' => true,
        'show_in_rest' => true,
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback' => function ($allowed, $meta_key, $post_id) {
            return current_user_can('edit_post', $post_id);
        },
    ]);
});

/* ---------------------------------------------------------------
   Display
   --------------------------------------------------------------- */

/** Should the alt of this image be replaced? (empty, or the English library alt on a French page) */
function mk_alt_needs_swap($current, $attachment_id) {
    $current = trim((string) $current);
    if ($current === '') return true;
    if (mk_is_fr()) {
        $en = trim((string) get_post_meta($attachment_id, '_wp_attachment_image_alt', true));
        return $en !== '' && $current === $en;
    }
    return false;
}

// Images printed by wp_get_attachment_image() / the_post_thumbnail() (hero, cards, réalisations…)
add_filter('wp_get_attachment_image_attributes', function ($attr, $attachment) {
    if (is_admin()) return $attr;
    if (!empty($attr['data-mk-decorative'])) { unset($attr['data-mk-decorative']); return $attr; }   // explicitly decorative
    if (mk_alt_needs_swap($attr['alt'] ?? '', $attachment->ID)) {
        $alt = mk_alt($attachment->ID);
        if ($alt !== '') $attr['alt'] = $alt;
    }
    return $attr;
}, 20, 2);

// Images inside page/post content (image blocks, galleries)
add_filter('wp_content_img_tag', function ($tag, $context, $attachment_id) {
    if (!$attachment_id || is_admin()) return $tag;
    $current = preg_match('/\salt="([^"]*)"/', $tag, $m) ? html_entity_decode($m[1], ENT_QUOTES) : '';
    if (!mk_alt_needs_swap($current, $attachment_id)) return $tag;
    $alt = mk_alt($attachment_id);
    if ($alt === '') return $tag;
    $attr = 'alt="' . esc_attr($alt) . '"';
    return preg_match('/\salt="[^"]*"/', $tag)
        ? preg_replace('/\salt="[^"]*"/', ' ' . $attr, $tag, 1)
        : preg_replace('/^<img\b/', '<img ' . $attr, $tag, 1);
}, 20, 3);

// Yoast structured data: caption of the main image in the language of the page
add_filter('wpseo_schema_imageobject', function ($data) {
    if (!mk_is_fr() || empty($data['caption'])) return $data;
    $id = (int) get_post_thumbnail_id(get_queried_object_id());
    if ($id && mk_alt_needs_swap(html_entity_decode($data['caption'], ENT_QUOTES), $id)) {
        $alt = mk_alt($id);
        if ($alt !== '') $data['caption'] = $alt;
    }
    return $data;
});

/** For templates that only have an image URL (ACF fields returning a URL). */
function mk_alt_from_url($url, $fallback = '') {
    $id = $url ? attachment_url_to_postid($url) : 0;
    $alt = $id ? mk_alt($id) : '';
    return $alt !== '' ? $alt : $fallback;
}
