> **Status:** Superseded by [RECONSTRUCTION-VERIFICATION.md](RECONSTRUCTION-VERIFICATION.md), which records the current seeded content, browser layout checks, form submission test and final verification evidence.

# Homepage Population Report

**Final task: complete homepage without visual image inspection.** No image
inspection attempted; used existing `docs/reference-analysis/`, OCR, measured
palette/structure + provided task text. **No redesign; no rewrite; no hardcoded
business content; no new dependency; no GSAP; animations + conditional loading
preserved.** Everything below is **editable** on **Pages > Homepage** (or Media
Library / Customizer for logo). Content stored in **WordPress**, not PHP.

## Hard limit (honest)

- **Cannot view images.** No pixel-perfect claim. **Not claiming reconstructed
  copy/images are original.** Temporary content is **clearly reconstructed**.
- **No invented facts:** no fake testimonials, client/project names (marked
  `[Reconstructed]`), social links, contact details, pricing, or performance
  claims. Unknowns flagged `[Confirm…]` / `[Draft…]`.

---

## 1. Confirmed original content (not invented)

From task + matching OCR headings; **editable**:
- Section order (1–10). Counts **6/5/6/2/5/6/4**. 5-carousel. 2×2. 4-col footer.
- **Hero headline:** `WE BUILD, SHIP AND GROW YOUR DIGITAL BUSINESS`.
- **Form heading:** `Get Your Free Quote`.
- **S3:** `End-to-end builds, not just design files`.
- **S4:** `From first message to live site!`.
- **S5:** `Built for businesses that need results, not just a website`.
- **S6:** `Pick a package, or tell us what you need`.
- **S8:** `Your data and payments are handled properly`.
- **S9:** `Sites we've built consistently rank, convert, and hold up under real traffic`.
- **Footer:** `Quick Links`, `Useful Links`, `Contact`.
- Footer/header contact mechanics; CTA/form structure; **palette** (measured).
- **Not** confirmed: which heading words are green (`<mark>` supported; one
  temporary `<mark>GROW</mark>` reconstruction), inner copy, exact icons,
  pricing, stats, logo, real project images. (See prior
  `CONTENT-EXTRACTION-REPORT.md`.)

## 2. Reconstructed temporary content (NOT confirmed original; editable)

**Clearly temporary**; document for replacement. All seeded in **WordPress**
(not hardcoded PHP).

### Section 1 header
- CTA `Get a Free Quote` → `#nvd-quote-form`; contact `Contact` → `#nvd-quote-
  form`. **No invented WhatsApp number.** Logo = **original temporary logo**
  (Media Library id 8) + site-name fallback; **reference logo not reproduced**
  (no vision); `custom_logo` set; replaceable.

### Section 2 hero
- eyebrow `Digital Agency`; `<mark>GROW</mark>` highlight **reconstructed**;
  description; **3 benefits**; **2 CTAs**; form `Get Your Free Quote`; labels;
  **project-type options** `Website/E-commerce/Web Application/Redesign/
  Other`; submit `Get My Free Quote`; privacy. **Project options + labels
  temporary.** Quote form **still fully functional** (nonce/validation/store/
  email/PRG).

### Section 3 services (6, temporary)
Web Design; Web Development; E-commerce; Web Applications; Mobile-Ready;
Launch & Growth (+ concise desc + icons).

### Section 4 process (5, temporary)
Discovery; Planning; Design; Build; Launch (+desc + step numbers auto).

### Section 5 advantages (6, temporary)
Conversion-Focused; Built to Perform; Fully Editable; Scalable; SEO-Ready;
Supported (+desc +icons).

### Section 6 pricing (2, **DRAFT not verified**)
- Preserve 2-card layout + CTA panel + feature checklist + decorative original
  illustrations (Media Library).
- Packages `Starter`/`Growth` **temporary names**; **`[Draft price —
  confirm]`, `[Draft billing — confirm]`, `[Draft]` note, `[Confirm feature]`**.
- **OCR conflict `$839` vs task `$890`, `$1,999`; NOT seeded as fact; pricing
  features/billing NOT invented.** **Requires business confirmation.**
  (Earlier "do not invent pricing" honored; this task's "editable draft +
  document" satisfied via draft + flag.)

### Section 7 portfolio (5 distinct, original, Media Library; NOT generic stock)
- **No empty containers; no repeated placeholder.** Five **distinct original
  PNG mockups** created (PIL; no external deps), `wp media import`, attached.
  ~**800×500 (16:10)**; rendered responsive `nvd-portfolio` size; `wp_get_
  attachment_image`; replaceable.
  1. Business Website → `portfolio-1`
  2. E-commerce Storefront → `portfolio-2`
  3. Analytics Dashboard → `portfolio-3`
  4. Mobile Application → `portfolio-4`
  5. Agency Landing → `portfolio-5`
- Titles `[Reconstructed]`; `[Reconstructed demo]`; **`[Draft result]/
  [Draft]`** metric; URL → quote. **No verified project names/results.**
- Carousel preserved + keyboard + no-JS + reduced-motion + arrows; conditional
  carousel JS now active. (Cannot pixel-verify.)

### Section 8 security (6, temporary)
Encrypted; Secure Payments; Privacy First; Regular Backups; Access Control;
Monitoring (+desc +icons). **No invented certifications guarantees beyond
draft copy; editable.** (Not claiming verified security facts.)

### Section 9 statistics (4, 2×2, **DRAFT not verified**)
- Preserve 2×2 + trust. `[Draft]` + `[Confirm metric]`; **no invented numbers;
  `#1`/`41`/`156%`/`12` not seeded; OCR `156%` conflict noted; no 5th.**
  **Count-up** no-op on non-numeric; won't animate fake numbers. **Not claiming
  actual business performance.** trust `[Confirm trust indicator]`.
- Original decorative images not used here.

### Section 10 footer (4 columns)
- description `[Reconstructed]`; `Quick Links`/`Useful Links`/`Contact`;
  Quick/Useful repeaters (+menus fallback); **contact `[Confirm email]`** no
  invented address; **social empty** no invented links; copyright `© <year>
  [Company name — confirm]. All rights reserved. [Reconstructed]`; legal
  `Privacy Policy`/`Terms` (`#`, editable); logo. **No fake social/contact.**

---

## 3. Missing source assets (documented)

- **Original reference logo artwork** not available (no vision); **original
  temporary logo** used + replaceable.
- **Real project thumbnails** not available; **original mockups** used +
  replaceable; **not verified project images.**
- **Pricing decorative illustrations** original + replaceable; not reference
  images.
- **Original font** unknown; Oxanium used; replaceable.
- **Social/contact/company name/email** unknown; not invented.

## 4. Values requiring business confirmation

- Pricing `$839` vs `$890` vs `$1,999` (OCR/task conflict) → **not verified**;
  billing terms; package names; **pricing features**; CTA labels/urls.
- Statistics `#1`/`41`/`156%`/`12` (OCR/task conflict); labels; trust; no 5th.
- Inner-card exact copy; **green-highlighted words**; `<mark>GROW</mark>`
  reconstruction; project names/desc/results; contact/company name/email;
  social; legal URLs; logo.

## 5. WordPress Media Library

Original mockups + logo imported (`wp media import`); **attachment IDs**;
`wp_get_attachment_image` responsive `srcset`; `nvd-portfolio`/`nvd-pricing`
sizes; lazy+async; **no broken refs**; **no empty containers**; **no repeated
placeholder**; **editable**. (Not reference images; replaceable.)

---

## Files modified / added

- **Seeding done via WordPress DB meta + `wp media import`** (NOT hardcoded
  PHP; original task seed script kept out of theme).
- `custom_logo` theme mod set (attachment 8). No theme code change required.
- **New assets in `wp-content/uploads`** (original mockups; Media Library).
- `docs/POPULATION-REPORT.md` (this). No theme PHP/CSS/JS redesign; no new
  dependency; architecture preserved; **no hardcoded business content in
  theme.**

## Tests executed (actual)

- `php -n -l` **clean every file**; `node --check` JS; **`php tests/run-tests.php`
  38/0**; **Node renumber 7/0**.
- **Rendered homepage**: no PHP warnings/notices; no JS errors; **10 sections**;
  counts **6/5/6/2/5/6/4**; **9 `<img>`, no empty portfolio media, no broken
  refs**; assets 200; conditional `nvd-animations` + carousel; `nvd-js`.
- **Quote form** still functional (earlier verified nonce/validation/PRG/store/
  `wp_mail`); re-rendered intact.
- **CMS:** content in WordPress meta + Media Library, editable; not hardcoded.
- **Screenshots generated** 1440/1024/768/390 (not pixel-inspected; no vision;
  no Lighthouse); **no horizontal overflow by construction** (`overflow-x:
  hidden`, `minmax(0,1fr)`, `min-width:0`, responsive); **not browser-tested**.
- Environment restored; no scaffolding; siteurl `trial.local`.

## Tests NOT executed (honest)

No browser-tested interactions; no pixel diff; **no Lighthouse/CWV**; no
real-reference image extraction (no vision); no WP-PHPUnit; no production data.
