/* Compares a new element with an existing one of the same kind (a popup close button, a Back / Next button, a tile, a title...) and prints every
   difference of its computed style and of its position inside its parent box, at phone and desktop width. Differences are either fixed or explained.
     NODE_PATH=$(npm root -g) node tools/compareStyle.js "<url>" "<new selector>" "<reference selector>" [widths] [js to run first, e.g. open the popups]
   A popup that is hidden is shown for the measuring (the .ctnFxdWindow around it gets display:block). */
const { chromium } = require('playwright');
const [url, selA, selB, widthsArg, pre] = process.argv.slice(2);
const widths = (widthsArg || '412,1100').split(',').map(Number);
const PROPS = ['position', 'width', 'height', 'color', 'backgroundColor', 'borderTopWidth', 'borderTopColor', 'borderTopLeftRadius', 'fontFamily', 'fontSize', 'fontWeight', 'letterSpacing', 'textTransform', 'paddingTop', 'paddingLeft', 'marginTop', 'boxShadow', 'opacity'];
(async () => {
  const browser = await chromium.launch();
  let diffs = 0;
  for (const w of widths) {
    const page = await (await browser.newContext({ viewport: { width: w, height: 900 }, isMobile: w <= 560, hasTouch: w <= 560 })).newPage();
    await page.goto(url); await page.waitForTimeout(1500);
    if (pre) { await page.evaluate(pre); await page.waitForTimeout(500); }
    /* show hidden popups first and let their opening animation finish, otherwise size/opacity are measured mid-animation */
    await page.evaluate(([a, b]) => { [a, b].forEach(sel => { const e = document.querySelector(sel); for (let n = e; n; n = n.parentElement) if (getComputedStyle(n).display === 'none') n.style.display = 'block'; }); }, [selA, selB]);
    await page.waitForTimeout(900);
    const res = await page.evaluate(([a, b, props]) => {
      const info = sel => {
        const e = document.querySelector(sel); if (!e) return null;
        const hidden = []; for (let n = e; n; n = n.parentElement) { if (getComputedStyle(n).display === 'none') { hidden.push([n, n.style.display]); n.style.display = 'block'; } }
        const s = getComputedStyle(e), r = e.getBoundingClientRect();
        const box = e.offsetParent || e.parentElement, br = box.getBoundingClientRect();
        const out = { style: {}, offset: { 'from box top': Math.round(r.top - br.top), 'from box right': Math.round(r.right - br.right), 'from box left': Math.round(r.left - br.left) } };
        props.forEach(p => out.style[p] = s[p]);
        hidden.forEach(([n, d]) => n.style.display = d);
        return out;
      };
      return [info(a), info(b)];
    }, [selA, selB, PROPS]);
    console.log('== width ' + w);
    if (!res[0] || !res[1]) { console.log('  - selector not found: ' + (!res[0] ? selA : selB)); diffs++; continue; }
    const out = [];
    for (const p of PROPS) if (res[0].style[p] !== res[1].style[p]) out.push(p + ': new "' + res[0].style[p] + '" vs reference "' + res[1].style[p] + '"');
    for (const k in res[0].offset) if (res[0].offset[k] !== res[1].offset[k]) out.push('position ' + k + ': new ' + res[0].offset[k] + 'px vs reference ' + res[1].offset[k] + 'px');
    console.log(out.length ? out.map(x => '  - ' + x).join('\n') : '  identical');
    diffs += out.length;
  }
  await browser.close();
  process.exitCode = diffs ? 1 : 0;
})();
