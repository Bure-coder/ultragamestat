<?php 
	//session_start(); 
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }

  // Buffer the whole page so pages can still redirect with header("Location: ...") after the menu has been printed.
  // Always start our own buffer: a php.ini output_buffering=4096 buffer would flush as soon as 4 KB were printed.
  ob_start();

  // Show PHP errors on the local machine only, never to visitors in production.
  $showErrors = (($_SERVER['HTTP_HOST'] ?? '') === 'localhost') ? 1 : 0;
  ini_set('display_errors', $showErrors);
  ini_set('display_startup_errors', $showErrors);
  error_reporting(E_ALL);
  date_default_timezone_set('America/New_York');

  if ($httpHost == "localhost"){
    $liveSetting = 0;
  }else{
    $liveSetting = 1;
  }

  // DB connection info
  if ( $liveSetting == 0 ){
    $host_name = "127.0.0.1";
    $database = "ultragamestat";
    $user_name = "root";
    $password = "";

    $indexPage = "indexLive.php";
  }else{
    $host_name = 'db5018219768.hosting-data.io';
    $database = 'dbs14433334';
    $user_name = 'dbu230721';
    $password = 'burezaazerub!0093db';

    $indexPage = "index.php";
  }

  $connect = new mysqli($host_name, $user_name, $password, $database);

  // Functions, constants and lookup tables (rarity, stars, tokens, levels, power, upgrades ...)
  require_once __DIR__.'/functions.php';
  require_once __DIR__.'/trivia.php';
  require_once __DIR__.'/bibbage.php';
  require_once __DIR__.'/mining.php';
  require_once __DIR__.'/mapExplore.php';
  require_once __DIR__.'/adminTools.php';
  require_once __DIR__.'/rankLists.php';
  require_once __DIR__.'/account.php';
  require_once __DIR__.'/character.php';


  if ( isset($_GET["uuid"]) ){
    if ( loginWithUuid($connect, $_GET["uuid"]) ){
      $managerId = $_SESSION["ManagerId"];
    }
  }

  // Login popup form. Wrong ids are limited to 5 tries per 15 minutes per session.
  if ( isset($_POST["sentLogin"]) ){
    $now = time();
    $fails = array_filter($_SESSION["loginFails"] ?? [], function($t) use ($now){ return $t > $now - 900; });

    if ( count($fails) >= 5 ){
      $_SESSION["loginError"] = "Too many tries. Please wait a few minutes.";
    }else if ( isset($_POST["loginName"]) && $_POST["loginName"] !== '' ){
      // username + password (module/account.php, which also counts the failed tries per username and per IP)
      $msg = accountLogin($connect, $_POST["loginName"], $_POST["loginPassword"] ?? '');
      if ( $msg === '' ){ $fails = []; unset($_SESSION["loginError"]); }
      else{ $_SESSION["loginError"] = $msg; $fails[] = $now; }
    }else if ( loginWithUuid($connect, $_POST["loginUuid"] ?? '') ){
      $fails = [];
      unset($_SESSION["loginError"]);
    }else{
      $fails[] = $now;
      $_SESSION["loginError"] = "Unknown ID. Check it and try again.";
    }

    $_SESSION["loginFails"] = $fails;
    header("Location: /".ltrim($_SERVER["REQUEST_URI"], "/")); // same page, always a relative path
    exit;
  }

  // Guests can only log in: ignore every other form so no handler runs without a player.
  if ( !isset($_SESSION["ManagerId"]) ){
    $_POST = array_intersect_key($_POST, ["sentLogin" => 1, "loginUuid" => 1, "loginName" => 1, "loginPassword" => 1]);
  }


	// Rankings Action

  // Special tokens (Arena, BattleCard, Survey, BattleSpirit, C-Token, Request) refill over time
  $autoTokenInfo = [];
  $arenaTokenInfo = ['qty' => 0, 'max' => 0, 'next' => 0];
  $battleCardTokenInfo = $arenaTokenInfo;
  if ( isset($_SESSION["ManagerId"]) ){
    $autoTokenInfo = regenAutoTokens($connect, $_SESSION["ManagerId"]);
    $arenaTokenInfo = $autoTokenInfo[TOKEN_ARENA];
    $battleCardTokenInfo = $autoTokenInfo[TOKEN_BATTLECARD];
  }

  // Clan Feud: choose the category of the round /////////
  if ( isset($_POST["feudPickCat"]) && isset($_GET["surveyAct"]) ){
    $feudStepId = (int)$_GET["surveyAct"];
    feudPickCategory($connect, $_SESSION["ManagerId"], $feudStepId, $_POST["feudPickCat"]);
    header("Location: rankings.php?surveyAct=$feudStepId");
    exit;
  }

  // Trivia Master: start a run / answer the question of the run (module/trivia.php) /////////
  if ( isset($_SESSION["ManagerId"]) && isset($_GET["surveyAct"]) && (isset($_POST["triviaStart"]) || isset($_POST["triviaAnswer"])) ){
    $triviaStepId = (int)$_GET["surveyAct"];
    $triviaMsg = isset($_POST["triviaStart"])
      ? triviaStart($connect, (int)$_SESSION["ManagerId"], $triviaStepId)
      : triviaAnswer($connect, (int)$_SESSION["ManagerId"], $triviaStepId, (int)($_POST["triviaRun"] ?? 0), (string)$_POST["triviaAnswer"]);
    if ($triviaMsg !== '' && empty($_SESSION["triviaResult"])){ $_SESSION["toast"] = $triviaMsg; }
    header("Location: rankings.php?surveyAct=$triviaStepId");
    exit;
  }

  // Sent Survey /////////
  if ( isset($_POST["sentSurvey"]) ){
    $surveyId = (int)$_POST["sentSurvey"];
    $surveyAnswer = mysqli_real_escape_string($connect, $_POST["surveyAnswer"]);
    $managerId = $_SESSION["ManagerId"];
    $isFeud = (int)$_POST["isFeud"];

    if ( isset($_GET["surveyCat"]) ){
      $filterSurveyCat = (int)$_GET["surveyCat"];
    }else{
      $filterSurveyCat = 4; //default: Game
    }

    // survey activities use their own token type, ranking categories may use a special token
    $surveyTokenType = isset($_GET["surveyAct"]) ? activityTokenType($connect, (int)$_GET["surveyAct"]) : rankingTokenType($filterSurveyCat);

    if ( getTokenQty($connect, $managerId, $surveyTokenType) < 1 ){
      $_SESSION["toast"] = "Not enough tokens.";
      header("Location: ".(isset($_GET["surveyAct"]) ? "rankings.php?surveyAct=".(int)$_GET["surveyAct"] : "rankings.php?surveyCat=$filterSurveyCat"));
      exit;
    }

    // Clan Feud: validated against the 3 surveys offered in the session, score saved in gfeudround
    if ( $isFeud && isset($_GET["surveyAct"]) ){
      $feudStepId = (int)$_GET["surveyAct"];
      $feudMsg = feudSubmit($connect, $managerId, $feudStepId, $surveyId, $_POST["surveyAnswer"]);
      if ($feudMsg !== ''){
        addPlayerExp($managerId, 1, 1, $surveyTokenType, $connect);
        $_SESSION["toast"] = $feudMsg;
      }
      header("Location: rankings.php?surveyAct=$feudStepId");
      exit;
    }

    $getSurveyInfo = "SELECT s.survey_ID, s.surveyCat_ID, s.surveyType_ID, s.tierLevel
          FROM survey s
          WHERE s.survey_ID = '$surveyId'
          ";
    $resultSurveyInfo = mysqli_query($connect, $getSurveyInfo);
    $rowSurveyInfo = mysqli_fetch_array($resultSurveyInfo);

    $queryAddSurveyAnswer = "INSERT INTO surveyanswer (`survey_ID`, `spiritmanager_ID`, `textAnswer`, `isFeud`) 
            VALUES ('$surveyId', '$managerId', '$surveyAnswer', '$isFeud');";
    $resultAddSurveyAnswer = mysqli_query($connect, $queryAddSurveyAnswer);
    
    
    //Add $managerId, $addAmount, $tokenAmount, $tokenType, $connect
    $addExpResult = addPlayerExp($managerId, 1, 1, $surveyTokenType, $connect);

    if ( isset($_GET["surveyAct"]) ){
      $surveyActId = (int)$_GET["surveyAct"];
      header("Location: rankings.php?surveyAct=$surveyActId");

    }else{
      header("Location: rankings.php?surveyCat=$filterSurveyCat");
    }

    
  }


	// Sent Survey Ranking /////////
  if ( isset($_GET["surveyCat"]) ){
    $filterSurveyCat = (int)$_GET["surveyCat"];
  }else{
    $filterSurveyCat = 4; //default: Game
  }

  if ( isset($_POST["sentSurveyRank"]) ){
    $surveyAnswerId = (int)$_POST["sentSurveyRank"];
    $managerId = $_SESSION["ManagerId"];
    $tokenNb = 1;
    $supportNb = 1;

    $tokenTypeId = rankingTokenType($filterSurveyCat);

    if ( getTokenQty($connect, $managerId, $tokenTypeId) < $tokenNb ){
      $_SESSION["toast"] = "Not enough tokens.";
      header("Location: rankings.php?surveyCat=$filterSurveyCat");
      exit;
    }


    $getSupportCheck = "SELECT galaxySurveySupport_ID, SpiritManager_ID, surveychoice_ID, tokenNb, supportNb
      FROM galaxysurveysupport
      WHERE SpiritManager_ID = $managerId AND surveychoice_ID = $surveyAnswerId";
    $resultSupportCheck = mysqli_query($connect, $getSupportCheck);
    $rowSupportCheck = mysqli_fetch_array($resultSupportCheck);
    

    if ( isset($rowSupportCheck["galaxySurveySupport_ID"]) == 0 ){
      $queryAddSurveySupport = "INSERT INTO galaxysurveysupport (`surveychoice_ID`, `spiritmanager_ID`, `tokenNb`, `supportNb`) 
            VALUES ('$surveyAnswerId', '$managerId', '$tokenNb', '$supportNb');";
      $resultAddSurveySupport = mysqli_query($connect, $queryAddSurveySupport);

    }else{
      $NbToken = $rowSupportCheck['tokenNb']+1;
      $NbSupport = $rowSupportCheck['supportNb']+1;

      $queryUpdateSupport = "UPDATE galaxysurveysupport SET tokenNb = $NbToken, supportNb = $NbSupport, DateEdit = NOW()
                          WHERE surveychoice_ID = $surveyAnswerId AND SpiritManager_ID = $managerId;";
      $resultUpdateSupport = mysqli_query($connect, $queryUpdateSupport);

    }

    //Add $managerId, $addAmount, $tokenAmount, $tokenType, $connect
    $addExpResult = addPlayerExp($managerId, 1, 1, $tokenTypeId, $connect);

    header("Location: rankings.php?surveyCat=$filterSurveyCat");
  }


  if ( isset($_POST["sentSurveyUpgrade"]) ){
    $upgradeError = upgradeRankChoice($connect, $_SESSION["ManagerId"], $_POST["surveyChoice"] ?? 0, $_POST["upgradeRank"] ?? 0);
    if ( $upgradeError != '' ){ $_SESSION["toast"] = $upgradeError; }

    header("Location: rankings.php?surveyCat=$filterSurveyCat");
    exit;
  }

  // NPC star upgrade: the result window is shown once on the next rankings page
  if ( isset($_POST["sentUpgradeNpc"]) ){
    $upgradeNpc = upgradeNpcStar($connect, $_SESSION["ManagerId"], $_POST["sentUpgradeNpc"]);

    if ( isset($upgradeNpc['error']) ){
      $_SESSION["toast"] = $upgradeNpc['error'];
    }else{
      $_SESSION["npcStarResult"] = $upgradeNpc + ['npcId' => (int)$_POST["sentUpgradeNpc"]];
    }

    header("Location: rankings.php?surveyCat=$filterSurveyCat");
    exit;
  }

  // Confirm
  if ( isset($_POST["sentUpradeConfirm"]) ){
    $surveyChoiceId = (int)$_POST["upradeConfirmId"];
    $managerId = $_SESSION["ManagerId"];

    $queryUpdateSupport = "UPDATE galaxysurveysupport SET alertMsg = 0, DateEdit = NOW()
                          WHERE surveychoice_ID = $surveyChoiceId AND SpiritManager_ID = $managerId;";
    $resultUpdateSupport = mysqli_query($connect, $queryUpdateSupport);

    header("Location: rankings.php?surveyCat=$filterSurveyCat");
  }


  // Add ArenaBattle /////////
  if ( isset($_POST["sentArenaBattle"]) ){
    $managerId = $_SESSION["ManagerId"];
    $battleId = (int)$_POST["sentArenaBattle"];
    

    // The opponent must be a real, eligible player, and the player can't have an unfinished battle
    $resultOpp = mysqli_query($connect, "SELECT SpiritManager_ID FROM spiritmanager
                                         WHERE SpiritManager_ID = $battleId AND SpiritManager_ID != ".(int)$managerId."
                                         AND Active = 1 AND galaxycard_ID != 0");
    $resultOpen = mysqli_query($connect, "SELECT galaxycardbattle_ID FROM galaxycardbattle
                                          WHERE active = 1 AND battleStatus IN (1,2) AND challenger_ID = ".(int)$managerId);

    if ( mysqli_num_rows($resultOpen) > 0 ){
      $_SESSION["toast"] = "Finish your current battle first.";
      header("Location: battle.php");
      exit;
    }

    if ( mysqli_num_rows($resultOpp) < 1 ){
      $_SESSION["toast"] = "This opponent is not available.";
      header("Location: battle.php");
      exit;
    }

    // Spend 1 BattleCard token first (atomic: only succeeds while Qty > 0), no token = no battle
    if ( !spendToken($connect, $managerId, TOKEN_BATTLECARD) ){
      $_SESSION["toast"] = "Not enough BattleCard tokens.";
      header("Location: battle.php");
      exit;
    }

    $queryAddBattle = "INSERT INTO galaxycardbattle (`challenger_ID`, `spiritmanager_ID`) 
            VALUES ('$managerId', '$battleId');";
    $resultAddBattle = mysqli_query($connect, $queryAddBattle);


    //Add exp
    $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbToken
          FROM spiritmanager sm
          WHERE sm.SpiritManager_ID = '$managerId'
          ";
    $resultUserExp = mysqli_query($connect, $getUserExp);
    $rowUserExp = mysqli_fetch_array($resultUserExp);

    $newExp = $rowUserExp["nbExp"]+1;


    $queryUpdateUser = "UPDATE spiritmanager 
                        SET DateUpdated = now() 
                            ,nbExp = $newExp
                        WHERE SpiritManager_ID = $managerId;";
    $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

    header("Location: battle.php");
  }

  // ArenaBattle Step 2 /////////
  if ( isset($_POST["sentArenaBattleStep2"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $battleId = (int)$_POST["sentArenaBattleStep2"];
    $charId = (int)$_POST["sentChar"];

    // the card must belong to the player (at least 1 shard of it)
    $resultOwn = mysqli_query($connect, "SELECT SUM(Qty) AS qty FROM gshardjctmanager
                                         WHERE spiritmanager_ID = $managerId AND galaxyshard_ID = $charId");
    $rowOwn = mysqli_fetch_assoc($resultOwn);

    if ( $charId > 0 && $rowOwn && (int)$rowOwn['qty'] > 0 ){
      // only your own battle, and only while it is waiting for a fighter (status 1)
      $queryUpdateBattle = "UPDATE galaxycardbattle 
                  SET DateEdit = now() 
                              ,galaxycard_ID = $charId
                              ,battleStatus = 2
                          WHERE galaxycardbattle_ID = $battleId AND challenger_ID = $managerId
                          AND battleStatus = 1 AND active = 1;";
      $resultUpdateBattle = mysqli_query($connect, $queryUpdateBattle);
    }

    header("Location: battle.php");
    exit;
  }


  // ArenaBattle Step 3 /////////
  if ( isset($_POST["sentArenaBattleStep3"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $battleId = (int)$_POST["sentArenaBattleStep3"];

    // Only your own battle waiting for its fight (status 2). The result is computed here with the same rules
    // as the page replay (arenaBuildBattle): nothing the page posts decides the winner.
    $resultBattle = mysqli_query($connect, "SELECT gcb.spiritmanager_ID, gcb.galaxycard_ID AS myCardId, gcb.DateCreated,
                                                   sm.galaxycard_ID AS oppCardId
                                            FROM galaxycardbattle gcb
                                            INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gcb.spiritmanager_ID
                                            WHERE gcb.galaxycardbattle_ID = $battleId AND gcb.challenger_ID = $managerId
                                            AND gcb.battleStatus = 2 AND gcb.active = 1");
    $rowBattle = mysqli_fetch_assoc($resultBattle);

    if ( $rowBattle ){
      $battle = arenaBuildBattle($connect, $battleId, $managerId, (int)$rowBattle['spiritmanager_ID'],
                                 (int)$rowBattle['myCardId'], (int)$rowBattle['oppCardId'], $rowBattle['DateCreated']);

      if ( $battle ){
        $winnerId = 0; // draw
        if ($battle['winner'] == 'my') { $winnerId = $managerId; }
        if ($battle['winner'] == 'opp') { $winnerId = (int)$rowBattle['spiritmanager_ID']; }

        $queryUpdateBattle = "UPDATE galaxycardbattle 
                    SET DateEdit = now() 
                                ,winningManager_ID = $winnerId
                                ,battleStatus = 3
                            WHERE galaxycardbattle_ID = $battleId AND challenger_ID = $managerId AND battleStatus = 2;";
        $resultUpdateBattle = mysqli_query($connect, $queryUpdateBattle);
        stationGuideFinish($connect, $managerId, AREA_ARENA, 'Tutorial complete! Win duels to earn experience, credits and shards.');
      }
    }

    header("Location: battle.php");
    exit;
  }


  // Hero Battle (engine + handlers)
  require __DIR__.'/heroBattle.php';

  // UnderStation dungeon (engine + JSON actions)
  require __DIR__.'/underDungeon.php';

  // Player notices (bell menu of the sticky bar)
  require __DIR__.'/playerNotice.php';
  require __DIR__.'/feedback.php';
  feedbackHandle($connect);
  accountHandle($connect);
  charHandle($connect);
  accountNoticeEnsure($connect, $_SESSION['ManagerId'] ?? 0);
  require __DIR__.'/missions.php';

  // Guild raid (bomb + fight actions)
  require __DIR__.'/guildRaid.php';

  // Probe Launcher (JSON action)
  require __DIR__.'/probe.php';

  // Story chapter "Into the UnderStation": Floor 0 (JSON actions)
  require_once __DIR__.'/underStory.php';
  underStoryHandle($connect);
  rankListHandle($connect);

  // Shards sent by an admin: given when the player opens the notice in the bell menu
  require __DIR__.'/shardLog.php';
  playerNoticeHandle($connect);
  missionHandle($connect);

  // Codex research (JSON action)
  require __DIR__.'/codexResearch.php';

  // Summon /////////
  if ( isset($_POST["sentSummonCard"]) ){
    $managerId = $_SESSION["ManagerId"];
    $summonType = summonTypes($connect, max(1, (int)($_POST["addSummonId"] ?? 1)))[0] ?? null;   // unknown or inactive type: no summon
    if ( !$summonType ){ $_POST["sentSummonCard"] = 0; }
  }
  if ( !empty($_POST["sentSummonCard"]) ){
    $rowSummonCard = summonPick($connect, $summonType);
    if ( !$rowSummonCard ){ $rowSummonCard = ['galaxycard_ID' => 0, 'cardName' => '', 'tierLevel' => 1]; $summonType['tokenCost'] = PHP_INT_MAX; }   // empty card pool: nothing is taken
    $rarity = (int)$rowSummonCard['tierLevel'];
    $rarityName = $RarityArray[$rarity];

    $itemCardId = $rowSummonCard['galaxycard_ID'];
    $itemCardName = $rowSummonCard['cardName'];

    $getSummonCheck = "SELECT g.SpiritManager_ID, g.Qty, g.totalClaim
        FROM gsummon g
        WHERE SpiritManager_ID = $managerId AND galaxycard_ID = $itemCardId";
    $resultSummonCheck = mysqli_query($connect, $getSummonCheck);
    $rowSummonCheck = mysqli_fetch_assoc($resultSummonCheck);


    $getAllSummonCheck = "SELECT g.gsummon_ID, g.Qty, g.totalClaim, SUM(g.totalClaim) as allTotalClaim
        FROM gsummon g
        WHERE galaxycard_ID = $itemCardId";
    $resultAllSummonCheck = mysqli_query($connect, $getAllSummonCheck);
    $rowAllSummonCheck = mysqli_fetch_assoc($resultAllSummonCheck);


    if ($resultSummonCheck->num_rows > 0) {
      $itemTotalClaim = $rowSummonCheck['totalClaim'];
    }else{
      $itemTotalClaim = 1;
    }

    if (isset($rowAllSummonCheck['allTotalClaim'])) {
      $itemAllTotalClaim = $rowAllSummonCheck['allTotalClaim'];
    }else{
      $itemAllTotalClaim = 0;
    }

    $itemAllTotalClaim++;


    $tokenTypeId = (int)$summonType['galaxytokentype_ID'];
    $tokenCost = (int)$summonType['tokenCost'];
    $getToken = "SELECT gjm.Qty, gjm.qtyMax
      FROM gtokenjctmanager gjm
      WHERE gjm.SpiritManager_ID = $managerId AND gjm.galaxytokentype_ID = $tokenTypeId";
    $resultToken = mysqli_query($connect, $getToken);
    $rowToken = mysqli_fetch_assoc($resultToken);

    $newToken = $rowToken["Qty"]-$tokenCost;

    if ($rowToken["Qty"] >= $tokenCost) {
      if ( isset($rowSummonCheck["SpiritManager_ID"]) == 0 ){
        $NbSummonPrev = 0;
        $NbSummon = 1;

        $queryCardSummon = "INSERT INTO gsummon (`galaxycard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`, `nbSummoned`) 
                    VALUES ('$itemCardId', '$managerId', '$NbSummon', 1, $itemAllTotalClaim);";
        $resultCardSummon = mysqli_query($connect, $queryCardSummon);

        $resultCardTxt = "You got your first $rarityName $itemCardName !<br>$itemCardName Card #$itemTotalClaim out of $itemAllTotalClaim!";
      }else{
        $NbSummonPrev = $rowSummonCheck['Qty'];
        $NbSummon = $rowSummonCheck['Qty']+1;
        $NbTotalClaim = $rowSummonCheck['totalClaim']+1;

        $queryCardSummon = "UPDATE gsummon SET Qty = $NbSummon, totalClaim = $NbTotalClaim, pending = 1, DateLastClaim = NOW() 
                            WHERE galaxycard_ID = $itemCardId AND SpiritManager_ID = $managerId;";
        $resultCardSummon = mysqli_query($connect, $queryCardSummon);

        $resultCardTxt = "You got a $rarityName $itemCardName !<br>$itemCardName Card #$itemTotalClaim out of $itemAllTotalClaim!";
      }

      /*Update Token*/
      $queryUpdateToken = "UPDATE gtokenjctmanager SET Qty = $newToken 
                         WHERE galaxytokentype_ID = $tokenTypeId AND SpiritManager_ID = $managerId;";
      $resultUpdateToken = mysqli_query($connect, $queryUpdateToken);
    }

    /*print_r($rowSummonCard);
    print_r($rowSummonCheck);
    print_r($resultCardTxt);*/
    
    
    //header("Location: index.php");
  }

  if ( isset($_POST["sentSummonClaim"]) ){
    $managerId = $_SESSION["ManagerId"];
    $summonClaimId = (int)$_POST["addSummonClaimId"];

    $querySummonClaim = "UPDATE gsummon SET pending = 0, DateLastClaim = NOW() 
                          WHERE galaxycard_ID = $summonClaimId AND SpiritManager_ID = $managerId;";
    $resultSummonClaim = mysqli_query($connect, $querySummonClaim);
  }
  // /Summon


  //Story Select Origin ------------------------------------------------------------------
  /* Loot boxes (drawer): claim / open.
     Handled here, before any output, then redirected (Post/Redirect/Get): the page reloads with the new
     credits/tokens, and refreshing can't repeat the action. The result popup waits in the session
     and is shown by module/drawer.php. */
  /* Claims the free box $itemId for the player (same rules as the Claim Free Box button): returns the text of the result */
  function lootBoxClaim($connect, $managerId, $itemId) {
    $managerId = (int)$managerId;
    $itemId = (int)$itemId;
      $getLootBoxCheck = "SELECT lbjm.gLootboxJctManager_ID, lbjm.Qty, lbjm.totalClaim, lbjm.DateNextClaim, 
                                 glb.tierLevel, glb.Name, glb.galaxytokentype_ID
        FROM glootboxjctmanager lbjm
        LEFT JOIN galaxylootbox glb ON glb.galaxylootbox_ID = lbjm.galaxylootbox_ID
        WHERE lbjm.SpiritManager_ID = $managerId AND lbjm.galaxylootbox_ID = $itemId";
      $resultLootBoxCheck = mysqli_query($connect, $getLootBoxCheck);
      $rowLootBoxCheck = mysqli_fetch_array($resultLootBoxCheck);

      $getLootBoxInfo = "SELECT glb.tierLevel, glb.Name, glb.galaxylootboxCat_ID, glb.nbHour, glb.lootAmount, glb.minCredit, glb.maxCredit, glb.galaxytokentype_ID
        FROM galaxylootbox glb
        WHERE glb.galaxylootbox_ID = $itemId";
      $resultLootBoxInfo = mysqli_query($connect, $getLootBoxInfo);
      $rowLootBoxInfo = mysqli_fetch_array($resultLootBoxInfo);

      $itemCatId = $rowLootBoxInfo["galaxylootboxCat_ID"];
      $boxName = $rowLootBoxInfo['Name'];
      $boxTier = $rowLootBoxInfo['tierLevel'];
      $NbHourNextClain = $rowLootBoxInfo['nbHour']*$boxTier;

      $boxLootAmount = $rowLootBoxInfo['lootAmount'];
      $boxMinCredit = $rowLootBoxInfo['minCredit'];
      $boxMaxCredit = $rowLootBoxInfo['maxCredit'];
      $boxTokenTypeId = $rowLootBoxInfo['galaxytokentype_ID'];


      if ( isset($rowLootBoxCheck["gLootboxJctManager_ID"]) ){
        $remClaim = strtotime($rowLootBoxCheck['DateNextClaim']) - time();
      }

      
      if ( isset($rowLootBoxCheck["gLootboxJctManager_ID"]) == 0 ){
        $queryAddLootBox = "INSERT INTO glootboxjctmanager (`galaxylootbox_ID`, `spiritmanager_ID`, `DateNextClaim`, `Qty`, `totalClaim`) 
                    VALUES ('$itemId', '$managerId', DATE_ADD(NOW(), INTERVAL $NbHourNextClain HOUR), '1', '1');";
        $resultAddLootBox = mysqli_query($connect, $queryAddLootBox);

        $resultAddText = "You claimed $boxName!";

      }else{
        $NbItem = $rowLootBoxCheck['Qty']+1;
        $NbItemTotal = $rowLootBoxCheck['totalClaim']+1;

        if($remClaim <= 0){
          $queryUpdateLootBox = "UPDATE glootboxjctmanager 
                              SET Qty = $NbItem, totalClaim = $NbItemTotal, 
                                  DateLastClaim = NOW(), DateNextClaim = DATE_ADD(NOW(), INTERVAL $NbHourNextClain HOUR)
                              WHERE galaxylootbox_ID = $itemId AND SpiritManager_ID = $managerId;";
          $resultUpdateLootBox = mysqli_query($connect, $queryUpdateLootBox);

          $resultAddText = "You claimed $boxName";
        }else{
          $resultAddText = "You can't claim this box right now.";
        }

      }

      //Ressource box
      if ( isset($rowLootBoxCheck["gLootboxJctManager_ID"]) == 0 || (isset($rowLootBoxCheck["gLootboxJctManager_ID"]) && $remClaim <= 0) ){

        if($itemCatId == 2){

          //Add exp / token
          $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbToken
                FROM spiritmanager sm
                WHERE sm.SpiritManager_ID = '$managerId'
                ";
          $resultUserExp = mysqli_query($connect, $getUserExp);
          $rowUserExp = mysqli_fetch_array($resultUserExp);

          $newExp = $rowUserExp["nbExp"] + 1;
          $newToken = $rowUserExp["nbToken"] + $boxLootAmount;
          

          $queryUpdateUser = "UPDATE spiritmanager 
                              SET DateUpdated = now() 
                                  ,nbExp = $newExp
                                  ,nbToken = $newToken
                              WHERE SpiritManager_ID = $managerId;";
          $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);
          

          $resultAddText = "You received 3 Tokens!";
        }

        if($itemCatId == 3){

          //Add credits
          $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbCredit
                FROM spiritmanager sm
                WHERE sm.SpiritManager_ID = '$managerId'
                ";
          $resultUserExp = mysqli_query($connect, $getUserExp);
          $rowUserExp = mysqli_fetch_array($resultUserExp);

          $addCredit = rand($boxMinCredit,$boxMaxCredit);

          $newExp = $rowUserExp["nbExp"]+1;
          $newRessource = $rowUserExp["nbCredit"]+$addCredit;
          

          $queryUpdateUser = "UPDATE spiritmanager 
                              SET DateUpdated = now() 
                                  ,nbExp = $newExp
                                  ,nbCredit = $newRessource
                              WHERE SpiritManager_ID = $managerId;";
          $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);
          

          $resultAddText = "You received $addCredit Credits!";
        }

        if($itemCatId == 4){

          $tokenTypeId = $boxTokenTypeId;
          $tokenQtyMax = 10;

          //Add special tokens
          $getTokenCheck = "SELECT gtokenjctmanager_ID, Qty, qtyMax, totalNb
            FROM gtokenjctmanager
            WHERE SpiritManager_ID = $managerId AND galaxytokentype_ID = $tokenTypeId";
          $resultTokenCheck = mysqli_query($connect, $getTokenCheck);
          $rowTokenCheck = mysqli_fetch_array($resultTokenCheck);
          

          if ( isset($rowTokenCheck["gtokenjctmanager_ID"]) == 0 ){
            $NbToken = $boxLootAmount;

            $queryAddToken = "INSERT INTO gtokenjctmanager (`galaxytokentype_ID`, `spiritmanager_ID`, `Qty`, `qtyMax`, `totalNb`) 
                        VALUES ('$tokenTypeId', '$managerId', '$NbToken', '$tokenQtyMax', '$NbToken');";
            $resultAddToken = mysqli_query($connect, $queryAddToken);
          }else{
            $NbToken = $rowTokenCheck['Qty']+$boxLootAmount;
            $NbTotalClaim = $rowTokenCheck['totalNb']+$boxLootAmount;

            if ($NbToken > $rowTokenCheck['qtyMax']) {
              $NbToken = $rowTokenCheck['qtyMax'];
            }

            $queryUpdateToken = "UPDATE gtokenjctmanager SET Qty = $NbToken, totalNb = $NbTotalClaim, DateLastClaim = NOW() 
                                WHERE galaxytokentype_ID = $tokenTypeId AND SpiritManager_ID = $managerId;";
            $resultUpdateToken = mysqli_query($connect, $queryUpdateToken);
          }


        }

      }else{
        $resultAddText = "You can't claim this box right now.";
      }

    return $resultAddText;
  }

  if ( isset($_SESSION["ManagerId"]) && ( isset($_POST["sentAddLootBox"]) || isset($_POST["sentClaimAllLootBoxes"]) || isset($_POST["sentOpenLootBox"]) ) ){
    $managerId = $_SESSION["ManagerId"];
    $lootPopup = '';

    if ( isset($_POST["sentAddLootBox"]) ){
      $itemId = (int)$_POST["addLootBoxId"];

      $resultAddText = lootBoxClaim($connect, $managerId, $itemId);

      $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
              <div class="ctnCardDetail boxAlert">
                <h3>'.$resultAddText.'</h3>
                <a href="javascript:;" class="button1 small btLootOk">Confirm</a>
              </div>
            </div>';

    }

    // Claim all: every free box that is ready, the results in one window
    if ( isset($_POST["sentClaimAllLootBoxes"]) ){
      $lines = [];
      $resultAllBoxes = mysqli_query($connect, "SELECT glb.galaxylootbox_ID FROM galaxylootbox glb WHERE glb.Active = 1 AND glb.hidden = 0 ORDER BY glb.galaxylootbox_ID");
      while ( $resultAllBoxes && ($rowBox = mysqli_fetch_assoc($resultAllBoxes)) ){
        $boxId = (int)$rowBox['galaxylootbox_ID'];
        $resultNext = mysqli_query($connect, "SELECT DateNextClaim FROM glootboxjctmanager WHERE SpiritManager_ID = ".(int)$managerId." AND galaxylootbox_ID = $boxId");
        $rowNext = $resultNext ? mysqli_fetch_assoc($resultNext) : null;
        if ( $rowNext && strtotime($rowNext['DateNextClaim']) - time() > 0 ){ continue; }   // not ready yet
        $lines[] = lootBoxClaim($connect, $managerId, $boxId);
      }
      $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
              <div class="ctnCardDetail boxAlert">
                '
                .( $lines ? '<h3>You claimed '.count($lines).' box'.(count($lines) > 1 ? 'es' : '').'</h3><ul class="boxAlertList"><li>'.implode('</li><li>', array_map('htmlspecialchars', $lines)).'</li></ul>'
                          : '<h3>Nothing to claim right now.</h3>' ).'
                <a href="javascript:;" class="button1 small btLootOk">Confirm</a>
              </div>
            </div>';
    }

    if ( isset($_POST["sentOpenLootBox"]) ){
      $itemId = (int)$_POST["openLootBoxId"];

      $getLootBoxCheck = "SELECT lbjm.gLootboxJctManager_ID, lbjm.Qty, lbjm.totalOpen, glb.tierLevel, glb.Name
        FROM glootboxjctmanager lbjm
        LEFT JOIN galaxylootbox glb ON glb.galaxylootbox_ID = lbjm.galaxylootbox_ID
        WHERE lbjm.SpiritManager_ID = $managerId AND lbjm.galaxylootbox_ID = $itemId";

      $resultLootBoxCheck = mysqli_query($connect, $getLootBoxCheck);
      $rowLootBoxCheck = mysqli_fetch_array($resultLootBoxCheck);

      $lootBoxQty = $rowLootBoxCheck["Qty"];
      $lootBoxTotalOpen = $rowLootBoxCheck["totalOpen"];
      $lootBoxTier = $rowLootBoxCheck["tierLevel"];
      $lootBoxName = $rowLootBoxCheck["Name"];


      if ( $lootBoxQty > 0 ){
        $getCardLootBoxContent = "SELECT gc.galaxyCard_ID, gc.cardName
          FROM galaxycard gc
          WHERE gc.Active = 1 AND tierLevel = $lootBoxTier
          ORDER BY RAND()
          LIMIT 1
          ";

        $resultCardLootBoxContent = mysqli_query($connect, $getCardLootBoxContent);
        $rowCardLootBoxContent = mysqli_fetch_array($resultCardLootBoxContent);

        $itemCardId = $rowCardLootBoxContent['galaxyCard_ID'];
        $itemCardName = $rowCardLootBoxContent['cardName'];

        $getShardCheck = "SELECT gShardJctManager_ID, Qty, totalClaim
          FROM gshardjctmanager
          WHERE SpiritManager_ID = $managerId AND galaxyshard_ID = $itemCardId";
        $resultShardCheck = mysqli_query($connect, $getShardCheck);
        $rowShardCheck = mysqli_fetch_array($resultShardCheck);

        //print_r($getShardCheck);
        // echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

        $resultOpenLootBoxTxt = "You opened a $lootBoxName !";

        if ( isset($rowShardCheck["gShardJctManager_ID"]) == 0 ){
          $NbShardPrev = 0;
          $NbShard = 2;

          $queryOpenLootBox = "INSERT INTO gshardjctmanager (`galaxyshard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`) 
                      VALUES ('$itemCardId', '$managerId', '$NbShard', 1);";
          $resultOpenLootBox = mysqli_query($connect, $queryOpenLootBox);

          $resultCardTxt = "You got your first $itemCardName Shard!";
        }else{
          $NbShardPrev = $rowShardCheck['Qty'];
          $NbShard = $rowShardCheck['Qty']+2;
          $NbTotalClaim = $rowShardCheck['totalClaim']+1;

          $queryUpdateShard = "UPDATE gshardjctmanager SET Qty = $NbShard, totalClaim = $NbTotalClaim, DateLastClaim = NOW() 
                              WHERE galaxyshard_ID = $itemCardId AND SpiritManager_ID = $managerId;";
          $resultUpdateShard = mysqli_query($connect, $queryUpdateShard);

          $resultCardTxt = "You got $itemCardName Shards!";
        }

        $lootBoxQty = $lootBoxQty-1;
        $lootBoxTotalOpen = $lootBoxQty+1;

        $queryUpdateLootBox = "UPDATE glootboxjctmanager SET Qty = $lootBoxQty, totalOpen = $lootBoxTotalOpen, DateLastOpen = NOW() 
                            WHERE galaxylootbox_ID = $itemId AND SpiritManager_ID = $managerId;";
        $resultUpdateLootBox = mysqli_query($connect, $queryUpdateLootBox);
        
        
        //Add exp
  		  $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbToken
  				FROM spiritmanager sm
  				WHERE sm.SpiritManager_ID = '$managerId'
				";
        $resultUserExp = mysqli_query($connect, $getUserExp);
        $rowUserExp = mysqli_fetch_array($resultUserExp);

        $newExp = $rowUserExp["nbExp"]+1;

        $queryUpdateUser = "UPDATE spiritmanager 
                            SET DateUpdated = now() ,nbExp = $newExp
                            WHERE SpiritManager_ID = $managerId;";
        $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);


        $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
                <div class="ctnCardDetail boxAlert">
                  <h3>'.$resultOpenLootBoxTxt.'</h3>
                  <h4>'.$resultCardTxt.'</h4>
                  
                  <div class="cardItem cardSmall cardShard" style="background-image: url(DATA/CARD/'.$itemCardId.'_tn.jpg);">
                    <div class="cardName">'.$itemCardName.'</div>
                    <div class="cardPerk shardQty">'.$NbShardPrev.' '.arrowSvg().' '.$NbShard.'</div>
                  </div>
                  <a href="javascript:;" class="button1 small btLootOk">Confirm</a>
                </div>
              </div>';
    
      }else{
        $resultOpenLootBoxTxt = "You don't have any boxes left.";

        $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
                <div class="ctnCardDetail boxAlert">
                  <h3>'.$resultOpenLootBoxTxt.'</h3>
                  <a href="javascript:;" class="button1 small btLootOk">Confirm</a>
                </div>
              </div>';
      }


    }

    $_SESSION["lootPopup"] = $lootPopup;
    header("Location: /".ltrim($_SERVER["REQUEST_URI"], "/")); // same page, always a relative path
    exit;
  }


  if ( isset($_POST["selectOriginId"]) ){
    $managerId = $_SESSION["ManagerId"];
    $itemId = (int)$_POST["selectOriginId"];
    $characterName = mysqli_real_escape_string($connect, trim($_POST["characterName"]));
    
    $queryUpdateUser = "UPDATE spiritmanager 
                        SET DateUpdated = now() 
                            ,galaxyOrigin_ID = $itemId
                            ,ManagerName = '$characterName'
                            ,storyProgress = GREATEST(storyProgress, 1)
                        WHERE SpiritManager_ID = $managerId;";
    $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

    header("Location: story.php");
  }


  /* Story choice. The pick is saved (gstorychoicejctmanager), its rewards are given once, and storyProgress
     only moves on when the chapter has nothing left to show (no reply to this choice and no main block after it). */
  if ( isset($_POST["selectStoryChoiceId"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $itemId = (int)$_POST["selectStoryChoiceId"];

    // galaxystorychoice.galaxylore_ID (sql/story_codex_unlock.sql) = the lore / faction shard a choice gives; 0 until the column exists
    $resultLoreCol = mysqli_query($connect, "SHOW COLUMNS FROM galaxystorychoice LIKE 'galaxylore_ID'");
    $loreColSql = ($resultLoreCol && mysqli_num_rows($resultLoreCol) > 0) ? "gsc.galaxylore_ID" : "0 AS galaxylore_ID";
    $resultStoryChoice = mysqli_query($connect, "SELECT gsc.galaxystorychoice_ID, gsc.galaxystory_ID, gsc.galaxyskill_ID, gsc.galaxycard_ID, $loreColSql,
            gs.galaxystoryCat_ID, gs.Tier
      FROM galaxystorychoice gsc
      INNER JOIN galaxystory gs ON gs.galaxystory_ID = gsc.galaxystory_ID
      WHERE gsc.Active = 1 AND gs.Active = 1 AND gsc.galaxystorychoice_ID = $itemId");
    $rowStoryChoice = mysqli_fetch_assoc($resultStoryChoice);

    // only for the chapter the player is really in (a replayed or forged choice does nothing)
    $choiceQuestCat = $rowStoryChoice ? questChapterLive($connect, $managerId) : 0;
    if ($rowStoryChoice && ((int)$rowStoryChoice['Tier'] == currentStoryProgress($connect, $managerId) || ($choiceQuestCat > 0 && (int)$rowStoryChoice['galaxystoryCat_ID'] == $choiceQuestCat))) {
      $choiceStoryId = (int)$rowStoryChoice['galaxystory_ID'];
      $skillId = (int)$rowStoryChoice['galaxyskill_ID'];
      $cardId = (int)$rowStoryChoice['galaxycard_ID'];
      $choiceCat = (int)$rowStoryChoice['galaxystoryCat_ID'];
      $choiceTier = (int)$rowStoryChoice['Tier'];

      // Remember the pick (table: sql/gstorychoicejctmanager.sql). Rewards only when it is a new pick.
      $isNewChoice = false;
      try {
        mysqli_query($connect, "INSERT IGNORE INTO gstorychoicejctmanager (`galaxystory_ID`, `galaxystorychoice_ID`, `SpiritManager_ID`)
                                VALUES ($choiceStoryId, $itemId, $managerId);");
        $isNewChoice = (mysqli_affected_rows($connect) == 1);
      } catch (mysqli_sql_exception $e) {
        // table missing: the story still works, the pick just is not remembered
        $isNewChoice = true;
      }

      if ($isNewChoice) {
        // what the Codex had before this reward (to tell the player what just opened)
        $codexWasOpen = codexUnlocked($connect, $managerId, currentStoryProgress($connect, $managerId));
        $kindsBefore = codexShardKinds($connect, $managerId);
        $codexNews = [];

        //Skill exp+
        if ($skillId != 0){
          $resultSkillName = mysqli_query($connect, "SELECT Name FROM galaxyskill WHERE galaxyskill_ID = $skillId");
          $rowSkillName = mysqli_fetch_assoc($resultSkillName);
          $skillLabel = $rowSkillName['Name'] ?? 'Skill';

          $_SESSION["toast"] = addSkillExp($managerId, $skillId, $skillLabel, $connect); // shown once as a toast
        }

        //Card (shows up in the drawer's summon popup)
        if ($cardId != 0){
          grantStoryCard($connect, $managerId, $cardId);
          $resultCardName = mysqli_query($connect, "SELECT cardName FROM galaxycard WHERE galaxycard_ID = $cardId");
          $rowCardName = $resultCardName ? mysqli_fetch_assoc($resultCardName) : null;
          $codexNews[] = ['name' => $rowCardName['cardName'] ?? 'New card', 'section' => 'Cards', 'sectionNew' => !$codexWasOpen];
        }

        //Lore / faction shard (shows the codex popup; opens the Lore or Factions section the first time)
        $loreId = (int)($rowStoryChoice['galaxylore_ID'] ?? 0);
        if ($loreId != 0){
          $given = giveLoreShards($connect, $managerId, $loreId, 1);
          if ($given) {
            $kindKey = ($given['kind'] == 'Factions') ? 'faction' : 'lore';
            $codexNews[] = ['name' => $given['title'], 'section' => $given['kind'], 'sectionNew' => !$kindsBefore[$kindKey]];
          }
        }

        if ($codexNews) { $_SESSION["codexPopup"] = $codexNews; }
      }

      // Is there more to play in this chapter? A reply to this pick, or a main block after the block of this choice.
      $resultMore = mysqli_query($connect, "SELECT COUNT(*) AS n
        FROM galaxystory gs
        WHERE gs.Active = 1 AND gs.galaxystoryCat_ID = $choiceCat AND gs.Tier = $choiceTier
          AND ( gs.replyToChoice_ID = $itemId OR (gs.replyToChoice_ID = 0 AND gs.galaxystory_ID > $choiceStoryId) )");
      $rowMore = mysqli_fetch_assoc($resultMore);

      if ($rowMore['n'] == 0) {
        if ($choiceQuestCat > 0 && $choiceCat == $choiceQuestCat) {   // the Survey Quest chapter does not move storyProgress
          questChapterFinish($connect, $managerId, $choiceCat);
        } else {
          mysqli_query($connect, "UPDATE spiritmanager SET DateUpdated = now(), storyProgress = GREATEST(storyProgress, ".($choiceTier + 1).")
                                  WHERE SpiritManager_ID = $managerId;");
        }
      }
    }

    header("Location: story.php");
  }

  /* Replay: record a pick that was never saved (older choices, or made before the table existed).
     Only for a chapter the player already finished, no rewards, nothing else changes. */
  if ( isset($_POST["sentRecordChoice"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $itemId = (int)$_POST["recordChoiceId"];

    $resultRecord = mysqli_query($connect, "SELECT gsc.galaxystory_ID, gs.galaxystoryCat_ID, gs.Tier
      FROM galaxystorychoice gsc
      INNER JOIN galaxystory gs ON gs.galaxystory_ID = gsc.galaxystory_ID
      WHERE gsc.Active = 1 AND gs.Active = 1 AND gsc.galaxystorychoice_ID = $itemId");
    $rowRecord = mysqli_fetch_assoc($resultRecord);
    $recordCat = 0;

    if ($rowRecord && (int)$rowRecord['Tier'] < currentStoryProgress($connect, $managerId)) {
      $recordCat = (int)$rowRecord['galaxystoryCat_ID'];

      try {
        // the unique key (player, scene) keeps an existing pick untouched
        mysqli_query($connect, "INSERT IGNORE INTO gstorychoicejctmanager (`galaxystory_ID`, `galaxystorychoice_ID`, `SpiritManager_ID`)
                                VALUES (".(int)$rowRecord['galaxystory_ID'].", $itemId, $managerId);");
      } catch (mysqli_sql_exception $e) { }
    }

    header("Location: story.php".($recordCat ? "?cat=$recordCat" : ""));
  }

  // End of a chapter that has no choice on its last block: the player confirms and storyProgress moves on
  if ( isset($_POST["sentStoryFinish"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $finishCat = (int)$_POST["storyCat"];

    $resultFinish = mysqli_query($connect, "SELECT MAX(Tier) AS tier FROM galaxystory WHERE Active = 1 AND galaxystoryCat_ID = $finishCat");
    $rowFinish = mysqli_fetch_assoc($resultFinish);

    if ($finishCat > 0 && $finishCat == questChapterLive($connect, $managerId)) {
      questChapterFinish($connect, $managerId, $finishCat);
    } else if ($rowFinish && $rowFinish['tier'] !== null && (int)$rowFinish['tier'] == currentStoryProgress($connect, $managerId)) {
      mysqli_query($connect, "UPDATE spiritmanager SET DateUpdated = now(), storyProgress = GREATEST(storyProgress, ".((int)$rowFinish['tier'] + 1).")
                              WHERE SpiritManager_ID = $managerId;");
    }

    header("Location: story.php");
  }


  // Guided tutorial skipped or finished from the page (module/guide.js)
  if ( isset($_POST["sentGuideDone"]) && isset($_SESSION["ManagerId"]) ){
    $guideBit = (int)$_POST["sentGuideDone"];
    if (in_array($guideBit, [AREA_ARENA, AREA_ARCHIVES, AREA_DRONE])) { stationGuideFinish($connect, (int)$_SESSION["ManagerId"], $guideBit); }
    echo 'ok'; exit;
  }

  // Main Plaza (story.php): going to a place of the station opens that part of the game, then sends the player there. The place is a story
  // choice with a stationArea (sql/story_plaza.sql); the scene must be the one the player is on.
  if ( isset($_POST["sentPlazaGo"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $pages = [1 => ['battle.php', AREA_ARENA], 2 => ['codex.php', AREA_ARCHIVES], 3 => ['galaxymap.php', AREA_DRONE], 4 => ['story.php?talk=stats'.(!empty($_POST['roam']) ? '&roam=1' : ''), 0]];   // stationArea value => [page, area bit]
    $target = 'story.php';
    try {
      $resultPlaza = mysqli_query($connect, "SELECT gsc.stationArea FROM galaxystorychoice gsc INNER JOIN galaxystory gs ON gs.galaxystory_ID = gsc.galaxystory_ID
                                             WHERE gsc.Active = 1 AND gs.Active = 1 AND gsc.stationArea > 0 AND gsc.galaxystorychoice_ID = ".(int)$_POST["sentPlazaGo"]."
                                               AND (gs.Tier = ".currentStoryProgress($connect, $managerId)." OR ".(freeRoamOpen($connect, $managerId) ? '1' : '0')."=1)");
      $rowPlaza = $resultPlaza ? mysqli_fetch_assoc($resultPlaza) : null;
      if ($rowPlaza && isset($pages[(int)$rowPlaza['stationArea']])) {
        $placeArea = (int)$rowPlaza['stationArea'];
        // the Stats Master only talks to a player that has been to a place of the station
        if ($placeArea != 4 || (stationAreas($connect, $managerId) & (AREA_ARENA | AREA_ARCHIVES | AREA_DRONE)) || freeRoamOpen($connect, $managerId)) {
          if ($pages[$placeArea][1] > 0) { stationAreaAdd($connect, $managerId, $pages[$placeArea][1]); }
          $target = $pages[$placeArea][0];
        }
      }
    } catch (mysqli_sql_exception $e) { }
    header("Location: ".$target);
    exit;
  }

  // Stats Master: after the starter survey he gives the Survey Quest (the story Activities list opens with it)
  if ( isset($_POST["sentStatsQuest"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $spec = statsSpecialty($connect, $managerId);
    if ($spec > 0 && statsStarterDone($connect, $managerId, $spec)) { stationAreaAdd($connect, $managerId, AREA_SURVEYQUEST); }
    header("Location: story.php".(!empty($_POST['roam']) ? '?roam=1' : ''));
    exit;
  }

  // Battle Spirits bet: credits on a fighter (an upgraded choice) for its next fight. The credits are spent now; the payout comes with the fight results.
  if ( isset($_POST["sentSurveyBet"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $betChoiceId = (int)$_POST["sentSurveyBet"];
    $betAmount = (int)($_POST["betAmount"] ?? 0);
    $betMsg = "Could not place the bet.";
    $betSurveyId = 0;

    if (in_array($betAmount, [25, 50, 100], true)) {
      try {
        $resultBetChoice = mysqli_query($connect, "SELECT sc.Title, sc.survey_ID, (SELECT gss.tierLevel FROM galaxysurveysupport gss WHERE gss.surveychoice_ID = sc.surveyChoice_ID AND gss.spiritmanager_ID = $managerId LIMIT 1) AS myTier
                                                   FROM surveychoice sc INNER JOIN survey s ON s.survey_ID = sc.survey_ID
                                                   WHERE sc.surveyChoice_ID = $betChoiceId AND s.surveyCat_ID = 7 AND s.active = 1");
        $rowBetChoice = $resultBetChoice ? mysqli_fetch_assoc($resultBetChoice) : null;

        if ($rowBetChoice) { $betSurveyId = (int)$rowBetChoice['survey_ID']; }
        if ($rowBetChoice && (int)$rowBetChoice['myTier'] >= 2) {
          $resultBetOpen = mysqli_query($connect, "SELECT 1 FROM gsurveybet WHERE spiritmanager_ID = $managerId AND surveychoice_ID = $betChoiceId AND status = 0");
          if ($resultBetOpen && mysqli_num_rows($resultBetOpen) > 0) {
            $betMsg = "You already have a bet on this fighter.";
          } else {
            // spend the credits in one query (only while the player has them), then save the bet
            mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit - $betAmount WHERE SpiritManager_ID = $managerId AND nbCredit >= $betAmount");
            if (mysqli_affected_rows($connect) == 1) {
              try {
                mysqli_query($connect, "INSERT INTO gsurveybet (spiritmanager_ID, surveychoice_ID, amount) VALUES ($managerId, $betChoiceId, $betAmount)");
                $betMsg = "Bet placed: $betAmount credits on ".$rowBetChoice['Title'].".";
              } catch (mysqli_sql_exception $e) {
                mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $betAmount WHERE SpiritManager_ID = $managerId");   // the bet was not saved: refund
              }
            } else {
              $betMsg = "Not enough credits.";
            }
          }
        } else {
          $betMsg = "Upgrade this fighter to place a bet.";
        }
      } catch (mysqli_sql_exception $e) { }
    }

    $_SESSION["toast"] = $betMsg;
    header("Location: rankings.php?surveyCat=7".($betSurveyId > 0 ? "&open=".$betSurveyId : ""));   // the survey of the bet stays open, like after a support
    exit;
  }

  // Stats Master: learn about a topic (a ranking category) once the Survey Quest is taken
  if ( isset($_POST["sentStatsTopic"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $topic = (int)$_POST["sentStatsTopic"];
    $target = 'story.php';
    if (isset(STATS_TOPICS[$topic]) && statsSpecialty($connect, $managerId) > 0 && (stationAreas($connect, $managerId) & AREA_SURVEYQUEST)) {
      mysqli_query($connect, "UPDATE spiritmanager SET statsCats = statsCats | ".(1 << ($topic - 1))." WHERE SpiritManager_ID = $managerId");
      $target = 'rankings.php?surveyCat='.(int)STATS_TOPICS[$topic][1];
    }
    header("Location: ".$target);
    exit;
  }

  // Stats Master: the specialty picks the ranking category that opens, with its starter survey
  if ( isset($_POST["sentStatsSpecialty"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $spec = (int)$_POST["sentStatsSpecialty"];
    $target = 'story.php';
    if (isset(STATS_SPECIALTIES[$spec]) && statsSpecialty($connect, $managerId) == 0
        && (stationAreas($connect, $managerId) & (AREA_ARENA | AREA_ARCHIVES | AREA_DRONE))) {
      // the specialty opens Rankings; 3 tokens to support the starter survey and a few more choices
      mysqli_query($connect, "UPDATE spiritmanager SET statsSpecialty = $spec, nbToken = nbToken + 3 WHERE SpiritManager_ID = $managerId AND statsSpecialty = 0");
      stationAreaAdd($connect, $managerId, AREA_RANKINGS);
      $target = 'rankings.php?surveyCat='.(int)STATS_SPECIALTIES[$spec][1];
    }
    header("Location: ".$target);
    exit;
  }


  // Activity /////////
  if ( isset($_POST["sentActivityStep"]) ){
    $managerId = $_SESSION["ManagerId"];
    $activityStepId = (int)$_POST["sentActivityStep"];
    $activityId = (int)$_POST["activityId"];
    $progressLvl = 1;

    $getActivityCheck = "SELECT gam.galaxyactivitystep_ID, gam.spiritmanager_ID
        FROM  gactivityjctmanager gam
        WHERE SpiritManager_ID = $managerId AND galaxyactivitystep_ID = $activityStepId";
    $resultActivityCheck = mysqli_query($connect, $getActivityCheck);
    $rowActivityCheck = mysqli_fetch_assoc($resultActivityCheck);

    //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


    if ($resultActivityCheck->num_rows == 0) {

      $queryActivity = "INSERT INTO gactivityjctmanager (`galaxyactivity_ID`, `galaxyactivitystep_ID`, `spiritmanager_ID`) 
                    VALUES ('$activityId', '$activityStepId', '$managerId');";
      $resultActivity = mysqli_query($connect, $queryActivity);

      //echo "new $managerId activty step $activityStepId";

    }else{

      $queryActivity = "UPDATE gactivityjctmanager SET progressLvl = $progressLvl, DateEdit = NOW() 
                        WHERE galaxyactivitystep_ID = $activityStepId AND SpiritManager_ID = $managerId;";
      //$resultActivity = mysqli_query($connect, $queryActivity);

      //echo "update $managerId activty step $activityStepId";
    }

  }


  if ( isset($_POST["sentCheckAct"]) ){
    $managerId = $_SESSION["ManagerId"];
    $activityStepId = (int)$_POST["activityStepId"];

    $getActivityInfo = "SELECT gas.galaxyactivity_ID, gas.surveyCat_ID, gas.surveyType_ID, gas.tierLevel, gas.minProgress, gas.maxProgress, gas.title, gas.descr

                        ,(SELECT COUNT(sa.surveyanswer_ID) 
                          FROM surveyanswer sa 
                          LEFT JOIN survey s ON s.survey_ID = sa.survey_ID
                          WHERE sa.spiritmanager_ID = '$managerId' 
                          AND s.surveyCat_ID = gas.surveyCat_ID AND s.surveyType_ID = gas.surveyType_ID AND s.tierLevel = gas.tierLevel
                        ) as SurveyProgress

      FROM  galaxyactivitystep gas
      WHERE galaxyactivitystep_ID = $activityStepId";
    $resultActivityInfo = mysqli_query($connect, $getActivityInfo);
    $rowActivityInfo = mysqli_fetch_assoc($resultActivityInfo);

    $surveyProgress = $rowActivityInfo['SurveyProgress'];
    $maxProgress = $rowActivityInfo['maxProgress'];
    $minProgress = $rowActivityInfo['minProgress'];

    $activityId = $rowActivityInfo['galaxyactivity_ID'];
    $newTierLevel = $rowActivityInfo['tierLevel']+1;

    if ($surveyProgress == $maxProgress) {
      echo '<span>You completed all objectives!</span>';

      $queryActivity = "UPDATE gactivityjctmanager SET progressLvl = $surveyProgress, complete = 1, DateEdit = NOW(), DateCompleted = NOW() 
                        WHERE galaxyactivitystep_ID = $activityStepId AND SpiritManager_ID = $managerId AND complete = 0;";
      $resultActivity = mysqli_query($connect, $queryActivity);

      // first completion only: the reward of the step (shown once in a result window)
      if (mysqli_affected_rows($connect) == 1) {
        $questLines = surveyQuestReward($connect, $managerId, $activityStepId);
        if (count($questLines)) { $_SESSION["questReward"] = ['title' => $rowActivityInfo['title'], 'lines' => $questLines]; }
      }

      /*$queryActivityTier = "UPDATE gactivityjctmanager SET tierLevel = $newTierLevel 
                        WHERE galaxyactivity_ID = $activityId AND SpiritManager_ID = $managerId;";
      $resultActivityTier = mysqli_query($connect, $queryActivityTier);*/

      //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
    }

    if (isset($_POST["sentCheckActTier"]) && ($surveyProgress >= $minProgress)) {
      echo '<span>Next Tier Unlocked!</span>';

      $activityNextStepId = (int)$_POST["sentCheckActTier"];

      $queryActivity = "INSERT INTO gactivityjctmanager (`galaxyactivity_ID`, `galaxyactivitystep_ID`, `spiritmanager_ID`) 
                        VALUES ('$activityId', '$activityNextStepId', '$managerId');";
      $resultActivity = mysqli_query($connect, $queryActivity);

      echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
    }

  }


  /* Updrade Hero: unlock a character (first time) or raise its star level (already unlocked) */
  if ( isset($_POST["sentUpdradeHero"]) ){
    $managerId = $_SESSION["ManagerId"];
    $itemId = (int)$_POST["sentUpdradeHero"];

    $getShardCheck = "SELECT gShardJctManager_ID, Qty, totalClaim
      FROM gshardjctmanager
      WHERE SpiritManager_ID = $managerId AND galaxyshard_ID = $itemId";
    $resultShardCheck = mysqli_query($connect, $getShardCheck);
    $rowShardCheck = mysqli_fetch_array($resultShardCheck);

    // Does the player already own this character?
    $getHeroOwned = "SELECT starLevel
      FROM gherojctmanager
      WHERE galaxycard_ID = $itemId AND SpiritManager_ID = $managerId";
    $resultHeroOwned = mysqli_query($connect, $getHeroOwned);
    $rowHeroOwned = mysqli_fetch_array($resultHeroOwned);

    if ($rowShardCheck && $rowHeroOwned) {
      /* Already unlocked: upgrade the star level, never create a second character */
      $starLevel = (int)$rowHeroOwned['starLevel'];

      if ($starLevel < 5) {
        $shardCost = (int)$StarLvlNextShardArray[$starLevel];

        if ($rowShardCheck['Qty'] >= $shardCost) {
          $NbShardNew = $rowShardCheck['Qty'] - $shardCost;

          $queryUpdateShard = "UPDATE gshardjctmanager SET Qty = $NbShardNew
                              WHERE galaxyshard_ID = $itemId AND SpiritManager_ID = $managerId;";
          $resultUpdateShard = mysqli_query($connect, $queryUpdateShard);

          $queryUpgradeStar = "UPDATE gherojctmanager SET starLevel = starLevel + 1
                              WHERE galaxycard_ID = $itemId AND SpiritManager_ID = $managerId;";
          $resultUpgradeStar = mysqli_query($connect, $queryUpgradeStar);
        }
      }

    } else if ($rowShardCheck) {
      /* Not unlocked yet: unlock cost depends on the card's tier */
      $getCardTier = "SELECT tierLevel FROM galaxycard WHERE galaxycard_ID = $itemId";
      $resultCardTier = mysqli_query($connect, $getCardTier);
      $rowCardTier = mysqli_fetch_array($resultCardTier);

      $shardCost = (int)$TierUnlockShardArray[$rowCardTier['tierLevel']];

      if ($shardCost > 0 && $rowShardCheck['Qty'] >= $shardCost) {
        $NbShardNew = $rowShardCheck['Qty'] - $shardCost;

        $queryUpdateShard = "UPDATE gshardjctmanager SET Qty = $NbShardNew
                            WHERE galaxyshard_ID = $itemId AND SpiritManager_ID = $managerId;";
        $resultUpdateShard = mysqli_query($connect, $queryUpdateShard);

        $getHeroInfo = "SELECT h.ghero_ID, h.galaxycard_ID, h.tierLevel, h.basePower, h.health, h.armor, h.damage
              FROM ghero h
              WHERE h.galaxycard_ID = $itemId
              ";
        $resultHeroInfo = mysqli_query($connect, $getHeroInfo);
        $rowHeroInfo = mysqli_fetch_assoc($resultHeroInfo);

        $ghero_ID = $rowHeroInfo['ghero_ID'];
        $galaxycard_ID = $rowHeroInfo['galaxycard_ID'];
        $tierLevel = $rowHeroInfo['tierLevel'];
        $basePower = $rowHeroInfo['basePower'];
        $health = $rowHeroInfo['health'];
        $armor = $rowHeroInfo['armor'];
        $damage = $rowHeroInfo['damage'];

        $queryUnlockHero = "INSERT INTO gherojctmanager (`ghero_ID`, `galaxycard_ID`, `spiritmanager_ID`, `tierLevel`, `basePower`, `health`, `armor`, `damage`) 
                            VALUES ('$ghero_ID', '$galaxycard_ID', '$managerId', '$tierLevel', '$basePower', '$health', '$armor', '$damage');";
        $resultUnlockHero = mysqli_query($connect, $queryUnlockHero);
      }
    }

  }


  if ( isset($_POST["sentUpdateHero"]) ){
    $managerId = $_SESSION["ManagerId"];
    $itemId = (int)$_POST["sentUpdateHero"];

    $queryUpdateHero = "UPDATE gherojctmanager SET alertMsg = 0
                        WHERE galaxycard_ID = $itemId AND SpiritManager_ID = $managerId;";
    $resultUpdateHero = mysqli_query($connect, $queryUpdateHero);
  }


  /* Guild ------------------------------ */
  /* Join a guild (guild search of guild.php) ------------------------------ */
  if ( isset($_POST["sentJoinGuild"]) && isset($_SESSION["ManagerId"]) ){
    $joined = guildJoin($connect, (int)$_SESSION["ManagerId"], (int)$_POST["sentJoinGuild"]);
    $_SESSION["toast"] = is_array($joined) ? $joined['error'] : "You joined ".$joined.".";
    header("Location: guild.php");
    exit;
  }

  /* Super admin on guild.php: view a guild, create a guild, invite a new player into the viewed guild */
  if ( isset($_POST["guildAdmin"]) && isSuperAdmin() ){
    if ( !hash_equals(guildAdminCsrf(), (string)($_POST["csrf"] ?? "")) ) { $_SESSION["toast"] = "Session expired, try again."; header("Location: guild.php"); exit; }
    $act = $_POST["guildAdmin"];
    if ( $act == "view" ){
      $_SESSION["guildView"] = (int)($_POST["guildId"] ?? 0);
    } else if ( $act == "create" ){
      $made = guildAdminCreate($connect, $_POST["guildName"] ?? "", $_POST["guildDescr"] ?? "");
      if ( is_array($made) ){ $_SESSION["toast"] = $made["error"]; }
      else { $_SESSION["guildView"] = $made; $_SESSION["toast"] = "Guild created."; }
    } else if ( $act == "invite" ){
      $vid = guildAdminView($connect);
      $inv = guildAdminInvite($connect, $vid, $_POST["inviteName"] ?? "");
      if ( is_array($inv) && isset($inv["error"]) ){ $_SESSION["toast"] = $inv["error"]; }
      else { $_SESSION["guildInvite"] = ["id" => $inv["id"], "uuid" => $inv["uuid"], "name" => trim((string)($_POST["inviteName"] ?? "")) ?: "New player"]; $_SESSION["toast"] = "Invite created."; }
    }
    header("Location: guild.php"); exit;
  }

  /* Leave the guild (button of guild.php) ------------------------------ */
  if ( isset($_POST["sentLeaveGuild"]) && isset($_SESSION["ManagerId"]) ){
    $left = guildLeave($connect, (int)$_SESSION["ManagerId"]);
    $_SESSION["toast"] = is_array($left) ? $left['error'] : "You left ".$left.".";
    header("Location: guild.php");
    exit;
  }

  /* Guild activities and the public Bibbage question (module/bibbage.php) */
  bibbageHandle($connect);

  /* Golra digging: scan, dig, sell (module/mining.php) */
  miningHandle($connect);

  /* Galaxy map: drone move and mining (module/mapExplore.php) */
  mapHandle($connect);

  /* Rankings > Top Requests: approve a request (same rules as Admin > Request processing), then back to the list */
  if (isset($_POST['sentAdminSurvey']) && isset($_SESSION['ManagerId'])) {
    $_SESSION['toast'] = adminApproveRequest($connect, (int)$_SESSION['ManagerId'], (int)$_POST['sentAdminSurvey']);
    header('Location: rankings.php#topRequests'); exit;
  }


?>

<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <?php
    // tab title: the page name first (tabs cut the end of long titles), same names as the menu
    $tabNames = ['story' => 'Story', 'battle' => 'Battle', 'rankings' => 'Rankings', 'galaxymap' => 'Galaxy Map', 'codex' => 'Codex',
                 'guild' => 'Guild', 'gameLobby' => 'Guild', 'stats' => 'Stats', 'admin' => 'Admin', 'rules' => 'Rules', 'understation' => 'UnderStation'];
    $tabName = $tabNames[basename($_SERVER["PHP_SELF"], ".php")] ?? "";
  ?>
  <script>var ARROW_SVG = <?= json_encode(arrowSvg()); ?>;</script>
  <title><?= $tabName !== '' ? $tabName.' - ' : ''; ?>Burarria Galaxy</title>

  <script src="//ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="js/selectMenu.js" defer></script>
  <script src="js/fitText.js?v=1" defer></script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="module/header.css?v=<?= (int)@filemtime(__DIR__."/header.css"); ?>">

  <link rel="icon" href="img/favicon.png?v=<?= (int)@filemtime(__DIR__."/../img/favicon.png"); ?>" type="image/png">

</head>
<?php
  // The footer (module/footer.php) is added before </body> of whatever page includes this header: the page output is
  // buffered and the footer text is filled in below, once the menu is known.
  $ugsFooterHtml = '';
  ob_start(function($html) use (&$ugsFooterHtml) {
    $pos = strripos($html, '</body>');
    return ($pos === false || $ugsFooterHtml === '') ? $html : substr($html, 0, $pos).$ugsFooterHtml.substr($html, $pos);
  });
?>
<body>

<?php ///////////////////////////////////////////////////////////////////////// 

if ( isset($_SESSION["ManagerId"]) ){
	$managerId = $_SESSION["ManagerId"];
  levelEnergySync($connect, $managerId);              // +1 max energy per player level
  $energyInfo = regenEnergy($connect, $managerId);   // energy refills 1 point every 5 minutes

  $getPlayerInfo = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.nbCredit, sm.nbEnergy, 
      		      sm.nbCredit, sm.nbEnergy, sm.nbToken, sm.nbExp,
  				      go.Name as originName, gop.Name as originNameParent, sm.storyProgress
        FROM spiritmanager sm
        LEFT JOIN galaxyorigin go ON go.galaxyOrigin_ID = sm.galaxyOrigin_ID
        LEFT JOIN galaxyorigin gop ON gop.galaxyOrigin_ID = go.parent_ID

        WHERE sm.SpiritManager_ID = '$managerId'
        ";
  $resultPlayerInfo = mysqli_query($connect, $getPlayerInfo);
  $rowPlayerInfo = mysqli_fetch_array($resultPlayerInfo);


  $getSkillList = "SELECT gjm.galaxyskill_ID, gjm.nbExp, gjm.tierLevel, gs.Name as skillName
    FROM gskilljctmanager gjm
    LEFT JOIN galaxyskill gs ON gs.galaxyskill_ID = gjm.galaxyskill_ID
    WHERE SpiritManager_ID = $managerId";
  $resultSkillList = mysqli_query($connect, $getSkillList);


  $getTokenList = "SELECT gjm.gtokenjctmanager_ID, gjm.galaxytokentype_ID, gjm.Qty, gtt.Name as tokenName
    FROM gtokenjctmanager gjm
    LEFT JOIN galaxytokentype gtt ON gtt.galaxytokentype_ID = gjm.galaxytokentype_ID
    WHERE gjm.SpiritManager_ID = $managerId";
  $resultTokenList = mysqli_query($connect, $getTokenList);

  $getSpecialToken = "SELECT gjm.gtokenjctmanager_ID, gjm.galaxytokentype_ID, gjm.Qty
    FROM gtokenjctmanager gjm
    WHERE gjm.SpiritManager_ID = $managerId AND gjm.galaxytokentype_ID = 1";
  $resultSpecialToken = mysqli_query($connect, $getSpecialToken);
  $rowSpecialToken = mysqli_fetch_array($resultSpecialToken);
  

  $loginUsername = $rowPlayerInfo['ManagerName'];
  $nbCredit = $rowPlayerInfo['nbCredit'];
  $nbToken = $rowPlayerInfo['nbToken'];
  $nbExp = $rowPlayerInfo['nbExp'];

  $storyProgress = $rowPlayerInfo['storyProgress'];

  if ($rowSpecialToken !== null && is_array($rowSpecialToken)) {
    $nbSummonToken = $rowSpecialToken['Qty'];
  } else {
    $nbSummonToken = 0;
  }
  
}else{
  $managerId = 0;
  $loginUsername = "";
  $nbCredit = 100;
  $nbToken = 0;
  $nbExp = 0;
  $nbSummonToken = 0;

  $storyProgress = 0;
}


$currentPage = basename($_SERVER['PHP_SELF'], ".php");

/*$connect = mysql_connect($host,$user,$passwd);
mysql_connect($host,$user,$passwd) or die("erreur de connexion au serveur $host");
mysql_select_db($bdd) or die("erreur de connexion a la base de donnees");*/

$getGuildCheck = "SELECT g.guild_ID, g.Name, g.Descr, g.guildLvl, g.guildExp, g.guildLeader_ID
          FROM guild g
          LEFT JOIN guildjctmanager gjm ON gjm.guild_ID = g.guild_ID
          WHERE g.active = 1 AND gjm.spiritmanager_ID = '$managerId' 
          ";
if ( isSuperAdmin() && ($guildViewId = guildAdminView($connect)) > 0 ){   // the super admin looks at the guild they chose
  $getGuildCheck = "SELECT g.guild_ID, g.Name, g.Descr, g.guildLvl, g.guildExp, g.guildLeader_ID FROM guild g WHERE g.active = 1 AND g.guild_ID = $guildViewId";
}
$resultGuildCheck = mysqli_query($connect, $getGuildCheck);

?>

<script>
  // Click outside any popup (on its dark backdrop) closes it. "alert" popups need an action (e.g. Continue), so they stay.
  document.addEventListener("click", function(e){
    var w = e.target;
    if (w.classList && w.classList.contains("ctnFxdWindow") && !w.classList.contains("alert")) w.style.display = "none";
  });
</script>

<!-- Secondary menu ------------- -->
<script>
// energy timer under the energy value: counts down to the next point (1 every 5 minutes), then adds it
document.addEventListener('DOMContentLoaded', function() {
  var timer = document.getElementById('energyTimer');
  if (!timer) { return; }
  var valEl = document.querySelector('.hudEnergy .hudVal'), max = <?= (int)($energyInfo['max'] ?? ENERGY_MAX); ?>, step = <?= (int)ENERGY_REGEN_SECONDS; ?>;
  var left = parseInt(timer.dataset.next, 10) || 0;
  function energy() { return parseInt(valEl.firstChild.nodeValue, 10) || 0; }
  var txt = document.getElementById('energyTimerTxt');
  function draw() {
    if (left <= 0 || energy() >= max) { timer.style.visibility = 'hidden'; return; }
    timer.style.visibility = 'visible';
    txt.textContent = Math.floor(left / 60) + ':' + ('0' + (left % 60)).slice(-2);
  }
  draw();
  // other scripts (Codex research) tell the new energy: window.dispatchEvent(new CustomEvent('energyChanged', {detail: {energy: 41, next: 300}}))
  window.addEventListener('energyChanged', function(e) {
    valEl.firstChild.nodeValue = e.detail.energy;
    left = (e.detail.energy < max) ? (parseInt(e.detail.next, 10) || step) : 0;
    draw();
  });
  setInterval(function() {
    if (left <= 0) { return; }
    left--;
    if (left <= 0) {
      var e = Math.min(max, energy() + 1);
      valEl.firstChild.nodeValue = e;
      left = (e < max) ? step : 0;
    }
    draw();
  }, 1000);
});
</script>
<?php $playerLv = playerLevelInfo($nbExp); $playerLvPct = (int)round(100 * $playerLv['exp'] / max(1, $playerLv['need'])); ?>
<div class="subMenu" id="subMenu">
  <?php if ($managerId > 0){
    $energy = (int)($rowPlayerInfo['nbEnergy'] ?? 0);
    $energyMaxHud = (int)($energyInfo['max'] ?? ENERGY_MAX);
    $energyClass = ($energy <= $energyMaxHud * 0.2) ? 'crit' : (($energy <= $energyMaxHud * 0.5) ? 'warn' : '');
  ?>
    <div class="hudSeg hudCredits" title="Credits">
      <span class="hudLbl">Credits</span>
      <span class="hudRow"><svg class="hudIcon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="#ffd060"/><circle cx="12" cy="12" r="7" fill="none" stroke="#8a5a00" stroke-width="1.6"/><path d="M12 7.5l3 4.5-3 4.5-3-4.5z" fill="#8a5a00"/></svg><span class="hudVal credits"><?= number_format((int)$nbCredit); ?></span></span>
    </div>
    <div class="hudSeg hudEnergy" title="Energy<?= !empty($energyInfo['next']) ? ' · +1 in '.probeTimeText($energyInfo['next']) : ''; ?>">
      <span class="hudLbl">Energy</span>
      <span class="hudRow"><svg class="hudIcon energyIcon <?= $energyClass; ?>" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13 2 4 14h7l-2 8 11-13h-7z"/></svg><span class="hudVal"><?= $energy; ?><span class="dim"> / <?= $energyMaxHud; ?></span></span></span>
      <span class="energyTimer" id="energyTimer" data-next="<?= (int)($energyInfo['next'] ?? 0); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h12v2h-1v3.5L13.2 12l3.8 4.5V20h1v2H6v-2h1v-3.5l3.8-4.5L7 7.5V4H6z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9.5 18.5h5L12 15.5z" fill="currentColor"/></svg><span id="energyTimerTxt"></span></span>
    </div>
    <div class="hudSeg hudXp" title="<?= (int)$playerLv['exp']; ?> / <?= (int)$playerLv['need']; ?> XP to next level">
      <span class="hudLbl"><span class="playerLv" title="Player level">LV <b id="playerLvNum"><?= (int)$playerLv['level']; ?></b></span><span class="xpTxt"><?= (int)$playerLv['exp']; ?>/<?= (int)$playerLv['need']; ?> XP</span></span>
      <span class="hudBar playerXp"><span class="playerXpFill" id="playerXpFill" style="width: <?= $playerLvPct; ?>%"></span></span>
    </div>
    <div class="hudSeg hudName">
      <?php if (!empty($_SESSION["MainCardId"]) && $_SESSION["MainCardId"] > 0){ ?>
        <div class="cardItem cardAvatar mini" style="background-image: url(DATA/CARD/<?= (int)$_SESSION["MainCardId"]; ?>_tn.jpg);"></div>
      <?php } ?>
      <div class="hudNameInfo">
        <span class="playerName"><?= htmlspecialchars($loginUsername); ?></span>
        <span class="hudPower" title="Total hero power level"><svg viewBox="0 0 24 24" aria-hidden="true"><g fill="currentColor"><path d="M12 23.7l-1.9-5.5V8.3h3.8v9.9z"/><path d="M4.5 7.2l2.3-1.5h10.4l2.3 1.5-1.9 1.5H6.4z"/><rect x="11.1" y="1.2" width="1.8" height="4.7"/><rect x="10.4" y="0.3" width="3.2" height="1.5" rx=".5"/></g><path d="M12 9.8v8.5" stroke="#0d1425" stroke-width=".9"/><path d="M12 5.8l.8.9-.8.9-.8-.9z" fill="#0d1425"/></svg><?= number_format(playerTotalPower($connect, $managerId)); ?></span>
      </div>
    </div>
    <?= missionsMenu($connect, $managerId); ?>
    <?= playerNoticeMenu($connect, $managerId); ?>
    <script>
      /* The XP bar starts where it was on the last page and slides to the current exp (full, then reset, on a level up) */
      (function(){
        var fill = document.getElementById("playerXpFill"), now = {lv: <?= (int)$playerLv['level']; ?>, pct: <?= $playerLvPct; ?>, id: <?= (int)$managerId; ?>}, old = null;
        try { old = JSON.parse(localStorage.getItem("ugsXp")); } catch (e) {}
        try { localStorage.setItem("ugsXp", JSON.stringify(now)); } catch (e) {}
        if (!fill || !old || old.id !== now.id || (old.lv === now.lv && old.pct === now.pct) || old.lv > now.lv) return;
        var levelUp = old.lv < now.lv;
        fill.style.transition = "none";
        fill.style.width = old.pct + "%";
        fill.offsetWidth;
        fill.style.transition = "";
        setTimeout(function(){
          fill.classList.add("gain");
          fill.style.width = (levelUp ? 100 : now.pct) + "%";
          if (levelUp) {
            setTimeout(function(){
              fill.style.transition = "none"; fill.style.width = "0%"; fill.offsetWidth; fill.style.transition = "";
              fill.style.width = now.pct + "%";
              document.getElementById("subMenu").classList.add("levelUp");
              setTimeout(function(){ document.getElementById("subMenu").classList.remove("levelUp"); }, 1800);
            }, 700);
          }
          setTimeout(function(){ fill.classList.remove("gain"); }, 1400);
        }, 350);
      })();
    </script>
  <?php }else{ ?>
    <a href="javascript:;" id="btLogin" class="guestLink">Log in</a>
    <span class="footSoon guestLink" title="Coming soon" aria-disabled="true">Sign up</span>
  <?php } ?>
</div>
<?php
  /* Level-up popup: shown once, on the first page after the level went up (the last level seen is kept in the session) */
  if ($managerId > 0){
    $levelSeen = $_SESSION["levelSeen"][$managerId] ?? null;
    $_SESSION["levelSeen"][$managerId] = $playerLv['level'];
    if ($levelSeen !== null && $playerLv['level'] > $levelSeen){
      $mainCard = (int)($_SESSION["MainCardId"] ?? 0);
      echo upgradeResultWindow('ctnLevelUp', 'Level up!', $loginUsername, 'You reached level '.$playerLv['level'],
                               $mainCard > 0 ? 'DATA/CARD/'.$mainCard.'_tn.jpg' : '', 0, 0, 0, 'tier',
                               'LV '.(int)$levelSeen.' <span class="urArrow">&rarr;</span> LV '.(int)$playerLv['level'],
                               [['Total XP', number_format((int)$nbExp)], ['Next level', (int)$playerLv['need'].' XP']],
                               '<a href="javascript:;" class="button1 small btCloseLevelUp">Continue</a>', false);
      echo '<script>
              (function(){
                var win = document.getElementById("ctnLevelUp");
                function close(){ win.style.display = "none"; }
                win.addEventListener("click", function(e){ if (e.target.closest(".close-btn") || e.target.closest(".btCloseLevelUp")) close(); });
                document.addEventListener("keydown", function(e){ if (e.key === "Escape") close(); });
              })();
            </script>';
    }
  }
?>

<?php if ($managerId <= 0){
  $loginError = $_SESSION["loginError"] ?? '';
  unset($_SESSION["loginError"]);
?>
<!-- Login popup (guests) -->
<div class="ctnFxdWindow <?= ($loginError != '') ? 'alertX' : ''; ?>" id="ctnLogin">
  <div class="ctnCardDetail boxAlert">
    <button type="button" class="close-btn">&times;</button>
    <h3 class="popupTitle">Log in</h3>

    <form action="" method="post" class="formStyle loginForm">
      <input type="hidden" name="sentLogin" value="1">
      <div class="loginByName">
        <input type="text" name="loginName" id="loginName" placeholder="Username" maxlength="30" autocomplete="username" autocapitalize="none" spellcheck="false">
        <input type="password" name="loginPassword" id="loginPassword" placeholder="Password" maxlength="72" autocomplete="current-password">
      </div>
      <div class="loginById" hidden>
        <input type="text" name="loginUuid" id="loginUuid" placeholder="Your unique ID" maxlength="64" autocomplete="off" spellcheck="false" disabled>
      </div>
      <?php if ($loginError != ''){ ?><p class="loginError"><?= htmlspecialchars($loginError); ?></p><?php } ?>
      <button type="submit" class="button1 small">Log in</button>
      <button type="button" class="loginSwitch" id="loginSwitch">Use a tester ID instead</button>
    </form>
  </div>
</div>

<script>
  (function(){
    var win = document.getElementById("ctnLogin"), bt = document.getElementById("btLogin");
    if (!win || !bt) return;
    var byName = win.querySelector(".loginByName"), byId = win.querySelector(".loginById"), sw = document.getElementById("loginSwitch"),
        nameBox = document.getElementById("loginName"), passBox = document.getElementById("loginPassword"), idBox = document.getElementById("loginUuid");
    function showMode(useId){   // one of the two ways to log in at a time; the hidden one is disabled so it is not sent
      byName.hidden = useId; byId.hidden = !useId; nameBox.disabled = passBox.disabled = useId; idBox.disabled = !useId;
      nameBox.required = passBox.required = !useId; idBox.required = useId;
      sw.textContent = useId ? "Use username and password" : "Use a tester ID instead";
      var oldError = win.querySelector(".loginError"); if (oldError) oldError.hidden = true;   // the message belongs to the other way of logging in
      (useId ? idBox : nameBox).focus();
    }
    sw.addEventListener("click", function(){ showMode(!byName.hidden); });
    nameBox.required = passBox.required = true;
    function openLogin(){ win.style.display = "block"; (byName.hidden ? idBox : nameBox).focus(); }
    function closeLogin(){ win.style.display = "none"; }
    bt.addEventListener("click", openLogin);
    win.addEventListener("click", function(e){ if (e.target === win || e.target.closest(".close-btn")) closeLogin(); });
    document.addEventListener("keydown", function(e){ if (e.key === "Escape") closeLogin(); });
  })();
</script>
<?php } ?>

<?php
  $stationAreas = ($managerId ?? 0) > 0 ? stationAreas($connect, $managerId) : 0;
  $codexOpen = codexUnlocked($connect, $managerId ?? 0, $storyProgress) || ($stationAreas & AREA_ARCHIVES) || (isAdmin() && ($managerId ?? 0) > 0);
  // the Guild link: for guild members, and for the players that reached the story chapter where guilds open (and admins)
  $hasGuild = ((isset($resultGuildCheck) && $resultGuildCheck->num_rows > 0) || isAdmin() || (int)$storyProgress >= GUILD_STORY_PROGRESS || (($managerId ?? 0) > 0 && surveyQuestDone($connect, $managerId)));
  $menuLinks = mainMenuLinks($storyProgress, $codexOpen, $hasGuild, $liveSetting, isSuperAdmin(), isAdmin(), isAdmin(), $stationAreas);
  // extra classes of some links: the Story link blinks while a chapter is unfinished (or the story is not started), Rankings while the player has tokens
  // A page that is still locked sends the player back Home (the menu only lists what is open)
  if (($managerId ?? 0) > 0 && pageLocked($currentPage == 'galaxymap' ? 'map' : $currentPage, $menuLinks) && !headers_sent()) {
    header('Location: '.(($liveSetting == 0) ? 'indexLive.php' : 'index.php')); exit;
  }
  $menuExtra = ['story' => (($storyProgress == 0) || storyHasLiveChapter($connect, (int)($managerId ?? 0), (int)$storyProgress)) ? 'notif' : '', 'rankings' => ($nbToken > 0) ? 'notif' : ' ttt', 'guild' => (($managerId ?? 0) > 0 && rankListUnseenCount($connect, $managerId) > 0) ? 'notif' : ''];
?>
<!-- Menu ------------- -->
<div class="mainMenu">
  <?php foreach ($menuLinks as $link){ ?>
    <a href="<?= $link[1]; ?>" class="button1 <?= in_array($currentPage, $link[3]) ? 'active' : ''; ?> <?= $menuExtra[$link[0]] ?? ''; ?>"><?= $link[2]; ?></a>
  <?php } ?>
  <!--<a href="javascript:;" class="button1">Characters</a> -->

  <?php $clock = starDateFormat(starDate($connect, (int)($managerId ?? 0))); ?>
  <div class="datetime-seg">
    <div class="dt-time" id="dtTime"><?= $clock['time']; ?></div>
    <div class="dt-date" id="dtDate"><?= $clock['date']; ?></div>
  </div>
</div>

<?php
  /* Phone menu (CSS shows it under 561px, the .mainMenu row above is hidden there): a bar fixed to the bottom with the main
     places and a "More" button that opens a drawer with the whole menu. */
  $tabIcons = [
    'home'     => '<path d="M3 11 12 3l9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
    'story'    => '<path d="M4 4h7a3 3 0 0 1 3 3v13a2 2 0 0 0-2-2H4zM20 4h-6v14h6z"/>',
    'battle'   => '<path d="M5 3l7 7-2 2-7-7zM19 3l-7 7 2 2 7-7zM9 15l-4 4M15 15l4 4"/>',
    'rankings' => '<path d="M8 21h8M12 17v4M6 4h12v4a6 6 0 0 1-12 0zM6 6H3v1a3 3 0 0 0 3 3M18 6h3v1a3 3 0 0 1-3 3"/>',
    'map'      => '<circle cx="12" cy="12" r="9"/><path d="M12 3v18M3 12h18"/>',
    'guild'    => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>',
    'codex'    => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/>',
    'stats'    => '<path d="M5 21V11M12 21V4M19 21v-7"/>',
    'admin'    => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M5 19l2-2M17 7l2-2"/>',
  ];
  $tabKeys = ['story' => 'Story', 'battle' => 'Battle', 'rankings' => 'Rank', 'map' => 'Map', 'guild' => 'Guild'];
?>
<nav class="mobileTabs" id="mobileTabs" aria-label="Main menu">
  <?php foreach ($menuLinks as $link){ if (!isset($tabKeys[$link[0]])) { continue; } ?>
    <a href="<?= $link[1]; ?>" class="mTab <?= in_array($currentPage, $link[3]) ? 'active' : ''; ?> <?= trim($menuExtra[$link[0]] ?? '') == 'notif' ? 'notif' : ''; ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><?= $tabIcons[$link[0]] ?? ''; ?></svg><span><?= $tabKeys[$link[0]]; ?></span>
    </a>
  <?php } ?>
  <button type="button" class="mTab" id="menuDrawerBtn" aria-controls="menuDrawer" aria-expanded="false">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg><span>More</span>
  </button>
</nav>
<div class="menuDrawer" id="menuDrawer" aria-hidden="true">
  <div class="menuDrawerSheet" role="dialog" aria-label="Menu">
    <div class="menuDrawerHead"><span>Menu</span><button type="button" class="close-btn" id="menuDrawerClose" aria-label="Close">&times;</button></div>
    <div class="menuDrawerClock"><span class="dt-time"><?= $clock['time']; ?></span><span class="dt-date"><?= $clock['date']; ?></span></div>
    <div class="menuDrawerLinks">
      <?php foreach ($menuLinks as $link){ ?>
        <a href="<?= $link[1]; ?>" class="button1 <?= in_array($currentPage, $link[3]) ? 'active' : ''; ?> <?= $menuExtra[$link[0]] ?? ''; ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $tabIcons[$link[0]] ?? '<circle cx="12" cy="12" r="3"/>'; ?></svg><?= $link[2]; ?></a>
      <?php } ?>
    </div>
  </div>
</div>
<script>
  (function(){
    var btn = document.getElementById("menuDrawerBtn"), drawer = document.getElementById("menuDrawer");
    if (!btn || !drawer) return;
    function set(open){ drawer.classList.toggle("open", open); btn.setAttribute("aria-expanded", open ? "true" : "false"); drawer.setAttribute("aria-hidden", open ? "false" : "true"); }
    btn.addEventListener("click", function(){ set(!drawer.classList.contains("open")); });
    drawer.addEventListener("click", function(e){ if (e.target === drawer || e.target.closest("#menuDrawerClose")) set(false); });
    document.addEventListener("keydown", function(e){ if (e.key === "Escape") set(false); });
  })();
</script>

<?php
  ob_start();
  require __DIR__.'/footer.php';
  $ugsFooterHtml = ob_get_clean();
?>
<?php
  /* Drawer (Summon + Loot boxes) on every page. Own scope so its variables never leak into the page. */
  if ($managerId > 0 && $storyProgress >= 1){
    (function() use ($connect, $managerId, $RarityArray) {
      require __DIR__.'/drawer.php';
    })();
  }
?>
<script>
  /* The drawer button is part of the sticky menu: it sits at the left of the bar (and stays fixed beside the drawer while it is open) */
  (function(){
    var btn = document.getElementById("lootDrawerToggle"), bar = document.getElementById("subMenu");
    if (btn && bar) bar.insertBefore(btn, bar.firstChild);
  })();
</script>

<?php
  /* Level up popup (queued by levelEnergySync() in module/functions.php): the energy bar refills while it is open */
  if (!empty($_SESSION["levelUp"]) && $managerId > 0){
    $lu = $_SESSION["levelUp"]; unset($_SESSION["levelUp"]);
    $luFrom = (int)round(100 * (int)$lu['energyBefore'] / max(1, (int)$lu['max']));
?>
<div class="ctnFxdWindow" id="levelUpWin" style="display: block;">
  <div class="ctnCardDetail upgradeResult levelUpResult">
    <button type="button" class="close-btn" aria-label="Close">&times;</button>
    <div class="urLabel">Level up!</div>
    <div class="lvBadge"><span class="lvBadgeLbl">LV</span><b><?= (int)$lu['level']; ?></b></div>
    <div class="lvReward">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13 2 4 14h7l-2 8 11-13h-7z"/></svg>
      <span class="lvRewardName">Max energy</span>
      <b>+<?= (int)$lu['gain']; ?></b>
    </div>
    <div class="lvEnergy">
      <span class="lvBar"><span class="lvFill" id="lvFill" style="width: <?= $luFrom; ?>%"></span></span>
      <span class="lvTxt" id="lvTxt"><?= (int)$lu['energyBefore']; ?> / <?= (int)$lu['max']; ?></span>
    </div>
    <div class="urSub">Energy refilled</div>
    <button type="button" class="button1 small" id="levelUpOk">Continue</button>
  </div>
</div>
<script>
  (function(){
    var win = document.getElementById("levelUpWin"), fill = document.getElementById("lvFill"), txt = document.getElementById("lvTxt");
    var from = <?= (int)$lu['energyBefore']; ?>, to = <?= (int)$lu['max']; ?>;
    function close(){ win.style.display = "none"; }
    win.addEventListener("click", function(e){ if (e.target === win || e.target.closest(".close-btn") || e.target.id === "levelUpOk") close(); });
    document.addEventListener("keydown", function(e){ if (e.key === "Escape") close(); });
    setTimeout(function(){
      fill.style.transition = "width 1.4s ease-out"; fill.style.width = "100%";
      var t0 = performance.now();
      (function tick(now){
        var p = Math.min(1, (now - t0) / 1400);
        txt.textContent = Math.round(from + (to - from) * p) + " / " + to;
        if (p < 1) requestAnimationFrame(tick);
      })(t0);
    }, 700);
  })();
</script>
<?php } ?>

<?php
  /* "New Codex Entry Unlocked" popup (queued by the story choice handler): shown once, after the card claim popup of the drawer is closed */
  if (!empty($_SESSION["codexPopup"]) && $managerId > 0){
    $resultPendingCard = mysqli_query($connect, "SELECT 1 FROM gsummon WHERE spiritmanager_ID = ".(int)$managerId." AND pending = 1 LIMIT 1");
    if (!($resultPendingCard && mysqli_num_rows($resultPendingCard) > 0)){
      $cx = $_SESSION["codexPopup"]; unset($_SESSION["codexPopup"]);
?>
<div class="ctnFxdWindow" id="codexUnlockWin" style="display: block;">
  <div class="ctnCardDetail upgradeResult levelUpResult codexUnlockResult">
    <button type="button" class="close-btn" aria-label="Close">&times;</button>
    <div class="urLabel">New Codex Entry Unlocked</div>
    <svg class="cuIcon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h11a3 3 0 0 1 3 3v15H8a3 3 0 0 1-3-3V3zm3 0v15m0 3a3 3 0 0 1-3-3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
    <?php foreach ($cx as $e){ ?>
      <div class="cuEntry"><b><?= htmlspecialchars($e['name']); ?></b><span><?= htmlspecialchars($e['section']); ?></span></div>
      <?php if (!empty($e['sectionNew'])){ ?>
        <div class="urSub"><?= $e['section'] == 'Cards' ? 'The Codex is now open, starting with its Cards section.' : 'The '.htmlspecialchars($e['section']).' section of the Codex is now open.'; ?></div>
      <?php } ?>
    <?php } ?>
    <button type="button" class="button1 small cuClose">Continue</button>
  </div>
</div>
<script>
  (function(){
    var win = document.getElementById("codexUnlockWin");
    function close(){ win.style.display = "none"; }
    win.addEventListener("click", function(e){ if (e.target === win || e.target.closest(".close-btn") || e.target.closest(".cuClose")) close(); });
    document.addEventListener("keydown", function(e){ if (e.key === "Escape") close(); });
  })();
</script>
<?php } } ?>

<?php
  /* Small toast (e.g. skill exp gained): set $_SESSION["toast"] before a redirect, it is shown once on the next page */
  if (!empty($_SESSION["toast"])){
    echo '<div id="toast" class="toast" role="status">'.htmlspecialchars($_SESSION["toast"]).'</div>
          <script>
            (function(){
              var t = document.getElementById("toast");
              requestAnimationFrame(function(){ t.classList.add("show"); });
              setTimeout(function(){ t.classList.remove("show"); }, 4000);
              t.addEventListener("click", function(){ t.classList.remove("show"); });
            })();
          </script>';
    unset($_SESSION["toast"]);
  }
?>
