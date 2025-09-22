<?php
if (! defined('ABSPATH')) exit;

/**
 * Redirect attachment pages to parent or file URL.
 * Filters remain for devs:
 * - kayce_attachment_redirect_target  : 'parent'|'file'
 * - kayce_attachment_redirect_status  : HTTP int, default 301
 * - kayce_attachment_redirect_fallback: string URL
 */
add_action('template_redirect', function () {
    if (is_admin() || ! is_attachment()) return;

    global $post;
    if (! $post || 'attachment' !== $post->post_type) return;

    $settings = kayce_basics_get_settings();
    $strategy = in_array($settings['target'], ['parent', 'file'], true) ? $settings['target'] : 'parent';
    $strategy = apply_filters('kayce_attachment_redirect_target', $strategy, $post);

    $target = '';

    if ('parent' === $strategy) {
        if (! empty($post->post_parent)) {
            $parent = get_post($post->post_parent);
            if ($parent && 'publish' === $parent->post_status && is_post_publicly_viewable($parent)) {
                $target = get_permalink($parent);
            }
        }
        if (! $target) {
            $file = wp_get_attachment_url($post->ID);
            if ($file) $target = $file;
        }
    } else {
        $file = wp_get_attachment_url($post->ID);
        if ($file) $target = $file;
        if (! $target && ! empty($post->post_parent)) {
            $parent = get_post($post->post_parent);
            if ($parent && 'publish' === $parent->post_status && is_post_publicly_viewable($parent)) {
                $target = get_permalink($parent);
            }
        }
    }

    if (! $target) {
        $target = apply_filters('kayce_attachment_redirect_fallback', home_url('/'), $post);
    }

    $current_url = get_permalink($post);
    if ($target && $target !== $current_url) {
        $status = (int) apply_filters('kayce_attachment_redirect_status', 301, $post, $target);
        wp_safe_redirect($target, $status);
        exit;
    }
}, 1);
