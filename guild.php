<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/headerGalaxy.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

?>

<h1>Battle Station - Guild</h1>


<?php 

  if (isset($resultGuildCheck) && $resultGuildCheck->num_rows > 0){
    $rowGuildCheck = mysqli_fetch_array($resultGuildCheck);

    $guildId = $rowGuildCheck['guild_ID'];
    $guildName = $rowGuildCheck['Name'];

    echo '<h2>'.$guildName.'</h2>';

    $getGuildMember = "SELECT sm.spiritmanager_ID, sm.ManagerName, sm.nbExp, sm.galaxycard_ID, sm.DateLogin, gjm.guild_ID, gjm.guildrole
                      ,(SELECT SUM(Qty) FROM gshardjctmanager sjm WHERE sm.spiritmanager_ID = sjm.spiritmanager_ID) as ShardCount
                      ,(SELECT SUM(Qty) FROM gsummon gs WHERE sm.spiritmanager_ID = gs.spiritmanager_ID) as CardCount
                      ,(SELECT SUM(supportNb) FROM galaxysurveysupport gss WHERE sm.spiritmanager_ID = gss.spiritmanager_ID) as RankingCount
                      ,(SELECT COUNT(surveyanswer_ID) FROM surveyanswer sa WHERE sm.spiritmanager_ID = sa.spiritmanager_ID) as SurveyCount
            FROM spiritmanager sm
            LEFT JOIN guildjctmanager gjm ON gjm.spiritmanager_ID = sm.spiritmanager_ID

            WHERE sm.active = 1 AND gjm.guild_ID = $guildId
            ORDER BY sm.ManagerName
            ";
    $resultGuildMember = mysqli_query($connect, $getGuildMember);
    $guildMemberLst = "";
    $rowCount = 0;


    echo '<table>
    <tr><td colspan="5"><b>Guild Members</b>';

    echo '</td></tr>';

    while($row = mysqli_fetch_array($resultGuildMember)){
      $rowCount++;
      $formatted_date = date("Y-m-d - H:i", strtotime($row['DateLogin']));

      if ($rowCount == 1) {
        $guildMemberLst = $guildMemberLst.$row["spiritmanager_ID"];
      }else{
        $guildMemberLst = $guildMemberLst.",".$row["spiritmanager_ID"];
      }
      

      echo '<tr>';

      if ($row["galaxycard_ID"] > 0){
        echo '<td><div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.$row["galaxycard_ID"].'_tn.jpg);"></div></td>';
      }else{
        echo '<td><div class="cardItem cardAvatar cardAvatarDefault" style="background:#000;"></div></td>'; 
      }

      echo '<td>'.$row['ManagerName'].'</td>
            <td>Shards: '.$row['ShardCount'].'
                <br>Cards: '.$row['CardCount'].'</td>
            <td>Survey: '.$row['SurveyCount'].'
                <br>Rankings: '.$row['RankingCount'].'</td>
          ';
      
      echo '<td>'; 

      if ($row["guildrole"] == 1) {
        echo 'Guild Leader'; 
      }else{
        echo 'Member'; 
      }
      echo '<br><span title="'.$formatted_date.'">Active: '. timeAgo($row['DateLogin']); 

      echo '</span></td>'; 

      echo '</tr>';
    }
      
    echo '</table><br><br>';


    // Guild acts list ------------- -->
    echo '<div class="container">
          <h2>Guild Activities</h2>

          <form id="addGuildActForm" method="post" action="">
            <input type="hidden" name="sentAddGuildAct" value="1">
            <input type="hidden" name="addGuildActId" id="addGuildActId" value="0">
          </form>';

          $getPgameList = "SELECT gpg.gplayergame_ID, gpg.title, gpg.gameStatus_ID, sm.ManagerName
                           ,(SELECT COUNT(spiritmanager_ID) FROM gplayerjctmanager pjm WHERE gpg.gplayergame_ID = pjm.gplayergame_ID) as PlayerCount
                           ,(SELECT COUNT(spiritmanager_ID) FROM gplayerjctmanager pjm WHERE gpg.gplayergame_ID = pjm.gplayergame_ID AND pjm.spiritmanager_ID = $managerId) as isJoined
            FROM gplayergame gpg
            LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = gpg.spiritmanager_ID
            WHERE gpg.active = 1 AND gpg.guild_ID = $guildId";
          $resultPgameList = mysqli_query($connect, $getPgameList);
          //$rowPgameList = mysqli_fetch_array($resultPgameList);

          

          if (isset($resultPgameList) && $resultPgameList->num_rows > 0){

            echo '<div class="gameActGrid">';
              echo '<div class="gridRow table-header">
                      <span class="cell">Name</span>
                      <span class="cell">Created by</span>
                      <span class="cell">Players</span>
                      <span class="cell">Status</span>
                      <span class="cell"></span>
                    </div>';

              $txtStatus = "";

              while($row = mysqli_fetch_array($resultPgameList)){
                if ($row['gameStatus_ID'] == 1) {
                  $txtStatus = "Waiting for players";
                }else if ($row['gameStatus_ID'] == 2){
                  $txtStatus = "Game Started";
                }

                echo '<div class="gridRow table-row">
                        <span class="cell">'.$row['title'].'</span>
                        <span class="cell">'.$row['ManagerName'].'</span>
                        <span class="cell">'.$row['PlayerCount'].'</span>
                        <span class="cell"> '.$txtStatus.'</span>';

                        if ($row['isJoined'] == 0) {
                          echo '<span class="cell"><a href="javascript:;" rel="'.$row['gplayergame_ID'].'" class="btJoin button1 small">Join</a></span>';
                        }else{
                          echo '<span class="cell"><a href="gameLobby.php?roomId='.$row['gplayergame_ID'].'" class="button1 small">Go to Lobby</a></span>';
                        }
                        
                echo '</div>';
              }

            echo '</div>';
          }




    echo '</div>';


    // Raid list ------------- -->
    echo '<div class="container">
          <h2>Guild Raid</h2>
          <p>Fight against raid bosses and defeat them along with your guildmates.</p>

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


      $getRaid = "SELECT gr.galaxyraid_ID, gr.Name, gr.tierLevel, gr.maxHP, gjr.currentHP
          FROM galaxyraid gr
          LEFT JOIN guildjctraid gjr ON gjr.galaxyraid_ID = gr.galaxyraid_ID
          WHERE gr.Active = 1 AND gjr.guild_ID = $guildId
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

          //<div class="lootBoxName">'.$row['Name'].'</div>
          echo '<div class="boxListItem" rel="'.$itemId.'">
              
              <div class="hpBlock">
                <span class="hpBar"><span class="hpBarInt" style="width:'.$remainingHP.'%;"></span></span>
                '.$currentHP.' / '.$row['maxHP'].' HP
              </div>';

          $btBombText = "Bomb<span>3-5 dmg</span>";

          if ($row['currentHP'] > 0) {
            if ( $itemCheckDate == 1 ){
              $rem = strtotime($rowRaidCheckNb['DateNextClaim']) - time();
              $day = floor($rem / 86400);
              $hr  = floor(($rem % 86400) / 3600);
              $min = floor(($rem % 3600) / 60);
              $sec = ($rem % 60);

              if($rem > 0){
                echo '<div class=""><a href="javascript:;" class="btAttack disabled">'.$btBombText.'</a></div>';

                if($day) echo $day."d ";
                if($hr) echo $hr."h ";
                if($min) echo $min."m ";
                if($sec) echo $sec."s";
              }else{
                echo '<div class=""><a href="javascript:;" class="btAttack btAddRaid" rel="'.$itemId.'">'.$btBombText.'</a></div>';
              }

              
            }else{
              echo '<div class=""><a href="javascript:;" class="btAttack btAddRaid" rel="'.$itemId.'">'.$btBombText.'</a></div>';
            }
          }

          echo '</div>';
        }
      }else{
        echo '<p>No raids available</p>';
      }




    /* Recent activity */
    $getGuildActivity = "SELECT ga.guild_ID, ga.galaxyactivity_ID, ga.spiritmanager_ID, ga.totalDamage, ga.DateCreated, 
                         sm.ManagerName, sm.galaxycard_ID, gr.Name as raidName
        FROM guildactivity ga
        INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = ga.spiritmanager_ID
        LEFT JOIN galaxyraid gr ON gr.galaxyraid_ID = ga.activityItem_ID
        WHERE ga.guild_ID = $guildId AND ga.galaxyactivity_ID = 16
        ORDER BY ga.DateCreated DESC
        LIMIT 25
      ";
    $resultGuildActivity = mysqli_query($connect, $getGuildActivity);


    if (isset($resultGuildActivity) && $resultGuildActivity->num_rows > 0){

      echo '<h3>Recent activity</h3>';

      echo '<div class="ctnActivityLog">';
        while($row = mysqli_fetch_array($resultGuildActivity)){
          $formatted_date = date("Y-m-d - H:i", strtotime($row['DateCreated']));

          echo '<div class="activityLogItem">';

            echo '<div class="logItemInt">';
              if ($row["galaxycard_ID"] > 0){
                echo '<div class="cardItem cardAvatar mini" style="background-image: url(DATA/CARD/'.$row["galaxycard_ID"].'_tn.jpg);"></div>';
              }else{
                echo '<div class="cardItem cardAvatar mini cardAvatarDefault" style="background:#000;"></div>'; 
              }

              echo '<div class="logText">'.$row['ManagerName'].' threw a bomb at '.$row['raidName'].'!</div>';

              echo '<div>+'.$row['totalDamage'].' DMG</div>';

              echo '<div title="'.$formatted_date.'">'.timeAgo($row['DateCreated']).'</div>';

            echo '</div>';

          echo '</div>';
        }
      echo '</div>';

    }




    echo '</div>';




    /* Survey Stats */
    echo '<br><h2>Guild Stats</h2>';

    $getSurveyStatCat = "SELECT sc.surveyCat_ID, sc.Title

                        ,(SELECT SUM(gss.supportNb) 
                          FROM galaxysurveysupport gss
                          INNER JOIN surveychoice sch ON sch.surveychoice_ID = gss.surveychoice_ID
                          INNER JOIN survey s ON s.survey_ID = sch.survey_ID
                          WHERE s.surveyCat_ID = sc.surveyCat_ID AND gss.spiritmanager_ID IN ($guildMemberLst)
                        ) as SupportCount

            FROM surveycat sc

            WHERE active = 1 AND sc.surveyCat_ID != 9

            ORDER BY SupportCount DESC
            LIMIT 10
            ";
    $resultSurveyStatCat = mysqli_query($connect, $getSurveyStatCat);


    echo '<table>
      <tr><td colspan="6"><b>Survey Categories</b></td></tr>';

      echo '<tr><td></td><td>Survey</td><td>Support</td></tr>';

      $rowCount = 0;

      while($row = mysqli_fetch_array($resultSurveyStatCat)){
        if (isset($row['SupportCount'])) {
          $rowCount++;
          $supportCount = $row['SupportCount'];
          
          if ($rowCount == 1) {
            if ($supportCount > 0) {
              $maxStatValue = $supportCount;
            }else{
              $maxStatValue = 1;
            }
          }

          $statWidth = $supportCount/$maxStatValue*100;

          echo '<tr>
              <td>'.$rowCount.'</td>
              <td><strong>'.$row['Title'].'</strong></td>
              <td class="colStatBar"><span class="statBar" style="width:'.$statWidth.'%">'.$supportCount.'</span></td>';
          echo '</tr>';
        }
      }

    echo '</table><br><br>';





    /* Survey choice Stats */
    $getInfluenceMap = "SELECT sc.surveychoice_ID, sc.Title as choiceTitle, s.Title as surveyTitle

                        ,(SELECT SUM(gss.supportNb) 
                          FROM galaxysurveysupport gss
                          WHERE gss.surveychoice_ID = sc.surveychoice_ID AND gss.spiritmanager_ID IN ($guildMemberLst)
                        ) as SupportCount

            FROM surveychoice sc
            INNER JOIN survey s ON s.survey_ID = sc.survey_ID

            WHERE s.surveyCat_ID != 8

            ORDER BY SupportCount DESC
            LIMIT 20
            ";
    $resultInfluenceMap = mysqli_query($connect, $getInfluenceMap);

    //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


    echo '<table>
      <tr><td colspan="6"><b>Popular Choices</b></td></tr>';

      echo '<tr><td></td><td>Survey</td><td>Choice</td><td>Support</td><td></td></tr>';

      $rowCount = 0;

      while($row = mysqli_fetch_array($resultInfluenceMap)){
        if (isset($row['SupportCount'])) {
          $rowCount++;
          $nbAnswer = $row['SupportCount'];
          $surveyChoiceId = $row['surveychoice_ID'];

          $getTopSupport = "SELECT gss.surveychoice_ID, gss.SpiritManager_ID, gss.surveychoice_ID, gss.supportNb, gss.tierLevel,
                          sc.Title as choiceTitle, sm.ManagerName

              FROM galaxysurveysupport gss
              INNER JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
              INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.spiritmanager_ID

              WHERE gss.surveychoice_ID = '$surveyChoiceId' AND gss.spiritmanager_ID IN ($guildMemberLst)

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
              <td><strong>'.$row['surveyTitle'].'</strong></td>
              <td>'.$row['choiceTitle'].'</td>
              <td class="colStatBar"><span class="statBar" style="width:'.$statWidth.'%">'.$nbAnswer.'</span></td>
              <td>';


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


          echo '</td></tr>';
        }
      }

    echo '</table><br><br>';


  }// if guildCheck

?>


<!-- /Raids ------------------ -->


<script type='text/javascript'>

  $(".btAddRaid").click(function() {
    var itemId = $(this).attr('rel');

    $("#addRaidId").val(itemId);
    $("#addRaidForm").submit();
  });

  $(".btJoin").click(function() {
    var itemId = $(this).attr('rel');

    $("#addGuildActId").val(itemId);
    $("#addGuildActForm").submit();
  });

</script>


</body>
</html> 
