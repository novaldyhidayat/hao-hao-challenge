# Homepage Reconstruction — Final Verification

**Date:** 2026-11-29
**Site:** `http://trial.local/` (WordPress front page ID `5`)
**Theme:** `novaldy-custom`
**Scope:** dark cyber-tech agency homepage reconstruction, content seeding, form, menus, privacy policy, structured data, responsive/a11y verification.

This report supersedes the older audit/review notes in `docs/`. Those files describe
earlier states; use this file for the current verification evidence.

---

## 1. Commands executed

### Static/unit checks

```bash
find . -name '*.php' -not -path './docs/*' -print0 | xargs -0 -n1 php -n -l
find assets/js tests/js tests/browser-layout.mjs -type f \( -name '*.js' -o -name '*.mjs' \) -print0 | xargs -0 -n1 node --check
php -n tests/run-tests.php
node tests/js/repeater-renumber.test.js
```

Results:

- PHP lint: **clean** (no syntax errors).
- `node --check`: **clean**.
- PHP tests: **38 passed, 0 failed**.
- Node tests: **7 passed, 0 failed**.

### Browser/layout harness

Firefox Developer Edition was driven headlessly over WebDriver BiDi with a
dependency-free harness (`tests/browser-layout.mjs`):

```bash
"/Applications/Firefox Developer Edition.app/Contents/MacOS/firefox" \
  --headless --new-instance --profile /tmp/nvd-ff-profile2 \
  --remote-debugging-port=9223 --no-remote about:blank

node tests/browser-layout.mjs
```

Machine-readable evidence: `docs/screenshots/layout-report.json`.
Viewport screenshots: `docs/screenshots/home-{width}.png`; pricing screenshots:
`docs/screenshots/home-1440-pricing.png` and `docs/screenshots/home-360-pricing.png`.

---

## 2. Section order and content

DOM order measured in Firefox at every tested width:

1. `nvd-header`
2. `nvd-hero` (hero copy + quote form)
3. `nvd-section--services` (6 cards)
4. `nvd-section--process` (5 stages)
5. `nvd-section--advantages` (one shared panel, 6 divided cells)
6. `nvd-section--pricing` (intro + 2 equal cards)
7. `nvd-section--portfolio` (5 projects)
8. `nvd-section--security` (6 cards)
9. `nvd-section--statistics` (4 goal/check cards)
10. `nvd-footer`

Rendered counts checked in HTML/DOM:

- Service cards: **6**
- Process cards: **5**
- Pricing articles: **2**
- Carousel slides: **5**
- Statistic cards: **4**
- Quote form fields: **6**
- `<h1>` count: **1**
- Empty `href="#"` / missing href: **0**
- Draft/placeholder scan (`[Draft`, `[Confirm`, `[Add`, `TBD`, `Lorem ipsum`, `Suggested text`): **0 matches**

Hero DOM check:

- Two explicit `<br>` line breaks.
- `BUILD` uses `mark` color `rgb(97, 232, 91)`.
- `SHIP` uses `.nvd-accent-cyan` color `rgb(71, 217, 232)`.
- Headline rendering observed via screenshot OCR as:
  `WE BUILD, SHIP AND` / `GROW YOUR DIGITAL` / `BUSINESS`.

Form labels rendered exactly as configured:

`Full Name`, `Email Address`, `Phone or WhatsApp`, `What Do You Need?`,
`Estimated Budget`, `Project Details`.

Pricing values rendered: **$890** and **$1,999**. Both packages use the original
inline SVG illustrations (`layers`, `growth`), not the older raster placeholders.

---

## 3. Responsive verification

`window.innerWidth` matched each requested width; `documentElement.clientWidth`
was 15px smaller because of the classic scrollbar. `scrollWidth` equalled
`clientWidth` at every width, with **0 off-viewport content elements** after
excluding the intentionally off-screen honeypot and decorative atmosphere layer.

| Requested width | `innerWidth` | `scrollWidth / clientWidth` | Off-viewport elements | Pricing cards | Images loaded (forced eager) |
|---:|---:|---:|---:|---|---:|
| 1440 | 1440 | 1425 / 1425 | 0 | equal, side-by-side | 7 / 7 |
| 1280 | 1280 | 1265 / 1265 | 0 | equal, side-by-side | 7 / 7 |
| 1024 | 1024 | 1009 / 1009 | 0 | equal, side-by-side | 7 / 7 |
| 768 | 768 | 753 / 753 | 0 | stacked | 7 / 7 |
| 390 | 390 | 375 / 375 | 0 | stacked | 7 / 7 |
| 360 | 360 | 345 / 345 | 0 | stacked | 7 / 7 |

At 1440 both pricing cards measured `555px` wide with the same `y` position.
Below 1024 they stack while retaining their internal composition. No horizontal
overflow occurs at **360px**.

Only 2/7 images were loaded at first paint at 1440 because below-fold images use
`loading="lazy"`; forcing `loading="eager"` loaded **7/7**, confirming no broken
image URLs.

---

## 4. Accessibility / interaction checks

Measured at all six widths:

- Duplicate IDs: **0**
- Unlabeled controls: **0**
- Unnamed links: **0** (logo links carry `aria-label`)
- `<img>` without `alt`: **0**
- Focusable descendants inside `aria-hidden`: **0**
- Heading-level jumps: **0**
- Landmarks: one `<main>`, one `<footer>`, one `[role="status"]`, four `<nav>` elements.

Interaction exercise at 390px:

- Mobile nav toggle `aria-expanded`: `false → true → false`; `is-open` class toggled.
- Carousel next button changed `translate3d(0px, 0px, 0px)` to
  `translate3d(-325.833px, 0px, 0px)`; `ArrowLeft` returned it to `0px`.
- Empty submit produced the reserved status message
  “Please check the highlighted fields and try again.” and marked **2** fields
  `aria-invalid="true"` (required name + email).
- Carousel previous button starts disabled; no autoplay timer exists.

Carousel track exposes `tabindex="0"` and an accessible name:
“Project carousel — use the left and right arrow keys to browse”.

Reduced-motion CSS is present in `animations.css` and `atmosphere.css`: reveals,
grid drift, particle pulses, hover transforms and count-up are disabled/instant
under `prefers-reduced-motion: reduce`. All animated properties are `transform`
or `opacity`; no `clip-path` animations remain.

---

## 5. Quote form submission test

Real HTTP POSTs were made to `admin-post.php` using the live nonce from the
rendered homepage:

| Case | Result |
|---|---|
| Valid submission | `302 → ?nvd_quote=success#nvd-quote-form` |
| Invalid phone (`123`) | `302 → ?nvd_quote=error&nvd_reason=phone#nvd-quote-form` |
| Honeypot filled | `302 → success` with **no stored post** |
| Invalid nonce | `302 → ?nvd_quote=error&nvd_reason=nonce#nvd-quote-form` |

The valid submission created one private `nvd_quote` post with sanitized meta:
name, email, phone, project label, budget and source URL. The test post was
deleted afterwards; no test data remains.

Notice rendering was checked by requesting the redirect URLs: success, phone
error and nonce error each rendered their specific accessible status message in
the reserved `role="status"` region. The region has a constant `2.5rem` minimum
height so feedback does not shift the form layout.

Client-side JS also disables the submit button and sets “Sending…” to prevent
double submission, then restores the original label on `pageshow`.

---

## 6. Assets, menus and policy

- All **48** unique local asset URLs found in the rendered page returned HTTP 200.
- Stylesheets: **16** local CSS requests, **0** duplicate URLs.
- Scripts: **4** local JS requests, **all 4 deferred**, **0** duplicate URLs.
- Browser console errors: **0**.
- CSS order: tokens → base → layout → components → header/footer → homepage
  sections → animations → responsive → print.
- Four WordPress menus were created and assigned to `primary`, `footer-quick`,
  `footer-useful` and `footer-legal`.
- Privacy Policy page ID `3` was published with real policy text and linked from
  the footer. No Terms link was added.
- Footer contact uses the configured admin email fallback; no invented social
  URLs or client claims are emitted.
- JSON-LD parsed successfully with graph types
  `WebSite`, `Organization`, `WebPage`, `ItemList`, `ItemList`; values come only
  from Homepage meta/site settings.

---

## 7. Limitations (honest)

- Pixel-perfect comparison against `docs/original-reference.png` is **not
  claimed**: the reference image is very dark/low-contrast and this environment
  cannot view images directly. Verification used DOM geometry, computed styles,
  screenshots, OCR and HTTP checks instead.
- Lighthouse/Core Web Vitals were **not run** (no Chromium binary). Firefox
  Developer Edition over BiDi was used for real layout/interaction checks.
- WordPress PHPUnit infrastructure is not installed; the repository's stub-based
  PHP suite plus real WordPress/WP-CLI verification were used.
- Repeater admin drag/reorder was not clicked in a browser; it remains covered
  by markup, pure Node tests and server-side save/reload checks.

---

## 8. Final status

The reconstructed homepage renders in the required section order, is editable
through the existing Homepage meta system, uses scoped reusable components and
assets, has a working validated quote form, passes all available static and
unit tests, and has no horizontal overflow, broken local asset, empty link,
placeholder string, console error or duplicate-ID/a11y failure at the six
required widths.
