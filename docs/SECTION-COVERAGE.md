> **Status:** Superseded by [RECONSTRUCTION-VERIFICATION.md](RECONSTRUCTION-VERIFICATION.md), which records the current seeded content, browser layout checks, form submission test and final verification evidence.

# Section Coverage Report — Full-Page Motion + Atmospheric Backgrounds

Additive; no redesign; no hardcoded content; no GSAP/no new dependency. Native
CSS + **one shared `IntersectionObserver`** + CSS-only hero + **native
`scroll-snap-type:y proximity`**. **Cannot view images; not browser-tested;
no pixel-perfect; no Lighthouse.** All sections verified in rendered output +
code. **No section omitted.**

| Section | Background treatment | Entrance animation | Interaction |
|---|---|---|---|
| **1 Header** | dark; atmospheric; `nvd-header--scrolled` subtle bg/border on scroll; no continuous motion | `nvd-header-in` + `nvd-fade-in` nav/CTA | nav hover; CTA hover/focus; contact; mobile toggle; smooth anchor; reduced-motion |
| **2 Hero** | black/green radial + subtle cyan + vertical gradient; no obvious blobs | headline stagger + `<mark>` fade; desc; CTA; **form-panel** `nvd-fade-offset`; CSS-only (no JS gate) | CTA; form; subtle decorative atmosphere; reduced-motion |
| **3 Services** | dark-green edge glow + vertical gradient; transitions from hero | heading; **6 cards staggered** + slight directional (odd/even); not simultaneous | icon `translateY(-2px)`; card border/bg `translateY(-3px)`; reduced-motion |
| **4 Process** | mostly dark + subtle radial; **thin connecting accent** + `scaleX` reveal | heading; **sequential steps** stagger; line `scaleX(0→1)`; step feedback | step number/icon transitions; reduced-motion |
| **5 Benefits** | deep green/black layered + subtle cyan/green ambient | heading; **6 staggered** + **directional X (even flipped)** — *different from Services* | icon `rotate(4deg) scale`; panel border; reduced-motion |
| **6 Pricing** | dark-green atmosphere; **featured card localized radial glow** | heading; **subtle scale `0.97→1` + directional**; featured; **feature stagger ~0.06s** | CTA hover `translateY(-1px)`; hover `translateY(-3px)`; **no price excess**; reduced-motion |
| **7 Portfolio** | deep black + subtle gradient; not competing with images | heading; **5 cards staggered**; **image `clip-path` mask reveal** | restrained image `scale(1.03)`; carousel smooth; arrows; no autoplay; reduced-motion |
| **8 Security** | dark-green→black; subtle localized illumination | heading; **6 staggered** + `3n` slight directional — *different from Services* | icon `scale(1.06)`; reduced-motion |
| **9 Statistics** | restrained stronger green/cyan; high readability | heading/desc; **4 sequential**; labels slight delay; **count-up only verified numeric** | stat `scale(1.03)`; icon; reduced-motion; `[Draft]` no count-up |
| **10 Footer** | gradual transition; **no hard cutoff**; blends previous | **4 columns subtle reveal** staggered | link hover; social; reduced-motion |

### Header/scroll
- Header entrance; nav/CTA hover; `nvd-header--scrolled`; **one passive
  `scroll` listener** + rAF throttle; reduced-motion.
- **Scroll snapping `proximity`** + `scroll-padding`/`scroll-margin-top`;
  not intercepting wheel; native scroll; keyboard; touch; anchors; reduced
  disables; nested carousel unaffected.

### Motion patterns used (small complementary set; not random)
A. **soft reveal** `opacity + translateY 16–24` (base `nvd-reveal`).
B. **directional** `translateX ±12–20` (Benefits/Security/Services/Portfolio
   offsets; `nvd-reveal--x`).
C. **staggered** ~70–120ms.
D. **image mask** `clip-path inset` (Portfolio; `nvd-reveal--mask`).
E. **timeline** `scaleX` connecting line (Process; `nvd-reveal--line`).
F. **subtle scale** `0.97→1` (Pricing; `nvd-reveal--scale`).
G. **background atmosphere** static-gradient pseudo-element transitions (no
   continuously animated gradient).
(Not every element random; per-section coherent composition.)

### Timing
hover **180–300ms**; reveal **450–750ms**; bg **700–1200ms**; stagger
**70–120ms**; `cubic-bezier(0.22,1,0.36,1)` + ease-out. No bounce/elastic/
back/spring.

### Backgrounds (static gradients + pseudo; no canvas/WebGL; no continuous)
Shared `--nvd-bg-*`/`--nvd-accent-*`/`--nvd-glow-*`. Continuous dark-green;
no obvious per-section circle blobs; no hard seams; `::before`; `isolation`;
`pointer-events:none`; no extra big DOM; no `filter` animation; no `will-
change` abuse. Contrast preserved. Palette preserved `#000/#0C1512/#1D3427/
#183B31/#4D9344/#5BC952/#59AFC0`.

### Performance
Native CSS + **shared single IO**; `unobserve` once; no offscreen continuous;
no scroll hijack; no extra listeners (one passive header); no LCP delay;
`transform`/`opacity` (+`clip-path`); no layout animation; no CLS; defer +
conditional; no-JS; reduced-motion; static atmosphere. **Not measured.**

### Accessibility
`prefers-reduced-motion:reduce` kills section motion + background movement +
scroll snap + smooth + count-up + hover transforms; content visible; keyboard;
focus; SR; touch. No permanent hidden. no-JS.

### Validation
`php -n -l` clean; `node --check`; **PHP 38/0**; **Node 7/0**; render no PHP/
JS errors; **assets 200**; conditional; no new dependency. **Not browser-
tested; no vision; no Lighthouse.**
