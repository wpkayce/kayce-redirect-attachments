<?php
if (! defined('ABSPATH')) exit;

/** Helper: determine if URL is external to site host */
function kayce_basics_is_external(string $url): bool
{
    $home = home_url();
    if (0 === strpos($url, '//')) {
        $url = (is_ssl() ? 'https:' : 'http:') . $url;
    }
    $host_link = parse_url($url, PHP_URL_HOST);
    $host_site = parse_url($home, PHP_URL_HOST);
    return $host_link && $host_site && (strtolower($host_link) !== strtolower($host_site));
}

/** Filter post content */
add_filter('the_content', function ($html) {
    $settings = kayce_basics_get_settings();
    if (empty($settings['extlinks_enabled'])) return $html;
    if (empty($html) || false === stripos($html, '<a ')) return $html;

    $rel_default = apply_filters('kayce_extlinks_rel', $settings['extlinks_rel']);
    $target_attr = apply_filters('kayce_extlinks_target', $settings['extlinks_target']);

    $prev = libxml_use_internal_errors(true);
    $dom  = new DOMDocument();
    $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
    $links = $dom->getElementsByTagName('a');

    foreach ($links as $a) {
        $href = $a->getAttribute('href');
        if (! $href || '#' === $href[0]) continue;
        if (! kayce_basics_is_external($href)) continue;

        if ($target_attr) {
            $a->setAttribute('target', $target_attr);
        }
        $current_rel = trim($a->getAttribute('rel'));
        $wanted_rel = trim($rel_default);
        if ($wanted_rel) {
            $merged = trim($current_rel . ' ' . $wanted_rel);
            $merged = preg_replace('/\s+/', ' ', $merged);
            $a->setAttribute('rel', $merged);
        }
    }

    $body = $dom->getElementsByTagName('body')->item(0);
    $out = '';
    foreach ($body->childNodes as $child) {
        $out .= $dom->saveHTML($child);
    }
    libxml_clear_errors();
    libxml_use_internal_errors($prev);

    return $out;
}, 15);
