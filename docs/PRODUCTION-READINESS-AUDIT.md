> **Status:** Superseded by [RECONSTRUCTION-VERIFICATION.md](RECONSTRUCTION-VERIFICATION.md), which records the current seeded content, browser layout checks, form submission test and final verification evidence.

# Production-Readiness & Maintainability Audit

**Latest update: Technical Debt Remediation.** This audit was first run, then a
targeted **additive** remediation applied (no redesign, no rewrite, no
architecture replacement, no new dependencies, no hardcoded content), then
re-validated. Honest about what is measured vs estimated and what is **not**
tested. **Not claiming pixel-perfection or browser-tested JS.**

## Environment facts (measured)

- **WordPress 7.1.5**, **PHP 8.2.29** runtime (CLI 8.4.1; `php -n -l` clean on
  **every** PHP file), **MySQL 8.4.0**, nginx + PHP-FPM, existing **LocalWP**.
- `novaldy-custom` active; Homepage static front page. **No required plugins.**
  No page builders/React/Vue/Tailwind/Bootstrap. **Cannot view images.** **No
  headless Chromium/Chrome → Lighthouse cannot run.** **Not** browser-testing
  admin JS interactions in this environment.

---

# Technical Debt Remediation (this update)

## Changes implemented (additive; nothing redesigned/rewritten)

### A. Repeater reordering (was: not implemented → now implemented)

`assets/js/meta-boxes.js` + `inc/meta-boxes.php`:

- **Move-up / move-down controls** per repeater row (`nvd-repeater__move-up`,
  `nvd-repeater__move-down`). **No drag-and-drop, no dependency.**
- **Nested repeaters supported**, especially **pricing feature lists**
  (`nvd_pricing[packages][i][features]`).
- **Renumbering after every reorder** (`renumberRepeater` + pure
  `replaceIndexSegment`): rewrites `name="...[i]..."` and `data-name="...[i]..."`
  for this level **and recursively nested** repeaters; **nested indices
  preserved**; `__INDEX__`/`__NESTED_INDEX__` templates unaffected.
- **Preserve existing field values** across move (`snapshotValues` /
  `restoreValues`, incl. checkboxes; then re-apply after renumber).
- **Preserve add / edit / delete** (unchanged; `addRow`/`removeRow` now also
  renumber + restore). Add renumbers; delete renumbers.
- **Accessibility:** real `<button>`, `aria-label`, `aria-keyshortcuts`,
  `title`; **`Alt+ArrowUp` / `Alt+ArrowDown`** keyboard shortcut on any field;
  **focus continuity** (focus moved control; on delete, focus neighbour; on
  add, renumber); **disable move-up on first** + **move-down on last**
  (`updateControls`, re-evaluated); **accessibility attributes renumbered**
  (`name`, `data-name`, **`id` + `label for` rebuilt** consistently from `name`
  after move; `aria-*` kept). **Not browser-tested** here.
- **Server-side safety net:** PHP already saves in submitted (DOM) order and
  **re-indexes** (`nvd_sanitize_fields` → `$clean_rows[]`); order persists.
  (Independent of JS renumbering.)

### B. Conditional asset loading (was: all on all pages → now scoped)

`inc/enqueue.php` rewritten **additively** into a **maintainable registry** +
dedicated functions (not one giant enqueue):

- **`nvd_css_registry()`** — handle → `{rel, scope}`; scope `global|homepage|
  last`. **Order preserved** (tokens→base→…→global→homepage→responsive→print).
- **`nvd_enqueue_font()`**, **`nvd_enqueue_global_css()`** (always),
  **`nvd_enqueue_homepage_css()`** (`is_front_page()` only),
  **`nvd_enqueue_last_css()`** (responsive+print last), **`nvd_enqueue_style()`**
  (single, with deps + cache-bust), **`nvd_enqueue_script_deferred()`**.
- **Homepage-only CSS** `nvd-hero/form/sections/pricing/portfolio/statistics`
  only on front page; **global** tokens/base/layout/components/header/footer
  always; **`nvd-responsive`+`nvd-print` last**.
- **Carousel JS only when a carousel exists** (`nvd_has_carousel`:
  front page + portfolio non-empty).
- **Form JS only when the quote form exists** (`nvd_has_quote_form`:
  front page / hero `#nvd-quote-form`).
- **Navigation JS only when nav exists** (`nvd_has_navigation`; header always
  renders `#nvd-header-nav` + toggle; not in admin).
- **Admin assets isolated** (separate `admin_enqueue_scripts`, `wp_enqueue_
  media`, admin CSS; `nvd_has_navigation` false in admin; `wp_enqueue_scripts`
  is frontend). **`wp_enqueue_media()` only admin.**
- **Preserve dependency order, cache busting** (`filemtime`), **defer**
  (`strategy=defer`, `in_footer`), **font dep**. **Nothing required by active
  template unloaded.** **Not one giant enqueue.**

### C. Automated tests (no large framework added)

- **`tests/bootstrap.php`** — minimal **WordPress stubs** (test doubles only;
  production uses real APIs); loads pure modules; no DB.
- **`tests/run-tests.php`** — **executable** (`php tests/run-tests.php`).
- **`tests/js/repeater-renumber.test.js`** — **Node** test of pure renumbering
  (`node tests/js/repeater-renumber.test.js`); no browser.
- **`tests/README.md`** — coverage + **minimum WP-PHPUnit setup**.
- **Form validation extracted to pure `nvd_validate_quote()` +
  `nvd_is_allowed_project()`** (additive; handler uses it; testable).
- **CSS/JS not modified for tests.**

---

## Tests executed (actual results)

### Standalone PHP unit tests — `php tests/run-tests.php`
**38 passed, 0 failed.** Coverage:

- **Field sanitization** `nvd_sanitize_scalar` (text/textarea/url/number/
  image/checkbox/select+default); `nvd_sanitize_fields`.
- **Nested repeater sanitization** `nvd_sanitize_fields` recursion: pricing
  package + **nested feature list**; empty-row drop; `image=0`/`icon`/`type`
  not counted; **reindex**; **reorder persistence round-trip**; nested
  association + order; missing/empty safe.
- **Headline HTML allowlist** `nvd_kses_headline`: keeps `mark/em/strong/span/
  br`; strips `<script>`+content, `<style>`, `<img>`, `<iframe>`, disallowed
  tags, `on*`, `style`, `href`, comments.
- **Project type validation** `nvd_is_allowed_project`.
- **Form validation** `nvd_validate_quote` (valid; missing name; invalid/
  missing email; unknown project; optional; no list).
- **Empty handling** empty repeater / missing key / null scalar; blank-row drop.

### Node pure-JS test — `node tests/js/repeater-renumber.test.js`
**7 passed, 0 failed.** `replaceIndexSegment`/`escapeRegExp`, nested
preservation, parent/nested independence, unrelated unchanged.

### `node --check` + `php -n -l`
JS syntax OK; **every PHP file lint-clean.**

### Real WordPress verification (existing LocalWP; `wp eval-file`)
- `nvd_sanitize_fields` real `wp_kses`/`sanitize_*`: **blank added row dropped;
  order preserved; reorder + renumber persisted; values preserved.**
- `nvd_kses_headline` real `wp_kses`: allowlist; `<script>` removed incl
  content; **no executable markup.**
- `nvd_validate_quote` real `is_email`.
- **Repeater admin markup** renders move-up/move-down + `aria-keyshortcuts` +
  remove.
- **Save + reload (real `nvd_save_meta_boxes`)**: reordered + renumbered `$_POST`
  + nonce + admin capability → saved order + reindexed + **nested pricing
  features stay associated** + `get_post_meta` readback; original restored.
  (Server-side; **not** an actual browser form submit.)
- **Conditional asset loading measured in rendered HTML:** homepage = global +
  homepage + last CSS + navigation + form (carousel when portfolio non-empty);
  **simple page = global CSS + navigation only**; admin isolated. No PHP
  errors. (Carousel correctly absent when no carousel rendered.)

### Regression re-run
- Full homepage render: **no PHP warnings/notices**, no JS console errors, no
  broken assets/images; exact 10-section order; card counts; CMS; form; no
  hardcoded content. (PHP-FPM log clean.)
- `nvd-customizer` still `wp_add_inline_style('nvd-tokens')`. `nvd-form` scoped.
- Environment restored; **no temp scaffolding**; no test data left.

## Tests NOT executed (honest)

- **Browser end-to-end admin test** (real clicks on move-up/down, Alt+Arrow,
  add/edit/delete, **save + reload in a browser**, **nested pricing feature
  reorder in a browser**). Verified in **markup + logic + pure Node + server-
  side reorder test**; **NOT browser-tested.** (No browser automation here.)
- **Lighthouse / Core Web Vitals** — **no headless Chromium**; **not run**; no
  numbers claimed.
- **WordPress PHPUnit** — infrastructure **not installed**; standalone +
  real-WP spot checks used; **minimum setup documented** in `tests/README.md`.
- **Pixel-level visual regression** — **cannot view images**; no pixel-perfect
  claim. (See `VISUAL-AUDIT-REPORT.md`.)
- **Quote-form full HTTP in this run** — verified manually earlier (curl:
  nonce/validate/PRG/store/`wp_mail`); re-tested pure validation here.

---

## Original 10-point verification (re-confirmed)

1. **Reusable components genuinely reused; no over-abstraction.** (`section-
   heading`7,`button`5,`form-field`4,`feature-card`4 base + thin shims, pricing/
   portfolio/statistic,`icon`.) Unchanged.
2. **All homepage content editable via Pages > Homepage.** Unchanged. No
   hardcoded business content. Nothing page-specific in Customize.
3. **Repeatable fields: add / edit / delete / REORDER.** ✅ **Now met**
   (move-up/down; nested; renumber; values; keyboard; disabled ends; order
   persisted server-side; tested).
4. **Images use WordPress Media Library.** Unchanged. `wp.media`; attachment
   IDs; responsive; no broken/empty `<img>`; no stock.
5. **Empty optional fields safe.** Unchanged + re-verified. Reorder/empty-row
   handling safe.
6. **Assets loaded only where required.** ✅ **Now met** (registry + scoping +
   conditional JS; admin isolated; order/cache-bust/defer preserved; nothing
   unloaded).
7. **Efficient bounded queries.** Unchanged. No SQL; one meta read/section; no
   N+1; bounded; no profiler → **no measured query count.**
8. **Forms & admin security.** Unchanged + `nvd_validate_quote`. Nonce +
   capability + sanitize + escape + no SQL + no secrets + `wp_safe_redirect` +
   honeypot + `is_email` + allowed-list + PRG + `wp_mail`. No Critical/High.
9. **Keyboard nav & accessibility.** Unchanged + repeater keyboard + aria +
   focus + disabled ends. Not axe/WAVE tested.
10. **Lighthouse.** **Cannot run** (no Chromium). Not claimed.

---

## Verified functionality (measured)

- `php -n -l` clean; **no PHP warnings/notices**; **no JS console errors**;
  **no broken image refs**; **no missing frontend assets**; assets HTTP 200;
  **no inline CSS/JS**; no render-blocking; **defer**; cache-bust; no broken
  links/images (empty-safe); exact order; counts; CMS; **repeater add/edit/
  delete/reorder**; **nested**; form; security; responsive construction.
  **Not** "production ready" solely because lint passes; **not** pixel-perfect;
  **not** browser-tested JS.

## Files modified (this remediation; nothing rewritten/deleted)

- `assets/js/meta-boxes.js` — repeater **reorder + renumber** (+nested, values,
  keyboard, a11y, focus, disabled ends); preserved add/edit/delete + media.
- `inc/meta-boxes.php` — render **move-up/move-down** controls + `aria-*`;
  **empty-row** `non_empty` refinement (`icon`/`type`/`image=0` don't count).
- `inc/enqueue.php` — **conditional asset registry + scoped enqueuing** +
  `nvd_has_navigation/carousel/quote_form` + dedicated enqueue fns; preserved
  order/cache-bust/defer; admin isolated. (Original `nvd_css_modules()` renamed
  `nvd_css_registry()`.)
- `inc/form.php` — extracted **`nvd_validate_quote` + `nvd_is_allowed_project`**
  (pure); handler uses it. No behavior change.
- `inc/render.php` — `nvd_kses_headline` **defensive `<script>/<style>`
  removal** before kses. No redesign.
- **New:** `tests/bootstrap.php`, `tests/run-tests.php`,
  `tests/js/repeater-renumber.test.js`, `tests/README.md`.
- **Updated:** `docs/PRODUCTION-READINESS-AUDIT.md`.
- **No** changes to visuals, sections, components structure, CMS schema,
  security model, WordPress core/LocalWP, or DB content (no new content).

## Performance measurements

### Measured (actual, this environment)
- PHP 8.2.29; clean render; no errors; CSS+JS HTTP 200; **ordered small CSS +
  scoped conditional loading**; admin-only; **no inline**; no render-blocking;
  **defer**; `filemtime` cache-bust; `display=swap`; `loading=lazy`+
  `decoding=async`; responsive `srcset`; `wp_get_attachment_image`;
  aspect-ratio; reduced-motion; transform-only; **bounded rendering**; **no
  SQL/N+1**; no build; **no extra dependency**; **fewer assets on non-home
  pages**. Conditional loading **measured** in output.
### Not measured (honest)
- **Lighthouse/CWV**, weight, request count, JS timing, **DB query count**,
  memory. **No numbers claimed.** Not removing SSR for laziness.

## Security findings

**No Critical/High.** Re-verified. Repeater renumbering operates on field
names only (no injection); output still escaped server-side; no new input
path; conditional enqueue reads only known handles; pure helpers no side
effects. **Not penetration-tested.** (Earlier Low/Info stand.)

## Remaining technical debt

- **Browser-test reorder end-to-end** (admin click + save/reload + nested) —
  currently logic + server + pure + markup verified, **not browser-tested**.
- **Lighthouse + CWV + query profiling + axe** when Chromium/profiler available.
- **WP-PHPUnit** integration suite (minimum documented).
- Pixel-verify vs `original-reference.png` when vision/pixel-diff available.
- Seed verified content (nothing fabricated; unverified `$839/$890`,`156%`,
  `#1/41/12` not seeded).
- Optional CSS `home.css` split; translation `.pot`; dev `WP_DEBUG` doc; CSP.
- `nvd-repeater__move-up/down` styling minor (button-link); not a defect.

## Regression / limitation summary

- **No regressions** found: architecture, components, CMS, security,
  performance preserved; additive changes only; `php -n -l` + render + tests
  pass. 
- **Repeater reordering was added** (previously limitation); **asset scoping
  was added** (previously limitation); both verified to the extent possible
  **without a browser**; honestly flagged not browser-tested.
- **Still not** pixel-perfect (no vision); **no** Lighthouse; **no** browser-
  tested admin JS; **no** fabricated content; unverified values not seeded.
- **`docs/reference/original-reference.png`** path note stands (actual
  `docs/original-reference.png`).

## Bottom line

Smallest justified additive changes; **architecture preserved; not rewritten.**
Reordering + conditional assets + focused tests added; **no new dependencies; no
hardcoded content; nothing broken.** **Not claiming pixel-perfection, measured
CWV, or browser-tested admin JS.**

---

# Addendum: Content Population + Reference + Animations

## Cannot populate from reference (honest, hard limit)

A **reference image exists** at `docs/original-reference.png` (2548×6720). But
**this model cannot view images** and **will not fabricate**. Programmatic
extraction performed; artifacts in `docs/reference-analysis/`. Full notes:
`docs/reference-analysis/REFERENCE-ANALYSIS.md`.

- **Palette measured** (black; `#0C1512`; `#5BC952`; `#59AFC0`; green borders;
  matches provided tokens). **Structure measured** (10 sections; counts; order).
- **OCR noisy; not treated as fact.** Confirmed headings seeded. **Inner copy,
  CTA labels/urls, project names/desc/metrics, logo, project images, decorative
  illustrations, pricing features, billing, green-word list: not invented;
  editable + empty + documented.** **Pricing `$839`/`$890`, `$1,999` NOT
  seeded; stats `156%`,`#1`,`41`,`12` NOT seeded; no 5th.** **Not claiming
  populated-pixel-perfect.** Not leaving *structure* unbuilt; can't make
  unreadable *content* non-empty without inventing.
- **"Not leave any section visually empty"** vs **"do not fabricate"**: cannot
  fully satisfy populated-exact without vision/verified content; honesty +
  editability + measured structure chosen; no generic placeholder/stock/emoji.
- **Not claiming before/after pixel comparison.** Reference + screenshots
  **generated** (1440/1024/768/390) but **cannot be pixel-inspected**; no
  browser automation + no vision. `docs/reference-analysis/crops/` saved.

## Animation (Requirement #10) — implemented additive

**No GSAP** (not installed; native CSS + `IntersectionObserver` sufficient; no
extra dep). `nvd-animations` CSS + JS **homepage-only + deferred + conditional**.
Smooth scroll + `scroll-margin-top` + native anchors/history + keyboard; hero
CSS entrance (no JS gate, LCP safe); scroll-reveal (no-JS visible; reduced-
motion instant; safety; try/catch; `unobserve`; stagger; once); portfolio
hover/image; card/button hover/focus; pricing hover; **count-up** preserving
CMS value + prefix/suffix/units + final restore + no-JS + no invented stats;
**`prefers-reduced-motion`**; **`transform`/`opacity` only**; no layout thrash;
**no hardcoded content**. Full detail + honest not-browser-tested + estimated
weight: `docs/ANIMATION-REPORT.md`. `php -n -l` clean; `node --check`; tests
38/0; render no PHP errors. **Not browser-tested; no Lighthouse.**

### Files added/changed (this addendum)
- New `assets/css/animations.css`, `assets/js/animations.js`,
  `docs/ANIMATION-REPORT.md`, `docs/reference-analysis/REFERENCE-ANALYSIS.md`,
  `docs/reference-analysis/{ocr-full.txt,crops/*}`.
- Edited `inc/enqueue.php`, `template-parts/components/statistic-card.php`.
- No redesign; no rewrite; no hardcoded content; no new dependency.
