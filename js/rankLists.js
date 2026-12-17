/* Ranking lists (module/rankLists.php). Profile page: the form under the "Create a Ranking List" button, the list builder (drag a row by its burger
   handle, lock the choices in order), the buttons of the finished lists. Guild page: tap a shared list to see it, vote Agree / Disagree. */
(function($){
  function post(data){
    var fd = new FormData();
    for (var k in data) { fd.append(k, data[k]); }
    return fetch('', {method: 'POST', body: fd, credentials: 'same-origin'}).then(function(r){ return r.json(); });
  }

  /* Reload the page but keep the panel where it was on the screen (the builder closes, so the browser's own scroll restore jumped) */
  function reloadHere(){
    var el = document.getElementById('rlPanel');
    try { if (el) { sessionStorage.setItem('rlAnchor', String(Math.round(el.getBoundingClientRect().top))); } } catch (e) {}
    location.reload();
  }
  (function restoreAnchor(){
    var v = null;
    try { v = sessionStorage.getItem('rlAnchor'); sessionStorage.removeItem('rlAnchor'); } catch (e) {}
    if (v === null) { return; }
    if ('scrollRestoration' in history) { history.scrollRestoration = 'manual'; }
    $(function(){
      var el = document.getElementById('rlPanel');
      if (el) { window.scrollTo(0, el.getBoundingClientRect().top + window.pageYOffset - parseInt(v, 10)); }
    });
  })();
  function esc(s){ return String(s).replace(/[&<>"']/g, function(c){ return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); }
  function setCredits(n){ var hud = document.querySelector('.hudVal.credits'); if (hud && n != null) { hud.textContent = Number(n).toLocaleString('en-US'); } }

  var ICON_LOCK = '<svg class="rlLockIcon" viewBox="5 3 14 18" aria-hidden="true"><rect x="6" y="11" width="12" height="9" rx="1.5"/><path d="M8.5 11V8a3.5 3.5 0 0 1 7 0v3"/></svg>';
  var ICON_OPEN = '<svg class="rlLockIcon" viewBox="5 3 14 18" aria-hidden="true"><rect x="6" y="11" width="12" height="9" rx="1.5"/><path d="M8.5 11V8a3.5 3.5 0 0 1 6.6-1.6"/></svg>';
  var ICON_GRIP = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14M5 12h14M5 17h14"/></svg>';

  /* ---------- profile page ---------- */
  var panel = document.getElementById('rlPanel');
  if (panel) {
    var $form = $('#rlForm'), $build = $('#rlBuild'), $msg = $('#rlFormMsg'), state = null, busy = false, justLocked = 0;

    function costOf(){ var v = +$form.find('input[name=size]:checked').val(); return {3: 100, 5: 200, 10: 300}[v] || 0; }
    function syncStart(){ $('#rlStart').text('Start the list (' + costOf() + ' credits)'); }
    syncStart();
    $form.on('change', 'input[name=size]', syncStart);

    /* the survey drop-down: same markup and behaviour as the main character picker of this page */
    var $pick = $('#rlPick'), $pickBtn = $('#rlPickBtn'), $pickList = $('#rlPickList');
    function pickOpen(o){ $pickList.prop('hidden', !o); $pickBtn.attr('aria-expanded', o); $pick.toggleClass('open', o); }
    $pickBtn.on('click', function(){ pickOpen($pickList.prop('hidden')); });
    $pickList.on('click', '.charPickItem', function(){
      var $i = $(this); $('#rlSurvey').val($i.data('id'));
      $pickList.children().removeClass('selected').attr('aria-selected', 'false'); $i.addClass('selected').attr('aria-selected', 'true');
      $pickBtn.find('.charPickName').text($i.find('.charPickName').text()); $pickBtn.find('.rlTag').remove();
      if ($i.data('featured')) { $pickBtn.find('.charPickName').after('<span class="rlTag">2x exp</span>'); }
      pickOpen(false);
    });
    $(document).on('click', function(e){ if (!$pick[0].contains(e.target)) { pickOpen(false); } });
    $(document).on('keydown', function(e){ if (e.key === 'Escape') { pickOpen(false); } });

    $('#rlCreateBtn').on('click', function(){
      if ($(this).prop('disabled')) { return; }
      if ($build.is(':visible')) { return; }
      $msg.text(''); $form.stop(true, true).slideToggle(220);
    });

    function toast(msg){
      var $t = $('<div class="toast" role="status"></div>').text(msg).appendTo('body');
      requestAnimationFrame(function(){ $t.addClass('show'); });
      setTimeout(function(){ $t.removeClass('show'); setTimeout(function(){ $t.remove(); }, 400); }, 4000);
      $t.on('click', function(){ $t.removeClass('show'); });
    }

    $form.on('submit', function(e){
      e.preventDefault();
      if (busy) { return; }
      busy = true; $msg.text('');
      post({rankListAction: 'create', survey: $('#rlSurvey').val(), size: $form.find('input[name=size]:checked').val()}).then(function(r){
        busy = false;
        if (!r.ok) { $msg.text(r.error); return; }
        setCredits(r.credits); state = r.list;
        toast('-' + Number(r.cost).toLocaleString('en-US') + ' credits: list started');
        $form.hide(); show(true);
      }).catch(function(){ busy = false; $msg.text('Something went wrong, try again.'); });
    });

    $(panel).on('click', '.rlOpen', function(){
      var id = $(this).data('list');
      post({rankListAction: 'open', list: id}).then(function(r){ if (r.ok) { state = r.list; $form.hide(); show(); } else { alert(r.error); } });
    });

    function show(instant){
      draw();
      $('.rlDraft').show().filter('[data-list="' + state.id + '"]').hide();   // the list being built is not offered again
      $build.stop(true, true);
      if (instant) { $build.show(); $build[0].scrollIntoView({behavior: 'smooth', block: 'start'}); return; }   // right after the form: no close-then-open
      $build.slideDown(220, function(){ $build[0].scrollIntoView({behavior: 'smooth', block: 'start'}); });
    }

    function draw(){
      var s = state, n = 0, rows = '';
      s.items.forEach(function(it){
        if (it.locked) { n++; }
        rows += '<li class="rlRow' + (it.locked ? ' locked' : '') + (it.id === justLocked ? ' justLocked' : '') + '" data-id="' + it.id + '">'
              + '<button type="button" class="rlGrip" aria-label="Move ' + esc(it.title) + '"' + (it.locked ? ' disabled' : '') + '>' + ICON_GRIP + '</button>'
              + '<span class="rlRank">' + (it.locked ? n : '') + '</span>'
              + '<span class="rlName" role="button" tabindex="0" aria-expanded="false">' + esc(it.title) + '</span>'
              + '<button type="button" class="button1 btSquare rlLock' + (it.locked ? ' on' : '') + '" aria-label="' + (it.locked ? 'Unlock' : 'Lock') + ' ' + esc(it.title) + '" aria-pressed="' + (it.locked ? 'true' : 'false') + '">' + (it.locked ? ICON_LOCK : ICON_OPEN) + '</button></li>';
      });
      justLocked = 0;
      var add = '';
      if (s.canAdd) {
        add = '<form class="formStyle rlAdd" id="rlAdd"><p class="rlAddNote">Missing a choice? Add your own for <b>1 Survey token</b>.</p><div class="rlTokens"><span class="tokenCtn tRank"><b>Survey tokens:&nbsp;</b> ' + s.tokens + '<span></span></span></div>'
            + '<div class="rlAddRow"><input type="text" maxlength="60" placeholder="Name of the choice" aria-label="Name of the choice" required' + (s.tokens < 1 ? ' disabled' : '') + '>'
            + '<button type="submit" class="button1 small' + (s.tokens < 1 ? ' disabled' : '') + '"' + (s.tokens < 1 ? ' disabled' : '') + '>Add</button></div></form>';
      }
      $build.html('<div class="rlBuildHead"><span class="rlBuildTitle"><b>Top ' + s.size + '</b> <span>' + esc(s.survey) + '</span></span><span class="rlCount"><b>' + s.locked + '</b> / ' + s.size + ' locked</span></div>'
        + '<p class="rlHint">Drag to reorder. Lock choices in rank order.</p>'
        + '<ul class="rlRows" id="rlRows">' + rows + '</ul>' + add
        + '<div class="rlActions"><button type="button" class="button1 small" id="rlBack">Back</button><button type="button" class="button1 small" id="rlDiscard">Discard</button>'
        + '<button type="button" class="button1 small' + (s.locked === s.size ? '' : ' disabled') + '" id="rlFinish"' + (s.locked === s.size ? '' : ' disabled') + '>Finish list</button></div>');
    }

    function act(data, done){
      if (busy) { return; }
      busy = true; data.list = state.id;
      post(data).then(function(r){
        busy = false;
        if (!r.ok) { toast(r.error); return; }
        if (r.list) { state = r.list; draw(); }
        if (done) { done(r); }
      }).catch(function(){ busy = false; toast('Something went wrong, try again.'); });
    }

    $build.on('click', '.rlLock', function(){
      var id = +$(this).closest('.rlRow').data('id'), it = state.items.filter(function(x){ return x.id === id; })[0];
      if (!it.locked) { justLocked = id; }
      act({rankListAction: it.locked ? 'unlock' : 'lock', item: id});
    });
    $build.on('click keydown', '.rlName', function(e){
      if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') { return; }
      e.preventDefault(); var $r = $(this).closest('.rlRow').toggleClass('open'); $(this).attr('aria-expanded', $r.hasClass('open'));
    });
    $build.on('submit', '#rlAdd', function(e){
      e.preventDefault();
      var t = $(this).find('input').val(); if (!$.trim(t)) { return; }
      act({rankListAction: 'add', title: t});
    });
    $build.on('click', '#rlFinish', function(){
      if (state.locked !== state.size) { return; }
      act({rankListAction: 'finish'}, function(r){
        if (!r.result) { return; }
        var $w = $(r.result).appendTo('body');
        $w.on('click', '#rlResultOk, .close-btn', function(){ reloadHere(); });
      });
    });
    $build.on('click', '#rlBack', function(){   // leave the list as a draft (it stays under Continue)
      reloadHere();   // the page draws the draft with its Continue button
    });
    var discardTimer = null;
    $build.on('click', '#rlDiscard', function(){
      var $b = $(this);
      if (!$b.hasClass('armed')) { $b.addClass('armed').text('Tap again: no refund'); discardTimer = setTimeout(function(){ $b.removeClass('armed').text('Discard'); }, 3500); return; }
      clearTimeout(discardTimer);
      act({rankListAction: 'discard'}, function(){ reloadHere(); });
    });

    /* drag a row by its burger handle (pointer events: mouse, pen and touch); the locked rows stay on top */
    var drag = null;
    $build.on('pointerdown', '.rlGrip:not(:disabled)', function(e){
      if (busy || (e.pointerType === 'mouse' && e.button !== 0)) { return; }
      e.preventDefault();
      var row = $(this).closest('.rlRow')[0], r = row.getBoundingClientRect();
      drag = {row: row, handle: this, startY: e.clientY, shift: 0, id: e.pointerId, from: $(row).index(), top: r.top, scrollTimer: null, lastY: e.clientY};
      try { this.setPointerCapture(e.pointerId); } catch (err) {}
      row.classList.add('dragging');
      drag.scrollTimer = setInterval(function(){
        var y = drag.lastY, h = window.innerHeight;
        if (y < 70) { window.scrollBy(0, -12); move(drag.lastY); } else if (y > h - 70) { window.scrollBy(0, 12); move(drag.lastY); }
      }, 30);
    });
    function move(y){
      if (!drag) { return; }
      drag.lastY = y;
      var row = drag.row, dy = y - drag.startY - drag.shift;
      row.style.transform = 'translateY(' + dy + 'px)';
      var rect = row.getBoundingClientRect(), mid = rect.top + rect.height / 2, prev = row.previousElementSibling, next = row.nextElementSibling, ph;
      if (next && !next.classList.contains('locked') && mid > next.getBoundingClientRect().top + next.getBoundingClientRect().height / 2) {
        ph = next.getBoundingClientRect().height; row.parentNode.insertBefore(next, row); drag.shift += ph; row.style.transform = 'translateY(' + (y - drag.startY - drag.shift) + 'px)';
      } else if (prev && !prev.classList.contains('locked') && mid < prev.getBoundingClientRect().top + prev.getBoundingClientRect().height / 2) {
        ph = prev.getBoundingClientRect().height; row.parentNode.insertBefore(row, prev); drag.shift -= ph; row.style.transform = 'translateY(' + (y - drag.startY - drag.shift) + 'px)';
      }
    }
    // the listeners are on the document: moving a row in the DOM (insertBefore) drops the pointer capture of its handle in
    // some browsers, and the pointerup / pointermove were then never received (the row froze and did not release)
    $(document).on('pointermove', function(e){ if (drag && e.originalEvent.pointerId === drag.id) { move(e.clientY); } });
    function drop(e){
      if (!drag || (e && e.pointerId !== undefined && e.pointerId !== drag.id)) { return; }
      clearInterval(drag.scrollTimer);
      var row = drag.row, changed = $(row).index() !== drag.from; drag = null;
      row.classList.remove('dragging'); row.style.transform = '';
      if (changed) { saveOrder(); }
    }
    $(document).on('pointerup pointercancel', function(e){ drop(e.originalEvent); });
    $(window).on('blur', function(){ drop(null); });                       // released outside the window
    $(document).on('mouseup touchend', function(){ if (drag) { drop(null); } });   // safety net
    function currentOrder(){ return $build.find('.rlRow:not(.locked)').map(function(){ return $(this).data('id'); }).get(); }
    function saveOrder(){
      var order = currentOrder();
      var fd = new FormData(); fd.append('rankListAction', 'move'); fd.append('list', state.id); order.forEach(function(id){ fd.append('order[]', id); });
      busy = true;
      fetch('', {method: 'POST', body: fd, credentials: 'same-origin'}).then(function(r){ return r.json(); }).then(function(r){
        busy = false;
        if (r.ok) { state = r.list; } else { toast(r.error); draw(); }
      }).catch(function(){ busy = false; });
    }
    /* keyboard: Arrow up / down on the handle moves the row */
    $build.on('keydown', '.rlGrip', function(e){
      if (e.key !== 'ArrowUp' && e.key !== 'ArrowDown') { return; }
      e.preventDefault();
      var row = $(this).closest('.rlRow')[0], sib = e.key === 'ArrowUp' ? row.previousElementSibling : row.nextElementSibling;
      if (!sib || sib.classList.contains('locked')) { return; }
      if (e.key === 'ArrowUp') { row.parentNode.insertBefore(row, sib); } else { row.parentNode.insertBefore(sib, row); }
      this.focus(); saveOrder();
    });

    /* finished lists: an accordion, the open cards are remembered over the page reload that follows an action */
    var openIds = [];
    try { openIds = JSON.parse(sessionStorage.getItem('rlOpen') || '[]'); } catch (e) { openIds = []; }
    function setCard($card, open, instant){
      var $body = $card.children('.rlCardBody');
      $card.toggleClass('open', open).children('.rlCardHead').attr('aria-expanded', open);
      if (instant) { $body.toggle(open); } else { $body.stop(true, true)[open ? 'slideDown' : 'slideUp'](200); }
    }
    $('.rlCard').each(function(){ if (openIds.indexOf($(this).data('list')) >= 0) { setCard($(this), true, true); } });
    $(panel).on('click', '.rlCardHead', function(){
      var $card = $(this).closest('.rlCard'), id = $card.data('list'), open = !$card.hasClass('open');
      setCard($card, open, false);
      openIds = openIds.filter(function(x){ return x !== id; }); if (open) { openIds.push(id); }
      try { sessionStorage.setItem('rlOpen', JSON.stringify(openIds)); } catch (e) { }
    });
    $(panel).on('click', '.rlReview', function(){
      var $b = $(this); if ($b.prop('disabled')) { return; }
      post({rankListAction: 'review', list: $b.data('list')}).then(function(r){ if (r.ok) { reloadHere(); } else { alert(r.error); } });
    });
    $(panel).on('click', '.rlShare', function(){
      var $b = $(this);
      if ($b.hasClass('disabled')) { $b.toggleClass('open'); return; }   // blocked: the tooltip says why
      post({rankListAction: 'share', list: $b.data('list')}).then(function(r){ if (r.ok) { reloadHere(); } else { alert(r.error); } });
    });
    $(document).on('click', function(e){ if (!$(e.target).closest('.rlShare').length) { $('.rlShare.open').removeClass('open'); } });
    $(panel).on('click keydown', '.rlItemName', function(e){
      if (e.type === 'keydown' && e.key !== 'Enter') { return; }
      $(this).toggleClass('open');
    });
  }

  /* ---------- guild page ---------- */
  var gp = document.querySelector('.rlGuildPanel');
  if (gp) {
    $(gp).on('click keydown', '.rlShareMain', function(e){
      if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') { return; }
      e.preventDefault();
      var $m = $(this), $items = $m.closest('.rlShareRow').find('.rlShareItems'), open = $items.prop('hidden');
      $items.prop('hidden', !open); $m.attr('aria-expanded', open);
    });
    $(gp).on('click', '.rlItemName', function(){ $(this).toggleClass('open'); });
    $(gp).on('click', '.rlVote', function(){
      var $b = $(this), $row = $b.closest('.rlShareRow'); if ($b.prop('disabled')) { return; }
      post({rankListAction: 'vote', list: $row.data('list'), vote: $b.data('vote')}).then(function(r){
        if (!r.ok) { alert(r.error); return; }
        $row.find('.rlUp b').text(r.votes.up); $row.find('.rlDown b').text(r.votes.down);
        $row.find('.rlVote').prop('disabled', true); $row.find(r.votes.mine === 1 ? '.rlUp' : '.rlDown').addClass('mine');
      });
    });
  }
})(jQuery);
