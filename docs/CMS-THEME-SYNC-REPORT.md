# CMS ↔ Theme Synchronization Report

## Purpose

This report records how editable WordPress content, menu assignments, and theme
runtime files stay synchronized after the final hardening pass. It is a
maintenance document, not a secret store and not a public-facing page.

## Source-of-truth map

| Concern | Authoritative source | Notes |
| --- | --- | --- |
| Homepage sections | Post meta on the assigned front page (`page_on_front`) | Every renderer reads through `nvd_section_data()` so editor and frontend use the same schema defaults. |
| Header/footer navigation | WordPress menu locations | `primary`, `footer-quick`, `footer-useful`, `footer-legal`. Menus win over legacy repeaters. |
| Non-nav footer copy | Homepage `nvd_footer` meta | Description, headings, contact details, social links, copyright. Link repeaters are fallback only. |
| Custom logo | `custom_logo` theme mod | Header and footer share `template-parts/components/site-logo.php`. |
| SEO title/description/favicon | Homepage `nvd_header` meta | Core site identity remains the fallback. |
| Quote-form copy and messages | Homepage `nvd_hero` meta | `nvd_form_messages()` is the single PHP source; the same map is localized to JS. |
| Pricing currency and featured state | Homepage `nvd_pricing` meta | Explicit `currency` and per-package `featured` checkbox. |
| Statistics | Homepage `nvd_statistics` meta | Shared cap: `NVD_STATS_LIMIT = 4` in both admin and frontend. |

## What changed in this pass

1. Deployment credentials were relocated outside the theme, `wp-content`, the
   document root, and public backups. Exposed deployment/database credentials
   were rotated; no values are stored in this repository. The WordPress
   evaluator credential is an externally distributed technical-test contract:
   it is excluded from any rotation procedure unless explicitly authorized,
   and it is never stored in or used by GitHub Actions.
2. The shared logo component now prefers a configured WordPress custom logo and
   falls back to the original inline SVG plus site name.
3. Footer link groups are menu-authoritative. Homepage link repeaters are used
   only when the matching menu location has no assigned menu. The legacy
   "Get a Free Quote" target was migrated into the menu before precedence
   changed.
4. Portfolio alt text was filled from the existing project descriptions.
5. The four-stat layout has one declared cap used by the sanitizer, admin add
   button, and renderer.
6. Pricing feature status is an explicit, editable checkbox; JSON-LD currency
   is an explicit, validated three-letter code.
7. Form validation/status copy is schema-backed and shared by PHP notices,
   field hints, and localized JavaScript.

## Synchronization procedure

1. Record state: commit/status, database backup, front-page meta export, active
   theme/plugins, menu locations, theme mods/options, site/home URLs,
   evaluator ID/role, and attachment IDs.
2. Edit only on the assigned front page in WordPress admin, or in menus under
   **Appearance → Menus**.
3. Sanitize and save through `nvd_save_meta_boxes()`; do not hand-edit serialized
   meta.
4. Render through the section templates under `template-parts/sections/`; do not
   introduce page-specific constants in PHP.
5. Deploy only tracked theme source/runtime files. Do not copy `.env`, database
   dumps, uploads, core, plugins, or `wp-config.php`.

## Verification

- PHP: `php tests/run-tests.php`
- JavaScript: `node tests/js/repeater-renumber.test.js` and
  `node tests/js/repeater-limit.test.js`
- Syntax: `php -l` on all PHP files and `node --check` on all JS files
- JSON: `python3 -m json.tool docs/CUSTOMIZATION-INVENTORY.json`
- Secret scan: no credential-bearing files tracked or reachable over HTTP
- Evaluator access: login through `wp-login.php` and Pages → Homepage edit
  access are verified after any credential-related maintenance

## Recovery

A pre-change database backup and a pre-deploy theme backup are kept outside the
public web root. To recover, restore the theme directory first, then restore the
database only if content was changed unintentionally. Core, plugins, uploads,
and WordPress configuration are never part of the theme payload.
