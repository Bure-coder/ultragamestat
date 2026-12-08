<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php'); 
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

// Stats (super admin): the numbers and the survey tools that used to be at the bottom of indexLive.php
if ( !isSuperAdmin() ){
  header("Location: ".$indexPage);
  exit;
}

// Super Admin Insert /////////
if ( isSuperAdmin() && isset($_POST["sentAddSurveyCat"]) ){
  $catTitle = mysqli_real_escape_string($connect, trim($_POST["catTitle"]));
  $catTier = max(1, (int)$_POST["catTier"]);

  if ( $catTitle !== '' ){
    mysqli_query($connect, "INSERT INTO surveycat (`active`, `tierLevel`, `Title`) VALUES (1, $catTier, '$catTitle')");
    $_SESSION["toast"] = "Category added.";
  }

  header("Location: "."stats.php"."#contentTools");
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
      header("Location: "."stats.php"."#surveyTree");
      exit;
    }
  }

  header("Location: "."stats.php"."#contentTools");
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

  header("Location: "."stats.php"."#contentTools");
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

  header("Location: "."stats.php"."#surveyTree");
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

  header("Location: "."stats.php"."#surveyOverview");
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

    // what the choice gives: lore shards, else NPC shards, else hero (card) shards
    if ( $loreId > 0 ){
      $r = mysqli_query($connect, "SELECT Title FROM galaxylore WHERE galaxylore_ID = $loreId");
      $t = $r ? mysqli_fetch_assoc($r) : null;
      if ( $t ){ $kind = 'lore'; $targetId = $loreId; $targetName = $t['Title']; }
    }
    if ( $kind == '' && $npcId > 0 ){
      $r = mysqli_query($connect, "SELECT npcName FROM galaxynpc WHERE galaxynpc_ID = $npcId");
      $npc = $r ? mysqli_fetch_assoc($r) : null;
      if ( $npc ){ $kind = 'npc'; $targetId = $npcId; $targetName = $npc['npcName']; }
    }
    if ( $kind == '' && $cardId > 0 ){
      $r = mysqli_query($connect, "SELECT cardName FROM galaxycard WHERE galaxycard_ID = $cardId");
      $card = $r ? mysqli_fetch_assoc($r) : null;
      if ( $card ){ $kind = 'card'; $targetId = $cardId; $targetName = $card['cardName']; }
    }
  }

  if ( $kind != '' ){
    // with the notices table the player gets the shard when they open the notice in the bell menu, otherwise it is given now
    $pending = playerNoticeRewardsReady($connect);
    if ( !$pending ){ grantShardReward($connect, $toId, $kind, $targetId, 1); }
    shardLogAdd($connect, $toId, (int)$_SESSION["ManagerId"], $choiceId, $kind, $targetId, 1, $targetName, $pending);
    $_SESSION["toast"] = "Sent 1 ".$targetName." shard to ".$rowShard['ManagerName'].($pending ? ". They get it when they open the notice." : ".");
  }else{
    $_SESSION["toast"] = "Link the choice to a lore entry, NPC or card first.";
  }

  header("Location: "."stats.php"."#surveyOverview");
  exit;
}

?>

<h1>Stats</h1>
<p class="taskDescr">Super admin only.</p>

<div class="statsLayout">
<nav class="statsNav" id="statsNav" aria-label="Stats sections">
  <div class="statsNavTitle">Stats</div>
  <a href="#influenceMap">Influence map</a>
  <a href="#bestSeries">Best series</a>
  <a href="#arenaStats">Arena leagues</a>
  <a href="#guildStats">Guilds &middot; Raids</a>
  <a href="#activityStats">Activity leaderboards</a>
  <a href="#activityList">Activities</a>
  <a href="#loreStats">Galaxylore</a>
  <a href="#playersStats">Players</a>
  <a href="#surveyTree">Branches</a>
  <a href="#surveyOverview">Survey overview</a>
  <a href="#questionsStats">Questions</a>
  <a href="#contentTools">Survey tools</a>
</nav>
<div class="statsMain">

<?php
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

    echo '<h2 id="bestSeries">Best series</h2>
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

// Arena (hero battle): top player and the league boards
$arenaRows = arenaLeaderboard($connect);
$arenaLeagueList = unserialize(ARENA_LEAGUES);
echo '<div class="consolePanel adminPanel arenaStats" id="arenaStats"><h2>Arena leagues</h2>';
if (!$arenaRows) {
  echo '<p class="taskDescr">No finished hero battle yet.</p>';
} else {
  $arenaNeed = ['Top league' => 'best third', 'Mid league' => 'middle third', 'Low league' => 'last third, '.ARENA_LOW_WINS.'+ wins', 'Beginners' => 'under '.ARENA_LOW_WINS.' wins'];
  foreach (array_merge($arenaLeagueList, ['Beginners']) as $lname) {
    $inLeague = array_values(array_filter($arenaRows, fn($r) => $r['league'] === $lname));
    echo '<h3>'.htmlspecialchars($lname).' <small>'.$arenaNeed[$lname].' &middot; '.count($inLeague).' player'.(count($inLeague) == 1 ? '' : 's').'</small></h3>';
    if (!$inLeague) { echo '<p class="taskDescr">Nobody yet.</p>'; continue; }
    $list = [];
    foreach ($inLeague as $r) {
      $list[] = ['c' => [$r['place'], htmlspecialchars($r['ManagerName']), '<b>'.$r['wins'].'</b>', $r['losses'], $r['draws'], $r['battles'], $r['rate'].'%'],
                 'cls' => $r['place'] <= 3 ? 'podium p'.$r['place'] : ''];
    }
    echo statsList(['', 'Player', 'Wins', 'Lost', 'Draw', 'Battles', 'Win %'], $list);
  }
}
echo '</div><br><br>';

// Guilds: raid stats
$guildRows = [];
$resultGuilds = mysqli_query($connect, "SELECT g.guild_ID, g.Name, g.guildLvl,
        (SELECT COUNT(*) FROM guildjctmanager gm WHERE gm.guild_ID = g.guild_ID) AS members,
        (SELECT COALESCE(SUM(m.totalDamage), 0) FROM graidjctmanager m WHERE m.guild_ID = g.guild_ID) AS damage,
        (SELECT COUNT(*) FROM graidjctmanager m WHERE m.guild_ID = g.guild_ID AND m.totalFights > 0) AS fighters,
        (SELECT COALESCE(SUM(m.totalFights), 0) FROM graidjctmanager m WHERE m.guild_ID = g.guild_ID) AS fights,
        (SELECT COALESCE(SUM(m.totalClaim), 0) FROM graidjctmanager m WHERE m.guild_ID = g.guild_ID) AS bombs,
        (SELECT COUNT(*) FROM guildjctraid r WHERE r.guild_ID = g.guild_ID AND r.currentHP <= 0) AS defeated
    FROM guild g WHERE g.active = 1 ORDER BY damage DESC, g.Name");
while ($resultGuilds && ($row = mysqli_fetch_assoc($resultGuilds))) { $guildRows[(int)$row['guild_ID']] = $row; }

// boss being fought now (HP left) and the best damage dealer of each guild
$guildBoss = []; $guildBest = [];
$resultBoss = mysqli_query($connect, "SELECT r.guild_ID, gr.Name, r.currentHP, gr.maxHP FROM guildjctraid r
                                      INNER JOIN galaxyraid gr ON gr.galaxyraid_ID = r.galaxyraid_ID WHERE r.currentHP > 0 ORDER BY r.guildjctraid_ID");
while ($resultBoss && ($row = mysqli_fetch_assoc($resultBoss))) { $guildBoss[(int)$row['guild_ID']] ??= $row; }
$resultBest = mysqli_query($connect, "SELECT m.guild_ID, sm.ManagerName, SUM(m.totalDamage) AS damage FROM graidjctmanager m
                                      INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = m.spiritmanager_ID
                                      WHERE m.totalDamage > 0 GROUP BY m.guild_ID, sm.SpiritManager_ID, sm.ManagerName ORDER BY damage DESC");
while ($resultBest && ($row = mysqli_fetch_assoc($resultBest))) { $guildBest[(int)$row['guild_ID']] ??= $row; }

echo '<div class="consolePanel adminPanel arenaStats" id="guildStats"><h2>Guilds &middot; Raids</h2>';
if (!$guildRows) {
  echo '<p class="taskDescr">No guild yet.</p>';
} else {
  $list = []; $place = 0;
  foreach ($guildRows as $gid => $g) {
    $place++;
    $boss = $guildBoss[$gid] ?? null; $best = $guildBest[$gid] ?? null;
    $list[] = ['c' => [$place, htmlspecialchars($g['Name']), (int)$g['guildLvl'], (int)$g['members'], (int)$g['fighters'], (int)$g['fights'], (int)$g['bombs'],
                       '<b>'.number_format((int)$g['damage']).'</b>', (int)$g['defeated'],
                       $boss ? htmlspecialchars($boss['Name']).' '.number_format((int)$boss['currentHP']).' / '.number_format((int)$boss['maxHP']) : '-',
                       $best ? htmlspecialchars($best['ManagerName']).' ('.number_format((int)$best['damage']).')' : '-'],
               'cls' => ($place <= 3 && (int)$g['damage'] > 0) ? 'podium p'.$place : ''];
  }
  echo statsList(['', 'Guild', 'Lv', 'Members', 'Fighters', 'Fights', 'Bombs', 'Damage', 'Defeated', 'Current boss', 'Top fighter'], $list,
                 '38px minmax(120px, 1.5fr) 44px repeat(6, minmax(76px, .7fr)) minmax(150px, 1.3fr) minmax(130px, 1.2fr)');
}
echo '</div><br><br>';

// A list in the old table look (teal gradient) built with divs, so it can reflow on small screens.
// $head: column titles ('' for the rank column), $rows: [['c' => [cell html...], 'cls' => 'extra classes'], ...]
function statsList($head, $rows, $tpl = '') {
  $lead = ($head && $head[0] === '') ? 2 : 1;   // cells that stay on the first line of a row on a phone
  if ($tpl === '') {
    $rest = max(0, count($head) - $lead);
    $tpl = ($lead == 2 ? '38px minmax(110px, 1.6fr)' : 'minmax(110px, 1.6fr)').($rest ? ' repeat('.$rest.', minmax(54px, 1fr))' : '');
  }
  $html = '<div class="statList" style="--cols: '.$tpl.'"><div class="statRow statHead">';
  foreach ($head as $h) { $html .= '<span>'.$h.'</span>'; }
  $html .= '</div>';
  foreach ($rows as $r) {
    $html .= '<div class="statRow'.(!empty($r['cls']) ? ' '.$r['cls'] : '').'">';
    foreach ($r['c'] as $i => $c) {
      $html .= '<span class="'.($i < $lead ? 'lead' : '').'" data-label="'.htmlspecialchars(strip_tags((string)($head[$i] ?? ''))).'">'.$c.'</span>';
    }
    $html .= '</div>';
  }
  return $html.'</div>';
}

// Activity leaderboards: top 10 players of each activity
function statsBoard($title, $note, $head, $rows) {
  $html = '<div class="actBoard"><h3>'.$title.' <small>'.$note.'</small></h3>';
  if (!$rows) { return $html.'<p class="taskDescr">Nobody yet.</p></div>'; }
  $list = [];
  foreach ($rows as $i => $r) {
    $name = array_shift($r);
    $cells = [$i + 1, htmlspecialchars($name)];
    foreach ($r as $k => $v) { $cells[] = $k === 0 ? '<b>'.number_format((int)$v).'</b>' : number_format((int)$v); }
    $list[] = ['c' => $cells, 'cls' => $i < 3 ? 'podium p'.($i + 1) : ''];
  }
  return $html.statsList(array_merge(['', 'Player'], $head), $list).'</div>';
}
function statsRows($connect, $sql) {
  $rows = [];
  $r = @mysqli_query($connect, $sql);
  while ($r && ($row = mysqli_fetch_row($r))) { $rows[] = $row; }
  return $rows;
}

echo '<div class="consolePanel adminPanel arenaStats" id="activityStats"><h2>Activity leaderboards</h2><div class="actBoards">';
echo statsBoard('Surveys answered', 'open questions', ['Answers'],
  statsRows($connect, "SELECT sm.ManagerName, COUNT(*) AS n FROM surveyanswer sa INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = sa.spiritmanager_ID
                       WHERE sa.isFeud = 0 GROUP BY sm.SpiritManager_ID, sm.ManagerName ORDER BY n DESC, sm.ManagerName LIMIT 10"));
echo statsBoard('Clan Feud', 'points', ['Points', 'Rounds', 'Misses'],
  statsRows($connect, "SELECT sm.ManagerName, SUM(f.nbPoint) AS pts, COUNT(*) AS rounds, SUM(f.isMiss) AS misses
                       FROM gfeudround f INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = f.spiritmanager_ID
                       GROUP BY sm.SpiritManager_ID, sm.ManagerName ORDER BY pts DESC, rounds ASC LIMIT 10"));
echo statsBoard('Ranking support', 'total support given', ['Support', 'Choices', 'Tier 2+'],
  statsRows($connect, "SELECT sm.ManagerName, SUM(gss.supportNb) AS support, COUNT(*) AS choices, SUM(gss.tierLevel >= 2) AS upgraded
                       FROM galaxysurveysupport gss INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gss.spiritmanager_ID
                       WHERE gss.surveychoice_ID > 0 GROUP BY sm.SpiritManager_ID, sm.ManagerName ORDER BY support DESC, choices DESC LIMIT 10"));
echo statsBoard('Trivia Master', 'questions answered right in a run', ['Best', 'Runs', 'Top reached'],
  statsRows($connect, "SELECT sm.ManagerName, MAX(r.score) AS best, COUNT(*) AS runs, SUM(r.status = 2) AS won
                       FROM gtriviarun r INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = r.spiritmanager_ID
                       GROUP BY sm.SpiritManager_ID, sm.ManagerName ORDER BY best DESC, won DESC, runs ASC LIMIT 10"));
echo statsBoard('Bibbage', 'rooms played and lies written', ['Rooms', 'Lies'],
  statsRows($connect, "SELECT sm.ManagerName, COUNT(DISTINCT g.gplayergame_ID) AS rooms,
                              (SELECT COUNT(*) FROM gplayeranswer a WHERE a.spiritmanager_ID = sm.SpiritManager_ID) AS lies
                       FROM gplayerjctmanager j
                       INNER JOIN gplayergame g ON g.gplayergame_ID = j.gplayergame_ID AND g.galaxyactivity_ID = 12 AND g.gameStatus_ID >= 2
                       INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = j.spiritmanager_ID
                       GROUP BY sm.SpiritManager_ID, sm.ManagerName ORDER BY rooms DESC, lies DESC LIMIT 10"));
echo statsBoard('Activity steps', 'started and completed', ['Completed', 'Started'],
  statsRows($connect, "SELECT sm.ManagerName, SUM(gam.complete + 0) AS done, COUNT(*) AS started
                       FROM gactivityjctmanager gam INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gam.spiritmanager_ID
                       GROUP BY sm.SpiritManager_ID, sm.ManagerName ORDER BY done DESC, started DESC LIMIT 10"));
echo '</div></div><br><br>';

// Activities: one row per activity step. "Opened" = rows of gactivityjctmanager (made when a player opens the step in the story page),
// "Played" = players that really played, counted from the game's own data (the jct table does not know), "Completed" = complete flag.
$actSteps = statsRows($connect, "SELECT gas.galaxyactivitystep_ID, a.galaxyactivity_ID, a.title, gas.title, gas.surveyCat_ID, gas.surveyType_ID, gas.tierLevel,
        (SELECT COUNT(*) FROM gactivityjctmanager g WHERE g.galaxyactivitystep_ID = gas.galaxyactivitystep_ID) AS opened,
        (SELECT COUNT(*) FROM gactivityjctmanager g WHERE g.galaxyactivitystep_ID = gas.galaxyactivitystep_ID AND g.complete = 1) AS completed,
        (SELECT MAX(g.DateEdit) FROM gactivityjctmanager g WHERE g.galaxyactivitystep_ID = gas.galaxyactivitystep_ID) AS lastEdit
    FROM galaxyactivitystep gas INNER JOIN galaxyactivity a ON a.galaxyactivity_ID = gas.galaxyactivity_ID
    WHERE gas.Active = 1 ORDER BY a.galaxyactivity_ID, gas.tierLevel, gas.galaxyactivitystep_ID");
$actPlayed = [];   // step id => players that played, null = this activity does not save anything yet
$feudPlayed = []; foreach (statsRows($connect, "SELECT galaxyactivitystep_ID, COUNT(DISTINCT spiritmanager_ID) FROM gfeudround GROUP BY galaxyactivitystep_ID") as $r) { $feudPlayed[(int)$r[0]] = (int)$r[1]; }
// Bibbage keeps its rooms in gplayergame / gplayerjctmanager: players that joined a room that was started
$bibbagePlayed = 0;
$q = statsRows($connect, "SELECT COUNT(DISTINCT j.spiritmanager_ID) FROM gplayerjctmanager j INNER JOIN gplayergame g ON g.gplayergame_ID = j.gplayergame_ID
                          WHERE g.galaxyactivity_ID = 12 AND g.gameStatus_ID >= 2");
if ($q) { $bibbagePlayed = (int)$q[0][0]; }
$triviaPlayed = []; foreach (statsRows($connect, "SELECT galaxyactivitystep_ID, COUNT(DISTINCT spiritmanager_ID) FROM gtriviarun GROUP BY galaxyactivitystep_ID") as $r) { $triviaPlayed[(int)$r[0]] = (int)$r[1]; }
echo '<div class="consolePanel adminPanel arenaStats" id="activityList"><h2>Activities</h2>
      <p class="taskDescr">Opened: players that opened the step. Played: players with real play recorded. Completed: finished the step. A dash means the game saves nothing yet (Sketcher, UnderStation).</p>';
if (!$actSteps) { echo '<p class="taskDescr">No activity step.</p>'; }
else {
  $list = [];
  foreach ($actSteps as $r) {
    [$stepId, $actId, $actTitle, $stepTitle, $catId, $typeId, $tier, $opened, $completed, $lastEdit] = $r;
    $stepId = (int)$stepId; $actId = (int)$actId;
    if ($actId == 9) {   // Survey Quest: answers of the step's category, type and tier
      $q = statsRows($connect, "SELECT COUNT(DISTINCT sa.spiritmanager_ID) FROM surveyanswer sa INNER JOIN survey s ON s.survey_ID = sa.survey_ID
                                WHERE s.surveyCat_ID = ".(int)$catId." AND s.surveyType_ID = ".(int)$typeId." AND s.tierLevel = ".(int)$tier." AND sa.isFeud = 0");
      $played = $q ? (int)$q[0][0] : 0;
    } elseif ($actId == 11) { $played = $feudPlayed[$stepId] ?? 0; }
    elseif ($actId == 17) { $played = $triviaPlayed[$stepId] ?? 0; }
    elseif ($actId == 12) { $played = $bibbagePlayed; }
    else { $played = null; }
    $list[] = ['c' => [htmlspecialchars($actTitle), htmlspecialchars($stepTitle), (int)$opened, $played === null ? '-' : '<b>'.$played.'</b>', (int)$completed, htmlspecialchars((string)$lastEdit)]];
  }
  echo statsList(['Activity', 'Step', 'Opened', 'Played', 'Completed', 'Last opened'], $list, 'minmax(110px, 1fr) minmax(150px, 1.4fr) repeat(3, minmax(64px, .6fr)) minmax(140px, 1fr)');
}
echo '</div><br><br>';

// Galaxylore: intel, lore skill XP and shards of the players
$loreIntel = [];
foreach (statsRows($connect, "SELECT sm.ManagerName, COALESCE(SUM(g.NbShard), 0) AS gathered,
        (SELECT COALESCE(SUM(sp.shards), 0) FROM gprobeintelspent sp WHERE sp.spiritmanager_ID = sm.SpiritManager_ID) AS traded
    FROM glorejctmanager g
    INNER JOIN galaxylore gl ON gl.galaxylore_ID = g.galaxylore_ID
    INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = g.spiritmanager_ID
    WHERE gl.Title = 'Deep Space Intel' OR gl.parentLore_ID IN (SELECT galaxylore_ID FROM galaxylore WHERE Title = 'Deep Space Intel')
    GROUP BY sm.SpiritManager_ID, sm.ManagerName") as $r) {
  $loreIntel[] = [$r[0], (int)$r[1] - (int)$r[2], (int)$r[1], (int)$r[2]];   // name, balance, gathered, traded
}
usort($loreIntel, fn($a, $b) => [$b[1], $b[2]] <=> [$a[1], $a[2]]);

echo '<div class="consolePanel adminPanel arenaStats" id="loreStats"><h2>Galaxylore</h2><div class="actBoards">';
echo statsBoard('Most intel', 'Deep Space Intel shards', ['Balance', 'Gathered', 'Traded'], array_slice($loreIntel, 0, 10));
echo statsBoard('Lore skill XP', 'Lore, Intel, Characters, Galaxy', ['Total', 'Lore', 'Intel', 'Characters', 'Galaxy'],
  statsRows($connect, "SELECT sm.ManagerName, SUM(k.NbExp) AS total, SUM(CASE WHEN k.galaxyskill_ID = 3 THEN k.NbExp ELSE 0 END), SUM(CASE WHEN k.galaxyskill_ID = 7 THEN k.NbExp ELSE 0 END),
                              SUM(CASE WHEN k.galaxyskill_ID = 8 THEN k.NbExp ELSE 0 END), SUM(CASE WHEN k.galaxyskill_ID = 9 THEN k.NbExp ELSE 0 END)
                       FROM gskilljctmanager k INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = k.spiritmanager_ID
                       WHERE k.galaxyskill_ID IN (3, 7, 8, 9) GROUP BY sm.SpiritManager_ID, sm.ManagerName ORDER BY total DESC LIMIT 10"));
echo statsBoard('Shards', 'current and total claimed (lore + hero)', ['Current', 'Claimed', 'Lore claimed', 'Hero claimed'],
  statsRows($connect,
    "SELECT name, loreNow + heroNow, loreAll + heroAll, loreAll, heroAll FROM (
       SELECT sm.ManagerName AS name,
         (SELECT COALESCE(SUM(NbShard), 0) FROM glorejctmanager l WHERE l.spiritmanager_ID = sm.SpiritManager_ID)
           - (SELECT COALESCE(SUM(shards), 0) FROM gprobeintelspent sp WHERE sp.spiritmanager_ID = sm.SpiritManager_ID) AS loreNow,
         (SELECT COALESCE(SUM(NbShard), 0) FROM glorejctmanager l WHERE l.spiritmanager_ID = sm.SpiritManager_ID) AS loreAll,
         (SELECT COALESCE(SUM(Qty), 0) FROM gshardjctmanager h WHERE h.spiritmanager_ID = sm.SpiritManager_ID) AS heroNow,
         (SELECT COALESCE(SUM(totalClaim), 0) FROM gshardjctmanager h WHERE h.spiritmanager_ID = sm.SpiritManager_ID) AS heroAll
       FROM spiritmanager sm WHERE sm.active = 1) t
     WHERE loreAll + heroAll > 0 ORDER BY loreAll + heroAll DESC, name LIMIT 10"));
echo '</div></div><br><br>';

// Players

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
        
        echo '<span id="playersStats"></span>';
        echo '<div class="consolePanel adminPanel arenaStats"><h2>Players</h2>';
        $list = [];
        while($row = mysqli_fetch_array($resultUserRankList)){
          $rowCount++;
          $link = ($httpHost == "localhost") ? 'http://localhost/ultragamestat/indexLive.php?uuid='.$row['uuid'] : 'https://burarriagalaxy.ca/index.php?uuid='.$row['uuid'];
          $list[] = ['c' => [$rowCount, htmlspecialchars($row['ManagerName']), playerLevelInfo($row['nbExp'])['level'], number_format((int)$row['nbExp']),
                             number_format((int)($playerPower[(int)$row['SpiritManager_ID']] ?? 0)), (int)$row['nbToken'], number_format((int)$row['nbCredit']),
                             htmlspecialchars($row['originNameParent'].' - '.$row['originName']), (int)$row['storyProgress'], '<a href="'.htmlspecialchars($link).'">Link</a>']];
        }
        echo statsList(['', 'Player', 'Lv', 'XP', 'Power', 'Tokens', 'Credits', 'Origin', 'Story', ''], $list,
                       '38px minmax(110px, 1.4fr) 44px repeat(4, minmax(60px, .8fr)) minmax(130px, 1.3fr) 56px 56px');
        echo '</div>';




      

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
        
        echo '<br><br><table id="questionsStats">';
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
?>

<?php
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
  <h2>Survey tools</h2>
  <p class="taskDescr">After a submit the page comes back here.</p>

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

</div>

</div><!-- /statsMain -->
</div><!-- /statsLayout -->

<script>
  // the section of the left menu that is on screen is highlighted
  (function(){
    var links = Array.prototype.slice.call(document.querySelectorAll("#statsNav a")), targets = [];
    links.forEach(function(a){ var t = document.querySelector(a.getAttribute("href")); if (t) targets.push([a, t]); });
    function update(){
      var current = null;
      targets.forEach(function(p){ if (p[1].getBoundingClientRect().top <= 140) current = p[0]; });
      links.forEach(function(a){ a.classList.toggle("active", a === current); });
    }
    window.addEventListener("scroll", update, {passive: true}); update();
  })();
</script>

<script type="text/javascript">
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
