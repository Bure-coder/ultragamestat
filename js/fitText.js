/* Card names (.cardName) on one line: a name that is too long for its card gets a smaller font size, down to a minimum.
   Runs when the page is ready, when the fonts are loaded, on resize and when cards are added to the page (the arena draws its cards with JS). */
(function () {
  var MIN = 9, queued = false;
  function fit(el) {
    el.style.fontSize = ''; el.style.whiteSpace = 'nowrap';
    if (!el.clientWidth) { return; }                       // hidden for now: fitted when it shows up
    var size = parseFloat(getComputedStyle(el).fontSize);
    while (el.scrollWidth > el.clientWidth + 0.5 && size > MIN) { size -= 1; el.style.fontSize = size + 'px'; }
  }
  function run() {
    queued = false;
    var list = document.querySelectorAll('.cardName:not(.alertTitle)');
    for (var i = 0; i < list.length; i++) { fit(list[i]); }
  }
  function queue() { if (!queued) { queued = true; requestAnimationFrame(run); } }
  document.addEventListener('DOMContentLoaded', queue);
  window.addEventListener('load', queue);
  window.addEventListener('resize', queue);
  if (document.fonts && document.fonts.ready) { document.fonts.ready.then(queue); }
  new MutationObserver(function (m) {
    for (var i = 0; i < m.length; i++) {
      for (var j = 0; j < m[i].addedNodes.length; j++) {
        var n = m[i].addedNodes[j];
        if (n.nodeType === 1 && (n.matches('.cardName') || n.querySelector('.cardName'))) { queue(); return; }
      }
    }
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
