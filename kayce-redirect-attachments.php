<?php

/**
 * Plugin Name:       Kayce Redirect Attachment Pages
 * Plugin URI:        https://wpkayce.com
 * Description:       Redirect attachment pages to their parent post (or the file URL if no public parent). Prevents thin content and improves UX/SEO.
 * Version:           1.0.1
 * Author:            wpkayce
 * Author URI:        https://wpkayce.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Tested up to:      6.6
 * Text Domain:       kayce-redirect-attachments
 * Domain Path:       /languages
 */

if (! defined('ABSPATH')) {
    exit;
}

/** NEW: load settings file */
require_once __DIR__ . '/includes/settings.php';

/** NEW: helper to get settings with defaults */
function kayce_ra_get_settings(): array
{
    $defaults = ['target' => 'parent']; // 'parent' or 'file'
    $opts     = get_option('kayce_ra_settings', []);
    return is_array($opts) ? array_merge($defaults, $opts) : $defaults;
}

/**
 * Redirect attachment pages to parent (or file URL).
 *
 * Filters (still work, settings just set the default):
 * - 'kayce_attachment_redirect_target' (string) 'parent'|'file' (default from settings)
 * - 'kayce_attachment_redirect_status' (int)    HTTP code (default 301)
 * - 'kayce_attachment_redirect_fallback' (string) URL fallback (default home_url('/'))
 */
function kayce_redirect_attachments_run()
{
    // Only front-end attachment pages.
    if (is_admin() || ! is_attachment()) {
        return;
    }

    global $post;

    if (! $post || 'attachment' !== $post->post_type) {
        return;
    }


    $settings = kayce_ra_get_settings();
    $strategy = in_array($settings['target'], ['parent', 'file'], true) ? $settings['target'] : 'parent';
    $strategy = apply_filters('kayce_attachment_redirect_target', $strategy, $post);

    $target = '';

    if ('parent' === $strategy) {
        // Try parent first (must be publicly viewable & published)
        if (! empty($post->post_parent)) {
            $parent = get_post($post->post_parent);
            if ($parent && 'publish' === $parent->post_status && is_post_publicly_viewable($parent)) {
                $target = get_permalink($parent);
            }
        }
        // Fallback to file
        if (! $target) {
            $file = wp_get_attachment_url($post->ID);
            if ($file) {
                $target = $file;
            }
        }
    } else { // 'file'
        $file = wp_get_attachment_url($post->ID);
        if ($file) {
            $target = $file;
        }
        // Fallback to parent
        if (! $target && ! empty($post->post_parent)) {
            $parent = get_post($post->post_parent);
            if ($parent && 'publish' === $parent->post_status && is_post_publicly_viewable($parent)) {
                $target = get_permalink($parent);
            }
        }
    }

    // Final fallback: home.
    if (! $target) {
        $target = apply_filters('kayce_attachment_redirect_fallback', home_url('/'), $post);
    }

    // Avoid redirect loops.
    $current_url = get_permalink($post);
    if ($target && $target !== $current_url) {
        $status = (int) apply_filters('kayce_attachment_redirect_status', 301, $post, $target);
        wp_safe_redirect($target, $status);
        exit;
    }
}
add_action('template_redirect', 'kayce_redirect_attachments_run', 1);

/** Add a tiny settings page under Settings → Kayce Redirect */
function kayce_ra_action_links($links)
{
    $url = admin_url('options-general.php?page=kayce-redirect-attachments');
    $links[] = '<a href="' . esc_url($url) . '">' . esc_html__('Settings', 'kayce-redirect-attachments') . '</a>';
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'kayce_ra_action_links');
