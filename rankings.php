<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

  require_once __DIR__.'/module/arenaHelpers.php';
  // Token used by the selected ranking category (general token, or a special one: see rankingTokenType())

  // A player that came in through the Stats Master only has the category of their specialty (and its starter survey until they support it)
  $statsView = statsRankingsView($connect, (int)$managerId, $storyProgress);
  if ($statsView && !(isset($_GET["surveyCat"]) && (int)$_GET["surveyCat"] === 0) && !in_array((int)($_GET["surveyCat"] ?? 0), $statsView['cats'])) { $_GET["surveyCat"] = $statsView['cat']; }
  $statsStarterOnly = ($statsView && !$statsView['open'] && (int)$_GET["surveyCat"] == $statsView['cat']);   // only the starter survey until it is supported

  $rankCatId = isset($_GET["surveyCat"]) ? (int)$_GET["surveyCat"] : 4;
  $rankTokenTypeId = rankingTokenType($rankCatId);
  $rankTokenSpecial = ($rankTokenTypeId != 1);

  $nbRankToken = $nbToken;
  $nbRankTokenMax = 0;

  if ($rankTokenSpecial) {
    $nbRankToken = 0;
    $nbRankTokenMax = 10;

    $getTokenRank = "SELECT gjm.Qty, gjm.qtyMax
      FROM gtokenjctmanager gjm
      WHERE gjm.SpiritManager_ID = ".(int)$managerId." AND gjm.galaxytokentype_ID = $rankTokenTypeId";
    $resultTokenRank = mysqli_query($connect, $getTokenRank);
    $rowTokenRank = mysqli_fetch_array($resultTokenRank);

    if ($rowTokenRank) {
      $nbRankToken = (int)$rowTokenRank["Qty"];
      $nbRankTokenMax = (int)$rowTokenRank["qtyMax"];
    }
  }


  $getUpgradeMsg = "SELECT gss.surveychoice_ID, gss.SpiritManager_ID, gss.supportNb, gss.tierLevel, gss.influenceNb, gss.DateEdit, 
                      sc.Title as choiceTitle, s.Title as surveyTitle, sc.galaxycard_ID, sc.externalImg, sc.npcImg_ID, gn.npcName

          FROM galaxysurveysupport gss
          LEFT JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
          LEFT JOIN galaxynpc gn ON gn.galaxynpc_ID = sc.npcImg_ID
          LEFT JOIN survey s ON s.survey_ID = sc.survey_ID
          LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.SpiritManager_ID

          WHERE gss.alertMsg = 1 AND gss.spiritmanager_ID = '$managerId'

          ORDER BY gss.DateEdit DESC
          LIMIT 1
          ";
  $resultUpgradeMsg = mysqli_query($connect, $getUpgradeMsg);



  if (isset($resultUpgradeMsg) && $resultUpgradeMsg->num_rows > 0){
    while($rowU = mysqli_fetch_array($resultUpgradeMsg)){
      $skillId = 14;

      $getSkillCheck = "SELECT galaxyskill_ID, nbExp
        FROM gskilljctmanager
        WHERE galaxyskill_ID = $skillId AND SpiritManager_ID = $managerId";
      $resultSkillCheck = mysqli_query($connect, $getSkillCheck);
      $rowSkillCheck = mysqli_fetch_array($resultSkillCheck);

      $itemId = $rowU['surveychoice_ID'];
      $prevTierLevel = $rowU['tierLevel']-1;
      $prevExp = $rowSkillCheck['nbExp']-1;

      // portrait of the choice: its card, its NPC (bigger picture from tier 3) or its external picture
      $resultImg = '';
      if ($rowU['galaxycard_ID'] > 0){ $resultImg = 'DATA/CARD/'.$rowU['galaxycard_ID'].'_tn.jpg'; }
      if ($rowU['npcImg_ID'] > 0){ $resultImg = 'DATA/NPC/'.$rowU['npcImg_ID'].($rowU['tierLevel'] >= 3 ? '_mid.png' : '_tn.png'); }
      if (!empty($rowU['externalImg'])){ $resultImg = $rowU['externalImg']; }

      $resultStats = [
        ['Ranking Exp', $prevExp.' <span class="urArrow sm">&rarr;</span> '.$rowSkillCheck['nbExp']],
        ['Credits', '&minus;'.getLevelUpCost($prevTierLevel)],
      ];
      if ($rowU['npcImg_ID'] > 0){
        $resultStats[] = [htmlspecialchars($rowU['npcName']).' shard'.($rowU['tierLevel'] > 2 ? 's' : ''), '+'.($rowU['tierLevel']-1)];
      }

      echo upgradeResultWindow('ctnFxd', 'Rank upgraded', $rowU['choiceTitle'], $rowU['surveyTitle'], $resultImg,
                               3, $prevTierLevel, $rowU['tierLevel'], 'tier', 'Tier '.$prevTierLevel.' <span class="urArrow">&rarr;</span> Tier '.$rowU['tierLevel'], $resultStats,
                               '<a href="javascript:;" class="button1 small btUpradeConfirm">Confirm</a>
                                <form id="upradeConfirmForm" method="post" action="">
                                  <input type="hidden" name="sentUpradeConfirm" value="1">
                                  <input type="hidden" name="upradeConfirmId" id="upradeConfirmId" value="'.$itemId.'">
                                </form>', false);
    }
  }

  // Trivia Master run result (set when a run ends, shown once)
  echo triviaResultWindow();

  // Survey Quest reward (set when a step is completed, shown once)
  if ( !empty($_SESSION["questReward"]) ){
    $questReward = $_SESSION["questReward"];
    unset($_SESSION["questReward"]);
    echo upgradeResultWindow('ctnFxdQuest', 'Survey Quest complete', $questReward['title'], 'Data handed in. Your reward:', '', 0, 0, 0, 'tier', 'Reward', $questReward['lines'],
                             '<a href="javascript:;" class="button1 small btCloseResult">Continue</a>', false);
  }

  // NPC star upgrade result (set by the upgrade handler, shown once)
  if ( !empty($_SESSION["npcStarResult"]) ){
    $starResult = $_SESSION["npcStarResult"];
    unset($_SESSION["npcStarResult"]);

    echo upgradeResultWindow('ctnFxdStar', 'Star rank upgraded', $starResult['name'], 'Stats are unchanged for now', 'DATA/NPC/'.(int)$starResult['npcId'].'_mid.png',
                             NPC_STAR_MAX, $starResult['before'], $starResult['after'], 'star', $StarLvlArray[$starResult['before']] != '' ? $StarLvlArray[$starResult['before']].' <span class="urArrow">&rarr;</span> '.$StarLvlArray[$starResult['after']] : 'New '.$StarLvlArray[$starResult['after']],
                             [['Shards spent', '&minus;'.(int)$starResult['shards']]],
                             '<a href="javascript:;" class="button1 small btCloseResult">Continue</a>', false);
  }

  
?>

<h1>Rankings</h1>

<div class="ctnFxdWindow" id="videoWin"><div class="ctnCardDetail upgradeResult videoResult">
  <button type="button" class="close-btn" aria-label="Close">&times;</button>
  <div class="urLabel" id="videoTitle"></div>
  <div class="videoFrame"></div>
</div></div>
<script>
  $(function(){
    var w = $("#videoWin");
    function closeVideo(){ w.hide().find(".videoFrame").empty(); }
    $(document).on("click", ".btVideo", function(){
      $("#videoTitle").text($(this).data("title"));
      w.find(".videoFrame").html('<iframe src="https://www.youtube.com/embed/' + encodeURIComponent($(this).data("video")) + '?autoplay=1&rel=0" title="Video" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>');
      w.css("display", "block");
    });
    w.on("click", function(e){ if (e.target === this || $(e.target).closest(".close-btn").length) { closeVideo(); } });
    $(document).on("keydown", function(e){ if (e.key === "Escape") { closeVideo(); } });
  });
</script>

<?php stationTutorial($connect, (int)$managerId, AREA_RANKINGS, 'Rankings', [
  ['Support', 'Press <b>Support</b> on your favorite choice. It costs <b>1 token</b>.'],
  ['Upgrade', 'After <b>3 supports</b>, the <b>+</b> button lets you <b>upgrade</b> that choice with credits.'],
  ['More rankings', '<b>Support</b> your favorite here to open the <b>other rankings</b>.'],
]); ?>


<?php ///////////////////////////////////////////////////////////////////////// 

  if ( isset($_GET["surveyCat"]) ){
    $filterSurveyCat = (int)$_GET["surveyCat"];   // 0 = Featured
  }else{
    $filterSurveyCat = 4; //default: Game
  }
  

  // Ranking / Surveys
  if ( isset($_SESSION["ManagerId"]) ){

    if ( !isset($_GET["surveyAct"]) ){
      echo '<h2>Rankings</h2>';

      if ($rankTokenSpecial) {
        list($rankTokenName, $rankTokenClass) = tokenTypeStyle($rankTokenTypeId);
        echo isset($autoTokenInfo[$rankTokenTypeId]) ? arenaTokenLine($autoTokenInfo[$rankTokenTypeId], $rankTokenTypeId) : '<span class="tokenCtn tRank '.$rankTokenClass.'"><b>'.$rankTokenName.':&nbsp;</b> '.$nbRankToken.' / '.$nbRankTokenMax.'<span></span></span>';
      }else {
        echo '<span class="tokenCtn tRank"><b>Tokens:&nbsp;</b> '.$nbToken.'<span></span></span>';
      }

      $tabLinks = [0 => 'Featured', 4 => 'Game Rankings', 12 => 'Vids', 5 => 'Best of the Year', 6 => 'Music', 7 => 'Battle Spirits', 2 => 'Requests'];
      if ($statsView) { $tabLinks = [0 => 'Featured'] + array_intersect_key($tabLinks, array_flip($statsView['cats'])); }   // Featured is always there the specialty and the topics the Stats Master taught
      if (isAdmin()) { $tabLinks[8] = 'Classified'.adminTag(); }
      echo '<div class="menuTab">';
      foreach ($tabLinks as $tabCat => $tabName) {
        echo '<a href="rankings.php?surveyCat='.$tabCat.'" class="'.($filterSurveyCat == $tabCat ? 'active' : '').'">'.$tabName.'</a>';
      }
      echo '</div>';

      // Phone: the same categories as a drop down (CSS shows one or the other)
      $catOptions = [0 => 'Featured', 4 => 'Game Rankings', 12 => 'Vids', 5 => 'Best of the Year', 6 => 'Music', 7 => 'Battle Spirits', 2 => 'Requests'];
      if ($statsView) { $catOptions = [0 => 'Featured'] + array_intersect_key($catOptions, array_flip($statsView['cats'])); }   // Featured is always there
      if (isAdmin()) { $catOptions[8] = 'Classified (Admin only)'; }
      echo '<select class="catSelect" aria-label="Ranking category" onchange="location.href=\'rankings.php?surveyCat=\'+this.value">';
      foreach ($catOptions as $catId => $catName) {
        echo '<option value="'.$catId.'"'.($filterSurveyCat == $catId ? ' selected' : '').'>'.$catName.'</option>';
      }
      echo '</select>';

      $getStats = "SELECT gss.surveychoice_ID, gss.SpiritManager_ID, gss.supportNb, gss.DateEdit, 
                          sc.Title as choiceTitle, s.Title as surveyTitle, s2.Title as surveyTitle2, sa.textAnswer, sm.ManagerName, cat.Title as catTitle

              FROM galaxysurveysupport gss
              LEFT JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
              LEFT JOIN surveyanswer sa ON sa.surveyanswer_ID = gss.surveyanswer_ID
              LEFT JOIN survey s ON s.survey_ID = sc.survey_ID
              LEFT JOIN survey s2 ON s2.survey_ID = sa.survey_ID
              LEFT JOIN surveycat cat ON cat.surveyCat_ID = COALESCE(s.surveyCat_ID, s2.surveyCat_ID)
              LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.SpiritManager_ID

              ORDER BY gss.DateEdit DESC
              LIMIT 10
              ";
      $resultStats = mysqli_query($connect, $getStats);

      /* Survey Type 2 Choice */
      $getSurvey = "SELECT s.survey_ID, s.Title, s.Question, s.featured
                    ,(SELECT SUM(gss.supportNb) 
                      FROM galaxysurveysupport gss 
                      LEFT JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                      WHERE sc.survey_ID = s.survey_ID AND gss.spiritmanager_ID = '$managerId' 
                    ) as MySupportCount

                    ,(SELECT SUM(gss.supportNb)
                      FROM galaxysurveysupport gss
                      LEFT JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                      WHERE sc.survey_ID = s.survey_ID
                    ) as TotalSupportCount

                    ,(SELECT survey.survey_ID
                      FROM galaxysurveysupport gss 
                      LEFT JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                      LEFT JOIN survey ON survey.survey_ID = sc.survey_ID
                      WHERE gss.spiritmanager_ID = '$managerId' AND sc.surveyChoice_ID > 0
                      ORDER BY gss.DateEdit DESC
                      LIMIT 1
                    ) as MostRecentSurveyId

            FROM survey s

            WHERE s.active = 1 AND surveyType_ID = 2 AND ".($filterSurveyCat == 0 ? 's.featured = 1' : "surveyCat_ID = $filterSurveyCat")."
                  ".($statsStarterOnly ? 'AND s.survey_ID = '.(int)$statsView['survey'] : '')."
            ORDER BY s.survey_ID DESC
            ";
      // Best of the Year: year filter built from the years found in the survey titles
      $yearList = []; $filterYear = 0;
      if ($filterSurveyCat == 5) {
        $resYears = mysqli_query($connect, "SELECT Title FROM survey WHERE active = 1 AND surveyType_ID = 2 AND surveyCat_ID = 5");
        while ($resYears && ($ry = mysqli_fetch_assoc($resYears))) {
          if (preg_match_all('/\b(19|20)\d{2}\b/', $ry['Title'], $mY)) { foreach ($mY[0] as $y) { $yearList[(int)$y] = (int)$y; } }
        }
        rsort($yearList);
        $filterYear = (int)($_GET['year'] ?? 0);
        if (!in_array($filterYear, $yearList, true)) { $filterYear = 0; }
        if ($filterYear) { $getSurvey = str_replace('ORDER BY s.survey_ID DESC', "AND s.Title LIKE '%".$filterYear."%' ORDER BY s.survey_ID DESC", $getSurvey); }
      }
      $resultSurvey = mysqli_query($connect, $getSurvey);


      echo '<div class="consolePanel rkPanel"><table class="rkTable">
      <tr><td><b>Ranking Surveys</b><br>Spend tokens to support your favorite choices and gain influence.';
      if (count($yearList) > 1) {
        echo '<div class="menuTab yearFilter" role="group" aria-label="Year"><a href="rankings.php?surveyCat=5" class="'.($filterYear ? '' : 'active').'">All</a>';
        foreach ($yearList as $y) { echo '<a href="rankings.php?surveyCat=5&amp;year='.$y.'" class="'.($filterYear == $y ? 'active' : '').'">'.$y.'</a>'; }
        echo '</div>';
      }
      echo '</td></tr>';

      while($row = mysqli_fetch_array($resultSurvey)){

        $surveyId = $row['survey_ID'];
        $mostRecentSurveyId = $row['MostRecentSurveyId'];

        $activeClass = "";
        $activeTable = "";

        $openSurveyId = (int)($_GET['open'] ?? 0);
        if ($openSurveyId > 0 ? $surveyId == $openSurveyId : ($surveyId == $mostRecentSurveyId || $statsStarterOnly)) {   // the starter survey of a new player starts opened
          $activeClass = "slideOpen";
          $activeTable = 'style="display: table;"';
        }


        $getQAnswer = "SELECT sc.surveychoice_ID, sc.survey_ID, sc.Title as choiceTitle, sc.nbPoint, sc.rank, sc.galaxycard_ID, sc.npcImg_ID, 
                              sc.externalImg, sc.youtubeId
                              , gn.className, gn.typeName, gn.Dmg, gn.Stamina

                      ,(SELECT COUNT(sa.surveyanswer_ID) FROM surveyanswer sa WHERE sa.textAnswer = sc.Title) as OpenVoteCount
                      ,(SELECT SUM(gss.supportNb) FROM galaxysurveysupport gss WHERE gss.surveychoice_ID = sc.surveychoice_ID ) as SupportCount
                      ,(SELECT SUM(gss.supportNb) FROM galaxysurveysupport gss WHERE gss.surveychoice_ID = sc.surveychoice_ID AND gss.spiritmanager_ID = '$managerId' ) as MySupportCount
                      ,(SELECT gss.tierLevel FROM galaxysurveysupport gss WHERE gss.surveychoice_ID = sc.surveychoice_ID AND gss.spiritmanager_ID = '$managerId' ) as MyTierLevel
                      ,".($filterSurveyCat == 7 ? "(SELECT SUM(b.amount) FROM gsurveybet b WHERE b.surveychoice_ID = sc.surveychoice_ID AND b.spiritmanager_ID = '$managerId' AND b.status = 0)" : "0")." as MyBet
                      ,".($filterSurveyCat == 7 ? "(SELECT COALESCE(SUM(b.amount), 0) FROM gsurveybet b WHERE b.surveychoice_ID = sc.surveychoice_ID AND b.status = 0)" : "0")." as BetTotal
                      ,".($filterSurveyCat == 7 ? "(SELECT COUNT(*) FROM gsurveybet b WHERE b.surveychoice_ID = sc.surveychoice_ID AND b.status = 0)" : "0")." as BetCount

              FROM surveychoice sc
              LEFT JOIN galaxynpc gn ON gn.galaxynpc_ID = sc.npcImg_ID
              WHERE sc.survey_ID = '$surveyId'
              ORDER BY SupportCount DESC, sc.nbPoint DESC, sc.surveychoice_ID
        ";
        // Battle Spirits: credits bet on the whole survey (open bets), to tell how much of it is on each fighter
        $betPool = 0;
        if ($filterSurveyCat == 7) {
          $resultPool = mysqli_query($connect, "SELECT COALESCE(SUM(b.amount), 0) AS t FROM gsurveybet b INNER JOIN surveychoice sc ON sc.surveyChoice_ID = b.surveychoice_ID WHERE sc.survey_ID = ".(int)$surveyId." AND b.status = 0");
          $rowPool = $resultPool ? mysqli_fetch_assoc($resultPool) : null;
          $betPool = $rowPool ? (int)$rowPool['t'] : 0;
        }
        $resultQAnswer = mysqli_query($connect, $getQAnswer);

        
        echo '<tr>
            <td><strong>'.$row['Question'].((int)$row['featured'] === 1 ? ' <span class="rlTag">2x exp</span>' : '').' <a href="javascript:;" class="btToggleRanking '.$activeClass.'" rel="'.$row['survey_ID'].'">+</a><span class="rkSum">Total '.(int)$row['TotalSupportCount'].'<br><em>You '.(int)$row['MySupportCount'].'</em></span></strong> 
            <span class="supportTotal">Total:'.$row['MySupportCount'].'</span>';

        echo '<div id="rankingList'.$row['survey_ID'].'" class="rankingList listToggle'.($filterSurveyCat == 7 ? ' betList' : '').'" '.$activeTable.'><div class="rkLegend"><span class="rkLgTotal">Total support</span><span class="rkLgMine">Yours</span></div><table>';

        echo '<tr><td></td><td>Name</td><td>Support</td><td></td>'.($filterSurveyCat == 7 ? '<td>Bet</td>' : '').'<td></td></tr>';

        $rowCount = 0;

        while($rowA = mysqli_fetch_array($resultQAnswer)){
          $rowCount++;

          $nbAnswer = $rowA['SupportCount'];
          $nbMySupport = $rowA['MySupportCount'];
          $myTierLevel = $rowA['MyTierLevel'];
          $myTierLevelNext = $rowA['MyTierLevel']+1;
          $imagePath = '';
          $imageClass = '';

          if ($rowCount == 1) {
            if ($nbAnswer > 0) {
              $maxStatValue = $nbAnswer;
            }else{
              $maxStatValue = 1;
            }
          }

          $statWidth = $nbAnswer/$maxStatValue*100;

          $statLvlProgress = $nbMySupport/3*100;
          if ($statLvlProgress > 100) { $statLvlProgress = 100; }

          echo '<tr>';
          echo '<td>'.$rowCount.'</td>';
          echo '<td><div class="choiceBlock">';

          if ($rowA['galaxycard_ID'] > 0){
            $imagePath = 'DATA/CARD/'.$rowA['galaxycard_ID'].'_tn.jpg';
            echo '<div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.$rowA['galaxycard_ID'].'_tn.jpg);"></div>';
          }

          if ($rowA['npcImg_ID'] > 0){
            $imagePath = 'DATA/NPC/'.$rowA['npcImg_ID'].'_tn.png';
            $imageClass = 'tn';

            if ( $myTierLevel >= 3){
              $imagePath = 'DATA/NPC/'.$rowA['npcImg_ID'].'_mid.png';
              $imageClass = 'mid';
            }

            echo '<div class="cardItem cardAvatar" style="background-image: url(DATA/NPC/'.$rowA['npcImg_ID'].'_tn.png);"></div>';
          }

          echo $rowA['choiceTitle'];

          $extImg = trim((string)$rowA['externalImg']);
          if ($extImg !== '' && strtolower($extImg) !== 'null') { // no picture saved: no magnifier
            $imagePath = $extImg;
            echo ' <span class="smallIcon" tabindex="0" title="Picture"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><circle cx="10" cy="10" r="6" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M15 15l6 6" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/></svg><img src="'.htmlspecialchars($extImg, ENT_QUOTES).'" alt=""></span>';
          }

          if (!empty($rowA['youtubeId']) && preg_match('/^[A-Za-z0-9_-]{6,20}$/', $rowA['youtubeId'])) {
            echo ' <a href="javascript:;" class="btVideo" data-video="'.$rowA['youtubeId'].'" data-title="'.htmlspecialchars($rowA['choiceTitle'], ENT_QUOTES).'" title="Watch the video" aria-label="Watch the video"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M10 9l5 3-5 3z" fill="currentColor"/></svg></a>';
          }

          echo '</td></div>';

          //echo '<td>'.$rowA['OpenVoteCount'].'</td>';

          echo '<td class="colStatBar"><span class="statBar" style="width:'.$statWidth.'%">'.$nbAnswer.'</span></td>';

          echo '<td class="colStatBar small"><span class="statBar tier'.$myTierLevel.'" style="width:'.$statLvlProgress.'%">'.$nbMySupport.'</span></td>';

          if ($filterSurveyCat == 7) {   // Battle Spirits: the credits I bet on this fighter
            $myBet = (int)$rowA['MyBet'];
            echo '<td class="colBet">'.($myBet > 0 ? '<span class="betAmount" title="Your bet on this fighter">'.$myBet.' cr</span>' : '<span class="betNone">&ndash;</span>').'</td>';
          }

          if ($nbRankToken < 1){
            echo '<td><a title="Out of tokens" class="button1 small disabled">Support</a></td>';
          }else{
            echo '<td><form id="surveyForm'.$rowA['surveychoice_ID'].'" method="post" action="" class="formStyle">
                    <input type="hidden" name="sentSurveyRank" value="'.$rowA['surveychoice_ID'].'">
                    <button type="submit" class="button1 small">Support</button>';

                if ($nbMySupport >= 3){
                  echo '<div class="btIconCtn">
                          <a href="javascript:;" class="button1 small btIcon">+</a>
                          <div class="btSubmenu tier'.$myTierLevel.'">';

                          //$baseCost = 25;
                          $upgradeCost = getLevelUpCost($myTierLevel);

                          $btUpgradeText = 'Upgrade to Tier '.$myTierLevelNext.' ('.$upgradeCost.'cr)';

                          if ( $myTierLevel == 1){
                            if ($nbCredit >= $upgradeCost) {
                              echo '<a href="javascript:;" class="button1 small btUpgradeRank" rel="'.$rowA['surveychoice_ID'].'" data-rank="2">'.$btUpgradeText.'</a>';
                            }else{
                              echo '<a title="Not enough credits" class="button1 small disabled">'.$btUpgradeText.'</a>';
                            }
                          }else{
                            echo '<a href="javascript:;" class="button1 small btDetail" rel="'.$rowA['surveychoice_ID'].'">Details</a>';
                          }

                          // Battle Spirits: bet credits on this fighter to win its next fight (upgraded choices only)
                          if ($filterSurveyCat == 7 && $myTierLevel >= 2) {
                            if ((int)$rowA['MyBet'] > 0) {
                              echo '<span class="betPlaced">Bet placed: '.(int)$rowA['MyBet'].' cr</span>';
                            } else {
                              foreach ([25, 50, 100] as $betAmount) {
                                if ($nbCredit >= $betAmount) {
                                  echo '<a href="javascript:;" class="button1 small btBet" rel="'.$rowA['surveychoice_ID'].'" data-amount="'.$betAmount.'" title="Bet on this fighter\'s next fight">Bet '.$betAmount.' cr</a>';
                                } else {
                                  echo '<a title="Not enough credits" class="button1 small disabled">Bet '.$betAmount.' cr</a>';
                                }
                              }
                            }
                          }
                          

                  echo '  </div>
                        </div>';
                }

                echo '</form>';


                if ($myTierLevel > 1){
                  $heroLvlNextExp = 10;

                  $statWidthDetail = $nbMySupport/$heroLvlNextExp*100;
                  if ($statWidthDetail > 100){ $statWidthDetail = 100; }

                  echo '<div class="ctnFxdWindow" id="ctnFxd'.$rowA['surveychoice_ID'].'">
                          <div class="ctnCardDetail choiceDetail">
                            <button class="close-btn">&times;</button>
                            <div class="choiceBody">

                            <div class="cardImg '.$imageClass.'" style="background-image: url('.$imagePath.');"></div>
                            
                            <div class="cardInfo">
                              <div class="cardName">'.$rowA['choiceTitle'].'</div>

                              <br>
                              <div class="cardExp">
                                <span class="levelNb">'.$myTierLevel.'</span>
                                <span class="expBar">
                                  <span class="expBarFill" style="width:'.$statWidthDetail.'%"></span>
                                  <span class="expBarTxt">'.$nbMySupport.' / '.$heroLvlNextExp.'</span>
                                </span>
                              </div>';

                      if ($filterSurveyCat == 7) {
                        $betShare = $betPool > 0 ? round((int)$rowA['BetTotal'] / $betPool * 100) : 0;
                        $betLabel = (int)$rowA['BetCount'] === 0 ? 'No bets yet' : ($betShare >= 50 ? 'Crowd favorite' : ($betShare >= 30 ? 'Popular pick' : 'Outsider'));
                        echo '<div class="betInfo">
                                <div class="betTitle">Bet</div>
                                <div class="betRow"><span>Your bet</span><b>'.((int)$rowA['MyBet'] > 0 ? (int)$rowA['MyBet'].' cr' : 'None').'</b></div>
                                <div class="betRow"><span>Total bets</span><b>'.(int)$rowA['BetCount'].' &middot; '.number_format((int)$rowA['BetTotal']).' cr</b></div>
                                <div class="betBar" title="Share of the credits bet in this survey"><span style="width:'.$betShare.'%"></span></div>
                                <div class="betNote"><b>'.$betLabel.'</b>'.($betPool > 0 ? ' &middot; '.$betShare.'% of the credits bet in this survey' : '').'</div>
                              </div>';
                      }

                      if ($filterSurveyCat == 8 && !empty($rowA['className'])) {
                        echo '<div class="cardStats">
                                <div class="statItem">Class: '.$rowA['className'].'</div>
                                <div class="statItem">Type: '.$rowA['typeName'].'</div>
                                <div class="statItem">Power: '.$rowA['Dmg'].'</div>
                                <div class="statItem">Stamina: '.$rowA['Stamina'].'</div>
                              </div>';
                      }


                        if ($myTierLevel < 3) {
                          if ($nbCredit >= $upgradeCost && $nbMySupport >= $heroLvlNextExp) {
                            echo '<br><a href="javascript:;" class="button1 small btUpgradeRank" rel="'.$rowA['surveychoice_ID'].'" data-rank="'.$myTierLevelNext.'">'.$btUpgradeText.'</a>';
                          }else if ($nbMySupport < $heroLvlNextExp){
                            echo '<br><a title="Not enough support" class="button1 small disabled">'.$btUpgradeText.'</a>';
                          }else{
                            echo '<br><a title="Not enough credits" class="button1 small disabled">'.$btUpgradeText.'</a>';
                          }
                        }


                  echo '</div>
                          </div>
                        </div>
                      </div>';
                }

            echo '</td>';    
          }

          echo '</tr>';
        }
        echo '</table>';

        if ($row['MySupportCount'] >= 3){

          //Pending choices ///////////
          $getQAnswerP = "SELECT sa.surveyanswer_ID, sa.textAnswer as choiceTitle, sa.survey_ID

                        ,(SELECT COUNT(sa2.surveyanswer_ID) FROM surveyanswer sa2 WHERE sa2.survey_ID = sa.survey_ID AND sa2.textAnswer = sa.textAnswer AND sa2.isFeud = 0) as OpenVoteCount
                        ,(SELECT COUNT(sa2.surveyanswer_ID) FROM surveyanswer sa2 WHERE sa2.survey_ID = sa.survey_ID AND sa2.textAnswer = sa.textAnswer AND sa2.spiritmanager_ID = '$managerId' AND sa2.isFeud = 0) as MyOpenVoteCount

                FROM surveyanswer sa
                WHERE sa.survey_ID = '$surveyId' AND sa.isFeud = 0
                GROUP BY sa.textAnswer
                ORDER BY OpenVoteCount DESC
                LIMIT 5
          ";
          $resultQAnswerP = mysqli_query($connect, $getQAnswerP);

          //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

          if (isset($resultQAnswerP) && $resultQAnswerP->num_rows > 0){
            echo '<h3>Pending Choices</h3>';
            echo '<table class="textBlockS2"><tr><td></td><td>Name</td><td>Total</td><td>Yours</td></tr>';

            $rowCount = 0;
            $maxPending = 1;

            while($rowP = mysqli_fetch_array($resultQAnswerP)){
              $rowCount++;
              if ($rowCount == 1) { $maxPending = max(1, (int)$rowP['OpenVoteCount']); }   // the first row has the most votes: its bar is full
              $pendWidth = (int)$rowP['OpenVoteCount'] / $maxPending * 100;

              echo '<tr>';
              echo '<td>'.$rowCount.'</td>';
              echo '<td>'.$rowP['choiceTitle'].'</td>';
              echo '<td class="colStatBar"><span class="statBar" style="width:'.$pendWidth.'%">'.(int)$rowP['OpenVoteCount'].'</span></td>';
              echo '<td class="pendMine">'.(int)$rowP['MyOpenVoteCount'].'</td>';
              echo '</tr>';
            }

            echo '</table>';
          }else{
            // Form Add Choice
            echo '<form id="surveyForm'.$row['survey_ID'].'" method="post" action="" class="formStyle formNewChoice">
                  <input type="hidden" name="sentSurvey" value="'.$row['survey_ID'].'">
                  <input type="hidden" name="isFeud" value="0">
                  <label for="surveyAnswer'.$row['survey_ID'].'">Other</label>';

                  if ($nbRankToken < 1){
                    echo '<a title="Out of tokens" class="button1 small disabled">Send</a>';
                  }else{
                    echo '<input type="text" name="surveyAnswer" id="surveyAnswer'.$row['survey_ID'].'" value="" required>
                          <button type="submit" class="button1 small">Send</button>';
                  }
            echo ' </form>';
          }

        } // /$row['MySupportCount'] >= 3


      }

      echo '</div></td></tr>';
      echo '</table></div>';
      if ($filterSurveyCat != 8) { echo str_replace('class="consolePanel profilePanel rlPanel"', 'class="consolePanel profilePanel rlPanel rkLists"', rankListProfileHtml($connect, (int)$_SESSION["ManagerId"])); }
      echo '<br><br>';


      echo '<form id="surveyBetForm" method="post" action="" class="formStyle">
              <input type="hidden" name="sentSurveyBet" id="betChoiceId" value="">
              <input type="hidden" name="betAmount" id="betAmountId" value="">
            </form>';

      echo '<form id="surveyUpgradeForm" method="post" action="" class="formStyle">
              <input type="hidden" name="sentSurveyUpgrade" value="1">
              <input type="hidden" name="surveyChoice" id="surveyChoiceId" value="">
              <input type="hidden" name="upgradeRank" id="upgradeRankId" value="">
            </form>';
      
    //}  //Survey Type 2 Choice
    }



if ($filterSurveyCat == 8) {

  $getNpcList = "SELECT njm.gnpcjctmanager_ID, njm.galaxynpc_ID, njm.exp, njm.heroLevel, njm.shardQty, njm.starLevel, njm.tierLevel, 
                        njm.basePower, njm.health, njm.armor, njm.damage, njm.alertMsg,
                        gn.npcName, gn.className, gn.typeName
            FROM gnpcjctmanager njm
            LEFT JOIN galaxynpc gn ON gn.galaxynpc_ID = njm.galaxynpc_ID

            WHERE njm.SpiritManager_ID = $managerId
            ORDER BY njm.galaxynpc_ID
            ";

    $resultNpcList = mysqli_query($connect, $getNpcList);

  echo '<div class="consolePanel"><h2>Nymphs</h2>';
  if ($resultNpcList && $resultNpcList->num_rows == 0) {
    echo '<p class="taskDescr">No Nymphs yet. Support a Nymph with C-Tokens in the Classified survey above, then use its <b>+</b> menu to upgrade it to Tier 2 ('.getLevelUpCost(1).'cr): it joins your collection with its first shard.</p>';
  }
  echo '<div class="container cardList shardList">';


    while($row = mysqli_fetch_array($resultNpcList)){
          
      $unlocked = 1;
      $classAlert = "";
      $classText = "";

      $heroLvlNextExp = $HeroLvlExpArray[max(1, (int)$row['heroLevel'])];
      $starLvlTxt = $StarLvlArray[$row['starLevel']];
      $starLvlNextShard = $CStarLvlShardArray[$row['starLevel']];

      // a character is upgraded with shards: each star costs more (stats do not change yet)
      $npcStarMax = ($row['starLevel'] >= NPC_STAR_MAX);
      $npcUpgradable = (!$npcStarMax && $row['shardQty'] >= $starLvlNextShard);
      $classText = $npcUpgradable ? 'notif' : '';
      $shardTxt = $npcStarMax ? 'MAX' : $row['shardQty'].' / '.$starLvlNextShard;

      $rarityName = $RarityArray[$row['tierLevel']];

      $imagePath = 'DATA/NPC/'.$row['galaxynpc_ID'].'_tn.png';
      $imageClass = 'tn';

      if ( $row['starLevel'] >= 1){
        $imagePath = 'DATA/NPC/'.$row['galaxynpc_ID'].'_mid.png';
        $imageClass = 'mid';
      }
      

      echo ' <div class="btCardItem cardItem cardSmall cardShard tierLevel'.$row['tierLevel'].' '.$classText.'" rel="'.$row['galaxynpc_ID'].'" style="background-image: url(DATA/NPC/'.$row['galaxynpc_ID'].'_tn.png);">
        <div class="starLvl"><span>'.$starLvlTxt.'</span></div>
        <div class="cardName">'.$row['npcName'].'</div>
        <div class="cardPerk shardQty">'.$shardTxt.'</div>
      </div>';

      echo '<div class="ctnFxdWindow '.$classAlert.'" id="ctnFxd'.$row['galaxynpc_ID'].'">
              <div class="ctnCardDetail npcDetail">
                <button class="close-btn">&times;</button>

                <div class="cardImg '.$imageClass.'" style="background-image: url('.$imagePath.');">                </div>

                <div class="cardInfo tierLevel'.$row['tierLevel'].'">
                  <div class="infoBlock rarityLvl tierLevel'.$row['tierLevel'].'">'.$rarityName.'</div>
                  <div class="starLvl stars'.mb_strlen($starLvlTxt).'"><span class="rarityStar">'.$starLvlTxt.'</span></div>
                  <div class="infoBlock powerLvl" title="Power Level">P: '.heroPowerLevel($row['basePower'], $row['health'], $row['armor'], $row['damage'], 1, $row['starLevel'], $row['tierLevel']).'</div>';

                  echo '<div class="cardName">'.$row['npcName'].'</div>';

                  echo '<div class="shardQty"><div class="cardItem cardAvatar mini" style="background-image: url(DATA/NPC/'.$row['galaxynpc_ID'].'_tn.png);"></div> '.$shardTxt.'</div>';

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
                    <div class="statItem">Class: '.$row['className'].'</div>
                    <div class="statItem">Type: '.$row['typeName'].'</div>
                    <div class="statItem">Power: '.$row['damage'].'</div>
                    <div class="statItem">Stamina: '.$row['health'].'</div>
                  </div>';

                  if ($npcUpgradable) {
                    echo '<a href="javascript:;" class="button1 small btUpgradeNpc" rel="'.$row['galaxynpc_ID'].'">Upgrade to '.$StarLvlArray[$row['starLevel']+1].' ('.$starLvlNextShard.' shards)</a>';
                  }

          // /cardInfo
          echo '</div>

              </div>
            </div>';
    }


  echo '<form action="" method="post" id="formUpgradeNpc">
          <input type="hidden" id="sentUpgradeNpc" name="sentUpgradeNpc" value="">
        </form>

  ';


  echo '</div></div>';
}




  /* Stats Leaderboard */
  if ( !isset($_GET["surveyAct"]) ){
    echo '<h2>Stats</h2>';

    /* Stats */
    $getStats = "SELECT s.survey_ID, s.Title, s.Question
                    ,(SELECT SUM(gss.supportNb) 
                      FROM galaxysurveysupport gss 
                      LEFT JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                      WHERE sc.survey_ID = s.survey_ID
                    ) as SupportCount

                    ,(SELECT SUM(gss.supportNb) 
                      FROM galaxysurveysupport gss 
                      LEFT JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                      WHERE sc.survey_ID = s.survey_ID AND gss.spiritmanager_ID = '$managerId' 
                    ) as MySupportCount

                    ,(SELECT COUNT(gss.spiritmanager_ID) 
                      FROM galaxysurveysupport gss 
                      LEFT JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                      WHERE sc.survey_ID = s.survey_ID
                      ORDER BY gss.spiritmanager_ID
                    ) as PlayerCount

            FROM survey s

            WHERE s.active = 1 AND s.surveyType_ID = 2 AND s.surveyCat_ID IN (4, 5, 6, 7)
            ORDER BY SupportCount DESC
            LIMIT 10
            ";
    $resultStats = mysqli_query($connect, $getStats);


    echo '<div class="consolePanel compactPanel"><h2>Popular Surveys</h2><div class="cList">';

      $rowCount = 0;

      while($row = mysqli_fetch_array($resultStats)){
        $rowCount++;

        $nbAnswer = $row['SupportCount'];

        if ($rowCount == 1) {
          $maxStatValue = ($nbAnswer > 0) ? $nbAnswer : 1;
        }

        $statWidth = $nbAnswer/$maxStatValue*100;

        echo '<div class="cRow">
            <span class="cRank">'.$rowCount.'</span>
            <span class="cMain"><b>'.htmlspecialchars($row['Question']).'</b><span class="cSub">You '.(int)$row['MySupportCount'].' &middot; '.(int)$row['PlayerCount'].' player'.($row['PlayerCount'] == 1 ? '' : 's').'</span></span>
            <span class="cBar"><span class="statBar" style="width:'.$statWidth.'%">'.(int)$nbAnswer.'</span></span>
            </div>';
      }

    echo '</div></div>';

    /* My Favorites */
    $getStatsFav = "SELECT gss.surveychoice_ID, gss.SpiritManager_ID, gss.surveychoice_ID, gss.supportNb, gss.tierLevel,
                          sc.Title as choiceTitle, s.Title as surveyTitle

              FROM galaxysurveysupport gss
              INNER JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
              LEFT JOIN survey s ON s.survey_ID = sc.survey_ID

              WHERE gss.spiritmanager_ID = '$managerId'

              ORDER BY gss.supportNb DESC
              LIMIT 10
              ";
      $resultStatsFav = mysqli_query($connect, $getStatsFav);

      //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


      echo '<div class="consolePanel compactPanel"><h2>My Favorites</h2><div class="cList">';

        $rowCount = 0;

        while($row = mysqli_fetch_array($resultStatsFav)){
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

          echo '<div class="cRow">
              <span class="cRank">'.$rowCount.'</span>
              <span class="cMain"><b>'.htmlspecialchars($row['choiceTitle']).'</b><span class="cSub">'.htmlspecialchars($row['surveyTitle']).'</span></span>
              <span class="cBar"><span class="statBar tier'.(int)$row['tierLevel'].'" style="width:'.$statWidth.'%">'.(int)$nbAnswer.'</span></span>
            </div>';
        }

      if (!$rowCount) { echo '<div class="cRow"><span class="cMain"><span class="cSub">No favorites yet: support a choice to see it here.</span></span></div>'; }
      echo '</div></div>';



    if ( isSuperAdmin() ){
      /* Recent rankings */
      $getStats = "SELECT gss.surveychoice_ID, gss.SpiritManager_ID, gss.supportNb, gss.DateEdit, 
                          sc.Title as choiceTitle, s.Title as surveyTitle, s2.Title as surveyTitle2, sa.textAnswer, sm.ManagerName

              FROM galaxysurveysupport gss
              LEFT JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
              LEFT JOIN surveyanswer sa ON sa.surveyanswer_ID = gss.surveyanswer_ID
              LEFT JOIN survey s ON s.survey_ID = sc.survey_ID
              LEFT JOIN survey s2 ON s2.survey_ID = sa.survey_ID
              LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.SpiritManager_ID

              ORDER BY gss.DateEdit DESC
              LIMIT 10
              ";
      $resultStats = mysqli_query($connect, $getStats);


      echo '<div class="consolePanel compactPanel"><h2>Recent Rankings'.adminTag().'</h2><div class="cList">';

        while($row = mysqli_fetch_array($resultStats)){
          echo '<div class="cRow cRecent">
              <span class="cMain">'.(!empty($row['catTitle']) ? '<span class="cCat">'.htmlspecialchars($row['catTitle']).'</span>' : '').'<b>'.htmlspecialchars($row['surveyTitle'].$row['surveyTitle2']).'</b><span class="cSub">'.htmlspecialchars($row['choiceTitle'].$row['textAnswer']).'</span></span>
              <span class="cWho">'.htmlspecialchars($row['ManagerName']).'</span>
              <span class="cPts">+'.(int)$row['supportNb'].'</span>
              <span class="cDate">'.date("M j, H:i", strtotime($row['DateEdit'])).'</span>
              </div>';
        }

      echo '</div></div>';


      /* Admin top request */
      $getSurvey = "SELECT s.survey_ID, s.Title, s.Question, sa.surveyanswer_ID, sa.textAnswer, sm.ManagerName,
                    (SELECT SUM(supportNb) FROM galaxysurveysupport gss WHERE gss.surveyanswer_ID = sa.surveyanswer_ID) as SupportCount
            FROM survey s

            INNER JOIN surveyanswer sa ON sa.survey_ID = s.survey_ID
            INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = sa.SpiritManager_ID

            WHERE s.active = 1 AND surveyCat_ID = 2 AND surveyType_ID = 1
            ORDER BY SupportCount DESC
            LIMIT 15
            ";
      $resultSurvey = mysqli_query($connect, $getSurvey);

      echo '<div class="consolePanel compactPanel" id="topRequests"><h2>Top Requests'.adminTag().'</h2><div class="cList">';

      $rowCount = 0;

      while($row = mysqli_fetch_array($resultSurvey)){
        $rowCount++;

        echo '<div class="cRow cRequest">
            <span class="cRank">'.$rowCount.'</span>
            <span class="cMain"><b>'.htmlspecialchars($row['textAnswer']).'</b><span class="cSub">'.htmlspecialchars($row['Question']).' &middot; '.htmlspecialchars($row['ManagerName']).'</span></span>
            <span class="cPts" title="Support points">'.(int)$row['SupportCount'].'</span>
            <form id="adminPForm'.(int)$row['survey_ID'].'" method="post" action="" class="cAct">
              <input type="hidden" name="sentAdminSurvey" value="'.(int)$row['surveyanswer_ID'].'">
              <button type="submit" class="button1 small">Approve</button>
            </form>
          </div>';
      }

      if (!$rowCount) { echo '<div class="cRow"><span class="cMain"><span class="cSub">No request to process right now.</span></span></div>'; }
      echo '</div></div>';
  } // !surveyAct

  
  }



    /* Survey */
    if ( isset($_GET["surveyAct"]) ){
      $activityStepId = $_GET["surveyAct"];

      $getActivityInfo = "SELECT gas.galaxyactivitystep_ID, gas.galaxyactivity_ID, gas.surveyCat_ID, gas.surveyType_ID, gas.tierLevel, gas.minProgress, gas.maxProgress, gas.title, gas.descr, gam.complete

                          ,(SELECT COUNT(sa.surveyanswer_ID) 
                            FROM surveyanswer sa 
                            LEFT JOIN survey s ON s.survey_ID = sa.survey_ID
                            WHERE sa.spiritmanager_ID = '$managerId' 
                            AND s.surveyCat_ID = gas.surveyCat_ID AND s.surveyType_ID = gas.surveyType_ID AND s.tierLevel = gas.tierLevel
                          ) as SurveyProgress

        FROM  galaxyactivitystep gas
        LEFT JOIN gactivityjctmanager gam ON gam.galaxyactivitystep_ID = gas.galaxyactivitystep_ID AND gam.SpiritManager_ID = '$managerId'
        WHERE gas.galaxyactivitystep_ID = $activityStepId";
      $resultActivityInfo = mysqli_query($connect, $getActivityInfo);
      $rowActivityInfo = mysqli_fetch_assoc($resultActivityInfo);

      $SurveyProgress = 0;

      if ( isset($rowActivityInfo['surveyCat_ID']) ){
        $activityId = $rowActivityInfo["galaxyactivity_ID"];
        $actTierLevel = $rowActivityInfo['tierLevel'];
        $newTierLevel = $actTierLevel+1;
        $actSurveyCat = $rowActivityInfo['surveyCat_ID'];
        $actSurveyType = $rowActivityInfo['surveyType_ID'];
        $actTitle = $rowActivityInfo['title'];
        $actDescr = $rowActivityInfo['descr'];
        $surveyProgress = $rowActivityInfo['SurveyProgress'];
        $maxProgress = $rowActivityInfo['maxProgress'];
        $minProgress = $rowActivityInfo['minProgress'];
      } 

      $surveyPct = ((int)$maxProgress > 0) ? min(100, round(((int)$surveyProgress / (int)$maxProgress) * 100)) : 0;
      $surveyTick = ((int)$maxProgress > 0 && (int)$minProgress > 0 && (int)$minProgress < (int)$maxProgress) ? round(((int)$minProgress / (int)$maxProgress) * 100) : 0;

      $actTokenTypeId = activityTokenType($connect, $activityStepId);
      $nbSurveyToken = getTokenQty($connect, $managerId, $actTokenTypeId);
      list($actTokenName, $actTokenClass) = tokenTypeStyle($actTokenTypeId);

      echo '<div class="consolePanel surveyPanel">';
      echo '<h2>Survey</h2>';
      echo isset($autoTokenInfo[$actTokenTypeId]) ? arenaTokenLine($autoTokenInfo[$actTokenTypeId], $actTokenTypeId) : '<span class="tokenCtn tRank '.$actTokenClass.'"><b>'.$actTokenName.':&nbsp;</b> '.$nbSurveyToken.'<span></span></span>';
      echo '<div class="surveyIntro"><b>'.$actTitle.'</b><br>'.$actDescr.'</div>';
      if ($activityId != FEUD_ACTIVITY_ID && $activityId != TRIVIA_ACTIVITY_ID && $activityId != BIBBAGE_ACTIVITY_ID) echo '<div class="surveyProgressWrap">
              <div class="surveyBar"><div class="surveyBarFill'.($surveyPct >= 100 ? ' full' : '').'" style="width:'.$surveyPct.'%"></div>'
              .($surveyTick ? '<div class="surveyBarTick" style="left:'.$surveyTick.'%" title="Minimum '.(int)$minProgress.'"></div>' : '').'</div>
              <span class="surveyBarText">'.(int)$surveyProgress.' / '.(int)$maxProgress.'</span>
            </div>';

      if ($activityId == TRIVIA_ACTIVITY_ID) {
        /* Trivia Master: ladder of questions, lives (module/trivia.php) */
        echo triviaPanelHtml($connect, $managerId, (int)$activityStepId, $nbSurveyToken);
      }

      if ($activityId == BIBBAGE_ACTIVITY_ID) {
        /* Bibbage: public question of the week (module/bibbage.php) */
        echo bibbagePublicPanelHtml($connect, $managerId, (int)$activityStepId);
      }

      if ($activityId == 9 || $activityId == 13) {
        /* Survey Quest ---------------------------------------------- */
        $getSurvey = "SELECT s.survey_ID, s.Title, s.Question, sa.surveyanswer_ID, sa.textAnswer
              FROM survey s
              LEFT JOIN surveyanswer sa ON sa.survey_ID = s.survey_ID 
  				    AND sa.SpiritManager_ID = '$managerId'
              
              WHERE s.active = 1 AND s.tierLevel = $actTierLevel AND s.surveyCat_ID = $actSurveyCat AND surveyType_ID = $actSurveyType
              ";
        $resultSurvey = mysqli_query($connect, $getSurvey);
  	
        echo '<div class="taskList">';

        while($row = mysqli_fetch_array($resultSurvey)){
          echo '<div class="taskRow surveyRow">
              <div class="taskInfo"><span class="taskTitle">'.$row['Question'].'</span></div>';

          if ($row['surveyanswer_ID'] !=''){
            echo '<div class="surveyAnswer">'.$row['textAnswer'].'</div>';
          }else if ($nbSurveyToken < 1){
            echo '<div class="surveyAnswer muted">(Out of tokens)</div>';
          }else{
            echo '<form id="surveyForm'.$row['survey_ID'].'" method="post" action="" class="formStyle surveyForm">
                    <input type="hidden" name="sentSurvey" value="'.$row['survey_ID'].'">
                    <input type="hidden" name="isFeud" value="0">
                    <input type="text" name="surveyAnswer" id="surveyAnswer'.$row['survey_ID'].'" value="" required>
                    <button type="submit" class="button1 small">Send</button>
                  </form>';
          }
          echo '</div>';
        }
        echo '</div>';
      }

      //Clan Feud
      if ($activityId == FEUD_ACTIVITY_ID) {
        $feudState = feudState($connect, $managerId, $activityStepId);
        $feudCats = feudCategories();

        echo '<div class="feudSummary">
                <div class="feudStat"><span>Score</span><b>'.$feudState['score'].'</b></div>
                <div class="feudStat"><span>Round</span><b>'.min($feudState['rounds'] + 1, FEUD_MAX_ROUNDS).' / '.FEUD_MAX_ROUNDS.'</b></div>
                <div class="feudStat"><span>Misses</span><b class="feudPips">';
        for ($i = 1; $i <= FEUD_MAX_MISSES; $i++) {
          echo '<i class="'.($i <= $feudState['misses'] ? 'on' : '').'"></i>';
        }
        echo '</b></div></div>';

        if ($feudState['over'] !== '') {
          echo '<div class="feudOver"><b>Game over</b><br>'
              .($feudState['over'] == 'misses' ? 'You missed '.FEUD_MAX_MISSES.' times.' : 'You played all '.FEUD_MAX_ROUNDS.' rounds.')
              .' Final score: <b>'.$feudState['score'].'</b>'
              .(($feudReward = feudReward($connect, $managerId, $activityStepId)) ? '<div class="bibReward">Your rewards: <b>+'.(int)$feudReward['rewardCredits'].'</b> credits &middot; <b>+'.(int)$feudReward['rewardXp'].'</b> XP</div>' : '')
              .'</div>';
        } else {
          $feudChoices = feudChoices($connect, $managerId, $activityStepId);

          if (!empty($feudChoices['surveys'])) {
            /* Step 2: pick one of the 3 surveys of the chosen category */
            $idList = implode(',', array_map('intval', $feudChoices['surveys']));
            $resultSurvey = mysqli_query($connect, "SELECT survey_ID, Question FROM survey WHERE survey_ID IN ($idList)");

            echo '<h3>Round '.($feudState['rounds'] + 1).' &middot; '.htmlspecialchars($feudCats[$feudChoices['cat']] ?? '').'</h3>';
            echo '<p class="taskDescr">Choose one of the 3 questions. Guess the most popular answer to get the most points.</p>';
            echo '<div class="taskList">';
            while($row = mysqli_fetch_array($resultSurvey)){
              echo '<div class="taskRow surveyRow feudChoice">
                  <div class="taskInfo"><span class="taskTitle">'.htmlspecialchars($row['Question']).'</span></div>';
              if ($nbSurveyToken < 1){
                echo '<div class="surveyAnswer muted">(Out of tokens)</div>';
              }else{
                echo '<form id="surveyForm'.(int)$row['survey_ID'].'" method="post" action="" class="formStyle surveyForm">
                        <input type="hidden" name="sentSurvey" value="'.(int)$row['survey_ID'].'">
                        <input type="hidden" name="isFeud" value="1">
                        <input type="text" name="surveyAnswer" value="" required>
                        <button type="submit" class="button1 small">Send</button>
                      </form>';
              }
              echo '</div>';
            }
            echo '</div>';
          } elseif (!empty($feudChoices['cats'])) {
            /* Step 1: pick one of 3 random categories */
            echo '<h3>Round '.($feudState['rounds'] + 1).' &middot; Choose a category</h3>';
            echo '<div class="feudCats">';
            foreach ($feudChoices['cats'] as $catId) {
              echo '<form method="post" action="" class="formStyle">
                      <input type="hidden" name="feudPickCat" value="'.(int)$catId.'">
                      <button type="submit" class="button1">'.htmlspecialchars($feudCats[$catId] ?? 'Category').'</button>
                    </form>';
            }
            echo '</div>';
          } else {
            echo '<div class="taskRow"><div class="taskInfo"><span class="taskDescr">(There are currently no more surveys)</span></div></div>';
          }
        }

        /* History: only the score change of each round, the total is in the summary */
        $resultHistory = mysqli_query($connect, "SELECT fr.roundNo, fr.textAnswer, fr.nbPoint, fr.isMiss, fr.surveyCat_ID, s.Question
          FROM gfeudround fr
          LEFT JOIN survey s ON s.survey_ID = fr.survey_ID
          WHERE fr.spiritmanager_ID = '$managerId' AND fr.galaxyactivitystep_ID = $activityStepId
          ORDER BY fr.roundNo DESC");

        echo '<h3>Clan Feud History</h3><div class="taskList">';
        if (mysqli_num_rows($resultHistory) == 0) {
          echo '<div class="taskRow"><div class="taskInfo"><span class="taskDescr">(No round played yet)</span></div></div>';
        }
        while($row = mysqli_fetch_array($resultHistory)){
          echo '<div class="taskRow surveyRow">
              <div class="taskInfo"><span class="taskTitle">'.htmlspecialchars($row['Question']).'</span>
                <span class="taskDescr">'.htmlspecialchars($feudCats[$row['surveyCat_ID']] ?? '').' &middot; '.htmlspecialchars($row['textAnswer']).($row['isMiss'] ? ' is not on the list.' : ' is a '.(int)$row['nbPoint'].' points answer!').'</span></div>
              <div class="feudPts '.($row['isMiss'] ? 'miss' : 'hit').'">'.($row['isMiss'] ? 'Miss' : '+'.(int)$row['nbPoint']).'</div>
            </div>';
        }
        echo '</div>';
      }


      //Sketcher
      if ($activityId == 13){


      }



      /* Button */
      if ($rowActivityInfo['complete'] == 0 && $activityId != FEUD_ACTIVITY_ID && $activityId != TRIVIA_ACTIVITY_ID && $activityId != BIBBAGE_ACTIVITY_ID) {
        if ($surveyProgress == $maxProgress) {
          echo '<a href="javascript:;" class="button1 btCheckAct" rel="'.$activityStepId.'">Complete</a>';

          echo '<form id="checkActForm" method="post" action="" class="formStyle">
                <input type="hidden" name="sentCheckAct" value="1">
                <input type="hidden" name="activityStepId" id="activityStepId" value="'.$activityStepId.'">
              </form>';
        }else if ($surveyProgress >= $minProgress) {

          $getActivityNext = "SELECT gas.galaxyactivitystep_ID, gas.galaxyactivity_ID, gas.tierLevel
            FROM  galaxyactivitystep gas
            WHERE gas.galaxyactivity_ID = $activityId AND gas.tierLevel = $newTierLevel";
          $resultActivityNext = mysqli_query($connect, $getActivityNext);
          $rowActivityNext = mysqli_fetch_assoc($resultActivityNext);

          $getActivityNextCheck = "SELECT gam.galaxyactivitystep_ID
            FROM  gactivityjctmanager gam
            WHERE gam.galaxyactivity_ID = $activityId AND gam.tierLevel = $newTierLevel AND gam.SpiritManager_ID = '$managerId'";
          $resultActivityNextCheck = mysqli_query($connect, $getActivityNextCheck);


          if ($resultActivityNext->num_rows > 0 && !isset($resultActivityNextCheck) ) {
            echo '<a href="javascript:;" class="button1 btCheckAct" rel="'.$activityStepId.'">Next Tier</a>';

            echo '<form id="checkActForm" method="post" action="" class="formStyle">
                <input type="hidden" name="sentCheckAct" value="1">
                <input type="hidden" name="sentCheckActTier" value="'.$rowActivityNext['galaxyactivitystep_ID'].'">
                <input type="hidden" name="activityStepId" id="activityStepId" value="'.$activityStepId.'">
              </form>';
          } else if (!isset($resultActivityNextCheck)) {
            echo '<a href="javascript:;" title="Coming Soon" class="button1 disabled">Next Tier</a>';
          }
          
        }
      }

      echo '</div><!-- /surveyPanel -->';
    }

        
  } //isset($_SESSION["ManagerId"]
?>
  

  
  
<script src="js/rankLists.js?v=1"></script>
<script type="text/javascript">

  // Phone cards: the whole survey title row opens / closes the list
  $(".rkTable strong").click(function(e) {
    if (!$(e.target).closest('.btToggleRanking').length) { $(this).find('.btToggleRanking').trigger('click'); }
  });

  // "+" menu: a tap opens / closes it, a tap anywhere else closes it
  $(".rankingList .btIcon").on("click", function(e) {
    e.stopPropagation();
    var ctn = $(this).closest(".btIconCtn");
    $(".btIconCtn.open").not(ctn).removeClass("open");
    ctn.toggleClass("open");
  });
  $(document).on("click", function(e) {
    if (!$(e.target).closest(".btIcon").length) { $(".btIconCtn.open").removeClass("open"); }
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

  /* Upgrade Confirm */
  $(".btUpradeConfirm").click(function() {
    $("#upradeConfirmForm").submit();
  });

  $(".btBet").click(function() {
    $("#betChoiceId").val($(this).attr('rel'));
    $("#betAmountId").val($(this).attr('data-amount'));
    $("#surveyBetForm").submit();
  });

  /* Choice Detail */
  $(".btDetail").click(function() {
    var itemId = $(this).attr('rel');

    $("#ctnFxd" + itemId).show();
  });

  $(".close-btn").click(function() {
    $(".ctnFxdWindow").hide();
  });


  $(".btCheckAct").click(function() {
    $("#checkActForm").submit();
  });



  /* Card Detail */
  $(".btCardItem").click(function() {
    var itemId = $(this).attr('rel');

    $("#ctnFxd" + itemId).show();
  });

  $(".close-btn").click(function() {
    $(".ctnFxdWindow").hide();
  });

  /* Detail windows also close with a click outside or Esc (not the alert windows: they need their button) */
  $(".ctnFxdWindow").not(".alert, .alertX").on("click", function(e) {
    if (e.target === this) { $(this).hide(); }
  });
  $(document).on("keydown", function(e) {
    if (e.key === "Escape") { $(".ctnFxdWindow").not(".alert, .alertX").hide(); }
  });

  /* NPC star upgrade */
  $(".btUpgradeNpc").click(function() {
    $("#sentUpgradeNpc").val($(this).attr('rel'));
    $("#formUpgradeNpc").submit();
  });

  /* Result window of the star upgrade */
  $(".btCloseResult").click(function() {
    $(".ctnFxdWindow").hide();
  });


</script>


</body>
</html> 
