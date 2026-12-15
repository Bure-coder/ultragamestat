<?php
/* UnderStation, Floor 0: the tutorial floor of the story chapter "The UnderStation" (sql/understation_story.sql).
   A 3x3 grid. The player walks the middle column (the corridor: row 0 is the top, with the elevator, row 2 the entrance) one room per move,
   and can scan the rooms right next to the corridor room they stand in (the left and right column). No enemies.
   A scan takes 3 seconds on the page (ring animation), then the server rolls what the room held and saves it: the first scan always gives an
   UnderStation Intel shard, after that 25% intel, 25% empty, 50% junk sold on the spot for a few credits. The elevator opens with at least
   HERO_BATTLE_MIN_HEROES characters, and going through it finishes the chapter. The popup is module/underStoryPopup.php, drawn by js/underStory.js. */
const UNDERSTORY_AREA = 6;          // galaxystorychoice.stationArea = 6: the choice opens the Floor 0 popup instead of picking an answer
const UNDERSTORY_START_ROW = 2;
const UNDERSTORY_INTEL_TITLE = 'UnderStation Intel';
const UNDERSTORY_JUNK = ['Bent coupling', 'Cracked data chip', 'Rusty gear', 'Frayed cable', 'Dented canister', 'Scorched relay'];

function underStoryReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $r = mysqli_query($connect, "SHOW TABLES LIKE 'gunderstory'");
    $ready = ($r && mysqli_num_rows($r) > 0);
  }
  return $ready;
}

// The quest chapter the player can play now when it has the Floor 0 choice, else 0
function underStoryChapter($connect, $managerId) {
  $cat = questChapterLive($connect, (int)$managerId);
  if ($cat <= 0) { return 0; }
  $r = mysqli_query($connect, "SELECT COUNT(*) AS n FROM galaxystorychoice gsc INNER JOIN galaxystory gs ON gs.galaxystory_ID = gsc.galaxystory_ID
                               WHERE gsc.Active = 1 AND gs.Active = 1 AND gs.galaxystoryCat_ID = ".(int)$cat." AND gsc.stationArea = ".UNDERSTORY_AREA);
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return ((int)($row['n'] ?? 0) > 0) ? $cat : 0;
}

function underStoryLoad($connect, $managerId) {
  $managerId = (int)$managerId;
  mysqli_query($connect, "INSERT IGNORE INTO gunderstory (spiritmanager_ID, posRow, scans) VALUES ($managerId, ".UNDERSTORY_START_ROW.", '{}')");
  $r = mysqli_query($connect, "SELECT posRow, scans FROM gunderstory WHERE spiritmanager_ID = $managerId");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  $scans = json_decode((string)($row['scans'] ?? '{}'), true);
  return ['row' => (int)($row['posRow'] ?? UNDERSTORY_START_ROW), 'scans' => is_array($scans) ? $scans : []];
}

function underStorySave($connect, $managerId, $floor) {
  mysqli_query($connect, "UPDATE gunderstory SET posRow = ".(int)$floor['row'].", scans = '".mysqli_real_escape_string($connect, json_encode((object)$floor['scans']))."',
                          DateEdit = now() WHERE spiritmanager_ID = ".(int)$managerId);
}

function underStoryState($connect, $managerId) {
  $floor = underStoryLoad($connect, $managerId);
  $heroes = count(heroPlayerHeroes($connect, $managerId));
  $r = mysqli_query($connect, "SELECT nbCredit FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return ['credits' => (int)($row['nbCredit'] ?? 0), 'row' => $floor['row'], 'scans' => (object)$floor['scans'], 'heroes' => $heroes, 'need' => HERO_BATTLE_MIN_HEROES, 'open' => ($heroes >= HERO_BATTLE_MIN_HEROES)];
}

// POST underStoryAction = state | move | scan | enter. Answers JSON with the new state.
function underStoryHandle($connect) {
  $action = $_POST['underStoryAction'] ?? '';
  if ($action === '') { return; }
  header('Content-Type: application/json');
  $fail = function($msg) { echo json_encode(['ok' => false, 'error' => $msg]); exit; };
  $managerId = (int)($_SESSION['ManagerId'] ?? 0);
  if ($managerId <= 0) { $fail('Log in first.'); }
  if (!underStoryReady($connect)) { $fail('Floor 0 is not set up yet.'); }
  $chapter = underStoryChapter($connect, $managerId);
  if ($chapter <= 0) { $fail('Floor 0 is not open.'); }

  $floor = underStoryLoad($connect, $managerId);
  $out = ['ok' => true];

  if ($action === 'move') {
    $dir = $_POST['dir'] ?? '';
    if ($dir !== 'up' && $dir !== 'down') { $fail('Pick a direction.'); }
    $to = $floor['row'] + ($dir === 'up' ? -1 : 1);
    if ($to < 0 || $to > 2) { $fail('There is no room there.'); }
    $floor['row'] = $to;
    underStorySave($connect, $managerId, $floor);

  } else if ($action === 'scan') {
    $r = (int)($_POST['r'] ?? -1); $c = (int)($_POST['c'] ?? -1);
    $key = $r.','.$c;
    if ($r !== $floor['row'] || ($c !== 0 && $c !== 2)) { $fail('You can only scan a room next to you.'); }
    if (isset($floor['scans'][$key])) { $fail('You already scanned this room.'); }
    $roll = empty($floor['scans']) ? 0 : mt_rand(0, 99);   // the first scan always finds intel
    if ($roll < 25) {
      probeGrantShards($connect, $managerId, probeLoreIdByTitle($connect, UNDERSTORY_INTEL_TITLE, 'Scans of the sealed levels under the station.'), 1);
      $res = ['k' => 'intel'];
    } else if ($roll < 50) {
      $res = ['k' => 'empty'];
    } else {
      $credits = mt_rand(4, 12);
      mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $credits WHERE SpiritManager_ID = $managerId");
      $res = ['k' => 'junk', 'name' => UNDERSTORY_JUNK[array_rand(UNDERSTORY_JUNK)], 'credits' => $credits];
    }
    $floor['scans'][$key] = $res;
    underStorySave($connect, $managerId, $floor);
    $out['result'] = $res;
    $out['first'] = (count($floor['scans']) == 1);

  } else if ($action === 'enter') {
    if ($floor['row'] !== 0) { $fail('The elevator is at the top of the corridor.'); }
    $heroes = count(heroPlayerHeroes($connect, $managerId));
    if ($heroes < HERO_BATTLE_MIN_HEROES) { $fail('The elevator door stays shut. It needs at least '.HERO_BATTLE_MIN_HEROES.' characters.'); }
    stationAreaAdd($connect, $managerId, questChapterBit($connect, $chapter));   // the chapter is finished
    $out['done'] = true;

  } else if ($action !== 'state') {
    $fail('Unknown action.');
  }

  $out['state'] = underStoryState($connect, $managerId);
  echo json_encode($out);
  exit;
}
