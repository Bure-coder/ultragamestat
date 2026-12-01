<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/headerGalaxy.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }
  
?>

<h1>UnderStation</h1>


<?php ///////////////////////////////////////////////////////////////////////// 
  
  // Raid list ------------- -->
    echo '<div class="container">

          <form id="addRaidForm" method="post" action="">
            <input type="hidden" name="sentAddRaid" value="1">
            <input type="hidden" name="addRaidId" id="addRaidId" value="0">
          </form>';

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


        $getRaidInfo = "SELECT gr.tierLevel, gr.Name, gr.maxHP, gjr.currentHP
          FROM galaxyraid gr
          INNER JOIN guildjctraid gjr ON gjr.galaxyraid_ID = gr.galaxyraid_ID
          WHERE gr.galaxyraid_ID = $itemId AND gjr.guild_ID = $guildId";
        $resultRaidInfo = mysqli_query($connect, $getRaidInfo);
        $rowRaidInfo = mysqli_fetch_array($resultRaidInfo);

        $boxName = $rowRaidInfo['Name'];
        $boxTier = $rowRaidInfo['tierLevel'];
        $currentHP = $rowRaidInfo['currentHP'];
        $maxHP = $rowRaidInfo['maxHP'];
        $galaxyActivityId = 16;

        $attackDmgRand = rand(3, 5);

        $newCurrentHP = $currentHP-$attackDmgRand;
        $NbHourNextClain = 12*$boxTier;

        
        if ( isset($rowRaidCheck["gRaidJctManager_ID"]) == 0 ){
          $queryAddRaid = "INSERT INTO graidjctmanager (`galaxyraid_ID`, `spiritmanager_ID`, `guild_ID`, `DateNextClaim`, `totalClaim`, `totalDamage`) 
                      VALUES ('$itemId', '$managerId', '$guildId', DATE_ADD(NOW(), INTERVAL $NbHourNextClain HOUR), '1', '$attackDmgRand');";
          $resultAddRaid = mysqli_query($connect, $queryAddRaid);

          $resultAddText = "You attacked for $attackDmgRand damage!";

        }else{
          $NbDamage = $rowRaidCheck['totalDamage']+$attackDmgRand;
          $NbItemTotal = $rowRaidCheck['totalClaim']+1;

          $remClaim = strtotime($rowRaidCheck['DateNextClaim']) - time();

          if($remClaim <= 0){
            $queryUpdateRaid = "UPDATE graidjctmanager 
                                SET totalClaim = $NbItemTotal, totalDamage = $NbDamage,  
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
          $queryUpdateGuildRaid = "UPDATE guildjctraid SET currentHP = $newCurrentHP, DateEdit = NOW()
                               WHERE galaxyraid_ID = $itemId AND guild_ID = $guildId ;";
          $resultUpdateGuildRaid = mysqli_query($connect, $queryUpdateGuildRaid);

          $skillResult = addSkillExp($managerId, 13, "Raid", $connect);

          $queryAddActivity = "INSERT INTO guildactivity (`galaxyactivity_ID`, `activityItem_ID`, `spiritmanager_ID`, `guild_ID`, `totalDamage`) 
                      VALUES ('$galaxyActivityId', '$itemId', '$managerId', '$guildId', '$attackDmgRand');";
          $resultAddActivity = mysqli_query($connect, $queryAddActivity);
        }


        //echo '<h3>'.$resultAddText.'<br>'.$skillResult.'</h3>';
        echo '<h3>'.$resultAddText.'</h3>';

      }


      $getRaid = "SELECT gr.galaxyraid_ID, gr.Name, gr.tierLevel, gr.maxHP, gr.maxHP as currentHP, gr.damage
          FROM galaxyraid gr
          WHERE gr.Active = 1 AND gr.galaxyraid_ID = 2
          ORDER BY gr.galaxyraid_ID
        ";
      $resultRaid = mysqli_query($connect, $getRaid);


      if (isset($resultRaid) && $resultRaid->num_rows > 0){
        while($row = mysqli_fetch_array($resultRaid)){
          $itemId = $row['galaxyraid_ID'];

          if ($row['currentHP'] > 0) {
            $currentHP = $row['currentHP'];
            $remainingHP = ($row['currentHP']/$row['maxHP'])*100;
          }else{
            $currentHP = 0;
            $remainingHP = 0;
          }
          

          $getRaidCheckNb = "SELECT gRaidJctManager_ID, DateLastClaim, DateNextClaim
            FROM graidjctmanager
            WHERE SpiritManager_ID = $managerId AND galaxyraid_ID = $itemId";
          $resultRaidCheckNb = mysqli_query($connect, $getRaidCheckNb);
          $rowRaidCheckNb = mysqli_fetch_array($resultRaidCheckNb);

          //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

          if ( isset($rowRaidCheckNb["gRaidJctManager_ID"]) == 0 ){
            $itemCheckDate = 0;
          }else{
            $itemCheckDate = 1;
          }

          echo '<div class="cardItem cardSmall tierLevel1 faction0 " style="background-image: url(DATA/RAID/1.png);">
                  <div class="cardName">'.$row['Name'].'</div>
                </div>';

          echo '<div class="boxListItem" rel="'.$itemId.'">
              
              <div id="enemyHp" class="hpBlock">
                <span class="hpBar"><span class="hpBarInt" style="width:'.$remainingHP.'%;"></span></span>
                <span class="currentHP">'.$currentHP.'</span> / '.$row['maxHP'].' HP
              </div>';

          $btBombText = "Bomb<span>3-5 dmg</span>";

          echo '<div class="damageBlock">⚔️ '.$row['damage'].'</div>';

          echo '</div>';
        }
      }else{
        echo '<p>No raids available</p>';
      }




      // Card Hand
      $getShardList = "SELECT sjm.gShardJctManager_ID, sjm.galaxyShardType_ID, sjm.galaxyShard_ID, sjm.Qty, gc.cardName, gc.tierLevel,
                          hjm.heroLevel, hjm.exp, hjm.starLevel, hjm.tierLevel as currentTier, hjm.basePower, 
                          hjm.health, hjm.armor, hjm.damage, gh.movement, gh.m_hits, gh.r_hits, hjm.alertMsg
          FROM gshardjctmanager sjm
          LEFT JOIN galaxycard gc ON gc.galaxycard_ID = sjm.galaxyshard_ID
          LEFT JOIN gherojctmanager hjm ON hjm.galaxycard_ID = sjm.galaxyshard_ID AND hjm.spiritmanager_ID = sjm.SpiritManager_ID
          LEFT JOIN ghero gh ON gh.galaxycard_ID = hjm.galaxycard_ID

          WHERE sjm.SpiritManager_ID = $managerId = hjm.starLevel > 0
          ORDER BY hjm.tierLevel DESC, sjm.Qty DESC, sjm.galaxyShard_ID
          ";
      $resultShardList = mysqli_query($connect, $getShardList);


      echo '<br><br><div class="container cardList shardList">';

        while($row = mysqli_fetch_array($resultShardList)){
          $starLvlTxt = $StarLvlArray[$row['starLevel']];

          echo ' <div class="btCardItem cardItem cardSmall cardShard tierLevel'.$row['tierLevel'].'" rel="'.$row['galaxyShard_ID'].'" data-dmg="'.$row['m_hits'].'" data-hit="'.$row['damage'].'" style="background-image: url(DATA/CARD/'.$row['galaxyShard_ID'].'_tn.jpg);">
            <div class="starLvl"><span>'.$starLvlTxt.'</span></div>
            <div class="cardName">'.$row['cardName'].'</div>

            <div class="cardPerk shardQty">⚔️ '.$row['damage'].' x '.$row['m_hits'].'</div>
          </div>';

        }

      echo '</div>';

?>
  

  
  
<script type="text/javascript">

  $(".btCardItem").click(function() {
    var itemId = $(this).attr('rel');
    var dmg = $(this).attr('data-dmg');
    var hits = $(this).attr('data-hit');

    var totalDamage = dmg*hits;
    var enemyHpTxt = $("#enemyHp .currentHP").html()-totalDamage;


    console.log(dmg +' x '+ hits + ' = ' + totalDamage + '-> enemyHp '+ enemyHpTxt);

    if (enemyHpTxt > 0) {
      $("#enemyHp .currentHP").html(enemyHpTxt);
    }else{
      $("#enemyHp .currentHP").html(0);
    }
    
  });

  $(".btToggleRanking").click(function() {
    var itemId = $(this).attr('rel');

    $("#rankingList" + itemId).toggle();
    $(this).toggleClass('slideOpen');
  });

  /* Upgrade */
  $(".btUpgradeRank").click(function() {
    var itemId = $(this).attr('rel');
    var rankId = $(this).attr('data-rank');

    $("#surveyChoiceId").val(itemId);
    $("#upgradeRankId").val(rankId);
    $("#surveyUpgradeForm").submit();
  });

  $(".btCheckAct").click(function() {
    $("#checkActForm").submit();
  });

</script>


</body>
</html> 
