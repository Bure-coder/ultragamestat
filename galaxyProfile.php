<?php 

/*if ( isset($_POST["sentSurvey"]) ){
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
  
  if($rowSurveyInfo["surveyCat_ID"] == 4){
    $newToken = $rowUserExp["nbToken"];
  }else{
    $newToken = $rowUserExp["nbToken"]-1;
  }
  

  $queryUpdateUser = "UPDATE spiritmanager 
              SET DateUpdated = now() 
                          ,nbExp = $newExp
                          ,nbToken = $newToken
                      WHERE SpiritManager_ID = $managerId;";
  $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

  header("Location: index.php");
}*/

require_once('module\headerUGS.php'); 

?>


<h1>Battle Station - Galaxy Map</h1>


<?php 

$globalTurn = 4;

//echo getMapLoot(3, $connect);

function time2string($timeline) {
    $periods = array('day' => 86400, 'hour' => 3600, 'minute' => 60, 'second' => 1);

    foreach($periods AS $name => $seconds){
        $ret = '';
        $num = floor($timeline / $seconds);
        $timeline -= ($num * $seconds);
        $ret .= $num.' '.$name.(($num > 1) ? 's' : '').' ';
    }

    return trim($ret);
}


function addSkillExp($managerId, $skillId, $skillName, $connect) {

  $getSkillCheck = "SELECT galaxyskill_ID, nbExp
    FROM gskilljctmanager
    WHERE galaxyskill_ID = $skillId AND SpiritManager_ID = $managerId";
  $resultSkillCheck = mysqli_query($connect, $getSkillCheck);
  $rowSkillCheck = mysqli_fetch_array($resultSkillCheck);

  if ( isset($rowSkillCheck["galaxyskill_ID"]) == 0 ){

    $queryAddSkill = "INSERT INTO gskilljctmanager (`galaxyskill_ID`, `spiritmanager_ID`, `nbExp`) 
              VALUES ('$skillId', '$managerId', '1');";
    $resultAddSkill = mysqli_query($connect, $queryAddSkill);

    $skillResult = "$skillName skill unlocked! +1 Exp";
  }else{

    $NbExp = $rowSkillCheck['nbExp']+1;

    $queryUpdateSkill = "UPDATE gskilljctmanager SET nbExp = $NbExp 
                        WHERE galaxyskill_ID = $skillId AND SpiritManager_ID = $managerId;";
    $resultUpdateSkill = mysqli_query($connect, $queryUpdateSkill);

    $skillResult = "$skillName skill +1 Exp";
  }

  return $skillResult;

}


if ( isset($_GET["uuid"]) ){

  $loginUuid = $_GET["uuid"];

  $getUsername = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.droneDir, sm.uuid
        FROM spiritmanager sm

        WHERE sm.uuid = '$loginUuid'
        ";
  $resultUsername = mysqli_query($connect, $getUsername);
  $rowUsername = mysqli_fetch_array($resultUsername);

  $_SESSION["ManagerId"] = $rowUsername["SpiritManager_ID"];
  $_SESSION["PlayerName"] = $rowUsername["ManagerName"];
  $_SESSION["ExploreDir"] = $rowUsername["droneDir"];

  $managerId = $_SESSION["ManagerId"];

  $queryUpdateLogin = "UPDATE spiritmanager SET DateLogin = now() WHERE SpiritManager_ID = $managerId;";
  $resultUpdateLogin = mysqli_query($connect, $queryUpdateLogin);

}


if ( isset($_SESSION["ManagerId"]) ){

  $managerId = $_SESSION["ManagerId"];

  $getPlayerInfo = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.nbCredit, sm.nbEnergy, sm.galaxyOrigin_ID, go.Name as originName, gop.Name as originNameParent, sm.storyProgress
        FROM spiritmanager sm
        LEFT JOIN galaxyorigin go ON go.galaxyOrigin_ID = sm.galaxyOrigin_ID
        LEFT JOIN galaxyorigin gop ON gop.galaxyOrigin_ID = go.parent_ID

        WHERE sm.SpiritManager_ID = '$managerId'
        ";
  $resultPlayerInfo = mysqli_query($connect, $getPlayerInfo);
  $rowPlayerInfo = mysqli_fetch_array($resultPlayerInfo);
  

  $loginUsername = $rowPlayerInfo['ManagerName'];
  $nbCredit = $rowPlayerInfo['nbCredit'];
  $fightChoice = '';


  /* Profile ---------------------------------------------------------------------- */
  $getLoreList = "SELECT gjm.galaxylore_ID, gjm.NbShard, gl.Title
        FROM glorejctmanager gjm
        LEFT JOIN galaxylore gl ON gl.galaxylore_ID = gjm.galaxylore_ID
        WHERE SpiritManager_ID = $managerId";
  $resultLoreList = mysqli_query($connect, $getLoreList);
  //$rowLoreList = mysqli_fetch_array($resultLoreList);

  $getSkillList = "SELECT gjm.galaxyskill_ID, gjm.nbExp, gjm.tierLevel, gs.Name as skillName
        FROM gskilljctmanager gjm
        LEFT JOIN galaxyskill gs ON gs.galaxyskill_ID = gjm.galaxyskill_ID
        WHERE SpiritManager_ID = $managerId";
  $resultSkillList = mysqli_query($connect, $getSkillList);

  /* Survey */
  $getSurvey = "SELECT s.survey_ID, s.Title, s.Question
        FROM survey s

        WHERE s.active = 1
        ";
  $resultSurvey = mysqli_query($connect, $getSurvey);


}else{
  $managerId = 0;
  $loginUsername = "Guest";
  $nbCredit = 100;
  $fightChoice = '';
  $loreChoice = '';

  $droneDirChoiceTurn = 0;
  $loreChoiceTurn = 0;
}

// Select Origin ------------------------------------------------------------------
if ( isset($_POST["selectOriginId"]) ){
  $managerId = $_SESSION["ManagerId"];
  $itemId = $_POST["selectOriginId"];
  $characterName = $_POST["characterName"];
  
  $queryUpdateUser = "UPDATE spiritmanager 
                      SET DateUpdated = now() 
                          ,galaxyOrigin_ID = $itemId
                          ,ManagerName = '$characterName'
                          ,storyProgress = 1
                      WHERE SpiritManager_ID = $managerId;";
  $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

  echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
}


// Add Support job ------------------------------------------------------------------
$resultAddSupport = "";

if ( isset($_POST["sentSupportJob"]) ){
  $itemId = $_POST["supportJobId"];

  $getSupportCheck = "SELECT galaxyJobSupport_ID, galaxyJob_ID, tokenNb, supportNb
    FROM galaxyJobSupport
    WHERE SpiritManager_ID = $managerId AND galaxyJob_ID = $itemId";
  $resultSupportCheck = mysqli_query($connect, $getSupportCheck);
  $rowSupportCheck = mysqli_fetch_array($resultSupportCheck);

  //print_r($getSupportCheck["galaxyJobSupport_ID"]);

  print_r($getSupportCheck);
  print_r($resultSupportCheck);

  if ( isset($rowSupportCheck["galaxyJobSupport_ID"]) == 0 ){

    $queryAddSupport = "INSERT INTO galaxyJobSupport (`galaxyJob_ID`, `spiritmanager_ID`, `tokenNb`, `supportNb`) 
          VALUES ('$itemId', '$managerId', '1', '1');";
    $resultAddSupport = mysqli_query($connect, $queryAddSupport);

    print_r($resultSupportCheck);
    print_r($queryAddSupport);
    print_r($resultAddSupport);

  }else{
    $NbToken = $rowSupportCheck['tokenNb']+1;
    $NbSupport = $rowSupportCheck['supportNb']+1;

    $queryUpdateSupport = "UPDATE galaxyJobSupport SET tokenNb = $NbToken, supportNb = $NbSupport, DateEdit = NOW()
                        WHERE galaxyJob_ID = $itemId AND SpiritManager_ID = $managerId;";
    $resultUpdateSupport = mysqli_query($connect, $queryUpdateSupport);

  }

  $resultAddSupportTxt = "Thank you for supporting this job!";
  echo '<h3>'.$resultAddSupportTxt.'</h3>';

}


//print_r($_SESSION);
//print_r(getMapLoot($managerId, $connect));
//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


$getManager = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.PosX, sm.PosY, sm.DposX, sm.DposY, sm.droneDir, sm.galaxyOrigin_ID
        FROM spiritmanager sm

        WHERE sm.SpiritManager_ID = 1
        ";
$resultManager = mysqli_query($connect, $getManager);

$rowManager = mysqli_fetch_array($resultManager);


// Stats
$getManagerStat = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.nbCredit, sm.nbToken, sm.nbExp, go.Name as originName
        FROM spiritmanager sm
        LEFT JOIN galaxyorigin go ON go.galaxyOrigin_ID = sm.galaxyOrigin_ID

        WHERE sm.Active = 1
        ORDER BY sm.nbExp DESC, sm.DateUpdated DESC
        ";

$resultManagerStat = mysqli_query($connect, $getManagerStat);

// Jobs
$getJobList = "SELECT gj.galaxyJob_ID, gj.Name, gj.descr, gjs.tokenNb, gjs.supportNb, 
               SUM(gjs.tokenNb) AS n_tokenNb, SUM(gjs.supportNb) AS n_supportNb
        FROM galaxyjob gj
        LEFT JOIN galaxyjobsupport gjs ON gjs.galaxyJob_ID = gj.galaxyJob_ID

        WHERE gj.Active = 1 AND tierLevel = 1
        GROUP BY gj.galaxyJob_ID
        ORDER BY gj.galaxyJob_ID
        ";

$resultJobList = mysqli_query($connect, $getJobList);


// Cards
$getCards = "SELECT gc.galaxyCard_ID, gc.cardName, gc.className, gc.Perk, gc.Cost, gc.Dmg
        FROM galaxycard gc

        WHERE gc.Active = 1
        ORDER BY gc.galaxyCard_ID
        ";

$resultCards = mysqli_query($connect, $getCards);

$getCardPlayer1 = "SELECT gc.galaxyCard_ID, gc.cardName, gc.className, gc.Perk, gc.Cost, gc.Dmg
        FROM galaxycard gc

        WHERE gc.Active = 1
        ORDER BY RAND()
        LIMIT 3
        ";

$resultCardPlayer1 = mysqli_query($connect, $getCardPlayer1);


$getCardPlayer2 = "SELECT gc.galaxyCard_ID, gc.cardName, gc.className, gc.Perk, gc.Cost, gc.Dmg
        FROM galaxycard gc

        WHERE gc.Active = 1
        ORDER BY RAND()
        LIMIT 3
        ";

$resultCardPlayer2 = mysqli_query($connect, $getCardPlayer2);

/* T1 Card Shard loot box*/
$getCardLootBox = "SELECT glb.galaxylootbox_ID, glb.Name, tierLevel
        FROM galaxylootbox glb

        WHERE glb.Active = 1
        ORDER BY glb.galaxylootbox_ID
        ";

$resultCardLootBox = mysqli_query($connect, $getCardLootBox);
//$rowCardLootBox = mysqli_fetch_array($resultCardLootBox);

$getShardList = "SELECT sjm.gShardJctManager_ID, sjm.galaxyShardType_ID, sjm.galaxyShard_ID, sjm.Qty, gc.cardName, gc.tierLevel
        FROM gshardjctmanager sjm
        LEFT JOIN galaxycard gc ON gc.galaxycard_ID = sjm.galaxyshard_ID

        WHERE sjm.SpiritManager_ID = $managerId
        ORDER BY sjm.Qty DESC, sjm.galaxyShard_ID
        ";

$resultShardList = mysqli_query($connect, $getShardList);

// print_r($resultShardList);
// echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

?>

<div class="tableSmash">
  <h2>Character Profile</h2>
</div>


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
    <td><?php echo $rowPlayerInfo["nbEnergy"]; ?></td>
  </tr>

</table>
<br>

<table border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td></td>
    <td>Skill</td>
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

<table border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td></td>
    <td>Lore</td>
    <td>Shards</td>
  </tr>

  <?php 

    $rowCount = 1;

    while($row = mysqli_fetch_array($resultLoreList)){

      echo '<tr><td>'.$rowCount.'</td>
          <td>'.$row['Title'].'</td>
          <td>'.$row['NbShard'].'</td>';
      echo '</tr>';

      $rowCount ++;

    }
    
  ?>

</table>





<h2>BattleCards Game</h2>

<form method="get" action="">
  <div class="container cardList cardListMatch">
    <div class="cardPlaceholder"></div>

    <?php
      while($row = mysqli_fetch_array($resultCardPlayer1)){
       echo ' <div class="btCardHand cardItem hidden" id="card'.$row['galaxyCard_ID'].'" style="background-image: url(DATA/CARD/'.$row['galaxyCard_ID'].'.jpg);">
          <div class="cardCost">'.$row['Cost'].'</div>
          <div class="cardDmg">'.$row['Dmg'].'</div>
          <div class="cardImg"></div>
          <div class="cardName">'.$row['cardName'].'</div>
        </div>';
      }
    ?>
    <input type="hidden" name="cardIdP1" value="0">

    <?php
      $rowP2 = mysqli_fetch_array($resultCardPlayer2);

      echo ' <div class="btCardHand cardItem cardItemP2" id="card'.$rowP2['galaxyCard_ID'].'" style="background-image: url(DATA/CARD/'.$rowP2['galaxyCard_ID'].'.jpg);">
        <div class="cardCost">'.$rowP2['Cost'].'</div>
        <div class="cardDmg">'.$rowP2['Dmg'].'</div>
        <div class="cardImg"></div>
        <div class="cardName">'.$rowP2['cardName'].'</div>
      </div>';

    ?>

    <input type="hidden" name="cardIdP2" value="0">

  </div>

  <div class="containerDeck">
    <div class="cardList cardListMatch deckP1">
      <?php 
        mysqli_data_seek($resultCardPlayer1, 0);

        while($row = mysqli_fetch_array($resultCardPlayer1)){
         echo ' <div class="btCardHand cardItem cardSmall" rel="'.$row['galaxyCard_ID'].'" style="background-image: url(DATA/CARD/'.$row['galaxyCard_ID'].'.jpg);">
            <div class="cardCost">'.$row['Cost'].'</div>
            <div class="cardDmg">'.$row['Dmg'].'</div>
            <div class="cardImg"></div>
            <div class="cardName">'.$row['cardName'].'</div>
          </div>';
        }
      ?>
    </div>

    <div class="cardList cardListMatch deckP2">
      <?php 
        mysqli_data_seek($resultCardPlayer2, 0);

        while($row = mysqli_fetch_array($resultCardPlayer2)){
         echo ' <div class="btCardHand cardItem cardSmall" rel="'.$row['galaxyCard_ID'].'" style="background-image: url(DATA/CARD/'.$row['galaxyCard_ID'].'.jpg);">
            <div class="cardCost">'.$row['Cost'].'</div>
            <div class="cardDmg">'.$row['Dmg'].'</div>
            <div class="cardImg"></div>
            <div class="cardName">'.$row['cardName'].'</div>
          </div>';
        }
      ?>
    </div>
  </div>

  <a href="javascript:;" class="button1 small btCardFight">Clash</a><br>
  <button type="submit">Fight</button>
</form>


<!-- Loot box list ------------- -->
<div class="container">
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

      $getLootBoxCheck = "SELECT lbjm.gLootboxJctManager_ID, lbjm.Qty, lbjm.totalClaim, lbjm.DateNextClaim, glb.tierLevel, glb.Name
        FROM glootboxjctmanager lbjm
        LEFT JOIN galaxylootbox glb ON glb.galaxylootbox_ID = lbjm.galaxylootbox_ID
        WHERE lbjm.SpiritManager_ID = $managerId AND lbjm.galaxylootbox_ID = $itemId";
      $resultLootBoxCheck = mysqli_query($connect, $getLootBoxCheck);
      $rowLootBoxCheck = mysqli_fetch_array($resultLootBoxCheck);

      $getLootBoxInfo = "SELECT glb.tierLevel, glb.Name
        FROM galaxylootbox glb
        WHERE glb.galaxylootbox_ID = $itemId";
      $resultLootBoxInfo = mysqli_query($connect, $getLootBoxInfo);
      $rowLootBoxInfo = mysqli_fetch_array($resultLootBoxInfo);

      $boxName = $rowLootBoxInfo['Name'];
      $boxTier = $rowLootBoxInfo['tierLevel'];
      $NbHourNextClain = 24*$boxTier;

      
      if ( isset($rowLootBoxCheck["gLootboxJctManager_ID"]) == 0 ){
        $queryAddLootBox = "INSERT INTO glootboxjctmanager (`galaxylootbox_ID`, `spiritmanager_ID`, `DateNextClaim`, `Qty`, `totalClaim`) 
                    VALUES ('$itemId', '$managerId', DATE_ADD(NOW(), INTERVAL $NbHourNextClain HOUR), '1', '1');";
        $resultAddLootBox = mysqli_query($connect, $queryAddLootBox);

        $resultAddText = "You claimed today's free $boxName!";

      }else{
        $NbItem = $rowLootBoxCheck['Qty']+1;
        $NbItemTotal = $rowLootBoxCheck['totalClaim']+1;

        $remClaim = strtotime($rowLootBoxCheck['DateNextClaim']) - time();

        if($remClaim <= 0){
          $queryUpdateLootBox = "UPDATE glootboxjctmanager 
                              SET Qty = $NbItem, totalClaim = $NbItemTotal, 
                                  DateLastClaim = NOW(), DateNextClaim = DATE_ADD(NOW(), INTERVAL $NbHourNextClain HOUR)
                              WHERE galaxylootbox_ID = $itemId AND SpiritManager_ID = $managerId;";
          $resultUpdateLootBox = mysqli_query($connect, $queryUpdateLootBox);

          $resultAddText = "You claimed today's free $boxName +1";
        }else{
          $resultAddText = "You can't claim this box right now.";
        }

      }

      echo '<h3>'.$resultAddText.'</h3>';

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

        $lootQty = 2;

        if ( isset($rowShardCheck["gShardJctManager_ID"]) == 0 ){
          $NbShardPrev = 0;
          $NbShard = $lootQty;

          $queryOpenLootBox = "INSERT INTO gshardjctmanager (`galaxyshard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`) 
                      VALUES ('$itemCardId', '$managerId', '$NbShard', 1);";
          $resultOpenLootBox = mysqli_query($connect, $queryOpenLootBox);

          $resultCardTxt = "You got your first $itemCardName Shard!";
        }else{
          $NbShardPrev = $rowShardCheck['Qty'];
          $NbShard = $rowShardCheck['Qty']+$lootQty;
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
        

        echo '<h3>'.$resultOpenLootBoxTxt.'</h3>';
        echo '<h4>'.$resultCardTxt.'<br>Quantity: '.$NbShardPrev.' --> '.$NbShard.'</h4>';
      }else{
        echo "<h3>You don't have any boxes left.</h3>";
      }
    }

    while($row = mysqli_fetch_array($resultCardLootBox)){
      $itemId = $row['galaxylootbox_ID'];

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
          <div class="lootBoxName">'.$row['Name'].'</div>
          <div>( '.$itemQty.' )</div>';

      if ( $itemCheckDate == 1 ){
        $rem = strtotime($rowLootBoxCheckNb['DateNextClaim']) - time();
        $day = floor($rem / 86400);
        $hr  = floor(($rem % 86400) / 3600);
        $min = floor(($rem % 3600) / 60);
        $sec = ($rem % 60);

        if($rem > 0){
          echo '<div class=""><a href="javascript:;" class="disabled">Claim Free Box</a></div>';

          if($day) echo $day."d ";
          if($hr) echo $hr."h ";
          if($min) echo $min."m ";
          if($sec) echo $sec."s";
        }else{
          echo '<div class=""><a href="javascript:;" class="btAddBox" rel="'.$itemId.'">Claim Free Box</a></div>';
        }

        
      }else{
        echo '<div class=""><a href="javascript:;" class="btAddBox" rel="'.$itemId.'">Claim Free Box</a></div>';
      }

      if($itemQty > 0){
        echo '<div class=""><a href="javascript:;" class="btOpenBox" rel="'.$itemId.'">Open Box</a></div>';
      }

      echo '</div>';
    }

  ?>

</div>
<!-- /Loot boxes ------------------ -->




<!-- Raid list ------------- -->
<div class="container">
  <h2>Raids</h2>

  <form id="addRaidForm" method="post" action="">
    <input type="hidden" name="sentAddRaid" value="1">
    <input type="hidden" name="addRaidId" id="addRaidId" value="0">
  </form>
  
  <?php 

    if ( isset($_POST["sentAddRaid"]) ){
      $itemId = $_POST["addRaidId"];
      $errorCheck = 0;
      $skillResult = "";

      $getRaidCheck = "SELECT lbjm.gRaidJctManager_ID, lbjm.totalDamage, lbjm.totalClaim, lbjm.DateNextClaim, gr.tierLevel, gr.Name
        FROM graidjctmanager lbjm
        LEFT JOIN galaxyraid gr ON gr.galaxyraid_ID = lbjm.galaxyraid_ID
        WHERE lbjm.SpiritManager_ID = $managerId AND lbjm.galaxyraid_ID = $itemId";
      $resultRaidCheck = mysqli_query($connect, $getRaidCheck);
      $rowRaidCheck = mysqli_fetch_array($resultRaidCheck);


      $getRaidInfo = "SELECT gr.tierLevel, gr.Name, gr.currentHP, gr.maxHP
        FROM galaxyraid gr
        WHERE gr.galaxyraid_ID = $itemId";
      $resultRaidInfo = mysqli_query($connect, $getRaidInfo);
      $rowRaidInfo = mysqli_fetch_array($resultRaidInfo);

      $boxName = $rowRaidInfo['Name'];
      $boxTier = $rowRaidInfo['tierLevel'];
      $currentHP = $rowRaidInfo['currentHP'];
      $maxHP = $rowRaidInfo['maxHP'];

      $attackDmgRand = rand(3, 5);

      $newCurrentHP = $currentHP-$attackDmgRand;
      $NbHourNextClain = 12*$boxTier;

      
      if ( isset($rowRaidCheck["gRaidJctManager_ID"]) == 0 ){
        $queryAddRaid = "INSERT INTO graidjctmanager (`galaxyraid_ID`, `spiritmanager_ID`, `DateNextClaim`, `totalDamage`, `totalClaim`) 
                    VALUES ('$itemId', '$managerId', DATE_ADD(NOW(), INTERVAL $NbHourNextClain HOUR), '$attackDmgRand', '1');";
        $resultAddRaid = mysqli_query($connect, $queryAddRaid);

        $resultAddText = "You attacked for $attackDmgRand damage!";

      }else{
        $NbDamage = $rowRaidCheck['totalDamage']+$attackDmgRand;
        $NbItemTotal = $rowRaidCheck['totalClaim']+1;

        $remClaim = strtotime($rowRaidCheck['DateNextClaim']) - time();

        if($remClaim <= 0){
          $queryUpdateRaid = "UPDATE graidjctmanager 
                              SET totalDamage = $NbDamage, totalClaim = $NbItemTotal, 
                                  DateLastClaim = NOW(), DateNextClaim = DATE_ADD(NOW(), INTERVAL $NbHourNextClain HOUR)
                              WHERE galaxyraid_ID = $itemId AND SpiritManager_ID = $managerId;";
          $resultUpdateRaid = mysqli_query($connect, $queryUpdateRaid);

          $resultAddText = "You attacked for $attackDmgRand damage!";
        }else{
          $errorCheck = 1;
          $resultAddText = "You can't do this right now.";
        }

      }

      if ( $errorCheck == 0 ){
        $queryUpdateSkill = "UPDATE galaxyraid SET currentHP = $newCurrentHP
                             WHERE galaxyraid_ID = $itemId;";
        $resultUpdateSkill = mysqli_query($connect, $queryUpdateSkill);

        $skillResult = addSkillExp($managerId, 13, "Raid", $connect);
      }


      echo '<h3>'.$resultAddText.'<br>'.$skillResult.'</h3>';

    }


    $getRaid = "SELECT gr.galaxyraid_ID, gr.Name, tierLevel, currentHP, maxHP
        FROM galaxyraid gr
        WHERE gr.Active = 1
        ORDER BY gr.galaxyraid_ID
      ";

    $resultRaid = mysqli_query($connect, $getRaid);


    while($row = mysqli_fetch_array($resultRaid)){
      $itemId = $row['galaxyraid_ID'];
      $remainingHP = ($row['currentHP']/$row['maxHP'])*100;

      $getRaidCheckNb = "SELECT gRaidJctManager_ID, DateLastClaim, DateNextClaim
        FROM gRaidJctManager
        WHERE SpiritManager_ID = $managerId AND galaxyraid_ID = $itemId";
      $resultRaidCheckNb = mysqli_query($connect, $getRaidCheckNb);
      $rowRaidCheckNb = mysqli_fetch_array($resultRaidCheckNb);

      //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

      if ( isset($rowRaidCheckNb["gRaidJctManager_ID"]) == 0 ){
        $itemCheckDate = 0;
      }else{
        $itemCheckDate = 1;
      }

      echo '<div class="boxListItem" rel="'.$itemId.'">
          <div class="lootBoxName">'.$row['Name'].'</div>
          <div class="hpBlock">
            <span class="hpBar"><span class="hpBarInt" style="width:'.$remainingHP.'%;"></span></span>
            '.$row['currentHP'].' / '.$row['maxHP'].' HP
          </div>';

      if ( $itemCheckDate == 1 ){
        $rem = strtotime($rowRaidCheckNb['DateNextClaim']) - time();
        $day = floor($rem / 86400);
        $hr  = floor(($rem % 86400) / 3600);
        $min = floor(($rem % 3600) / 60);
        $sec = ($rem % 60);

        if($rem > 0){
          echo '<div class=""><a href="javascript:;" class="disabled">Attack</a></div>';

          if($day) echo $day."d ";
          if($hr) echo $hr."h ";
          if($min) echo $min."m ";
          if($sec) echo $sec."s";
        }else{
          echo '<div class=""><a href="javascript:;" class="btAddRaid" rel="'.$itemId.'">Attack</a></div>';
        }

        
      }else{
        echo '<div class=""><a href="javascript:;" class="btAddRaid" rel="'.$itemId.'">Attack</a></div>';
      }

      echo '</div>';
    }

  ?>

</div>
<!-- /Raids ------------------ -->



<h2>My Characters</h2>

<div class="container cardList">
  <?php 
    while($row = mysqli_fetch_array($resultShardList)){
     echo ' <div class="cardItem cardSmall cardShard tierLevel'.$row['tierLevel'].'" style="background-image: url(DATA/CARD/'.$row['galaxyShard_ID'].'_tn.jpg);">
        <div class="cardName">'.$row['cardName'].'</div>
        <div class="cardPerk shardQty">'.$row['Qty'].'</div>
      </div>';
    }
  ?>
</div>



<h2>Cards collection</h2>

<div class="container cardList">
  <?php 
    while($row = mysqli_fetch_array($resultCards)){
     echo ' <div class="cardItem" style="background-image: url(DATA/CARD/'.$row['galaxyCard_ID'].'.jpg);">
        <div class="cardCost">'.$row['Cost'].'</div>
        <div class="cardDmg">'.$row['Dmg'].'</div>
        <div class="cardImg"></div>
        <div class="cardName">'.$row['cardName'].'</div>
        <div class="cardPerk">'.$row['Perk'].'</div>
      </div>';
    }
  ?>
</div>


<h2>Stats Leaderboard</h2>

<table border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td></td>
    <td>Name</td>
    <td>Exp</td>
    <td>Cr</td>
    <td>Origin</td>
  </tr>

  <?php 

    $rowCount = 1;

    while($row = mysqli_fetch_array($resultManagerStat)){

      echo '<tr><td>'.$rowCount.'</td>
          <td>'.$row['ManagerName'].'</td>
          <td>'.$row['nbExp'].'</td>
          <td>'.$row['nbCredit'].'</td>
          <td>'.$row['originName'].'</td>';
      echo '</tr>';

      $rowCount ++;

    }
    
  ?>

</table>



<script type='text/javascript'>

  const allButtons = document.querySelectorAll(".btToggle");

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
    }

  );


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


  $(".btAddRaid").click(function() {
    var itemId = $(this).attr('rel');

    $("#addRaidId").val(itemId);
    $("#addRaidForm").submit();
  });

  /* Arena Card Battle */
  $(".btCardHand").click(function() {
    var cardId = $(this).attr('rel');

    $("#card" + cardId).removeClass("hidden");
    $("#card" + cardId).addClass("cardItemP1");
    $(".cardPlaceholder").hide();
  });

  $(".btCardFight").click(function() {
    var dmgP1 = $(".cardItemP1 .cardDmg").html();
    var dmgP2 = $(".cardItemP2 .cardDmg").html();

    var hpP1 = $(".cardItemP1 .cardCost").html();
    var hpP2 = $(".cardItemP2 .cardCost").html();

    var newHpP1 = hpP1-dmgP2;
    var newHpP2 = hpP2-dmgP1;

    if (newHpP1 < 1) {
      $(".cardItemP1").addClass("destroyed");
      newHpP1 = 0;
    }
    if (newHpP2 < 1) {
      $(".cardItemP2").addClass("destroyed");
      newHpP2 = 0;
    }

    $(".cardItemP1 .cardCost").html(newHpP1);
    $(".cardItemP2 .cardCost").html(newHpP2);

    console.log(dmgP1 +' vs '+ dmgP2);
    console.log('new hp: '+ newHpP1 +' vs '+ newHpP2);

    $(".cardItemP1,.cardItemP2").addClass("activeClash");
    $(".cardItemP1 .cardCost,.cardItemP2 .cardCost").addClass("withDmg");
  }); 
</script>


</body>
</html> 
