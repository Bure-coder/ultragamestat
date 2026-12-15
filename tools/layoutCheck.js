/* Automatic layout check, run after every UI change, even when the screenshot looks fine.
   Usage (Playwright is installed globally):
     NODE_PATH=$(npm root -g) node tools/layoutCheck.js "<url>" [widths, default 412,1100] [js to run before the check, e.g. "document.querySelector('.btNextStory').click()"]
   It lists, per width: horizontal page overflow, controls / labels that overlap each other, button or label text that wrapped onto several lines,
   text that is cut off, and elements that stick out of their parent. No output lines = nothing found; it never replaces looking at the screenshot. */
const { chromium } = require('playwright');
const url = process.argv[2];
const widths = (process.argv[3] || '412,1100').split(',').map(Number);
const pre = process.argv[4] || '';
(async () => {
  const browser = await chromium.launch();
  let problems = 0;
  for (const w of widths) {
    const ctx = await browser.newContext({ viewport: { width: w, height: 900 }, isMobile: w <= 560, hasTouch: w <= 560 });
    const page = await ctx.newPage();
    await page.goto(url);
    await page.waitForTimeout(1500);
    await page.evaluate(() => document.querySelectorAll('#tutorialWin,.guideRing,.guideBubble,.tutorialBack').forEach(e => e.remove()));
    if (pre) { await page.evaluate(pre); await page.waitForTimeout(500); }
    const found = await page.evaluate(() => {
      const out = [];
      const vis = e => { const r = e.getBoundingClientRect(), s = getComputedStyle(e); return r.width > 1 && r.height > 1 && s.visibility !== 'hidden' && s.display !== 'none' && s.opacity !== '0'; };
      const name = e => (e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + (e.className && typeof e.className === 'string' ? '.' + e.className.trim().split(/\s+/).slice(0, 3).join('.') : '') + ' "' + (e.textContent || '').trim().replace(/\s+/g, ' ').slice(0, 24) + '"');
      if (document.documentElement.scrollWidth > innerWidth) out.push('page overflows horizontally by ' + (document.documentElement.scrollWidth - innerWidth) + 'px');
      const sel = 'button, a.button1, input, select, textarea, [class*="Sign"], [class*="Name"], .urLabel, .close-btn, [class*="Tab"], [class*="Choice"], [class*="Btn"], label, h1, h2, h3, .dialogName';
      const fixedUp = e => { for (let n = e; n && n !== document.body; n = n.parentElement) { const ps = getComputedStyle(n).position; if (ps === 'fixed' || ps === 'sticky') return true; } return false; };
      const els = [...document.querySelectorAll(sel)].filter(e => vis(e) && !fixedUp(e) && !e.closest('#menuDrawer, #mobileTabs, #lootDrawer'));
      for (let i = 0; i < els.length; i++) for (let j = i + 1; j < els.length; j++) {
        const a = els[i], b = els[j];
        if (a.contains(b) || b.contains(a)) continue;
        const r = a.getBoundingClientRect(), q = b.getBoundingClientRect();
        const ox = Math.min(r.right, q.right) - Math.max(r.left, q.left), oy = Math.min(r.bottom, q.bottom) - Math.max(r.top, q.top);
        if (ox > 2 && oy > 2) out.push('overlap ' + ox.toFixed(0) + 'x' + oy.toFixed(0) + 'px: ' + name(a) + '  <->  ' + name(b));
      }
      for (const e of els) {
        const s = getComputedStyle(e), r = e.getBoundingClientRect();
        const lh = parseFloat(s.lineHeight) || parseFloat(s.fontSize) * 1.2;
        const text = (e.textContent || '').trim();
        if (text && /^(button|a|label)$/i.test(e.tagName) && text.includes(' ') && ![...e.querySelectorAll('*')].some(x => getComputedStyle(x).position === 'absolute')) {   // wrapped = the text of a one-line control sits on several lines
          const rg = document.createRange(); rg.selectNodeContents(e);
          const tops = new Set([...rg.getClientRects()].filter(c => c.width > 2).map(c => Math.round(c.top / (lh * 0.6))));
          if (tops.size > 1 && s.whiteSpace === 'normal' && e.tagName !== 'LABEL') out.push('text wraps onto several lines: ' + name(e));
        }
        if (e.scrollWidth > e.clientWidth + 2 && ['hidden', 'clip'].includes(s.overflowX) && e.clientWidth > 0) out.push('text is cut off: ' + name(e));
        const p = e.parentElement;
        if (p) { const pr = p.getBoundingClientRect(), ps = getComputedStyle(p); if (ps.overflow === 'visible' && ps.position !== 'absolute' && s.position !== 'absolute' && s.position !== 'fixed' && (r.right > pr.right + 2 || r.left < pr.left - 2) && pr.width > 0) out.push('sticks out of its parent: ' + name(e)); }
      }
      // popups: the close button sits on the top right corner of the box (half outside), like every other popup of the game
      document.querySelectorAll('.ctnCardDetail').forEach(bx => {
        const x = bx.querySelector(':scope > .close-btn'); if (!x || !vis(bx) || !vis(x)) return;
        const b = bx.getBoundingClientRect(), r = x.getBoundingClientRect();
        const dy = r.top + r.height / 2 - b.top, dx = r.left + r.width / 2 - b.right;
        if (dy > 16 || dx < -16) out.push('popup close button is inside the box (' + Math.round(dx) + ',' + Math.round(dy) + ' from the corner), it must sit half outside: ' + name(bx));
      });
      return [...new Set(out)];
    });
    console.log('== width ' + w + ': ' + (found.length ? found.length + ' problem(s)' : 'nothing found'));
    found.forEach(f => console.log('  - ' + f));
    problems += found.length;
    await ctx.close();
  }
  await browser.close();
  process.exitCode = problems ? 1 : 0;
})();
