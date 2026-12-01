<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/headerGalaxy.php'); 
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }


// Super Admin Insert /////////
if ( isset($_POST["sentAddQuestion"]) ){
  $questionCat = $_POST["questionCat"];
  $addTitle = $_POST["addTitle"];
  $addQuestion = $_POST["addQuestion"];
  $surveyType = $_POST["surveyType"];
  $tierLevel = $_POST["tierLevel"];
  
  $queryAddSurvey = "INSERT INTO survey (`surveyCat_ID`, `surveyType_ID`, `tierLevel`, `Title`, `Question`) 
          VALUES ('$questionCat', '$surveyType', '$tierLevel', '$addTitle', '$addQuestion');";
  $resultAddSurvey = mysqli_query($connect, $queryAddSurvey);
  
  //echo "New Survey: $addQuestion <br/>";
  
  header("Location: index.php");
}

if ( isset($_POST["sentAddChoice"]) ){
  $surveyId = $_POST["surveyId"];
  $addChoice = $_POST["addChoice"];
  $nbPoint = $_POST["nbPoint"];
  $rank = $_POST["rank"];
  
  $queryAddSurvey = "INSERT INTO surveychoice (`survey_ID`, `Title`, `nbPoint`, `rank`) 
          VALUES ('$surveyId', '$addChoice', '$nbPoint', '$rank');";
  $resultAddSurvey = mysqli_query($connect, $queryAddSurvey);
  
  header("Location: index.php");
}

if ( isset($_POST["sentAddPlayer"]) ){
  $addPlayer = $_POST["addPlayer"];
  $addUuid = bin2hex(random_bytes(8));
  
  $queryAddPlayer = "INSERT INTO spiritmanager (`ManagerName`, `uuid`) 
          VALUES ('$addPlayer', '$addUuid');";
  $resultAddPlayer = mysqli_query($connect, $queryAddPlayer);
  
  header("Location: index.php");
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
  
  header("Location: index.php");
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

  header("Location: index.php");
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

  header("Location: index.php");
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
  <table border="0" cellpadding="0" cellspacing="0">
    <tr>
      <td>Name</td>
      <td><?php echo $rowPlayerInfo["ManagerName"]; ?></td>
    </tr>
    <tr>
      <td>Origin</td>
      <td><?php echo $rowPlayerInfo["originNameParent"].' - '.$rowPlayerInfo["originName"]; ?></td>
    </tr>
    <tr>
      <td>Credits</td>
      <td><?php echo $rowPlayerInfo["nbCredit"]; ?></td>
    </tr>
    <tr>
      <td>Energy</td>
      <td><?php echo $rowPlayerInfo["nbEnergy"]; ?> / 100</td>
    </tr>
    <tr>
      <td>Tokens</td>
      <td><?php echo $rowPlayerInfo["nbToken"]; ?></td>
    </tr>
    <tr>
      <td>Exp</td>
      <td><?php echo $rowPlayerInfo["nbExp"]; ?></td>
    </tr>
    <tr>
      <td>Avatar</td>
      <td>
        <?php 
          if ($_SESSION["MainCardId"] > 0){
            echo '<div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.$_SESSION["MainCardId"].'_tn.jpg);"></div>'; 
          }
        ?>
      </td>
    </tr>

  </table>
  <br>

  <?php 
    if ($resultTokenList->num_rows > 0) {
  ?>

    <table border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td><b>Special Tokens</b></td>
        <td></td>
      </tr>

      <?php 
        while($row = mysqli_fetch_array($resultTokenList)){
          echo '<td>'.$row['tokenName'].'</td>
                <td>'.$row['Qty'].'</td>';
          echo '</tr>';
        }
      ?>

    </table>
    <br>

  <?php     
    }
  ?>


  


  <table border="0" cellpadding="0" cellspacing="0">
    <tr>
      <td></td>
      <td>Skills</td>
      <td>Exp</td>
    </tr>

    <?php 
      $rowCount = 1;

      while($row = mysqli_fetch_array($resultSkillList)){
        echo '<tr><td>'.$rowCount.'</td>
            <td>'.$row['skillName'].'</td>
            <td>'.$row['nbExp'].'</td>';
        echo '</tr>';

        $rowCount ++;
      }
      
    ?>

  </table>
  <br>
  

  <?php 


    //admin
    if ( isset($_SESSION["ManagerId"]) && ($_SESSION["ManagerId"] == 7) ){

    /* Influence Map */
    echo '<h2>Influence Map</h2>';


    $getInfluenceMap = "SELECT sc.surveychoice_ID, sc.Title as choiceTitle

                        ,(SELECT SUM(gss.supportNb) 
                          FROM galaxysurveysupport gss
                          WHERE gss.surveychoice_ID = sc.surveychoice_ID
                        ) as SupportCount

            FROM surveychoice sc
            INNER JOIN survey s ON s.survey_ID = sc.survey_ID

            WHERE 1=1 AND s.surveyCat_ID IN (4, 5, 6, 7)

            ORDER BY SupportCount DESC
            LIMIT 20
            ";
    $resultInfluenceMap = mysqli_query($connect, $getInfluenceMap);

    //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


    echo '<table>
        <tr><td colspan="5"><b>Popular Choices</b></td></tr>';

        echo '<tr><td></td><td>Choice</td><td>Support</td><td></td></tr>';

        $rowCount = 0;

        while($row = mysqli_fetch_array($resultInfluenceMap)){
          $rowCount++;
          $nbAnswer = $row['SupportCount'];
          $surveyChoiceId = $row['surveychoice_ID'];

          $getTopSupport = "SELECT gss.surveychoice_ID, gss.SpiritManager_ID, gss.surveychoice_ID, gss.supportNb, gss.tierLevel,
                          sc.Title as choiceTitle, sm.ManagerName

              FROM galaxysurveysupport gss
              INNER JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
              INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.spiritmanager_ID

              WHERE gss.surveychoice_ID = '$surveyChoiceId'

              ORDER BY gss.supportNb DESC
              LIMIT 5
              ";
          $resultTopSupport = mysqli_query($connect, $getTopSupport);

          

          if ($rowCount == 1) {
            if ($nbAnswer > 0) {
              $maxStatValue = $nbAnswer;
            }else{
              $maxStatValue = 1;
            }
          }

          $statWidth = $nbAnswer/$maxStatValue*100;

          echo '<tr>
              <td>'.$rowCount.'</td>
              <td>'.$row['choiceTitle'].'</td>
              <td class="colStatBar"><span class="statBar" style="width:'.$statWidth.'%">'.$nbAnswer.'</span></td>
              <td>';

              if ($nbAnswer >= 3){
                echo '<div class="btIconCtn">
                        <a href="javascript:;" class="button1 small btIcon">+</a>
                        <div class="btSubmenu">';
                          echo '<ul class="listSupporter">';
                            while($row2 = mysqli_fetch_array($resultTopSupport)){
                              echo '<li>'.$row2['ManagerName'].' - '.$row2['supportNb'].'</li>';
                            }
                          echo '</ul>';
                        
                echo '</div>
                    </div>';
              }


            echo '</td></tr>';
        }

      echo '</table><br><br>';


      //Best series
      $getSerieList = "SELECT s.SERIES_ID, s.Name as seriesName

                      ,(SELECT SUM(gss.supportNb) 
                        FROM galaxysurveysupport gss
                        LEFT JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                        WHERE sc.Title LIKE CONCAT('%', s.Name, '%')
                        ORDER BY gss.surveychoice_ID
                      ) as SupportCount

                      ,(SELECT SUM(gss.supportNb) 
                        FROM galaxysurveysupport gss
                        LEFT JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                        WHERE sc.series_ID = s.SERIES_ID
                      ) as DirectSupportCount

            FROM series s

            WHERE 1=1

            ORDER BY SupportCount DESC, DirectSupportCount DESC, seriesName
            LIMIT 20
            ";
    $resultSerieList = mysqli_query($connect, $getSerieList);

    //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


    echo '<table>
        <tr><td colspan="4"><b>Best series</b></td></tr>';

        echo '<tr><td></td><td>Serie</td><td>Support</td><td>Direct</td></tr>';

        $rowCount = 0;

        while($row = mysqli_fetch_array($resultSerieList)){
          $rowCount++;
          $nbAnswer = $row['SupportCount'];
          $nbAnswerD = $row['DirectSupportCount'];
          $surveyChoiceName = $row['seriesName'];

          $getTopSupportS = "SELECT * FROM ( SELECT 
                                                gss.surveychoice_ID, 
                                                gss.SpiritManager_ID, 
                                                gss.supportNb, 
                                                gss.tierLevel, 
                                                sc.Title AS choiceTitle, 
                                                sm.ManagerName,
                                                ROW_NUMBER() OVER(PARTITION BY sm.SpiritManager_ID 
                                            ORDER BY gss.supportNb DESC) as rn

                                            FROM galaxysurveysupport gss 
                                            INNER JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID 
                                            INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.spiritmanager_ID 
                                            WHERE sc.Title LIKE CONCAT('%', '$surveyChoiceName', '%')
                                        ) ranking
                            WHERE rn = 1
                            ORDER BY supportNb DESC 
                            LIMIT 5
            ";
          $resultTopSupportS = mysqli_query($connect, $getTopSupportS);

          
          if ($rowCount == 1) {
            if ($nbAnswer > 0) {
              $maxStatValue = $nbAnswer;
            }else{
              $maxStatValue = 1;
            }
          }

          $statWidth = $nbAnswer/$maxStatValue*100;
          $statWidthD = $nbAnswerD/$maxStatValue*100;

          echo '<tr>
              <td>'.$rowCount.'</td>
              <td>'.$row['seriesName'].'</td>
              <td class="colStatBar"><span class="statBar" style="width:'.$statWidth.'%">'.$nbAnswer.'</span></td>
              <td class="colStatBar"><span class="statBar" style="width:'.$statWidthD.'%">'.$nbAnswerD.'</span></td>
              ';
            echo '</tr>';
        }

      echo '</table><br><br>';








    $getSurveyChoiceT2 = "SELECT gss.surveychoice_ID, gss.SpiritManager_ID, gss.surveychoice_ID, gss.supportNb, gss.tierLevel,
                          sc.Title as choiceTitle, s.Title as surveyTitle

              FROM galaxysurveysupport gss
              INNER JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
              LEFT JOIN survey s ON s.survey_ID = sc.survey_ID

              WHERE gss.spiritmanager_ID = '$managerId' AND gss.tierLevel = 2 AND s.surveyCat_ID IN (4, 5, 6, 7)

              ORDER BY gss.supportNb DESC
              LIMIT 10
              ";
    $resultSurveyChoiceT2 = mysqli_query($connect, $getSurveyChoiceT2);

    $resultSurveyChoiceT3 = mysqli_query($connect, $getSurveyChoiceT2);


      echo '<form id="probeLauchForm" method="post" action="" class="formStyle">
            <input type="hidden" name="sentProbeLauch" value="1">

            <select name="sponsorId" id="sponsorId" required>
              <option value="">- Sponsor -</option>';

            while($rowT3 = mysqli_fetch_array($resultSurveyChoiceT3)){
              echo '<option value="'.$rowT3['surveychoice_ID'].'">'.$rowT3['choiceTitle'].' ('.$rowT3['supportNb'].')</option>';
            }


      echo '</select>
            <button type="submit" id="btProbeLauch" class="button1 small">Confirm</button><br>
          </form>';
    
    

      echo '<table>
        <tr><td colspan="5"><b>Probe Launcher - Tier 2 Choices</b></td></tr>';

        echo '<tr><td></td><td>Name</td><td>Choice</td><td>Support</td><td></td></tr>';

        $rowCount = 0;

        while($row = mysqli_fetch_array($resultSurveyChoiceT2)){
          $rowCount++;

          $nbAnswer = $row['supportNb'];
          $surveyChoiceId = $row['surveychoice_ID'];

          if ($rowCount == 1) {
            if ($nbAnswer > 0) {
              $maxStatValue = $nbAnswer;
            }else{
              $maxStatValue = 1;
            }
          }

          $statWidth = $nbAnswer/$maxStatValue*100;

          echo '<tr>
              <td>'.$rowCount.'</td>
              <td><strong>'.$row['surveyTitle'].'</strong></td>
              <td>'.$row['choiceTitle'].'</td>
              <td class="colStatBar"><span class="statBar tier'.$row['tierLevel'].'" style="width:'.$statWidth.'%">'.$nbAnswer.'</span></td>
              <td>';

              if ($nbAnswer >= 3){
                echo '<div class="btIconCtn">
                        <a href="javascript:;" class="button1 small btIcon">+</a>
                        <div class="btSubmenu">';

                        if ($row['tierLevel'] == 1) {
                          if ($nbCredit >= 25) {
                            echo '<a href="javascript:;" class="button1 small btUpgradeRank" rel="'.$surveyChoiceId.'" data-rank="2">Upgrade Tier (25cr)</a>';
                          }else{
                            echo '<a title="Not enough credits" class="button1 small disabled">Upgrade Tier (25cr)</a>';
                          }
                        }

                        if ($row['tierLevel'] >= 2) {
                          echo '<a href="javascript:;" class="button1 small btSurveyStat" rel="'.$surveyChoiceId.'">Details</a>';
                        }

                echo '  </div>
                      </div>';
              }


            echo '</td></tr>';
        }

      echo '</table><br><br>';

    } //admin


    /* Drawer (Summon + Loot boxes) */
    $lootPopup = '';
    echo '<button type="button" id="lootDrawerToggle" aria-controls="lootDrawer" aria-expanded="false" aria-label="Menu">
            <span class="icoOpen"><i></i><i></i><i></i></span><span class="icoClose">&times;</span>
          </button>
          <div class="container" id="lootDrawer">
          <script>document.body.classList.add("hasDrawer");</script>';

    /* Summon */
    echo '<h2>Summon</h2>';

    $getPendingSummon = "SELECT g.gsummon_ID, g.galaxycard_ID, g.Qty, g.totalClaim, g.nbSummoned,
                         gc.cardName, gc.Cost, gc.Dmg, gc.perk, gc.tierLevel
        FROM gsummon g
        LEFT JOIN galaxycard gc ON gc.galaxycard_ID = g.galaxycard_ID
        WHERE   SpiritManager_ID = $managerId AND pending = 1
        LIMIT 1";

    $resultPendingSummon = mysqli_query($connect, $getPendingSummon);


    if ( $resultPendingSummon->num_rows > 0 ){

      ob_start(); // popup is printed after the drawer (its transform would trap position:fixed)
      echo '<div class="ctnSummonClaimBack"><div class="ctnSummonClaim">';
    
      while($row = mysqli_fetch_array($resultPendingSummon)){

        $rarityName = $RarityArray[$row['tierLevel']];
        $cardRarityName = '<span class="rarityTier tierLevel'.$row['tierLevel'].'">'.$rarityName.' '.$row['cardName'].'</span>';
        $qtyPrev = number_format($row['Qty'])-1;

        if ( $row['totalClaim'] == 1 ){
          $resultCardTxt = '<p>You got your first '.$cardRarityName.' !</p>';
        }else{
          $resultCardTxt = '<p>You got '.$cardRarityName.' !</p>';
        }
        //$resultCardTxt = '<p>You got the first ever '.$cardRarityName.' !</p>';

        echo $resultCardTxt;

        echo '<div class="container cardList">';
        echo ' <div class="cardItem cardSmall tierLevel'.$row['tierLevel'].'" style="background-image: url(DATA/CARD/'.$row['galaxycard_ID'].'.jpg);">
          <div class="cardItemBack"></div>
          <div class="cardCost">'.$row['Cost'].'</div>
          <div class="cardDmg">'.$row['Dmg'].'</div>
          <div class="cardName">'.$row['cardName'].'</div>
          <div class="cardPerk">'.$qtyPrev.' → '.$row['Qty'].'</div>
        </div>';
        echo '</div>';

        echo '<a href="javascript:;" class="button1 small btSummonClaim">Claim</a>';

        echo '<form id="summonClaimForm" method="post" action="">
            <input type="hidden" name="sentSummonClaim" value="1">
            <input type="hidden" name="addSummonClaimId" id="addSummonClaimId" value="'.$row['galaxycard_ID'].'">
          </form>';
      }

      echo '</div></div>';
      $lootPopup .= ob_get_clean();

    }



    echo '<form id="summonCardForm" method="post" action="">
            <input type="hidden" name="sentSummonCard" value="1">
            <input type="hidden" name="addSummonId" id="addSummonId" value="0">
          </form>';


    $getTokenSummon = "SELECT gjm.gtokenjctmanager_ID, gjm.Qty, gjm.qtyMax
      FROM gtokenjctmanager gjm
      WHERE gjm.SpiritManager_ID = $managerId AND gjm.galaxytokentype_ID = 5 ";
    $resultTokenSummon = mysqli_query($connect, $getTokenSummon);
    $rowTokenSummon = mysqli_fetch_array($resultTokenSummon);


    echo '<div class="boxListItem" rel="2">
      <div class="lootBoxName">Battle Cards</div>';

      if ($resultTokenSummon->num_rows > 0) {
        echo '<div><span class="tokenCtn tArena">'.$rowTokenSummon["Qty"].' / '.$rowTokenSummon["qtyMax"].'<span></span></span></div>';
      }

      if($resultTokenSummon->num_rows > 0 && $rowTokenSummon["Qty"] > 0){
        echo '<div><a href="javascript:;" class="btSummon" rel="1">Summon</a></div>';
      }else{
        echo '<div><a href="javascript:;" title="Out of tokens" class="disabled">Summon</a></div>';
      }

      echo '<div class="ctnRarityChance">
              <a href="javascript:;">%</a>

              <div class="listRarityChance">';
                foreach (RARITY_WEIGHTS as $rarity => $weight) {
                  echo '<span class="rarityTier tierLevel'.$rarity.'">'.$RarityArray[$rarity].' <span>'.$weight.'%</span></span>';
                }
      echo    '</div>
            </div>';
      

    echo '</div>';
    /* /Summon */







  /* T1 Card Shard loot box */
  $getCardLootBox = "SELECT glb.galaxylootbox_ID, glb.Name, tierLevel, galaxylootboxCat_ID, nbHour
          FROM galaxylootbox glb

          WHERE glb.Active = 1 AND glb.hidden = 0
          ORDER BY glb.galaxylootbox_ID
          ";

  $resultCardLootBox = mysqli_query($connect, $getCardLootBox);
  //$rowCardLootBox = mysqli_fetch_array($resultCardLootBox);



  $getShardList = "SELECT sjm.gShardJctManager_ID, sjm.galaxyShardType_ID, sjm.galaxyShard_ID, sjm.Qty, gc.cardName, gc.tierLevel,
                          hjm.heroLevel, hjm.exp, hjm.starLevel, hjm.tierLevel as currentTier, hjm.basePower, 
                          hjm.health, hjm.armor, hjm.damage, gh.movement, gh.m_hits, gh.r_hits, hjm.alertMsg
          FROM gshardjctmanager sjm
          LEFT JOIN galaxycard gc ON gc.galaxycard_ID = sjm.galaxyshard_ID
          LEFT JOIN gherojctmanager hjm ON hjm.galaxycard_ID = sjm.galaxyshard_ID AND hjm.spiritmanager_ID = sjm.SpiritManager_ID
          LEFT JOIN ghero gh ON gh.galaxycard_ID = hjm.galaxycard_ID

          WHERE sjm.SpiritManager_ID = $managerId
          ORDER BY hjm.tierLevel DESC, sjm.Qty DESC, sjm.galaxyShard_ID
          ";

  $resultShardList = mysqli_query($connect, $getShardList);
  $resultShardList2 = mysqli_query($connect, $getShardList);

  $resultShardListArena = mysqli_query($connect, $getShardList);
        
 ?>


  
<!-- Loot box list ------------- -->
  <h2>Loot boxes</h2>

  <form id="addLootBoxForm" method="post" action="">
    <input type="hidden" name="sentAddLootBox" value="1">
    <input type="hidden" name="addLootBoxId" id="addLootBoxId" value="0">
  </form>

  <form id="openLootBoxForm" method="post" action="">
    <input type="hidden" name="sentOpenLootBox" value="1">
    <input type="hidden" name="openLootBoxId" id="openLootBoxId" value="0">
  </form>
  
  <?php 

    if ( isset($_POST["sentAddLootBox"]) ){
      $itemId = $_POST["addLootBoxId"];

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

      $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
              <div class="ctnCardDetail boxAlert">
                <button class="close-btn">&times;</button>
                <h3>'.$resultAddText.'</h3>
              </div>
            </div>';

    }

    if ( isset($_POST["sentOpenLootBox"]) ){
      $itemId = $_POST["openLootBoxId"];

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

        echo '<h3>'.$resultOpenLootBoxTxt.'</h3>';
        echo '<h4>'.$resultCardTxt.'</h4>';


        $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
                <div class="ctnCardDetail boxAlert">
                  <button class="close-btn">&times;</button>

                  <h3>'.$resultOpenLootBoxTxt.'</h3>
                  <h4>'.$resultCardTxt.'</h4>
                  
                  <div class="cardItem cardSmall cardShard" style="background-image: url(DATA/CARD/'.$itemCardId.'_tn.jpg);">
                    <div class="cardName">'.$itemCardName.'</div>
                    <div class="cardPerk shardQty">'.$NbShardPrev.' → '.$NbShard.'</div>
                  </div>
                </div>
              </div>';
    
      }else{
        $resultOpenLootBoxTxt = "You don't have any boxes left.";

        $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
                <div class="ctnCardDetail boxAlert">
                  <button class="close-btn">&times;</button>
                  <h3>'.$resultOpenLootBoxTxt.'</h3>
                </div>
              </div>';
      }



    }

    if ( $resultCardLootBox = mysqli_query($connect, $getCardLootBox) ){
      while($row = mysqli_fetch_array($resultCardLootBox)){
        $itemId = $row['galaxylootbox_ID'];
        $itemCatId = $row['galaxylootboxCat_ID'];

        $getLootBoxCheckNb = "SELECT gLootboxJctManager_ID, Qty, DateLastClaim, DateNextClaim
          FROM glootboxjctmanager
          WHERE SpiritManager_ID = $managerId AND galaxylootbox_ID = $itemId";
        $resultLootBoxCheckNb = mysqli_query($connect, $getLootBoxCheckNb);
        $rowLootBoxCheckNb = mysqli_fetch_array($resultLootBoxCheckNb);

        //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

        if ( isset($rowLootBoxCheckNb["gLootboxJctManager_ID"]) == 0 ){
          $itemQty = 0;
          $itemCheckDate = 0;
        }else{
          $itemQty = $rowLootBoxCheckNb['Qty'];
          $itemCheckDate = 1;
        }

        echo '<div class="boxListItem" rel="'.$itemId.'">
            <div class="lootBoxName">'.$row['Name'].'</div>';

        if($itemCatId == 1){
          echo '<div>( '.$itemQty.' )</div>';
        }

        if ( $itemCheckDate == 1 ){
          $rem = strtotime($rowLootBoxCheckNb['DateNextClaim']) - time();
          $day = floor($rem / 86400);
          $hr  = floor(($rem % 86400) / 3600);
          $min = floor(($rem % 3600) / 60);
          $sec = ($rem % 60);

          if($rem > 0){
            echo '<div><a href="javascript:;" class="disabled">Claim Free Box</a></div>';

            if($day) echo $day."d ";
            if($hr) echo $hr."h ";
            if($min) echo $min."m ";
            if($sec) echo $sec."s";
          }else{
            echo '<div><a href="javascript:;" class="btAddBox" rel="'.$itemId.'">Claim Free Box</a></div>';
          }

          
        }else{
          echo '<div><a href="javascript:;" class="btAddBox" rel="'.$itemId.'">Claim Free Box</a></div>';
        }

        if($itemQty > 0 && $itemCatId == 1){
          echo '<div><a href="javascript:;" class="btOpenBox" rel="'.$itemId.'">Open Box</a></div>';
        }

        echo '</div>';
      }
    }

  ?>

</div>
<?php echo $lootPopup; /* popups live outside the drawer: its transform would trap position:fixed */ ?>
<!-- /Loot boxes ------------------ -->






<?php 

  if ( isset($_SESSION["ManagerId"]) && ($_SESSION["ManagerId"] == 7 || $_SESSION["ManagerId"] == 2 || $_SESSION["ManagerId"] == 3) ){

    /* Codex List -------------------------------------------- */
    echo '<h2>Codex</h2>';

    $getCardList = "SELECT gc.galaxycard_ID, gc.cardName, gc.Cost, gc.Dmg, gc.perk, gc.tierLevel, gc.galaxyFaction_ID
                    ,(SELECT SUM(Qty) FROM gsummon gs 
                    WHERE gs.spiritmanager_ID = '$managerId' AND gs.galaxycard_ID = gc.galaxycard_ID) as CardCount

          FROM galaxycard gc

          WHERE 1=1
          ORDER BY CardCount DESC, gc.galaxycard_ID
          ";

    $resultCardList = mysqli_query($connect, $getCardList);

    echo '<div class="container cardList">';

      while($row = mysqli_fetch_array($resultCardList)){

       if ($row['CardCount'] > 0 ){
        $classText = "";
       }else{
        $classText = "grayed";
       }

       echo ' <div class="cardItem cardSmall tierLevel'.$row['tierLevel'].' faction'.$row['galaxyFaction_ID'].' '.$classText.'" style="background-image: url(DATA/CARD/'.$row['galaxycard_ID'].'.jpg);">
          <div class="cardCost">'.$row['Cost'].'</div>
          <div class="cardDmg">'.$row['Dmg'].'</div>
          <div class="cardName">'.$row['cardName'].'</div>
          <div class="cardPerk">'.$row['CardCount'].'</div>
        </div>';
      }

    echo '</div>';


    echo '<h3>Galaxy Locations</h3>';

    $getLoreList = "SELECT gl.galaxylore_ID, gl.galaxylorecat_ID, gl.Title, gl.Descr,
                    (SELECT SUM(NbShard) FROM glorejctmanager gjm 
                     WHERE gjm.spiritmanager_ID = '$managerId' AND gjm.galaxylore_ID = gl.galaxylore_ID
                    ) as ShardCount

          FROM galaxylore gl

          WHERE gl.Active=1 AND gl.galaxylorecat_ID = 3
          ORDER BY gl.galaxylore_ID
          ";

    $resultLoreList = mysqli_query($connect, $getLoreList);

    echo '<div class="container cardList">';

      if ( isset($resultLoreList) ){
        while($row = mysqli_fetch_array($resultLoreList)){
         echo ' <div class="cardItem cardMedium cardShard" title="'.$row['Descr'].'">
            <div class="cardName">'.$row['Title'].'</div>
            <div class="cardPerk shardQty">'.$row['ShardCount'].'</div>
          </div>';
        }
      }

    echo '</div>';

  }
?>
<!-- /Codex List -------------------------------------------- -->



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
                    echo '<div class="infoBlock powerLvl" title="Power Level">P: '.$row['basePower'].'</div>';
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
  //if ( isset($resultShardList["galaxyShard_ID"]) ){
?>
  <h3>Select your main character</h3>
  <form action="" method="post" class="formStyle">
    <input type="hidden" name="sentMainCard" value="1">
    
    <select name="mainCard" id="mainCard" required>
      <option value="">- Characters -</option>
      <?php 
        while($rowMainCard = mysqli_fetch_array($resultShardList2)){
          echo '<option value="'.$rowMainCard['galaxyShard_ID'].'">'.$rowMainCard['cardName'].'</option>';
        }
    ?>
    </select>
    
    <button type="submit" id="btAddQuestion" class="button1 small">Confirm</button><br>
  </form>
<?php 
  //}
  
  //admin only
  if ( isset($_SESSION["ManagerId"]) && ($_SESSION["ManagerId"] == 7 || $_SESSION["ManagerId"] == 2) ){

  

  } //admin
?>
  
  
  <?php 

      /* T2 SurveyFeud -------------- */
      if ( isset($_SESSION["ManagerId"]) && $_SESSION["ManagerId"] == 7 ){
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
      if ( isset($_SESSION["ManagerId"]) && ($_SESSION["ManagerId"] == 7 || $_SESSION["ManagerId"] == 2) ){

        echo '<h2>Admin (beta)</h2>';
        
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

        echo '<table>
        <tr><td colspan="5"><b>Request processing</b><br>
        Choose one of the 3 requests below<br>
        Spend a token to approve the request as an admin
        </td></tr>';

        echo '<tr>
              <td>Type</td>
              <td>Request</td>
              <td>Requester</td>
              <td>Support Points</td>
              <td></td>
              </tr>';

        while($row = mysqli_fetch_array($resultSurvey)){
          
          echo '<tr>
              <td width="375">'.$row['Question'].'</td>
              <td>'.$row['textAnswer'].'</td>
              <td>'.$row['ManagerName'].'</td>
              <td>'.$row['SupportCount'].'</td>
              ';

          
          echo '<td> <form id="adminPForm'.$row['survey_ID'].'" method="post" action="">
                  <input type="hidden" name="sentAdminSurvey" value="'.$row['surveyanswer_ID'].'">
                  <button type="submit" class="button1 small">Approve</button>
                </form></td>';
          

        }
        echo '</table><br><br>';
        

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
  
  <h3>Origin</h3>
  
  <form action="" method="get">
    <ul class="toggleMenu">
      <li><a href="javascript:;" class="button1 btToggle">Newcomer</a>
            <div class="blocToggle">
            <div class="blocDescr">Newly arrived from a neighboring sector, you travelled to this remote outpost in search of riches and glory.</div>
            <ul class="toggleMenu"><li>
                <input type="radio" id="origin2" name="originId" value="2">
                <label for="origin2" class="button1 btToggleL2">Bounty Hunter</label>
                <div class="blocDescr blocToggle blocToggleL2">Often working for a larger faction, Bounty Hunters mostly operate alone and they always compete for the highest paying jobs. Which is what brought you to this frontier station.</div>
                </li><li>
                <input type="radio" id="origin3" name="originId" value="3">
                <label for="origin3" class="button1 btToggleL2">Space Miner</label>
                <div class="blocDescr blocToggle blocToggleL2">As a pro Space Miner, you go where the ore is. You moved here after hearing about the most valuable ore ever seen just outside the galaxy.</div>
                </li><li>
                <input type="radio" id="origin4" name="originId" value="4">
                <label for="origin4" class="button1 btToggleL2">Explorer</label>
                <div class="blocDescr blocToggle blocToggleL2 active">An independant explorer, you're here at the Battle Station until you have enough money to explore the deep space then sell their mapping data back in the outer rim.</div>
                </li></ul></div></li><li><a href="javascript:;" class="button1 btToggle">Local</a>
            <div class="blocToggle">
            <div class="blocDescr">You've lived your whole life on space stations and you never left the sub-sector.</div>
            <ul class="toggleMenu"><li>
                <input type="radio" id="origin6" name="originId" value="6">
                <label for="origin6" class="button1 btToggleL2">Arena Fighter</label>
                <div class="blocDescr blocToggle blocToggleL2">Coming from a clan of void fighter, you've spent years training to win enough fights to have the credits to finally leave this station.</div>
                </li><li>
                <input type="radio" id="origin7" name="originId" value="7">
                <label for="origin7" class="button1 btToggleL2">Security</label>
                <div class="blocDescr blocToggle blocToggleL2">Born and raised on (O)mega Station, you joined the local security to help keep the peace. Now a special assignement brings you outside the galaxy for the first time.</div>
                </li><li>
                <input type="radio" id="origin8" name="originId" value="8">
                <label for="origin8" class="button1 btToggleL2">Fixer</label>
                <div class="blocDescr blocToggle blocToggleL2">A somewhat well-known local fixer on Battle Station Alpha. You're someone who can usually fix any problem, for a price.</div>
                </li></ul></div></li><li><a href="javascript:;" class="button1 btToggle">Transfered</a>
            <div class="blocToggle">
            <div class="blocDescr">Either by choice or as a punishement, you were transfered from a cushy job in the inner rim all the way to the edge of the galaxy.</div>
            <ul class="toggleMenu"><li>
                <input type="radio" id="origin10" name="originId" value="10">
                <label for="origin10" class="button1 btToggleL2">Soldier</label>
                <div class="blocDescr blocToggle blocToggleL2">You're a soldier that was transfered here from far away and told to await further orders. Now you're trying to find out why the new orders never came. </div>
                </li><li>
                <input type="radio" id="origin11" name="originId" value="11">
                <label for="origin11" class="button1 btToggleL2">Researcher</label>
                <div class="blocDescr blocToggle blocToggleL2">A mid-level researcher, you seek to increase your knowledge and notoriety by analysing new scientific data coming from Exo-Space in person, then sell it back to the science megacorps.</div>
                </li><li>
                <input type="radio" id="origin12" name="originId" value="12">
                <label for="origin12" class="button1 btToggleL2">Pilot</label>
                <div class="blocDescr blocToggle blocToggleL2">A regular shuttle pilot, transfered to a higher risk sector for a bigger pay. Your services are needed more and more with each arrival.</div>
                </li></ul></div></li></ul>

    <button type="submit" id="btSubmit1" class="button1">Confirm</button><br>
  </form>
  
  <?php
  	if ( isset($_SESSION["ManagerId"]) && $_SESSION["ManagerId"] == 7 ){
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
  
  <h2 id="adminB">New Question</h2>
  
  <form action="" method="post" class="formStyle">
    <input type="hidden" name="sentAddQuestion" value="1">
    
    <select name="questionCat" id="questionCat" required>
      <option value="">- Category -</option>
      <?php 
      	while($rowCatList = mysqli_fetch_array($resultSurveyCatList)){
          echo '<option value="'.$rowCatList['surveyCat_ID'].'">'.$rowCatList['Title'].'</option>';
        }
	  ?>
    </select>
    <input type="text" name="addTitle" id="addTitle" placeholder="Title" value="">
    <input type="text" name="addQuestion" id="addQuestion" placeholder="Question" value="" size="40" required>
    <input type="text" name="surveyType" id="surveyType" value="2" size="5" required>
    <input type="text" name="tierLevel" id="tierLevel" value="1" size="5" required>
    
    <button type="submit" id="btAddQuestion" class="button1">Confirm</button><br>
  </form>
  
  
  <h2 id="adminB">New Question choice</h2>
  
  <form action="" method="post" class="formStyle">
    <input type="hidden" name="sentAddChoice" value="1">
    
    <select name="surveyId" id="surveyId" required>
      <option value="">- Survey -</option>
      <?php 
      	while($rowQuestionList = mysqli_fetch_array($resultQuestionList)){
          echo '<option value="'.$rowQuestionList['survey_ID'].'">'.$rowQuestionList['Title'].'</option>';
        }
	  ?>
    </select>
    <input type="text" name="addChoice" id="addChoice" placeholder="Question choice" value="" size="40" required>
    <input type="text" name="nbPoint" id="nbPoint" placeholder="Points" value="" size="5" required>
    <input type="text" name="rank" id="rank" value="0" size="5" required>
    
    <button type="submit" id="btAddChoice" class="button1">Confirm</button><br>
  </form>


  <h2 id="adminB">New Player</h2>
  
  <form action="" method="post">
    <input type="hidden" name="sentAddPlayer" value="1">
    
    <input type="text" name="addPlayer" id="addPlayer" placeholder="Player" value="" size="40" required>
    
    <button type="submit" id="btAddPlayer" class="button1">Confirm</button><br>
  </form>

  
  <?php ///////////////////////////////////////////////////////////////////////////////////////
    }
  
      if ( isset($_SESSION["ManagerId"]) && $_SESSION["ManagerId"] == 7 ){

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
        
        echo '<table>';
        echo '<tr><td colspan="2">Players</td><td>Exp</td><td>Tokens</td><td>Credits</td><td>Origin</td><td>Story</td><td></td></tr>';
        while($row = mysqli_fetch_array($resultUserRankList)){
          $rowCount++;
          echo '<tr><td>'.$rowCount.'</td>
                <td>'.$row['ManagerName'].'</td>
                <td>'.$row['nbExp'].'</td>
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


        //
        $getSurveyAnswer = "SELECT s.textAnswer, COUNT(s.textAnswer) AS textAnswer_count 
        				FROM surveyanswer s
        				WHERE 1=1
                GROUP BY s.textAnswer
                ORDER BY textAnswer_count DESC, s.textAnswer
				";
        $resultSurveyAnswer = mysqli_query($connect, $getSurveyAnswer);
        $rowCount = 0;
        
        echo '<br><br><table>';
        echo '<tr><td colspan="3">Answers</td></tr>';
        while($row = mysqli_fetch_array($resultSurveyAnswer)){
        	$rowCount++;
          echo '<tr><td>'.$rowCount.'</td><td>'.$row['textAnswer'].'</td><td>'.$row['textAnswer_count'].'</td>';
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
      while ($row = mysqli_fetch_assoc($result)) {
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
        echo   '<div class="' . $class . '" style="--depth:' . ($tier - 1) . '">';
        echo     $arrow;
        echo     '<span class="title" title="' . e($n['survey_ID']) . '">' . e($n['Title']) . '</span>';
        foreach (STAT_FIELDS as $f) {
          echo '<span class="num" title="Own: ' . (int)$n[$f] . '">' . $totals[$id][$f] . '</span>';
        }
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



      echo '<br><br><div class="textBlock ctnHalf">';
      echo '<div class="head"><span></span><span>Branch</span><span class="num">Survey</span><span class="num">Ranking</span><span class="num">Pending</span></div>

            <ul class="tree" id="tree">';

        foreach ($roots as $r) renderNode($r, $children, $totals);
      echo '</ul>';
      echo '</div>';



        // Question List + Details
        $getSurveyDetail = "SELECT gt.galaxytree_ID, gt.Title, gt.survey_ID, gt.surveyRank_ID

                          ,(SELECT SUM(supportNb) 
                            FROM galaxysurveysupport gss 
                            LEFT JOIN surveychoice sc ON sc.surveychoice_ID = gss.surveychoice_ID
                            WHERE sc.survey_ID = gt.surveyRank_ID
                          ) as RankingCount

                          ,(SELECT COUNT(sa.surveyanswer_ID)  FROM surveyanswer sa WHERE sa.survey_ID = gt.survey_ID) as surveyAnswerCount
                          ,(SELECT COUNT(sa.surveyanswer_ID)  FROM surveyanswer sa WHERE sa.survey_ID = gt.surveyRank_ID) as surveyRankAnswerCount

            FROM galaxytree gt
            LEFT JOIN survey s ON s.survey_ID = gt.survey_ID
            WHERE gt.active = 1 AND gt.tierLevel = 1
            LIMIT 50
        ";
        $resultSurveyDetail = mysqli_query($connect, $getSurveyDetail);


        echo '<br><br><table><tr><td>Branch</td><td>Survey</td><td>Ranking</td><td>Pending</td></tr>';

        while($rowSurveyDetail = mysqli_fetch_array($resultSurveyDetail)){
          $galaxytreeId = $rowSurveyDetail['galaxytree_ID'];

          $getSurveyDetailT2 = "SELECT gt.galaxytree_ID, gt.Title, gt.survey_ID, gt.surveyRank_ID

                            ,(SELECT SUM(supportNb) 
                              FROM galaxysurveysupport gss 
                              LEFT JOIN surveychoice sc ON sc.surveychoice_ID = gss.surveychoice_ID
                              WHERE sc.survey_ID = gt.surveyRank_ID
                            ) as RankingCount

                            ,(SELECT COUNT(sa.surveyanswer_ID)  FROM surveyanswer sa WHERE sa.survey_ID = gt.survey_ID) as surveyAnswerCount
                            ,(SELECT COUNT(sa.surveyanswer_ID)  FROM surveyanswer sa WHERE sa.survey_ID = gt.surveyRank_ID) as surveyRankAnswerCount

              FROM galaxytree gt
              LEFT JOIN survey s ON s.survey_ID = gt.survey_ID
              WHERE gt.active = 1 AND gt.tierLevel = 2 AND gt.galaxytreeParent_ID = $galaxytreeId
              LIMIT 50
          ";
          $resultSurveyDetailT2 = mysqli_query($connect, $getSurveyDetailT2);


          echo '<tr><td title="'.$rowSurveyDetail['survey_ID'].'">'.$rowSurveyDetail['Title'].'</td>
                    <td> '.$rowSurveyDetail['surveyAnswerCount'].'</td>
                    <td>'.$rowSurveyDetail['RankingCount'].'</td>
                    <td>'.$rowSurveyDetail['surveyRankAnswerCount'].'</td>
                </tr>';


          while($rowSurveyDetailT2 = mysqli_fetch_array($resultSurveyDetailT2)){
            echo '<tr><td title="'.$rowSurveyDetailT2['survey_ID'].'">-- '.$rowSurveyDetailT2['Title'].'</td>
                    <td> '.$rowSurveyDetailT2['surveyAnswerCount'].'</td>
                    <td>'.$rowSurveyDetailT2['RankingCount'].'</td>
                    <td>'.$rowSurveyDetailT2['surveyRankAnswerCount'].'</td>
                  </tr>';
          }

        }

        echo '</table>';
        




        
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

  // Loot box drawer
  (function(){
    const lootToggle = document.getElementById("lootDrawerToggle");
    if (!lootToggle) return;
    lootToggle.addEventListener("click", function(){
      const open = document.body.classList.toggle("lootDrawerOpen");
      lootToggle.setAttribute("aria-expanded", open);
    });
  })();

  const allButtons = document.querySelectorAll(".btToggle");
  const allButtons2 = document.querySelectorAll(".btToggleL2");

  allButtons.forEach(el => {
    el.addEventListener('click', function(event) {
      const thisBt = event.target;
      const sibling = thisBt.nextElementSibling; // Get the next sibling
      sibling.classList.toggle("active"); // Add class to the current sibling

      const allOtherButtons = Array.from(allButtons).filter(bts => {
        return bts !== thisBt;
      });

      allOtherButtons.forEach(bts => {
        const otherSiblings = bts.nextElementSibling;
        otherSiblings.classList.remove("active"); // Remove hide class from other image siblings
      });


    });
  });

  allButtons2.forEach(el => {
    el.addEventListener('click', function(event) {
      const thisBt = event.target;
      const sibling = thisBt.nextElementSibling; // Get the next sibling

      const allBlocToggleL2 = document.querySelectorAll(".blocToggleL2");
      const btSubmit = document.querySelectorAll("#btSubmit1");

      allBlocToggleL2.forEach(bts => {
        bts.classList.remove("active");
      });

      sibling.classList.toggle("active"); // Add class to the current sibling

      btSubmit.forEach(bts => {
        bts.classList.remove("hidden");
      });

    });
  });
  
  //Loot box
  $(".btAddBox").click(function() {
    var itemId = $(this).attr('rel');

    $("#addLootBoxId").val(itemId);
    $("#addLootBoxForm").submit();
  });

  $(".btOpenBox").click(function() {
    var itemId = $(this).attr('rel');

    $("#openLootBoxId").val(itemId);
    $("#openLootBoxForm").submit();
  });

  //Summon
  $(".btSummon").click(function() {
    var itemId = $(this).attr('rel');

    $("#addSummonId").val(itemId);
    $("#summonCardForm").submit();
  });

  $(".btSummonClaim").click(function() {
    var itemId = $(this).attr('rel');

    $("#summonClaimForm").submit();
  });


  $(".flip-card").click(function() {
    var card = $(this);

    if (!card.hasClass("revealed")) {
      card.addClass("revealed");
    }

    /*console.log(card.classList);

    if (card.classList.contains('revealed')) {
      card.classList.add('revealed');
    }*/
    
  });


  //Card enlarge
  /*$(".shardList .cardItem").click(function() {
    $(".shardList .cardItem").addClass('cardShard');
    $(this).removeClass('cardShard');
  });*/

  //Probe
  /*var diceNb = Math.ceil(Math.random() * 6);
  console.log(diceNb);*/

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

  const ACCORDION = true;   // true: opening a branch closes its siblings

$('#tree').on('click', '.row.has-kids', function(){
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
