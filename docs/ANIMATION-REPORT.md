> **Status:** Superseded by [RECONSTRUCTION-VERIFICATION.md](RECONSTRUCTION-VERIFICATION.md), which records the current seeded content, browser layout checks, form submission test and final verification evidence.

# Interactivity, Smooth Scrolling & Animation Report (Requirement #10)

**Additive.** No redesign; no architecture change; no hardcoded content; **no
new dependency**; **no GSAP**. Working CMS/form/security/perf preserved.

## Capability honesty

- **Cannot view images; no browser automation here.** Animations are verified
  in **code + CSS + JS logic + syntax + rendered output**, **not** browser-
  tested. **No JS console errors** checked via render; not a real-user timing
  measurement. **No Lighthouse/CWV.**
- **No GSAP** (not installed). Evaluated: **native CSS + IntersectionObserver +
  smooth anchors are sufficient**; adding GSAP would be unnecessary JS weight
  (requirement allows this). **No second animation library.**

## What was implemented

### Technology
- Native **CSS** + small **vanilla JS**; **`gsap` not added**. No build.
- **`nvd-animations` JS + CSS loaded only on the homepage** (`nvd_has_
  animations()`; `is_front_page`); **deferred**; **not loaded on unrelated
  pages / admin**; conditional registry preserved. Content **fully usable
  without JS**.

### Smooth scrolling
- `scroll-behavior: smooth` **only under `prefers-reduced-motion: no-preference`**.
- `scroll-margin-top` = header height + spacing for **sticky header**; anchor
  links (`a[href^="#"]`) scroll smoothly; **`scrollIntoView`-equivalent**
  (`window.scrollTo` smooth + header offset); **native anchor + history
  (`history.pushState`) preserved**; **keyboard** (focus target, `tabindex=-1`,
  no `preventScroll` conflict); **unknown anchors fall through to native**;
  **`#` ignored**; **reduced-motion → instant**. No scroll hijacking.
- Applies to header nav, CTAs (`#nvd-quote-form` etc.), footer anchors.

### Hero (Section 2) — CSS-only entrance (no JS gate; readable if JS fails)
- `nvd-fade-up`/`nvd-fade-in`/`nvd-fade-offset`; eyebrow → headline → `<mark>`
  → description → benefits (stagger) → CTA; form-panel offset. **Final state
  always visible.** **transform/opacity only.** reduced-motion → `animation:
  none`. **LCP not sacrificed** (no JS-block; no lazy LCP; content rendered).
- (Staggered **line/word** splitting not implemented to avoid breaking
  `<mark>` + no browser verify; **whole-headline + `<mark>` reveal** + CSS
  stagger used. Noted.)

### Scroll-triggered reveal
- **`IntersectionObserver`** on sections/headings/cards; `html.nvd-js` +
  `.nvd-reveal` → `.is-in`; **0.4–0.8s**, **`power`-style ease** (`ease`),
  **~12–28px** translate, **stagger ~0.07s capped 0.42**, **once**
  (`unobserve`); **initial in-view reveal**; **no-JS → visible**; **no
  `opacity:0` permanent**; **reduced-motion → instant**; **safety `is-in`
  after 3s**; **try/catch**; **no observer → visible**. **transform/opacity
  only.** `nvd-js` added by JS; no JS → no gating.

### Portfolio
- Subtle **hover `translateY(-3px)`** + **image `scale(1.04)`** + border
  transitions; **keyboard/focus** safe; **no autoplay**; carousel preserved
  + keyboard + no-JS scroll + `prefers-reduced-motion`. (Scroll-reveal on
  portfolio cards.)

### Cards & buttons
- `nvd-card`/`nvd-pricing-card`/`nvd-portfolio-card`/`nvd-stat` `translateY(-3px)`
  hover; **border/shadow**; **button** color + `translateY(1px)` active + icon
  nudge + **focus-visible**; **links** color + focus; **not on reduced-motion**.
  CSS only.

### Pricing
- Subtle hover/focus on recommended + normal; CTA → `#nvd-quote-form`;
  **no invented billing toggles**; original emphasis preserved.

### Statistics count-up
- `[data-nvd-count]`; **IntersectionObserver once**; animates **only** numeric
  part; **prefix/suffix/`+`/`%`/`#`/`,`/decimals preserved**; **final exact
  CMS value restored**; **non-numeric untouched**; **no invented stats**;
  **no-JS / reduced-motion / no-observer → final shown immediately**;
  **not** changing underlying meta. (No stats seeded; no-op when empty.)

## Performance (honest)

- **transform + opacity only**; **no** width/height/top/left/margin; no layout-
  triggering; no heavy `filter`/shadow animation; **no canvas/particles**; no
  continuous rAF when off-screen; **once**; `unobserve`; **no layout thrash**;
  no repeated measurements in scroll; `will-change` then `auto`; **reduced
  stagger**; **mobile-safe**; no horizontal overflow; `defer`; conditional;
  no extra deps. **No LCP sacrifice.** **Not measured** (no Lighthouse).

## Approximate added weight (source; not minified-measured)

- `animations.js` ≈ **5–6 KB** source (~2 KB min+gzip est.); `animations.css`
  ≈ **4 KB**; **no library**; **no extra requests beyond 1 JS + 1 CSS**;
  homepage-only. **Estimated, not measured.**

## Accessibility / reduced motion / no-JS

- `prefers-reduced-motion: reduce`: **no smooth scroll, no nonessential
  motion, no count-up, instant reveal, content visible.** No permanent
  `opacity:0`. Screen readers unaffected. Keyboard preserved. **No-JS**
  content visible + forms/nav work. (`nvd-js` only added by JS.)

## Mobile

- Reduced movement/stagger; no horizontal overflow; sticky header +
  `scroll-margin-top`; touch preserved; no scroll delays. (Not browser-tested.)

## Files modified/added

- **New:** `assets/css/animations.css`, `assets/js/animations.js`.
- **Edited:** `inc/enqueue.php` (`nvd-animations` CSS `last` + `nvd-animations`
  JS homepage + `nvd_has_animations`), `template-parts/components/
  statistic-card.php` (`data-nvd-count`).
- No redesign; no hardcoded content; no new dependency; no PHP/JS errors.

## Validation & honest limits

- `php -n -l` clean; **`node --check`**; **`php tests/run-tests.php` 38/0**;
  render no PHP errors; **`nvd-animations` asset loaded**; **screenshots
  generated 1440/1024/768/390** (not pixel-inspected; **no vision**);
  **not browser-tested**; **no Lighthouse**; no console-error tool. No-JS +
  reduced-motion + safety fallbacks by construction. Report **actual** vs
  **estimated** separated; **no pixel-perfect claim**.

---

# Addendum: Full-Page Motion + Atmospheric Backgrounds (Requirement: advanced visual motion)

**Additive; not redesign; no hardcoded content; no GSAP/no new dep; preserved
identity + performance + a11y.** No image inspection; **not browser-tested;
no pixel-perfect; no Lighthouse.**

## Full-page coverage
All **10 sections** covered (no omission). Per-section table in
`docs/SECTION-COVERAGE.md`. Not just hero/first sections; not generic fade-up
everywhere.

## Distinct compositions (small complementary set; not random)
- **Soft reveal** `opacity + translateY 16–24` (base).
- **Directional** `translateX ±12–20`.
- **Staggered cards** ~70–120ms; not simultaneous; **70–120ms**.
- **Image mask** `clip-path inset` reveal (portfolio; restrained hover `scale
  1.03`; `overflow-hidden`; no render issues).
- **Timeline progression** `scaleX` connecting accent line (process; reduced
  static).
- **Subtle scale** `0.97→1` (pricing; sparing; **not** price-excessive).
- **Background transition** static-gradient pseudo-element atmosphere.
Per-section coherent; **not random**.

## Per-section (summary; full table in SECTION-COVERAGE.md)
- **Header:** entrance; nav/CTA hover; **`nvd-header--scrolled`** optional
  subtle bg/border; no continuous.
- **Hero:** headline + `<mark>` + desc + CTA + **form**; CSS-only; no JS gate.
- **Services:** heading; **6 stagger** + slight directional; icon; border/bg.
- **Process:** heading; **sequential**; **timeline line `scaleX`**; step.
- **Benefits:** heading; **6 stagger + directional X** (different); icon.
- **Pricing:** heading; **scale + directional**; featured; **feature stagger**;
  CTA; no excessive price.
- **Portfolio:** heading; **5 stagger**; **mask reveal**; hover; **carousel
  smooth**; no autoplay.
- **Security:** heading; **6 stagger + `3n`** (different); icon.
- **Statistics:** heading/desc; **4 sequential**; label delay; **count-up only
  verified numeric**; no `[Draft]` count.
- **Footer:** **4 columns subtle reveal**; link hover; **blends**; no hard
  cutoff.

## Atmospheric backgrounds (no flat black; no redesign)
- **Static CSS gradients + `::before`**; shared `--nvd-bg-base/--nvd-bg-
  surface/--nvd-bg-deep/--nvd-bg-border-green/--nvd-accent-green/--nvd-accent-
  bright/--nvd-accent-cyan/--nvd-glow-green/--nvd-glow-cyan/--nvd-atmosphere-
  strength`. **No canvas/WebGL. No continuously animated gradients. No expensive
  blur. No obvious per-section circle blobs. No unnecessary large DOM layers.**
  **No hard seams**; `isolation`; `pointer-events:none`; z-layering.
- **Palette preserved.** Per-section treatment in SECTION-COVERAGE.md. Featured
  pricing localized glow. Footer transition. Process connecting accent.
- **Continuous environment** via shared tokens + overlapping dark-green; not
  unrelated gradients.

## Soft scroll snapping (no hijack)
- **Native `scroll-snap-type: y proximity`** on `html` + `scroll-padding-top`
  + `scroll-snap-align:start` on major sections; `scroll-snap-stop:normal`;
  `scroll-margin-top`. **NOT** forcing wheel; **no** JS wheel intercept; native
  scroll; **long sections scrollable; arbitrary stop; keyboard; touch; anchors;
  history.** Nested carousel `scroll-snap-type:none`. **Only proximity; not
  global full-page transition.** **Disabled `prefers-reduced-motion`.** If
  uncomfortable, can disable; here used proximity. (Not browser-tested.)

## Timing + easing
hover 180–300ms; reveal 450–750ms; bg 700–1200ms; stagger 70–120ms;
**`cubic-bezier(0.22,1,0.36,1)`** + ease-out. No bounce/elastic/back/spring.
(No GSAP `power2.out` needed.)

## Performance (preserved + extended; not measured)
- Keep native CSS + **shared `IntersectionObserver`** (**ONE** observer now;
  reveal + count-up; count-up reuses it; `unobserve`; no second observer; no
  `initCountUp` separate). No GSAP/dep.
- `transform`+`opacity` (+`clip-path`); no layout-animating; no continuous
  gradient; no expensive `filter`; no excessive `will-change`; no offscreen;
  no extra listeners (**one passive scroll** + rAF); no LCP delay; no CLS;
  defer + conditional; no-JS. **Static atmosphere.**
- Count-up `unobserve`; no-JS final; reduced. **No current-settings...** (n/a).
- **No Lighthouse/CWV measured.**

## Accessibility
`prefers-reduced-motion:reduce`: kill nonessential section motion + background
movement + **scroll snap** + smooth + count-up + hover; content visible;
keyboard; focus; SR; touch. no-JS. (Not browser-tested.)

## Files modified/added
- Edited `assets/css/animations.css` (atmosphere + variants + per-section +
  scroll snap + reduced). Edited `assets/js/animations.js` (shared observer +
  `nvd-header--scrolled`; preserved hero/smooth/count-up/no-JS).
- **`docs/SECTION-COVERAGE.md`**. No redesign; no hardcoded; no new dep; no
  content change; no architecture rewrite. `php -n -l` + `node --check` +
  tests **38/0 + 7/0**; render no errors; assets 200. **Not browser-tested.**
