<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

?>

<h1>Story</h1>

<!-- <h3>New Stuff</h3>
<ul>
  <li>Story - Activities
    <ul>
      <li>Survey Quests and other survey mini games have been regrouped in Activities in the Story section.</li>
      <li>New Activities: Clan Feud, Bibbage</li>
    </ul>
  </li>
  <li>New Section: Guild
    <ul>
      <li>A new Guild section is now in early access for selected players.</li>
      <li>Guild Members: A list of all guild members with progress stats, guild role and last active date.</li>
      <li>Guild Raid: Fight against bosses along with your guildmates, send a bomb with a cooldown, attack the boss with your units (coming soon).</li>
      <li>Guild Stats: Track your guild's most popular survey categories and choices with a top players leaderboard for each choice.</li>
    </ul>
  </li>
</ul> -->

<?php 


// Add Support job ------------------------------------------------------------------
$resultAddSupport = "";

if ( isset($_POST["sentSupportJob"]) ){
  $itemId = (int)$_POST["supportJobId"];

  $getSupportCheck = "SELECT galaxyJobSupport_ID, galaxyJob_ID, tokenNb, supportNb
    FROM galaxyJobSupport
    WHERE SpiritManager_ID = $managerId AND galaxyJob_ID = $itemId";
  $resultSupportCheck = mysqli_query($connect, $getSupportCheck);
  $rowSupportCheck = mysqli_fetch_array($resultSupportCheck);


  /*print_r($getSupportCheck);
  print_r($resultSupportCheck);*/

  if ( isset($rowSupportCheck["galaxyJobSupport_ID"]) == 0 ){

    $queryAddSupport = "INSERT INTO galaxyJobSupport (`galaxyJob_ID`, `spiritmanager_ID`, `tokenNb`, `supportNb`) 
          VALUES ('$itemId', '$managerId', '1', '1');";
    $resultAddSupport = mysqli_query($connect, $queryAddSupport);

    /*print_r($resultSupportCheck);
    print_r($queryAddSupport);
    print_r($resultAddSupport);*/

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

?>




<?php
  /* Story = categories (galaxystorycat: Prologue, Battle Station Alpha...), shown as chapters in the left menu.
     galaxystory.Tier is the gate of a chapter: it opens when the player's storyProgress reaches it, and storyProgress
     moves on when the chapter is finished. Choices are saved in gstorychoicejctmanager, which also tells where the
     player stopped: a chapter resumes after the last scene that has a saved choice.
     galaxystory.replyToChoice_ID = 0 is the main line; a block with a choice id is the reply to that choice only.
     Live: the next blocks of the chapter in progress, with the forms.
     Replay: a whole chapter (story.php?cat=N), the options of each scene with the player's pick highlighted. */
  $progress = (int)$storyProgress;
  $uid = (int)$managerId;

  // chapters the player has reached: category id => title
  $cats = [];
  $resultCats = mysqli_query($connect, "SELECT c.galaxystoryCat_ID, c.Title
      FROM galaxystorycat c
      WHERE c.active = 1
        AND EXISTS (SELECT 1 FROM galaxystory gs WHERE gs.galaxystoryCat_ID = c.galaxystoryCat_ID AND gs.Active = 1 AND gs.Tier <= $progress)
      ORDER BY c.galaxystoryCat_ID");

  while ($rowCat = mysqli_fetch_array($resultCats)) {
    $cats[(int)$rowCat['galaxystoryCat_ID']] = $rowCat['Title'];
  }

  // the chapters that open after the Survey Quest (they do not move storyProgress): listed once they are open
  $qChapters = questChapters($connect, $uid);
  $qLive = questChapterLive($connect, $uid);
  foreach ($qChapters as $qCatId => $qc) { $cats[$qCatId] = $qc['title']; }

  // Is there a chapter to play at the player's current step? If not (the last chapter was just finished)
  // we stay on the last chapter, as a replay, instead of opening an empty one.
  // (the quest chapters do not move storyProgress: they share its tier, so they never count as "the chapter of this step")
  $questCatIds = array_map(function($c){ return (int)$c['cat']; }, questChapterList($connect));
  $notQuest = $questCatIds ? " AND galaxystoryCat_ID NOT IN (".implode(',', $questCatIds).")" : "";
  $resultLive = mysqli_query($connect, "SELECT MAX(galaxystoryCat_ID) AS catId FROM galaxystory WHERE Active = 1 AND Tier = $progress$notQuest");
  $rowLive = mysqli_fetch_array($resultLive);
  $hasMainLive = !empty($rowLive['catId']);
  $hasLive = $hasMainLive || $qLive > 0;
  // the quest chapter that is open and not finished is the current one; when all are finished, the last one
  $currentCat = $hasMainLive ? (int)$rowLive['catId'] : ($qLive > 0 ? $qLive : (count($cats) ? max(array_keys($cats)) : 0));

  // chapter to show: the current one, or any other reached chapter (replay)
  $viewCat = $currentCat;
  if (isset($_GET["cat"]) && isset($cats[(int)$_GET["cat"]])) {
    $viewCat = (int)$_GET["cat"];
  }
  $viewIsLive = ($hasLive && $viewCat == $currentCat) || ($qLive > 0 && $viewCat == $qLive);

  // Free Roam: after the last chapter, the Main Plaza can be visited again (a left menu entry, story.php?roam=1)
  $roamOpen = freeRoamOpen($connect, $uid);
  $roam = ($roamOpen && (isset($_GET["roam"]) || !isset($_GET["cat"])));   // once Act 1 is done, Free Roam is the default view
  if ($roam) { $viewCat = 0; $viewIsLive = false; }
  $plazaHome = $roam ? 'story.php?roam=1' : 'story.php';


  // what the player picked in each scene (galaxystory_ID => galaxystorychoice_ID)
  $myChoices = [];
  try {
    $resultMyChoices = mysqli_query($connect, "SELECT galaxystory_ID, galaxystorychoice_ID
        FROM gstorychoicejctmanager
        WHERE SpiritManager_ID = $uid");

    while ($resultMyChoices && ($rowMyChoice = mysqli_fetch_array($resultMyChoices))) {
      $myChoices[$rowMyChoice['galaxystory_ID']] = $rowMyChoice['galaxystorychoice_ID'];
    }
  } catch (mysqli_sql_exception $e) {
    // table not created yet (sql/gstorychoicejctmanager.sql): nothing is remembered
  }

  // blocks of a chapter between two tiers: the main line, and the replies grouped by the choice they answer
  function storyBlocks($connect, $catId, $minTier, $maxTier) {
    $main = [];
    $replies = [];

    // sql/first_mission.sql: speakerCard = card whose picture is the speaker's portrait; originOnly = the background (galaxyorigin_ID) a scene is for,
    // -1 = for every background that has no scene of its own in the chapter, 0 = everyone
    $resultCols = mysqli_query($connect, "SHOW COLUMNS FROM galaxystory LIKE 'originOnly'");
    $hasOriginCols = ($resultCols && mysqli_num_rows($resultCols) > 0);
    $cardCol = $hasOriginCols ? "gs.speakerCard" : "0 AS speakerCard";
    $originWhere = "";
    if ($hasOriginCols) {
      $resultMyOrigin = mysqli_query($connect, "SELECT galaxyOrigin_ID FROM spiritmanager WHERE SpiritManager_ID = ".(int)($_SESSION["ManagerId"] ?? 0));
      $rowMyOrigin = $resultMyOrigin ? mysqli_fetch_assoc($resultMyOrigin) : null;
      $myOriginId = (int)($rowMyOrigin['galaxyOrigin_ID'] ?? 0);
      $originWhere = " AND (gs.originOnly = 0 OR gs.originOnly = $myOriginId
          OR (gs.originOnly = -1 AND NOT EXISTS (SELECT 1 FROM galaxystory o WHERE o.Active = 1 AND o.galaxystoryCat_ID = gs.galaxystoryCat_ID AND o.originOnly = $myOriginId)))";
    }

    $result = mysqli_query($connect, "SELECT gs.galaxystory_ID, gs.galaxystoryCat_ID, gs.Tier, gs.speakerName, $cardCol, gs.Descr, gs.replyToChoice_ID
        FROM galaxystory gs
        WHERE gs.Active = 1 AND gs.galaxystoryCat_ID = ".(int)$catId." AND gs.Tier BETWEEN ".(int)$minTier." AND ".(int)$maxTier."$originWhere
        ORDER BY gs.Tier, gs.galaxystory_ID");

    while ($row = mysqli_fetch_array($result)) {
      if ($row['replyToChoice_ID'] > 0) {
        $replies[$row['replyToChoice_ID']][] = $row;
      } else {
        $main[] = $row;
      }
    }

    return [$main, $replies];
  }

  function blockChoices($connect, $storyId) {
    $choices = [];
    $result = mysqli_query($connect, "SELECT gsc.galaxystorychoice_ID, gsc.btText, gsc.stationArea
        FROM galaxystorychoice gsc
        WHERE gsc.Active = 1 AND gsc.galaxystory_ID = ".(int)$storyId."
        ORDER BY gsc.galaxystorychoice_ID");

    while ($row = mysqli_fetch_array($result)) { $choices[] = $row; }
    return $choices;
  }

  // the blocks to show, in order
  list($main, $replies) = ($viewIsLive && $viewCat == $qLive) ? storyBlocks($connect, $viewCat, 0, 9999)
                                      : ($viewIsLive ? storyBlocks($connect, $viewCat, $progress, $progress)
                                      : storyBlocks($connect, $viewCat, 0, (isset($qChapters[$viewCat]) ? 9999 : $progress)));

  $lastAnswered = -1; // index of the last main block that has a saved pick
  foreach ($main as $idx => $block) {
    if (isset($myChoices[$block['galaxystory_ID']])) { $lastAnswered = $idx; }
  }

  $hasEarlier = $viewIsLive && $lastAnswered >= 0;
  $replayEarlier = $hasEarlier && isset($_GET["earlier"]);
  $isReplay = !$viewIsLive || $replayEarlier;

  /* Main Plaza (sql/story_plaza.sql): the live scene whose choices lead to a place of the station (galaxystorychoice.stationArea) is drawn as a
     visual novel scene by module/plazaScene.php. A place opens a part of the game (stationAreas, module/functions.php). */
  $plazaBlock = null; $plazaPlaces = [];
  $stationAreas = stationAreas($connect, $uid);
  $areaKeys = [1 => ['arena', AREA_ARENA], 2 => ['archives', AREA_ARCHIVES], 3 => ['drone', AREA_DRONE], 4 => ['stats', 0], 7 => ['broker', 0]];   // stationArea value => [door, area bit]
  $plazaScenes = $main;
  if ($roam) {   // every scene of the story that has a place of the station, the first one is the Main Plaza
    $plazaScenes = [];
    $resultRoam = mysqli_query($connect, "SELECT gs.galaxystory_ID, gs.speakerName, gs.Descr FROM galaxystory gs WHERE gs.Active = 1
                                          AND EXISTS (SELECT 1 FROM galaxystorychoice gsc WHERE gsc.galaxystory_ID = gs.galaxystory_ID AND gsc.Active = 1 AND gsc.stationArea > 0)
                                          ORDER BY gs.Tier, gs.galaxystory_ID");
    while ($resultRoam && ($rowRoam = mysqli_fetch_assoc($resultRoam))) { $plazaScenes[] = $rowRoam; }
  }
  if (($viewIsLive && !$isReplay) || $roam) {
    foreach ($plazaScenes as $block) {
      $places = [];
      try {
        $resultPlaces = mysqli_query($connect, "SELECT galaxystorychoice_ID, btText, fcnText, stationArea FROM galaxystorychoice
                                                WHERE Active = 1 AND stationArea > 0 AND galaxystory_ID = ".(int)$block['galaxystory_ID']." ORDER BY galaxystorychoice_ID");
        while ($resultPlaces && ($rowPlace = mysqli_fetch_assoc($resultPlaces))) {
          if (!isset($areaKeys[(int)$rowPlace['stationArea']])) { continue; }
          if (!$roam && (int)$rowPlace['stationArea'] == 4 && !($stationAreas & (AREA_ARENA | AREA_ARCHIVES | AREA_DRONE))) { continue; }   // the Stats Master shows up once a place was visited
          if (!$roam && (int)$rowPlace['stationArea'] == 7 && !($stationAreas & AREA_RANKINGS)) { continue; }   // the Data Broker shows up once the player met the Stats Master (picked a specialty)
          $places[] = ['id' => (int)$rowPlace['galaxystorychoice_ID'], 'key' => $areaKeys[(int)$rowPlace['stationArea']][0], 'bit' => $areaKeys[(int)$rowPlace['stationArea']][1],
                       'name' => $rowPlace['btText'], 'text' => $rowPlace['fcnText'], 'go' => ((int)$rowPlace['stationArea'] == 4 ? 'Talk to the ' : 'Go to the ').$rowPlace['btText']];
        }
      } catch (mysqli_sql_exception $e) { }   // column not created yet
      if (count($places)) { $plazaBlock = $block; $plazaPlaces = $places; break; }
    }
  }
  $plazaView = ($plazaBlock !== null);
  $brokerLists = [];
  if ($plazaView && count(array_filter($plazaPlaces, function($pl){ return $pl['key'] == 'broker'; })) > 0) { $brokerLists = rankListSellable($connect, $uid); }
  $statsTalk = ($plazaView && ($_GET['talk'] ?? '') == 'stats' && count(array_filter($plazaPlaces, function($pl){ return $pl['key'] == 'stats'; })) > 0);
  $statsSpec = $statsTalk ? statsSpecialty($connect, $uid) : 0;
  $statsDone = ($statsTalk && $statsSpec > 0) ? statsStarterDone($connect, $uid, $statsSpec) : false;
  $questOpen = (bool)($stationAreas & AREA_SURVEYQUEST);
  $statsMask = $statsTalk ? statsCatsMask($connect, $uid) : 0;

  $seq = [];
  if ($isReplay) {
    // everything the player went through: main blocks, and the replies to the picks they made
    $upTo = $replayEarlier ? $lastAnswered : count($main) - 1;
    for ($idx = 0; $idx <= $upTo; $idx++) {
      $seq[] = $main[$idx];

      $picked = $myChoices[$main[$idx]['galaxystory_ID']] ?? 0;
      if ($picked && !($replayEarlier && $idx == $lastAnswered)) { // the reply of the last pick is part of the live part
        foreach ($replies[$picked] ?? [] as $reply) { $seq[] = $reply; }
      }
    }
  } else {
    // live: resume after the last answered scene (its reply first), stop at the first scene waiting for a choice
    $start = 0;
    if ($lastAnswered >= 0) {
      $picked = $myChoices[$main[$lastAnswered]['galaxystory_ID']];
      foreach ($replies[$picked] ?? [] as $reply) { $seq[] = $reply; }
      $start = $lastAnswered + 1;
    }

    for ($idx = $start; $idx < count($main); $idx++) {
      $seq[] = $main[$idx];

      $isOriginBlock = ($main[$idx]['galaxystoryCat_ID'] == 1 && $main[$idx]['Tier'] == 0 && $idx == 2);
      if ($isOriginBlock || count(blockChoices($connect, $main[$idx]['galaxystory_ID'])) > 0) { break; }
    }
  }

  // the origin pick made at the end of the prologue is stored on the player
  function originSummary($rowPlayerInfo) {
    $none = '-';
    $origin = htmlspecialchars($rowPlayerInfo['originNameParent'] ?? '') ?: $none;
    $background = htmlspecialchars($rowPlayerInfo['originName'] ?? '') ?: $none;
    $name = htmlspecialchars($rowPlayerInfo['ManagerName'] ?? '') ?: $none;

    return '<div class="choiceSummary">
              <dl>
                <dt>Origin</dt><dd>'.$origin.'</dd>
                <dt>Background</dt><dd>'.$background.'</dd>
                <dt>Character name</dt><dd>'.$name.'</dd>
              </dl>
            </div>';
  }

  // One choice in a picker: a button with the name and a short description
  function originChoice($row, $classes) {
    $name = htmlspecialchars($row['Name']);

    return '<a href="javascript:;" class="button1 btSelectChoice '.$classes.'" rel="'.$row['galaxyorigin_ID'].'" data-name="'.$name.'">'.$name.'
              <span>'.htmlspecialchars($row['Descr']).'</span></a>';
  }

  // A "Choose" picker: label, button, and the list of choices (markup the page script and CSS rely on)
  function originPicker($label, $buttonClass, $blockId, $choicesHtml) {
    return '<label class="selectLabel">'.$label.'</label>
              <a href="javascript:;" class="button1 '.$buttonClass.'">Choose</a>
              <div id="'.$blockId.'" class="selectChoiceBlock">'.$choicesHtml.'</div>';
  }
?>

<div class="storyLayout">
<?php if (count($cats) > 1){ ?>
  <nav class="storyMenu">
    <h3>Chapters</h3>
    <?php foreach ($cats as $catId => $catTitle){
      $isCurrent = ($catId == $currentCat);
      $classes = 'storyMenuItem'.($catId == $viewCat ? ' active' : '').($isCurrent ? ' current' : ' played');
    ?>
      <a href="story.php<?= ($isCurrent && !$roamOpen) ? '' : '?cat='.(int)$catId; ?>" class="<?= $classes; ?>">
        <?= htmlspecialchars($catTitle); ?>
        <?php if (($isCurrent && $hasLive) || $catId == $qLive){ ?><span class="storyDot" title="<?= $catId == $qLive ? 'New chapter' : 'In progress'; ?>"></span><?php } ?>
      </a>
    <?php } ?>
    <?php if ($roamOpen){ ?>
      <a href="story.php?roam=1" class="storyMenuItem played<?= $roam ? ' active' : ''; ?>">Free Roam</a>
    <?php } ?>
  </nav>
<?php } ?>

<div class="storyMain">
<?php if ($plazaView){ ?>
<h2><?= htmlspecialchars($cats[$viewCat] ?? 'Main Plaza'); ?></h2>
<?php require __DIR__.'/module/plazaScene.php'; ?>
<?php } else { ?>
<h2><?= htmlspecialchars($cats[$viewCat] ?? 'Story'); ?></h2>
<?php if ($hasEarlier && !$isReplay){ ?>
  <a href="story.php?earlier=1" class="storySubLink">Replay earlier scenes</a>
<?php } ?>


<?php

  $totalBlocks = count($seq);
  $rowCount = 1;

  /* Origins (Parent_ID = 0) and their backgrounds, only needed by the picker of the prologue */
  $origins = [];
  $backgrounds = [];

  if (!$isReplay && $hasLive) {
    $resultOrigins = mysqli_query($connect, "SELECT galaxyorigin_ID, Parent_ID, Name, Descr
        FROM galaxyorigin
        WHERE Active = 1
        ORDER BY galaxyorigin_ID");

    while ($rowOrigin = mysqli_fetch_array($resultOrigins)) {
      if ($rowOrigin['Parent_ID'] == 0) {
        $origins[] = $rowOrigin;
      } else {
        $backgrounds[] = $rowOrigin;
      }
    }
  }
  $mainPos = []; // galaxystory_ID => position in the main line

  foreach ($main as $idx => $block) { $mainPos[$block['galaxystory_ID']] = $idx + 1; }

  echo '<div class="storyCtn">';

  foreach ($seq as $row) {
    $storyId = (int)$row['galaxystory_ID'];
    $isLast = ($rowCount == $totalBlocks);
    $choices = blockChoices($connect, $storyId);
    if ($isReplay) { $choices = array_values(array_filter($choices, function($c){ return !in_array((int)$c['stationArea'], [CHAR_STORY_AREA, UNDERSTORY_AREA]); })); }   // the character creator is not an answer to replay
    $picked = $myChoices[$storyId] ?? 0;
    $backBtn = ($rowCount > 1) ? '<a href="javascript:;" class="button1 small storyBackBtn btBackStory" rel="'.$rowCount.'">Back</a>' : '';
    $backDone = false;
    $isOrigin = ($row['galaxystoryCat_ID'] == 1 && $row['Tier'] == 0 && ($mainPos[$storyId] ?? 0) == 3);

    $portrait = ((int)($row['speakerCard'] ?? 0) > 0) ? '<span class="storyPortrait pTn" style="background-image: url(DATA/CARD/'.(int)$row['speakerCard'].'_tn.jpg);"></span><span class="storyPortrait pMid" style="background-image: url(DATA/CARD/'.(int)$row['speakerCard'].'_mid.jpg);"></span>' : '';
    echo '<div id="storyBlock'.$rowCount.'" class="textBlock storyBlock'.($portrait ? ' hasPortrait' : '').'">'.$portrait.$row['Descr'].'<br>';

    if (strlen($row['speakerName'])) {
      echo '<span class="dialogName">'.$row['speakerName'].'</span>';
    }

    if ($isReplay) {

      if ($isOrigin) {
        echo originSummary($rowPlayerInfo);
      }

      if (count($choices) > 0) {
        // every option, the player's pick has a green border and the others are dimmed
        echo '<div class="storyChoiceList">';
        foreach ($choices as $choice) {
          if ($picked) {
            echo '<span class="storyChoiceOpt '.($choice['galaxystorychoice_ID'] == $picked ? 'picked' : 'dim').'">'.htmlspecialchars($choice['btText']).'</span>';
          } else {
            // never recorded: the player can tell what they chose
            echo '<a href="javascript:;" class="storyChoiceOpt pickable btRecordChoice" rel="'.$choice['galaxystorychoice_ID'].'">'.htmlspecialchars($choice['btText']).'</a>';
          }
        }
        echo '</div>';

        if (!$picked) {
          echo '<span class="storyChoiceNote">Your choice was not recorded. Pick the one you chose to save it.</span>
                <form method="post" action="" class="formStyle recordChoiceForm">
                  <input type="hidden" name="sentRecordChoice" value="1">
                  <input type="hidden" name="recordChoiceId" class="recordChoiceId" value="0">
                </form>';
        }
      }

      if (!$isLast) {
        echo '<div class="storyActions">'.$backBtn.'<a href="javascript:;" class="button1 small btNextStory" rel="'.$rowCount.'">Next</a></div>'; $backDone = true;
      }

    } else if ($isOrigin) {

      $originChoices = '';
      foreach ($origins as $origin) {
        $originChoices .= originChoice($origin, 'btOrigin');
      }

      $backgroundChoices = '';
      foreach ($backgrounds as $background) {
        $backgroundChoices .= originChoice($background, 'btOrigin2 parent'.$background['Parent_ID']);
      }

      echo '<div class="selectContainer">
              <br>'.originPicker('Origin', 'btSelectOrigin', 'selectChoiceBlock1', $originChoices).'
            </div><br>';

      echo '<div id="selectContainerB" class="selectContainer">
              '.originPicker('Background', 'btSelectOrigin2', 'selectChoiceBlock2', $backgroundChoices).'
            </div><br>';

      echo '<form id="selectOriginForm" method="post" action="" class="formStyle">
              <input type="hidden" name="selectOriginId" id="selectOriginId" value="0">

              <br><label for="characterName" class="selectLabel">Character name</label>
              <input type="text" name="characterName" id="characterName" value="'.htmlspecialchars($rowPlayerInfo["ManagerName"] ?? '').'" required="">
            </form>';

      echo '<br><button id="btNextOrigin" class="button1 small disabled btNextStory" disabled rel="'.$rowCount.'">Next</button>';

    } else if (count($choices) > 0) {

      if (count($choices) == 1) {   // one answer: Back and the answer share one row, like Back and Next
        $choice = $choices[0];
        $opener = ((int)$choice['stationArea'] == CHAR_STORY_AREA) ? 'btOpenCreator' : (((int)$choice['stationArea'] == UNDERSTORY_AREA) ? 'btOpenUnder' : '');   // popups instead of an answer
        echo '<div class="storyActions">'.$backBtn.'<a href="javascript:;" class="button1 small '.($opener ?: 'btStoryChoice').'"'.($opener ? '' : ' rel="'.$choice['galaxystorychoice_ID'].'"').'>'.htmlspecialchars($choice['btText']).'</a></div>';
        $backDone = true;
        $choices = [];
      }

      foreach ($choices as $choice) {
        if ((int)$choice['stationArea'] == CHAR_STORY_AREA) {   // opens the character creator popup (module/characterCreator.php)
          echo '<br><a href="javascript:;" class="button1 small btOpenCreator">'.htmlspecialchars($choice['btText']).'</a><br>';
          continue;
        }
        echo '<br><a href="javascript:;" class="button1 small btStoryChoice" rel="'.$choice['galaxystorychoice_ID'].'">'.htmlspecialchars($choice['btText']).'</a><br>';
      }

      echo '<form id="selectStoryChoiceForm" method="post" action="" class="formStyle">
              <input type="hidden" name="selectStoryChoiceId" id="selectStoryChoiceId" value="0">
            </form>';

    } else if (!$isLast) {

      echo '<div class="storyActions">'.$backBtn.'<a href="javascript:;" class="button1 small btNextStory" rel="'.$rowCount.'">Next</a></div>'; $backDone = true;

    } else {

      // last block of the chapter, nothing to choose: confirm to move on
      echo '<div class="storyActions">'.$backBtn.'<a href="javascript:;" class="button1 small btFinishStory">Continue</a></div>
            <form id="finishStoryForm" method="post" action="" class="formStyle">
              <input type="hidden" name="sentStoryFinish" value="1">
              <input type="hidden" name="storyCat" value="'.(int)$viewCat.'">
            </form>';
      $backDone = true;
    }

    if ($backBtn && !$backDone) {   // the blocks with answers (or no button): Back on its own row
      echo '<div class="storyActions">'.$backBtn.'</div>';
    }

    echo '</div>';
    $rowCount ++;
  }

  echo '</div>';

  if ($totalBlocks == 0) {
    if (!$isReplay && count($main) > 0) {
      // every scene of the chapter was already answered: nothing left to read, just close the chapter
      echo '<div class="textBlock storyBlock storyEnd">You\'ve reached the end of this chapter.
              <div class="storyActions"><a href="javascript:;" class="button1 small btFinishStory">Continue</a></div>
              <form id="finishStoryForm" method="post" action="" class="formStyle">
                <input type="hidden" name="sentStoryFinish" value="1">
                <input type="hidden" name="storyCat" value="'.(int)$viewCat.'">
              </form>
            </div>';
    } else {
      echo '<p class="storyChoiceNote">This chapter has no scenes yet.</p>';
    }
  }

  if ($isReplay && $hasLive) {
    echo '<a href="story.php" class="button1 small">Back to the current story</a>';
  }

?>
<?php } // /plazaView ?>
</div><!-- /storyMain -->
</div><!-- /storyLayout -->
<?php if ($viewIsLive && $qLive > 0 && $viewCat == $qLive && charReady($connect)) { $charMine = charMine($connect, $uid); require __DIR__.'/module/characterCreator.php'; } ?>
<?php if ($viewIsLive && $qLive > 0 && $viewCat == $qLive && underStoryReady($connect) && underStoryChapter($connect, $uid) == $qLive) { require __DIR__.'/module/underStoryPopup.php'; } ?>



  <?php 

    if ( isAdmin() || (int)$storyProgress >= 1 ){

      echo '<div class="consolePanel">
              <h2>Jobs</h2>
              <div class="taskList">';

      // Jobs
      $getJobList = "SELECT gj.galaxyJob_ID, gj.galaxyworld_ID, gj.Name, gj.descr, gjs.tokenNb, gjs.supportNb, 
                     SUM(gjs.tokenNb) AS n_tokenNb, SUM(gjs.supportNb) AS n_supportNb
              FROM galaxyjob gj
              LEFT JOIN galaxyjobsupport gjs ON gjs.galaxyJob_ID = gj.galaxyJob_ID

              WHERE gj.Active = 1 AND tierLevel = 1 ".(isAdmin() ? "" : "AND gj.galaxyworld_ID > 0")."
              GROUP BY gj.galaxyJob_ID
              ORDER BY gj.galaxyJob_ID
              ";

      $resultJobList = mysqli_query($connect, $getJobList);

      $rowCount = 1;

      while($row = mysqli_fetch_array($resultJobList)){

        $getJobSupportList = "SELECT gjs.galaxyJob_ID, SUM(gjs.tokenNb) AS n_tokenNb, SUM(gjs.supportNb) AS n_supportNb
          FROM galaxyjobsupport gjs
          WHERE gjs.SpiritManager_ID = $managerId
          AND   gjs.galaxyJob_ID = $row[galaxyJob_ID]
          ";

        $resultJobSupportList = mysqli_query($connect, $getJobSupportList);
        $rowJobSupport = mysqli_fetch_array($resultJobSupportList);

        echo '<div class="taskRow">
            <span class="taskRank">'.$rowCount.'</span>
            <div class="taskInfo">
              <span class="taskTitle">'.htmlspecialchars($row['Name']).'</span>
              <span class="taskDescr">'.$row['descr'].'</span>
            </div>
            <div class="taskActions">';

        if ($row['galaxyworld_ID'] > 0 && (isAdmin() || (int)$storyProgress >= MAP_STORY_PROGRESS)) {   // the Galaxy Map is still locked for the player: no button to it
          echo '<a href="galaxymap.php?mapId='.$row['galaxyworld_ID'].'" class="button1 small">View in Galaxy Map</a> ';
        }

        /*echo '<a href="javascript:;" class="button1 small btSupport" rel="'.$row['galaxyJob_ID'].'">Support</a>
            <a href="javascript:;" class="button1 small btInvestigate">Investigate</a>
            <br><br>Support points: '.$row['n_supportNb'].' &nbsp;&nbsp;&nbsp; Your support: '.$rowJobSupport['n_supportNb'];*/

        echo '</div></div>';

        $rowCount ++;

      }

      echo '</div></div>';

    }
    
  ?>


<form id="supportJobForm" method="post" action="">
  <input type="hidden" name="sentSupportJob" value="1">
  <input type="hidden" name="supportJobId" id="supportJobId" value="0">
</form>



<?php $actAll = (isAdmin() || $storyProgress >= ACTIVITIES_STORY_PROGRESS || surveyQuestDone($connect, $managerId));   // the Stats Master opens only the Survey Quest (tier 1) until it is completed
      $actOpen = ($actAll || ($stationAreas & AREA_SURVEYQUEST)); ?>
<?php if ($actOpen){ ?>
<div class="consolePanel" id="activities">
<h2>Activities</h2>
<?php stationTutorial($connect, (int)$uid, AREA_SURVEYQUEST, 'Survey Quest', [
  ['Survey Quest', 'Answer <b>5 questions</b>. Each answer leads to the next one.'],
  ['Start', 'Press <b>Start</b>, then answer on the <b>Rankings</b> page.'],
  ['Hand in', 'After the 5th answer, press <b>Complete</b> to get your <b>reward</b>.'],
]); ?>
<div class="taskList">

  <?php 

    // Activities
    $getActList = "SELECT gas.galaxyactivitystep_ID, gas.galaxyactivity_ID, gas.surveyCat_ID, gas.surveyType_ID, gas.tierLevel, gas.maxProgress, 
                          gas.title, gas.descr, ga.title as ActivityTitle, ga.descr as ActivityDescr, 
                          gam.tierLevel as PlayerTier, gam.complete

                          ,(SELECT SUM(gam.tierLevel) 
                            FROM gactivityjctmanager gam 
                            WHERE gam.galaxyactivitystep_ID = gas.galaxyactivitystep_ID AND gam.spiritmanager_ID = '$managerId' 
                          ) as MyTierLevel

                          ,(SELECT COUNT(sa.surveyanswer_ID) 
                            FROM surveyanswer sa 
                            LEFT JOIN survey s ON s.survey_ID = sa.survey_ID
                            WHERE sa.spiritmanager_ID = '$managerId' 
                            AND s.surveyCat_ID = gas.surveyCat_ID AND s.surveyType_ID = gas.surveyType_ID AND s.tierLevel = gas.tierLevel
                          ) as SurveyProgress

            FROM galaxyactivitystep gas
            LEFT JOIN galaxyactivity ga ON ga.galaxyactivity_ID = gas.galaxyactivity_ID
            LEFT JOIN gactivityjctmanager gam ON gam.galaxyactivitystep_ID = gas.galaxyactivitystep_ID AND gam.spiritmanager_ID = '$managerId' 

            WHERE ga.Active = 1 AND gas.Active = 1 AND (gas.tierLevel = 1 OR gam.complete = 0)
            ".($actAll ? '' : 'AND gas.galaxyactivitystep_ID = 1')."
            ORDER BY gas.galaxyactivitystep_ID
            ";

    $resultActList = mysqli_query($connect, $getActList);

    //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

    $rowCount = 1;

    while($row = mysqli_fetch_array($resultActList)){
      if (isset($row['complete']) == 0 || $row['complete'] == 0) {
        echo '<div class="taskRow">
            <span class="taskRank">'.$rowCount.'</span>
            <div class="taskInfo">
              <span class="taskTitle">'.htmlspecialchars($row['title']).'</span>
              <span class="taskDescr">'.$row['ActivityDescr'].'</span>
            </div>
            <span class="taskProgress">'.$row['SurveyProgress'].' / '.$row['maxProgress'].'</span>
            <div class="taskActions">';

        if (isset($row['MyTierLevel']) == 0) {
          echo '<a href="javascript:;" class="button1 small btActivity" rel="'.$row['galaxyactivitystep_ID'].'" data-act="'.$row['galaxyactivity_ID'].'">Start</a>';
        }else if($row['galaxyactivitystep_ID'] == 7){
          echo '<a href="understation.php" class="button1 small">Go to activity</a>';
        }else{
          //echo '<a href="javascript:;" class="button1 small btActIntel" rel="'.$row['galaxyactivitystep_ID'].'">Investigate</a> ';
          echo '<a href="rankings.php?surveyAct='.$row['galaxyactivitystep_ID'].'" class="button1 small">Go to activity</a>';
        }

        echo '</div></div>';

        $rowCount ++;
      }
    }
    
  ?>

</div>

<form id="activityForm" method="post" action="">
  <input type="hidden" name="sentActivityStep" id="sentActivityStep" value="0">
  <input type="hidden" name="activityId" id="activityId" value="0">
</form>

<?php } ?>


<?php 
  
  if ($actOpen){
    // Activities
    $getActList2 = "SELECT gas.galaxyactivitystep_ID, gas.galaxyactivity_ID, gas.surveyCat_ID, gas.surveyType_ID, gas.tierLevel, gas.maxProgress, 
                          gas.title, gas.descr, ga.title as ActivityTitle, ga.descr as ActivityDescr, gam.progressLvl

            FROM galaxyactivitystep gas
            LEFT JOIN galaxyactivity ga ON ga.galaxyactivity_ID = gas.galaxyactivity_ID
            LEFT JOIN gactivityjctmanager gam ON gam.galaxyactivitystep_ID = gas.galaxyactivitystep_ID AND gam.SpiritManager_ID = $managerId

            WHERE gas.Active = 1 AND gam.complete = 1 ".($actAll ? '' : 'AND gas.galaxyactivitystep_ID = 1')."
            ORDER BY gam.DateCompleted DESC
            ";

    $resultActList2 = mysqli_query($connect, $getActList2);
    
    if ($resultActList2->num_rows > 0){
      echo '<h3>Completed Activities</h3>
            <div class="taskList">';


      $rowCount = 1;

      while($row = mysqli_fetch_array($resultActList2)){

        echo '<div class="taskRow">
            <span class="taskRank">'.$rowCount.'</span>
            <div class="taskInfo">
              <span class="taskTitle">'.htmlspecialchars($row['title']).'</span>
              <span class="taskDescr">'.$row['ActivityDescr'].'</span>
            </div>
            <span class="taskProgress">'.$row['progressLvl'].' / '.$row['maxProgress'].'</span>
            <div class="taskActions">';

        echo '<a href="rankings.php?surveyAct='.$row['galaxyactivitystep_ID'].'&sq=1" class="button1 small">Go to activity</a>';

        echo '</div></div>';

        $rowCount ++;

      }

      echo '</div>';

    }
  
    echo '</div><!-- /consolePanel -->';
  }
    
?>




<script type='text/javascript'>

  /* Story */
  $(".btNextStory").click(function() {
    var itemId = $(this).attr('rel');
    itemIdNext = Number(itemId) + 1;

    console.log(itemIdNext);

    $("#storyBlock" + itemId).hide();
    $("#storyBlock" + itemIdNext).show();
  });

  $(".btBackStory").click(function() {
    var itemId = Number($(this).attr('rel'));
    $("#storyBlock" + itemId).hide();
    $("#storyBlock" + (itemId - 1)).show();
  });

  $(".btStoryChoice").click(function() {
    var itemId = $(this).attr('rel');
    $("#selectStoryChoiceId").val(itemId);

    $("#selectStoryChoiceForm").submit();
  });


  $(".btRecordChoice").click(function() {
    var form = $(this).closest(".storyBlock").find(".recordChoiceForm");
    form.find(".recordChoiceId").val($(this).attr('rel'));
    form.submit();
  });
  $(".btFinishStory").click(function() {
    $("#finishStoryForm").submit();
  });

  /* Origin */
  $(".btSelectOrigin").click(function() {
    $("#selectChoiceBlock1").slideToggle();
    $("#selectChoiceBlock2").slideUp();
  });

  $(".btSelectOrigin2").click(function() {
    $("#selectChoiceBlock2").slideToggle();
  });


  $(".btOrigin").click(function() {
    var itemId = $(this).attr('rel');

    $("#selectChoiceBlock1").slideToggle();

    $(".btSelectOrigin").html($(this).attr('data-name'));

    $(".btOrigin2").hide();
    $(".btOrigin2.parent" + itemId).show();
    $("#selectContainerB").show();

    $("#selectOriginId").val(0);
    $(".btSelectOrigin2").html("Choose");
    $("#btNextOrigin").addClass("disabled").prop("disabled", true);
  });

  $(".btOrigin2").click(function() {
    var itemId = $(this).attr('rel');

    $("#selectChoiceBlock2").slideToggle();

    $("#selectOriginId").val(itemId);
    $(".btSelectOrigin2").html($(this).attr('data-name'));

    $("#btNextOrigin").removeClass("disabled").prop("disabled", false);
  });

  $("#btNextOrigin").click(function() {
    $("#selectOriginForm").submit();
  });


  /* Job Support */
  $(".btSupport").click(function() {
    var jobId = $(this).attr('rel');

    $("#supportJobId").val(jobId);
    $("#supportJobForm").submit();
  });


  /* Activity Start */
  $(".btActivity").click(function() {
    var itemId = $(this).attr('rel');

    $("#activityId").val($(this).attr('data-act'));
    $("#sentActivityStep").val(itemId);
    $("#activityForm").submit();
  });

</script>


</body>
</html> 
