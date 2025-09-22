=== Kayce Attachments & External Links ===
Contributors: wpkayce
Tags: attachments, media, redirect, external links, seo, usability
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Redirect attachment pages to their parent post or file URL, and open external links in a new tab with safe rel attributes. Small, fast, and configurable.

== Description ==

**Two tiny fixes in one plugin:**

1. **Attachment pages redirect**  
   - If an attachment has a **public parent post**, redirect there.  
   - Otherwise redirect to the **file URL**.  
   - Customize default strategy (Parent/File) in Settings.

2. **External links handler**  
   - Open **external links** in a **new tab** and add `rel` attributes (`nofollow noopener ugc` by default).  
   - Internal links are untouched.  
   - You can change target/rel in Settings.

**Filters (developers):**
- `kayce_attachment_redirect_target`: `'parent'|'file'`
- `kayce_attachment_redirect_status`: HTTP code (default `301`)
- `kayce_attachment_redirect_fallback`: string URL
- `kayce_extlinks_target`: `'_blank'|'_self'`
- `kayce_extlinks_rel`: string, e.g. `'nofollow noopener ugc'`

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/` or install via Plugins → Add New.
2. Activate the plugin.
3. Go to **Settings → Kayce Basics** to configure.

== Frequently Asked Questions ==

= Can I disable the external links feature? =
Yes—uncheck the External links handler in **Settings → Kayce Basics**.

= Will this change internal links? =
No. Only links pointing to a different host are affected.

= Can I use 302 instead of 301 for redirects? =
Use the filter: add_filter( 'kayce_attachment_redirect_status', fn() => 302 );

== Changelog ==
= 1.1.0 =
* Add external links handler and Settings page. Rename to “Kayce Attachments & External Links”.

= 1.0.1 =
* (Previous) Added settings to choose Parent or File for redirects.

= 1.0.0 =
* Initial release: redirect attachment pages.

== Upgrade Notice ==
= 1.1.0 =
Adds external links handler and settings page.