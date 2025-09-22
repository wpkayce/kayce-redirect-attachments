=== Kayce Redirect Attachment Pages ===
Contributors: wpkayce
Tags: attachments, media, redirect, seo
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Redirect attachment pages to their parent post (or the file URL if no public parent). Prevents thin content and improves UX/SEO.

== Description ==

WordPress creates "attachment pages" for media items. These pages are often thin content.  
This plugin redirects attachment pages to the parent post (when public), or to the original file URL if there is no public parent.  
If neither is available, we redirect to the site homepage.

**No settings.** Clean and fast. Behavior can be changed via filters.

**Filters:**
* `kayce_attachment_redirect_target`: `'parent'` (default) or `'file'`
* `kayce_attachment_redirect_status`: HTTP code (default `301`)
* `kayce_attachment_redirect_fallback`: URL fallback (default `home_url('/')`)

== Installation ==

1. Upload the `kayce-redirect-attachments` folder to `/wp-content/plugins/`.
2. Activate the plugin through **Plugins → Installed Plugins**.
3. Done. Visit any attachment page and you’ll be redirected.

== Frequently
= Can I redirect to the file URL instead of the parent by default? =
Yes. Add this to your theme’s `functions.php` or a mu-plugin:
add_filter( 'kayce_attachment_redirect_target', function( $strategy ) {
return 'file';
} );

= Can I use a 302 instead of 301? =
add_filter( 'kayce_attachment_redirect_status', fn() => 302 );

= How do I set a custom fallback URL? =
add_filter( 'kayce_attachment_redirect_fallback', function( $url ) {
return home_url( '/media/' );
} );


== Changelog ==
= 1.0.0 =
* Initial release.

== Upgrade Notice ==
= 1.0.0 =
Initial release.

