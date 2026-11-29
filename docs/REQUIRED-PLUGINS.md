# Required Plugins

## None required.

The theme is **fully functional with zero plugins**. It uses only WordPress
native APIs:

- Templates, template hierarchy, `get_template_part`.
- `wp_enqueue_style` / `wp_enqueue_script` (deferred), `wp_head`, `wp_footer`.
- `register_nav_menus` + `wp_nav_menu` (navigation).
- Core `custom-logo`, `title-tag`, `post-thumbnails`, HTML5.
- **Post meta** (`add_post_meta`/`update_post_meta`/`get_post_meta`) for
  structured, repeatable Homepage content. No custom DB tables. No `wp_options`
  bloat. No serialized business blob beyond standard meta arrays WordPress
  serializes for us.
- **Customizer** API (`customize_register`) for **global** settings only.
- **Custom Post Type** `nvd_quote` for quote submissions (`register_post_type`).
- **`admin-post.php`** + `wp_nonce_field`/`wp_verify_nonce` + `current_user_can`
  for the quote form.
- `wp_mail` for notification; `is_email`, `sanitize_*`, `esc_*`, `wp_kses`.
- `wp_get_attachment_image` / `wp_get_attachment_image_srcset` (responsive
  images); `wp_enqueue_media` for admin image picker.
- **No** direct SQL. **No** credentials in frontend. **No** external build.

## Optional (not required; not bundled)

| Plugin | Why you might add it | Required? |
|---|---|---|
| SMTP plugin (e.g. any WP SMTP) | `wp_mail` delivery if host has no working mail; **no address hardcoded in theme** | No |
| Object cache / page cache | performance at scale; **no theme change needed** | No |
| Query Monitor (dev only) | inspect queries during development; **not for production** | No (dev) |

**No** Elementor, Divi, WPBakery, external page builders, React/Vue, Tailwind,
Bootstrap, or prebuilt/commercial themes are used or required.
