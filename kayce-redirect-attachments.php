<?php

/**
 * Plugin Name:       Kayce Attachments & External Links
 * Plugin URI:        https://wpkayce.com
 * Description:       Redirect attachment pages to the parent or file URL, and open external links in a new tab with safe rel attributes. Small, fast, and configurable.
 * Version:           1.1.0
 * Author:            wpkayce
 * Author URI:        https://wpkayce.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Tested up to:      6.6
 * Text Domain:       kayce-attachments-extlinks
 * Domain Path:       /languages
 */

if (! defined('ABSPATH')) exit;

/**
 * Settings helper with defaults.
 * - 'target'           : 'parent'|'file' (redirect strategy for attachments)
 * - 'extlinks_enabled' : bool
 * - 'extlinks_target'  : '_blank'|'_self'
 * - 'extlinks_rel'     : string (space-separated rel tokens)
 */
function kayce_basics_get_settings(): array
{
    $defaults = [
        'target'           => 'parent',
        'extlinks_enabled' => true,
        'extlinks_target'  => '_blank',
        'extlinks_rel'     => 'nofollow noopener ugc',
    ];
    $opts = get_option('kayce_basics_settings', []);
    return is_array($opts) ? array_merge($defaults, $opts) : $defaults;
}

/** Optional migration from older single-feature plugin option key */
add_action('init', function () {
    $new = get_option('kayce_basics_settings', null);
    $old = get_option('kayce_ra_settings', null);
    if (null === $new && is_array($old)) {
        $map = ['target' => (in_array($old['target'] ?? 'parent', ['parent', 'file'], true) ? $old['target'] : 'parent')];
        update_option('kayce_basics_settings', $map);
    }
}, 1);

/** Includes */
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/redirect.php';
require_once __DIR__ . '/includes/extlinks.php';

/** "Settings" quick link */
add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    $url = admin_url('options-general.php?page=kayce-basics');
    $links[] = '<a href="' . esc_url($url) . '">' . esc_html__('Settings', 'kayce-attachments-extlinks') . '</a>';
    return $links;
});
