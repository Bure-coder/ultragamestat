<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php'); 
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }


// Super Admin Insert /////////
// Each form redirects to its own anchor so the page stays on the form that was just used
if ( isSuperAdmin() && isset($_POST["sentAddSurveyCat"]) ){
  $catTitle = mysqli_real_escape_string($connect, trim($_POST["catTitle"]));
  $catTier = max(1, (int)$_POST["catTier"]);

  if ( $catTitle !== '' ){
    mysqli_query($connect, "INSERT INTO surveycat (`active`, `tierLevel`, `Title`) VALUES (1, $catTier, '$catTitle')");
    $_SESSION["toast"] = "Category added.";
  }

  header("Location: ".$indexPage."#contentTools");
  exit;
}

if ( isSuperAdmin() && isset($_POST["sentAddQuestion"]) ){
  $questionCat = (int)$_POST["questionCat"];
  $addTitle = mysqli_real_escape_string($connect, trim($_POST["addTitle"]));
  $addQuestion = mysqli_real_escape_string($connect, trim($_POST["addQuestion"]));
  $surveyType = (int)$_POST["surveyType"];
  $tierLevel = max(1, (int)$_POST["tierLevel"]);

  if ( $questionCat > 0 && $addQuestion !== '' ){
    mysqli_query($connect, "INSERT INTO survey (`surveyCat_ID`, `surveyType_ID`, `tierLevel`, `Title`, `Question`)
            VALUES ('$questionCat', '$surveyType', '$tierLevel', '$addTitle', '$addQuestion')");
    $_SESSION["toast"] = "Question added.";

    // created from a branch of the tree: attach it there if the branch has no survey / ranking yet
    $newId = (int)mysqli_insert_id($connect);
    $nodeId = (int)($_POST["treeNode_ID"] ?? 0);
    if ( $nodeId > 0 && $newId > 0 ){
      $col = $surveyType == 2 ? 'surveyRank_ID' : 'survey_ID';
      mysqli_query($connect, "UPDATE galaxytree SET $col = $newId WHERE galaxytree_ID = $nodeId AND $col = 0");
      $_SESSION["toast"] = mysqli_affected_rows($connect) > 0 ? "Question added and attached to the branch." : "Question added. The branch already has one, change it from the branch menu.";
      header("Location: ".$indexPage."#surveyTree");
      exit;
    }
  }

  header("Location: ".$indexPage."#contentTools");
  exit;
}

if ( isSuperAdmin() && isset($_POST["sentAddChoice"]) ){
  $surveyId = (int)$_POST["surveyId"];
  $addChoice = mysqli_real_escape_string($connect, trim($_POST["addChoice"]));
  $nbPoint = (int)$_POST["nbPoint"];
  $rank = (int)$_POST["rank"];

  if ( $surveyId > 0 && $addChoice !== '' ){
    mysqli_query($connect, "INSERT INTO surveychoice (`survey_ID`, `Title`, `nbPoint`, `rank`)
            VALUES ('$surveyId', '$addChoice', '$nbPoint', '$rank')");
    $_SESSION["toast"] = "Choice added.";
  }

  header("Location: ".$indexPage."#contentTools");
  exit;
}

if ( isSuperAdmin() && isset($_POST["sentSetTreeNode"]) ){
  $nodeId = (int)$_POST["galaxytree_ID"];
  $nodeSurvey = (int)$_POST["node_survey_ID"];
  $nodeRank = (int)$_POST["node_surveyRank_ID"];

  // 0 clears the link, otherwise the survey must exist
  $ids = array_filter([$nodeSurvey, $nodeRank]);
  $found = 0;
  if ( $ids ){
    $r = mysqli_query($connect, "SELECT COUNT(*) AS n FROM survey WHERE survey_ID IN (".implode(',', array_unique($ids)).")");
    $found = $r ? (int)mysqli_fetch_assoc($r)['n'] : 0;
  }
  if ( $nodeId > 0 && $found == count(array_unique($ids)) ){
    mysqli_query($connect, "UPDATE galaxytree SET survey_ID = $nodeSurvey, surveyRank_ID = $nodeRank WHERE galaxytree_ID = $nodeId");
    $_SESSION["toast"] = "Branch updated.";
  }

  header("Location: ".$indexPage."#surveyTree");
  exit;
}

if ( isSuperAdmin() && isset($_POST["sentSetChoiceLore"]) ){
  $choiceId = (int)$_POST["surveyChoice_ID"];
  $link = (string)($_POST["choiceLink"] ?? '');   // "lore:6", "npc:5", "card:12" or empty to remove the link

  if ( $choiceId > 0 ){
    $loreId = 0; $npcId = 0; $cardId = 0; $valid = ($link === '');
    if ( preg_match('/^(lore|npc|card):(\d+)$/', $link, $m) ){
      $id = (int)$m[2];
      $table = ['lore' => ['galaxylore', 'galaxylore_ID'], 'npc' => ['galaxynpc', 'galaxynpc_ID'], 'card' => ['galaxycard', 'galaxycard_ID']][$m[1]];
      $r = mysqli_query($connect, "SELECT {$table[1]} FROM {$table[0]} WHERE {$table[1]} = $id");
      if ( $r && mysqli_num_rows($r) > 0 ){
        $valid = true;
        if ( $m[1] == 'lore' ){ $loreId = $id; } elseif ( $m[1] == 'npc' ){ $npcId = $id; } else { $cardId = $id; }
      }
    }
    if ( $valid ){
      mysqli_query($connect, "UPDATE surveychoice SET galaxylore_ID = $loreId, npcImg_ID = $npcId, galaxycard_ID = $cardId WHERE surveyChoice_ID = $choiceId");
      $_SESSION["toast"] = $link === '' ? "Link removed." : "Choice linked.";
    }
  }

  header("Location: ".$indexPage."#surveyOverview");
  exit;
}

if ( isSuperAdmin() && isset($_POST["sentSendShard"]) ){
  $choiceId = (int)$_POST["surveyChoice_ID"];
  $toId = (int)$_POST["spiritmanager_ID"];

  // the player must really support the choice; the choice gives lore shards, else NPC shards, else hero (card) shards
  $resultShard = mysqli_query($connect, "SELECT sc.galaxylore_ID, sc.npcImg_ID, sc.galaxycard_ID, sm.ManagerName
                                         FROM surveychoice sc
                                         INNER JOIN galaxysurveysupport gss ON gss.surveychoice_ID = sc.surveyChoice_ID AND gss.spiritmanager_ID = $toId
                                         INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.spiritmanager_ID
                                         WHERE sc.surveyChoice_ID = $choiceId");
  $rowShard = $resultShard ? mysqli_fetch_assoc($resultShard) : null;
  $kind = ''; $targetId = 0; $targetName = '';

  if ( $rowShard ){
    $loreId = (int)$rowShard['galaxylore_ID'];
    $npcId = (int)$rowShard['npcImg_ID'];
    $cardId = (int)$rowShard['galaxycard_ID'];

    if ( $loreId > 0 ){
      $r = mysqli_query($connect, "SELECT Title FROM galaxylore WHERE galaxylore_ID = $loreId");
      $t = $r ? mysqli_fetch_assoc($r) : null;
      if ( $t ){ $kind = 'lore'; $targetId = $loreId; $targetName = $t['Title']; probeGrantShards($connect, $toId, $loreId, 1); }
    }
    if ( $kind == '' && $npcId > 0 ){
      $r = mysqli_query($connect, "SELECT galaxynpc_ID, tierLevel, Dmg, Stamina, npcName FROM galaxynpc WHERE galaxynpc_ID = $npcId");
      $npc = $r ? mysqli_fetch_assoc($r) : null;
      if ( $npc ){ $kind = 'npc'; $targetId = $npcId; $targetName = $npc['npcName']; giveNpcShards($connect, $toId, $npc, 1); }
    }
    if ( $kind == '' && $cardId > 0 ){
      $r = mysqli_query($connect, "SELECT galaxycard_ID, cardName FROM galaxycard WHERE galaxycard_ID = $cardId");
      $card = $r ? mysqli_fetch_assoc($r) : null;
      if ( $card ){
        $kind = 'card'; $targetId = $cardId; $targetName = $card['cardName'];
        mysqli_query($connect, "UPDATE gshardjctmanager SET Qty = Qty + 1, totalClaim = totalClaim + 1, DateLastClaim = NOW() WHERE galaxyshard_ID = $cardId AND spiritmanager_ID = $toId");
        if ( mysqli_affected_rows($connect) < 1 ){
          mysqli_query($connect, "INSERT INTO gshardjctmanager (`galaxyshard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`) VALUES ('$cardId', '$toId', 1, 1)");
        }
      }
    }
  }

  if ( $kind != '' ){
    shardLogAdd($connect, $toId, (int)$_SESSION["ManagerId"], $choiceId, $kind, $targetId, 1, $targetName);
    $_SESSION["toast"] = "Sent 1 ".$targetName." shard to ".$rowShard['ManagerName'].".";
  }else{
    $_SESSION["toast"] = "Link the choice to a lore entry, NPC or card first.";
  }

  header("Location: ".$indexPage."#surveyOverview");
  exit;
}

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

    /* Top supporters panel for the + button: opens on hover (desktop) and on tap (mobile) */
    function supporterPanel($resultSupporters) {
      $html = '<div class="influencePlusCtn">
                 <a href="javascript:;" class="influencePlus" aria-label="Top supporters">+</a>
                 <div class="supporterMenu">
                   <b>Top supporters</b>
                   <ul class="listSupporter">';

      while ($rowSupporter = is_array($resultSupporters) ? array_shift($resultSupporters) : mysqli_fetch_array($resultSupporters)) {
        $html .= '<li><span>'.htmlspecialchars($rowSupporter['ManagerName']).'</span><span>'.(int)$rowSupporter['supportNb'].'</span></li>';
      }

      return $html.'   </ul>
                 </div>
               </div>';
    }

    /* Influence Map: most supported choices. One list per category tab, tabs switch with javascript (no reload). */
    $influenceCats = [];
    $resultInfluenceCats = mysqli_query($connect, "SELECT surveyCat_ID, Title FROM surveycat WHERE surveyCat_ID IN (4, 5, 6, 7) ORDER BY surveyCat_ID");
    while ($rowInfCat = mysqli_fetch_array($resultInfluenceCats)) {
      $influenceCats[(int)$rowInfCat['surveyCat_ID']] = $rowInfCat['Title'];
    }

    echo '<h2 id="influenceMap">Influence Map</h2>';

    echo '<div class="menuTab" data-tabs="influence">
            <a href="javascript:;" class="active" data-cat="0">All</a>';
    foreach ($influenceCats as $catId => $catTitle) {
      echo '<a href="javascript:;" data-cat="'.$catId.'">'.htmlspecialchars($catTitle).'</a>';
    }
    echo '</div>';

    $supporterCache = []; // choice id => panel html, a choice shows up in "All" and in its category

    foreach ([0 => 'All'] + $influenceCats as $infCat => $infCatTitle) {
      $infCatFilter = $infCat ? "= $infCat" : "IN (4, 5, 6, 7)";

      $getInfluenceMap = "SELECT sc.surveychoice_ID, sc.Title as choiceTitle, s.surveyCat_ID

                          ,(SELECT SUM(gss.supportNb) 
                            FROM galaxysurveysupport gss
                            WHERE gss.surveychoice_ID = sc.surveychoice_ID
                          ) as SupportCount

              FROM surveychoice sc
              INNER JOIN survey s ON s.survey_ID = sc.survey_ID

              WHERE 1=1 AND s.surveyCat_ID $infCatFilter

              ORDER BY SupportCount DESC
              LIMIT 20
              ";
      $resultInfluenceMap = mysqli_query($connect, $getInfluenceMap);

      echo '<div class="influenceList" data-cat="'.$infCat.'"'.($infCat ? ' hidden' : '').'>';

          $rowCount = 0;
          $maxStatValue = 1;

          while($row = mysqli_fetch_array($resultInfluenceMap)){
            $rowCount++;
            $nbAnswer = (int)$row['SupportCount'];
            $surveyChoiceId = (int)$row['surveychoice_ID'];

            if ($rowCount == 1 && $nbAnswer > 0) {
              $maxStatValue = $nbAnswer;
            }

            $statWidth = $nbAnswer/$maxStatValue*100;
            $catLabel = $influenceCats[(int)$row['surveyCat_ID']] ?? '';

            echo '<div class="influenceRow">
                <span class="influenceRank">'.$rowCount.'</span>
                <div class="influenceInfo">
                  <span class="influenceTitle">'.htmlspecialchars($row['choiceTitle']).'</span>';

            if ($infCat == 0 && $catLabel !== '') {
              echo '<span class="influenceCat">'.htmlspecialchars($catLabel).'</span>';
            }

            echo '</div>
                <div class="influenceBar"><span class="statBar" style="width:'.$statWidth.'%">'.$nbAnswer.'</span></div>
                <div class="influenceMore">';

            // top supporters, shown when hovering / tapping the + button
            if ($nbAnswer >= 3){
              if (!isset($supporterCache[$surveyChoiceId])) {
                $getTopSupport = "SELECT gss.supportNb, sm.ManagerName
                    FROM galaxysurveysupport gss
                    INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.spiritmanager_ID
                    WHERE gss.surveychoice_ID = $surveyChoiceId
                    ORDER BY gss.supportNb DESC
                    LIMIT 5
                    ";
                $supporterCache[$surveyChoiceId] = supporterPanel(mysqli_query($connect, $getTopSupport));
              }

              echo $supporterCache[$surveyChoiceId];
            }

            echo '</div>
              </div>';
          }

          if ($rowCount == 0) {
            echo '<p class="influenceEmpty">No choices in this category yet.</p>';
          }

      echo '</div>';
    }

    echo '<br><br>';

    // tap/click on + toggles the panel (hover alone does not work on touch screens); tap elsewhere closes it
    echo '<script>
      document.addEventListener("click", function(e){
        var plus = e.target.closest(".influencePlus");
        document.querySelectorAll(".influencePlusCtn.open").forEach(function(c){
          if (!plus || c !== plus.parentNode) { c.classList.remove("open"); }
        });
        if (plus) { plus.parentNode.classList.toggle("open"); }
      });

      // category tabs: show the matching list, no page reload
      document.querySelectorAll(".menuTab[data-tabs=influence] a").forEach(function(tab){
        tab.addEventListener("click", function(){
          document.querySelectorAll(".menuTab[data-tabs=influence] a").forEach(function(t){ t.classList.toggle("active", t === tab); });
          document.querySelectorAll(".influenceList[data-cat]").forEach(function(l){ l.hidden = (l.dataset.cat !== tab.dataset.cat); });
        });
      });
    </script>';



      //Best series
      /* Support of a series, worked out here (88 series) instead of one LIKE subquery per series:
         total  = every choice whose title has the series name as whole words ("Halo 3", "Halo: Reach") or that is linked to the series
         direct = the choices linked to the series (surveychoice.series_ID) */
      $serieChoices = [];   // choice id => [title, series_ID, support]
      $resultSerieChoices = mysqli_query($connect, "SELECT sc.surveyChoice_ID, sc.Title, sc.series_ID, COALESCE(SUM(gss.supportNb), 0) AS support
                                                    FROM surveychoice sc
                                                    LEFT JOIN galaxysurveysupport gss ON gss.surveychoice_ID = sc.surveyChoice_ID
                                                    GROUP BY sc.surveyChoice_ID, sc.Title, sc.series_ID");
      while ($resultSerieChoices && ($rowSc = mysqli_fetch_assoc($resultSerieChoices))) {
        $serieChoices[(int)$rowSc['surveyChoice_ID']] = [$rowSc['Title'], (int)$rowSc['series_ID'], (int)$rowSc['support']];
      }

      $serieStats = [];
      $resultSeries = mysqli_query($connect, "SELECT SERIES_ID, Name FROM series");
      while ($resultSeries && ($rowSe = mysqli_fetch_assoc($resultSeries))) {
        $sid = (int)$rowSe['SERIES_ID'];
        $pattern = '/(?<![\p{L}\p{N}])'.preg_quote(trim($rowSe['Name']), '/').'(?![\p{L}\p{N}])/iu';   // whole words, so "Nier" is not found in "Premier"
        $total = 0; $direct = 0; $matched = [];
        foreach ($serieChoices as $cid => [$ctitle, $cseries, $csupport]) {
          $isDirect = ($cseries === $sid);
          if ($isDirect || preg_match($pattern, $ctitle) === 1) {
            $total += $csupport; $matched[] = $cid;
            if ($isDirect) { $direct += $csupport; }
          }
        }
        $serieStats[] = ['id' => $sid, 'name' => $rowSe['Name'], 'total' => $total, 'direct' => $direct, 'choices' => $matched];
      }
      usort($serieStats, fn($a, $b) => [$b['total'], $b['direct'], $a['name']] <=> [$a['total'], $a['direct'], $b['name']]);
      $serieStats = array_slice($serieStats, 0, 20);

      // supporters of the shown series: each player's support added over the series' choices
      $serieSupport = [];   // choice id => [player name => support]
      $resultSerieSup = mysqli_query($connect, "SELECT gss.surveychoice_ID, sm.ManagerName, gss.supportNb
                                                FROM galaxysurveysupport gss
                                                INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.spiritmanager_ID
                                                WHERE gss.surveychoice_ID > 0");
      while ($resultSerieSup && ($rowSs = mysqli_fetch_assoc($resultSerieSup))) {
        $serieSupport[(int)$rowSs['surveychoice_ID']][$rowSs['ManagerName']] = (int)$rowSs['supportNb'];
      }

    echo '<h2>Best series</h2>
          <p class="influenceLegend"><span class="legendSupport">Support</span> <span class="legendDirect">Direct</span></p>
          <div class="influenceList">';

        $rowCount = 0;
        $maxStatValue = 1;

        foreach ($serieStats as $row) {
          $rowCount++;
          $nbAnswer = $row['total'];
          $nbAnswerD = $row['direct'];
          $surveyChoiceName = $row['name'];

          $perPlayer = [];
          foreach ($row['choices'] as $cid) {
            foreach ($serieSupport[$cid] ?? [] as $playerName => $nb) { $perPlayer[$playerName] = ($perPlayer[$playerName] ?? 0) + $nb; }
          }
          arsort($perPlayer);
          $topSupportS = [];
          foreach (array_slice($perPlayer, 0, 5, true) as $playerName => $nb) { $topSupportS[] = ['ManagerName' => $playerName, 'supportNb' => $nb]; }

          if ($rowCount == 1 && $nbAnswer > 0) {
            $maxStatValue = $nbAnswer;
          }

          $statWidth = $nbAnswer/$maxStatValue*100;
          $statWidthD = $nbAnswerD/$maxStatValue*100;

          echo '<div class="influenceRow compact">
              <span class="influenceRank">'.$rowCount.'</span>
              <div class="influenceInfo"><span class="influenceTitle">'.htmlspecialchars($surveyChoiceName).'</span></div>
              <div class="influenceBar influenceBars">
                <div class="barTrack"><span class="statBar" style="width:'.$statWidth.'%">'.$nbAnswer.'</span></div>
                <div class="barTrack"><span class="statBar direct" style="width:'.$statWidthD.'%">'.$nbAnswerD.'</span></div>
              </div>
              <div class="influenceMore">';

          if ($nbAnswer >= 3) {
            echo supporterPanel($topSupportS);
          }

          echo '</div>
            </div>';
        }

      echo '</div><br><br>';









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
  	$getSurveyCatList = "SELECT surveyCat_ID, Title
                FROM surveycat
                WHERE active = 1
                ";
  	$resultSurveyCatList = mysqli_query($connect, $getSurveyCatList);
      
      
    $getQuestionList = "SELECT survey_ID, Title
                FROM survey
                WHERE active = 1 AND surveyType_ID = 2
                ";
  	$resultQuestionList = mysqli_query($connect, $getQuestionList);
  
  ?>
  
  <div class="consolePanel adminPanel adminForms" id="contentTools">
    <h2>Content tools</h2>
    <p class="taskDescr">Super admin only. After a submit the page comes back here.</p>

    <h3>New survey category</h3>
    <form action="" method="post" class="adminForm">
      <input type="hidden" name="sentAddSurveyCat" value="1">
      <label class="afField afWide">Category name<input type="text" name="catTitle" placeholder="e.g. Movie / TV Ranking" required></label>
      <label class="afField">Tier level<input type="number" name="catTier" value="1" min="1" required></label>
      <button type="submit" class="button1 small">Add category</button>
    </form>

    <h3>New question</h3>
    <form action="" method="post" class="adminForm">
      <input type="hidden" name="sentAddQuestion" value="1">
      <input type="hidden" name="treeNode_ID" value="0">
      <p class="svNote" id="treeNodeNote" hidden></p>
      <label class="afField">Survey category
        <select name="questionCat" required>
          <option value="">- Choose -</option>
          <?php
            mysqli_data_seek($resultSurveyCatList, 0);
            while($rowCatList = mysqli_fetch_array($resultSurveyCatList)){
              echo '<option value="'.(int)$rowCatList['surveyCat_ID'].'">'.htmlspecialchars($rowCatList['Title']).'</option>';
            }
          ?>
        </select>
      </label>
      <label class="afField">Type
        <select name="surveyType" required>
          <option value="2">Ranking</option>
          <option value="1">Open</option>
        </select>
      </label>
      <label class="afField">Tier level<input type="number" name="tierLevel" value="1" min="1" required></label>
      <label class="afField afWide">Title<input type="text" name="addTitle" placeholder="Short name shown in lists"></label>
      <label class="afField afWide">Question<input type="text" name="addQuestion" placeholder="What players are asked" required></label>
      <button type="submit" class="button1 small">Add question</button>
    </form>

    <h3>New question choice</h3>
    <form action="" method="post" class="adminForm">
      <input type="hidden" name="sentAddChoice" value="1">
      <label class="afField afWide">Ranking question
        <select name="surveyId" required>
          <option value="">- Choose -</option>
          <?php
            while($rowQuestionList = mysqli_fetch_array($resultQuestionList)){
              echo '<option value="'.(int)$rowQuestionList['survey_ID'].'">'.htmlspecialchars($rowQuestionList['Title']).'</option>';
            }
          ?>
        </select>
      </label>
      <label class="afField afWide">Choice<input type="text" name="addChoice" placeholder="Answer players can pick" required></label>
      <label class="afField">Points<input type="number" name="nbPoint" placeholder="e.g. 50" required></label>
      <label class="afField">Rank<input type="number" name="rank" value="0" required></label>
      <button type="submit" class="button1 small">Add choice</button>
    </form>

    <h3>New player</h3>
    <form action="" method="post" class="adminForm">
      <input type="hidden" name="sentAddPlayer" value="1">
      <label class="afField afWide">Player name<input type="text" name="addPlayer" placeholder="Name" required></label>
      <button type="submit" class="button1 small">Add player</button>
    </form>
  </div>

  
  <?php ///////////////////////////////////////////////////////////////////////////////////////
    }
  
      if ( isSuperAdmin() ){

        $getUserRankList = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.nbExp, sm.nbToken, sm.nbCredit, sm.uuid,
                                   go.Name as originName, gop.Name as originNameParent, sm.storyProgress
                            FROM spiritmanager sm
                            LEFT JOIN galaxyorigin go ON go.galaxyOrigin_ID = sm.galaxyOrigin_ID
                            LEFT JOIN galaxyorigin gop ON gop.galaxyOrigin_ID = go.parent_ID

                            WHERE sm.active = 1
                            ORDER BY sm.nbExp DESC
        ";
        $resultUserRankList = mysqli_query($connect, $getUserRankList);
        $rowCount = 0; 

        // Total hero power of every player (see heroPowerLevel in header.php)
        $playerPower = [];
        $resultPower = mysqli_query($connect, "SELECT hjm.spiritmanager_ID, hjm.basePower, hjm.health, hjm.armor, hjm.damage,
                                                      hjm.tierLevel, hjm.starLevel, gc.tierLevel AS rarity
                                               FROM gherojctmanager hjm
                                               LEFT JOIN galaxycard gc ON gc.galaxycard_ID = hjm.galaxycard_ID");
        while($rowPower = mysqli_fetch_assoc($resultPower)){
          $pid = (int)$rowPower['spiritmanager_ID'];
          $playerPower[$pid] = ($playerPower[$pid] ?? 0) + heroPowerLevel($rowPower['basePower'], $rowPower['health'], $rowPower['armor'], $rowPower['damage'],
                                                                         $rowPower['tierLevel'], $rowPower['starLevel'], $rowPower['rarity'] ?: 1);
        }
        
        echo '<table>';
        echo '<tr><td colspan="2">Players</td><td>Lv</td><td>XP</td><td>Power</td><td>Tokens</td><td>Credits</td><td>Origin</td><td>Story</td><td></td></tr>';
        while($row = mysqli_fetch_array($resultUserRankList)){
          $rowCount++;
          echo '<tr><td>'.$rowCount.'</td>
                <td>'.$row['ManagerName'].'</td>
                <td>'.playerLevelInfo($row['nbExp'])['level'].'</td>
                <td>'.$row['nbExp'].'</td>
                <td>'.($playerPower[(int)$row['SpiritManager_ID']] ?? 0).'</td>
                <td>'.$row['nbToken'].'</td>
                <td>'.$row['nbCredit'].'</td>
                <td>'.$row['originNameParent'].' - '.$row['originName'].'</td>
                <td>'.$row['storyProgress'].'</td>';

          if ($httpHost == "localhost"){
            echo '<td><a href="http://localhost/ultragamestat/indexLive.php?uuid='.$row['uuid'].'">Link</a></td>';
          }else{
            echo '<td><a href="https://burarriagalaxy.ca/index.php?uuid='.$row['uuid'].'">Link</a></td>';
          }
        }
        echo '</table>';




      

      /* One query for every level (instead of 1 + N queries with per-row subqueries).
      The counts are aggregated once and joined. */
      $MAX_TIER = 7;

      $getGalaxytree = "SELECT gt.galaxytree_ID, gt.galaxytreeParent_ID, gt.tierLevel, gt.Title,
                 gt.survey_ID, gt.surveyRank_ID,
                 COALESCE(rk.RankingCount, 0) AS RankingCount,
                 COALESCE(a1.cnt, 0)          AS surveyAnswerCount,
                 COALESCE(a2.cnt, 0)          AS surveyRankAnswerCount
          FROM galaxytree gt
          LEFT JOIN (
              SELECT sc.survey_ID, SUM(gss.supportNb) AS RankingCount
              FROM galaxysurveysupport gss
              JOIN surveychoice sc ON sc.surveychoice_ID = gss.surveychoice_ID
              GROUP BY sc.survey_ID
          ) rk ON rk.survey_ID = gt.surveyRank_ID
          LEFT JOIN (SELECT survey_ID, COUNT(*) AS cnt FROM surveyanswer GROUP BY survey_ID) a1
                 ON a1.survey_ID = gt.survey_ID
          LEFT JOIN (SELECT survey_ID, COUNT(*) AS cnt FROM surveyanswer GROUP BY survey_ID) a2
                 ON a2.survey_ID = gt.surveyRank_ID
          WHERE gt.active = 1 AND gt.tierLevel BETWEEN 1 AND $MAX_TIER
          ORDER BY gt.galaxytree_ID
      ";
      $result = mysqli_query($connect, $getGalaxytree);

      function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

      // Group rows by parent in PHP
      $roots = [];
      $children = [];
      $treeNodes = [];   // id => row, to find a branch's path and its surveys
      while ($row = mysqli_fetch_assoc($result)) {
          $treeNodes[(int)$row['galaxytree_ID']] = $row;
          if ((int)$row['tierLevel'] === 1) $roots[] = $row;
          else $children[(int)$row['galaxytreeParent_ID']][] = $row;
      }


      // Add each node's own numbers to the totals of all its ancestors
      function rollup(array $nodes, array $children, array &$totals): array {
        $sum = array_fill_keys(STAT_FIELDS, 0);
        foreach ($nodes as $n) {
          $id  = (int)$n['galaxytree_ID'];
          $sub = rollup($children[$id] ?? [], $children, $totals);   // totals of everything below this node
          foreach (STAT_FIELDS as $f) {
            $t = (int)$n[$f] + $sub[$f];
            $totals[$id][$f] = $t;
            $sum[$f] += $t;
          }
        }
        return $sum;
      }
      $totals = [];
      rollup($roots, $children, $totals);


      // "Video Game Genres > Shooter": path of a branch
      function treePath(int $id, array $nodes): string {
        $names = [];
        for ($i = 0; $id && isset($nodes[$id]) && $i < 12; $i++) {
          array_unshift($names, $nodes[$id]['Title']);
          $id = (int)$nodes[$id]['galaxytreeParent_ID'];
        }
        return implode(' › ', $names);
      }

      // survey ids of a branch and everything below it
      function treeSurveyIds(int $id, array $children, array $nodes): array {
        $ids = [];
        foreach ([$nodes[$id]['survey_ID'] ?? 0, $nodes[$id]['surveyRank_ID'] ?? 0] as $sid) { if ((int)$sid > 0) { $ids[] = (int)$sid; } }
        foreach ($children[$id] ?? [] as $k) { $ids = array_merge($ids, treeSurveyIds((int)$k['galaxytree_ID'], $children, $nodes)); }
        return $ids;
      }

      // survey id => path of the branch it is attached to (shown on the survey overview rows)
      $surveyPath = [];
      foreach ($treeNodes as $nid => $n) {
        foreach ([(int)$n['survey_ID'], (int)$n['surveyRank_ID']] as $sid) { if ($sid > 0) { $surveyPath[$sid] = treePath($nid, $treeNodes); } }
      }

      // surveys grouped by category for the branch menu
      $treeSurveyGroups = [];
      $resultTreeSv = mysqli_query($connect, "SELECT s.survey_ID, s.surveyCat_ID, s.Title, s.Question, s.surveyType_ID, COALESCE(c.Title, 'Other') AS catTitle
                                              FROM survey s LEFT JOIN surveycat c ON c.surveyCat_ID = s.surveyCat_ID
                                              ORDER BY catTitle, s.Title");
      while ($resultTreeSv && ($rowTs = mysqli_fetch_assoc($resultTreeSv))) { $treeSurveyGroups[$rowTs['catTitle']][] = $rowTs; }
      // survey id => survey category, to pre-select the category of a new question
      $treeSurveyCat = [];
      foreach ($treeSurveyGroups as $list) { foreach ($list as $sv) { $treeSurveyCat[(int)$sv['survey_ID']] = (int)$sv['surveyCat_ID']; } }

      // category of the surveys on a branch, else on its siblings, else on its parent branch and so on up
      function treeNodeCat(int $id, array $nodes, array $children, array $surveyCat): int {
        for ($i = 0; $id && isset($nodes[$id]) && $i < 12; $i++) {
          $pid = (int)$nodes[$id]['galaxytreeParent_ID'];
          $group = [$nodes[$id]];
          foreach ($children[$pid] ?? [] as $sib) { $group[] = $sib; }
          foreach ($group as $n) {
            foreach ([(int)$n['survey_ID'], (int)$n['surveyRank_ID']] as $sid) {
              if ($sid > 0 && isset($surveyCat[$sid])) { return $surveyCat[$sid]; }
            }
          }
          $id = $pid;
        }
        return 0;
      }

      $treeOptions = '<option value="0">- None -</option>';
      foreach ($treeSurveyGroups as $catName => $list) {
        $treeOptions .= '<optgroup label="'.e($catName).'">';
        foreach ($list as $sv) {
          $treeOptions .= '<option value="'.(int)$sv['survey_ID'].'">'.e($sv['Title'] !== '' ? $sv['Title'] : $sv['Question']).' ('.((int)$sv['surveyType_ID'] === 2 ? 'Ranking' : 'Open').' #'.(int)$sv['survey_ID'].')</option>';
        }
        $treeOptions .= '</optgroup>';
      }

      function renderNode(array $n, array $children, array $totals): void {
        $id   = (int)$n['galaxytree_ID'];
        $tier = (int)$n['tierLevel'];
        $kids = $children[$id] ?? [];          // sub-categories of this node (empty array if none)

        // Arrow button only when this node has sub-categories
        $arrow = $kids
            ? '<button type="button" class="toggle" aria-label="Show sub-categories">&#9656;</button>'
            : '<span></span>';
        $class = $kids ? 'row has-kids' : 'row';

        echo '<li>';
        global $treeNodes;
        echo   '<div class="' . $class . '" style="--depth:' . ($tier - 1) . '">';
        echo     $arrow;
        echo     '<span class="title" title="Survey #' . (int)$n['survey_ID'] . ', ranking #' . (int)$n['surveyRank_ID'] . '">' . e($n['Title']) . '</span>';
        foreach (STAT_FIELDS as $f) {
          // a branch with sub-branches: the total in front, its own part under it ("5" and "2 own": 2 on the branch itself, 3 below)
          $ownPart = (int)$n[$f];
          $below = $totals[$id][$f] - $ownPart;
          echo '<span class="num" title="Own: ' . $ownPart . ', sub-branches: ' . $below . '">' . $totals[$id][$f]
             . ($kids && $below > 0 ? '<small>' . $ownPart . ' own</small>' : '') . '</span>';
        }
        echo     '<button type="button" class="nodeEditBtn" aria-label="Edit branch" data-node="' . $id . '" data-title="' . e($n['Title']) . '" data-survey="' . (int)$n['survey_ID'] . '" data-rank="' . (int)$n['surveyRank_ID'] . '" data-cat="' . treeNodeCat($id, $treeNodes, $GLOBALS['children'], $GLOBALS['treeSurveyCat']) . '" data-subtree="' . implode(',', array_unique(treeSurveyIds($id, $GLOBALS['children'], $treeNodes))) . '">+</button>';
        echo   '</div>';

        if ($kids) {
            echo '<ul class="children">';
            foreach ($kids as $k) {
              renderNode($k, $children, $totals);     // the function calls itself for each sub-category
            }
            echo '</ul>';
        }
        echo '</li>';
      }



      echo '<br><br><div class="textBlock ctnHalf treeAdmin" id="surveyTree">';
      echo '<div class="nodeEdit" id="nodeEdit" hidden>
              <form action="" method="post">
                <input type="hidden" name="sentSetTreeNode" value="1">
                <input type="hidden" name="galaxytree_ID" value="0">
                <b class="nodeEditTitle"></b>
                <label>Survey<select name="node_survey_ID">'.$treeOptions.'</select></label>
                <label>Ranking<select name="node_surveyRank_ID">'.$treeOptions.'</select></label>
                <div class="nodeEditBtns">
                  <button type="submit" class="button1 small">Save</button>
                  <button type="button" class="button1 small" id="nodeShow">Show in overview</button>
                  <button type="button" class="button1 small" id="nodeNew">New Question</button>
                </div>
              </form>
            </div>';
      echo '<div class="head"><span></span><span>Branch</span><span class="num">Survey</span><span class="num">Ranking</span><span class="num">Pending</span><span></span></div>

            <ul class="tree" id="tree">';

        foreach ($roots as $r) renderNode($r, $children, $totals);
      echo '</ul>';
      echo '</div>';



        // Survey overview (admin): surveys by popularity, + opens choices / answers, supporters and shortcuts to create more
        $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

        $svCats = [];
        $resultSvCats = mysqli_query($connect, "SELECT surveyCat_ID, Title FROM surveycat ORDER BY surveyCat_ID");
        while ($rowC = mysqli_fetch_assoc($resultSvCats)) { $svCats[(int)$rowC['surveyCat_ID']] = $rowC['Title']; }

        // choices with their support and how many supporters are at each tier
        $svChoices = [];
        $resultSvChoices = mysqli_query($connect, "SELECT sc.surveyChoice_ID, sc.survey_ID, sc.Title,
                COALESCE(SUM(gss.supportNb), 0) AS support, COUNT(gss.galaxySurveySupport_ID) AS supporters,
                COALESCE(SUM(gss.tierLevel = 1), 0) AS t1, COALESCE(SUM(gss.tierLevel = 2), 0) AS t2, COALESCE(SUM(gss.tierLevel >= 3), 0) AS t3
            FROM surveychoice sc
            LEFT JOIN galaxysurveysupport gss ON gss.surveychoice_ID = sc.surveyChoice_ID
            GROUP BY sc.surveyChoice_ID, sc.survey_ID, sc.Title
            ORDER BY support DESC, sc.Title");
        while ($rowC = mysqli_fetch_assoc($resultSvChoices)) { $svChoices[(int)$rowC['survey_ID']][] = $rowC; }

        // what each choice is linked to: lore entry (sql/survey_choice_lore.sql, ignored until it exists), NPC or card
        $svLoreLink = []; $svOtherLink = [];
        $resultSvLink = mysqli_query($connect, "SELECT sc.surveyChoice_ID, sc.galaxylore_ID, sc.npcImg_ID, sc.galaxycard_ID, gn.npcName, gc.cardName
                                                FROM surveychoice sc
                                                LEFT JOIN galaxynpc gn ON gn.galaxynpc_ID = sc.npcImg_ID AND sc.npcImg_ID > 0
                                                LEFT JOIN galaxycard gc ON gc.galaxycard_ID = sc.galaxycard_ID AND sc.galaxycard_ID > 0
                                                WHERE sc.galaxylore_ID > 0 OR sc.npcImg_ID > 0 OR sc.galaxycard_ID > 0");
        while ($resultSvLink && ($rowL = mysqli_fetch_assoc($resultSvLink))) {
          $cid = (int)$rowL['surveyChoice_ID'];
          $svLoreLink[$cid] = (int)$rowL['galaxylore_ID'];
          if (!empty($rowL['npcName'])) { $svOtherLink[$cid] = ['NPC', $rowL['npcName']]; }
          elseif (!empty($rowL['cardName'])) { $svOtherLink[$cid] = ['Card', $rowL['cardName']]; }
        }

        $svLore = []; $svNpcs = []; $svCards = [];
        $resultSvLore = mysqli_query($connect, "SELECT galaxylore_ID, Title FROM galaxylore WHERE Active = 1 AND parentLore_ID = 0 ORDER BY Title");
        while ($resultSvLore && ($rowL = mysqli_fetch_assoc($resultSvLore))) { $svLore[(int)$rowL['galaxylore_ID']] = $rowL['Title']; }
        $resultSvNpcs = mysqli_query($connect, "SELECT galaxynpc_ID, npcName FROM galaxynpc WHERE active = 1 ORDER BY npcName");
        while ($resultSvNpcs && ($rowL = mysqli_fetch_assoc($resultSvNpcs))) { $svNpcs[(int)$rowL['galaxynpc_ID']] = $rowL['npcName']; }
        $resultSvCards = mysqli_query($connect, "SELECT galaxycard_ID, cardName FROM galaxycard WHERE active = 1 ORDER BY cardName");
        while ($resultSvCards && ($rowL = mysqli_fetch_assoc($resultSvCards))) { $svCards[(int)$rowL['galaxycard_ID']] = $rowL['cardName']; }

        // top 8 supporters of every choice
        $svSupporters = [];
        $resultSvSup = mysqli_query($connect, "SELECT gss.surveychoice_ID, gss.spiritmanager_ID, gss.supportNb, gss.tierLevel, sm.ManagerName
            FROM galaxysurveysupport gss
            INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.spiritmanager_ID
            WHERE gss.surveychoice_ID > 0
            ORDER BY gss.supportNb DESC, sm.ManagerName");
        while ($rowS = mysqli_fetch_assoc($resultSvSup)) {
          $cid = (int)$rowS['surveychoice_ID'];
          if (count($svSupporters[$cid] ?? []) < 8) { $svSupporters[$cid][] = $rowS; }
        }

        // open answers, same text grouped, with who wrote it
        $svAnswers = [];
        $resultSvAns = mysqli_query($connect, "SELECT sa.survey_ID, sa.textAnswer, COUNT(*) AS n,
                GROUP_CONCAT(DISTINCT sm.ManagerName ORDER BY sm.ManagerName SEPARATOR ', ') AS names
            FROM surveyanswer sa
            INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = sa.spiritmanager_ID
            GROUP BY sa.survey_ID, sa.textAnswer
            ORDER BY n DESC, sa.textAnswer");
        while ($rowA = mysqli_fetch_assoc($resultSvAns)) { $svAnswers[(int)$rowA['survey_ID']][] = $rowA; }

        $svSurveys = [];
        $resultSv = mysqli_query($connect, "SELECT survey_ID, surveyCat_ID, surveyType_ID, tierLevel, active, Title, Question FROM survey");
        while ($rowSv = mysqli_fetch_assoc($resultSv)) {
          $sid = (int)$rowSv['survey_ID'];
          $support = 0; $supporters = 0; $t = [0, 0, 0];
          foreach ($svChoices[$sid] ?? [] as $c) {
            $support += (int)$c['support']; $supporters += (int)$c['supporters'];
            $t[0] += (int)$c['t1']; $t[1] += (int)$c['t2']; $t[2] += (int)$c['t3'];
          }
          $answers = 0;
          foreach ($svAnswers[$sid] ?? [] as $a) { $answers += (int)$a['n']; }
          $rowSv['support'] = $support; $rowSv['supporters'] = $supporters; $rowSv['tiers'] = $t; $rowSv['answers'] = $answers;
          $rowSv['pop'] = $support + $answers;
          $svSurveys[] = $rowSv;
        }
        usort($svSurveys, fn($a, $b) => [$b['pop'], $a['Title']] <=> [$a['pop'], $b['Title']]);

        $svCatsUsed = [];
        foreach ($svSurveys as $s) { $svCatsUsed[(int)$s['surveyCat_ID']] = true; }

        echo '<br><br><div class="consolePanel adminPanel svOverview" id="surveyOverview">
                <h2>Survey overview</h2>
                <p class="taskDescr">Most popular first. Tap + for the choices, supporters and tiers.</p>
                <div class="menuTab" data-tabs="svov"><a href="javascript:;" class="active" data-cat="0">All</a>';
        foreach ($svCats as $cid => $ctitle) {
          if (isset($svCatsUsed[$cid])) { echo '<a href="javascript:;" data-cat="'.$cid.'">'.$h($ctitle).'</a>'; }
        }
        echo '</div><div class="svFilter" id="svFilter" hidden><span></span> <a href="javascript:;" id="svFilterClear">Show all</a></div><div class="svList">';

        $svRank = [];
        foreach ($svSurveys as $s) {
          $sid = (int)$s['survey_ID'];
          $cat = (int)$s['surveyCat_ID'];
          $svRank[$cat] = ($svRank[$cat] ?? 0) + 1;
          $isRank = (int)$s['surveyType_ID'] === 2;
          $title = $s['Title'] !== '' ? $s['Title'] : $s['Question'];
          $catTitle = $svCats[$cat] ?? '';
          $top = $svChoices[$sid][0] ?? null;

          echo '<div class="svItem'.($s['active'] ? '' : ' svOff').'" data-cat="'.$cat.'" data-sid="'.$sid.'">
                  <div class="svRow">
                    <span class="svTitle">'.$h($title).'</span>
                    <span class="svMeta">
                      <span class="svChip">'.$h($catTitle).'</span>
                      <span class="svChip">'.($isRank ? 'Ranking' : 'Open').'</span>
                      <span class="svChip">Tier '.(int)$s['tierLevel'].'</span>'
                      .(isset($surveyPath[$sid]) ? '<span class="svChip svPath" title="Branch of the tree">'.$h($surveyPath[$sid]).'</span>' : '')
                      .($s['active'] ? '' : '<span class="svChip svChipOff">Inactive</span>').'
                    </span>
                    <span class="svNums">
                      <span title="Total support">'.(int)$s['support'].' <small>support</small></span>
                      <span title="Players who supported">'.(int)$s['supporters'].' <small>players</small></span>
                      <span title="Open answers">'.(int)$s['answers'].' <small>answers</small></span>
                    </span>
                    <a href="javascript:;" class="svPlus" aria-label="Details">+</a>
                  </div>
                  <div class="svDetail" hidden>
                    <p class="svQuestion">'.$h($s['Question']).'</p>';

          if ($isRank || !empty($svChoices[$sid])) {
            $max = max(1, (int)($top['support'] ?? 0));
            echo '<div class="svHead"><span>Choice</span><span>Support</span><span>T1</span><span>T2</span><span>T3</span><span></span></div>';
            foreach ($svChoices[$sid] ?? [] as $i => $c) {
              $cid = (int)$c['surveyChoice_ID'];
              echo '<div class="svChoice">
                      <div class="svChoiceRow">
                        <span class="svName"><b>'.($i + 1).'</b>'.$h($c['Title']).(isset($svLore[$svLoreLink[$cid] ?? 0]) ? ' <span class="svChip">Lore: '.$h($svLore[$svLoreLink[$cid]]).'</span>' : '').(isset($svOtherLink[$cid]) ? ' <span class="svChip">'.$h($svOtherLink[$cid][0]).': '.$h($svOtherLink[$cid][1]).'</span>' : '').'</span>
                        <span class="svBar"><span style="width:'.round((int)$c['support'] / $max * 100).'%">'.(int)$c['support'].'</span></span>
                        <span class="svT" title="Supporters at tier 1">'.(int)$c['t1'].'</span>
                        <span class="svT" title="Supporters at tier 2">'.(int)$c['t2'].'</span>
                        <span class="svT" title="Supporters at tier 3">'.(int)$c['t3'].'</span>
                        <a href="javascript:;" class="svPlus svPlusSmall" aria-label="Supporters">+</a>
                      </div>
                      <div class="svSupporters" hidden>
                        <form action="" method="post" class="svLoreForm">
                          <input type="hidden" name="sentSetChoiceLore" value="1">
                          <input type="hidden" name="surveyChoice_ID" value="'.$cid.'">';
              if (($svLoreLink[$cid] ?? 0) > 0 || isset($svOtherLink[$cid])) {
                // linked: show what it is linked to, an empty choiceLink removes the link
                $linkedName = isset($svOtherLink[$cid]) ? $svOtherLink[$cid][0].': '.$svOtherLink[$cid][1] : 'Lore: '.($svLore[$svLoreLink[$cid]] ?? '#'.$svLoreLink[$cid]);
                echo '<span class="svLinked">Linked to <b>'.$h($linkedName).'</b></span>
                          <button type="submit" class="button1 small">Remove link</button>';
              } else {
                echo '<label>Link to <input type="search" class="svLinkSearch" placeholder="Search" autocomplete="off"><select name="choiceLink"><option value="">- Choose -</option>';
                foreach (['Lore' => ['lore', $svLore], 'NPC' => ['npc', $svNpcs], 'Card' => ['card', $svCards]] as $group => $g) {
                  echo '<optgroup label="'.$group.'">';
                  foreach ($g[1] as $lid => $ltitle) { echo '<option value="'.$g[0].':'.$lid.'">'.$h($ltitle).'</option>'; }
                  echo '</optgroup>';
                }
                echo '</select></label>
                          <button type="submit" class="button1 small">Save</button>';
              }
              echo '</form>';
              if (empty($svSupporters[$cid])) {
                echo '<p class="svEmpty">No supporters yet.</p>';
              }
              foreach ($svSupporters[$cid] ?? [] as $sup) {
                echo '<div class="svSup"><span>'.$h($sup['ManagerName']).'</span><span><b>'.(int)$sup['supportNb'].'</b> support</span><span class="svChip">Tier '.(int)$sup['tierLevel'].'</span>
                        '.((($svLoreLink[$cid] ?? 0) > 0 || isset($svOtherLink[$cid]))
                          ? '<form action="" method="post" onsubmit="return confirm(\'Send 1 shard to '.$h(addslashes($sup['ManagerName'])).'?\')"><input type="hidden" name="sentSendShard" value="1"><input type="hidden" name="surveyChoice_ID" value="'.$cid.'"><input type="hidden" name="spiritmanager_ID" value="'.(int)$sup['spiritmanager_ID'].'"><button type="submit" class="button1 small">Send shard</button></form>'
                          : '<button type="button" class="button1 small" disabled title="Link this choice to a lore entry, NPC or card first">Send shard</button>').'</div>';
              }
              echo '  <div class="svNew">
                        <button type="button" class="button1 small svPrefill" data-cat="'.$cat.'" data-type="2" data-title="Best '.$h($c['Title']).'">New Question</button>
                      </div>
                    </div></div>';
            }
          }

          if (!empty($svAnswers[$sid])) {
            echo '<div class="svHead"><span>Answer</span><span>Count</span><span></span><span></span><span></span><span></span></div>';
            foreach ($svAnswers[$sid] as $a) {
              echo '<div class="svChoice"><div class="svChoiceRow svAnsRow">
                      <span class="svName">'.$h($a['textAnswer']).'</span>
                      <span class="svNames">'.$h($a['names']).'</span>
                      <span class="svT"><b>'.(int)$a['n'].'</b></span>
                    </div></div>';
            }
          }

          if (empty($svChoices[$sid]) && empty($svAnswers[$sid])) {
            echo '<p class="svEmpty">Nothing yet.</p>';
          }

          echo '    <div class="svNew">
                      <button type="button" class="button1 small svPrefill" data-cat="'.$cat.'" data-type="2" data-title="">New Question</button>
                    </div>
                  </div>
                </div>';
        }
        echo '</div></div>';

        echo '<script>
          document.querySelectorAll(".menuTab[data-tabs=svov] a").forEach(function(tab){
            tab.addEventListener("click", function(){
              document.querySelectorAll(".menuTab[data-tabs=svov] a").forEach(function(t){ t.classList.toggle("active", t === tab); });
              document.querySelectorAll(".svItem").forEach(function(i){ i.hidden = (tab.dataset.cat !== "0" && i.dataset.cat !== tab.dataset.cat); });
              document.getElementById("svFilter").hidden = true;
            });
          });
          // search box of the Link to select: rebuilds the options that match (the full list is kept on the select)
          document.getElementById("surveyOverview").addEventListener("input", function(e){
            var box = e.target.closest(".svLinkSearch");
            if (!box) { return; }
            var sel = box.parentNode.querySelector("select");
            if (!sel._all) {
              sel._all = Array.prototype.map.call(sel.querySelectorAll("optgroup"), function(g){
                return {label: g.label, opts: Array.prototype.map.call(g.children, function(o){ return [o.value, o.textContent]; })};
              });
            }
            var q = box.value.trim().toLowerCase();
            sel.innerHTML = "<option value=\"\">" + (q ? "- Results -" : "- Choose -") + "</option>";
            sel._all.forEach(function(g){
              var hits = g.opts.filter(function(o){ return !q || o[1].toLowerCase().indexOf(q) !== -1; });
              if (!hits.length) { return; }
              var og = document.createElement("optgroup");
              og.label = g.label;
              hits.forEach(function(o){ var op = document.createElement("option"); op.value = o[0]; op.textContent = o[1]; og.appendChild(op); });
              sel.appendChild(og);
            });
            if (q && sel.options.length > 1) { sel.selectedIndex = 1; }
          });
          document.getElementById("surveyOverview").addEventListener("click", function(e){
            var plus = e.target.closest(".svPlus");
            if (plus) {
              var box = plus.classList.contains("svPlusSmall") ? plus.closest(".svChoice").querySelector(".svSupporters") : plus.closest(".svItem").querySelector(".svDetail");
              box.hidden = !box.hidden;
              plus.classList.toggle("open", !box.hidden);
              return;
            }
            var pre = e.target.closest(".svPrefill");
            if (pre) {
              // fill the New question form of the Content tools
              var f = document.querySelector("#contentTools form input[name=sentAddQuestion]");
              if (!f) { return; }
              f = f.form;
              f.treeNode_ID.value = 0;
              document.getElementById("treeNodeNote").hidden = true;
              f.questionCat.value = pre.dataset.cat;
              f.surveyType.value = pre.dataset.type;
              f.addTitle.value = pre.dataset.title;
              document.getElementById("contentTools").scrollIntoView({behavior: "smooth"});
              f.addQuestion.focus({preventScroll: true});
            }
          });
        </script>';
        




        
        // Question List + Details
        $getSurveyQ = "SELECT s.survey_ID, s.Title, COUNT(sa.textAnswer) AS textAnswer_count 
				    FROM survey s
            LEFT OUTER JOIN surveyanswer sa ON sa.survey_ID = s.survey_ID
				    WHERE 1=1
            GROUP BY s.survey_ID, s.Title
            ORDER BY textAnswer_count DESC
            LIMIT 50
				";
        $resultSurveyQ = mysqli_query($connect, $getSurveyQ);
        $rowCount = 0;
        
        echo '<br><br><table>';
        echo '<tr><td colspan="3">Questions</td></tr>';

        while($row = mysqli_fetch_array($resultSurveyQ)){
          $surveyId = $row['survey_ID'];

          $getQAnswer = "SELECT sa.textAnswer, sa.SpiritManager_ID, sm.ManagerName
                FROM surveyanswer sa
                INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = sa.SpiritManager_ID
                WHERE sa.survey_ID = '$surveyId'
                ORDER BY sa.textAnswer
          ";
          $resultQAnswer = mysqli_query($connect, $getQAnswer);

        	$rowCount++;

          echo '<tr><td>'.$rowCount.'</td>';
          echo '<td>'.$row['Title'].' <a href="" id="btOpenQ">+</a><br>';

          while($rowA = mysqli_fetch_array($resultQAnswer)){
            echo '<span> - '.$rowA['textAnswer'].' - '.$rowA['ManagerName'].'</span><br>';
          }

          echo '</td><td>'.$row['textAnswer_count'].'</td>';
        }

        echo '</table>';
        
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

  /* Branch menu (admin): + on a branch row opens one shared panel under it */
  $('#tree').on('click', '.nodeEditBtn', function(){
    var btn = $(this), li = btn.closest('li'), panel = $('#nodeEdit');
    if (panel.parent().is(li) && !panel.prop('hidden') && panel.data('node') == btn.data('node')) { panel.prop('hidden', true); return; }
    li.children('.row').after(panel);
    panel.data('node', btn.data('node')).data('btn', btn);
    panel.find('input[name=galaxytree_ID]').val(btn.data('node'));
    panel.find('.nodeEditTitle').text(btn.data('title'));
    panel.find('select[name=node_survey_ID]').val(String(btn.data('survey')));
    panel.find('select[name=node_surveyRank_ID]').val(String(btn.data('rank')));
    panel.prop('hidden', false);
  });

  // only the surveys of the branch (and below) in the overview
  $('#nodeShow').click(function(){
    var btn = $('#nodeEdit').data('btn');
    if (!btn) { return; }
    var ids = String(btn.data('subtree') || '').split(',').filter(Boolean);
    var shown = 0;
    $('.svItem').each(function(){
      var show = ids.indexOf(String(this.dataset.sid)) !== -1;
      this.hidden = !show;
      if (show) { shown++; }
    });
    $('.menuTab[data-tabs=svov] a').removeClass('active');
    $('#svFilter').prop('hidden', false).find('span').text(shown ? 'Branch: ' + btn.data('title') + ' (' + shown + ')' : 'No survey in ' + btn.data('title') + ' yet');
    document.getElementById('surveyOverview').scrollIntoView({behavior: 'smooth'});
  });
  $('#svFilterClear').click(function(){ $('.menuTab[data-tabs=svov] a[data-cat="0"]').get(0).click(); });

  // new question for the branch: the form is filled in and the question is attached to the branch when it is created
  $('#nodeNew').click(function(){
    var btn = $('#nodeEdit').data('btn');
    var f = document.querySelector('#contentTools form input[name=sentAddQuestion]');
    if (!btn || !f) { return; }
    f = f.form;
    f.treeNode_ID.value = btn.data('node');
    f.surveyType.value = 2;
    if (btn.data('cat') > 0) { f.questionCat.value = String(btn.data('cat')); }
    f.addTitle.value = 'Best ' + btn.data('title');
    var note = document.getElementById('treeNodeNote');
    note.textContent = 'Will be attached to the branch: ' + btn.data('title');
    note.hidden = false;
    document.getElementById('contentTools').scrollIntoView({behavior: 'smooth'});
    f.questionCat.focus({preventScroll: true});
  });

  const ACCORDION = true;   // true: opening a branch closes its siblings

$('#tree').on('click', '.row.has-kids', function(e){
    if ($(e.target).closest('.nodeEditBtn').length) { return; }
    const $li   = $(this).parent();
    const $kids = $li.children('.children');
    const opening = !$kids.is(':visible');

    if (ACCORDION && opening) {
      $li.siblings().each(function(){
        $(this).children('.children').stop(true, true).slideUp(200);
        $(this).children('.row').find('.toggle').removeClass('open');
      });
    }
    $kids.stop(true, true).slideToggle(200);
    $(this).find('.toggle').toggleClass('open', opening);
  });


</script>


</body>
</html> 
