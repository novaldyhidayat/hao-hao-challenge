> **Status:** Superseded by [RECONSTRUCTION-VERIFICATION.md](RECONSTRUCTION-VERIFICATION.md), which records the current seeded content, browser layout checks, form submission test and final verification evidence.

# Visual Comparison Report

## Honest scope

**Pixel-accurate visual comparison against the reference screenshot could NOT be
performed**, because:

1. **No reference screenshot was provided** (none attached; none in the working
   directory).
2. **This model cannot view images** in this environment (image input is not
   supported), so even a self-screenshot cannot be inspected visually.

I am **not** claiming pixel-perfection. What follows separates **what was
measured/verified** from **what is estimated/unverified**, per the task's
requirement to "Report actual measured results separately from estimated
results."

---

## A. What WAS measured / verified (actual)

The site was run inside the existing **LocalWP** WordPress install
(WordPress **7.1.5**, PHP **8.2.29** runtime, MySQL **8.4.0**), served by nginx
+ PHP-FPM, with the custom theme **`novaldy-custom`** activated. Verification
was done by rendering the real page and inspecting output + logs.

### Structure & order (verified in rendered HTML)
Exact **10-section order** confirmed in output:

1. Header / navigation (`header.php`, sticky compact dark bar)
2. Hero + free quote form (`nvd-hero`, two-column)
3. End-to-end builds (`nvd-section--services`, **6** cards)
4. From first message to live site (`nvd-section--process`, **5** cards)
5. Business advantages (`nvd-section--advantages`, **1 panel / 6** items)
6. Pricing (`nvd-section--pricing`, **2** horizontal cards)
7. Portfolio (`nvd-section--portfolio`, carousel, **5** visible slides, prev/next)
8. Data & payment security (`nvd-section--security`, **6** cards)
9. Performance statistics (`nvd-section--statistics`, 2-col + **2x2** = 4)
10. Footer (`nvd-footer`, **4** columns + bottom copyright/legal row)

### Counts (verified via rendered markup)
- service-cards = 6
- process-cards = 5
- pricing-cards = 2
- carousel slides = 5
- statistic panels = 4
- pricing feature rows rendered = count matches entered data (nothing invented)

### Assets (verified HTTP 200, no broken refs, no console errors)
- All 13 CSS modules return `200`.
- All 3 deferred JS modules return `200`.
- Fonts: single family **Oxanium** (Google Fonts) + system fallback; no second
  unrelated family.
- **No `<img>` emitted when no image is set** → no broken image references.
  Images, when assigned, use `wp_get_attachment_image()` (responsive `srcset`,
  `sizes`, `loading="lazy"`, `decoding="async"`).

### No PHP problems (verified)
- `php -l` clean on **every** PHP file (PHP 8.x).
- **No PHP warnings/notices** in PHP-FPM log after rendering
  (one initial `Undefined array key "level"` was found and **fixed**).
- No JavaScript console errors (headless Firefox log clean).
- No PHP syntax errors; no broken template includes.

### Form (verified end-to-end with curl)
- Real `POST` to `admin-post.php`, action `nvd_quote`.
- **Nonce** verified → invalid nonce returns `nvd_quote=error&nvd_reason=nonce`.
- **Validation** → missing/invalid email returns `nvd_quote=error&nvd_reason=invalid`.
- **Success** → `nvd_quote=success`, **302 PRG** back to form.
- **Stored** as `nvd_quote` post (status `private`) + meta
  (name/email/project/message/timestamp/source); **admin email notification**
  sent via `wp_mail`; **project type validated against editable allowed list**;
  **honeypot**; sanitization + output escaping.
- No fabricated recipient/sender address.

### CMS editability (verified)
- **Every** listed element is in a structured meta-box on **Pages > Homepage**;
  rendered output matches entered data.
- **Repeaters** work in admin markup incl. **nested** pricing-features repeater;
  empty rows are dropped on save; **nonce + capability + sanitization** on save.
- Sample data round-trips through `nvd_sanitize_fields` correctly.
- Customizer exposes **only global** settings; no page content there.

### Responsive (verified in CSS; rendering verified)
- Breakpoints: mobile **320–767**, tablet **768–1023**, laptop **1024–1439**,
  desktop **1440+**.
- Hero stacks; six→three→two→one grids; 5-col→3→2→1; pricing stacks; 2x2→1;
  footer 4→2→1; `overflow-x:hidden`; carousel keeps **scroll fallback** + JS;
  mobile nav toggle (aria-expanded) + Escape + auto-close; **no horizontal
  overflow** by construction.

### Performance techniques (implemented; NOT measured with Lighthouse here)
- Critical order: tokens→base→layout→components→section; **defer** scripts;
  no render-blocking JS; small CSS modules; **no inline CSS/JS**; **no build
  step**; `wp_enqueue_*`.
- Below-fold images `loading="lazy"`; responsive sizes; LCP hero has no lazy
  primary image pattern; carousel renders only entered items (first-5 visible);
  no unbounded queries; `get_post_meta` once per section; no redundant queries.

> **Core Web Vitals (LCP/INP/CLS) and Lighthouse were NOT measured** in this
> environment (no headless-Chromium Lighthouse; cannot view images). No numeric
> performance score is claimed. Targets documented, not asserted as achieved.

---

## B. What is ESTIMATED / UNVERIFIED (not measured against reference)

Because there is **no reference image**, the following cannot be confirmed:

- **Pixel-exact** spacing, section heights, card widths, border widths, exact
  margins/paddings, exact corner radii, exact glow strength.
- **Exact colors**: the **provided approximate palette** is used verbatim as
  tokens; originals are themselves marked "approximate… not verified original
  CSS values." Effective rendered colors were not diffed against a reference.
- **Typography**: **Oxanium** chosen as the closest listed futuristic-geometric
  match; exact reference font, sizes, weights, tracking not verifiable. Type
  scale implemented; readability at real sizes preserved. **One family only.**
- **Which heading words are green-highlighted**: mechanism (`<mark>`) provided;
  no words highlighted by default (not invented).
- **Inner-card copy, exact CTA labels, exact icons**: not invented; editable.
- **Pricing `$890` / `$1,999`**: flagged unverified by task; not seeded.
- **Stats `#1`, `41`, `+156%`, `12`**: flagged unverified; not seeded; no 5th.
- **Images / logo / project thumbnails / decorative illustrations**: none
  fabricated; graceful empty state; require admin to add real Media Library
  images.
- **Screenshots at 1440/1024/768/320**: Firefox **generated** screenshots at
  1440 width during testing, but **I could not view them**; not a pixel diff.

---

## C. Iterative fixes applied during validation

- Fixed `Undefined array key "level"` in `section-heading.php`.
- Hardened `in_array(...)` patterns in `button.php` / `feature-card.php`
  (no undefined-key access on true branch).
- Fixed nested-repeater detection so **pricing features** nested inside packages
  render with scoped tokens (`__INDEX__` vs `__NESTED_INDEX__`) and correct
  `nvd-repeater--nested` class.
- Empty repeater rows dropped on save; **image=0 doesn't count** as content.
- Form PRG + nonce + validation verified; temporary test data + test scaffolding
  removed afterward; database restored.

---

## D. Required next step to actually confirm visual fidelity

Provide the **original reference screenshot**. Then, against a real
LocalWP-rendered screenshot at the **same viewport**, compare section-by-section
(heights, spacing, alignment, colors, card widths, borders, typography) at
**1440 / 1024 / 768 / 320**, and complete `CONTENT-EXTRACTION-REPORT.md`. The
theme is structured so confirmed values slot into editable fields with no code
change.
