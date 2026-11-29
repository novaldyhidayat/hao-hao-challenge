# Architecture

## CMS data model (separation of concerns)

1. **Content storage** — structured post meta on the Homepage (one key per
   section, `nvd_*`). Repeatable collections are arrays of rows. No hardcoded
   business content in PHP. Confirmed headings seeded **into the DB**, not code.
2. **Data retrieval** — `inc/render.php` readers (`nvd_meta_array`,
   `nvd_meta_string`, `nvd_row_string`) with type-safe defaults; single read per
   section; no redundant queries; no direct SQL.
3. **Presentation** — `template-parts/sections/*` + reusable
   `template-parts/components/*`; pure rendering; **escaping at output**.
4. **Interaction** — `assets/js/*` vanilla, deferred, progressive enhancement;
   graceful no-JS fallbacks.

## Reusable components (DRY; not duplicated)

`template-parts/components/`
- `section-heading.php`, `button.php`, `icon.php`
- `feature-card.php` base + thin wrappers `service-card.php`,
  `process-card.php`, `benefit-card.php`, `security-card.php`
- `pricing-card.php` (+ nested feature list), `portfolio-card.php`,
  `statistic-card.php`, `form-field.php`

Rendered via `nvd_component()` / `get_template_part(..., $args)`. Explicit
inputs; no hidden globals; optional props; output escaped.

## Sections (exact reference order)

`template-parts/sections/`: `hero`, `services`, `process`, `advantages`,
`pricing`, `portfolio`, `security`, `statistics`. Header/footer in
`header.php`/`footer.php`. `front-page.php` composes them in order.

## Modules (single responsibility; no monolith)

- `inc/theme-setup.php` — supports, menus, image sizes, CPT, editor assets.
- `inc/enqueue.php` — ordered CSS modules + deferred JS; cache-busting.
- `inc/customizer.php` — **global** settings only + CSS-var output.
- `inc/render.php` — rendering API + escaping + icon library + link list.
- `inc/meta-boxes.php` — schema-driven meta-boxes + repeaters + sanitize + save.
- `inc/form.php` — quote form security/validation/storage/notification/PRG.
- `inc/helpers.php` — pure helpers (safe URLs, responsive image, types).
- `functions.php` — bootstrap only; `declare(strict_types=1)`; namespacing via prefix.

## Schema-driven fields

`nvd_section_schemas()` is the single source of truth for **rendering**,
**sanitizing**, and **saving**. `nvd_sanitize_fields()` recurses; repeater rows
validated; empty rows dropped; `image=0` not counted; select values whitelisted.

## Security

Nonce + capability on meta save and form; sanitize in / escape out; `wp_kses`
for headline; `esc_url_raw`; `is_email`; `wp_safe_redirect`; no secrets in
frontend; no raw SQL.

## Performance

Ordered small CSS; deferred JS; no inline CSS/JS; lazy async images; responsive
sizes; `wp_get_attachment_image`; bounded rendering (carousel first-5; stats
slice 4); no build step; `filemtime` cache-busting. **Not** measured with
Lighthouse here (see `VISUAL-COMPARISON-REPORT.md`).

## Technology

Classic **PHP 8+** theme, **HTML5**, **vanilla CSS** (custom-property design
system), **vanilla JS**. No page builders, no React/Vue, no Tailwind/Bootstrap,
no prebuilt theme, no external plugins.
