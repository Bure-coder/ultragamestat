/* Guided tutorial: highlights the next thing to press, step by step (see stationGuide() in module/functions.php).
   UGSGuide.start(areaBit, stepFn): stepFn($) is called every 300 ms and returns the step to show from what is on screen:
     {target: $element, text: '...'}   highlights the element (a ring) with a speech bubble that points at it
     {target, text, final: 'Got it'}   the last step: its bubble has a button that ends the guide
     null                              nothing to show now (a popup is open, something is loading ...)
   The ring never blocks the page, the player presses the real buttons. "Skip tutorial" ends the guide for good (POST sentGuideDone). */
var UGSGuide = (function() {
  var ring, bubble, timer, area, fn, lastKey = '', stopped = false;

  function build() {
    ring = $('<div class="guideRing"></div>').appendTo('body');
    bubble = $('<div class="guideBubble"><div class="guideText"></div><div class="guideBtns"><a href="javascript:;" class="guideSkip">Skip tutorial</a><a href="javascript:;" class="button1 small guideOk" style="display:none;"></a></div></div>').appendTo('body');
    bubble.on('click', '.guideSkip, .guideOk', function() { stop(true); });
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

    bubble.find('.guideText').text(step.text);
    bubble.find('.guideOk').toggle(!!step.final).text(step.final === true ? 'Got it' : (step.final || ''));
    bubble.find('.guideSkip').toggle(!step.final);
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
    if ($('#tutorialWin:visible').length) { hide(); return; }   // the tutorial popup comes first
    var step = null;
    try { step = fn($); } catch (e) { step = null; }
    if (!step || !step.target || !visible(step.target.first())) { hide(); return; }
    place(step);
  }

  return { start: function(areaBit, stepFn) {
    area = areaBit; fn = stepFn; build();
    timer = setInterval(tick, 300);
    $(window).on('scroll resize', tick);
    tick();
  } };
})();
