# Installation & Deployment

Custom **classic** WordPress theme. No build step. No page builders. No external
dependencies beyond WordPress itself.

## Requirements
- **WordPress 6.0+** (tested on **7.1.5**)
- **PHP 8.0+** (tested on **8.2** runtime; lint-clean on 8.4)
- Standard MySQL/MariaDB (LocalWP: **MySQL 8.4**)
- **No required plugins.** See `REQUIRED-PLUGINS.md`.
- Web server serving `wp-content/themes/novaldy-custom` (nginx + PHP-FPM in
  LocalWP). The only external fetch is the **Oxanium** webfont from Google
  Fonts; it degrades to system fonts offline. No CDN JS/CSS.

## 1. LocalWP (this environment)
The existing LocalWP site is used as-is. **No new WordPress instance, no Docker,
no DB replacement, no LocalWP infrastructure changes.**

1. Copy the `novaldy-custom/` folder into
   `app/public/wp-content/themes/`.
   (Here it is developed at `app/public/wp-content/themes/novaldy-custom/`.)
2. Start the site in **LocalWP** (it manages nginx + PHP-FPM + MySQL).
3. **WordPress Admin > Appearance > Themes > Novaldy Custom > Activate.**
   (Equivalent CLI: `wp theme activate novaldy-custom`.)

## 2. Create + assign the Homepage
1. **Pages > Add New**, title **"Homepage"**, Publish.
   (If seeding via CLI, `wp post create --post_type=page --post_status=publish
   --post_title=Homepage`.)
2. **Settings > Reading > Your homepage displays > A static page >
   Homepage:** choose **Homepage**. Save.

## 3. Navigation
1. **Appearance > Menus.**
2. Create a menu; add items; assign to **Primary Navigation**.
   (Optional footer menus: `Footer Quick Links`, `Footer Useful Links`,
   `Footer Legal Links`, `Social Media Links`. **If a Homepage repeater has
   content, it takes precedence**; menus are fallback.)
3. Uppercase styling + active-green are automatic.

## 4. Logo + global settings
- **Appearance > Customize > Site Identity > Logo** (or site name fallback).
- **Appearance > Customize > Global Theme Settings:** global colors
  (defaults = provided reference palette) + container width + base font size.
  **Only global settings here; no page content.**

## 5. Edit homepage content
Open **Pages > Homepage**. Meta-boxes per section (nothing is hardcoded in PHP):

- **Section 1 — Header / Navigation:** CTA label/url; WhatsApp/contact label+url.
- **Section 2 — Hero + Free Quote:** eyebrow; headline (wrap green words in
  `<mark>…</mark>`); description; **3 benefits**; 2 CTAs; full form labels +
  placeholders; **project-type options** (repeater); submit label; privacy note.
- **Section 3:** heading; supporting; **6** service cards (icon/title/desc).
- **Section 4:** heading; supporting; **5** process cards (icon/title/desc).
- **Section 5:** heading; supporting; **6** advantage items in one panel.
- **Section 6:** heading; supporting; CTA panel; **2** pricing cards
  (name/price/billing/note/**decorative image**/**feature checklist
  repeater**/CTA).
- **Section 7:** heading; supporting; prev/next labels; **project cards**
  (image via **Media Library**, title, description, metric label+value, url).
- **Section 8:** heading; supporting; **6** security cards.
- **Section 9:** heading; description; **trust indicators**; **4** statistics
  (icon/value/label; never a 5th; nothing invented).
- **Section 10 — Footer:** description; social; Quick/Useful/Legal links;
  contact (phone/email/address/hours); headings; copyright. **Footer content is
  on Homepage, not Customizer.**

Repeatable groups have **Add item / Remove**. Images use the **WordPress Media
Library**. All output is escaped; input sanitized; save uses **nonce +
capability checks**.

## 6. Quote form
No configuration required. Submissions POST to `admin-post.php`, are validated +
sanitized, stored as **Dashboard > Quote Requests** (`nvd_quote`, private) +
emailed to **Settings > General > Administration Email**. No hardcoded recipient.
Set SMTP via a plugin if your host needs it (see `REQUIRED-PLUGINS.md`).

## 7. Optional seeding (NOT in theme)
Confirmed content is **not** stored in PHP. You may seed via WP-CLI, e.g.:

```bash
wp eval-file seed-homepage.php   # your own script; writes post meta
```

Do **not** add business content into PHP templates.

## Deployment
1. Copy the whole `novaldy-custom/` directory (theme files only; no `node_modules`).
2. Activate. Ensure `WP_DEBUG=false` in production; keep `wp-config.php`
   secrets server-side (never in theme).
3. Ensure uploads dir is writable for **Media Library**.
4. Clear any object/page cache after updating content.
5. Theme is namespace-prefixed (`nvd_`, `NVD_`), WPCS-style, no globals leaked.

## Development checks
```bash
wp theme activate novaldy-custom
wp option update show_on_front page
wp option update page_on_front <HOMEPAGE_ID>
# lint every PHP file:
find novaldy-custom -name '*.php' -exec php -n -l {} \;
# with WP-CLI + Query Monitor (optional) to inspect queries; no custom SQL.
```
