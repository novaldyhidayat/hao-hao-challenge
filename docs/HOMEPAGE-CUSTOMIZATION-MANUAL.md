# Homepage Customization Manual

All page-specific content is edited on **Pages → Homepage** in WordPress admin.
Global site identity is edited in **Appearance → Customize → Site Identity**.
Navigation is edited in **Appearance → Menus**.

## Opening the editor

1. Go to **Pages**.
2. Edit **Homepage** (the assigned front page).
3. Use the `Novaldy Custom` meta boxes in order. Every section saves with the
   page; there are no separate theme options for page content.

## Header / Navigation

- CTA label/URL, contact label/URL, SEO title, meta description, and favicon are
  editable here.
- If SEO title or meta description is blank, the theme falls back to core site
  identity and the Hero description respectively.
- The primary menu itself is managed in **Appearance → Menus** at the
  `primary` location.

## Hero & Quote Form

- Headline supports `<mark>…</mark>` for green emphasis and
  `<span class="nvd-accent-cyan">… </span>` for cyan emphasis.
- Project types and budget ranges are repeaters: use **Add item**, reorder with
  the arrow buttons or `Alt` + arrow keys, and remove unused rows.
- Every validation/status message is editable in this section. The same values
  are used for field hints, server-side notices, and browser-side status text.
- Validation help remains hidden until a field is actually invalid.

## Sections 3–8

Services, Process, Benefits, Pricing, Portfolio, and Security use repeaters.
Meaningful alt text belongs on each Portfolio row; the media-library alt text is
used only when the row value is blank.

## Pricing

- `currency` accepts three uppercase ISO-style letters, for example `USD`.
  Invalid values fall back to `USD`. The value is emitted as `priceCurrency`
  in JSON-LD.
- Each package has an explicit **Featured package** checkbox. Checking it marks
  that card as featured; position in the list no longer decides this.
- If two packages are both marked featured, both render as featured. Leave the
  checkbox unchecked on all packages if no feature state is desired.

## Statistics

- The layout supports a maximum of four statistic panels. The admin add button
  disables at four, saving drops any extra rows, and the frontend renders at
  most four.

## Footer

- Company description, headings, contact information, social links, and
  copyright are edited on Homepage.
- Footer links come from the assigned menus at `footer-quick`, `footer-useful`,
  and `footer-legal`.
- The Homepage link repeaters with "if no menu assigned" in their labels are
  fallback-only. They appear only when the corresponding menu location has no
  menu assigned.

## Logo

- Set a logo in **Appearance → Customize → Site Identity → Site Logo**.
- Header and footer render the same component. With no custom logo, the
  original inline SVG and site name are shown.

## Saving and checking

1. Click **Update** on the Homepage.
2. Reload the front end and confirm the edited text, link targets, image alt
   text, and form messages.
3. Check the page source for one JSON-LD block with the expected currency.
4. Check narrow widths (390 and 360 px) for overflow or overlap.
