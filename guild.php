<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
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


    echo '<div class="consolePanel compactPanel"><h2>Guild Members</h2><div class="cList">';

    while($row = mysqli_fetch_array($resultGuildMember)){
      $rowCount++;
      $formatted_date = date("Y-m-d - H:i", strtotime($row['DateLogin']));

      if ($rowCount == 1) {
        $guildMemberLst = $guildMemberLst.$row["spiritmanager_ID"];
      }else{
        $guildMemberLst = $guildMemberLst.",".$row["spiritmanager_ID"];
      }

      $memberLv = playerLevelInfo($row['nbExp'])['level'];
      $memberPower = playerTotalPower($connect, $row['spiritmanager_ID']);

      echo '<div class="cRow cMember">';

      if ($row["galaxycard_ID"] > 0){
        echo '<div class="cardItem cardAvatar mini" style="background-image: url(DATA/CARD/'.(int)$row["galaxycard_ID"].'_tn.jpg);"></div>';
      }else{
        echo '<div class="cardItem cardAvatar mini cardAvatarDefault" style="background:#000;"></div>';
      }

      echo '<span class="cMain">
              <span class="cMemName"><b>'.htmlspecialchars($row['ManagerName']).'</b>'.($row["guildrole"] == 1 ? '<span class="cCat">Leader</span>' : '').'</span>
              <span class="cStats">
                <span class="cStat cStatLv"><span>Lv</span><b>'.(int)$memberLv.'</b></span>
                <span class="cStat cStatPower"><span>Power</span><b>'.number_format($memberPower).'</b></span>
                <span class="cStat"><span>Shards</span><b>'.(int)$row['ShardCount'].'</b></span>
                <span class="cStat"><span>Cards</span><b>'.(int)$row['CardCount'].'</b></span>
                <span class="cStat"><span>Survey</span><b>'.(int)$row['SurveyCount'].'</b></span>
                <span class="cStat"><span>Rankings</span><b>'.(int)$row['RankingCount'].'</b></span>
              </span>
            </span>';

      echo '<span class="cDate" title="'.$formatted_date.'">'.timeAgo($row['DateLogin']).'</span>';

      echo '</div>';
    }

    echo '</div></div><br>';


    // Guild acts list ------------- -->
    echo '<div class="consolePanel compactPanel">
          <h2>Guild Activities</h2>

          <form id="addGuildActForm" method="post" action="">
            <input type="hidden" name="sentAddGuildAct" value="1">
            <input type="hidden" name="addGuildActId" id="addGuildActId" value="0">
          </form>';

          // rooms waiting for players first, then the started ones, newest first
          $getPgameList = "SELECT gpg.gplayergame_ID, gpg.title, gpg.gameStatus_ID, sm.ManagerName
                           ,(SELECT COUNT(spiritmanager_ID) FROM gplayerjctmanager pjm WHERE gpg.gplayergame_ID = pjm.gplayergame_ID) as PlayerCount
                           ,(SELECT COUNT(spiritmanager_ID) FROM gplayerjctmanager pjm WHERE gpg.gplayergame_ID = pjm.gplayergame_ID AND pjm.spiritmanager_ID = $managerId) as isJoined
            FROM gplayergame gpg
            LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = gpg.spiritmanager_ID
            WHERE gpg.active = 1 AND gpg.guild_ID = $guildId
            ORDER BY (gpg.gameStatus_ID = 1) DESC, gpg.DateCreated DESC";
          $resultPgameList = mysqli_query($connect, $getPgameList);

          echo '<div class="cList">';

          $nbActivities = 0;
          while($resultPgameList && ($row = mysqli_fetch_array($resultPgameList))){
            $nbActivities++;
            $waiting = ($row['gameStatus_ID'] == 1);

            echo '<div class="cRow cActivity">
                    <span class="cMain"><b>'.htmlspecialchars($row['title']).'</b><span class="cSub">by '.htmlspecialchars($row['ManagerName']).'</span></span>
                    <span class="cStatus '.($waiting ? 'waiting' : 'started').'">'.($waiting ? 'Waiting for players' : 'Game started').'</span>
                    <span class="cPts" title="Players">'.(int)$row['PlayerCount'].' player'.($row['PlayerCount'] == 1 ? '' : 's').'</span>
                    <span class="cAct">';

            if ($row['isJoined'] > 0) {
              echo '<a href="gameLobby.php?roomId='.(int)$row['gplayergame_ID'].'" class="button1 small">Go to Lobby</a>';
            }else if ($waiting) {
              echo '<a href="javascript:;" rel="'.(int)$row['gplayergame_ID'].'" class="btJoin button1 small">Join</a>';
            }

            echo '</span></div>';
          }

          if (!$nbActivities) {
            echo '<div class="cRow"><span class="cMain"><span class="cSub">No activities right now. Rooms started by your guildmates will show up here.</span></span></div>';
          }

    echo '</div></div>';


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


    echo '<div class="consolePanel compactPanel"><h2>Survey Categories</h2><div class="cList">';

      $rowCount = 0;

      while($row = mysqli_fetch_array($resultSurveyStatCat)){
        if (isset($row['SupportCount'])) {
          $rowCount++;
          $supportCount = $row['SupportCount'];

          if ($rowCount == 1) {
            $maxStatValue = ($supportCount > 0) ? $supportCount : 1;
          }

          $statWidth = $supportCount/$maxStatValue*100;

          echo '<div class="cRow">
              <span class="cRank">'.$rowCount.'</span>
              <span class="cMain"><b>'.htmlspecialchars($row['Title']).'</b></span>
              <span class="cBar"><span class="statBar" style="width:'.$statWidth.'%">'.(int)$supportCount.'</span></span>
              </div>';
        }
      }

    echo '</div></div><br>';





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


    echo '<div class="consolePanel compactPanel"><h2>Popular Choices</h2><div class="cList">';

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
            $maxStatValue = ($nbAnswer > 0) ? $nbAnswer : 1;
          }

          $statWidth = $nbAnswer/$maxStatValue*100;

          echo '<div class="cRow">
              <span class="cRank">'.$rowCount.'</span>
              <span class="cMain"><b>'.htmlspecialchars($row['surveyTitle']).'</b><span class="cSub">'.htmlspecialchars($row['choiceTitle']).'</span></span>
              <span class="cBar"><span class="statBar" style="width:'.$statWidth.'%">'.(int)$nbAnswer.'</span></span>
              <span class="cAct">
                <div class="btIconCtn">
                  <a href="javascript:;" class="button1 small btIcon">+</a>
                  <div class="btSubmenu">
                    <ul class="listSupporter">';
          while($row2 = mysqli_fetch_array($resultTopSupport)){
            echo '<li>'.htmlspecialchars($row2['ManagerName']).' - '.(int)$row2['supportNb'].'</li>';
          }
          echo '    </ul>
                  </div>
                </div>
              </span>
              </div>';
        }
      }

    echo '</div></div>';


  } else if (!isset($_SESSION["ManagerId"])) {
    echo '<p>Log in to find a guild.</p>';
  } else {
    /* No guild yet: search the guilds by name and join one */
    $guildQuery = trim($_GET['q'] ?? '');
    $guildResults = guildSearch($connect, $guildQuery);

    echo '<div class="consolePanel compactPanel guildFind">
            <h2>Find a Guild</h2>
            <p class="taskDescr">You are not in a guild yet. Search by name to find one, then join it.</p>
            <form method="get" action="guild.php" class="guildSearch">
              <input type="text" name="q" value="'.htmlspecialchars($guildQuery).'" placeholder="Guild name&hellip;" maxlength="60" autocomplete="off">
              <button type="submit" class="button1 small" title="Search" aria-label="Search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M15.5 15.5L21 21" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>
              </button>
            </form>
            <h3>'.($guildQuery == '' ? 'Biggest guilds' : count($guildResults).' result'.(count($guildResults) == 1 ? '' : 's').' for &ldquo;'.htmlspecialchars($guildQuery).'&rdquo;').'</h3>
            <div class="cList">';

    foreach ($guildResults as $guild) {
      echo '<div class="cRow cGuild">
              <span class="cMain"><b>'.htmlspecialchars($guild['Name']).'</b><span class="cSub">'.($guild['Descr'] != '' ? htmlspecialchars($guild['Descr']) : 'No description yet.').'</span></span>
              <span class="cCat">Lv '.(int)$guild['guildLvl'].'</span>
              <span class="cPts" title="Members">'.(int)$guild['MemberCount'].' member'.($guild['MemberCount'] == 1 ? '' : 's').'</span>
              <form method="post" action="guild.php" class="cAct">
                <input type="hidden" name="sentJoinGuild" value="'.(int)$guild['guild_ID'].'">
                <button type="submit" class="button1 small">Join</button>
              </form>
            </div>';
    }

    if (!count($guildResults)) {
      echo '<div class="cRow"><span class="cMain"><span class="cSub">No guild found. Try another word.</span></span></div>';
    }

    echo '</div></div>';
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
