<?php
/* Ranking lists (sql/rank_lists.sql). A player builds a top 3 / 5 / 10 list of one ranking survey on the profile page:
   1. the form: a survey the player upgraded to Tier 2 (the featured survey is always offered and preselected), the size of the list; it costs credits,
   2. the list of the survey choices, most popular first: drag a row with its burger handle, lock the choices in order (a top 5 needs 5 locked choices),
   3. the result screen: Ranking skill experience (+1 per choice, x2 on the featured survey, +10% for a top 10).
   The player can always add a choice of their own for one Survey token (up to RANKLIST_MAX_ITEMS in the list).
   A complete list can be sent to the science archives for review (the super admin gives it 1 to 5, module/adminTools.php) and shared with the guild
   (one list per 24 hours; the guild members vote Agree / Disagree once, panel on guild.php). The page is drawn here, the actions are AJAX (js/rankLists.js). */
const RANKLIST_COSTS = [3 => 100, 5 => 200, 10 => 300];    // credits to start a list of that size
const RANKLIST_MAX = 5;                                    // lists a player can have (drafts included)
const RANKLIST_SKILL_ID = 14;                              // galaxyskill 'Ranking'
const RANKLIST_SHARE_HOURS = 24;                           // one list shared per player per 24 hours
const RANKLIST_TITLE_MAX = 60;
const RANKLIST_MAX_ITEMS = 40;                             // choices a list can hold (the survey ones plus the ones added for a Survey token)
const RANKLIST_SELL_PER_POINT = 10;                        // credits per choice and per point of score when a reviewed list is sold to the Data Broker

function rankListReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $r = mysqli_query($connect, "SHOW TABLES LIKE 'granklist'");
    $ready = ($r && mysqli_num_rows($r) > 0);
  }
  return $ready;
}

// The featured ranking surveys (survey.featured = 1, set in the admin tools), newest first: double experience
function rankListFeaturedSurveys($connect) {
  $out = [];
  $r = mysqli_query($connect, "SELECT survey_ID, Title FROM survey WHERE active = 1 AND surveyType_ID = 2 AND featured = 1 ORDER BY survey_ID DESC");
  while ($r && ($row = mysqli_fetch_assoc($r))) { $out[(int)$row['survey_ID']] = ['id' => (int)$row['survey_ID'], 'title' => (string)$row['Title'], 'featured' => true]; }
  return $out;
}

// The ranking surveys a player can make a list of: the featured ones (newest first, always offered), then the ones with a choice upgraded to Tier 2
function rankListSurveys($connect, $managerId) {
  $managerId = (int)$managerId;
  $out = rankListFeaturedSurveys($connect);
  $r = mysqli_query($connect, "SELECT DISTINCT s.survey_ID, s.Title
                               FROM survey s
                               INNER JOIN surveychoice sc ON sc.survey_ID = s.survey_ID
                               INNER JOIN galaxysurveysupport gss ON gss.surveychoice_ID = sc.surveyChoice_ID AND gss.spiritmanager_ID = $managerId AND gss.tierLevel >= 2
                               WHERE s.active = 1 AND s.surveyType_ID = 2 ORDER BY s.Title");
  while ($r && ($row = mysqli_fetch_assoc($r))) {
    $id = (int)$row['survey_ID'];
    if (!isset($out[$id])) { $out[$id] = ['id' => $id, 'title' => $row['Title'], 'featured' => false]; }
  }
  return $out;
}

// The choices of a survey, most popular first (support of all players, then the points of the choice)
function rankListPool($connect, $surveyId) {
  $r = mysqli_query($connect, "SELECT sc.surveyChoice_ID, sc.Title,
                                      (SELECT COALESCE(SUM(gss.supportNb), 0) FROM galaxysurveysupport gss WHERE gss.surveychoice_ID = sc.surveyChoice_ID) AS support
                               FROM surveychoice sc WHERE sc.survey_ID = ".(int)$surveyId." ORDER BY support DESC, sc.nbPoint DESC, sc.surveyChoice_ID");
  $out = [];
  while ($r && ($row = mysqli_fetch_assoc($r))) { $out[] = ['id' => (int)$row['surveyChoice_ID'], 'title' => $row['Title']]; }
  return $out;
}

// Lists shared with the guild that this member did not look at yet (own lists never count). 0 when the seen table is missing.
function rankListSeenReady($connect) {
  static $ready = null;
  if ($ready === null) { $r = mysqli_query($connect, "SHOW TABLES LIKE 'granklistseen'"); $ready = ($r && mysqli_num_rows($r) > 0); }
  return $ready;
}
function rankListUnseenCount($connect, $managerId) {
  if (!rankListReady($connect) || !rankListSeenReady($connect)) { return 0; }
  $managerId = (int)$managerId;
  $r = mysqli_query($connect, "SELECT COUNT(*) AS n FROM granklist l INNER JOIN guildjctmanager gjm ON gjm.guild_ID = l.guild_ID AND gjm.spiritmanager_ID = $managerId
                               WHERE l.DateShared IS NOT NULL AND l.spiritmanager_ID <> $managerId
                               AND NOT EXISTS (SELECT 1 FROM granklistseen x WHERE x.granklist_ID = l.granklist_ID AND x.spiritmanager_ID = $managerId)");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return $row ? (int)$row['n'] : 0;
}

function rankListGet($connect, $listId, $managerId = 0) {
  $r = mysqli_query($connect, "SELECT l.*, s.Title AS surveyTitle FROM granklist l LEFT JOIN survey s ON s.survey_ID = l.survey_ID
                               WHERE l.granklist_ID = ".(int)$listId.($managerId > 0 ? " AND l.spiritmanager_ID = ".(int)$managerId : ''));
  return $r ? mysqli_fetch_assoc($r) : null;
}

function rankListItems($connect, $listId) {
  $r = mysqli_query($connect, "SELECT granklistitem_ID, title, locked, surveychoice_ID FROM granklistitem WHERE granklist_ID = ".(int)$listId." ORDER BY pos, granklistitem_ID");
  $out = [];
  while ($r && ($row = mysqli_fetch_assoc($r))) { $out[] = ['id' => (int)$row['granklistitem_ID'], 'title' => $row['title'], 'locked' => (int)$row['locked'] === 1, 'custom' => (int)$row['surveychoice_ID'] === 0]; }
  return $out;
}

// What the page needs to draw the list builder
function rankListState($connect, $list) {
  $items = rankListItems($connect, $list['granklist_ID']);
  $locked = 0; foreach ($items as $it) { if ($it['locked']) { $locked++; } }
  return ['id' => (int)$list['granklist_ID'], 'size' => (int)$list['size'], 'survey' => $list['surveyTitle'], 'featured' => (int)$list['featured'] === 1,
          'items' => $items, 'locked' => $locked, 'canAdd' => count($items) < RANKLIST_MAX_ITEMS, 'tokens' => getTokenQty($connect, (int)$list['spiritmanager_ID'], TOKEN_SURVEY)];
}

// Writes the order: the locked items first (in the order given), then the others
function rankListSave($connect, $listId, $lockedIds, $freeIds) {
  $pos = 0;
  foreach ($lockedIds as $id) { $pos++; mysqli_query($connect, "UPDATE granklistitem SET pos = $pos, locked = 1 WHERE granklistitem_ID = ".(int)$id." AND granklist_ID = ".(int)$listId); }
  foreach ($freeIds as $id) { $pos++; mysqli_query($connect, "UPDATE granklistitem SET pos = $pos, locked = 0 WHERE granklistitem_ID = ".(int)$id." AND granklist_ID = ".(int)$listId); }
}

// Ranking skill experience (addSkillExp of functions.php gives 1 only)
function rankListAddExp($connect, $managerId, $amount) {
  $managerId = (int)$managerId; $amount = (int)$amount;
  mysqli_query($connect, "UPDATE gskilljctmanager SET nbExp = nbExp + $amount WHERE galaxyskill_ID = ".RANKLIST_SKILL_ID." AND spiritmanager_ID = $managerId");
  if (mysqli_affected_rows($connect) < 1) {
    $r = mysqli_query($connect, "SELECT 1 FROM gskilljctmanager WHERE galaxyskill_ID = ".RANKLIST_SKILL_ID." AND spiritmanager_ID = $managerId");
    if (!$r || mysqli_num_rows($r) < 1) { mysqli_query($connect, "INSERT INTO gskilljctmanager (galaxyskill_ID, spiritmanager_ID, NbExp) VALUES (".RANKLIST_SKILL_ID.", $managerId, $amount)"); }
  }
  $r = mysqli_query($connect, "SELECT nbExp FROM gskilljctmanager WHERE galaxyskill_ID = ".RANKLIST_SKILL_ID." AND spiritmanager_ID = $managerId");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return (int)($row['nbExp'] ?? $amount);
}

// +1 per choice, x2 on the featured survey, +10% for a top 10 (rounded up)
function rankListExp($size, $featured) {
  $base = (int)$size * ($featured ? 2 : 1);
  return $size >= 10 ? (int)ceil($base * 1.1) : $base;
}

function rankListCredits($connect, $managerId) {
  $r = mysqli_query($connect, "SELECT nbCredit FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return (int)($row['nbCredit'] ?? 0);
}

function rankListGuildId($connect, $managerId) {
  $r = mysqli_query($connect, "SELECT guild_ID FROM guildjctmanager WHERE spiritmanager_ID = ".(int)$managerId." LIMIT 1");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return (int)($row['guild_ID'] ?? 0);
}

// Hours left before the player can share a list again, 0 when they can
function rankListShareWait($connect, $managerId) {
  $r = mysqli_query($connect, "SELECT TIMESTAMPDIFF(MINUTE, MAX(DateShared), NOW()) AS mins FROM granklist WHERE spiritmanager_ID = ".(int)$managerId." AND DateShared IS NOT NULL");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  if (!$row || $row['mins'] === null) { return 0; }
  $left = RANKLIST_SHARE_HOURS * 60 - (int)$row['mins'];
  return $left > 0 ? $left : 0;
}

function rankListWaitText($minutes) {
  return $minutes >= 60 ? ceil($minutes / 60).' h' : max(1, (int)$minutes).' min';
}

function rankListVotes($connect, $listId, $managerId) {
  $r = mysqli_query($connect, "SELECT COALESCE(SUM(vote = 1), 0) AS up, COALESCE(SUM(vote = -1), 0) AS down,
                                      COALESCE(MAX(CASE WHEN spiritmanager_ID = ".(int)$managerId." THEN vote END), 0) AS mine
                               FROM granklistvote WHERE granklist_ID = ".(int)$listId);
  $row = $r ? mysqli_fetch_assoc($r) : ['up' => 0, 'down' => 0, 'mine' => 0];
  return ['up' => (int)$row['up'], 'down' => (int)$row['down'], 'mine' => (int)$row['mine']];
}

function rankListHandle($connect) {
  $action = $_POST['rankListAction'] ?? '';
  if ($action === '') { return; }
  rankListVoteHandle($connect);   // voting is on the lists of other players
  header('Content-Type: application/json');
  $fail = function($msg) { echo json_encode(['ok' => false, 'error' => $msg]); exit; };
  $managerId = (int)($_SESSION['ManagerId'] ?? 0);
  if ($managerId <= 0) { $fail('Log in first.'); }
  if (!rankListReady($connect)) { $fail('Ranking lists are not set up yet.'); }
  $out = ['ok' => true];

  if ($action === 'create') {
    $surveyId = (int)($_POST['survey'] ?? 0); $size = (int)($_POST['size'] ?? 0);
    if (!isset(RANKLIST_COSTS[$size])) { $fail('Pick a top 3, top 5 or top 10 list.'); }
    $surveys = rankListSurveys($connect, $managerId);
    if (!isset($surveys[$surveyId])) { $fail('Pick one of your ranking surveys.'); }
    $r = mysqli_query($connect, "SELECT COUNT(*) AS n FROM granklist WHERE spiritmanager_ID = $managerId");
    $row = $r ? mysqli_fetch_assoc($r) : null;
    if ((int)($row['n'] ?? 0) >= RANKLIST_MAX) { $fail('You can have '.RANKLIST_MAX.' lists at most.'); }
    $cost = RANKLIST_COSTS[$size];
    mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit - $cost, DateUpdated = NOW() WHERE SpiritManager_ID = $managerId AND nbCredit >= $cost");
    if (mysqli_affected_rows($connect) < 1) { $fail('You need '.$cost.' credits.'); }
    $featured = $surveys[$surveyId]['featured'] ? 1 : 0;
    mysqli_query($connect, "INSERT INTO granklist (spiritmanager_ID, survey_ID, size, featured, cost) VALUES ($managerId, $surveyId, $size, $featured, $cost)");
    $listId = (int)mysqli_insert_id($connect);
    $pos = 0;
    foreach (rankListPool($connect, $surveyId) as $c) {
      $pos++;
      mysqli_query($connect, "INSERT INTO granklistitem (granklist_ID, surveychoice_ID, title, pos) VALUES ($listId, ".(int)$c['id'].", '".mysqli_real_escape_string($connect, $c['title'])."', $pos)");
    }
    $out['list'] = rankListState($connect, rankListGet($connect, $listId));
    $out['credits'] = rankListCredits($connect, $managerId);
    $out['cost'] = $cost;
    echo json_encode($out); exit;
  }

  $list = rankListGet($connect, (int)($_POST['list'] ?? 0), $managerId);
  if (!$list) { $fail('List not found.'); }
  $listId = (int)$list['granklist_ID'];

  // Building a list (status 0)
  if (in_array($action, ['open', 'move', 'lock', 'unlock', 'add', 'finish', 'discard'], true)) {
    if ((int)$list['status'] !== 0) { $fail('This list is already complete.'); }
    $items = rankListItems($connect, $listId);
    $lockedIds = []; $freeIds = [];
    foreach ($items as $it) { if ($it['locked']) { $lockedIds[] = $it['id']; } else { $freeIds[] = $it['id']; } }

    if ($action === 'move') {
      $order = array_map('intval', (array)($_POST['order'] ?? []));
      $a = $freeIds; $b = $order; sort($a); sort($b);
      if ($a !== $b) { $fail('The list changed, try again.'); }
      rankListSave($connect, $listId, $lockedIds, $order);
    } else if ($action === 'lock') {
      $id = (int)($_POST['item'] ?? 0);
      if (!in_array($id, $freeIds, true)) { $fail('This choice is already locked.'); }
      if (count($lockedIds) >= (int)$list['size']) { $fail('Your list is full.'); }
      rankListSave($connect, $listId, array_merge($lockedIds, [$id]), array_values(array_diff($freeIds, [$id])));
    } else if ($action === 'unlock') {
      $id = (int)($_POST['item'] ?? 0);
      if (!in_array($id, $lockedIds, true)) { $fail('This choice is not locked.'); }
      rankListSave($connect, $listId, array_values(array_diff($lockedIds, [$id])), array_merge([$id], $freeIds));
    } else if ($action === 'add') {
      $title = trim(preg_replace('/[\x00-\x1F\x7F\s]+/u', ' ', (string)($_POST['title'] ?? '')));
      if ($title === '') { $fail('Type the name of the choice.'); }
      if (mb_strlen($title) > RANKLIST_TITLE_MAX) { $fail('Keep the name under '.RANKLIST_TITLE_MAX.' characters.'); }
      if (count($items) >= RANKLIST_MAX_ITEMS) { $fail('This list has enough choices.'); }
      foreach ($items as $it) { if (mb_strtolower($it['title']) === mb_strtolower($title)) { $fail('This choice is already in the list.'); } }
      if (!spendToken($connect, $managerId, TOKEN_SURVEY)) { $fail('You need a Survey token.'); }
      mysqli_query($connect, "INSERT INTO granklistitem (granklist_ID, surveychoice_ID, title, pos) VALUES ($listId, 0, '".mysqli_real_escape_string($connect, $title)."', ".(count($items) + 1).")");
      $freeIds[] = (int)mysqli_insert_id($connect);
      rankListSave($connect, $listId, $lockedIds, $freeIds);
    } else if ($action === 'discard') {
      mysqli_query($connect, "DELETE FROM granklistitem WHERE granklist_ID = $listId");
      mysqli_query($connect, "DELETE FROM granklist WHERE granklist_ID = $listId AND status = 0");
      echo json_encode($out); exit;
    } else if ($action === 'finish') {
      $size = (int)$list['size'];
      if (count($lockedIds) !== $size) { $fail('Lock in '.$size.' choices to finish your list.'); }
      mysqli_query($connect, "UPDATE granklist SET status = 1 WHERE granklist_ID = $listId AND status = 0");
      if (mysqli_affected_rows($connect) < 1) { $fail('This list is already complete.'); }
      mysqli_query($connect, "DELETE FROM granklistitem WHERE granklist_ID = $listId AND locked = 0");
      $featured = (int)$list['featured'] === 1;
      $exp = rankListExp($size, $featured);
      $before = 0;
      $r = mysqli_query($connect, "SELECT nbExp FROM gskilljctmanager WHERE galaxyskill_ID = ".RANKLIST_SKILL_ID." AND spiritmanager_ID = $managerId");
      $row = $r ? mysqli_fetch_assoc($r) : null; if ($row) { $before = (int)$row['nbExp']; }
      $after = rankListAddExp($connect, $managerId, $exp);
      mysqli_query($connect, "UPDATE granklist SET expGained = $exp, DateCompleted = NOW() WHERE granklist_ID = $listId");
      $stats = [['Ranking Exp', $before.' <span class="urArrow sm">&rarr;</span> '.$after], ['Choices', $size.' &times; +1']];
      if ($featured) { $stats[] = ['Featured survey', '&times;2']; }
      if ($size >= 10) { $stats[] = ['Top 10 bonus', '+10%']; }
      $out['result'] = upgradeResultWindow('rlResult', 'List complete', 'Top '.$size, $list['surveyTitle'], '', 0, 0, 0, 'tier', '+'.$exp.' Ranking Exp', $stats,
                                           '<a href="javascript:;" class="button1 small" id="rlResultOk">Confirm</a>');
      echo json_encode($out); exit;
    }
    $out['list'] = rankListState($connect, rankListGet($connect, $listId));
    echo json_encode($out); exit;
  }

  // A complete list (status 1)
  if ((int)$list['status'] !== 1) { $fail('Finish the list first.'); }

  if ($action === 'review') {
    if ((int)$list['reviewStatus'] !== 0) { $fail('This list was already sent.'); }
    mysqli_query($connect, "UPDATE granklist SET reviewStatus = 1, DateSubmitted = NOW() WHERE granklist_ID = $listId AND reviewStatus = 0");
    echo json_encode($out); exit;
  }

  if ($action === 'sell') {
    if ((int)$list['reviewStatus'] !== 2) { $fail('Only a reviewed list can be sold.'); }
    $price = rankListPrice($list);
    mysqli_query($connect, "UPDATE granklist SET DateSold = NOW(), soldFor = $price WHERE granklist_ID = $listId AND DateSold IS NULL AND reviewStatus = 2");
    if (mysqli_affected_rows($connect) < 1) { $fail('You already sold a copy of this list.'); }
    mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $price, DateUpdated = NOW() WHERE SpiritManager_ID = $managerId");
    $creditsNow = rankListCredits($connect, $managerId);
    $out['price'] = $price; $out['credits'] = $creditsNow;
    $out['result'] = upgradeResultWindow('rlSellResult', 'List sold', 'Top '.(int)$list['size'], $list['surveyTitle'], '', 0, 0, 0, 'tier', '+'.number_format($price).' credits',
                       [['Score', (int)$list['score'].' / 5'], ['Credits', number_format($creditsNow - $price).' <span class="urArrow sm">&rarr;</span> '.number_format($creditsNow)]],
                       '<a href="javascript:;" class="button1 small" id="rlSellOk">Confirm</a>');
    echo json_encode($out); exit;
  }

  if ($action === 'share') {
    $guildId = rankListGuildId($connect, $managerId);
    if ($guildId <= 0) { $fail('Join a guild to share a list.'); }
    if ($list['DateShared'] !== null) { $fail('This list was already shared.'); }
    $wait = rankListShareWait($connect, $managerId);
    if ($wait > 0) { $fail('You can share another list in '.rankListWaitText($wait).'.'); }
    mysqli_query($connect, "UPDATE granklist SET DateShared = NOW(), guild_ID = $guildId WHERE granklist_ID = $listId AND DateShared IS NULL");
    echo json_encode($out); exit;
  }

  $fail('Unknown action.');
}

function rankListVoteHandle($connect) {
  if (($_POST['rankListAction'] ?? '') !== 'vote') { return; }
  header('Content-Type: application/json');
  $fail = function($msg) { echo json_encode(['ok' => false, 'error' => $msg]); exit; };
  $managerId = (int)($_SESSION['ManagerId'] ?? 0);
  if ($managerId <= 0) { $fail('Log in first.'); }
  if (!rankListReady($connect)) { $fail('Ranking lists are not set up yet.'); }
  $listId = (int)($_POST['list'] ?? 0); $vote = (int)($_POST['vote'] ?? 0);
  if ($vote !== 1 && $vote !== -1) { $fail('Pick Agree or Disagree.'); }
  $list = rankListGet($connect, $listId);
  $guildId = rankListGuildId($connect, $managerId);
  if (!$list || $list['DateShared'] === null || $guildId <= 0 || (int)$list['guild_ID'] !== $guildId) { $fail('You can only vote on a list shared with your guild.'); }
  if ((int)$list['spiritmanager_ID'] === $managerId) { $fail('You cannot vote on your own list.'); }
  mysqli_query($connect, "INSERT IGNORE INTO granklistvote (granklist_ID, spiritmanager_ID, vote) VALUES ($listId, $managerId, $vote)");
  if (mysqli_affected_rows($connect) < 1) { $fail('You already voted on this list.'); }
  echo json_encode(['ok' => true, 'votes' => rankListVotes($connect, $listId, $managerId)]); exit;
}

// What the Data Broker pays for a copy of a reviewed list: the better its score, the more it is worth
function rankListPrice($list) {
  return (int)$list['size'] * (int)$list['score'] * RANKLIST_SELL_PER_POINT;
}

// The reviewed lists of the player the Data Broker can still buy a copy of (plaza, module/plazaScene.php)
function rankListSellable($connect, $managerId) {
  if (!rankListReady($connect)) { return []; }
  $out = [];
  $r = mysqli_query($connect, "SELECT l.*, s.Title AS surveyTitle FROM granklist l LEFT JOIN survey s ON s.survey_ID = l.survey_ID
                               WHERE l.spiritmanager_ID = ".(int)$managerId." AND l.status = 1 AND l.reviewStatus = 2 AND l.DateSold IS NULL ORDER BY l.score DESC, l.granklist_ID DESC");
  while ($r && ($row = mysqli_fetch_assoc($r))) { $row['price'] = rankListPrice($row); $out[] = $row; }
  return $out;
}

function rankListStars($score) {
  $score = max(0, min(5, (int)$score));
  return '<span class="rlStars" title="Score '.$score.' / 5">'.str_repeat('&#9733;', $score).'<i>'.str_repeat('&#9733;', 5 - $score).'</i></span>';
}

const RANKLIST_THUMB_UP = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 11v9H4v-9h3zm2 9V11l4-7a2 2 0 0 1 2 2v3h4.4a1.6 1.6 0 0 1 1.6 1.9l-1.3 7A2 2 0 0 1 17.7 20H9z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>';
const RANKLIST_THUMB_DOWN = '<svg viewBox="0 0 24 24" aria-hidden="true" style="transform: rotate(180deg)"><path d="M7 11v9H4v-9h3zm2 9V11l4-7a2 2 0 0 1 2 2v3h4.4a1.6 1.6 0 0 1 1.6 1.9l-1.3 7A2 2 0 0 1 17.7 20H9z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>';

// The profile panel: the Create button with its form, the list builder, the lists of the player
function rankListProfileHtml($connect, $managerId) {
  if (!rankListReady($connect)) { return ''; }
  $h = function($s) { return htmlspecialchars((string)$s, ENT_QUOTES); };
  $managerId = (int)$managerId;
  $surveys = rankListSurveys($connect, $managerId);
  $lists = [];
  $r = mysqli_query($connect, "SELECT l.*, s.Title AS surveyTitle FROM granklist l LEFT JOIN survey s ON s.survey_ID = l.survey_ID WHERE l.spiritmanager_ID = $managerId ORDER BY l.granklist_ID DESC");
  while ($r && ($row = mysqli_fetch_assoc($r))) { $lists[] = $row; }
  $full = count($lists) >= RANKLIST_MAX;
  $inGuild = rankListGuildId($connect, $managerId) > 0;
  $wait = rankListShareWait($connect, $managerId);

  $html = '<div class="consolePanel profilePanel rlPanel" id="rlPanel"><h2>Ranking lists</h2>'
        . '<p class="taskDescr rlIntro">Rank the best of a survey. Lock in your choices, then share the list with your guild.</p>'
        . '<button type="button" class="button1 rlCreateBtn'.($full ? ' disabled' : '').'" id="rlCreateBtn"'.($full ? ' disabled title="You can have '.RANKLIST_MAX.' lists at most"' : '').'>Create a Ranking List</button>';

  // 1. the form (slides open under the button)
  $html .= '<form class="rlForm" id="rlForm" style="display: none;" autocomplete="off"><div class="rlField"><label>Ranking survey</label>'
         . '<div class="charPick rlPick" id="rlPick"><input type="hidden" name="survey" id="rlSurvey" value="'.(int)reset($surveys)['id'].'">';
  $first = reset($surveys);
  $html .= '<button type="button" class="charPickBtn" id="rlPickBtn" aria-haspopup="listbox" aria-expanded="false"><span class="charPickName">'.$h($first['title']).'</span>'
         . ($first['featured'] ? '<span class="rlTag">2x exp</span>' : '').'<span class="charPickArrow" aria-hidden="true"></span></button>'
         . '<div class="charPickList" id="rlPickList" role="listbox" hidden>';
  foreach ($surveys as $i => $s) {
    $html .= '<div class="charPickItem'.($s['id'] === $first['id'] ? ' selected' : '').'" role="option" data-id="'.(int)$s['id'].'" data-featured="'.($s['featured'] ? 1 : 0).'" aria-selected="'.($s['id'] === $first['id'] ? 'true' : 'false').'">'
           . '<span class="charPickName">'.$h($s['title']).'</span>'.($s['featured'] ? '<span class="rlTag">2x exp</span>' : '').'</div>';
  }
  $html .= '</div></div></div><div class="rlField"><label>List size</label><div class="rlSizes" role="radiogroup">';
  foreach (RANKLIST_COSTS as $size => $cost) {
    $html .= '<label class="rlSize"><input type="radio" name="size" value="'.$size.'"'.($size === 3 ? ' checked' : '').'><span><b>Top '.$size.'</b><i>'.$cost.' credits</i></span></label>';
  }
  $html .= '</div></div><div class="rlMsg" id="rlFormMsg" role="alert"></div><button type="submit" class="button1" id="rlStart">Start the list</button></form>';

  // 2. the builder (filled by js/rankLists.js)
  $html .= '<div class="rlBuild" id="rlBuild" style="display: none;"></div>';

  // 3. the lists
  $drafts = []; $done = [];
  foreach ($lists as $l) { if ((int)$l['status'] === 0) { $drafts[] = $l; } else { $done[] = $l; } }
  foreach ($drafts as $l) {
    $items = rankListItems($connect, $l['granklist_ID']); $locked = 0; foreach ($items as $it) { if ($it['locked']) { $locked++; } }
    $html .= '<div class="rlDraft" data-list="'.(int)$l['granklist_ID'].'"><span class="rlName"><b>Top '.(int)$l['size'].'</b> <span>'.$h($l['surveyTitle']).'</span></span><span class="rlProgress">'.$locked.' / '.(int)$l['size'].' locked</span>'
           . '<button type="button" class="button1 small rlOpen" data-list="'.(int)$l['granklist_ID'].'">Continue</button></div>';
  }
  if ($done) {
    $html .= '<div class="rlLists">';
    foreach ($done as $l) {
      $id = (int)$l['granklist_ID']; $items = rankListItems($connect, $id);
      if ((int)$l['reviewStatus'] === 2) { $status = 'Reviewed '.rankListStars($l['score']); }
      else if ((int)$l['reviewStatus'] === 1) { $status = '+'.(int)$l['expGained'].' Ranking Exp'; }
      else { $status = '+'.(int)$l['expGained'].' Ranking Exp'; }
      $html .= '<div class="rlCard" data-list="'.$id.'"><button type="button" class="rlCardHead" aria-expanded="false" aria-controls="rlBody'.$id.'">'
             . '<span class="rlHeadText"><span class="rlName"><b>Top '.(int)$l['size'].'</b> <span>'.$h($l['surveyTitle']).'</span></span><span class="rlStatus">'.$status.'</span></span>'
             . ((int)$l['featured'] === 1 ? '<span class="rlTag">Featured</span>' : '').'<span class="rlChevron" aria-hidden="true"></span></button>'
             . '<div class="rlCardBody" id="rlBody'.$id.'" style="display: none;"><ol class="rlItems">';
      foreach ($items as $it) { $html .= '<li><span class="rlItemName">'.$h($it['title']).'</span></li>'; }
      $html .= '</ol><div class="rlCardFoot"><span class="rlStatus">';
      if ($l['DateSold'] !== null) { $html .= 'Copy sold: +'.number_format((int)$l['soldFor']).' credits'; }
      else if ((int)$l['reviewStatus'] === 2) { $html .= 'Worth '.number_format(rankListPrice($l)).' credits to the Data Broker'; }
      $html .= '</span><span class="rlBtns">';
      if ((int)$l['reviewStatus'] === 0) { $html .= '<button type="button" class="button1 small rlReview" data-list="'.$id.'">Submit for review</button>'; }
      else if ((int)$l['reviewStatus'] === 1) { $html .= '<span class="rlShared">Waiting for science review</span>'; }
      if ($l['DateShared'] !== null) { $html .= '<span class="rlShared">Shared with your guild</span>'; }
      else {
        $why = !$inGuild ? 'Join a guild to share a list' : ($wait > 0 ? 'You can share another list in '.rankListWaitText($wait) : '');
        // a blocked button stays clickable (aria-disabled) so that hover / tap can show why, in a tooltip inside the button
        $html .= '<button type="button" class="button1 small rlShare'.($why !== '' ? ' disabled' : '').'" data-list="'.$id.'"'.($why !== '' ? ' aria-disabled="true"' : '').'>Share with guild'
               . ($why !== '' ? '<span class="tipBubble" role="tooltip">'.$h($why).'</span>' : '').'</button>';
      }
      $html .= '</span></div>'.('').'</div></div>';
    }
    $html .= '</div>';
  }
  if (!$lists) { $html .= '<p class="taskDescr rlEmpty">No list yet. Your finished lists appear here.</p>'; }
  $html .= '</div>';
  return $html;
}

// The guild panel: the lists shared with the guild, newest first, with the Agree / Disagree votes
function rankListGuildHtml($connect, $guildId, $managerId) {
  if (!rankListReady($connect)) { return ''; }
  $h = function($s) { return htmlspecialchars((string)$s, ENT_QUOTES); };
  $guildId = (int)$guildId; $managerId = (int)$managerId;
  $r = mysqli_query($connect, "SELECT l.*, s.Title AS surveyTitle, sm.ManagerName, sm.galaxycard_ID
                               FROM granklist l LEFT JOIN survey s ON s.survey_ID = l.survey_ID LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = l.spiritmanager_ID
                               WHERE l.guild_ID = $guildId AND l.DateShared IS NOT NULL ORDER BY l.DateShared DESC LIMIT 10");
  $html = '<div class="consolePanel compactPanel rlGuildPanel"><h2>Shared ranking lists</h2><div class="cList">';
  $n = 0; $seenIds = [];
  $seenOk = rankListSeenReady($connect);
  while ($r && ($l = mysqli_fetch_assoc($r))) {
    $n++; $id = (int)$l['granklist_ID']; $own = (int)$l['spiritmanager_ID'] === $managerId;
    $isNew = false;
    if ($seenOk && !$own) {
      $rs = mysqli_query($connect, "SELECT 1 FROM granklistseen WHERE granklist_ID = $id AND spiritmanager_ID = $managerId");
      $isNew = !($rs && mysqli_num_rows($rs) > 0);
      if ($isNew) { $seenIds[] = $id; }
    }
    $v = rankListVotes($connect, $id, $managerId);
    $html .= '<div class="rlShareRow" data-list="'.$id.'"><div class="cRow cLog cLogAct">'
           . ((int)$l['galaxycard_ID'] > 0 ? '<div class="cardItem cardAvatar mini" style="background-image: url(DATA/CARD/'.(int)$l['galaxycard_ID'].'_tn.jpg);"></div>' : '<div class="cardItem cardAvatar mini cardAvatarDefault" style="background:#000;"></div>')
           . '<span class="cMain rlShareMain" role="button" tabindex="0" aria-expanded="false"><b>'.$h($l['ManagerName']).'</b>'.($isNew ? '<span class="rlNewDot" title="New list"></span>' : '').'<span class="cSub">shared a Top '.(int)$l['size'].': '.$h($l['surveyTitle']).'</span></span>'
           . '<span class="rlVotes">'
           . '<button type="button" class="rlVote rlUp'.($v['mine'] === 1 ? ' mine' : '').'" data-vote="1"'.($own || $v['mine'] !== 0 ? ' disabled' : '').' title="Agree" aria-label="Agree">'.RANKLIST_THUMB_UP.'<b>'.$v['up'].'</b></button>'
           . '<button type="button" class="rlVote rlDown'.($v['mine'] === -1 ? ' mine' : '').'" data-vote="-1"'.($own || $v['mine'] !== 0 ? ' disabled' : '').' title="Disagree" aria-label="Disagree">'.RANKLIST_THUMB_DOWN.'<b>'.$v['down'].'</b></button></span>'
           . '<span class="cDate" title="'.$h(date('Y-m-d - H:i', strtotime($l['DateShared']))).'">'.timeAgo($l['DateShared']).'</span></div>'
           . '<ol class="rlItems rlShareItems" hidden>';
    foreach (rankListItems($connect, $id) as $it) { $html .= '<li><span class="rlItemName">'.$h($it['title']).'</span></li>'; }
    $html .= '</ol></div>';
  }
  if (!$n) { $html .= '<div class="cRow"><span class="cMain"><span class="cSub">No list shared yet. Share one of yours from your profile.</span></span></div>'; }
  foreach ($seenIds as $sid) { mysqli_query($connect, "INSERT IGNORE INTO granklistseen (granklist_ID, spiritmanager_ID) VALUES ($sid, $managerId)"); }
  return $html.'</div></div>';
}

// Admin: the lists, filtered by review state; the super admin scores the ones sent to the science archives
function rankListAdminHtml($connect) {
  $h = function($s) { return htmlspecialchars((string)$s, ENT_QUOTES); };
  $html = '<div class="consolePanel adminPanel"><h2>Ranking lists</h2>';
  if (!rankListReady($connect)) { return $html.'<p class="taskDescr">Ranking lists are not set up yet: run sql/rank_lists.sql on the database.</p></div>'; }
  $st = (string)($_GET['st'] ?? '');
  $filters = ['' => 'All complete lists', 'waiting' => 'Waiting for science review', 'reviewed' => 'Reviewed', 'notsent' => 'Not sent'];
  $where = ['l.status = 1'];
  if ($st === 'waiting') { $where[] = 'l.reviewStatus = 1'; } else if ($st === 'reviewed') { $where[] = 'l.reviewStatus = 2'; } else if ($st === 'notsent') { $where[] = 'l.reviewStatus = 0'; } else { $st = ''; }
  $html .= '<form method="get" action="" class="adminForm admBar"><input type="hidden" name="e" value="ranklists"><label class="admField"><span>Show</span><select name="st" onchange="this.form.submit()">';
  foreach ($filters as $k => $label) { $html .= '<option value="'.$k.'"'.($k === $st ? ' selected' : '').'>'.$h($label).'</option>'; }
  $html .= '</select></label></form>';
  $res = mysqli_query($connect, "SELECT l.*, s.Title AS surveyTitle, sm.ManagerName FROM granklist l LEFT JOIN survey s ON s.survey_ID = l.survey_ID
                                 LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = l.spiritmanager_ID WHERE ".implode(' AND ', $where)."
                                 ORDER BY (l.reviewStatus = 1) DESC, l.DateSubmitted DESC, l.granklist_ID DESC LIMIT 100");
  $n = 0; $html .= '<div class="cList rlAdmList">';
  while ($res && ($l = mysqli_fetch_assoc($res))) {
    $n++; $id = (int)$l['granklist_ID'];
    $items = array_map(function($it) { return $it['title']; }, rankListItems($connect, $id));
    $state = (int)$l['reviewStatus'] === 1 ? 'Waiting for review' : ((int)$l['reviewStatus'] === 2 ? 'Reviewed' : 'Not sent');
    $html .= '<div class="rlAdmItem"><div class="cRow rlAdmRow"><span class="cMain"><b>Top '.(int)$l['size'].'</b><span class="cSub">'.$h($l['surveyTitle']).' &middot; '.$h($l['ManagerName']).'</span></span>'
           . '<span class="rlAdmMeta">'.((int)$l['featured'] === 1 ? '<span class="rlTag">Featured</span>' : '')
           . '<span class="cDate rlAdmState'.((int)$l['reviewStatus'] === 1 ? ' waiting' : '').'">'.$h($state).((int)$l['reviewStatus'] === 2 ? ' '.rankListStars($l['score']) : '').($l['DateShared'] !== null ? ' &middot; Shared' : '').'</span></span>'
           . '<span class="cAct"><a href="javascript:;" class="button1 small btIcon rlAdmToggle" aria-expanded="false" aria-label="Show the list">+</a></span></div>'
           . '<div class="rlAdmDetail" style="display: none;"><ol class="rlItems rlAdminItems">';
    foreach ($items as $t) { $html .= '<li><span class="rlItemName">'.$h($t).'</span></li>'; }
    $html .= '</ol>';
    if ((int)$l['reviewStatus'] >= 1 && isSuperAdmin()) {
      $html .= '<form method="post" action="" class="rlScoreForm"><input type="hidden" name="adminAction" value="ranklistScore"><input type="hidden" name="csrf" value="'.adminCsrf().'">'
             . '<input type="hidden" name="e" value="ranklists"><input type="hidden" name="st" value="'.$h($st).'"><input type="hidden" name="listId" value="'.$id.'">'
             . '<label class="admField"><span>Score</span><select name="score">';
      for ($i = 1; $i <= 5; $i++) { $html .= '<option value="'.$i.'"'.((int)$l['score'] === $i ? ' selected' : '').'>'.$i.'</option>'; }
      $html .= '</select></label><button type="submit" class="button1 small">Save</button></form>';
    }
    $html .= '</div></div>';
  }
  $html .= '</div>';
  if (!$n) { $html .= '<p class="taskDescr">No list here yet.</p>'; }
  $html .= '<script>$(function(){ $(".rlAdmToggle").on("click", function(){ var $b = $(this), open = !$b.hasClass("slideOpen"); $b.toggleClass("slideOpen", open).attr("aria-expanded", open).closest(".rlAdmItem").find(".rlAdmDetail").stop(true, true).slideToggle(180); }); });</script>';
  return $html.'</div>';
}

// The super admin gives a list a score of 1 to 5 (it then counts as reviewed)
function rankListScore($connect, $listId, $score) {
  if (!isSuperAdmin()) { return 'Only the super admin can score a list.'; }
  $score = (int)$score;
  if ($score < 1 || $score > 5) { return 'The score is 1 to 5.'; }
  mysqli_query($connect, "UPDATE granklist SET score = $score, reviewStatus = 2 WHERE granklist_ID = ".(int)$listId." AND status = 1 AND reviewStatus >= 1");
  return mysqli_affected_rows($connect) > 0 ? 'List scored '.$score.' / 5.' : 'The list was not changed.';
}
