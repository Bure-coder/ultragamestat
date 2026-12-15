/* UnderStation Floor 0 (module/underStory.php): 3x3 grid, the middle column is the corridor (row 0 = top with the elevator, row 2 = the entrance).
   Tap the corridor room above or below you to move, tap a room next to you (left / right) to scan it: a 3 second ring, then the server tells what it held. */
(function(){
  var win = document.getElementById('underWin');
  if (!win) { return; }
  var grid = document.getElementById('usGrid'), msg = document.getElementById('usMsg'), elevBtn = document.getElementById('usElevator');
  var state = null, busy = false, scanKey = '', last = null, finished = false;
  var ICON = {
    intel: '<svg viewBox="0 0 24 24"><path d="M12 3l2.4 5.6L20 9.2l-4.2 3.9L17 19l-5-3-5 3 1.2-5.9L4 9.2l5.6-.6z"/></svg>',
    empty: '<svg viewBox="0 0 24 24"><path d="M6 12h12"/></svg>',
    junk: '<svg viewBox="0 0 24 24"><path d="M5 9h14l-1.5 10h-11zM9 9V6h6v3"/></svg>',
    lock: '<svg viewBox="0 0 24 24"><rect x="6" y="11" width="12" height="9" rx="1.5"/><path d="M8.5 11V8a3.5 3.5 0 0 1 7 0v3"/></svg>',
    door: '<svg viewBox="0 0 24 24"><rect x="6" y="3" width="12" height="18" rx="1.5"/><path d="M12 3v18M9 12h.01M15 12h.01"/></svg>',
    you: '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="6"/><path d="M12 6v12M6 12h12"/></svg>'
  };

  function post(data){
    var fd = new FormData();
    for (var k in data) { fd.append(k, data[k]); }
    return fetch('', {method: 'POST', body: fd, credentials: 'same-origin'}).then(function(r){ return r.json(); });
  }
  function scansOf(){ return state && state.scans ? state.scans : {}; }
  function say(html, cls){ msg.className = 'usMsg' + (cls ? ' ' + cls : ''); msg.innerHTML = html; }

  function elevatorText(){
    if (state.open) { return ['The <b>elevator</b> door is open. Your team of <b>' + state.heroes + ' characters</b> can go down.', 'ok']; }
    return ['The <b>elevator</b> door stays shut. It only opens for a team of at least <b>' + state.need + ' characters</b>. You have <b>' + state.heroes + '</b>.', 'warn'];
  }
  function caption(){
    if (finished) { return ['The elevator door slides open and the lift starts down. <b>Floor -1</b> is next.', 'ok']; }
    var scanned = Object.keys(scansOf()).length, text = '', cls = '';
    if (last) {
      var r = last.result;
      if (r.k == 'intel') { text = (last.first ? '<b>Intel!</b> ' : '') + 'You found <b>1 UnderStation Intel shard</b>. Collect enough of them in the <b>Codex</b> to unlock its entries.' + (last.first ? ' Scans can also find <b>credits</b>, or nothing.' : ''); cls = 'ok'; }
      else if (r.k == 'empty') { text = 'Nothing in this room.'; }
      else { text = 'Junk: <b>' + r.name + '</b>. You sold it for <b>' + r.credits + ' credits</b>.'; cls = 'ok'; }
      if (state.row == 0) { var e = elevatorText(); return [text + '<br>' + e[0], e[1] == 'warn' ? 'warn' : cls]; }
      return [text + (r.k == 'empty' ? ' Scan the other room or <b>move</b> on.' : ''), cls];
    }
    if (state.row == 0) { return elevatorText(); }
    if (scanned == 0) { return ['You step off the lift onto <b>Floor 0</b>. No enemies here. Tap a glowing room next to you to <b>scan</b> it.', '']; }
    return ['Tap a glowing room to <b>scan</b> it, or the <b>corridor room</b> above or below you to <b>move</b>. Reach the <b>elevator</b> at the top.', ''];
  }

  function draw(){
    var html = '', row, col;
    for (row = 0; row < 3; row++) for (col = 0; col < 3; col++) {
      var key = row + ',' + col, here = (state.row == row), cls, inner = '', label = '', attrs = '';
      if (col == 1) {   // corridor
        var near = Math.abs(state.row - row) == 1;
        cls = 'usCell usHall' + (here ? ' here' : '') + (near && !busy && !finished ? ' go' : '');
        if (row == 0) { inner = '<i class="usIco">' + (state.open ? ICON.door : ICON.lock) + '</i>'; label = 'Elevator'; cls += state.open ? ' open' : ' shut'; }
        else { label = row == 2 ? 'Entrance' : 'Corridor'; }
        if (here) { inner += '<i class="usYou">You</i>'; }
        else if (near && !busy && !finished) { label = row < state.row ? 'Move up' : 'Move down'; }
        attrs = ' data-act="move" data-dir="' + (row < state.row ? 'up' : 'down') + '"' + (near && !busy && !finished ? '' : ' disabled');
        html += '<button type="button" class="' + cls + '"' + attrs + ' aria-label="' + label + (here ? ' (you are here)' : '') + '">' + inner + '<span>' + label + '</span></button>';
      } else {          // side room
        var s = scansOf()[key], canScan = here && !s && !busy && !finished;
        cls = 'usCell usRoom' + (s ? ' done ' + s.k : '') + (canScan ? ' go' : '') + (scanKey == key ? ' scanning' : '');
        if (s) { inner = '<i class="usIco">' + ICON[s.k] + '</i>'; label = s.k == 'intel' ? 'Intel' : s.k == 'empty' ? 'Empty' : '+' + s.credits; }
        else if (scanKey == key) { inner = '<i class="usRing" id="usRing"></i>'; label = 'Scanning'; }
        else { inner = '<i class="usQ">?</i>'; label = canScan ? 'Scan' : 'Unknown'; }
        html += '<button type="button" class="' + cls + '" data-act="scan" data-r="' + row + '" data-c="' + col + '"' + (canScan ? '' : ' disabled') + ' aria-label="Room, ' + label + '">' + inner + '<span>' + label + '</span></button>';
      }
    }
    grid.innerHTML = html;
    var hud = document.querySelector('.hudVal.credits'); if (hud && state.credits != null) { hud.textContent = Number(state.credits).toLocaleString('en-US'); }
    var c = caption(); say(c[0], c[1]);
    elevBtn.hidden = !(state.row == 0 && state.open && !finished);
    elevBtn.disabled = busy;
  }

  function open(){
    win.style.display = 'block';
    last = null;
    post({underStoryAction: 'state'}).then(function(res){
      if (!res.ok) { say(res.error || 'Floor 0 is not available.', 'warn'); return; }
      state = res.state; draw();
    }).catch(function(){ say('Connection problem.', 'warn'); });
  }
  function close(){
    if (busy) { return; }
    win.style.display = 'none';
    if (finished) { location.href = 'story.php'; }
  }

  grid.addEventListener('click', function(e){
    var b = e.target.closest('.usCell'); if (!b || b.disabled || busy || finished) { return; }
    if (b.dataset.act == 'move') {
      busy = true; last = null;
      post({underStoryAction: 'move', dir: b.dataset.dir}).then(function(res){
        busy = false;
        if (res.ok) { state = res.state; draw(); } else { say(res.error, 'warn'); draw(); }
      }).catch(function(){ busy = false; say('Connection problem.', 'warn'); });
    } else if (b.dataset.act == 'scan') {
      busy = true; last = null; scanKey = b.dataset.r + ',' + b.dataset.c;
      draw(); say('<b>Scanning…</b> hold on.', '');
      win.classList.add('busy');
      var ring = document.getElementById('usRing'), start = performance.now(), total = 3000;
      var r = b.dataset.r, c = b.dataset.c;
      (function tick(now){
        var p = Math.min(1, (now - start) / total);
        if (ring) { ring.style.setProperty('--p', (p * 360) + 'deg'); }
        if (p < 1) { requestAnimationFrame(tick); return; }
        post({underStoryAction: 'scan', r: r, c: c}).then(function(res){
          busy = false; scanKey = ''; win.classList.remove('busy');
          if (res.ok) { state = res.state; last = {result: res.result, first: res.first}; } else { last = null; }
          draw(); if (!res.ok) { say(res.error, 'warn'); }
        }).catch(function(){ busy = false; scanKey = ''; win.classList.remove('busy'); draw(); say('Connection problem.', 'warn'); });
      })(start);
    }
  });

  elevBtn.addEventListener('click', function(){
    if (busy) { return; }
    busy = true; elevBtn.disabled = true;
    post({underStoryAction: 'enter'}).then(function(res){
      busy = false;
      if (res.ok && res.done) { finished = true; state = res.state; draw(); setTimeout(function(){ location.href = 'story.php'; }, 2200); }
      else { if (res.state) { state = res.state; } draw(); say(res.error || 'The door does not open.', 'warn'); }
    }).catch(function(){ busy = false; elevBtn.disabled = false; say('Connection problem.', 'warn'); });
  });

  win.addEventListener('click', function(e){ if (e.target === win || e.target.closest('.close-btn')) { close(); } });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && win.style.display === 'block') { close(); } });
  $(document).on('click', '.btOpenUnder', open);
})();
