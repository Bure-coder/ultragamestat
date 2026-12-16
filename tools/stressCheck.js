/* Stress test for overlaps with absolutely positioned elements (close buttons, badges, signs, portraits...). It does not change any file.
     NODE_PATH=$(npm root -g) node tools/stressCheck.js "<url with ?uuid=...>" [widths 412,1100] [js to run first, e.g. open a popup] [label]
   1. BASELINE: pairs of (absolute element, other content in the same box) that overlap right now.
   2. STRESS:   every text in the page is made longer (about 25 characters more), one at a time. A new overlap between an absolute element and that text,
                or text that leaves the screen, is a FAIL: the layout only works for the current wording, it has no safety margin.
   Exit code 1 when something is found. Every line is fixed (space reserved on the CONTAINER, not only on the one title) or explained. */
const { chromium } = require('playwright');
const [url, widthsArg, pre, label] = process.argv.slice(2);
const widths = (widthsArg || '412,1100').split(',').map(Number);
(async () => {
  const browser = await chromium.launch();
  let total = 0;
  for (const w of widths) {
    const page = await (await browser.newContext({ viewport: { width: w, height: 900 }, isMobile: w <= 560, hasTouch: w <= 560 })).newPage();
    await page.goto(url); await page.waitForTimeout(1500);
    await page.evaluate(() => document.querySelectorAll('.guideRing,.guideBubble,.tutorialBack,#mobileTabs').forEach(e => e.remove()));
    if (pre) { await page.evaluate(pre); await page.waitForTimeout(1200); }
    const res = await page.evaluate(() => {
      const STRESS = ' - a much longer title here';
      const vis = e => { const r = e.getBoundingClientRect(), s = getComputedStyle(e); return r.width > 0 && r.height > 0 && s.display !== 'none' && s.visibility !== 'hidden' && +s.opacity > 0.05; };
      const ownText = e => [...e.childNodes].filter(n => n.nodeType === 3 && n.textContent.trim()).map(n => n.textContent.trim()).join(' ');
      const name = e => { const t = (ownText(e) || e.getAttribute('aria-label') || e.alt || '').slice(0, 28); return e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + (e.className && typeof e.className === 'string' ? '.' + e.className.trim().split(/\s+/).slice(0, 2).join('.') : '') + (t ? ' "' + t + '"' : ''); };
      const rectOf = e => {
        if (!ownText(e) || /^(BUTTON|A|INPUT|SELECT|IMG)$/.test(e.tagName)) return e.getBoundingClientRect();
        const rg = document.createRange(); let u = null;
        [...e.childNodes].filter(n => n.nodeType === 3 && n.textContent.trim()).forEach(n => { rg.selectNodeContents(n); const r = rg.getBoundingClientRect(); if (!r.width) return; u = u ? { left: Math.min(u.left, r.left), right: Math.max(u.right, r.right), top: Math.min(u.top, r.top), bottom: Math.max(u.bottom, r.bottom) } : { left: r.left, right: r.right, top: r.top, bottom: r.bottom }; });
        return u || e.getBoundingClientRect();
      };
      /* text that is cut by an ancestor with overflow hidden / auto (ellipsis, scroll box) is not "sticking out": clip its rectangle to that ancestor */
      const clipped = (e, r) => { let o = { left: r.left, right: r.right, top: r.top, bottom: r.bottom };
        for (let p = e.parentElement; p && p !== document.body; p = p.parentElement) { const s = getComputedStyle(p); if (s.overflowX !== 'visible' || s.overflowY !== 'visible') { const q = p.getBoundingClientRect(); o = { left: Math.max(o.left, q.left), right: Math.min(o.right, q.right), top: Math.max(o.top, q.top), bottom: Math.min(o.bottom, q.bottom) }; } }
        if (e !== document.body) { const s = getComputedStyle(e); if (s.overflowX !== 'visible') { const q = e.getBoundingClientRect(); o = { left: Math.max(o.left, q.left), right: Math.min(o.right, q.right), top: o.top, bottom: o.bottom }; } }
        return o; };
      const all = [...document.body.querySelectorAll('*')].filter(e => !/^(SCRIPT|STYLE|BR|PATH|DEFS)$/i.test(e.tagName) && vis(e) && !e.closest('#menuDrawer,#lootDrawer') && (r => r.right > 0 && r.left < innerWidth)(e.getBoundingClientRect()));
      const isContent = e => ownText(e) || /^(BUTTON|A|INPUT|SELECT|IMG)$/.test(e.tagName);
      const abs = all.filter(e => getComputedStyle(e).position === 'absolute' && isContent(e) && e.getBoundingClientRect().width < 700);
      const content = all.filter(isContent);
      const pairs = () => {
        const out = new Map();
        for (const a of abs) { const ra = a.getBoundingClientRect(), box = a.offsetParent;
          for (const c of content) {
            if (c === a || a.contains(c) || c.contains(a)) continue;
            if (box && !box.contains(c) && !c.contains(box)) continue;
            const rc = clipped(c, rectOf(c)), iw = Math.min(ra.right, rc.right) - Math.max(ra.left, rc.left), ih = Math.min(ra.bottom, rc.bottom) - Math.max(ra.top, rc.top);
            if (iw > 3 && ih > 3) out.set(all.indexOf(a) + '|' + all.indexOf(c), [a, c]);
          } }
        return out;
      };
      const base = pairs(), found = [], seen = new Set();
      const baseline = [...base.values()].map(([a, c]) => name(a) + '  overlaps  ' + name(c));
      const W = innerWidth;
      content.filter(e => ownText(e) && rectOf(e).top < innerHeight + 400).slice(0, 120).forEach(t => {
        const nodes = [...t.childNodes].filter(n => n.nodeType === 3 && n.textContent.trim()), n = nodes[nodes.length - 1], old = n.textContent;
        n.textContent = old + STRESS;
        const now = pairs(); const r = clipped(t, rectOf(t));
        now.forEach(([a, c], k) => { if (!base.has(k) && (c === t || a === t)) { const m = 'FAIL  longer text of ' + name(t) + '  ->  overlaps  ' + name(a === t ? c : a); if (!seen.has(m)) { seen.add(m); found.push(m); } } });
        if (r.right > W + 1 || r.left < -1) { const m = 'FAIL  longer text of ' + name(t) + '  ->  leaves the screen'; if (!seen.has(m)) { seen.add(m); found.push(m); } }
        n.textContent = old;
      });
      return { baseline, found, abs: abs.map(name) };
    });
    console.log('== ' + (label || url) + '   width ' + w + '   (' + res.abs.length + ' absolute elements checked)');
    console.log(res.baseline.length ? res.baseline.map(x => '  NOW   ' + x).join('\n') : '  baseline: no overlaps now');
    console.log(res.found.length ? res.found.map(x => '  ' + x).join('\n') : '  stress: nothing found');
    total += res.baseline.length + res.found.length;
    await page.context().close();
  }
  await browser.close();
  process.exitCode = total ? 1 : 0;
})();
