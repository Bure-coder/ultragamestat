<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

  /* UnderStation: turn based dungeon crawler. Rules and server side: module/underDungeon.php (the page only posts
     "start / attack / endturn / forward / leave" and animates the answer). Tables and enemy stats: sql/understation.sql */
  require_once __DIR__.'/module/arenaHelpers.php';

  $managerId = (int)$managerId;
  $underOk = isset($_SESSION["ManagerId"]) && underReady($connect);
?>

<h1>UnderStation</h1>

<?php if (!isset($_SESSION["ManagerId"])) { ?>
  <p>Log in to enter the UnderStation.</p>
<?php } else if (!$underOk) { ?>
  <div class="consolePanel arenaPanel">
    <h2>UnderStation</h2>
    <p class="taskDescr">UnderStation is not set up yet: run sql/understation.sql on the database.</p>
  </div>
<?php } else {
  $run = underLoadRun($connect, $managerId);
  $tokenInfo = underTokenInfo($connect, $managerId);
  $maxFloor = underMaxFloor($connect, $managerId);
  $myHeroes = heroPlayerHeroes($connect, $managerId);
  $teamSize = min(HERO_TEAM_SIZE, count($myHeroes));
  $heroCards = [];
  foreach ($myHeroes as $hero) { $heroCards[] = heroUnit($connect, $hero); }
?>

<div class="consolePanel underPanel" id="underApp">
  <h2>UnderStation</h2>
  <div id="uToken"><?= arenaTokenLine($tokenInfo, TOKEN_UNDERSTATION) ?></div>

  <!-- Setup: floor + team -->
  <div id="uSetup" class="hidden">
    <p class="taskDescr">Walk through 3 rooms: an enemy, a group, then the boss. Each floor makes the enemies twice as strong as the floor before. A run costs 1 UnderStation token.</p>
    <h3>Floor</h3>
    <div class="uFloors" id="uFloors"></div>
    <h3>Your team <span class="taskDescr">(front hero first)</span></h3>
    <div class="heroGrid" id="uPick">
      <?php foreach ($heroCards as $unit) { ?>
        <div class="heroPick" data-id="<?= (int)$unit['heroId'] ?>">
          <div class="heroPickImg" <?= $unit['img'] ? 'style="background-image: url(DATA/CARD/'.(int)$unit['img'].'_tn.jpg);"' : '' ?>>
              <?= $unit['img'] ? '<span class="heroPickHi" style="background-image: url(DATA/CARD/'.(int)$unit['img'].'_mid.jpg);"></span>' : '' ?>
            <span class="heroOrder"></span><span class="heroLevel">Lv <?= (int)$unit['level'] ?></span><span class="heroPow" title="Power"><?= arenaIcon('power') ?> <?= (int)$unit['power'] ?></span>
          </div>
          <div class="heroPickName"><?= htmlspecialchars($unit['name']) ?></div>
          <div class="heroStats">
            <span class="statHp"><?= arenaIcon('hp') ?> <?= $unit['hp'] ?></span>
            <span class="statArm"><?= arenaIcon('armor') ?> <?= $unit['armor'] ?></span>
            <span class="statDmg"><?= arenaIcon('dmg') ?> <?= $unit['dmg'] ?></span>
            <span class="statPow"><?= arenaIcon('power') ?> <?= $unit['power'] ?></span>
            <span class="statAtk"><?= arenaIcon('melee') ?> <?= $unit['mHits'] ?>&times;</span>
            <span class="statAtk<?= $unit['rHits'] > 0 ? '' : ' none' ?>"><?= arenaIcon('ranged') ?> <?= $unit['rHits'] > 0 ? $unit['rHits'].'&times;' : '&ndash;' ?></span>
          </div>
        </div>
      <?php } ?>
    </div>
    <?php if (count($myHeroes) < HERO_BATTLE_MIN_HEROES) { ?><p class="taskDescr">You need at least <?= HERO_BATTLE_MIN_HEROES ?> characters to enter the UnderStation.</p><?php } ?>
    <div class="uSetupActions"><a href="javascript:;" class="button1 disabled" id="uStart">Enter the UnderStation</a></div>
  </div>

  <!-- Run -->
  <div id="uRun" class="hidden">
    <div class="uTop">
      <div class="uMap" id="uMap"></div>
      <div class="uStatus" id="uStatus"></div>
    </div>

    <div class="uField" id="uField">
      <div class="uSideLabel">Enemies</div>
      <div class="uRow" id="uEnemies"></div>
      <div class="uSideLabel">Your heroes</div>
      <div class="uRow" id="uHeroes"></div>
    </div>

    <div class="uInfo" id="uInfo"></div>
    <div class="uControls" id="uControls"></div>
    <div id="uRewards"></div>

    <h3>Battle log</h3>
    <div class="uLog" id="uLog"></div>
  </div>
</div>
<div class="uTip hidden" id="uTip"></div>

<script>var arenaIcons = <?= json_encode(arenaIcons()) ?>;</script>
<script>
(function() {
  var U = {
    state: <?= json_encode($run ? $run['state'] : null) ?>,
    maxFloor: <?= (int)$maxFloor ?>,
    teamSize: <?= (int)$teamSize ?>,
    tokens: <?= (int)$tokenInfo['qty'] ?>,
    heroes: <?= json_encode($heroCards) ?>,
    names: <?= json_encode(UNDER_ROOM_NAMES) ?>,
    cells: [7, 4, 1],         // map cell (3x3, 0 = top left) of each room: bottom middle, middle, top middle
    selected: null, busy: false, picks: [], floor: 1
  };

  function ico(name) { return '<span class="statIcon icon-' + name + '">' + (arenaIcons[name] || '') + '</span>'; }
  function kw(cls, text) { return '<span class="kw kw' + cls + '">' + text + '</span>'; }
  function sleep(ms) { return new Promise(function(r) { setTimeout(r, ms); }); }
  function esc(s) { return String(s).replace(/[&<>"]/g, function(c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]; }); }
  function hitDamage(dmg, armor, pierce) { return Math.max(1, dmg - armor, Math.round(dmg * pierce / 100)); }
  function living(list) { return list.filter(function(u) { return u.hp > 0; }); }
  function unitEl(key) { return document.querySelector('.uUnit[data-key="' + key + '"]'); }

  function post(action, data) {
    var fd = new FormData();
    fd.append('underAction', action);
    Object.keys(data || {}).forEach(function(k) { fd.append(k, data[k]); });
    return fetch('understation.php', {method: 'POST', body: fd, credentials: 'same-origin'}).then(function(r) { return r.json(); });
  }

  /* Rules shared with the server (the server decides, this is the preview) */
  function heroKind(st, h) {
    var alive = living(st.heroes);
    if (h.hp <= 0 || !alive.length) { return null; }
    if (alive[0].key === h.key) { return 'melee'; }
    return h.rHits > 0 ? 'ranged' : null;
  }
  function canAct(st, h) { return st.phase === 'player' && st.acted.indexOf(h.key) < 0 && !!heroKind(st, h); }

  function preview(st, h) {
    var target = living(st.enemies)[0];
    if (h.hp <= 0) { return h.name + ' is defeated.'; }
    if (st.acted.indexOf(h.key) >= 0) { return h.name + ' already acted this turn.'; }
    var kind = heroKind(st, h);
    if (!kind) { return h.name + ' cannot attack from behind (no ranged attack).'; }
    if (!target) { return ''; }
    var hits = kind === 'melee' ? h.mHits : h.rHits, pierce = kind === 'melee' ? h.mPierce : h.rPierce;
    var per = hitDamage(h.dmg, target.armor, pierce);
    var blocked = Math.max(0, h.dmg - per);
    return '<b>' + esc(h.name) + '</b> ' + ico(kind) + ' ' + kind + ' ' + kw('Atk', hits + '&times;') + kw('Dmg', per)
         + ' ' + ARROW_SVG + ' ' + kw('Dmg', '&minus;' + (hits * per)) + ' ' + esc(target.name)
         + '<br><small>' + ico('armor') + ' armor ' + target.armor + ' blocks ' + blocked + ' per hit &middot; pierce ' + pierce + '%</small>';
  }

  /* Rendering ------------------------------------------------------------------------------------------ */
  function barClass(u) { var p = u.hp / u.maxHp; return p > .5 ? '' : (p > .25 ? ' mid' : ' low'); }

  function unitHtml(u, isHero, st) {
    var img = isHero ? (u.img ? 'DATA/CARD/' + u.img + '_mid.jpg' : '') : 'DATA/RAID/' + u.raidId + '.png';
    var cls = 'uUnit ' + (isHero ? 'uHero' : 'uEnemy') + (u.hp <= 0 ? ' uDown' : '') + (isHero && canAct(st, u) ? ' uActive' : '')
            + (isHero && st.acted.indexOf(u.key) >= 0 && u.hp > 0 ? ' uActed' : '') + (u.spread ? ' uBoss' : '');
    var atk = '<span title="Melee hits">' + ico('melee') + u.mHits + '&times;</span>' + (u.rHits > 0 ? '<span title="Ranged hits">' + ico('ranged') + u.rHits + '&times;</span>' : '')
            + (u.spread ? '<span title="Melee hits are spread over all heroes">spread</span>' : '');
    return '<div class="' + cls + '" data-key="' + u.key + '">'
         + '<div class="uPortrait">' + (img ? '<img src="' + img + '" alt="" onerror="' + (isHero ? 'if(!this.dataset.f){this.dataset.f=1;this.src=this.src.replace(\'_mid\',\'_tn\');return;}' : '') + 'this.style.visibility=\'hidden\'">' : '') + '</div>'
         + '<div class="uName">' + esc(u.name) + '</div>'
         + '<div class="uBar' + barClass(u) + '"><span style="width:' + Math.max(0, 100 * u.hp / u.maxHp) + '%"></span><i class="uBarPrev"></i></div>'
         + '<div class="uHp">' + u.hp + ' / ' + u.maxHp + '</div>'
         + '<div class="uStats"><span class="uArmor" title="Armor: reduces each hit (pierce lets a part through)">' + ico('armor') + u.armor + '</span>'
         + '<span title="Damage per hit">' + ico('dmg') + u.dmg + '</span>' + atk + '</div></div>';
  }

  function renderMap(st) {
    var html = '';
    for (var c = 0; c < 9; c++) {
      var sq = U.cells.indexOf(c), cls = 'uCell';
      if (sq >= 0) {
        cls += ' uPath' + (sq === st.step ? ' uHere' : '') + (sq < st.step ? ' uDone' : '') + (sq === U.cells.length - 1 ? ' uBossCell' : '');
      }
      html += '<div class="' + cls + '" title="' + (sq >= 0 ? esc(U.names[sq]) : '') + '">' + (sq === st.step ? '&#9679;' : (sq === U.cells.length - 1 ? '&#9760;' : (sq < st.step && sq >= 0 ? '&#10003;' : ''))) + '</div>';
    }
    $('#uMap').html(html);
  }

  function render(st) {
    // FLIP: remember where the units were, so units that move (defeated ones go to the back) slide to their new place
    var before = {};
    $('.uUnit').each(function() { before[this.dataset.key] = this.getBoundingClientRect(); });

    $('#uSetup').addClass('hidden');
    $('#uRun').removeClass('hidden');
    renderMap(st);
    $('#uStatus').html('<b>Floor ' + st.floor + '</b> &middot; ' + esc(U.names[st.step]) + '<br><span class="taskDescr">Turn ' + st.turn + ' &middot; enemies x' + Math.pow(2, st.floor - 1) + '</span>');
    $('#uEnemies').html(st.enemies.map(function(u) { return unitHtml(u, false, st); }).join(''));
    $('#uHeroes').html(st.heroes.map(function(u) { return unitHtml(u, true, st); }).join(''));

    var front = living(st.enemies)[0];
    if (U.selected && front && st.phase === 'player') { unitEl(front.key).classList.add('uTarget'); unitEl(U.selected).classList.add('uSelected'); }

    $('.uUnit').each(function() {
      var old = before[this.dataset.key];
      if (!old || !this.animate) { return; }
      var now = this.getBoundingClientRect(), dx = old.left - now.left, dy = old.top - now.top;
      if (Math.abs(dx) + Math.abs(dy) > 2) { this.animate([{transform: 'translate(' + dx + 'px,' + dy + 'px)'}, {transform: 'none'}], {duration: 420, easing: 'ease-out'}); }
    });

    var ctr = '';
    if (st.phase === 'player') {
      ctr = '<a href="javascript:;" class="button1 small btEnd">End turn</a><a href="javascript:;" class="button1 small btLeave">Abandon run</a>';
      $('#uInfo').html(U.selected ? preview(st, st.heroes.filter(function(h) { return h.key === U.selected; })[0]) + '<br><small>Click the targeted enemy to attack.</small>'
                                  : 'Choose an active hero to attack with.');
    } else if (st.phase === 'cleared') {
      ctr = '<a href="javascript:;" class="button1 btForward">Move forward ' + ARROW_SVG + '</a>';
      $('#uInfo').html('Room cleared! Your heroes keep their current HP in the next room.');
    } else if (st.phase === 'won') {
      ctr = '<a href="javascript:;" class="button1 btLeave">Leave the dungeon</a>';
      $('#uInfo').html('<b>Boss defeated!</b>');
    } else {
      ctr = '<a href="javascript:;" class="button1 btLeave">Leave the dungeon</a>';
      $('#uInfo').html('<b>Your heroes were defeated.</b>' + (st.rewards ? '<br><small>The XP of the enemies you defeated in this fight is kept.</small>' : ''));
    }
    $('#uControls').html(ctr);
    renderRewards(st);
  }

  function renderRewards(st) {
    var r = st.rewards, html = '';
    if (r && (st.phase === 'cleared' || st.phase === 'won' || st.phase === 'lost')) {
      html = '<div class="uRewards' + (st.phase === 'lost' ? ' uLost' : '') + '"><h3>' + (st.phase === 'won' ? 'Victory!' : (st.phase === 'lost' ? 'Defeated' : 'Rewards')) + '</h3>';
      r.heroes.forEach(function(h) {
        html += '<div class="uRewardRow"><span class="uRName">' + (h.img ? '<img class="uRPic" src="DATA/CARD/' + h.img + '_mid.jpg" alt="" onerror="if(!this.dataset.f){this.dataset.f=1;this.src=this.src.replace(\'_mid\',\'_tn\');return;}this.style.visibility=\'hidden\'">' : '') + '<span>' + esc(h.name) + (st.phase === 'lost' ? ' <small class="uKo">KO</small>' : '')
              + (h.levelAfter > h.levelBefore ? ' <span class="heroLevelUp inline">Level up! ' + h.levelBefore + ' ' + ARROW_SVG + ' ' + h.levelAfter + '</span>' : '') + '</span></span><b>+' + h.xp + ' XP</b></div>';
      });
      html += '<div class="uRewardRow uRPlayer"><span>Player</span><b>+' + r.playerXp + ' XP</b></div>';
      if (r.shard) { html += '<div class="uRewardRow uShard"><span>' + esc(r.shard.name) + ' shards</span><b>+' + r.shard.qty + '</b></div>'; }
      if (r.unlocked) { html += '<div class="uRewardRow uUnlock"><span>Floor ' + r.unlocked + ' unlocked</span><b>&#9733;</b></div>'; }
      html += '</div>';
    }
    $('#uRewards').html(html);
  }

  /* Log: newest on top, the box scrolls after 5 lines */
  function logAdd(html) { $('#uLog').prepend('<div class="uLogLine">' + html + '</div>'); $('#uLog').scrollTop(0); }

  function eventLog(ev) {
    var who = ev.side === 'hero' ? '<span class="logSide logYou">You</span>' : '<span class="logSide logFoe">Foe</span>';
    var parts = ev.targets.map(function(t) {
      return esc(t.name) + ' ' + kw('Dmg', '&minus;' + t.dmg) + ' ' + kw('Hp', t.hpBefore + ' ' + ARROW_SVG + ' ' + t.hpAfter) + (t.ko ? ' ' + kw('Ko', 'KO') : '');
    });
    return who + ' ' + ico(ev.kind) + ' <b>' + esc(ev.name) + '</b> ' + kw('Atk', ev.hits + '&times;') + (ev.spread ? ' <i>spread</i>' : '') + ' ' + ARROW_SVG + ' ' + parts.join(' &middot; ');
  }

  /* Attack effects: lunge, starburst + flying number on every hit, life bar draining ----------------------- */
  function starSvg(color) {
    var pts = [], n = 12;
    for (var i = 0; i < n * 2; i++) {
      var a = Math.PI * i / n, r = (i % 2 === 0) ? 50 : 22;
      pts.push((50 + r * Math.cos(a)).toFixed(1) + ',' + (50 + r * Math.sin(a)).toFixed(1));
    }
    return '<svg viewBox="0 0 100 100"><polygon points="' + pts.join(' ') + '" fill="' + color + '"/></svg>';
  }

  function fx(parent, cls, html, x, y) {
    var d = document.createElement('div');
    d.className = cls; d.innerHTML = html; d.style.left = x + 'px'; d.style.top = y + 'px';
    parent.appendChild(d);
    return d;
  }

  function hitEffect(tEl, dmg, blocked, side, big, n) {
    var field = document.getElementById('uField'), fr = field.getBoundingClientRect(), r = tEl.getBoundingClientRect();
    var x = r.left - fr.left + r.width / 2 + (Math.random() * 30 - 15), y = r.top - fr.top + r.height * 0.35 - (n || 0) * 16;
    var color = side === 'hero' ? '#ffd23d' : '#ff5a5a';

    var star = fx(field, 'uBurst', starSvg(color), x, y);
    if (star.animate) {
      star.animate([{transform: 'translate(-50%,-50%) scale(.2) rotate(0deg)', opacity: 1},
                    {transform: 'translate(-50%,-50%) scale(' + (big ? 1.9 : 1.4) + ') rotate(40deg)', opacity: .95, offset: .4},
                    {transform: 'translate(-50%,-50%) scale(2.2) rotate(70deg)', opacity: 0}], {duration: 520, easing: 'ease-out'}).finished.then(function() { star.remove(); });
    } else { setTimeout(function() { star.remove(); }, 520); }

    // little rays flying out of the star
    for (var i = 0; i < 8; i++) {
      var ray = fx(field, 'uRay', '', x, y), ang = Math.PI * 2 * i / 8 + Math.random() * .4, dist = 40 + Math.random() * 40;
      if (ray.animate) {
        ray.animate([{transform: 'translate(-50%,-50%) rotate(' + ang + 'rad) translateX(6px)', opacity: 1},
                     {transform: 'translate(-50%,-50%) rotate(' + ang + 'rad) translateX(' + dist + 'px)', opacity: 0}], {duration: 520, easing: 'ease-out'}).finished.then((function(el) { return function() { el.remove(); }; })(ray));
      } else { ray.remove(); }
    }

    var num = fx(field, 'uNum ' + (side === 'hero' ? 'uNumHero' : 'uNumFoe') + (big ? ' big' : ''),
                 '&minus;' + dmg + (blocked > 0 ? '<small>' + ico('armor') + blocked + '</small>' : ''), x, y);
    if (num.animate) {
      num.animate([{transform: 'translate(-50%,0) scale(.5)', opacity: 0},
                   {transform: 'translate(-50%,-22px) scale(1.35)', opacity: 1, offset: .25},
                   {transform: 'translate(-50%,-80px) scale(1)', opacity: 0}], {duration: 1000, easing: 'ease-out'}).finished.then(function() { num.remove(); });
    } else { setTimeout(function() { num.remove(); }, 1000); }

    if (tEl.animate) { tEl.animate([{transform: 'translateX(0)'}, {transform: 'translateX(-6px)'}, {transform: 'translateX(5px)'}, {transform: 'translateX(0)'}], {duration: 240}); }
  }

  function setBar(tEl, hp, maxHp) {
    var bar = tEl.querySelector('.uBar');
    bar.querySelector('span').style.width = Math.max(0, 100 * hp / maxHp) + '%';
    bar.className = 'uBar' + barClass({hp: hp, maxHp: maxHp});
    tEl.querySelector('.uHp').textContent = hp + ' / ' + maxHp;
  }

  async function playEvent(ev) {
    var actor = unitEl(ev.actor);
    if (actor && actor.animate) {
      var dir = ev.side === 'hero' ? -1 : 1;
      actor.animate([{transform: 'translateY(0)'}, {transform: 'translateY(' + (dir * 26) + 'px) scale(1.08)', offset: .45}, {transform: 'translateY(0)'}], {duration: 520, easing: 'ease-in-out'});
    }
    await sleep(260);

    var longest = 0;
    ev.targets.forEach(function(t) {
      var tEl = unitEl(t.key);
      if (!tEl) { return; }
      var hp = t.hpBefore;
      t.each.forEach(function(dmg, i) {
        longest = Math.max(longest, i);
        setTimeout(function() {
          hp = Math.max(0, hp - dmg);
          hitEffect(tEl, dmg, Math.max(0, ev.raw - dmg), ev.side, i === t.each.length - 1 && t.each.length > 1, i);
          setBar(tEl, hp, t.maxHp);
        }, i * 170);
      });
    });
    await sleep(longest * 170 + 650);
    logAdd(eventLog(ev));
  }

  async function runEvents(events) {
    for (var i = 0; i < events.length; i++) { await playEvent(events[i]); await sleep(120); }
  }

  /* Actions ----------------------------------------------------------------------------------------------- */
  function updateToken(t) {
    if (!t) { return; }
    U.tokens = t.qty;
    var next = t.next > 0 ? ' &middot; next in ' + Math.floor(t.next / 3600) + 'h ' + ('0' + Math.floor((t.next % 3600) / 60)).slice(-2) + 'm' : '';
    $('#uToken .tokenCtn').html('<b>UnderStation Tokens:&nbsp;</b> ' + t.qty + ' / ' + t.max + next + '<span></span>');
  }

  function toast(msg) { $('#uInfo').html('<span class="uError">' + esc(msg) + '</span>'); }

  async function act(action, data) {
    if (U.busy) { return; }
    U.busy = true;
    $('#uControls a').addClass('disabled');
    try {
      var res = await post(action, data);
      if (!res.ok) { U.busy = false; if (U.state) { render(U.state); } toast(res.error || 'Something went wrong.'); return; }
      updateToken(res.token);

      if (action === 'leave') { U.state = null; U.busy = false; showSetup(); return; }

      var turnBefore = U.state ? U.state.turn : 0;
      if (res.events && res.events.length) { U.selected = null; await runEvents(res.events); }
      if (res.state.turn !== turnBefore && res.state.phase === 'player' && action === 'endturn') { logAdd('<span class="logHead">Turn ' + res.state.turn + '</span>'); }
      if (action === 'start') { $('#uLog').html(''); logAdd('<span class="logHead">Turn 1</span>'); }
      if (action === 'forward') { $('#uLog').html(''); logAdd('<span class="logHead">' + esc(U.names[res.state.step]) + ' &mdash; Turn 1</span>'); }
      U.state = res.state;
      U.busy = false;
      U.selected = null;
      render(U.state);
      autoEnd();
    } catch (e) { U.busy = false; if (U.state) { render(U.state); } toast('Connection problem, reload the page.'); }
  }

  // every hero that can act has acted: the enemies play
  function autoEnd() {
    var st = U.state;
    if (st && st.phase === 'player' && !st.heroes.some(function(h) { return canAct(st, h); })) {
      setTimeout(function() { if (!U.busy) { act('endturn'); } }, 500);
    }
  }

  /* Setup screen ---------------------------------------------------------------------------------------- */
  function showSetup() {
    $('#uRun').addClass('hidden');
    $('#uSetup').removeClass('hidden');
    var html = '';
    for (var f = 1; f <= U.maxFloor + 1; f++) {
      html += f <= U.maxFloor ? '<a href="javascript:;" class="button1 small uFloor' + (f === U.floor ? ' picked' : '') + '" data-floor="' + f + '">Floor ' + f + '<small>x' + Math.pow(2, f - 1) + '</small></a>'
                              : '<a class="button1 small disabled uFloor" title="Beat the boss of floor ' + (f - 1) + '">Floor ' + f + ' &#128274;</a>';
    }
    $('#uFloors').html(html);
    refreshPicks();
  }

  function refreshPicks() {
    $('#uPick .heroPick').each(function() {
      var pos = U.picks.indexOf(this.dataset.id);
      $(this).toggleClass('picked', pos >= 0).find('.heroOrder').text(pos >= 0 ? (pos === 0 ? 'Front' : '#' + (pos + 1)) : '');
    });
    var ready = U.teamSize > 0 && U.picks.length === U.teamSize && U.tokens > 0;
    $('#uStart').toggleClass('disabled', !ready).attr('title', U.tokens < 1 ? 'No UnderStation token left' : '');
  }

  $('#uPick').on('click', '.heroPick', function() {
    var id = this.dataset.id, pos = U.picks.indexOf(id);
    if (pos >= 0) { U.picks.splice(pos, 1); } else if (U.picks.length < U.teamSize) { U.picks.push(id); }
    refreshPicks();
  });
  $('#uFloors').on('click', '.uFloor:not(.disabled)', function() { U.floor = Number(this.dataset.floor); $('.uFloor').removeClass('picked'); $(this).addClass('picked'); });
  $('#uStart').click(function() { if (!$(this).hasClass('disabled')) { act('start', {floor: U.floor, heroIds: U.picks.join(',')}); } });

  /* Fight screen ------------------------------------------------------------------------------------------- */
  $('#uHeroes').on('click', '.uUnit', function() {
    var st = U.state;
    if (U.busy || !st || st.phase !== 'player') { return; }
    var hero = st.heroes.filter(function(h) { return h.key === this.dataset.key; }, this)[0];
    U.selected = (hero && canAct(st, hero) && U.selected !== hero.key) ? hero.key : null;
    render(st);
  });

  $('#uEnemies').on('click', '.uTarget', function() {
    if (U.busy || !U.selected) { return; }
    act('attack', {hero: U.selected});
  });

  $('#uControls').on('click', '.btEnd', function() { act('endturn'); });
  $('#uControls').on('click', '.btForward', function() { act('forward'); });
  $('#uControls').on('click', '.btLeave', function() {
    if (U.state && (U.state.phase === 'won' || U.state.phase === 'lost' || confirm('Abandon this run? The token is not refunded.'))) { act('leave'); }
  });

  // after selecting a hero, hovering the target shows the damage it would take as a white part of its life bar
  function previewDamage(st, h) {
    var target = living(st.enemies)[0], kind = heroKind(st, h);
    if (!target || !kind) { return null; }
    var hits = kind === 'melee' ? h.mHits : h.rHits, pierce = kind === 'melee' ? h.mPierce : h.rPierce;
    return {target: target, total: Math.min(target.hp, hits * hitDamage(h.dmg, target.armor, pierce))};
  }
  $('#uEnemies').on('mouseenter', '.uTarget', function() {
    var st = U.state, hero = st && U.selected && st.heroes.filter(function(h) { return h.key === U.selected; })[0];
    var pv = hero && previewDamage(st, hero);
    if (!pv) { return; }
    var prev = this.querySelector('.uBarPrev');
    prev.style.left = (100 * (pv.target.hp - pv.total) / pv.target.maxHp) + '%';
    prev.style.width = (100 * pv.total / pv.target.maxHp) + '%';
    this.querySelector('.uHp').innerHTML = (pv.target.hp - pv.total) + ' / ' + pv.target.maxHp + ' <span class="uHpPrev">(&minus;' + pv.total + ')</span>';
  }).on('mouseleave', '.uTarget', function() {
    var st = U.state, t = st && living(st.enemies)[0];
    this.querySelector('.uBarPrev').style.width = '0';
    if (t) { this.querySelector('.uHp').textContent = t.hp + ' / ' + t.maxHp; }
  });

  // hover preview of a hero's attack
  $('#uHeroes').on('mouseenter', '.uUnit', function() {
    var st = U.state, hero = st && st.heroes.filter(function(h) { return h.key === this.dataset.key; }, this)[0];
    if (!hero || st.phase !== 'player') { return; }
    var r = this.getBoundingClientRect();
    $('#uTip').html(preview(st, hero)).removeClass('hidden').css({left: Math.max(8, Math.min(window.innerWidth - 268, r.left + window.scrollX + r.width / 2 - 130)) + 'px', top: (r.top + window.scrollY - 8) + 'px'});
  }).on('mouseleave', '.uUnit', function() { $('#uTip').addClass('hidden'); });

  if (U.state) { render(U.state); autoEnd(); } else { showSetup(); }
})();
</script>
<?php } ?>

</body>
</html> 
