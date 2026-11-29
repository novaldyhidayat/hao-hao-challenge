# Tests

Focused tests for **pure** functions. No large testing framework; no extra
runtime dependency added.

## 1. Executable PHP tests (no WordPress / DB required)

```bash
php tests/run-tests.php
# PHP 8+; uses tests/bootstrap.php minimal WordPress stubs (test doubles only).
# Exit 0 = all pass, 1 = failure.
```

Covers (measured, executed):
- **Field sanitization** (`nvd_sanitize_scalar`, `nvd_sanitize_fields`):
  text, textarea, url, number, image, checkbox, select whitelist + default.
- **Nested repeater sanitization** (`nvd_sanitize_fields` recursion):
  e.g. pricing packages + **nested feature checklist**; empty-row dropping;
  `image=0` not counted; **reindexing**; **reorder persistence round-trip**;
  nested feature **association** + order; missing/empty safe.
- **Headline HTML allowlist** (`nvd_kses_headline`): keeps
  `<mark>/<em>/<strong>/<span>/<br>`; strips `<script>`, `<img>`, `<iframe>`,
  disallowed tags, `on*`, `style`, `href`, comments. (Contract = **tag**
  allowlist. See note on inert inner text below.)
- **Project type validation** (`nvd_is_allowed_project`): empty allowed;
  known allowed; unknown rejected; no list -> allow sanitized.
- **Form validation** (`nvd_validate_quote`): valid; missing name; invalid /
  missing email; unknown project rejected; optional project; no list.
- **Empty handling**: empty repeater, missing key, null scalar -> `''`/`[]`.
- **Empty-row drop**: a blank added row (only `icon`/`type` default) is dropped
  because `icon`/`type`/`image=0` don't count as content.

> **Note on kses + inert inner text:** production uses real WordPress
> `wp_kses`. `nvd_kses_headline` additionally **removes `<script>/<style>`
> elements (incl. contents)** before kses, so `<script>alert(1)</script>` ->
> nothing. Other disallowed **tags** are removed; inert inner text may remain
> (not executable). **No executable markup can remain.** The standalone test
> asserts the **tag allowlist** + script/style removal; spot-checked against
> real WordPress `wp_kses`.

## 2. Node test for pure JS renumbering (no browser / DOM)

```bash
node tests/js/repeater-renumber.test.js
# Node; reads assets/js/meta-boxes.js with minimal window/document stubs.
# Exit 0 = pass. NOT a browser test.
```

Covers pure `replaceIndexSegment` / `escapeRegExp`: index-segment rewrite,
field preservation, **nested** segment preservation, **nested renumber only at
nested level**, parent renumber preserving nested, unrelated names unchanged.

## 3. What was verified separately (not in these unit tests)

- **Server-side reorder persistence round-trip** executed against **real
  WordPress** (`wp eval-file`): swapped order + blank row → sanitized order +
  reindexed; values preserved.
- **Conditional asset loading** measured in real rendered HTML (homepage vs
  simple page; admin isolated).
- **Full-page rendering**: no PHP warnings/notices; no JS console errors; no
  broken assets/images. See `docs/PRODUCTION-READINESS-AUDIT.md`.

## 3b. Real WordPress save + reload (not browser)

Executed against real WordPress (`wp eval-file`, `nvd_save_meta_boxes`) with a
**nonce + admin capability + reordered + renumbered `$_POST`**:

- services reordered `first,second,third` → `second,first,third`, reindexed
  `0,1,2`;
- pricing packages reordered + reindexed; **nested feature lists stay
  associated + ordered** (`b1,b2` with pkg B; `a1` with pkg A);
- original meta **restored** afterward.

(Tests the real `wp_verify_nonce` + `current_user_can` + sanitize + `update_
post_meta` + `get_post_meta`. **Not** an actual browser form submit.)

## 4. What is NOT tested here (honest)

- **Browser DOM renumbering / reordering end-to-end** (real admin clicks, JS
  runtime, form submit + reload in a browser). Verified in markup + logic +
  pure Node test + **server-side** reorder test; **not browser-tested**.
- **Real WordPress `wp_kses` full corpus** (offline runner uses a faithful
  stub; spot-checked against real WP).
- **Quote-form HTTP round-trip** (nonce + `wp_insert_post` + `wp_mail` + PRG)
  was verified **manually earlier** with curl; not re-run in this suite.

## Minimum setup for WordPress PHPUnit (optional, not bundled)

If full WP integration tests are desired, the project currently has **no**
WordPress PHPUnit infrastructure. Minimum to add later (no need for the
above):

```bash
# Install WordPress test library + PHPUnit (PHPUnit 9/10 per WP version):
wp scaffold theme-tests novaldy-custom            # scaffolds tests/ + phpunit.xml.dist
# bash bin/install-wp-tests.sh wordpress_test root '' localhost latest
composer require --dev phpunit/phpunit brain/monkey  # or wp-phpunit/wp-phpunit
vendor/bin/phpunit
```

Then `class NvdSanitizeTest extends WP_UnitTestCase` can test real
`nvd_sanitize_fields`, `wp_kses`, `is_email`, `sanitize_*`, and a real
`wp_insert_post` + `update_post_meta` + `nvd_save_meta_boxes` round-trip with
nonce/capability (`wp_set_current_user`, `wp_create_nonce`), and an
`admin-post` quote test. **Not currently installed/run.**
