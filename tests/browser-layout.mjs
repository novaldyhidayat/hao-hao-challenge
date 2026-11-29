/**
 * Dependency-free browser layout harness using Firefox WebDriver BiDi.
 *
 * Start Firefox first:
 *   /Applications/Firefox\ Developer\ Edition.app/Contents/MacOS/firefox \
 *     --headless --new-instance --remote-debugging-port=9223 --no-remote about:blank
 *
 * Then run:
 *   node tests/browser-layout.mjs
 *
 * Writes screenshots + a machine-readable report to docs/screenshots/.
 * Optional: NVD_URL (default http://trial.local/), NVD_WS (default BiDi URL).
 */

import fs from 'node:fs';
import path from 'node:path';

const URL_TO_TEST = process.env.NVD_URL || 'http://trial.local/';
const WS_URL = process.env.NVD_WS || 'ws://127.0.0.1:9223/session';
const OUT_DIR = path.resolve('docs/screenshots');
const WIDTHS = [1440, 1280, 1024, 768, 390, 360];

fs.mkdirSync(OUT_DIR, { recursive: true });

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
  if (value.type === 'object' && Array.isArray(value.value)) {
    return Object.fromEntries(value.value.map(([key, val]) => [key, unwrap(val)]));
  }
  if (value.type === 'array' && Array.isArray(value.value)) {
    return value.value.map(unwrap);
  }
  if (Object.hasOwn(value, 'value')) return value.value;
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

const MEASURE = `(() => {
  const de = document.documentElement;
  const vw = de.clientWidth;
  const overflowing = Array.from(document.querySelectorAll('body *')).filter((el) => {
    if (el.closest('.nvd-atmosphere, .nvd-carousel, .nvd-form__hp')) return false;
    const cs = getComputedStyle(el);
    if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') return false;
    const r = el.getBoundingClientRect();
    return r.width > 0 && (r.right > vw + 1 || r.left < -1);
  }).slice(0, 12).map((el) => {
    const r = el.getBoundingClientRect();
    return { tag: el.tagName, cls: String(el.className || '').slice(0, 90), left: Math.round(r.left), right: Math.round(r.right) };
  });

  const rect = (el) => {
    const r = el.getBoundingClientRect();
    return { x: Math.round(r.x), y: Math.round(r.y), width: Math.round(r.width), height: Math.round(r.height) };
  };
  const cards = Array.from(document.querySelectorAll('.nvd-pricing-card')).map(rect);
  const slides = Array.from(document.querySelectorAll('.nvd-carousel__slide')).map(rect);
  const headline = document.querySelector('.nvd-hero__headline');
  const mark = headline && headline.querySelector('mark');
  const cyan = headline && headline.querySelector('.nvd-accent-cyan');
  const form = document.getElementById('nvd-quote-form');
  const track = document.querySelector('[data-nvd-track]');

  return {
    url: location.href,
    title: document.title,
    readyState: document.readyState,
    clientWidth: vw,
    innerWidth: window.innerWidth,
    scrollWidth: de.scrollWidth,
    bodyScrollWidth: document.body.scrollWidth,
    overflowingElements: overflowing,
    pricingCards: cards,
    pricingSideBySide: cards.length === 2 && Math.abs(cards[0].y - cards[1].y) < 2 && Math.abs(cards[0].width - cards[1].width) < 2,
    carouselSlides: slides,
    heroText: headline ? headline.textContent.replace(/\\s+/g, ' ').trim() : '',
    heroBreaks: headline ? headline.querySelectorAll('br').length : 0,
    heroMarkText: mark ? mark.textContent : '',
    heroMarkColor: mark ? getComputedStyle(mark).color : '',
    heroCyanText: cyan ? cyan.textContent : '',
    heroCyanColor: cyan ? getComputedStyle(cyan).color : '',
    h1Count: document.querySelectorAll('h1').length,
    headingLevels: Array.from(document.querySelectorAll('h1,h2,h3,h4,h5,h6')).map((h) => Number(h.tagName[1])),
    emptyHrefCount: document.querySelectorAll('a[href="#"], a:not([href])').length,
    formLabels: Array.from(document.querySelectorAll('.nvd-quote-form label')).map((l) => l.textContent.replace(/\\s+/g, ' ').trim()),
    formFieldCount: document.querySelectorAll('.nvd-quote-form .nvd-form__field').length,
    loadedImages: Array.from(document.querySelectorAll('img')).filter((img) => img.complete && img.naturalWidth > 0).length,
    totalImages: document.querySelectorAll('img').length,
    imageDetails: Array.from(document.querySelectorAll('img')).map((img) => ({
      src: img.currentSrc || img.src,
      loading: img.loading,
      complete: img.complete,
      naturalWidth: img.naturalWidth,
    })),
    sectionOrder: Array.from(document.querySelectorAll('header.nvd-header, .nvd-homepage > section, footer.nvd-footer')).map((el) => {
      const cls = String(el.className || '');
      return cls.split(' ').find((c) => c === 'nvd-header' || c === 'nvd-hero' || c.startsWith('nvd-section--') || c === 'nvd-footer') || el.tagName.toLowerCase();
    }),
    contentWidth: Math.max(0, ...Array.from(document.querySelectorAll('.nvd-container')).map((el) => Math.round(el.getBoundingClientRect().width))),
    carouselTrackTabindex: track ? track.getAttribute('tabindex') : null,
    carouselTrackLabel: track ? track.getAttribute('aria-label') : null,
    navToggleExists: Boolean(document.querySelector('.nvd-nav-toggle')),
    jsEnhanced: document.documentElement.classList.contains('nvd-js'),
    a11y: (() => {
      const ids = Array.from(document.querySelectorAll('[id]')).map((el) => el.id);
      const duplicates = ids.filter((id, i) => ids.indexOf(id) !== i);
      const controls = Array.from(document.querySelectorAll('input:not([type="hidden"]), select, textarea, button'));
      const unlabeledControls = controls.filter((el) => {
        if (el.disabled && el.closest('.nvd-form__hp')) return false;
        const aria = (el.getAttribute('aria-label') || '').trim();
        const text = (el.textContent || '').trim();
        const labelled = el.id && document.querySelector('label[for="' + CSS.escape(el.id) + '"]');
        return !aria && !text && !labelled;
      }).map((el) => el.outerHTML.slice(0, 120));
      const unnamedLinks = Array.from(document.querySelectorAll('a')).filter((a) => {
        const aria = (a.getAttribute('aria-label') || '').trim();
        const text = (a.textContent || '').trim();
        const imgAlt = Array.from(a.querySelectorAll('img')).map((img) => img.alt || '').join(' ').trim();
        return !aria && !text && !imgAlt;
      }).map((a) => a.outerHTML.slice(0, 200));
      const imgsNoAlt = Array.from(document.querySelectorAll('img')).filter((img) => !img.hasAttribute('alt')).length;
      const hiddenFocusable = Array.from(document.querySelectorAll('[aria-hidden="true"] *')).filter((el) => {
        const ti = el.getAttribute('tabindex');
        return ti !== '-1' && !el.disabled && /^(A|BUTTON|INPUT|SELECT|TEXTAREA)$/.test(el.tagName);
      }).length;
      const landmarks = {
        header: document.querySelectorAll('header').length,
        main: document.querySelectorAll('main').length,
        footer: document.querySelectorAll('footer').length,
        nav: document.querySelectorAll('nav').length,
        status: document.querySelectorAll('[role="status"]').length,
      };
      const levels = Array.from(document.querySelectorAll('h1,h2,h3,h4,h5,h6')).map((h) => Number(h.tagName[1]));
      const jumps = levels.filter((level, i) => i > 0 && level > levels[i - 1] + 1);
      return { duplicateIds: duplicates, unlabeledControls, unnamedLinks, imgsNoAlt, hiddenFocusable, landmarks, headingJumps: jumps.length };
    })(),
  };
})()`;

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
    widths: [],
    consoleErrors,
  };

  for (const width of WIDTHS) {
    await send('browsingContext.setViewport', { context, viewport: { width, height: 900 } });
    await send('browsingContext.navigate', { context, url: URL_TO_TEST, wait: 'complete' });
    await sleep(500);

    const measured = await evaluate(MEASURE);

    // Lazy images below the fold are intentionally not loaded on first paint.
    // Force eager loading to prove every image URL actually resolves.
    await evaluate(`(() => { document.querySelectorAll('img').forEach((img) => { img.loading = 'eager'; }); return true; })()`);
    await sleep(600);
    const imageLoad = await evaluate(`(() => {
      const imgs = Array.from(document.querySelectorAll('img'));
      const failed = imgs.filter((img) => !img.complete || img.naturalWidth === 0).map((img) => img.currentSrc || img.src);
      return { total: imgs.length, loaded: imgs.length - failed.length, failed };
    })()`);

    // Exercise interactive behaviour once on a mobile-sized viewport.
    let interaction = null;
    if (width === 390) {
      interaction = await evaluate(`(() => {
        const toggle = document.querySelector('.nvd-nav-toggle');
        const nav = document.getElementById('nvd-header-nav');
        const before = toggle ? toggle.getAttribute('aria-expanded') : null;
        if (toggle) toggle.click();
        const opened = toggle ? toggle.getAttribute('aria-expanded') : null;
        const navOpen = Boolean(nav && nav.classList.contains('is-open'));
        if (toggle) toggle.click();
        const closed = toggle ? toggle.getAttribute('aria-expanded') : null;

        const track = document.querySelector('[data-nvd-track]');
        const next = document.querySelector('[data-nvd-next]');
        const prev = document.querySelector('[data-nvd-prev]');
        const start = track ? track.style.transform : '';
        if (next) next.click();
        const afterClick = track ? track.style.transform : '';
        if (track) track.dispatchEvent(new KeyboardEvent('keydown', { key: 'ArrowLeft', bubbles: true, cancelable: true }));
        const afterKey = track ? track.style.transform : '';

        const form = document.getElementById('nvd-quote-form');
        if (form) form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
        const status = form ? (form.querySelector('.nvd-form__status')?.textContent || '').trim() : '';
        const invalidCount = form ? form.querySelectorAll('[aria-invalid="true"]').length : 0;

        return { navBefore: before, navOpened: opened, navOpenClass: navOpen, navClosed: closed, carouselStart: start, carouselAfterClick: afterClick, carouselAfterArrowLeft: afterKey, formStatus: status, invalidCount, prevDisabled: prev ? prev.disabled : null, nextDisabled: next ? next.disabled : null };
      })()`);
      await sleep(100);
    }

    const shot = await send('browsingContext.captureScreenshot', {
      context,
      format: { type: 'png' },
    });
    const screenshot = path.join(OUT_DIR, `home-${width}.png`);
    fs.writeFileSync(screenshot, Buffer.from(shot.data, 'base64'));

    // Also capture the pricing composition on desktop and mobile.
    let pricingScreenshot = null;
    if (width === 1440 || width === 360) {
      await evaluate(`(() => {
        document.documentElement.style.scrollBehavior = 'auto';
        const el = document.getElementById('nvd-pricing-heading');
        if (el) window.scrollTo(0, el.getBoundingClientRect().top + window.scrollY - 20);
        return window.scrollY;
      })()`);
      await sleep(250);
      const priceShot = await send('browsingContext.captureScreenshot', { context, format: { type: 'png' } });
      pricingScreenshot = path.join(OUT_DIR, `home-${width}-pricing.png`);
      fs.writeFileSync(pricingScreenshot, Buffer.from(priceShot.data, 'base64'));
    }

    report.widths.push({
      requestedWidth: width,
      measured,
      imageLoad,
      interaction,
      screenshot: path.relative(process.cwd(), screenshot),
      pricingScreenshot: pricingScreenshot ? path.relative(process.cwd(), pricingScreenshot) : null,
      noHorizontalOverflow: measured.scrollWidth <= measured.clientWidth && measured.overflowingElements.length === 0,
      pricingEqualSideBySide: width >= 1024 ? measured.pricingSideBySide : !measured.pricingSideBySide,
    });
  }

  await send('session.end', {});
  fs.writeFileSync(path.join(OUT_DIR, 'layout-report.json'), JSON.stringify(report, null, 2) + '\n');

  for (const row of report.widths) {
    const m = row.measured;
    console.log(`${row.requestedWidth}: scroll=${m.scrollWidth}/${m.clientWidth} overflowEls=${m.overflowingElements.length} pricingSideBySide=${m.pricingSideBySide} imgs=${row.imageLoad.loaded}/${row.imageLoad.total} (lazy-at-paint=${m.loadedImages}/${m.totalImages})`);
  }
  console.log(`consoleErrors=${report.consoleErrors.length}`);
  console.log(`report=${path.join(OUT_DIR, 'layout-report.json')}`);
  ws.close();
  process.exit(0);
}

run().catch((error) => {
  console.error('BROWSER TEST FAILED:', error.message);
  process.exit(1);
});
