> **Status:** Superseded by [../RECONSTRUCTION-VERIFICATION.md](../RECONSTRUCTION-VERIFICATION.md), which records the current seeded content, browser layout checks, form submission test and final verification evidence.

# Reference Analysis (programmatic; NOT visual verification)

## ⚠️ Capability limitation (must read)

- **This model cannot view images.** `read` on the reference returns
  *"model does not support image input."* I **cannot** inspect it section by
  section at higher magnification by eye, compare against the rendered page
  visually, or verify exact colors/fonts/spacing/copy/crops.
- **I will not pretend otherwise** and **will not fabricate** unreadable
  pricing, statistics, client/project names, testimonials, logo, or images.
- The reference **exists**: `docs/original-reference.png`. (Requested
  `docs/reference/original-reference.png` does **not**.)

## What I extracted PROGRAMMATICALLY (measured, not eye-read)

- **Format:** PNG, RGB, **2548 × 6720** full-page.
- **Palette (pixel measurement):** predominantly **black `(0,0,0)`**; **dark
  surface ~`#0C1512`**; **~`#5BC952`** bright green (~18.9k px); **`#59AFC0`**
  cyan; green borders; dark green; provided reference palette matches. These
  are *measured*, not confirmed source CSS.
- **Structure (OCR + measurement):** **10 sections**, correct order; 6/5/6/2/
  5/6 counts; 5 carousel; 2x2; 4-col footer; confirmed headings.
- **Saved artifacts (NOT viewable by me; replaceable):**
  `crops/slice-1..10.png`, `crops/header.png`, `crops/footer.png`,
  `ocr-full.txt`. Coarse 10-way splits; boundaries not pixel-exact.

## OCR — explicitly unreliable, NOT treated as fact

OCR (tesseract 5.5.1) on dark/stylized text is **noisy**. It **confirms the
known headings** but inner-card copy is not reliably extractable. **Conflicts
are NOT resolved by guessing:**

| Item | OCR hint | Task says | Decision |
|---|---|---|---|
| Pricing pkg 1 | `$839` | ~`$890`, verify | **not seeded**; flagged |
| Pricing pkg 2 | `$1,999` | ~`$1,999`, verify | **not seeded**; flagged |
| Stat | `156%` | `+156%`, verify | **not seeded**; flagged |
| Stats | `#1`,`41`,`12` unclear | verify; no 5th | **not seeded**; flagged |

## Honest population status (do not claim full population)

- **Confirmed from task + matching OCR headings:** seeded into Homepage.
- **Inner-card titles/descriptions, CTA labels/urls, eyebrow, privacy, form
  options, project names/desc/metrics, footer copy/contact/social, exact
  green-word list, logo, project images, decorative illustrations:** **not
  fabricated**; editable + empty; **documented for human confirmation.**
- **No section is redesigned; structure + order preserved.** No generic stock,
  no repeated placeholder, no emoji, no invented decorative elements. No
  section left *structurally* empty in code, but **unreadable content can't be
  made non-empty without inventing.**

## Required human verification list

Provide original fonts/logo; confirm `$839` vs `$890`; confirm `+156%`;
confirm `#1/41/12` + labels + no 5th; confirm green-highlighted words; confirm
inner copy; add real Media Library images. Then edit **Pages > Homepage**. No
code change needed. **Not claiming pixel-perfect.**
