/**
 * Dependency-free browser verification harness using Firefox WebDriver BiDi.
 *
 * Start Firefox first:
 *   "/Applications/Firefox Developer Edition.app/Contents/MacOS/firefox" \
 *     --headless --new-instance --profile /tmp/nvd-ff-corrective \
 *     --remote-debugging-port=9223 --no-remote about:blank
 *
 * Then run (from the theme root):
 *   node tests/browser-layout.mjs
 *
 * Writes fresh screenshots + a machine-readable report to docs/screenshots/.
 * Optional: NVD_URL, NVD_WS.
 */

import fs from 'node:fs';
import path from 'node:path';

const URL_TO_TEST = process.env.NVD_URL || 'http://trial.local/';
const WS_URL = process.env.NVD_WS || 'ws://127.0.0.1:9223/session';
const OUT_DIR = path.resolve(process.env.NVD_OUT_DIR || 'docs/screenshots');

const VIEWPORTS = [
  { width: 1440, height: 900 },
  { width: 1280, height: 800 },
  { width: 1024, height: 768 },
  { width: 768, height: 1024 },
  { width: 430, height: 932 },
  { width: 390, height: 844 },
  { width: 360, height: 800 },
];
const FULL_SHOT_WIDTHS = [1440, 1024, 768, 390, 360];

fs.mkdirSync(OUT_DIR, { recursive: true });
for (const file of fs.readdirSync(OUT_DIR)) {
  if (/^(contact-direct-|home-active-|home-|focus-|layout-report|corrective-report)/.test(file)) {
    fs.rmSync(path.join(OUT_DIR, file), { recursive: true, force: true });
  }
}

const ws = new WebSocket(WS_URL);
let nextId = 1;
const pending = new Map();
const consoleErrors = [];
let context = '';

ws.addEventListener('message', (event) => {
  const msg = JSON.parse(event.data);
  if (msg.id && pending.has(msg.id)) {
    const { resolve, reject } = pending.get(msg.id);
    pending.delete(msg.id);
    if (msg.error) reject(new Error(`${msg.error}: ${JSON.stringify(msg.message ?? '')}`));
    else resolve(msg.result);
    return;
  }
  if (msg.method === 'log.entryAdded') {
    const entry = msg.params?.entry ?? {};
    if (entry.level === 'error') consoleErrors.push({ text: entry.text, url: entry.url, line: entry.lineNumber });
  }
});

function send(method, params = {}) {
  const id = nextId++;
  return new Promise((resolve, reject) => {
    pending.set(id, { resolve, reject });
    ws.send(JSON.stringify({ id, method, params }));
  });
}

function sleep(ms) {
  return new Promise((resolve) => setTimeout(resolve, ms));
}

function unwrap(value) {
  if (!value || typeof value !== 'object') return value;
  if (value.type === 'null') return null;
  if (value.type === 'object' && Array.isArray(value.value)) {
    return Object.fromEntries(value.value.map(([key, val]) => [key, unwrap(val)]));
  }
  if (value.type === 'array' && Array.isArray(value.value)) return value.value.map(unwrap);
  if (Object.hasOwn(value, 'value')) return unwrap(value.value);
  return value;
}

async function evaluate(expression) {
  const result = await send('script.evaluate', {
    expression,
    target: { context },
    awaitPromise: false,
    resultOwnership: 'root',
  });
  if (result.type !== 'success') throw new Error(JSON.stringify(result));
  return unwrap(result.result);
}

async function capture(filename) {
  const shot = await send('browsingContext.captureScreenshot', {
    context,
    format: { type: 'png' },
  });
  const file = path.join(OUT_DIR, filename);
  fs.writeFileSync(file, Buffer.from(shot.data, 'base64'));
  return path.relative(process.cwd(), file);
}

const AUDIT = `(() => {
  const cs = (el) => getComputedStyle(el);
  const rect = (el) => {
    if (!el) return null;
    const r = el.getBoundingClientRect();
    return { x: Math.round(r.x), y: Math.round(r.y), w: Math.round(r.width), h: Math.round(r.height),
      top: Math.round(r.top), bottom: Math.round(r.bottom), left: Math.round(r.left), right: Math.round(r.right) };
  };
  const de = document.documentElement;
  const vw = de.clientWidth;
  const header = document.querySelector('.nvd-header');
  const headerInner = document.querySelector('.nvd-header__inner');
  const heroInner = document.querySelector('.nvd-hero__inner');
  const logo = document.querySelector('.nvd-header__brand .nvd-logo');
  const footerLogo = document.querySelector('.nvd-footer__logo .nvd-logo');
  const nav = document.getElementById('nvd-header-nav');
  const toggle = document.querySelector('.nvd-nav-toggle');
  const actions = document.querySelector('.nvd-header__actions');

  const overflowing = Array.from(document.querySelectorAll('body *')).filter((el) => {
    if (el.closest('.nvd-atmosphere, .nvd-carousel, .nvd-form__hp')) return false;
    const c = cs(el);
    if (c.display === 'none' || c.visibility === 'hidden' || c.position === 'fixed' || c.position === 'absolute') return false;
    const r = el.getBoundingClientRect();
    return r.width > 0 && (r.right > vw + 1 || r.left < -1);
  }).slice(0, 12).map((el) => ({ tag: el.tagName, cls: String(el.className || '').slice(0, 70), ...rect(el) }));

  const sectionEls = Array.from(document.querySelectorAll('.nvd-homepage > .nvd-section'));
  const sections = sectionEls.map((s) => {
    const r = rect(s);
    const escaping = Array.from(s.querySelectorAll('*')).filter((el) => {
      if (el.closest('.nvd-atmosphere, .nvd-carousel, .nvd-form__hp')) return false;
      const c = cs(el);
      if (c.display === 'none' || c.visibility === 'hidden' || c.position === 'absolute' || c.position === 'fixed') return false;
      const er = el.getBoundingClientRect();
      return er.bottom > r.bottom + 2 || er.right > r.right + 2 || er.left < r.left - 2;
    }).slice(0, 8).map((el) => ({ tag: el.tagName, cls: String(el.className || '').slice(0, 60), ...rect(el) }));
    return { id: s.id || null, cls: String(s.className), ...r, cssHeight: cs(s).height,
      cssMinHeight: cs(s).minHeight, cssMaxHeight: cs(s).maxHeight,
      snapAlign: cs(s).scrollSnapAlign, escaping,
      heading: (s.querySelector('h1,h2') || {}).textContent?.replace(/\\s+/g, ' ').trim().slice(0, 70) || null };
  });
  const overlaps = [];
  for (let i = 0; i < sections.length - 1; i++) {
    if (sections[i].bottom > sections[i + 1].top + 1) overlaps.push([sections[i].id, sections[i + 1].id]);
  }

  function minFont(els) {
    let min = 1e6;
    els.forEach((el) => {
      Array.from(el.querySelectorAll('*')).forEach((node) => {
        if (node.children.length || !node.textContent.trim()) return;
        if (node.closest('.nvd-form__hp')) return;
        min = Math.min(min, parseFloat(cs(node).fontSize) || 16);
      });
    });
    return Number.isFinite(min) ? min : null;
  }
  const cardGroups = {
    services: '.nvd-section--services .nvd-feature-card',
    process: '.nvd-section--process .nvd-feature-card',
    benefits: '.nvd-advantages__panel .nvd-benefit-card',
    pricing: '.nvd-pricing-card',
    portfolio: '.nvd-portfolio-card',
    security: '.nvd-section--security .nvd-feature-card',
    stats: '.nvd-stat',
  };
  const cards = Object.fromEntries(Object.entries(cardGroups).map(([key, selector]) => {
    const els = Array.from(document.querySelectorAll(selector));
    return [key, { count: els.length, hasBaseClass: els.every((el) => el.classList.contains('nvd-card')),
      rects: els.map(rect), minFontPx: minFont(els),
      border: els[0] ? cs(els[0]).borderTopWidth + ' ' + cs(els[0]).borderTopColor : null,
      radius: els[0] ? cs(els[0]).borderTopLeftRadius : null,
      padding: els[0] ? cs(els[0]).paddingTop : null }];
  }));

  const priceCards = Array.from(document.querySelectorAll('.nvd-pricing-card')).map((card) => {
    const name = card.querySelector('.nvd-pricing-card__name');
    const media = card.querySelector('.nvd-pricing-card__media');
    return { card: rect(card), name: rect(name), media: rect(media),
      mediaHeight: media ? Math.round(media.getBoundingClientRect().height) : null,
      mediaCssMinHeight: media ? cs(media).minHeight : null };
  });

  const track = document.querySelector('[data-nvd-track]');
  const slides = Array.from(document.querySelectorAll('.nvd-carousel__slide'));
  const carousel = {
    trackOverflowX: track ? cs(track).overflowX : null,
    trackSnap: track ? cs(track).scrollSnapType : null,
    slideSnap: slides[0] ? cs(slides[0]).scrollSnapAlign : null,
    slideStop: slides[0] ? cs(slides[0]).scrollSnapStop : null,
    touchAction: track ? cs(track).touchAction : null,
    transform: track ? cs(track).transform : null,
    slideWidths: slides.map((s) => Math.round(s.getBoundingClientRect().width)),
    trackTabIndex: track ? track.getAttribute('tabindex') : null,
  };

  const atmosphereText = Array.from(document.querySelectorAll('.nvd-atmosphere *'))
    .filter((el) => el.children.length === 0 && el.textContent.trim())
    .map((el) => el.textContent.trim());
  const pseudoText = [];
  document.querySelectorAll('body *').forEach((el) => {
    for (const p of ['::before', '::after']) {
      const content = cs(el, p).content || '';
      if (content && content !== 'none' && content !== 'normal' && /[A-Za-z0-9]/.test(content)) {
        pseudoText.push(String(el.className || el.tagName) + p + ':' + content);
      }
    }
  });
  const svgText = Array.from(document.querySelectorAll('svg text')).map((el) => el.textContent.trim());
  const visibleText = document.body.innerText || '';
  const placeholderTerms = ['draft','placeholder','lorem','ipsum','todo','tbd','confirm','coming soon',
    'sample text','example only','dummy','test content','temporary','unfinished','replace me','add text',
    'suggested text','illustrative'];
  const placeholders = placeholderTerms.filter((term) => new RegExp('\\\\b' + term.replace(/ /g, '\\\\s+') + '\\\\b', 'i').test(visibleText));

  const navLinks = Array.from(document.querySelectorAll('#nvd-header-nav a')).map((a) => ({
    text: a.textContent.trim(), href: a.getAttribute('href'),
    targetExists: a.getAttribute('href')?.startsWith('#')
      ? Boolean(document.getElementById(a.getAttribute('href').slice(1))) : null,
    ariaCurrent: a.getAttribute('aria-current'),
    activeClass: a.classList.contains('is-active'),
  }));
  const ids = Array.from(document.querySelectorAll('[id]')).map((el) => el.id);
  const duplicateIds = ids.filter((id, i) => ids.indexOf(id) !== i);

  const requiredIds = ['home','services','process','why-us','pricing','work','contact'];
  const idCounts = Object.fromEntries(requiredIds.map((id) => [id, document.querySelectorAll('[id="' + id + '"]').length]));
  idCounts['quote-form'] = document.querySelectorAll('[id="quote-form"]').length;
  const semanticIdsUnique = Object.values(idCounts).every((n) => n === 1);
  const contactInsideHome = Boolean(document.querySelector('#home #contact'));
  const quoteFormInsideHome = Boolean(document.querySelector('#home #quote-form'));
  const topSections = Array.from(document.querySelectorAll('.nvd-homepage > .page-section[id]'));
  const hashHrefs = navLinks.map((a) => a.href).filter((h) => h && h.startsWith('#'));
  const hashTargetsUnique = hashHrefs.every((h) => document.querySelectorAll('[id="' + h.slice(1) + '"]').length === 1);
  const observedIds = Array.from(document.querySelectorAll('[data-nvd-observed]')).map((el) => el.id);
  const navTargetIds = navLinks.map((a) => {
    if (!a.href) return null;
    if (a.href.startsWith('#')) return a.href.slice(1);
    return a.href === location.origin + '/' || a.href === '/' ? 'home' : null;
  }).filter(Boolean);
  const observedMatchesNav = observedIds.length === navTargetIds.length
    && observedIds.every((id, i) => id === navTargetIds[i]);

  function logoInfo(el) {
    if (!el) return null;
    return { href: el.getAttribute('href'), label: el.getAttribute('aria-label'),
      hasImg: Boolean(el.querySelector('img')), markTag: el.querySelector('svg')?.tagName || null,
      markAriaHidden: el.querySelector('svg')?.getAttribute('aria-hidden') || null,
      markFocusable: el.querySelector('svg')?.getAttribute('focusable') || null,
      wordmark: el.querySelector('.nvd-logo__wordmark')?.textContent.trim() || null,
      variants: Array.from(el.classList).filter((c) => c.startsWith('nvd-logo--')) };
  }

  const formControls = Array.from(document.querySelectorAll('.nvd-quote-form input:not([type=hidden]), .nvd-quote-form select, .nvd-quote-form textarea'))
    .filter((el) => !el.closest('.nvd-form__hp'))
    .map((el) => ({ id: el.id, w: Math.round(el.getBoundingClientRect().width), fontPx: parseFloat(cs(el).fontSize) }));

  const decor = Array.from(document.querySelectorAll('.nvd-atmosphere, .nvd-atmosphere *')).slice(0, 4)
    .map((el) => ({ cls: String(el.className), pointerEvents: cs(el).pointerEvents, position: cs(el).position }));

  return {
    url: location.href, clientWidth: vw, innerWidth: window.innerWidth,
    scrollWidth: de.scrollWidth, bodyScrollWidth: document.body.scrollWidth, scrollHeight: de.scrollHeight,
    bodyOverflowX: cs(document.body).overflowX,
    rootScrollSnap: cs(de).scrollSnapType, bodyScrollSnap: cs(document.body).scrollSnapType,
    rootScrollBehavior: cs(de).scrollBehavior, scrollPaddingTop: cs(de).scrollPaddingTop,
    servicesScrollMarginTop: document.getElementById('services') ? cs(document.getElementById('services')).scrollMarginTop : null,
    snapAligns: topSections.map((el) => cs(el).scrollSnapAlign),
    innerSnapAligns: Array.from(document.querySelectorAll('#quote-form, .nvd-pricing-card, .nvd-hero__form-panel, .nvd-footer__col')).map((el) => cs(el).scrollSnapAlign),
    headerHeight: header ? Math.round(header.getBoundingClientRect().height) : null,
    headerRect: rect(header), headerInnerRect: rect(headerInner), heroInnerRect: rect(heroInner),
    alignment: headerInner && heroInner ? { leftDelta: Math.round(headerInner.getBoundingClientRect().left - heroInner.getBoundingClientRect().left),
      rightDelta: Math.round(headerInner.getBoundingClientRect().right - heroInner.getBoundingClientRect().right) } : null,
    verticalCenters: { header: header ? Math.round(header.getBoundingClientRect().top + header.getBoundingClientRect().height / 2) : null,
      logo: logo ? Math.round(logo.getBoundingClientRect().top + logo.getBoundingClientRect().height / 2) : null,
      nav: nav && cs(nav).display !== 'none' ? Math.round(nav.getBoundingClientRect().top + nav.getBoundingClientRect().height / 2) : null,
      actions: actions ? Math.round(actions.getBoundingClientRect().top + actions.getBoundingClientRect().height / 2) : null },
    navDisplay: nav ? cs(nav).display : null, toggleDisplay: toggle ? cs(toggle).display : null,
    activeLinks: navLinks.filter((a) => a.ariaCurrent).map((a) => a.text),
    activeCount: navLinks.filter((a) => a.ariaCurrent).length,
    activeClassCount: navLinks.filter((a) => a.activeClass).length,
    logo: logoInfo(logo), footerLogo: logoInfo(footerLogo),
    sections, overlaps, overflowing, cards, priceCards, carousel,
    atmosphereText, pseudoText, svgText, placeholders, navLinks, duplicateIds,
    idCounts, semanticIdsUnique, contactInsideHome, quoteFormInsideHome,
    topSectionIds: topSections.map((el) => el.id),
    hashHrefs, hashTargetsUnique, observedIds, observedMatchesNav,
    emptyHrefCount: document.querySelectorAll('a[href="#"], a:not([href])').length,
    formControls, decor,
    policyLinks: Array.from(document.querySelectorAll('a')).filter((a) => /privacy/i.test(a.textContent)).map((a) => a.getAttribute('href')),
    h1Count: document.querySelectorAll('h1').length,
    loadedImages: Array.from(document.querySelectorAll('img')).filter((img) => img.complete && img.naturalWidth > 0).length,
    totalImages: document.querySelectorAll('img').length,
  };
})()`;

const STATE = `(() => {
  const active = Array.from(document.querySelectorAll('#nvd-header-nav a[aria-current]')).map((a) => a.textContent.trim());
  const header = document.querySelector('.nvd-header');
  const ids = ['home','services','process','why-us','pricing','work','contact','security','metrics','quote-form'];
  const targets = Object.fromEntries(ids.map((id) => {
    const el = document.getElementById(id);
    if (!el) return [id, null];
    const r = el.getBoundingClientRect();
    return [id, { top: Math.round(r.top), bottom: Math.round(r.bottom), height: Math.round(r.height) }];
  }));
  const heading = document.querySelector('#contact .nvd-section-heading__title');
  const hr = heading ? heading.getBoundingClientRect() : null;
  return { hash: location.hash, scrollY: Math.round(window.scrollY),
    headerBottom: Math.round(header.getBoundingClientRect().bottom),
    contactHeading: hr ? { top: Math.round(hr.top), bottom: Math.round(hr.bottom) } : null,
    active, targets };
})()`;

async function settle(ms = 1000) {
  await sleep(ms);
  return evaluate(STATE);
}

async function clickNav(hash) {
  return evaluate(`(() => {
    const links = Array.from(document.querySelectorAll('#nvd-header-nav a'));
    const a = '${hash}' === '#home'
      ? links.find((x) => x.textContent.trim() === 'Home' || x.getAttribute('href') === '/' || x.getAttribute('href') === location.origin + '/')
      : links.find((x) => x.getAttribute('href') === '${hash}');
    if (!a) return null;
    a.click();
    return Array.from(document.querySelectorAll('#nvd-header-nav a[aria-current]')).map((x) => x.textContent.trim());
  })()`);
}

async function setScroll(kind) {
  return evaluate(`(() => {
    const de = document.documentElement;
    if ('${kind}' === 'top') window.scrollTo(0, 0);
    else if ('${kind}' === 'middle') window.scrollTo(0, Math.round(de.scrollHeight * 0.45));
    else window.scrollTo(0, de.scrollHeight);
    return Math.round(window.scrollY);
  })()`);
}

async function testAnchors(width, height, includeClicks) {
  await send('browsingContext.setViewport', { context, viewport: { width, height } });
  const result = { width, direct: [], clicks: [], history: [] };
  const hashes = ['#home', '#services', '#process', '#why-us', '#pricing', '#work', '#contact'];

  for (const hash of hashes) {
    await send('browsingContext.navigate', { context, url: URL_TO_TEST + hash, wait: 'complete' });
    result.direct.push({ hash, ...(await settle(850)) });
  }

  if (includeClicks) {
    await send('browsingContext.navigate', { context, url: URL_TO_TEST, wait: 'complete' });
    await sleep(600);
    for (const from of ['top', 'middle', 'bottom']) {
      for (const hash of hashes) {
        await setScroll(from);
        await sleep(700);
        const immediate = await clickNav(hash);
        result.clicks.push({ from, hash, immediate, ...(await settle(850)) });
      }
    }
    await send('browsingContext.navigate', { context, url: URL_TO_TEST + '#services', wait: 'complete' });
    await sleep(800);
    await clickNav('#pricing');
    await settle(850);
    await evaluate('history.back()');
    result.history.push({ action: 'back', ...(await settle(850)) });
    await evaluate('history.forward()');
    result.history.push({ action: 'forward', ...(await settle(850)) });
  }
  return result;
}

async function testInteractions(width, height) {
  await send('browsingContext.setViewport', { context, viewport: { width, height } });
  await send('browsingContext.navigate', { context, url: URL_TO_TEST, wait: 'complete' });
  await sleep(650);

  const menuState = `(() => {
    const t = document.querySelector('.nvd-nav-toggle');
    const n = document.getElementById('nvd-header-nav');
    const h = document.querySelector('.nvd-header');
    return { expanded: t?.getAttribute('aria-expanded'), open: n?.classList.contains('is-open'),
      navDisplay: n ? getComputedStyle(n).display : null,
      htmlLocked: document.documentElement.classList.contains('nvd-nav-open'),
      bodyOverflow: getComputedStyle(document.body).overflow,
      focus: document.activeElement?.textContent?.trim().slice(0, 40) || document.activeElement?.tagName || null,
      headerBottom: h ? Math.round(h.getBoundingClientRect().bottom) : null };
  })()`;

  const menu = {};
  menu.initial = await evaluate(menuState);
  await evaluate(`document.querySelector('.nvd-nav-toggle').click()`);
  menu.opened = await evaluate(menuState);
  await evaluate(`document.dispatchEvent(new KeyboardEvent('keydown',{key:'Escape',bubbles:true}))`);
  menu.escape = await evaluate(menuState);
  await evaluate(`document.querySelector('.nvd-nav-toggle').click()`);
  await evaluate(`Array.from(document.querySelectorAll('#nvd-header-nav a')).find((a) => a.getAttribute('href') === '#services').click()`);
  await sleep(900);
  menu.linkSelect = await evaluate(`(() => {
    const s = document.getElementById('services');
    const h = document.querySelector('.nvd-header');
    return { hash: location.hash, targetTop: Math.round(s.getBoundingClientRect().top),
      headerBottom: Math.round(h.getBoundingClientRect().bottom),
      open: document.getElementById('nvd-header-nav').classList.contains('is-open'),
      active: Array.from(document.querySelectorAll('#nvd-header-nav a[aria-current]')).map((a) => a.textContent.trim()) };
  })()`);

  await send('browsingContext.navigate', { context, url: URL_TO_TEST, wait: 'complete' });
  await sleep(550);
  const carouselState = `(() => {
    const t = document.querySelector('[data-nvd-track]');
    const next = document.querySelector('[data-nvd-next]');
    const prev = document.querySelector('[data-nvd-prev]');
    return { scrollLeft: Math.round(t.scrollLeft), max: Math.round(t.scrollWidth - t.clientWidth),
      overflowX: getComputedStyle(t).overflowX, snap: getComputedStyle(t).scrollSnapType,
      touchAction: getComputedStyle(t).touchAction, transform: getComputedStyle(t).transform,
      tabIndex: t.getAttribute('tabindex'), nextDisabled: next?.disabled, prevDisabled: prev?.disabled };
  })()`;
  const carousel = { initial: await evaluate(carouselState) };
  await evaluate(`document.querySelector('[data-nvd-next]').click()`);
  await sleep(300);
  carousel.afterNext = await evaluate(carouselState);
  await evaluate(`document.querySelector('[data-nvd-track]').dispatchEvent(new KeyboardEvent('keydown',{key:'ArrowLeft',bubbles:true,cancelable:true}))`);
  await sleep(300);
  carousel.afterArrowLeft = await evaluate(carouselState);

  const form = await evaluate(`(() => {
    const f = document.getElementById('quote-form');
    f.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    return { status: (f.querySelector('.nvd-form__status')?.textContent || '').trim(),
      invalid: f.querySelectorAll('[aria-invalid="true"]').length, novalidate: f.hasAttribute('novalidate') };
  })()`);

  return { width, menu, carousel, form };
}

async function testSemanticFlows(width, height, captureShots = false) {
  await send('browsingContext.setViewport', { context, viewport: { width, height } });

  async function state() {
    return settle(900);
  }

  async function clickHeaderQuote() {
    return evaluate(`(() => {
      const a = Array.from(document.querySelectorAll('a')).find((x) => x.getAttribute('href') === '#quote-form');
      if (!a) return null;
      a.click();
      return Array.from(document.querySelectorAll('#nvd-header-nav a[aria-current]')).map((x) => x.textContent.trim());
    })()`);
  }

  const flows = {};

  /* 1. No hash: Hero visible, HOME active. */
  await send('browsingContext.navigate', { context, url: URL_TO_TEST, wait: 'complete' });
  flows.noHash = await state();
  if (captureShots) flows.noHashScreenshot = await capture(`home-active-${width}.png`);

  /* 2. Direct /#contact: standalone Contact section, heading below header. */
  await send('browsingContext.navigate', { context, url: URL_TO_TEST + '#contact', wait: 'complete' });
  flows.directContact = await state();
  if (captureShots) flows.contactScreenshot = await capture(`contact-direct-${width}.png`);

  /* 3. Click CONTACT from the top of the page. */
  await send('browsingContext.navigate', { context, url: URL_TO_TEST, wait: 'complete' });
  await setScroll('top');
  await sleep(400);
  flows.clickContactImmediate = await clickNav('#contact');
  flows.clickContact = await state();

  /* 4. Click the quote CTA: lands on the Hero form, HOME stays active. */
  await send('browsingContext.navigate', { context, url: URL_TO_TEST, wait: 'complete' });
  await sleep(500);
  flows.quoteImmediate = await clickHeaderQuote();
  flows.quoteCta = await state();

  /* 5. Click HOME after reaching Contact. */
  await send('browsingContext.navigate', { context, url: URL_TO_TEST + '#contact', wait: 'complete' });
  await sleep(600);
  await clickNav('#home');
  flows.homeAfterContact = await state();

  /* 6. Browser Back/Forward keep hash + active state consistent. */
  await send('browsingContext.navigate', { context, url: URL_TO_TEST + '#contact', wait: 'complete' });
  await sleep(600);
  await clickNav('#home');
  await sleep(600);
  await evaluate('history.back()');
  flows.historyBack = await state();
  await evaluate('history.forward()');
  flows.historyForward = await state();

  return { width, height, flows };
}

async function focusCapture(selector, filename, targetWidth, targetHeight, toBottom = false) {
  await send('browsingContext.setViewport', { context, viewport: { width: targetWidth, height: targetHeight } });
  await evaluate(`(() => {
    document.documentElement.style.scrollBehavior = 'auto';
    if (${toBottom ? 'true' : 'false'}) { window.scrollTo(0, document.documentElement.scrollHeight); return window.scrollY; }
    if ('${selector}' === '.nvd-header' || '${selector}' === '.nvd-hero') {
      window.scrollTo(0, 0);
      return Math.round(window.scrollY);
    }
    const el = document.querySelector('${selector}');
    if (!el) return 0;
    const y = el.getBoundingClientRect().top + window.scrollY - 80;
    window.scrollTo(0, Math.max(0, y));
    return Math.round(window.scrollY);
  })()`);
  await sleep(250);
  return capture(filename);
}

async function run() {
  await new Promise((resolve, reject) => {
    ws.addEventListener('open', resolve, { once: true });
    ws.addEventListener('error', (e) => reject(new Error(e.message)), { once: true });
  });

  await send('session.new', { capabilities: { alwaysMatch: { browserName: 'firefox' } } });
  await send('session.subscribe', { events: ['log.entryAdded'] });
  const tab = await send('browsingContext.create', { type: 'tab' });
  context = tab.context;

  const report = {
    url: URL_TO_TEST,
    browser: 'Firefox Developer Edition (headless, WebDriver BiDi)',
    generatedAt: new Date().toISOString(),
    viewports: [],
    anchors: {},
    interactions: [],
    semanticFlows: [],
    screenshots: [],
    consoleErrors,
  };

  for (const vp of VIEWPORTS) {
    await send('browsingContext.setViewport', { context, viewport: vp });
    await send('browsingContext.navigate', { context, url: URL_TO_TEST, wait: 'complete' });
    await sleep(500);

    const audit = await evaluate(AUDIT);
    await evaluate(`(() => { document.querySelectorAll('img').forEach((img) => { img.loading = 'eager'; }); return true; })()`);
    await sleep(500);
    const imageLoad = await evaluate(`(() => {
      const imgs = Array.from(document.querySelectorAll('img'));
      const failed = imgs.filter((img) => !img.complete || img.naturalWidth === 0).map((img) => img.currentSrc || img.src);
      return { total: imgs.length, loaded: imgs.length - failed.length, failed };
    })()`);

    let screenshot = null;
    if (FULL_SHOT_WIDTHS.includes(vp.width)) {
      const fullHeight = Math.min(audit.scrollHeight, 18000);
      await send('browsingContext.setViewport', { context, viewport: { width: vp.width, height: fullHeight } });
      await sleep(220);
      screenshot = await capture(`home-${vp.width}.png`);
      await send('browsingContext.setViewport', { context, viewport: vp });
    }

    report.viewports.push({ viewport: vp, audit, imageLoad, screenshot,
      noHorizontalOverflow: audit.scrollWidth <= audit.clientWidth && audit.overflowing.length === 0,
      noOverlap: audit.overlaps.length === 0,
      noEscaping: audit.sections.every((s) => s.escaping.length === 0),
      oneActiveLink: audit.activeCount === 1,
      sharedAlignment: audit.alignment && Math.abs(audit.alignment.leftDelta) <= 1 && Math.abs(audit.alignment.rightDelta) <= 1,
      pricingEqual: audit.priceCards.length === 2
        && Math.abs(audit.priceCards[0].card.w - audit.priceCards[1].card.w) <= 1
        && (vp.width >= 1024 ? Math.abs(audit.priceCards[0].card.y - audit.priceCards[1].card.y) <= 2
          : Math.abs(audit.priceCards[0].card.y - audit.priceCards[1].card.y) > 2),
      mobilePricingOrder: vp.width >= 768 || audit.priceCards.every((p) => !p.name || !p.media || p.media.top >= p.name.bottom - 2),
      semanticIdsUnique: audit.semanticIdsUnique && audit.duplicateIds.length === 0,
      semanticStructure: !audit.contactInsideHome && audit.quoteFormInsideHome,
      uniqueNavTargets: audit.hashTargetsUnique && audit.observedMatchesNav,
      snapSafety: audit.snapAligns.length === 7 && audit.snapAligns.every((v) => v === 'start')
        && audit.innerSnapAligns.every((v) => v !== 'start'),
      activeState: audit.activeCount === 1 && audit.activeClassCount === 1,
    });

    console.log(`${vp.width}x${vp.height}: overflow=${audit.overflowing.length} overlap=${audit.overlaps.length} escaping=${audit.sections.reduce((n, s) => n + s.escaping.length, 0)} header=${audit.headerHeight}px align=${audit.alignment?.leftDelta}/${audit.alignment?.rightDelta} active=${audit.activeCount} snap=${audit.rootScrollSnap} images=${imageLoad.loaded}/${imageLoad.total}`);
  }
  const semanticPass = report.viewports.every((v) => v.semanticIdsUnique && v.semanticStructure
    && v.uniqueNavTargets && v.snapSafety && v.activeState);
  console.log(`semantic_ids_structure_nav_snap_active=${semanticPass}`);

  report.anchors.desktop = await testAnchors(1280, 800, true);
  report.anchors.mobile = await testAnchors(390, 844, false);
  report.interactions.push(await testInteractions(390, 844));
  report.interactions.push(await testInteractions(360, 800));
  report.semanticFlows.push(await testSemanticFlows(1440, 900, true));
  report.semanticFlows.push(await testSemanticFlows(390, 844, true));
  report.semanticFlows.push(await testSemanticFlows(360, 800, false));

  await send('browsingContext.navigate', { context, url: URL_TO_TEST, wait: 'complete' });
  await sleep(500);
  report.screenshots.push(await focusCapture('.nvd-header', 'focus-header-1440.png', 1440, 900));
  report.screenshots.push(await focusCapture('.nvd-hero', 'focus-hero-1440.png', 1440, 900));
  report.screenshots.push(await focusCapture('#why-us', 'focus-why-us-1440.png', 1440, 900));
  report.screenshots.push(await focusCapture('#contact', 'focus-contact-1440.png', 1440, 900));
  report.screenshots.push(await focusCapture('#pricing', 'focus-pricing-1440.png', 1440, 900));
  report.screenshots.push(await focusCapture('.nvd-header', 'focus-header-390.png', 390, 844));
  report.screenshots.push(await focusCapture('.nvd-hero', 'focus-hero-390.png', 390, 844));
  report.screenshots.push(await focusCapture('#why-us', 'focus-why-us-390.png', 390, 844));
  report.screenshots.push(await focusCapture('#contact', 'focus-contact-390.png', 390, 844));
  report.screenshots.push(await focusCapture('#pricing', 'focus-pricing-390.png', 390, 844));
  report.screenshots.push(await focusCapture('#work', 'focus-work-390.png', 390, 844));
  report.screenshots.push(await focusCapture('#metrics', 'focus-metrics-390.png', 390, 844));
  report.screenshots.push(await focusCapture('.nvd-footer', 'focus-footer-390.png', 390, 844, true));

  await send('session.end', {});
  fs.writeFileSync(path.join(OUT_DIR, 'corrective-report.json'), JSON.stringify(report, null, 2) + '\n');
  console.log(`consoleErrors=${report.consoleErrors.length}`);
  console.log(`report=${path.join(OUT_DIR, 'corrective-report.json')}`);
  console.log(`screenshots=${report.viewports.filter((v) => v.screenshot).length + report.screenshots.length}`);
  ws.close();
  process.exit(0);
}

run().catch((error) => {
  console.error('BROWSER TEST FAILED:', error.message);
  process.exit(1);
});
