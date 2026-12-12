/* Guided tutorial: highlights the next thing to press, step by step (see stationGuide() in module/functions.php).
   UGSGuide.start(areaBit, stepFn): stepFn($) is called every 300 ms and returns the step to show from what is on screen:
     {target: $element, text: '...'}   highlights the element (a ring) with a speech bubble that points at it. The bubble's Next button
                                       presses the highlighted element for the player (or $act when the element to press is another one);
                                       pressing the real button works too. Both lead to the next step.
     {..., last: true}                 the step before the end of the guide: the button reads Confirm and presses the element
     {..., final: true}                the closing step: Confirm only ends the guide
     {..., wait: true}                 something is running: the button waits
     null                              nothing to show now (a popup is open, something is loading ...)
   The x of the bubble skips the tutorial for good (POST sentGuideDone). */
var UGSGuide = (function() {
  var ring, bubble, timer, area, fn, lastKey = '', stopped = false, current = null;

  function build() {
    ring = $('<div class="guideRing"></div>').appendTo('body');
    bubble = $('<div class="guideBubble"><a href="javascript:;" class="guideClose" title="Skip the tutorial" aria-label="Skip the tutorial">&times;</a><div class="guideText"></div><div class="guideBtns"><a href="javascript:;" class="button1 small guideOk">Next</a></div></div>').appendTo('body');
    bubble.on('click', '.guideClose', function() { stop(true); });
    bubble.on('click', '.guideOk', function() {
      if (!current || current.wait) { return; }
      if (current.final) { stop(true); return; }
      var el = (current.act || current.target).first();
      if (el.length && !el[0].disabled) { el[0].click(); }   // the native click also follows links and submits forms
      setTimeout(tick, 150);
    });
  }

  function visible(el) { return el && el.length && el[0].getClientRects().length > 0; }

  function hide() { ring.hide(); bubble.hide(); }

  function stop(save) {
    stopped = true; clearInterval(timer); hide();
    if (save) { $.post(location.pathname.split('/').pop() || '', { sentGuideDone: area }); }
  }

  function place(step) {
    var el = step.target.first(), r = el[0].getBoundingClientRect(), vw = window.innerWidth, vh = window.innerHeight, pad = 6;
    var key = step.text + '|' + (el.attr('class') || '') + '|' + (el.text() || '').slice(0, 20);
    if (key !== lastKey) {   // a new step: bring the target into view
      lastKey = key;
      if (r.top < 70 || r.bottom > vh - 80) { el[0].scrollIntoView({ block: 'center', behavior: 'smooth' }); }
    }
    ring.css({ left: r.left - pad, top: r.top - pad, width: r.width + pad * 2, height: r.height + pad * 2 }).show();

    current = step;
    bubble.find('.guideText').text(step.text);
    bubble.find('.guideOk').text(step.last || step.final ? 'Confirm' : 'Next').toggleClass('disabled', !!step.wait);
    var w = Math.min(290, vw - 20);
    bubble.css({ width: w, left: 0, top: 0 }).show();
    var h = bubble.outerHeight();
    var below = r.bottom + 16 + h <= vh - 66 || r.top - 16 - h < 10;
    var top = below ? r.bottom + 16 : r.top - 16 - h;
    var left = Math.max(10, Math.min(vw - w - 10, r.left + r.width / 2 - w / 2));
    bubble.removeClass('above below').addClass(below ? 'below' : 'above').css({ left: left, top: top });
    bubble[0].style.setProperty('--arrow', Math.max(16, Math.min(w - 16, r.left + r.width / 2 - left)) + 'px');
  }

  function tick() {
    if (stopped) { return; }
    if ($('#tutorialWin:visible').length) { current = null; hide(); return; }   // the tutorial popup comes first
    var step = null;
    try { step = fn($); } catch (e) { step = null; }
    if (!step || !step.target || !visible(step.target.first())) { current = null; hide(); return; }
    place(step);
  }

  return { start: function(areaBit, stepFn) {
    area = areaBit; fn = stepFn; build();
    timer = setInterval(tick, 300);
    $(window).on('scroll resize', tick);
    tick();
  } };
})();
