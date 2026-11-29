> **Status:** Superseded by [RECONSTRUCTION-VERIFICATION.md](RECONSTRUCTION-VERIFICATION.md), which records the current seeded content, browser layout checks, form submission test and final verification evidence.

# Complete Homepage Copywriting & Asset Reconstruction Report

**Content-population task; not redesign.** Architecture, CMS meta-boxes/
repeaters, styling, animations preserved. **No hardcoded business content; no
new dependency; no GSAP.** All content editable **Pages > Homepage** (+ Media
Library / Customizer). **No image inspection** (no vision); used existing
`docs/reference-analysis/`, OCR, measured palette/structure + task text.

## Hard honesty

- **Not claiming reconstructed copy is original.** **Confirmed** = from task +
  matching OCR; **Reconstructed** = generated professional copy; **Draft/
  unverified** = clearly flagged.
- **No invented facts:** no fake testimonials, client names (portfolio =
  **reconstructed demonstration**, not actual clients), contact details, social
  accounts, certifications, compliance, payment-provider partnerships, security
  audits, unlimited support/revisions, monthly billing, **real pricing**, or
  **business statistics**. No lorem. No empty card descriptions. No broken/
  repeated images.
- **No pixel-perfect claim; no Lighthouse; not browser-tested.**

## Global copywriting direction

Modern digital agency; professional web design/development; business-oriented;
end-to-end (consultation→launch); performance, reliability, usability,
outcomes. English, confident, clear, concise; no jargon, no AI-sounding, no
exaggerated promises. **Card heading 2–6 words; card desc ~15–30; section desc
~20–45; CTA 2–5; process ~15–25.** Balanced card lengths. 

## 1 Header

- Brand/logo: existing `custom_logo` (original temp) + **site-name** (not
  invented); `home_url`.
- Nav (menu management; suggested set): **Home, Services, Process, Pricing,
  Portfolio, Contact** (documented; assign in Appearance>Menus; **not**
  hardcoded). 
- Primary CTA **`Get a Free Quote`** → `#nvd-quote-form`. Contact →
  `#nvd-quote-form`. Mobile nav label `Toggle navigation` + `Primary`. No fake
  contact.

## 2 Hero + visual objects

- **Confirmed headline:** `WE BUILD, SHIP AND GROW YOUR DIGITAL BUSINESS`.
  **`<mark>GROW</mark>`** highlight **reconstructed** (green-word list unknown;
  editable `<mark>`).
- eyebrow `Digital Agency`; **description** ~45w; **Primary `Start Your
  Project`** → quote; **Secondary `Explore Our Work`** → portfolio. **No
  invented hero image object**; existing composition preserved. (Suggested
  replacements—floating UI/browser/dashboard/geometric accents—**not added**;
  no unrelated stock; can't verify.)

## 3 Free quote form

- **Confirmed `Get Your Free Quote`.** Supporting desc. **Secure implementation
  unchanged** (nonce+validation+sanitize+store+`wp_mail`+PRG+honeypot).
- **Recommended fields** implemented: **Full Name**, **Email Address**,
  **Company / Business** (optional, new minimal schema), **Project Type**,
  **Budget Range** (optional, new minimal schema; **editable options; not
  fixed pricing**; validated against list), **Project Details**. (Message
  original.) 
- **Project type options (editable):** Business Website; E-commerce Website;
  Web Application; Landing Page; Website Redesign; Other.
- **Budget options (editable; not real pricing):** Not sure yet; Small; Medium;
  Large; Enterprise.
- **Submit `Send Project Request`.** **Privacy:** `Your information is secure
  and never shared. No spam.` **Placeholders + validation**; `required` +
  `is_email` + `aria-invalid` + `aria-describedby`; **field hints**
  `Please enter your name.` / `Please enter a valid email address.` (new
  minimal schema fields; editable). Server generic notice + safe. **No invented
  pricing in budget.** Company/budget stored as meta (not facts).

## 4 Services (exactly 6; heading confirmed)

`End-to-end builds, not just design files`. subheading. 15–30w. Custom icons
(closest existing; **not Lucide**):
1. **Website Design** `palette` — user-focused layouts, visual hierarchy,
   responsive system. (suggested Lucide `layout-template`)
2. **Website Development** `code` — custom maintainable frontend/backend,
   reliable. (`code-2`)
3. **E-commerce Solutions** `payment` — catalogs, shopping, secure checkout.
   (`shopping-cart`)
4. **Web Applications** `cpu` — custom workflows, dashboards, interactive.
   (`app-window`)
5. **Performance Optimization** `gauge` — loading, images, technical. (`gauge`)
6. **Deployment & Maintenance** `rocket` — production deploy, config, support.
   (`rocket`)

## 5 Process (exactly 5; heading confirmed)

`From first message to live site!`. sequential auto numbers `01…05`. 15–25w.
1. **Discovery & Consultation** `message` (`messages-square`) — business,
   goals, requirements, outcomes.
2. **Planning & Design** `layers` (`layers`) — structure, UX, visual, technical.
3. **Development** `code` (`code-2`) — build + functionality, clean code.
4. **Testing & Refinement** `check-circle` (`clipboard-check`) — responsive,
   usable, functional, performance.
5. **Launch & Support** `rocket` (`rocket`) — deploy + post-launch assistance.
**Connected timeline preserved.**

## 6 Business benefits (exactly 6; heading confirmed)

`Built for businesses that need results, not just a website`.
1. **Built Around Your Business** `target` (`target`)
2. **Designed for Real Users** `users` (`users`)
3. **Responsive on Every Device** `smartphone` (`smartphone`)
4. **Performance That Matters** `zap` (`zap`)
5. **Reliable and Maintainable** `shield-check` (`shield-check`)
6. **Ready to Grow** `trending-up` (`trending-up`)
(15–30w customer value.)

## 7 Pricing (2; heading confirmed) — NOT fabricated

`Pick a package, or tell us what you need`. **2-card layout + highlighted
featured (2nd) + CTA panel** (`Not sure which package?` + `Discuss Your
Project`). **No real prices; no invented features/billing; no unlimited support/
revisions; no invented monthly billing.**

- **Package 1 — Essential** (small business web presence; **[Draft]**):
  Custom website design; Responsive layouts; Core business pages; Contact form
  integration; Basic SEO setup; Production deployment. **`[Draft price —
  confirm]`, `[Draft billing — confirm]`**; CTA **`Get Started`**.
- **Package 2 — Advanced** (more functionality/flexibility; **[Draft]**):
  Everything in Essential; Advanced page layouts; Custom functionality; CMS
  integration; Third-party integrations; Performance optimization; Extended
  support. **`[Draft price — confirm]`, `[Draft billing — confirm]`**; CTA
  **`Discuss Your Project`**.
- **OCR conflict `$839` vs `$890` vs `$1,999` not seeded.** **Pricing +
  billing require business confirmation.** Editable. **No count-up.**

## 8 Portfolio (exactly 5; **reconstructed demonstration; NOT actual clients**)

Carousel preserved + arrows + keyboard + no-JS + reduced-motion. **Distinct
original Media Library mockups; no repeated/stock; no empty; replaceable; no
fake URLs** (link empty unless real; CTA→quote). **`metric_label`/`metric_value`
empty** (not invented results). **New minimal `category` field.**

1. **Corporate Website** / Corporate — professional identity + services.
2. **E-commerce Platform** / E-commerce — product grid + shopping flow.
3. **SaaS Dashboard** / Dashboard — data-rich dark charts + cards.
4. **Creative Landing Page** / Landing Page — conversion-focused hero + CTA.
5. **Business Web Application** / Web Application — sidebar + data table.
(Images `portfolio-1..5`, original; not reference; replaceable.)

## 9 Data, payment & security (exactly 6; heading confirmed)

`Your data and payments are handled properly`. **No invented certifications/
compliance/encryption guarantees/payment-provider partnerships/audits.**
1. **Data Protection** `lock` (`lock-keyhole`)
2. **Secure Connections** `shield-check` (`shield-check`)
3. **Payment Transparency** `payment` (`credit-card`)
4. **Access Control** `key` (`key-round`)
5. **Reliable Infrastructure** `server` (`server`)
6. **Ongoing Maintenance** `refresh` (`refresh-cw`)
(15–30w.)

## 10 Performance statistics (4; 2×2; heading confirmed)

`Sites we've built consistently rank, convert, and hold up under real traffic`.
Supporting (performance/UX/reliability/quality). **Not fabricated; no invented
%/rankings; not claiming actual performance.** Preserve 2×2. **No count-up on
placeholders.**

- `[Draft]` + **Page performance** `gauge`
- `[Draft]` + **Mobile responsiveness** `smartphone`
- `[Draft]` + **Technical reliability** `shield-check`
- `[Draft]` + **Optimization coverage** `bar-chart`
- trust `[Add verified trust indicator]`. **No `#1`/`41`/`156%`/`12`; OCR
  conflict noted; no 5th.** Values editable. (No real verified stats.)

## 11 Footer (4 columns)

1. **Brand + short agency description.**
2. **Quick Links** `[Home, Services, Process, Pricing, Portfolio]`.
3. **Useful Links** (confirmed `Useful Links`) `[Get a Free Quote, Why Us,
   Security, Website Design, E-commerce]`.
4. **Contact** + social. **No invented phone/email/address/social.** Contact
   **empty + hidden until populated**; social empty. **Confirmed `Contact`.**
- **Copyright** `© <year> [Add company name]. All rights reserved.` + **legal
  links** `Privacy Policy`/`Terms` (`#`, editable). (No invented company.)
- `nvd-footer` contact `[Add company name]` etc editable.

## 12 Icons

**Custom inline SVG icon system** (not Lucide; **no icon font; no new
dependency**); existing `nvd-icon` + `nvd_icon`; `aria-hidden`; no emoji.
Closest existing used; **recommended Lucide names noted as suggestions**, not
added. No new icon dependency.

## 13 Visual assets

Black/dark-green/bright-green/cyan; Oxanium. **Custom reconstructed mockups
(PIL; no external deps) → Media Library; no generic stock; no repeated; no
broken; `nvd-portfolio`/`nvd-pricing` responsive; lazy+async below-fold; LCP
not lazy; no invented reference images.** (`docs/reference-analysis/crops/`
unused for content.) No extra deps.

## 14 CMS population

Content in **WordPress meta + Media Library**, not templates; **no second
source**; **no hardcoded business content**. 

### Minimal schema additions (documented; not redesign)
- Hero quote form: `form_company_label`, `form_company_placeholder`,
  `form_budget_label`, `form_budget_placeholder`, `form_budget_options`
  (repeater; editable; not fixed pricing), `form_name_required_message`,
  `form_email_invalid_message`. Form `message` label default → `Project
  details`; submit default → `Send Project Request`. **Full Name/Email labels
  reconstructed** (`form_name_label`/`form_email_label`; editable).
- Portfolio: `category`.
- Form handler: sanitize + store `nvd_quote_company`, `nvd_quote_budget`;
  `nvd_budget_options()` + `nvd_is_allowed_budget()`; **project list unchanged
  (editable); company/budget optional.** No `nvd_validate_quote` signature
  change; budget validated separately. (Pricing label default
  `Get My Free Quote`→`Send Project Request`.)

## 15 Final quality check (actual)

- **All 10 sections have meaningful content.** counts **6/5/6/2/5/6/4**.
  **No empty card descriptions.** No lorem. 
- **No broken/repeated portfolio images; no empty containers; images
  Media Library; alt; lazy; responsive.** No icon font. 
- **Links** `#section`/quote/home; `#` legal; no fake. 
- **No invented contact/testimonials/perf/pricing**; drafts flagged. 
- **Pricing + statistics clearly draft/unverified.** 
- **CMS editable; no hardcoded.** **Quote form functional** (re-rendered;
  logic preserved; company/budget added + sanitized + stored; no regression).
- **Animations + reduced-motion + no-JS + conditional preserved; no GSAP.**
- **`php -n -l` clean; `node --check`; `php tests/run-tests.php` 38/0; Node
  7/0; render no PHP/JS errors; 10 sections; counts; no broken images.**
- **Not browser-tested; no pixel-perfect; no Lighthouse.**

## Reconstructed vs confirmed vs missing

- **Confirmed original:** listed §1 + section structure + palette + form names.
- **Reconstructed temporary copy:** all §3–§11 generated copy + `<mark>GROW</mark>`
  + portfolio demo + `[Draft]`/`[Confirm]` flags; **not claimed original.**
- **Missing source assets:** reference logo/images/font/contact/company/social;
  original pricing/stats; verified portfolio; Lucide lib.
- **Requires business confirmation:** pricing + billing + features + package
  names + highlighted `<mark>` + stats + trust + contact/company/social + legal
  URLs + project links + project categories verification.
