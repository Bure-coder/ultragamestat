<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php'); 
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }


// Super Admin Insert /////////
// Each form redirects to its own anchor so the page stays on the form that was just used
if ( isSuperAdmin() && isset($_POST["sentAddPlayer"]) ){
  $addPlayer = mysqli_real_escape_string($connect, trim($_POST["addPlayer"]));
  $addUuid = bin2hex(random_bytes(8));

  if ( $addPlayer !== '' ){
    mysqli_query($connect, "INSERT INTO spiritmanager (`ManagerName`, `uuid`) VALUES ('$addPlayer', '$addUuid')");
    $_SESSION["toast"] = "Player added.";
  }

  header("Location: ".$indexPage."#contentTools");
  exit;
}



// Set Main Card /////////
if ( isset($_POST["sentMainCard"]) ){
  $managerId = $_SESSION["ManagerId"];
  $mainCardId = $_POST["mainCard"];
  
  $queryUpdateUser = "UPDATE spiritmanager 
                      SET DateUpdated = now() 
                          ,galaxycard_ID = $mainCardId
                      WHERE SpiritManager_ID = $managerId;";
  $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

  $_SESSION["MainCardId"] = $_POST["mainCard"];
  
  header("Location: ".$indexPage);
}



// Sent Survey - ClanFeud /////////
if ( isset($_POST["sentSurvey"]) ){
  $surveyId = $_POST["sentSurvey"];
  $surveyAnswer = $_POST["surveyAnswer"];
  $managerId = $_SESSION["ManagerId"];
  
  $getSurveyInfo = "SELECT s.survey_ID, s.surveyCat_ID, s.surveyType_ID, s.tierLevel
				FROM survey s
				WHERE s.survey_ID = '$surveyId'
				";
  $resultSurveyInfo = mysqli_query($connect, $getSurveyInfo);
  $rowSurveyInfo = mysqli_fetch_array($resultSurveyInfo);

  $queryAddSurveyAnswer = "INSERT INTO surveyanswer (`survey_ID`, `spiritmanager_ID`, `textAnswer`) 
          VALUES ('$surveyId', '$managerId', '$surveyAnswer');";
  $resultAddSurveyAnswer = mysqli_query($connect, $queryAddSurveyAnswer);
  
  
  //Add exp / token
  $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbToken
				FROM spiritmanager sm
				WHERE sm.SpiritManager_ID = '$managerId'
				";
  $resultUserExp = mysqli_query($connect, $getUserExp);
  $rowUserExp = mysqli_fetch_array($resultUserExp);

  $newExp = $rowUserExp["nbExp"]+1;
  $newToken = $rowUserExp["nbToken"];
  

  $queryUpdateUser = "UPDATE spiritmanager 
  					  SET DateUpdated = now() 
                          ,nbExp = $newExp
                          ,nbToken = $newToken
                      WHERE SpiritManager_ID = $managerId;";
  $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

  header("Location: ".$indexPage);
}


// Sent Admin Survey - Request processing /////////
if ( isset($_POST["sentAdminSurvey"]) ){
  $surveyAnswerId = $_POST["sentAdminSurvey"];
  $managerId = $_SESSION["ManagerId"];
  $tokenNb = 1;
  $supportNb = 1;


  $getSupportCheck = "SELECT galaxySurveySupport_ID, SpiritManager_ID, surveyanswer_ID, tokenNb, supportNb
    FROM galaxysurveysupport
    WHERE SpiritManager_ID = $managerId AND surveyanswer_ID = $surveyAnswerId";
  $resultSupportCheck = mysqli_query($connect, $getSupportCheck);
  $rowSupportCheck = mysqli_fetch_array($resultSupportCheck);
  

  if ( isset($rowSupportCheck["galaxySurveySupport_ID"]) == 0 ){

    $queryAddSurveySupport = "INSERT INTO galaxysurveysupport (`surveyanswer_ID`, `spiritmanager_ID`, `tokenNb`, `supportNb`) 
          VALUES ('$surveyAnswerId', '$managerId', '$tokenNb', '$supportNb');";
    $resultAddSurveySupport = mysqli_query($connect, $queryAddSurveySupport);

  }else{
    $NbToken = $rowSupportCheck['tokenNb']+1;
    $NbSupport = $rowSupportCheck['supportNb']+1;

    $queryUpdateSupport = "UPDATE galaxysurveysupport SET tokenNb = $NbToken, supportNb = $NbSupport, DateEdit = NOW()
                        WHERE surveyanswer_ID = $surveyAnswerId AND SpiritManager_ID = $managerId;";
    $resultUpdateSupport = mysqli_query($connect, $queryUpdateSupport);

  }

  
  //Add exp / token
  $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbToken
        FROM spiritmanager sm
        WHERE sm.SpiritManager_ID = '$managerId'
        ";
  $resultUserExp = mysqli_query($connect, $getUserExp);
  $rowUserExp = mysqli_fetch_array($resultUserExp);

  $newExp = $rowUserExp["nbExp"]+1;
  $newToken = $rowUserExp["nbToken"]-1;
  

  $queryUpdateUser = "UPDATE spiritmanager 
              SET DateUpdated = now() 
                          ,nbExp = $newExp
                          ,nbToken = $newToken
                      WHERE SpiritManager_ID = $managerId;";
  $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

  header("Location: ".$indexPage);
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
      <div><span>Energy</span><b><?= (int)$rowPlayerInfo["nbEnergy"]; ?> / 100</b></div>
      <div><span>Tokens</span><b><?= (int)$rowPlayerInfo["nbToken"]; ?></b></div>
      <div><span>Total XP</span><b><?= number_format((int)$rowPlayerInfo["nbExp"]); ?> XP</b></div>
    </div>

    <h3>Main character</h3>
    <form action="" method="post" class="formStyle avatarForm">
      <input type="hidden" name="sentMainCard" value="1">
      <select name="mainCard" id="mainCard" required>
        <option value="">- Characters -</option>
        <?php 
          // characters the player owns shards for (same list the old "Select your main character" menu used)
          $getMainCardList = "SELECT sjm.galaxyShard_ID, gc.cardName
            FROM gshardjctmanager sjm
            LEFT JOIN galaxycard gc ON gc.galaxycard_ID = sjm.galaxyshard_ID
            WHERE sjm.SpiritManager_ID = ".(int)$_SESSION["ManagerId"]."
            ORDER BY gc.cardName";
          $resultMainCardList = mysqli_query($connect, $getMainCardList);

          while($rowMainCard = mysqli_fetch_array($resultMainCardList)){
            $selectedTxt = ($rowMainCard['galaxyShard_ID'] == $_SESSION["MainCardId"]) ? ' selected' : '';
            echo '<option value="'.$rowMainCard['galaxyShard_ID'].'"'.$selectedTxt.'>'.$rowMainCard['cardName'].'</option>';
          }
        ?>
      </select>
      <button type="submit" class="button1 btSquare" title="Set as main character" aria-label="Set as main character">&#10003;</button>
    </form>
  </div>

  <?php 
    if ($resultTokenList->num_rows > 0) {
  ?>
  <div class="consolePanel profilePanel">
    <h2>Special Tokens</h2>
    <div class="tokenTiles">
      <?php 
        while($row = mysqli_fetch_array($resultTokenList)){
          $tokenStyle = tokenTypeStyle($row['galaxytokentype_ID']);
          $tokenFull = $row['tokenName'] ?: $tokenStyle[0];
          $tokenLabel = tokenShortName($row['galaxytokentype_ID'], $tokenFull);
          echo '<div class="tokenTile">
                  <span class="tokenCtn tRank '.$tokenStyle[1].'"><span></span></span>
                  <div class="tokenTileInfo"><span class="tokenTileName" title="'.htmlspecialchars($tokenFull).'">'.htmlspecialchars($tokenLabel).'</span><b>'.number_format((int)$row['Qty']).'</b></div>
                </div>';
        }
      ?>
    </div>
  </div>
  <?php     
    }
  ?>

  <div class="consolePanel profilePanel">
    <h2>Skills</h2>
    <div class="skillList">
      <?php 
        $skillRows = [];
        while($row = mysqli_fetch_array($resultSkillList)){ $skillRows[] = $row; }
        $skillMax = 1;
        foreach ($skillRows as $skillRow){ $skillMax = max($skillMax, (int)$skillRow['nbExp']); }

        foreach ($skillRows as $i => $skillRow){
          echo '<div class="skillRow">
                  <span class="skillRank">'.($i + 1).'</span>
                  <span class="skillName">'.htmlspecialchars($skillRow['skillName']).'</span>
                  <span class="skillBar"><span style="width: '.round(100 * (int)$skillRow['nbExp'] / $skillMax).'%"></span></span>
                  <span class="skillXp">'.number_format((int)$skillRow['nbExp']).' XP</span>
                </div>';
        }
        if (!$skillRows){ echo '<p class="taskDescr">No skill yet. Playing the game trains your skills.</p>'; }
      ?>
    </div>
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
      $arrows = [1 => ['Left',  'M20 12H5M11 6l-6 6 6 6'],
                 2 => ['Up',    'M12 20V5M6 11l6-6 6 6'],
                 3 => ['Right', 'M4 12h15M13 6l6 6-6 6']];
?>
<div class="consolePanel compactPanel probePanel" id="probeLauncher">
  <h2>Probe Launcher</h2>
  <p class="taskDescr">Launch a probe into space to scan for resources and gather intel. Scanned spaces can hold space rocks worth credits, and every scan gives intel shards.</p>

  <h3>1. Direction</h3>
  <div class="probeDirs" id="probeDirs">
    <?php foreach ($arrows as $dirId => $arrow) { ?>
      <button type="button" class="probeDir" data-dir="<?= $dirId ?>" title="<?= $arrow[0] ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?= $arrow[1] ?>" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><?= $arrow[0] ?></span>
      </button>
    <?php } ?>
  </div>

  <h3>2. Probe</h3>
  <div class="cList probeList">
    <div class="cRow probeRow">
      <span class="cMain"><b>Basic probe</b><span class="cSub">Free once a day &middot; scans 1 space</span></span>
      <span class="probeState <?= $probe['basic']['ready'] ? 'ready' : '' ?>"><?= $probe['basic']['ready'] ? 'Ready' : 'Recharges at midnight &middot; '.probeTimeText($probe['basic']['next']) ?></span>
      <button type="button" class="button1 small probeGo" data-type="1" data-ready="<?= $probe['basic']['ready'] ? 1 : 0 ?>">Launch</button>
    </div>

    <div class="cRow probeRow">
      <span class="cMain"><b>Sponsored probe</b>
        <select id="probeSponsorSel" class="probeSel" <?= count($probe['sponsors']) == 0 ? 'disabled' : '' ?>>
          <option value="0" data-ready="0" data-state="<?= count($probe['sponsors']) == 0 ? 'Needs a Tier 2 choice' : 'Choose a sponsor' ?>"><?= count($probe['sponsors']) == 0 ? 'No Tier 2 choice yet' : 'Choose a sponsor&hellip;' ?></option>
          <?php foreach ($probe['sponsors'] as $sp) { ?>
            <option value="<?= $sp['id'] ?>" data-ready="<?= $sp['ready'] ? 1 : 0 ?>" data-state="<?= $sp['ready'] ? 'Ready' : 'Recharging &middot; '.probeTimeText($sp['next']) ?>"><?= htmlspecialchars($sp['name']) ?> (Tier <?= $sp['tier'] ?>) &middot; scans <?= $sp['range'] ?> spaces</option>
          <?php } ?>
        </select>
      </span>
      <span class="probeState" id="probeSponsorState"><?= count($probe['sponsors']) == 0 ? 'Needs a Tier 2 choice' : 'Choose a sponsor' ?></span>
      <button type="button" class="button1 small probeGo" data-type="2" data-sponsor="0" data-ready="0">Launch</button>
    </div>

    <div class="cRow probeRow">
      <span class="cMain"><b>Lucky probe</b><span class="cSub">Scans 1 space &middot; roll the dice for a boost</span></span>
      <span class="probeState <?= $probe['lucky']['ready'] ? 'ready' : '' ?>"><?= $probe['lucky']['ready'] ? 'Ready' : 'Recharging &middot; '.probeTimeText($probe['lucky']['next']) ?></span>
      <button type="button" class="button1 small probeGo" data-type="3" data-ready="<?= $probe['lucky']['ready'] ? 1 : 0 ?>">Launch</button>
    </div>
  </div>

</div>

<div id="probeWin" class="probeOverlay">
  <div class="probeWindow consolePanel">
    <h2>Probe scan</h2>
    <div class="probeSub" id="probeSub"></div>
    <div class="probeDiceBox hidden" id="probeDiceBox"><?= diceRoller('probeDie', '', false) ?></div>
    <div class="probeGrid" id="probeGrid"></div>
    <div class="probeLine" id="probeLine">Launching&hellip;</div>
    <div class="probeRewards" id="probeRewards"></div>
    <div class="probeActions"><button type="button" class="button1 hidden" id="probeConfirm">Confirm</button></div>
  </div>
</div>

<script>
(function() {
  var dir = 0, busy = false;
  var ARROWS = {1: 'M20 12H5M11 6l-6 6 6 6', 2: 'M12 20V5M6 11l6-6 6 6', 3: 'M4 12h15M13 6l6 6-6 6'};
  var ROCK = '<svg viewBox="0 0 24 24"><path d="M4 16l2-7 5-4 6 2 3 6-3 5-8 1z" fill="#c9a36a" stroke="#6a4a1f" stroke-width="1.4" stroke-linejoin="round"/><path d="M9 9l3 3 5-2M12 12l-1 6" fill="none" stroke="#6a4a1f" stroke-width="1.2"/></svg>';

  var ANOMALY = '<svg viewBox="0 0 24 24"><path d="M12 3a9 9 0 1 0 9 9M12 7a5 5 0 1 0 5 5M12 11a1 1 0 1 0 1 1" fill="none" stroke="#c792ff" stroke-width="1.8" stroke-linecap="round"/></svg>';

  function sleep(ms) { return new Promise(function(r) { setTimeout(r, ms); }); }
  function refresh() {
    $('.probeGo').each(function() {
      var off = !dir || this.dataset.ready !== '1' || (this.dataset.type === '2' && this.dataset.sponsor === '0');
      $(this).prop('disabled', off).toggleClass('disabled', off);
    });
  }

  $('#probeDirs').on('click', '.probeDir', function() {
    dir = Number(this.dataset.dir);
    $('.probeDir').removeClass('picked');
    $(this).addClass('picked');
    refresh();
  });
  $('#probeSponsorSel').on('change', function() {
    var o = this.options[this.selectedIndex], b = $(this).closest('.probeRow').find('.probeGo')[0];
    b.dataset.sponsor = this.value; b.dataset.ready = o.dataset.ready;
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

  async function play(r) {
    $('#probeRewards').empty();
    $('#probeConfirm').addClass('hidden');
    $('#probeGrid').empty();
    $('#probeSub').text(r.type == 3 ? 'Lucky probe' : r.sponsor ? 'Sponsored by ' + r.sponsor + ' · ' + r.range + ' spaces' : 'Basic probe · 1 space');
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
      $('#probeSub').text('Lucky probe · ' + r.range + ' space' + (r.range > 1 ? 's' : ''));
    }

    buildGrid(r);
    await sleep(500);
    for (var i = 0; i < r.spaces.length; i++) {
      var s = r.spaces[i], cell = document.querySelector('.pCell[data-x="' + s.x + '"][data-y="' + s.y + '"]');
      $('#probeLine').text('Scanning space ' + (i + 1) + ' of ' + r.spaces.length + '…');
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
        cell.innerHTML = '<span>empty</span>';
        $('#probeLine').text('Nothing here but empty space.');
      }
      await sleep(900);
    }

    $('#probeLine').text('Scan complete');
    $('#probeRewards').html('<h3>Rewards</h3>'
      + '<div class="probeRewardRow"><span>Credits</span><b class="probeGold">+' + r.credits + '</b></div>'
      + (r.type == 3 ? '<div class="probeRewardRow"><span>Next lucky probe</span><b>in ' + r.rechargeHours + 'h</b></div>' : '')
      + '<div class="probeRewardRow"><span>Deep Space Intel</span><b class="probeIntel">+' + r.intel + ' shard' + (r.intel > 1 ? 's' : '') + '</b></div>'
      + (r.anomalies > 0 ? '<div class="probeRewardRow"><span>Spatial Anomaly</span><b class="probeIntel">+' + r.anomalies + ' shard' + (r.anomalies > 1 ? 's' : '') + '</b></div>' : ''));
    $('#probeConfirm').removeClass('hidden');
  }

  $('.probeGo').click(async function() {
    if (busy || !dir || this.dataset.ready !== '1') { return; }
    busy = true;
    var fd = new FormData();
    fd.append('probeAction', 'launch');
    fd.append('probeType', this.dataset.type);
    fd.append('direction', dir);
    fd.append('sponsorId', this.dataset.sponsor || 0);
    try {
      var res = await (await fetch('', {method: 'POST', body: fd, credentials: 'same-origin'})).json();
      if (!res.ok) { alert(res.error || 'The launch failed.'); busy = false; return; }
      await play(res.result);
    } catch (e) { alert('Connection problem, reload the page.'); busy = false; }
  });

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
                    echo '<div class="starLvl"><span class="rarityStar">'.$starLvlTxt.'</span></div>';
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

<?php 
  //admin only
  if ( isAdmin() ){

  

  } //admin
?>
  
  
  <?php 

      /* T2 SurveyFeud -------------- */
      if ( isSuperAdmin() ){
        echo '<h2>Clan Feud</h2>';
        
        $getSurvey = "SELECT s.survey_ID, s.Title, s.Question, sa.surveyanswer_ID, sa.textAnswer, 
          			sap.textAnswer as textAnswerParent
              FROM survey s
              LEFT JOIN surveyanswer sa ON sa.survey_ID = s.survey_ID
              		  AND sa.SpiritManager_ID = '$managerId'
              LEFT JOIN surveyanswer sap ON sap.survey_ID = s.surveyParent_ID
              		  AND sa.SpiritManager_ID = '$managerId'
              WHERE s.active = 1 AND s.surveyType_ID = 2 AND s.surveyCat_ID = 4 AND sa.surveyanswer_ID IS NULL
              ORDER BY RAND()
              LIMIT 3
              ";
        $resultSurvey = mysqli_query($connect, $getSurvey);

        echo '<table>
        <tr><td colspan="2"><b>Clan Feud Survey</b><br>
        Choose one of the 3 questions below<br>
        Try to guess the most popular survey answer to get the most points.<br>
        The game ends after 3 misses.
        </td></tr>';

        while($row = mysqli_fetch_array($resultSurvey)){
          
          echo '<tr>
              <td style="display:none;">'.$row['Title'].' - '.$row['surveyanswer_ID'].'</td>
              <td>'.$row['Question'].'</td>';

          
          echo '<td> <form id="surveyForm'.$row['survey_ID'].'" method="post" action="" class="formStyle">
                  <input type="hidden" name="sentSurvey" value="'.$row['survey_ID'].'">
                  <input type="text" name="surveyAnswer" id="surveyAnswer'.$row['survey_ID'].'" value="" required>
                  <button type="submit" class="button1 small">Send</button>
                </form></td>';
          

        }
        echo '</table><br><br>';
        
        
        
        /* T2 SurveyFeud History */
        $getSurvey = "SELECT s.survey_ID, s.Title, s.Question, sa.surveyanswer_ID, sa.textAnswer
              FROM survey s
              LEFT JOIN surveyanswer sa ON sa.survey_ID = s.survey_ID
              		  AND sa.SpiritManager_ID = '$managerId'
              
              WHERE s.active = 1 AND surveyType_ID = 2 AND sa.surveyanswer_ID IS NOT NULL
              ";
        $resultSurvey = mysqli_query($connect, $getSurvey);

        echo '<table>
        <tr><td colspan="4"><b>Clan Feud Survey History</b></td>
        </tr>';
        
        $pointTotal = 0;

        while($row = mysqli_fetch_array($resultSurvey)){
          
          $textAnswer = $row['textAnswer'];
          
          $getSurveyChoice = "SELECT sc.survey_ID, sc.Title as choiceTitle, sc.nbPoint
              FROM surveychoice sc
              WHERE sc.Title LIKE '$textAnswer'
              ";
       	$resultSurveyChoice = mysqli_query($connect, $getSurveyChoice);
          $rowSurveyChoice = mysqli_fetch_array($resultSurveyChoice);
          
          if ( isset($rowSurveyChoice["nbPoint"]) ){
          	$pointEarned = $rowSurveyChoice["nbPoint"];
            	$pointTotal = $pointTotal+$rowSurveyChoice["nbPoint"];
          }else{
          	$pointEarned = "X";
          }
          
          echo '<tr>
              <td style="display:none;">'.$row['Title'].' - '.$row['surveyanswer_ID'].'</td>
              <td>'.$row['Question'].'</td>';

          if ($row['surveyanswer_ID'] !=''){
            echo '<td>'.$row['textAnswer'].'</td>';
            echo '<td>'.$pointEarned.'</td>';
            echo '<td>'.$pointTotal.'</td>';
          }

        }
        echo '</table><br><br>';

      }
      //ClanFeud

      

      /* Admin request processing */
      if ( isAdmin() ){

        echo '<div class="consolePanel adminPanel">
                <h2>Admin <span class="adminBeta">beta</span></h2>
                <h3>Request processing</h3>
                <p class="taskDescr">Choose one of the 3 requests below. Spend a token to approve the request as an admin.</p>
                <div class="taskList adminList">';

        $getSurvey = "SELECT s.survey_ID, s.Title, s.Question, sa.surveyanswer_ID, sa.textAnswer, sm.ManagerName,
                      (SELECT SUM(supportNb) FROM galaxysurveysupport gss WHERE gss.surveyanswer_ID = sa.surveyanswer_ID) as SupportCount
              FROM survey s

              INNER JOIN surveyanswer sa ON sa.survey_ID = s.survey_ID
              INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = sa.SpiritManager_ID AND sa.SpiritManager_ID != '$managerId'

              WHERE s.active = 1 AND surveyCat_ID = 2 AND surveyType_ID = 1
              ORDER BY RAND()
              LIMIT 3
              ";
        $resultSurvey = mysqli_query($connect, $getSurvey);

        $adminRows = 0;
        while($row = mysqli_fetch_array($resultSurvey)){
          $adminRows++;
          echo '<div class="taskRow adminRow">
                  <div class="taskInfo">
                    <span class="taskTitle">'.htmlspecialchars($row['textAnswer']).'</span>
                    <span class="taskDescr">'.htmlspecialchars($row['Question']).' &middot; by '.htmlspecialchars($row['ManagerName']).'</span>
                  </div>
                  <div class="adminSupport" title="Support points"><span>Support</span><b>'.(int)$row['SupportCount'].'</b></div>
                  <form id="adminPForm'.(int)$row['survey_ID'].'" method="post" action="" class="taskActions">
                    <input type="hidden" name="sentAdminSurvey" value="'.(int)$row['surveyanswer_ID'].'">
                    <button type="submit" class="button1 small">Approve</button>
                  </form>
                </div>';
        }
        if (!$adminRows){ echo '<p class="taskDescr">No request to process right now.</p>'; }
        echo '  </div>
              </div>';
        

      }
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
  
  <?php
  	if ( isSuperAdmin() ){
  ?>
  
  <h2>- Admin -</h2>

  <?php ///////////////////////////////////////////////////////////////////////////////////////
  
  ?>
  
  <div class="consolePanel adminPanel adminForms" id="contentTools">
    <h2>Content tools</h2>
    <p class="taskDescr">Super admin only. After a submit the page comes back here.</p>

    <h3>New player</h3>
    <form action="" method="post" class="adminForm">
      <input type="hidden" name="sentAddPlayer" value="1">
      <label class="afField afWide">Player name<input type="text" name="addPlayer" placeholder="Name" required></label>
      <button type="submit" class="button1 small">Add player</button>
    </form>
  </div>

  
  <?php ///////////////////////////////////////////////////////////////////////////////////////
    }
  
  
  ?>
  
  
  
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
