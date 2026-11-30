# Migration Manifest

Use this manifest when moving `novaldy-custom` to another WordPress install or
recovering the current one. It describes the safe payload and the order of
operations. No credentials are included.

## 1. Preconditions

- The externally distributed WordPress evaluator credential is a compatibility
  contract for the technical test. It must never be rotated, regenerated,
  replaced, or stored in CI/CD as part of hardening or migration. Only an
  explicit, separate authorization may change it. VPS, database, and CI deploy
  keys are the only credential categories eligible for rotation.

- WordPress front page is a Page and `page_on_front` points to **Homepage**.
- Active theme is `novaldy-custom`; no plugins are required.
- Menu locations exist: `primary`, `footer-quick`, `footer-useful`,
  `footer-legal`.
- A database backup exists outside the public web root.
- Deployment configuration lives outside the theme, `wp-content`, the document
  root, and public backups.

## 2. Capture before changes

Record, without exporting passwords:

- Git commit, branch, and status
- Database dump
- Front-page meta export
- Active theme and plugins
- Menu assignments and menu item order
- Theme mods and relevant options
- Site URL and home URL
- Evaluator user ID and role
- Homepage attachment IDs

## 3. Payload

Include only tracked theme source/runtime files:

- PHP templates and `inc/` modules
- `assets/css/` and `assets/js/`
- `style.css`, `functions.php`, `index.php`, `front-page.php`, `page.php`
- `template-parts/`

Exclude explicitly:

- `.env`, `.env.*`, keys, certificates, SQL dumps, archives, backups
- `docs/`, `tests/`, `.github/`, `.gitignore`, screenshots, browser artifacts
- WordPress core, plugins, uploads, `wp-config.php`, `.htaccess`

## 4. Deployment order

1. Validate PHP syntax, run PHP tests, check all JS with `node --check`, run JS
   tests, validate the JSON inventory, and scan the tracked payload for
   forbidden files/secret patterns.
2. Build a clean payload from `git ls-files`, excluding the paths above.
3. Copy the payload to a fresh staging directory alongside the active theme.
4. Lint and inventory the staged files. Assert the destination is the expected
   theme directory and that no delete/overwrite targets escape it.
5. Move the active theme to a backup outside the web root, move staging into
   place, then flush caches.
6. Verify the homepage, admin login page, custom logo, footer menus, quote form,
   portfolio alt text, and JSON-LD currency.
7. Only after verification, remove or archive the prior theme backup according
   to the site retention policy.

If any verification step fails, move the backup back into place before
reporting failure.

## 5. CMS migration

- Migrate menu links before changing precedence; menus are authoritative after
  deployment.
- Keep Homepage link repeaters only as fallback content for unassigned menu
  locations.
- Set explicit portfolio alt text on each project row.
- Set the pricing currency and the featured-package checkbox explicitly.
- Keep validation messages in the Homepage hero schema; PHP and JS read the
  same map.

## 6. Rollback

- Theme-only issue: restore the pre-deploy theme directory. No database restore
  is needed.
- Content-only issue: restore the front-page meta export and menu assignments.
- Never roll back core, plugins, uploads, DNS, TLS, web-server, PHP, or database
  engine configuration as part of a theme deployment.
- Never change or rotate the externally distributed evaluator username,
  password, or Administrator role during rollback or recovery.

## 7. Post-migration checks

- Responsive smoke at 1440, 1024, 768, 390, and 360 px
- No horizontal overflow, overlap, broken assets, console errors, or PHP notices
- All in-page anchors resolve
- Direct and URL-encoded requests cannot expose secret-bearing paths
