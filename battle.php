<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

  /* Helpers ------------------------------------------------ */
  function arenaRows($connect, $sql) {
    $rows = [];
    $result = mysqli_query($connect, $sql);
    while ($result && ($row = mysqli_fetch_assoc($result))) { $rows[] = $row; }
    return $rows;
  }

  function arenaAvatar($cardId, $extraClass = '', $attrs = '') {
    if ($cardId > 0) {
      return '<div class="cardItem cardAvatar '.$extraClass.'" '.$attrs.' style="background-image: url(DATA/CARD/'.(int)$cardId.'_tn.jpg);"></div>';
    }
    return '<div class="cardItem cardAvatar cardAvatarDefault '.$extraClass.'" '.$attrs.'></div>';
  }

  function arenaPlayerInfo($row) {
    return '<div class="taskInfo"><span class="taskTitle">'.htmlspecialchars($row['ManagerName']).'</span>
              <span class="taskDescr">Power: '.(int)$row['ShardCount'].'</span></div>';
  }

  // Stat icons (inline SVG, colored with currentColor): used by the hero picker and the battle log
  function arenaIcons() {
    return [
      'hp'     => '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M12 21s-7.5-4.6-9.6-9.2C.9 8.4 3 4.5 6.7 4.5c2.1 0 3.6 1.1 4.3 2.4.7-1.3 2.2-2.4 4.3-2.4 3.7 0 5.8 3.9 4.3 7.3C19.5 16.4 12 21 12 21z"/></svg>',
      'dmg'    => '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M12 1l2.5 7 7.5-1-5.5 5 5.5 5-7.5-1-2.5 7-2.5-7-7.5 1 5.5-5L2 7l7.5 1z"/></svg>',
      'armor'  => '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3z"/></svg>',
      'melee'  => '<svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" d="M4 4l12 12M4 4h4M4 4v4M15 19l4-4M17 17l3 3M20 4L8 16M20 4h-4M20 4v4M9 19l-4-4M7 17l-3 3"/></svg>',
      'ranged' => '<svg viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="12" cy="12" r="7"/><path d="M12 1v6M12 17v6M1 12h6M17 12h6"/></g></svg>',
      'pierce' => '<svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="M3 21 21 3M12 3h9v9"/></svg>',
      'power'  => '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M13 2 4 14h7l-2 8 11-13h-7z"/></svg>',
    ];
  }

  function arenaIcon($name, $title = '') {
    return '<span class="statIcon icon-'.$name.'"'.($title ? ' title="'.$title.'"' : '').'>'.arenaIcons()[$name].'</span>';
  }

  // Refilling token counter: "Arena Tokens: 4 / 10 · next in 3h 12m" (Arena for Hero Battle, BattleCard tokens for BattleCard)
  function arenaTokenLine($info, $tokenTypeId = TOKEN_ARENA) {
    $style = tokenTypeStyle($tokenTypeId);
    $next = '';
    if ($info['next'] > 0) {
      $next = ' &middot; next in '.floor($info['next'] / 3600).'h '.str_pad(floor(($info['next'] % 3600) / 60), 2, '0', STR_PAD_LEFT).'m';
    }
    return '<span class="tokenCtn tRank '.$style[1].'"><b>'.$style[0].':&nbsp;</b> '.(int)$info['qty'].' / '.(int)$info['max'].$next.'<span></span></span>';
  }

  // Fight panel (both modes): matchup row, field, Next / Skip / Confirm, battle log. The page replays $battle turn by turn.
  function arenaFightPanel($title, $matchupHtml, $oppName, $postName, $battleId, $battle, $fieldClass = '') { ?>
    <div class="consolePanel">
      <h2><?= $title ?></h2>

      <div class="taskList">
        <div class="taskRow"><?= $matchupHtml ?></div>
      </div>

      <div class="arenaField <?= $fieldClass ?>">
        <div class="arenaSide"><h4>You</h4><div id="arenaMy" class="arenaCards"></div><div id="arenaMyDiscard" class="arenaDiscard"></div></div>
        <div class="arenaSide"><h4><?= htmlspecialchars($oppName) ?></h4><div id="arenaOpp" class="arenaCards"></div><div id="arenaOppDiscard" class="arenaDiscard"></div></div>
      </div>

      <form method="post" action="" class="formStyle arenaControls">
        <input type="hidden" name="<?= $postName ?>" value="<?= (int)$battleId ?>">
        <a href="javascript:;" class="button1 small btCardFight">Next</a>
        <a href="javascript:;" class="button1 small btSkipFight">Skip</a>
        <button type="submit" class="button1 small hidden btFightConfirm">Confirm</button>
      </form>

      <h3>Battle log</h3>
      <div class="arenaLogs"></div>
    </div>
    <script>var arenaBattle = <?= json_encode($battle) ?>;</script>
  <?php }

  $managerId = (int)$managerId;
  $battleMode = (isset($_GET['mode']) && $_GET['mode'] == 'hero') ? 'hero' : 'card';
  $power = '(SELECT SUM(Qty) FROM gshardjctmanager sjm WHERE sm.spiritmanager_ID = sjm.spiritmanager_ID)';

  /* Open battles: status 1 = choose a card, status 2 = ready to fight */
  $openBattles = arenaRows($connect, "SELECT gcb.galaxycardbattle_ID, gcb.battleStatus, gcb.spiritmanager_ID, gcb.galaxycard_ID AS myCardId, gcb.DateCreated,
                                             sm.ManagerName, sm.galaxycard_ID, $power AS ShardCount
                                      FROM galaxycardbattle gcb
                                      INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gcb.spiritmanager_ID
                                      WHERE gcb.active = 1 AND gcb.battleStatus IN (1,2) AND gcb.challenger_ID = $managerId
                                      ORDER BY gcb.DateCreated");

  $fightBattle = null;
  $pendingBattles = [];
  if ($battleMode != 'card') { $openBattles = []; }
  foreach ($openBattles as $battle) {
    if ($battle['battleStatus'] == 2 && $fightBattle === null) { $fightBattle = $battle; }
    if ($battle['battleStatus'] == 1) { $pendingBattles[] = $battle; }
  }
?>

<h1>Battle Station - Battle</h1>

<div class="menuTab">
  <a href="battle.php?mode=card" class="<?= ($battleMode == 'card') ? 'active' : '' ?>">BattleCard</a>
  <a href="battle.php?mode=hero" class="<?= ($battleMode == 'hero') ? 'active' : '' ?>">Hero Battle</a>
</div>

<?php if ($battleMode == 'hero') {
  require __DIR__.'/module/heroBattleView.php';

} else if ($fightBattle) {
  /* Fight: the whole battle is computed on the server (arenaBuildBattle), the page replays it turn by turn */
  $arenaBattle = arenaBuildBattle($connect, (int)$fightBattle['galaxycardbattle_ID'], $managerId, (int)$fightBattle['spiritmanager_ID'],
                                  (int)$fightBattle['myCardId'], (int)$fightBattle['galaxycard_ID'], $fightBattle['DateCreated']);

  arenaFightPanel('BattleCard',
                  arenaAvatar($fightBattle['galaxycard_ID']).arenaPlayerInfo($fightBattle).'<span class="arenaVs">VS</span>'.arenaAvatar($fightBattle['myCardId']),
                  $fightBattle['ManagerName'], 'sentArenaBattleStep3', $fightBattle['galaxycardbattle_ID'], $arenaBattle);
?>

<?php } else if (count($pendingBattles) > 0) {
  /* Select card: one shared window lists the cards the player owns */
  $myCards = arenaRows($connect, "SELECT gc.galaxycard_ID, gc.cardName, gc.tierLevel,
                                         (SELECT SUM(Qty) FROM gshardjctmanager sjm WHERE sjm.spiritmanager_ID = $managerId AND sjm.galaxyshard_ID = gc.galaxycard_ID) AS ShardCount
                                  FROM galaxycard gc
                                  HAVING ShardCount > 0
                                  ORDER BY ShardCount DESC, gc.galaxycard_ID");
?>
  <div class="consolePanel arenaPanel">
    <h2>Select Card</h2>

    <div class="taskList arenaList">
      <?php foreach ($pendingBattles as $battle) { $battleId = (int)$battle['galaxycardbattle_ID']; ?>
        <div class="taskRow" id="cardRow<?= $battleId ?>">
          <?= arenaAvatar($battle['galaxycard_ID']) ?>
          <?= arenaPlayerInfo($battle) ?>
          <div class="cardItem cardAvatar btChooseCard" data-battle="<?= $battleId ?>" title="Choose a card"></div>
          <form method="post" action="" class="formStyle taskActions">
            <input type="hidden" name="sentArenaBattleStep2" value="<?= $battleId ?>">
            <input type="hidden" name="sentChar" class="sentChar" value="">
            <button type="submit" class="button1 small disabled btSubmitCard" disabled>Choose</button>
          </form>
        </div>
      <?php } ?>
    </div>
  </div>

  <div id="cardPicker" class="pickerOverlay">
    <div class="pickerWindow consolePanel">
      <div class="pickerHead"><h2>Choose your card</h2><a href="javascript:;" class="button1 small pickerClose">Close</a></div>
      <div class="pickerGrid">
        <?php foreach ($myCards as $card) { ?>
          <div class="cardItem pickerCard tierLevel<?= (int)$card['tierLevel'] ?>" data-card="<?= (int)$card['galaxycard_ID'] ?>"
               title="<?= htmlspecialchars($card['cardName']) ?>" style="background-image: url(DATA/CARD/<?= (int)$card['galaxycard_ID'] ?>_tn.jpg);">
            <span class="pickerQty"><?= (int)$card['ShardCount'] ?></span>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

<?php } else {
  /* Select opponent: 3 random players with an avatar card */
  $opponents = arenaRows($connect, "SELECT sm.spiritmanager_ID, sm.ManagerName, sm.galaxycard_ID, $power AS ShardCount
                                    FROM spiritmanager sm
                                    WHERE sm.active = 1 AND sm.SpiritManager_ID != $managerId AND sm.galaxycard_ID != 0
                                    ORDER BY RAND()
                                    LIMIT 3");
  $arenaTokens = (int)$battleCardTokenInfo['qty'];
?>
  <div class="consolePanel arenaPanel">
    <h2>Select Opponent</h2>
    <?= arenaTokenLine($battleCardTokenInfo, TOKEN_BATTLECARD) ?>

    <div class="taskList arenaList">
      <?php foreach ($opponents as $opponent) { ?>
        <div class="taskRow">
          <?= arenaAvatar($opponent['galaxycard_ID']) ?>
          <?= arenaPlayerInfo($opponent) ?>
          <?php if ($arenaTokens > 0) { ?>
            <form method="post" action="" class="formStyle taskActions">
              <input type="hidden" name="sentArenaBattle" value="<?= (int)$opponent['spiritmanager_ID'] ?>">
              <button type="submit" class="button1 small">Fight</button>
            </form>
          <?php } else { ?>
            <div class="taskActions"><a title="Out of tokens" class="button1 small disabled">Fight</a></div>
          <?php } ?>
        </div>
      <?php } ?>
      <?php if (count($opponents) == 0) { ?>
        <div class="taskRow"><div class="taskInfo"><span class="taskDescr">No opponents available yet.</span></div></div>
      <?php } ?>
    </div>
  </div>
<?php }

  /* BattleCard history: the last 10 finished battles */
  $history = arenaRows($connect, "SELECT gcb.galaxycard_ID AS myCardId, gcb.winningManager_ID, gcb.DateEdit,
                                         sm.ManagerName, sm.galaxycard_ID, $power AS ShardCount
                                  FROM galaxycardbattle gcb
                                  INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gcb.spiritmanager_ID
                                  WHERE gcb.active = 1 AND gcb.battleStatus = 3 AND gcb.challenger_ID = $managerId
                                  ORDER BY gcb.DateEdit DESC
                                  LIMIT 10");

  if ($battleMode == 'card' && count($history) > 0) { ?>
  <div class="consolePanel arenaPanel">
    <h2>BattleCard History</h2>
    <div class="taskList arenaList">
      <?php foreach ($history as $battle) {
        if ($battle['winningManager_ID'] == 0) { $resultText = 'Draw'; $resultClass = 'draw'; }
        else if ($battle['winningManager_ID'] == $managerId) { $resultText = 'Won'; $resultClass = 'won'; }
        else { $resultText = 'Lost'; $resultClass = 'lost'; }
      ?>
        <div class="taskRow">
          <?= arenaAvatar($battle['galaxycard_ID']) ?>
          <div class="taskInfo"><span class="taskTitle"><?= htmlspecialchars($battle['ManagerName']) ?></span>
            <span class="taskDescr"><?= date("Y-m-d - H:i", strtotime($battle['DateEdit'])) ?></span></div>
          <span class="arenaVs">VS</span>
          <?= arenaAvatar($battle['myCardId']) ?>
          <div class="taskProgress <?= $resultClass ?>"><?= $resultText ?></div>
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>

<script>var arenaIcons = <?= json_encode(arenaIcons()) ?>;</script>
<script type='text/javascript'>

  /* Choose a card (shared window) */
  var pickerBattleId = 0;

  function closePicker() { $("#cardPicker").removeClass("open"); }

  $(".btChooseCard").click(function() {
    pickerBattleId = $(this).attr('data-battle');
    $("#cardPicker").addClass("open");
  });

  $(".pickerCard").click(function() {
    var cardId = $(this).attr('data-card');
    var row = $("#cardRow" + pickerBattleId);

    row.find(".sentChar").val(cardId);
    row.find(".btChooseCard").css("background-image", "url(DATA/CARD/" + cardId + "_tn.jpg)").addClass("picked");
    row.find(".btSubmitCard").prop("disabled", false).removeClass("disabled");
    closePicker();
  });

  $("#cardPicker").click(function(e) {
    if (e.target === this || $(e.target).hasClass("pickerClose")) { closePicker(); }
  });

  $(document).keydown(function(e) { if (e.key === "Escape") { closePicker(); } });

  /* BattleCard: replays the server-computed battle, one turn per click */
  function arenaCard(id) {
    for (var i = 0; i < arenaBattle.cards.length; i++) { if (arenaBattle.cards[i].id == id) { return arenaBattle.cards[i]; } }
    return {name: '?', hp: 0, dmg: 0};
  }

  function arenaImg(c) {
    var img = (c.img !== undefined) ? c.img : c.id;
    return img ? 'background-image:url(DATA/CARD/' + img + '_tn.jpg);' : '';
  }

  function arenaRenderSide(sel, discardSel, state, hpOverride, clashLabel) {
    var html = '';
    for (var i = 0; i < state.field.length; i++) {
      var c = arenaCard(state.field[i].id);
      var hp = (i == 0 && hpOverride !== null) ? hpOverride : state.field[i].hp;
      html += '<div class="cardItem cardSmall arenaCard ' + (i == 0 ? 'arenaFront' : 'arenaBehind') + '" style="' + arenaImg(c) + '">'
            + '<div class="cardCost' + (i == 0 && hpOverride !== null ? ' withDmg' : '') + '">' + hp + '</div><div class="cardDmg">' + c.dmg + '</div><div class="cardName">' + c.name + '</div></div>';
    }
    if (!state.field.length) { html = '<span class="arenaEmpty">' + ($(sel).closest('.heroField').length ? 'No hero left' : 'No card left') + '</span>'; }
    $(sel).html(html);

    var dh = '';
    for (var j = 0; j < state.discard.length; j++) { dh += '<span class="arenaDiscardCard">' + arenaCard(state.discard[j]).name + '</span>'; }
    $(discardSel).html(state.discard.length ? 'Discard: ' + dh : '');
  }

  var arenaTurn = 0;
  if (typeof arenaBattle !== 'undefined' && arenaBattle) {
    arenaRenderSide('#arenaMy', '#arenaMyDiscard', arenaBattle.start.my, null);
    arenaRenderSide('#arenaOpp', '#arenaOppDiscard', arenaBattle.start.opp, null);
  }

  /* Clash animation: both front cards rush to the middle, hit, flash, then return (or fall if destroyed) */
  var arenaAnimating = false;
  var arenaReduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function arenaAnim(el, frames, opts) {
    return el.animate(frames, Object.assign({fill: 'forwards', easing: 'ease-out'}, opts)).finished;
  }

  function arenaPop(parent, x, y, text, cls) {
    var pop = document.createElement('div');
    pop.className = 'arenaPop ' + cls;
    pop.textContent = text;
    pop.style.left = x + 'px';
    pop.style.top = y + 'px';
    parent.appendChild(pop);
    pop.animate([{transform: 'translate(-50%, 0) scale(.6)', opacity: 0},
                 {transform: 'translate(-50%, -18px) scale(1.4)', opacity: 1, offset: .25},
                 {transform: 'translate(-50%, -70px) scale(1)', opacity: 0}], {duration: 1100, easing: 'ease-out'}).finished.then(function() { pop.remove(); });
  }

  function arenaClash(t) {
    var field = document.querySelector('.arenaField');
    var elMy = document.querySelector('#arenaMy .arenaFront');
    var elOpp = document.querySelector('#arenaOpp .arenaFront');

    if (arenaReduceMotion || !elMy || !elOpp || !elMy.animate) { return Promise.resolve(); }

    var fr = field.getBoundingClientRect();
    var r1 = elMy.getBoundingClientRect(), r2 = elOpp.getBoundingClientRect();
    var c1 = {x: r1.left + r1.width / 2, y: r1.top + r1.height / 2};
    var c2 = {x: r2.left + r2.width / 2, y: r2.top + r2.height / 2};
    var m = {x: fr.left + fr.width / 2, y: (c1.y + c2.y) / 2}; // meet in the middle of the field
    var gap = r1.width * 0.52;

    var d1 = {x: (m.x - gap) - c1.x, y: m.y - c1.y};
    var d2 = {x: (m.x + gap) - c2.x, y: m.y - c2.y};
    var hit = {x: m.x - fr.left, y: m.y - fr.top};

    elMy.style.zIndex = elOpp.style.zIndex = 5;

    // 1. wind up (small step back), 2. rush to the middle
    var tilt = 10;
    return Promise.all([
      arenaAnim(elMy,  [{transform: 'translate(0,0)'}, {transform: 'translate(-14px,0) rotate(-4deg)', offset: .35}, {transform: 'translate(' + d1.x + 'px,' + d1.y + 'px) rotate(' + tilt + 'deg) scale(1.08)'}], {duration: 520, easing: 'cubic-bezier(.6,0,.9,.4)'}),
      arenaAnim(elOpp, [{transform: 'translate(0,0)'}, {transform: 'translate(14px,0) rotate(4deg)', offset: .35}, {transform: 'translate(' + d2.x + 'px,' + d2.y + 'px) rotate(' + (-tilt) + 'deg) scale(1.08)'}], {duration: 520, easing: 'cubic-bezier(.6,0,.9,.4)'})
    ]).then(function() {
      // 3. impact: flash, sparks, shake, damage numbers, HP update
      var flash = document.createElement('div');
      flash.className = 'arenaFlash';
      flash.style.left = hit.x + 'px';
      flash.style.top = hit.y + 'px';
      field.appendChild(flash);
      flash.animate([{transform: 'translate(-50%,-50%) scale(.2)', opacity: 1},
                     {transform: 'translate(-50%,-50%) scale(3.2)', opacity: 0}], {duration: 520, easing: 'ease-out'}).finished.then(function() { flash.remove(); });

      for (var i = 0; i < 14; i++) {
        var sp = document.createElement('div');
        sp.className = 'arenaSpark';
        sp.style.left = hit.x + 'px';
        sp.style.top = hit.y + 'px';
        field.appendChild(sp);
        var ang = Math.random() * Math.PI * 2, dist = 70 + Math.random() * 90;
        (function(sp, ang, dist) {
          sp.animate([{transform: 'translate(-50%,-50%) scale(1)', opacity: 1},
                      {transform: 'translate(' + (Math.cos(ang) * dist - 3) + 'px,' + (Math.sin(ang) * dist - 3) + 'px) scale(0)', opacity: 0}], {duration: 600 + Math.random() * 300, easing: 'ease-out'}).finished.then(function() { sp.remove(); });
        })(sp, ang, dist);
      }

      field.animate([{transform: 'translate(0,0)'}, {transform: 'translate(-7px,3px)'}, {transform: 'translate(6px,-4px)'},
                     {transform: 'translate(-4px,-2px)'}, {transform: 'translate(3px,2px)'}, {transform: 'translate(0,0)'}], {duration: 320});

      var myDmg = t.opp.hpBefore - t.opp.hpAfter, oppDmg = t.my.hpBefore - t.my.hpAfter;
      arenaPop(field, hit.x - gap, hit.y - r1.height / 2, '-' + oppDmg, 'mine');
      arenaPop(field, hit.x + gap, hit.y - r2.height / 2, '-' + myDmg, 'theirs');

      $(elMy).find('.cardCost').text(t.my.hpAfter).addClass('withDmg');
      $(elOpp).find('.cardCost').text(t.opp.hpAfter).addClass('withDmg');
      elMy.classList.add('arenaHit');
      elOpp.classList.add('arenaHit');

      return new Promise(function(resolve) { setTimeout(resolve, 380); });
    }).then(function() {
      // 4. destroyed cards fall apart, the others go back to their place
      function leave(el, d, defeated, dir) {
        if (defeated) {
          return arenaAnim(el, [{transform: 'translate(' + d.x + 'px,' + d.y + 'px) rotate(' + (dir * -10) + 'deg) scale(1.08)', opacity: 1, filter: 'none'},
                                {transform: 'translate(' + (d.x + dir * 30) + 'px,' + (d.y + 90) + 'px) rotate(' + (dir * 35) + 'deg) scale(.7)', opacity: 0, filter: 'grayscale(1) brightness(2)'}], {duration: 650, easing: 'ease-in'});
        }
        return arenaAnim(el, [{transform: 'translate(' + d.x + 'px,' + d.y + 'px) rotate(' + (dir * -10) + 'deg) scale(1.08)'},
                              {transform: 'translate(0,0) rotate(0deg) scale(1)'}], {duration: 420, easing: 'ease-in-out'});
      }
      return Promise.all([leave(elMy, d1, t.my.defeated, -1), leave(elOpp, d2, t.opp.defeated, 1)]);
    });
  }

  /* Battle log: one block per turn, colored keywords + stat icons
     ATK = number of hits (cyan), DMG = damage (orange), HP = health (red), KO = defeated */
  function ico(name) { return '<span class="statIcon icon-' + name + '">' + (arenaIcons[name] || '') + '</span>'; }
  function kw(cls, text) { return '<span class="kw kw' + cls + '">' + text + '</span>'; }

  function arenaAttackLine(side, label, t, enemy) {
    // hero battles describe every attack; a card simply hits once with its damage
    var attacks = t[side].attacks || [{name: arenaCard(t[side].id).name, kind: 'melee', hits: 1, dmg: arenaCard(t[side].id).dmg}];
    var parts = attacks.map(function(a) {
      return ico(a.kind) + ' <b>' + a.name + '</b> ' + kw('Atk', a.hits + '&times;') + kw('Dmg', a.dmg)
           + (a.pierce ? ' <span class="kwPierce">' + ico('pierce') + a.pierce + '%</span>' : '');
    });
    var total = (t[side].total !== undefined) ? t[side].total : t[enemy].hpBefore - t[enemy].hpAfter;
    return '<div class="logLine log' + label + '"><span class="logSide">' + label + '</span>' + parts.join('<span class="logSep">+</span>')
         + ' <span class="logArrow">&rarr;</span> ' + kw('Dmg', '&minus;' + total) + ' ' + arenaCard(t[enemy].id).name + '</div>';
  }

  function arenaHpPart(s) {
    return ico('hp') + ' ' + arenaCard(s.id).name + ' ' + kw('Hp', s.hpBefore + ' &rarr; ' + s.hpAfter) + (s.defeated ? ' ' + kw('Ko', 'KO') : '');
  }

  function arenaTurnLog(t) {
    var html = '<div class="logTurn"><div class="logHead">Turn ' + t.n + '</div>'
             + arenaAttackLine('my', 'You', t, 'opp')
             + arenaAttackLine('opp', 'Foe', t, 'my')
             + '<div class="logLine logHp">' + arenaHpPart(t.my) + '<span class="logGap"></span>' + arenaHpPart(t.opp) + '</div>';
    if (t.my.draw || t.opp.draw) {
      html += '<div class="logLine logDraw">'
            + (t.my.draw ? 'You draw <b>' + arenaCard(t.my.draw).name + '</b>' : '')
            + (t.my.draw && t.opp.draw ? '<span class="logGap"></span>' : '')
            + (t.opp.draw ? 'Foe draws <b>' + arenaCard(t.opp.draw).name + '</b>' : '') + '</div>';
    }
    return html + '</div>';
  }

  function arenaLogAppend(html) {
    var logs = $(".arenaLogs");
    logs.append(html);
    logs.scrollTop(logs[0].scrollHeight);
  }

  // end of the replay: result line, Next / Skip replaced by Confirm
  function arenaFinish() {
    var resultText = {my: "You win!", opp: "You lost.", draw: "Draw!"}[arenaBattle.winner];
    arenaLogAppend('<div class="logResult result' + arenaBattle.winner + '">' + resultText + '</div>');
    $(".btCardFight, .btSkipFight").hide();
    $(".btFightConfirm").removeClass("hidden");
  }

  $(".btCardFight").click(function() {
    if (arenaAnimating || typeof arenaBattle === 'undefined' || !arenaBattle || arenaTurn >= arenaBattle.turns.length) { return; }

    var t = arenaBattle.turns[arenaTurn];
    var log = arenaTurnLog(t);

    arenaTurn++;
    var last = (arenaTurn >= arenaBattle.turns.length);
    arenaAnimating = true;

    arenaClash(t).then(function() {
      arenaRenderSide('#arenaMy', '#arenaMyDiscard', t.my.after, null);
      arenaRenderSide('#arenaOpp', '#arenaOppDiscard', t.opp.after, null);

      // a newly drawn card drops in behind
      [['#arenaMy', t.my.draw], ['#arenaOpp', t.opp.draw]].forEach(function(side) {
        var el = $(side[0] + ' .arenaCard').last()[0];
        if (side[1] && el && el.animate && !arenaReduceMotion) {
          el.animate([{opacity: 0, transform: 'translateY(-30px)'}, {opacity: 1, transform: 'translateY(0)'}], {duration: 350});
        }
      });

      arenaLogAppend(log);
      if (last) { arenaFinish(); }
      arenaAnimating = false;
    });
  });

  // Skip: show every remaining turn at once
  $(".btSkipFight").click(function() {
    if (arenaAnimating || typeof arenaBattle === 'undefined' || !arenaBattle) { return; }

    while (arenaTurn < arenaBattle.turns.length) {
      var t = arenaBattle.turns[arenaTurn];
      arenaLogAppend(arenaTurnLog(t));
      arenaRenderSide('#arenaMy', '#arenaMyDiscard', t.my.after, null);
      arenaRenderSide('#arenaOpp', '#arenaOppDiscard', t.opp.after, null);
      arenaTurn++;
    }
    arenaFinish();
  });

</script>


</body>
</html> 
