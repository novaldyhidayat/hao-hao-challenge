> **Status:** Superseded by [RECONSTRUCTION-VERIFICATION.md](RECONSTRUCTION-VERIFICATION.md), which records the current seeded content, browser layout checks, form submission test and final verification evidence.

# Content Extraction Report

## ⚠️ Critical caveat about this report

**No reference screenshot was available.** The task states "the attached
screenshot is the single source of truth," but:

1. No image was attached to the conversation, and
2. No image file exists anywhere in the working directory
   (`/Users/noval/Local Sites/trial`), including `wp-content/uploads`.

Therefore **I could not inspect the original screenshot**, and I could not
visually verify any element. I also cannot view images in this environment.

Because of this, **no factual content has been fabricated**. Everything that
could not be confirmed from the task text itself is marked **UNREADABLE** and is
left **empty but editable** in the WordPress backend. The requirement
"Do not fabricate text, prices, statistics, testimonials, company names, or
other factual content" is honored by shipping no invented copy.

Please re-run this extraction against the real screenshot and fill in the
editable fields on **Dashboard > Pages > Homepage**. This document is structured
so a human can verify each row.

---

## Update: reference screenshot now present (still cannot be viewed)

A reference image **now exists** at
`app/public/wp-content/themes/novaldy-custom/docs/original-reference.png`
(**2548x6720 PNG**). The requested path `docs/reference/original-reference.png`
does not exist. **However, this model cannot view images** (`read` -> "model
does not support image input"), so **pixel-level classification is still not
possible**. 

What changed with the reference present (all **measured programmatically**,
not eye-read):

- **Palette confirmed:** black base; ~#0C1512 dark surface; #5BC952 primary;
  #59AFC0 cyan; green borders. Matches provided palette + my tokens.
- **OCR (low confidence, NOT treated as fact):**
  - Headings match task (e.g. "End-to-end builds, not just design files",
    "From first message to live site!", "Built for businesses that need
    results, not just a website", "Pick a package, or tell us what you need",
    "Your data and payments are handled properly", "Sites we've built
    consistently rank, convert, and hold up under real traffic").
  - Pricing hint **`$839`** + **`$1,999`** (vs task ~`$890`/`$1,999`
    *unverified*). **Conflict -> NOT seeded.**
  - Stat hint **`156%`** (vs task `+156%` *unverified*); `#1`, `41`, `12`
    unclear. **NOT seeded.**
- **Green-highlighted words, exact inner copy, exact icons, logo, project
  images, exact spacing: still NOT reliably extractable** (OCR noisy + no
  vision). Remain editable + empty; nothing invented.

Pricing row note refined: task said ~$890; OCR suggests $839; **both
unverified -> empty**.

---

## Classification legend

| Status | Meaning |
|---|---|
| **CONFIRMED** | Clearly readable. Source here = the task text (not the image). |
| **PARTIALLY READABLE** | Some words readable / hinted by the task, not exact. |
| **UNREADABLE** | Cannot be confidently identified. Left editable + empty. |

> Note on source: every CONFIRMED row below is confirmed **from the task
> statement**, not from reading pixels in an image, because no image was
> provided. Anything not in the task is UNREADABLE.

---

## SECTION 1 — Header / Navigation

| Element | Status | Value used | Editable at |
|---|---|---|---|
| Company logo (left) | UNREADABLE | Falls back to **Site Title** (Settings) unless a custom logo is uploaded | Appearance > Customize > Site Identity (global) |
| Navigation links (centered) | UNREADABLE | Empty until admin assigns a menu | Appearance > Menus > `Primary Navigation` |
| Navigation labels uppercase | CONFIRMED (styling) | CSS uppercase | — |
| Primary green CTA button (right) | UNREADABLE | label/url empty | Pages > Homepage > Section 1 |
| WhatsApp/contact icon button | UNREADABLE | label + url empty; icon shown only if url set | Pages > Homepage > Section 1 |
| Active navigation styling | CONFIRMED (styling) | green on current item | — |

**Uncertainty:** exact nav item labels, CTA label/url, WhatsApp number, logo
artwork — all UNREADABLE.

---

## SECTION 2 — Hero + Free Quote Form

| Element | Status | Value used | Editable |
|---|---|---|---|
| Small green eyebrow | UNREADABLE | empty | Homepage > Section 2 |
| Headline "WE BUILD, SHIP AND GROW YOUR DIGITAL BUSINESS" | **CONFIRMED** (task) | seeded | Homepage > Section 2 |
| White text + green-highlighted words | CONFIRMED (styling) | `<mark>` support | wrap words in `<mark>…</mark>` |
| Which words are green-highlighted | **UNREADABLE** | none highlighted by default | Homepage > Section 2 (wrap in `<mark>`) |
| Short introductory description | UNREADABLE | empty | Homepage > Section 2 |
| Three benefit statements (green checks) | CONFIRMED count = 3; **text UNREADABLE** | empty rows | Homepage > Section 2 repeater |
| Two CTA buttons | CONFIRMED count = 2; **labels/urls UNREADABLE** | empty | Homepage > Section 2 |
| Quote panel heading "Get Your Free Quote" | **CONFIRMED** (task) | seeded | Homepage > Section 2 |
| Short supporting description | UNREADABLE | empty | Homepage > Section 2 |
| Name input | CONFIRMED | label "Name" (editable) | Homepage > Section 2 |
| Email input | CONFIRMED | label "Email" (editable) | Homepage > Section 2 |
| Project type selector | CONFIRMED | label "Project type"; **options UNREADABLE** | Homepage > Section 2 repeater |
| Message textarea | CONFIRMED | label "Message" (editable) | Homepage > Section 2 |
| Green submit button | CONFIRMED | label "Get My Free Quote" (editable; **exact label UNREADABLE**) | Homepage > Section 2 |
| Small privacy/security note | UNREADABLE | empty | Homepage > Section 2 |

**Form labels** are all editable. **Project type options** are an editable
repeater. **Nothing is decorative** — the form is fully functional.

---

## SECTION 3 — End-to-end builds, not just design files

| Element | Status | Value |
|---|---|---|
| Heading "End-to-end builds, not just design files" | **CONFIRMED** | seeded |
| Supporting text | UNREADABLE | empty |
| **Six** service cards | CONFIRMED count = 6 | empty rows |
| Per-card green icon / title / compact description | icon CONFIRMED; **title+description UNREADABLE** | editable repeater |
| Card proportions / six-column desktop | CONFIRMED (task) | CSS `nvd-grid--6` |

---

## SECTION 4 — From first message to live site!

| Element | Status | Value |
|---|---|---|
| Heading "From first message to live site!" | **CONFIRMED** | seeded |
| Supporting text | UNREADABLE | empty |
| **Five** process cards | CONFIRMED count = 5 | empty rows |
| Per-card green icon / title / brief explanation | icon CONFIRMED; **title+explanation UNREADABLE** | editable repeater |
| Five-column desktop | CONFIRMED (task) | CSS `nvd-grid--5` |
| Step numbering | **added by template** (01…05), not screenshot content; purely visual | — |

---

## SECTION 5 — Business advantages

| Element | Status | Value |
|---|---|---|
| Heading "Built for businesses that need results, not just a website" | **CONFIRMED** | seeded |
| Supporting text | UNREADABLE | empty |
| One large bordered container | CONFIRMED (task) | `nvd-panel` |
| **Six** advantage items | CONFIRMED count = 6 | empty rows |
| Per-item icon / title / supporting text | icon CONFIRMED; **title+text UNREADABLE** | editable repeater |

---

## SECTION 6 — Pricing

| Element | Status | Value |
|---|---|---|
| Heading "Pick a package, or tell us what you need" | **CONFIRMED** | seeded |
| Supporting text | UNREADABLE | empty |
| Small supplementary CTA panel on right | CONFIRMED (task); **content UNREADABLE** | empty |
| **Two** large horizontal pricing cards | CONFIRMED count = 2 | empty rows |
| Decorative product/technology illustration | CONFIRMED (task); **image UNREADABLE** | empty; Media Library; graceful if none |
| **Price card 1** (~$890 task / **$839 OCR**) | **PARTIALLY READABLE / UNVERIFIED** | conflict; **NOT seeded as fact** |
| **Price ~$1,999 (card 2)** | **PARTIALLY READABLE / UNVERIFIED** | task says "appears to show… verify… not exact"; **NOT seeded as fact** |
| Billing description | UNREADABLE | empty |
| Feature checklist | CONFIRMED structure; **features UNREADABLE; none invented** | empty nested repeater |
| CTA button label/url | UNREADABLE | empty |
| Package name / note tag | UNREADABLE | empty |

> **No pricing features or billing terms are invented.** Prices `$890` /
> `$1,999` are explicitly flagged by the task as unverified ("Verify against the
> original image before treating these values as exact") and, with no image
> available, are **left empty** for the editor.

---

## SECTION 7 — Portfolio / project showcase

| Element | Status | Value |
|---|---|---|
| **Five** visible project cards | CONFIRMED count = 5 | template slices to first 5 visible; data editable |
| Navigation arrows both sides | CONFIRMED (task) | prev/next buttons; labels editable |
| Project thumbnail | CONFIRMED; **image UNREADABLE** | Media Library; **no generic stock substituted** |
| Project title | UNREADABLE | empty |
| Short description | UNREADABLE | empty |
| Performance metric / result | CONFIRMED structure; **value UNREADABLE; not fabricated** | empty |
| Section heading / supporting text | UNREADABLE | empty |

> **No identifiable reference projects** are known, so **no stock or placeholder
> "fake project" images** are used. Cards render gracefully without an image.

---

## SECTION 8 — Data and payment security

| Element | Status | Value |
|---|---|---|
| Heading "Your data and payments are handled properly" | **CONFIRMED** | seeded |
| Supporting text | UNREADABLE | empty |
| **Six** security cards | CONFIRMED count = 6 | empty rows |
| Green-bordered card style | CONFIRMED (task) | `nvd-security-card` |
| Per-card icon / heading / supporting description | icon CONFIRMED; **text UNREADABLE; no security claims invented** | editable repeater |

---

## SECTION 9 — Performance statistics

| Element | Status | Value |
|---|---|---|
| Heading "Sites we've built consistently rank, convert, and hold up under real traffic" | **CONFIRMED** | seeded |
| Supporting description | UNREADABLE | empty |
| Small trust indicators | CONFIRMED structure; **text UNREADABLE** | empty repeater |
| Two-column composition + **2x2** grid (4 panels) | CONFIRMED | template slices to 4 |
| **#1** value | **PARTIALLY READABLE / UNVERIFIED** | task says "resembling… verify… never fabricate"; **NOT seeded** |
| **41** value | **PARTIALLY READABLE / UNVERIFIED** | **NOT seeded** |
| **+156%** value | **PARTIALLY READABLE / UNVERIFIED** | **NOT seeded** |
| **12** value | **PARTIALLY READABLE / UNVERIFIED** | **NOT seeded** |
| Stat labels | UNREADABLE | empty |
| Per-panel icon | CONFIRMED; type UNREADABLE | default `trending-up`, editable |
| **No additional statistics** | — | template never renders a 5th; none invented |

---

## SECTION 10 — Footer (four columns)

| Element | Status | Value |
|---|---|---|
| Company logo | UNREADABLE | Customizer; site-name fallback |
| Short company description | UNREADABLE | empty |
| Social media icons | CONFIRMED structure; **urls/labels UNREADABLE** | empty repeater |
| Column 2 heading "Quick Links" | **CONFIRMED** | seeded |
| Column 3 heading "Useful Links" | **CONFIRMED** | seeded |
| Quick Links items | UNREADABLE | empty repeater **or** WP menu `Footer Quick Links` |
| Useful Links items | UNREADABLE | empty repeater **or** WP menu `Footer Useful Links` |
| Column 4 contact heading | CONFIRMED structure; exact word **UNREADABLE** | "Contact" (editable) |
| Contact information + icons | CONFIRMED structure; **values UNREADABLE** | empty repeater (phone/email/address/hours) |
| Bottom copyright | UNREADABLE | empty |
| Legal links row | CONFIRMED structure; **items UNREADABLE** | empty repeater **or** WP menu `Footer Legal Links` |

---

## Global / chrome (not page content)

| Element | Where edited | Status |
|---|---|---|
| Site name | Settings > General | not a hardcoded company name |
| Logo | Appearance > Customize > Site Identity | global |
| Global colors (palette) | Appearance > Customize > Global Theme Settings > Global Colors | global; defaults = provided reference palette |
| Container width / base font size | Appearance > Customize > Global Layout | global |
| Font family | fixed to one family (Oxanium); not page content | global token |
| Header / footer **page content** | Pages > Homepage | not in Customizer (per requirement) |

---

## Summary of uncertainty

- **No reference image** → cannot pixel-verify, cannot confirm which words are
  green-highlighted, exact spacing, exact inner-card copy, exact icons, logo,
  project images, or any value not stated in the task.
- **Pricing** `$890` / `$1,999`: explicitly unverified by task; not seeded.
- **Statistics** `#1`, `41`, `+156%`, `12`: explicitly unverified; not seeded.
- **No factual content fabricated.** All such fields are editable + empty.
