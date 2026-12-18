<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php'); 
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }


?>


  <h1>Battle Station Alpha</h1>

  <?php ///////////////////////////////////////////////////////////////////////// 

    /*if ($connect->connect_error) {
      die('<p>Failed to connect to MySQL: '. $connect->connect_error .'</p>');
    } else {
      echo '<p>Connection to MySQL server successfully established.</p>';
    }*/

  ?>

  
  <h2>Character Profile</h2>
  
  <?php 
      if ( isset($_SESSION["ManagerId"]) ){
  ?>
  <?php if ((int)($storyProgress ?? 0) < 1){ ?>
  <div class="consolePanel storyHint">
    <b>Start with the Story</b>
    <p>Your adventure begins in the Story. Read the prologue and pick your origin to unlock the rest of the game.</p>
    <a class="button1" href="story.php">Open the Story</a>
  </div>
  <?php } ?>
  <?php $pl = playerLevelInfo($rowPlayerInfo["nbExp"]); $plPct = (int)round(100 * $pl['exp'] / max(1, $pl['need'])); ?>
  <div class="consolePanel profilePanel">
    <div class="profileHead">
      <?php if ($_SESSION["MainCardId"] > 0){ ?>
        <div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/<?= (int)$_SESSION["MainCardId"]; ?>_tn.jpg);"></div>
      <?php } ?>
      <div class="profileWho">
        <div class="profileName"><?= htmlspecialchars($rowPlayerInfo["ManagerName"]); ?></div>
        <div class="profileOrigin"><?= htmlspecialchars($rowPlayerInfo["originNameParent"].' - '.$rowPlayerInfo["originName"]); ?></div>
        <div class="profileLevel">
          <span class="playerLv">LV <b><?= (int)$pl['level']; ?></b></span>
          <span class="profileXpBar"><span style="width: <?= $plPct; ?>%"></span></span>
          <span class="profileXpTxt"><?= (int)$pl['exp']; ?> / <?= (int)$pl['need']; ?> XP</span>
        </div>
      </div>
    </div>

    <div class="codexStats profileStats">
      <div><span>Credits</span><b><?= number_format((int)$rowPlayerInfo["nbCredit"]); ?></b></div>
      <div><span>Energy</span><b><?= (int)$rowPlayerInfo["nbEnergy"]; ?> / <?= (int)($energyInfo["max"] ?? ENERGY_MAX); ?></b></div>
      <div><span>Tokens</span><b><?= (int)$rowPlayerInfo["nbToken"]; ?></b></div>
      <div><span>Total XP</span><b><?= number_format((int)$rowPlayerInfo["nbExp"]); ?> XP</b></div>
    </div>
    <a class="button1 profileMore" href="galaxyProfile.php">View profile</a>
  </div>

  <br>

  

  <?php 


    //admin
    if ( isSuperAdmin() ){










    if ( !probeReady($connect) ){
      echo '<div class="consolePanel compactPanel probePanel" id="probeLauncher"><h2>Probe Launcher</h2>
              <p class="taskDescr">The Probe Launcher is not set up yet: run sql/probe_launcher.sql on the database.</p></div>';
    } else {
      $probe = probeStatus($connect, $managerId);
      $pAll = $probe['bonus']['all'];
      $pBasicRange = min(PROBE_MAX_TOTAL, 1 + $pAll);
      $pRecharge = [1 => '<b>'.probeTimeText($probe['period']['basic']).'</b>',
                    2 => '<b>'.probeTimeText($probe['period']['sponsor']).'</b>',
                    3 => '<b>'.probeTimeText(probeRechargeSeconds(PROBE_LUCKY_HOURS, $probe['levels'])).'</b> or less'];
      $pUp = probeUpgradesReady($connect) ? probeUpgradeRows($connect, $managerId) : null;
?>
<div class="consolePanel compactPanel probePanel" id="probeLauncher">
  <h2>Probe Launcher</h2>
  <p class="taskDescr">Launch a probe into space to scan for resources and gather intel. Scanned spaces can hold space rocks worth credits, and every scan gives intel shards.</p>

  <?php if ($pUp) {
    $sk = $pUp['skill']; $rows = $pUp['rows'];
    $pct = $sk['need'] > 0 ? round(100 * $sk['exp'] / $sk['need']) : 0;
    $groups = [['All probes', ['recharge', 'range']], ['Direction masters', ['master4', 'master2', 'master5', 'master1', 'center', 'master3']]];
  ?>
  <div class="probeSkill">
    <span class="probeLvl">Probe level <b><?= $sk['level'] ?></b></span>
    <span class="probeXp"><span class="probeXpBar"><i style="width:<?= $pct ?>%"></i></span><span class="probeXpText"><b><?= $sk['exp'] ?></b> / <?= $sk['need'] ?> XP</span></span>
    <span class="probeNextLv"><b><?= $sk['need'] - $sk['exp'] ?></b> XP to level <b><?= $sk['level'] + 1 ?></b> &middot; <b>+1</b> point</span>
  </div>
  <?php } ?>
  <h3>Probe</h3>
  <div class="cList probeList">
    <div class="cRow probeRow">
      <span class="cMain"><b>Basic probe</b><span class="cSub">Free &middot; scans <?= $pBasicRange ?> space<?= $pBasicRange > 1 ? 's' : '' ?></span></span>
      <span class="probeState <?= $probe['basic']['ready'] ? 'ready' : '' ?>"><?= $probe['basic']['ready'] ? 'Ready' : 'Recharging &middot; '.probeTimeText($probe['basic']['next']) ?></span>
      <button type="button" class="button1 small probeGo" data-type="1" data-range="<?= $pBasicRange ?>" data-recharge="<?= htmlspecialchars($pRecharge[1]) ?>" data-ready="<?= $probe['basic']['ready'] ? 1 : 0 ?>">Launch</button>
    </div>

    <div class="cRow probeRow">
      <span class="cMain"><b>Sponsored probe</b>
        <select id="probeSponsorSel" class="probeSel" <?= count($probe['sponsors']) == 0 ? 'disabled' : '' ?>>
          <option value="0" data-ready="0" data-state="<?= count($probe['sponsors']) == 0 ? 'Needs a Tier 2 choice' : 'Choose a sponsor' ?>"><?= count($probe['sponsors']) == 0 ? 'No Tier 2 choice yet' : 'Choose a sponsor&hellip;' ?></option>
          <?php foreach ($probe['sponsors'] as $sp) { ?>
            <option value="<?= $sp['id'] ?>" data-range="<?= (int)$sp['range'] ?>" data-recharge="<?= htmlspecialchars($pRecharge[2]) ?>" data-ready="<?= $sp['ready'] ? 1 : 0 ?>" data-state="<?= $sp['ready'] ? 'Ready' : 'Recharging &middot; '.probeTimeText($sp['next']) ?>"><?= htmlspecialchars($sp['name']) ?> (Tier <?= $sp['tier'] ?>) &middot; scans <?= $sp['range'] ?> spaces</option>
          <?php } ?>
        </select>
      </span>
      <span class="probeState" id="probeSponsorState"><?= count($probe['sponsors']) == 0 ? 'Needs a Tier 2 choice' : 'Choose a sponsor' ?></span>
      <button type="button" class="button1 small probeGo" data-type="2" data-range="0" data-recharge="" data-sponsor="0" data-ready="0">Launch</button>
    </div>

    <div class="cRow probeRow">
      <span class="cMain"><b>Lucky probe</b><span class="cSub">Scans <?= $pBasicRange ?> space<?= $pBasicRange > 1 ? 's' : '' ?> &middot; roll the dice for a boost</span></span>
      <span class="probeState <?= $probe['lucky']['ready'] ? 'ready' : '' ?>"><?= $probe['lucky']['ready'] ? 'Ready' : 'Recharging &middot; '.probeTimeText($probe['lucky']['next']) ?></span>
      <button type="button" class="button1 small probeGo" data-type="3" data-range="<?= $pBasicRange ?>" data-recharge="<?= htmlspecialchars($pRecharge[3]) ?>" data-ready="<?= $probe['lucky']['ready'] ? 1 : 0 ?>">Launch</button>
    </div>
  </div>

  <?php if ($pUp) { ?>
  <div class="probeUpCard rlCard" id="probeUpCard">
    <button type="button" class="rlCardHead" aria-expanded="false" aria-controls="probeUpBody">
      <span class="rlHeadText"><span class="rlName"><b>Upgrades</b></span></span>
      <span class="probePts <?= $sk['points'] > 0 ? 'has' : '' ?>"><b><?= $sk['points'] ?></b> point<?= $sk['points'] == 1 ? '' : 's' ?></span>
      <span class="rlChevron" aria-hidden="true"></span>
    </button>
    <div class="rlCardBody" id="probeUpBody" style="display: none;">
  <?php
    $ico = [
      'recharge' => '<path d="M12 4a8 8 0 1 0 8 8M12 8v4l3 2M17 3v4h4" />',
      'range' => '<path d="M4 12h16M4 12l3-3M4 12l3 3M20 12l-3-3M20 12l-3 3M12 4v16" />',
      'master' => '<path d="M12 3l2.4 5 5.6.8-4 3.9 1 5.5-5-2.7-5 2.7 1-5.5-4-3.9 5.6-.8z" />',
    ];
    $arrow = [1 => 'M20 12H5M11 6l-6 6 6 6', 2 => 'M12 20V5M6 11l6-6 6 6', 3 => 'M4 12h15M13 6l6 6-6 6', 4 => 'M18 18L6 6M6 14V6h8', 5 => 'M6 18L18 6M10 6h8v8'];
    $lock = '<path d="M7 11V8a5 5 0 0 1 10 0v3M6 11h12v9H6z" />';
  ?>
  <?php foreach ($groups as $g) { ?>
  <h4 class="probeGroup"><?= $g[0] ?></h4>
  <div class="upGrid">
    <?php foreach ($g[1] as $key) {
      if ($key == 'center') { echo '<span class="upCenter" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3.2" /><circle cx="12" cy="12" r="8" /></svg><i>Launcher</i></span>'; continue; }
      $u = $rows[$key]; $maxed = $u['level'] >= $u['max'];
      $isMaster = isset($u['dir']);
      $unit = ($key == 'recharge') ? '%' : '';
      $step = ($key == 'recharge') ? PROBE_RECHARGE_STEP : 1;
      $shown = $maxed ? $u['level'] * $step : ($u['level'] + 1) * $step;
      $big = ($key == 'recharge' ? '&minus;' : '+').$shown.$unit;
      $now = $u['level'] > 0 ? ($key == 'recharge' ? '&minus;' : '+').($u['level'] * $step).$unit : 'none yet';
      $note = $u['locked'];
      if ($note === '' && !$maxed && !$u['canBuy']) { $note = 'Needs <b>'.$u['cost'].'</b> point'.($u['cost'] > 1 ? 's' : '').', you have <b>'.$sk['points'].'</b>'; }
      else if ($note === '' && $isMaster && !$maxed) { $note = 'Scanned <b>'.$u['scans'].'</b> / '.$u['need']; }
      $svg = $u['locked'] !== '' && !isset($u['need']) ? $lock : ($isMaster ? '<path d="'.$arrow[$u['dir']].'" />' : $ico[$key]);
    ?>
    <button type="button" class="upTile<?= $u['locked'] !== '' ? ' locked' : '' ?><?= $u['canBuy'] ? ' can' : '' ?><?= $maxed ? ' maxed' : '' ?>" data-up="<?= $key ?>"
            data-name="<?= htmlspecialchars($u['name']) ?>" data-descr="<?= htmlspecialchars($u['descr']) ?>" data-level="<?= $u['level'] ?>" data-max="<?= $u['max'] ?>" data-cost="<?= $u['cost'] ?>"
            data-can="<?= $u['canBuy'] ? 1 : 0 ?>" data-note="<?= htmlspecialchars($note) ?>" data-next="<?= htmlspecialchars($big) ?>" data-now="<?= htmlspecialchars($now) ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><?= $svg ?></svg>
      <span class="upTag"><?= $maxed ? 'now' : 'next' ?></span>
      <span class="upBig"><?= $big ?></span>
      <span class="upName"><?= str_replace(' master', '', $u['name']) ?></span>
      <span class="upLvl"><?= $maxed ? 'MAX' : 'Lv '.$u['level'].'/'.$u['max'] ?></span>
    </button>
    <?php } ?>
  </div>
  <?php } ?>
  <div class="upDetail" id="probeUpDetail"><span class="upHint">Tap an upgrade to see what it does.<br>Every scanned space gives <b>1</b> XP. Each level from level <b>2</b> gives <b>1</b> upgrade point. Probe range is capped at <b><?= PROBE_MAX_TOTAL ?></b> spaces.</span></div>
    </div>
  </div>
  <?php } ?>

</div>

<div id="probeWin" class="probeOverlay">
  <div class="probeWindow consolePanel">
    <h2>Probe scan</h2>
    <div class="probeSub" id="probeSub"></div>
    <div class="probeDiceBox hidden" id="probeDiceBox"><?= diceRoller('probeDie', '', false) ?></div>
    <div class="probeGrid" id="probeGrid"></div>
    <div class="probeLine" id="probeLine">Launching&hellip;</div>
    <div class="probeRewards" id="probeRewards"></div>
    <div class="probeActions"><button type="button" class="button1 small hidden" id="probeCancel">Cancel</button><button type="button" class="button1 small hidden" id="probeLaunch" disabled>Launch</button><button type="button" class="button1 hidden" id="probeConfirm">Confirm</button></div>
  </div>
</div>

<script>
(function() {
  var dir = 0, busy = false, pending = null;
  var ARROWS = {1: 'M20 12H5M11 6l-6 6 6 6', 2: 'M12 20V5M6 11l6-6 6 6', 3: 'M4 12h15M13 6l6 6-6 6', 4: 'M18 18L6 6M6 14V6h8', 5: 'M6 18L18 6M10 6h8v8'};
  var PB = <?= json_encode($pUp ? ['all' => $probe['bonus']['all'], 'dir' => $probe['bonus']['dir'], 'cap' => PROBE_MAX_TOTAL, 'open' => array_values(array_filter(array_keys(PROBE_DIRS), function($d) use ($probe) { return probeDirUnlocked($probe['levels'], $d); }))] : ['all' => 0, 'dir' => [], 'cap' => PROBE_MAX_TOTAL, 'open' => [1, 2, 3]]) ?>;
  var ROCK = '<svg viewBox="0 0 24 24"><path d="M4 16l2-7 5-4 6 2 3 6-3 5-8 1z" fill="#c9a36a" stroke="#6a4a1f" stroke-width="1.4" stroke-linejoin="round"/><path d="M9 9l3 3 5-2M12 12l-1 6" fill="none" stroke="#6a4a1f" stroke-width="1.2"/></svg>';

  var ANOMALY = '<svg viewBox="0 0 24 24"><path d="M12 3a9 9 0 1 0 9 9M12 7a5 5 0 1 0 5 5M12 11a1 1 0 1 0 1 1" fill="none" stroke="#c792ff" stroke-width="1.8" stroke-linecap="round"/></svg>';

  function sleep(ms) { return new Promise(function(r) { setTimeout(r, ms); }); }
  function refresh() {
    $('.probeGo').each(function() {
      var off = this.dataset.ready !== '1' || (this.dataset.type === '2' && this.dataset.sponsor === '0');
      $(this).prop('disabled', off).toggleClass('disabled', off);
    });
  }

  $('#probeSponsorSel').on('change', function() {
    var o = this.options[this.selectedIndex], b = $(this).closest('.probeRow').find('.probeGo')[0];
    b.dataset.sponsor = this.value; b.dataset.recharge = o.dataset.recharge || ''; b.dataset.ready = o.dataset.ready; b.dataset.range = o.dataset.range || 0;
    $('#probeSponsorState').html(o.dataset.state).toggleClass('ready', o.dataset.ready === '1');
    refresh();
  });
  refresh();

  function buildGrid(r) {
    var n = r.size, html = '';
    for (var y = 0; y < n; y++) {
      for (var x = 0; x < n; x++) {
        var c = (x === r.center && y === r.center);
        html += '<div class="pCell' + (c ? ' pCenter' : '') + '" data-x="' + x + '" data-y="' + y + '">'
              + (c ? '<svg viewBox="0 0 24 24"><path d="' + ARROWS[r.dir] + '" fill="none" stroke="#c9d6d9" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>' : '') + '</div>';
      }
    }
    $('#probeGrid').css('grid-template-columns', 'repeat(' + n + ', 1fr)').html(html);
  }

  var DIR_VEC = {1: [-1, 0], 2: [0, -1], 3: [1, 0], 4: [-1, -1], 5: [1, -1]}, DIR_NAME = {1: 'left', 2: 'up', 3: 'right', 4: 'up-left', 5: 'up-right'};
  function sp(n) { return '<b class="probeNum">' + n + '</b> space' + (n > 1 ? 's' : ''); }
  function fmtTime(sec) { var h = Math.floor(sec / 3600), m = Math.ceil((sec % 3600) / 60); if (m === 60) { h++; m = 0; } return (h > 0 ? h + 'h ' : '') + (h > 0 && m < 10 ? '0' : '') + m + 'm'; }
  // spaces a probe scans in a direction: its own range (tier and Range upgrade included) plus the direction master, capped
  function reach(g, d) { return Math.min(PB.cap, g.range + (PB.dir[d] || 0)); }
  function probeName(g) { return g.type == 3 ? 'Lucky probe' : g.type == 2 ? 'Sponsored probe' : 'Basic probe'; }

  // Step 1 of a launch: the popup shows the grid and the player picks the direction on it (left / up / right of the launcher, and the unlocked diagonals)
  function chooseDirection(g) {
    dir = 0; pending = g;
    var maxR = 1;
    PB.open.forEach(function(d) { maxR = Math.max(maxR, reach(g, d)); });
    var n = 2 * Math.max(2, maxR) + 1, mid = Math.floor(n / 2), html = '';
    for (var y = 0; y < n; y++) {
      for (var x = 0; x < n; x++) {
        var d = 0;
        PB.open.forEach(function(k) { if (x === mid + DIR_VEC[k][0] && y === mid + DIR_VEC[k][1]) { d = k; } });
        if (d) {
          html += '<button type="button" class="pCell pDirBtn" data-dir="' + d + '" data-x="' + x + '" data-y="' + y + '" title="' + DIR_NAME[d] + '"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="' + ARROWS[d] + '" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
        } else {
          html += '<div class="pCell' + (x === mid && y === mid ? ' pCenter' : '') + '" data-x="' + x + '" data-y="' + y + '"></div>';
        }
      }
    }
    $('#probeRewards').empty();
    $('#probeConfirm').addClass('hidden');
    $('#probeGrid').css('grid-template-columns', 'repeat(' + n + ', 1fr)').html(html).data('mid', mid);
    $('#probeSub').html('<b>' + probeName(g) + '</b>' + (g.recharge ? '<span class="probeRech">Recharge ' + g.recharge + '</span>' : ''));
    $('#probeLine').html('Choose the direction of the scan.');
    $('#probeCancel, #probeLaunch').removeClass('hidden');
    $('#probeLaunch').prop('disabled', true);
    $('#probeWin').addClass('open');
  }

  $('#probeGrid').on('click', '.pDirBtn', function() {
    if (busy && !pending) { return; }
    dir = Number(this.dataset.dir);
    var mid = $('#probeGrid').data('mid'), v = DIR_VEC[dir], len = reach(pending, dir), m = PB.dir[dir] || 0;
    $('.pDirBtn').removeClass('picked');
    $(this).addClass('picked');
    $('.pCell').removeClass('pPath');
    for (var i = 1; i <= len; i++) { $('.pCell[data-x="' + (mid + v[0] * i) + '"][data-y="' + (mid + v[1] * i) + '"]').addClass('pPath'); }
    var base = pending.range - PB.all, parts = [];
    if (pending.type == 2) { parts.push('Sponsor ' + base); } else { parts.push('Probe ' + base); }
    if (PB.all > 0) { parts.push('Range +' + PB.all); }
    if (m > 0) { parts.push(DIR_NAME[dir].charAt(0).toUpperCase() + DIR_NAME[dir].slice(1) + ' master +' + m); }
    $('#probeLine').html('Scanning ' + sp(len) + ' <b>' + DIR_NAME[dir] + '</b>' + (pending.type == 3 ? '<br><span class="probeBreak">The dice may add spaces</span>' : '') + (parts.length > 1 ? '<br><span class="probeBreak">' + parts.join(' · ') + '</span>' : ''));
    $('#probeLaunch').prop('disabled', false);
  });
  $('#probeCancel').click(function() { if (busy) { return; } $('#probeWin').removeClass('open'); pending = null; });

  async function play(r) {
    $('#probeCancel, #probeLaunch').addClass('hidden');
    $('#probeRewards').empty();
    $('#probeConfirm').addClass('hidden');
    $('#probeGrid').empty();
    $('#probeSub').html('<b>' + (r.type == 3 ? 'Lucky probe' : r.sponsor ? 'Sponsored by ' + r.sponsor : 'Basic probe') + '</b>' + (r.type == 3 ? '' : '<span class="probeRech">Scans ' + sp(r.range) + '</span>'));
    $('#probeWin').addClass('open');

    if (r.type == 3) {
      // the die was rolled by the server: this only shows it, then the boost opens the grid
      $('#probeDiceBox').removeClass('hidden');
      $('#probeLine').text('Rolling the dice…');
      await sleep(500);
      await new Promise(function(done) { UgsDice.roll('probeDie', r.dice, done); });
      var parts = [];
      if (r.bonus > 0) { parts.push('+' + r.bonus + ' space' + (r.bonus > 1 ? 's' : '')); }
      if (r.saved != 0) { parts.push('recharge ' + (r.saved > 0 ? '−' : '+') + Math.abs(r.saved) + 'h'); }
      var boost = parts.length ? parts.join(' · ') : 'no boost this time';
      var badge = r.dice == 6 ? ' <span class="probeBadge lucky">Lucky!</span>' : r.dice == 1 ? ' <span class="probeBadge unlucky">Unlucky</span>' : '';
      $('#probeLine').html('Rolled <b class="probeGold">' + r.dice + '</b>' + badge + '<br>' + boost);
      await sleep(2000);
      $('#probeDiceBox').addClass('hidden');
      $('#probeSub').html('<b>Lucky probe</b><span class="probeRech">Scans ' + sp(r.range) + '</span>');
    }

    buildGrid(r);
    await sleep(500);
    for (var i = 0; i < r.spaces.length; i++) {
      var s = r.spaces[i], cell = document.querySelector('.pCell[data-x="' + s.x + '"][data-y="' + s.y + '"]');
      $('#probeLine').html('Scanning space <b class="probeNum">' + (i + 1) + '</b> of <b class="probeNum">' + r.spaces.length + '</b>…');
      cell.classList.add('pScan');
      await sleep(3000);
      cell.classList.remove('pScan');
      if (s.credits > 0 || s.anomaly) {
        var found = [];
        cell.classList.add(s.credits > 0 ? 'pRock' : 'pAnomaly');
        if (s.anomaly) { cell.classList.add('pAnomaly'); }
        cell.innerHTML = (s.credits > 0 ? ROCK + '<b>+' + s.credits + '</b>' : '') + (s.anomaly ? ANOMALY : '');
        if (s.credits > 0) { found.push('Space rock found! <b class="probeGold">+' + s.credits + ' credits</b>'); }
        if (s.anomaly) { found.push('Spatial anomaly detected!'); }
        $('#probeLine').html(found.join('<br>'));
      } else {
        cell.classList.add('pEmpty');
        cell.innerHTML = r.size > 7 ? '' : '<span>empty</span>';
        $('#probeLine').text('Nothing here but empty space.');
      }
      await sleep(900);
    }

    $('#probeLine').text('Scan complete');
    $('#probeRewards').html('<h3>Rewards</h3>'
      + '<div class="probeRewardRow"><span>Credits</span><b class="probeGold">+' + r.credits + '</b></div>'
      + '<div class="probeRewardRow"><span>' + (r.type == 3 ? 'Next lucky probe' : r.type == 2 ? 'Sponsor recharges' : 'Next basic probe') + '</span><b>' + 'in ' + fmtTime(r.rechargeSeconds) + '</b></div>'
      + '<div class="probeRewardRow"><span>Deep Space Intel</span><b class="probeIntel">+' + r.intel + ' shard' + (r.intel > 1 ? 's' : '') + '</b></div>'
      + (r.xp ? '<div class="probeRewardRow"><span>Probe XP</span><b class="probeXpGain">+' + r.xp + '</b></div>' : '')
      + (r.levelUp ? '<div class="probeRewardRow"><span>Probe level <b class="probeNum">' + r.skillLevel + '</b></span><b class="probeLvlUp">Upgrade point!</b></div>' : '')
      + (r.anomalies > 0 ? '<div class="probeRewardRow"><span>Spatial Anomaly</span><b class="probeIntel">+' + r.anomalies + ' shard' + (r.anomalies > 1 ? 's' : '') + '</b></div>' : ''));
    $('#probeConfirm').removeClass('hidden');
  }

  $('.probeGo').click(function() {
    if (busy || this.dataset.ready !== '1') { return; }
    chooseDirection({type: Number(this.dataset.type), range: Number(this.dataset.range) || 1, sponsor: this.dataset.sponsor || 0, recharge: this.dataset.recharge || ''});
  });

  $('#probeLaunch').click(async function() {
    if (busy || !dir || !pending) { return; }
    busy = true;
    var fd = new FormData();
    fd.append('probeAction', 'launch');
    fd.append('probeType', pending.type);
    fd.append('direction', dir);
    fd.append('sponsorId', pending.sponsor || 0);
    try {
      var res = await (await fetch('', {method: 'POST', body: fd, credentials: 'same-origin'})).json();
      if (!res.ok) { alert(res.error || 'The launch failed.'); busy = false; return; }
      await play(res.result);
    } catch (e) { alert('Connection problem, reload the page.'); busy = false; }
  });

  function upCard(open, instant) {
    var $c = $('#probeUpCard'), $b = $('#probeUpBody');
    $c.toggleClass('open', open).children('.rlCardHead').attr('aria-expanded', open);
    if (instant) { $b.toggle(open); } else { $b.stop(true, true)[open ? 'slideDown' : 'slideUp'](220); }
  }
  $('#probeUpCard > .rlCardHead').click(function() { var o = !$('#probeUpCard').hasClass('open'); sessionStorage.setItem('probeUpOpen', o ? '1' : '0'); upCard(o); });
  if (sessionStorage.getItem('probeUpOpen') === '1') { upCard(true, true); }
  var upSel = null;
  $('.upTile').click(function() {
    var d = this.dataset, maxed = Number(d.level) >= Number(d.max);
    upSel = d.up;
    $('.upTile').removeClass('sel'); $(this).addClass('sel');
    $(this).closest('.upGrid').after($('#probeUpDetail'));
    $('#probeUpDetail').html('<div class="upHead"><b>' + d.name + '</b><span>Level <b>' + d.level + '</b> / ' + d.max + '</span></div>'
      + '<p>' + d.descr + '</p><p class="upNow">Now <b>' + d.now + '</b>' + (maxed ? '' : ' &rarr; next <b>' + d.next + '</b>') + '</p>' + (d.note ? '<p class="upNote">' + d.note + '</p>' : '')
      + (maxed ? '<span class="probeMax">Max level</span>' : '<button type="button" class="button1 small probeBuy" ' + (d.can === '1' ? '' : 'disabled') + '>Upgrade &middot; ' + d.cost + ' pt' + (d.cost > 1 ? 's' : '') + '</button>'));
  });
  $('#probeUpDetail').on('click', '.probeBuy', async function() {
    if (this.disabled || !upSel) { return; }
    var fd = new FormData(); fd.append('probeAction', 'buy'); fd.append('upgrade', upSel);
    this.disabled = true;
    try {
      var res = await (await fetch('', {method: 'POST', body: fd, credentials: 'same-origin'})).json();
      if (!res.ok) { alert(res.error || 'The upgrade failed.'); this.disabled = false; return; }
      sessionStorage.setItem('probeUp', upSel); sessionStorage.setItem('probeUpOpen', '1');
      location.href = location.pathname + location.search + '#probeLauncher'; location.reload();
    } catch (e) { alert('Connection problem, reload the page.'); this.disabled = false; }
  });
  $('.upTile').on('click', function() {   // the detail opens under the tapped group: keep it in view
    var el = document.getElementById('probeUpDetail'), r = el.getBoundingClientRect();
    if (r.bottom > window.innerHeight - 10) { window.scrollBy({top: r.bottom - window.innerHeight + 20, behavior: 'smooth'}); }
  });
  (function() { var k = sessionStorage.getItem('probeUp'); sessionStorage.removeItem('probeUp'); if (k) { $('.upTile[data-up="' + k + '"]').click(); } })();

  // the rewards are already saved: confirming closes the window and refreshes the recharge times and credits
  $('#probeConfirm').click(function() { location.href = location.pathname + location.search + '#probeLauncher'; location.reload(); });
})();
</script>
<?php
    }

    } //admin


    /* Drawer (Summon + Loot boxes) now comes from module/header.php -> module/drawer.php */











  $getShardList = "SELECT sjm.gShardJctManager_ID, sjm.galaxyShardType_ID, sjm.galaxyShard_ID, sjm.Qty, gc.cardName, gc.tierLevel,
                          hjm.heroLevel, hjm.exp, hjm.starLevel, hjm.tierLevel as currentTier, hjm.basePower, 
                          hjm.health, hjm.armor, hjm.damage, gh.movement, gh.m_hits, gh.r_hits, hjm.alertMsg
          FROM gshardjctmanager sjm
          LEFT JOIN galaxycard gc ON gc.galaxycard_ID = sjm.galaxyshard_ID
          LEFT JOIN gherojctmanager hjm ON hjm.galaxycard_ID = sjm.galaxyshard_ID AND hjm.spiritmanager_ID = sjm.SpiritManager_ID
          LEFT JOIN ghero gh ON gh.galaxycard_ID = hjm.galaxycard_ID

          WHERE sjm.SpiritManager_ID = $managerId
          ORDER BY hjm.tierLevel DESC, hjm.starLevel DESC, sjm.Qty DESC, sjm.galaxyShard_ID
          ";

  $resultShardList = mysqli_query($connect, $getShardList);

  $resultShardListArena = mysqli_query($connect, $getShardList);
        
 ?>


  






<!-- Codex: moved to codex.php -->



<?php if ($resultShardList && $resultShardList->num_rows > 0){ ?>
<div class="consolePanel profilePanel">
<h2>My Characters</h2>

<div class="container cardList shardList">
  <?php 
    while($row = mysqli_fetch_array($resultShardList)){
      
      if (isset($row['heroLevel'])){
        $unlocked = 1;
        $btUpgradeTxt = "Upgrade!";

        if ($row['alertMsg'] == 1) {
          $classAlert = "alert";
        } else {
          $classAlert = "";
        }

        $heroLvlNextExp = $HeroLvlExpArray[$row['heroLevel']];
        $starLvlTxt = $StarLvlArray[$row['starLevel']];
        $starLvlNextShard = $StarLvlNextShardArray[$row['starLevel']];
      }else{
        $unlocked = 0;
        $btUpgradeTxt = "Unlock!";
        $classAlert = "";

        $heroLvlNextExp = $HeroLvlExpArray[1];
        $starLvlTxt = "";
        $starLvlNextShard = $TierUnlockShardArray[$row['tierLevel']];
      }

      if ($row['Qty'] >= $starLvlNextShard && $row['starLevel'] < 5){
        $upgradable = 1;
        $classText = "notif";
      }else{
        $classText = "";
        $upgradable = 0;
      }

      $rarityName = $RarityArray[$row['tierLevel']];
      

      echo ' <div class="btCardItem cardItem cardSmall cardShard tierLevel'.$row['tierLevel'].' '.$classText.'" rel="'.$row['galaxyShard_ID'].'" style="background-image: url(DATA/CARD/'.$row['galaxyShard_ID'].'_tn.jpg);">
        <div class="starLvl"><span>'.$starLvlTxt.'</span></div>
        <div class="cardName">'.$row['cardName'].'</div>
        <div class="cardPerk shardQty">'.$row['Qty'].' / '.$starLvlNextShard.'</div>
      </div>';

      echo '<div class="ctnFxdWindow '.$classAlert.'" id="ctnFxd'.$row['galaxyShard_ID'].'">
              <div class="ctnCardDetail">
                <button class="close-btn">&times;</button>

                <div class="cardImg" style="background-image: url(DATA/CARD/'.$row['galaxyShard_ID'].'.jpg);"></div>

                <div class="cardInfo tierLevel'.$row['tierLevel'].'">
                  <div class="infoBlock rarityLvl tierLevel'.$row['tierLevel'].'">'.$rarityName.'</div>';

                  if ($unlocked) {
                    echo '<div class="starLvl stars'.mb_strlen($starLvlTxt).'"><span class="rarityStar">'.$starLvlTxt.'</span></div>';
                    echo '<div class="infoBlock powerLvl" title="Power Level">P: '.heroPowerLevel($row['basePower'], $row['health'], $row['armor'], $row['damage'], $row['currentTier'], $row['starLevel'], $row['tierLevel']).'</div>';
                  }
                  if ($upgradable) {
                    echo '<button class="btUpdradeHero button1 small" rel="'.$row['galaxyShard_ID'].'">'.$btUpgradeTxt.'</button>';
                  }
                  if ($row['alertMsg'] == 1) {
                    echo '<div class="cardName alertTitle">Character<br> Unlocked!</div>';
                  }

                  echo '<div class="cardName">'.$row['cardName'].'</div>';

                  if ($row['alertMsg'] == 0) {
                    echo '<div class="shardQty"><div class="cardItem cardAvatar mini" style="background-image: url(DATA/CARD/'.$row['galaxyShard_ID'].'_tn.jpg);"></div> '.$row['Qty'].' / '.$starLvlNextShard.'</div>';
                  }

                if ($unlocked && $row['alertMsg'] == 0) {
                  $statWidth = $row['exp']/$heroLvlNextExp*100;
                  if ($statWidth > 100){ $statWidth = 100; }

                  echo '<div class="cardExp">
                    <span class="levelNb">'.$row['heroLevel'].'</span>
                    <span class="expBar">
                      <span class="expBarFill" style="width:'.$statWidth.'%"></span>
                      <span class="expBarTxt">'.$row['exp'].' / '.$heroLvlNextExp.' XP</span>
                    </span>
                  </div>

                  <div class="cardStats">
                    <div class="statHealth">HP: '.$row['health'].'</div>
                    <div class="statArmor" title="Armor"><span class="icon shield-icon">🛡</span> '.$row['armor'].'</div>
                    <div class="statDamage">DMG: '.$row['damage'].'</div>
                    <div class="statMove">MOVE: '.$row['movement'].'</div>
                    <div class="statHits" title="Melee Hits">M-Hits: '.$row['m_hits'].'</div>
                    <div class="statHits" title="Ranged Hits">R-Hits: '.$row['r_hits'].'</div>
                  </div>';
                }else if($row['alertMsg'] == 0){
                  echo '<span class="cardDescr">Find shards to unlock '.$row['cardName'].'!</span>';
                }

                if ($row['alertMsg'] == 1) {
                  echo '<br>
                        <form action="" method="post" id="formUpdateHero">
                            <input type="hidden" id="sentUpdateHero" name="sentUpdateHero" value="'.$row['galaxyShard_ID'].'">

                            <button class="btUpdradeHero button1 small">Continue</button>
                        </form>';
                }

          // /cardInfo
          echo '</div>

              </div>
            </div>';
    }


    echo '<form action="" method="post" id="formUpdradeHero">
            <input type="hidden" id="sentUpdradeHero" name="sentUpdradeHero" value="">
          </form>

    ';

    
  ?>
</div>
</div>
<?php } ?>

  
  
  <?php 

      

      //Admin request
      
      
      /*$getGalaxyjob = "SELECT Name as Title, Descr
            FROM galaxyjob
            WHERE active = 1
            ";
      $resultGalaxyjob = mysqli_query($connect, $getGalaxyjob);
	
      echo '<table>';
      while($row = mysqli_fetch_array($resultGalaxyjob)){
        echo '<tr>
            <td>'.$row['Title'].'</td>
            <td>'.$row['Descr'].'<br>';
        echo '</tr>';
      }
      echo '</table><br><br>';*/
      
    } //isset($_SESSION["ManagerId"]
  ?>
  
  <?php
    /* Origins ------------------------------------------------------------------
       Origins (Parent_ID = 0) with their backgrounds, read from galaxyorigin like the story page does.
       The player's own choice is highlighted. */
    $origins = [];
    $backgrounds = [];

    $resultOrigins = mysqli_query($connect, "SELECT galaxyorigin_ID, Parent_ID, Name, Descr
        FROM galaxyorigin
        WHERE Active = 1
        ORDER BY galaxyorigin_ID");

    while ($rowOrigin = mysqli_fetch_array($resultOrigins)) {
      if ($rowOrigin['Parent_ID'] == 0) {
        $origins[$rowOrigin['galaxyorigin_ID']] = $rowOrigin;
      } else {
        $backgrounds[$rowOrigin['Parent_ID']][] = $rowOrigin;
      }
    }

    // the player's background, and the origin it belongs to
    $myBackgroundId = 0;
    $myOriginId = 0;

    if ( isset($_SESSION["ManagerId"]) ) {
      $resultMyOrigin = mysqli_query($connect, "SELECT galaxyOrigin_ID FROM spiritmanager WHERE SpiritManager_ID = ".(int)$_SESSION["ManagerId"]);
      $rowMyOrigin = mysqli_fetch_array($resultMyOrigin);
      $myBackgroundId = (int)($rowMyOrigin['galaxyOrigin_ID'] ?? 0);

      foreach ($backgrounds as $parentId => $list) {
        foreach ($list as $background) {
          if ($background['galaxyorigin_ID'] == $myBackgroundId) { $myOriginId = $parentId; }
        }
      }
    }

    $openOriginId = $myOriginId ?: key($origins); // open the player's origin, else the first one
    $esc = function($text) { return htmlspecialchars((string)$text); };
  ?>

  <h2>Origins</h2>

  <div class="originBrowser">
    <div class="originTabs">
      <?php foreach ($origins as $originId => $origin) { ?>
        <button type="button" class="originTab <?= ($originId == $openOriginId) ? 'active' : ''; ?>" data-origin="<?= $originId; ?>">
          <?= $esc($origin['Name']); ?>
          <?php if ($originId == $myOriginId) { ?><span class="originYou">You</span><?php } ?>
        </button>
      <?php } ?>
    </div>

    <?php foreach ($origins as $originId => $origin) { ?>
      <div class="originPanel <?= ($originId == $openOriginId) ? 'active' : ''; ?>" id="originPanel<?= $originId; ?>">
        <p class="originDescr"><?= $esc($origin['Descr']); ?></p>

        <div class="backgroundList">
          <?php foreach ($backgrounds[$originId] ?? [] as $background) { ?>
            <div class="backgroundCard <?= ($background['galaxyorigin_ID'] == $myBackgroundId) ? 'mine' : ''; ?>">
              <h4><?= $esc($background['Name']); ?></h4>
              <p><?= $esc($background['Descr']); ?></p>
            </div>
          <?php } ?>
        </div>
      </div>
    <?php } ?>
  </div>

  <script>
    // Origin tabs: show the clicked origin's panel
    document.querySelectorAll(".originTab").forEach(function(tab){
      tab.addEventListener("click", function(){
        document.querySelectorAll(".originTab, .originPanel").forEach(function(el){ el.classList.remove("active"); });
        tab.classList.add("active");
        document.getElementById("originPanel" + tab.dataset.origin).classList.add("active");
      });
    });
  </script>
  
<script type="text/javascript">

  $(".flip-card").click(function() {
    var card = $(this);

    if (!card.hasClass("revealed")) {
      card.addClass("revealed");
    }
    
  });


  /* Card Detail */
  $(".btCardItem").click(function() {
    var itemId = $(this).attr('rel');

    $("#ctnFxd" + itemId).show();
  });

  $(".close-btn").click(function() {
    $(".ctnFxdWindow").hide();
  });

  $(".btUpdradeHero").click(function() {
    var itemId = $(this).attr('rel');

    $("#sentUpdradeHero").val(itemId);
    $("#formUpdradeHero").submit();
  });


</script>


</body>
</html> 
