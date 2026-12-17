<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php'); 
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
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
  
  header("Location: galaxyProfile.php");
}





?>

<h1>Profile</h1>

<?php if ( !isset($_SESSION["ManagerId"]) ){ ?>
  <p>Log in to see your profile.</p>
<?php } else {
  $pl = playerLevelInfo($rowPlayerInfo["nbExp"]); $plPct = (int)round(100 * $pl['exp'] / max(1, $pl['need']));
  $me = charMine($connect, (int)$_SESSION["ManagerId"]);
  $clock = starDateFormat(starDate($connect, (int)$_SESSION["ManagerId"]));
?>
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
      <div><span>First Day</span><b><?= starDateFormat(STAR_START)['date']; ?></b><em><?= starElapsedText(STAR_START, starDate($connect, (int)$_SESSION["ManagerId"])); ?></em></div>
      <div><span>Star Date</span><b><?= $clock['date']; ?></b></div>
    </div>
  </div>

  <?= rankListProfileHtml($connect, (int)$_SESSION["ManagerId"]); ?>

  <div class="consolePanel profilePanel">
    <h2>Character</h2>
    <?php if ($me['created']){ ?>
      <div class="profileChar">
        <div class="profileCharArt" id="profileCharArt"></div>
        <div class="codexStats profileStats profileCharStats">
          <div><span>Main attribute</span><b><?= htmlspecialchars(CHAR_ATTRS[$me['main']] ?? '-'); ?></b></div>
          <div><span>Secondary attribute</span><b><?= htmlspecialchars(CHAR_ATTRS[$me['second']] ?? '-'); ?></b></div>
          <div><span>Main color</span><b class="profileColor"><i style="background: #<?= htmlspecialchars($me['color']); ?>"></i>#<?= htmlspecialchars($me['color']); ?></b></div>
        </div>
      </div>
      <script src="js/characterCreator.js?v=2"></script>
      <script>document.getElementById("profileCharArt").innerHTML = window.charSvg(<?= json_encode(['hair' => $me['hair'], 'face' => $me['face'], 'body' => $me['body'], 'color' => $me['color']]); ?>, true);</script>
    <?php } else { ?>
      <p class="taskDescr">Your character is not created yet. Keep playing the Story: the Station Registry opens the character creator.</p>
    <?php } ?>
  </div>

  <div class="consolePanel profilePanel">
    <h2>Main character</h2>
    <?php
        // characters the player owns shards for (same list the old "Select your main character" menu used)
        $getMainCardList = "SELECT sjm.galaxyShard_ID, gc.cardName
          FROM gshardjctmanager sjm
          LEFT JOIN galaxycard gc ON gc.galaxycard_ID = sjm.galaxyshard_ID
          WHERE sjm.SpiritManager_ID = ".(int)$_SESSION["ManagerId"]."
          ORDER BY gc.cardName";
        $resultMainCardList = mysqli_query($connect, $getMainCardList);
        $mainCardOptions = [];
        while($resultMainCardList && ($rowMainCard = mysqli_fetch_array($resultMainCardList))){ $mainCardOptions[] = $rowMainCard; }
        $mainCardNow = (int)($_SESSION["MainCardId"] ?? 0);
        $mainCardNowName = '- Characters -';
        foreach ($mainCardOptions as $o){ if ((int)$o['galaxyShard_ID'] === $mainCardNow){ $mainCardNowName = $o['cardName']; } }
    ?>
    <?php if ($mainCardOptions){ ?>
    <form action="" method="post" class="formStyle avatarForm">
      <input type="hidden" name="sentMainCard" value="1">
      <div class="charPick" id="charPick">
        <input type="hidden" name="mainCard" id="mainCard" value="<?= $mainCardNow > 0 ? $mainCardNow : ''; ?>">
        <button type="button" class="charPickBtn" id="charPickBtn" aria-haspopup="listbox" aria-expanded="false">
          <span class="charPickImg" style="<?= $mainCardNow > 0 ? 'background-image: url(DATA/CARD/'.$mainCardNow.'_tn.jpg);' : ''; ?>"></span>
          <span class="charPickName"><?= htmlspecialchars($mainCardNowName); ?></span>
          <span class="charPickArrow" aria-hidden="true"></span>
        </button>
        <div class="charPickList" id="charPickList" role="listbox" hidden>
          <?php foreach ($mainCardOptions as $o){ $oid = (int)$o['galaxyShard_ID']; ?>
            <div class="charPickItem<?= $oid === $mainCardNow ? ' selected' : ''; ?>" role="option" data-id="<?= $oid; ?>" aria-selected="<?= $oid === $mainCardNow ? 'true' : 'false'; ?>">
              <span class="charPickImg" style="background-image: url(DATA/CARD/<?= $oid; ?>_tn.jpg);"></span>
              <span class="charPickName"><?= htmlspecialchars($o['cardName']); ?></span>
            </div>
          <?php } ?>
        </div>
      </div>
      <script>
        (function(){
          var box = document.getElementById("charPick"), btn = document.getElementById("charPickBtn"), list = document.getElementById("charPickList"), input = document.getElementById("mainCard");
          if (!box) return;
          function setOpen(o){ list.hidden = !o; btn.setAttribute("aria-expanded", o); box.classList.toggle("open", o); }
          btn.addEventListener("click", function(){ setOpen(list.hidden); });
          list.addEventListener("click", function(e){
            var it = e.target.closest(".charPickItem"); if (!it) return;
            input.value = it.getAttribute("data-id");
            [].forEach.call(list.children, function(c){ c.classList.remove("selected"); c.setAttribute("aria-selected", "false"); });
            it.classList.add("selected"); it.setAttribute("aria-selected", "true");
            btn.querySelector(".charPickImg").style.backgroundImage = it.querySelector(".charPickImg").style.backgroundImage;
            btn.querySelector(".charPickName").textContent = it.querySelector(".charPickName").textContent;
            setOpen(false);
          });
          document.addEventListener("click", function(e){ if (!box.contains(e.target)) setOpen(false); });
          document.addEventListener("keydown", function(e){ if (e.key === "Escape") setOpen(false); });
          btn.form.addEventListener("submit", function(e){ if (!input.value){ e.preventDefault(); setOpen(true); } });
        })();
      </script>
      <button type="submit" class="button1 btSquare" title="Set as main character" aria-label="Set as main character"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12.5l5.2 5.2L20 6.5" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
    </form>
    <?php } ?>
    <?php if (!$mainCardOptions){ ?><p class="taskDescr">Unlock characters in the Codex to pick one here.</p><?php } ?>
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
    <?php
      // skills of the player grouped under their category (Explore, Fight, Lore ...)
      $mySkills = [];
      $resultMySkills = mysqli_query($connect, "SELECT gs.galaxyskill_ID, gs.galaxyskillParent_ID, gs.Name, gjm.nbExp
        FROM gskilljctmanager gjm INNER JOIN galaxyskill gs ON gs.galaxyskill_ID = gjm.galaxyskill_ID
        WHERE gjm.SpiritManager_ID = ".(int)$_SESSION["ManagerId"]." AND gs.galaxyskill_ID <> 15");   // 15 = Admin
      while ($resultMySkills && ($rs = mysqli_fetch_assoc($resultMySkills))){ $mySkills[(int)$rs['galaxyskill_ID']] = $rs; }
      $parents = [];
      $resultParents = mysqli_query($connect, "SELECT galaxyskill_ID, Name FROM galaxyskill WHERE galaxyskillParent_ID = 0");
      while ($resultParents && ($rp = mysqli_fetch_assoc($resultParents))){ $parents[(int)$rp['galaxyskill_ID']] = $rp['Name']; }
      $groups = [];   // parent id => ['name' =>, 'xp' =>, 'rows' => []]
      foreach ($mySkills as $sid => $sk){
        $pid = (int)$sk['galaxyskillParent_ID'] > 0 ? (int)$sk['galaxyskillParent_ID'] : $sid;
        if (!isset($groups[$pid])){ $groups[$pid] = ['name' => $parents[$pid] ?? $sk['Name'], 'xp' => 0, 'rows' => []]; }
        $groups[$pid]['xp'] += (int)$sk['nbExp'];
        $groups[$pid]['rows'][] = $sk;
      }
      uasort($groups, function($a, $b){ return $b['xp'] <=> $a['xp']; });
      $skillMax = 1; foreach ($mySkills as $sk){ $skillMax = max($skillMax, (int)$sk['nbExp']); }
    ?>
    <?php if (!$groups){ ?>
      <p class="taskDescr">No skills yet. They grow as you play the Story.</p>
    <?php } else { foreach ($groups as $g){ ?>
      <div class="skillGroup"><span><?= htmlspecialchars($g['name']); ?></span><b><?= number_format($g['xp']); ?> XP</b></div>
      <div class="skillList">
        <?php usort($g['rows'], function($a, $b){ return (int)$b['nbExp'] <=> (int)$a['nbExp']; });
        foreach ($g['rows'] as $sk){ ?>
          <div class="skillRow skillRowNoRank">
            <span class="skillName"><?= htmlspecialchars($sk['Name']); ?></span>
            <span class="skillBar"><span style="width: <?= round(100 * (int)$sk['nbExp'] / $skillMax); ?>%"></span></span>
            <span class="skillXp"><?= number_format((int)$sk['nbExp']); ?> XP</span>
          </div>
        <?php } ?>
      </div>
    <?php } } ?>
  </div>
<?php } ?>


<script src="js/rankLists.js?v=1"></script>
</body>
</html>
