<?php
/* Galaxy Map (world 0): drone exploration by turns.
   Every player has a drone (spiritmanager.dPosX / dPosY). Once per turn the player picks a direction (up, right, down, left): the drone
   moves one space and, when the space was never explored, scans it (MAP_ROCK_CHANCE % to find Rock). The move of the turn is saved in
   gturnchoice (one row per player and turn_ID), so the drone cannot move again until the turn changes.
   Mining the loot of the space under the drone gives credits and Mining exp. POST mapAction = explore (dir) | mine. The result of an
   action is kept in $_SESSION['mapResult'] and shown once in a popup. */

const MAP_TURN = 4;               // current turn: gturnchoice.turn_ID (moved by hand for now)
const MAP_ROCK_CHANCE = 25;       // % that a newly scanned space has a Rock
const MAP_MINE_CREDITS = 20;
const MAP_SKILL_MINING = 12;
const MAP_DIRS = [1 => ['up', 0, 1], 2 => ['right', 1, 0], 3 => ['down', 0, -1], 4 => ['left', -1, 0]];   // dir => [name, dx, dy]

function mapDrone($connect, $managerId) {
  $r = mysqli_query($connect, "SELECT SpiritManager_ID, ManagerName, dPosX, dPosY FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

// The player's choice row of the current turn, created when the player has none yet. droneDir > 0 = the drone already moved.
function mapTurnChoice($connect, $managerId, $drone) {
  $managerId = (int)$managerId;
  $find = "SELECT gTurnChoice_ID, droneDir FROM gturnchoice WHERE turn_ID = ".MAP_TURN." AND spiritmanager_ID = $managerId ORDER BY gTurnChoice_ID LIMIT 1";
  $r = mysqli_query($connect, $find);
  $row = $r ? mysqli_fetch_assoc($r) : null;
  if (!$row) {
    mysqli_query($connect, "INSERT INTO gturnchoice (turn_ID, spiritmanager_ID, droneDir, dPosX, dPosY, loginStreak, rewardCredit)
                            SELECT ".MAP_TURN.", $managerId, 0, ".(int)$drone['dPosX'].", ".(int)$drone['dPosY'].", 0, 0 FROM DUAL
                            WHERE NOT EXISTS (SELECT 1 FROM gturnchoice WHERE turn_ID = ".MAP_TURN." AND spiritmanager_ID = $managerId)");
    $r = mysqli_query($connect, $find);
    $row = $r ? mysqli_fetch_assoc($r) : null;
  }
  return $row;
}

function mapTile($connect, $x, $y) {
  $r = mysqli_query($connect, "SELECT gm.galaxymap_ID, gm.galaxyLoot_ID, gl.Name AS lootName, gl.tierLevel AS lootTier
                               FROM galaxymap gm LEFT JOIN galaxyloot gl ON gl.galaxyLoot_ID = gm.galaxyLoot_ID
                               WHERE gm.galaxyworld_ID = 0 AND gm.PosX = ".(int)$x." AND gm.PosY = ".(int)$y." LIMIT 1");
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

// Moves the drone. Returns ['title', 'lines' => [..], 'ok' => bool]
function mapExplore($connect, $managerId, $dir) {
  $title = 'Drone scout';
  if (!isset(MAP_DIRS[$dir])) { return ['title' => $title, 'lines' => ['Pick a direction.'], 'ok' => false]; }
  $drone = mapDrone($connect, $managerId);
  if (!$drone) { return ['title' => $title, 'lines' => ['Player not found.'], 'ok' => false]; }
  $choice = mapTurnChoice($connect, $managerId, $drone);
  if (!$choice || (int)$choice['droneDir'] > 0) { return ['title' => $title, 'lines' => ['Your drone already moved this turn.', 'Wait for the next turn to move again.'], 'ok' => false]; }

  list($dirName, $dx, $dy) = MAP_DIRS[$dir];
  $x = (int)$drone['dPosX']; $y = (int)$drone['dPosY'];
  $nx = $x + $dx; $ny = $y + $dy;

  // claim the move of the turn first: two clicks cannot move the drone twice
  mysqli_query($connect, "UPDATE gturnchoice SET droneDir = $dir, dPosX = $nx, dPosY = $ny
                          WHERE gTurnChoice_ID = ".(int)$choice['gTurnChoice_ID']." AND droneDir = 0");
  if (mysqli_affected_rows($connect) < 1) { return ['title' => $title, 'lines' => ['Your drone already moved this turn.', 'Wait for the next turn to move again.'], 'ok' => false]; }
  mysqli_query($connect, "UPDATE spiritmanager SET dPosX = $nx, dPosY = $ny, droneDir = $dir WHERE SpiritManager_ID = ".(int)$managerId);
  $_SESSION['ExploreDir'] = $dir;

  $lines = ["Moved $dirName from $x, $y to $nx, $ny."];
  $tile = mapTile($connect, $nx, $ny);
  if (!$tile) {
    $loot = (mt_rand(1, 100) <= MAP_ROCK_CHANCE) ? 1 : 0;
    mysqli_query($connect, "INSERT INTO galaxymap (galaxyworld_ID, PosX, PosY, tierLevel, galaxyStruct_ID, galaxyLoot_ID, SpiritManager_ID)
                            SELECT 0, $nx, $ny, 1, 0, $loot, ".(int)$managerId." FROM DUAL
                            WHERE NOT EXISTS (SELECT 1 FROM galaxymap WHERE galaxyworld_ID = 0 AND PosX = $nx AND PosY = $ny)");
    $lines[] = 'New space scanned!';
    $lines[] = $loot ? 'Found: Tier 1 Rock. You can mine it.' : 'Result: empty void.';
  } else {
    mysqli_query($connect, "UPDATE galaxymap SET SpiritManager_ID = ".(int)$managerId." WHERE galaxymap_ID = ".(int)$tile['galaxymap_ID']);
    $lines[] = 'Already explored space.';
    if ((int)$tile['galaxyLoot_ID'] > 0) { $lines[] = 'There is still '.$tile['lootName'].' here. You can mine it.'; }
  }
  return ['title' => $title, 'lines' => $lines, 'ok' => true];
}

// Mines the loot of the space under the drone
function mapMine($connect, $managerId) {
  $title = 'Drone mining';
  $drone = mapDrone($connect, $managerId);
  $tile = $drone ? mapTile($connect, $drone['dPosX'], $drone['dPosY']) : null;
  if (!$tile || (int)$tile['galaxyLoot_ID'] < 1) { return ['title' => $title, 'lines' => ['There is nothing to mine here.'], 'ok' => false]; }
  // the loot is taken first: two clicks cannot mine it twice
  mysqli_query($connect, "UPDATE galaxymap SET galaxyLoot_ID = 0 WHERE galaxymap_ID = ".(int)$tile['galaxymap_ID']." AND galaxyLoot_ID = ".(int)$tile['galaxyLoot_ID']);
  if (mysqli_affected_rows($connect) < 1) { return ['title' => $title, 'lines' => ['There is nothing to mine here.'], 'ok' => false]; }
  mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + ".MAP_MINE_CREDITS.", DateUpdated = NOW() WHERE SpiritManager_ID = ".(int)$managerId);
  $skill = addSkillExp($managerId, MAP_SKILL_MINING, 'Mining', $connect);
  return ['title' => $title, 'lines' => ['Mined tier '.(int)$tile['lootTier'].' '.$tile['lootName'].'.', 'Sold for '.MAP_MINE_CREDITS.' credits.', $skill], 'ok' => true];
}

function mapHandle($connect) {
  if (!isset($_POST['mapAction']) || !isset($_SESSION['ManagerId'])) { return; }
  $managerId = (int)$_SESSION['ManagerId'];
  if ($_POST['mapAction'] == 'explore') { $_SESSION['mapResult'] = mapExplore($connect, $managerId, (int)($_POST['dir'] ?? 0)); }
  elseif ($_POST['mapAction'] == 'mine') { $_SESSION['mapResult'] = mapMine($connect, $managerId); }
  else { return; }
  header('Location: galaxymap.php'); exit;
}

/* --- Display -------------------------------------------------------------------------------------------------------- */

// The map: an empty grid as the background of one container (a CSS gradient, no cell elements) and the explored spaces, structures and
// drones on top, placed by their coordinates with the CSS variables --x and --y (in spaces; --s is the size of a space, so a zoom only
// changes --s). The drone of the player is a button that opens the direction popup.
function mapHtml($connect, $managerId) {
  $tiles = []; $objs = [];
  $r = mysqli_query($connect, "SELECT gm.PosX, gm.PosY, gm.tierLevel, gm.galaxyStruct_ID, gm.galaxyLoot_ID, gm.SpiritManager_ID,
                                      gs.structName, gs.structAbrv, gl.Name AS lootName, gl.Abrv AS lootAbrv, sm.mapColor, sm.ManagerName
                               FROM galaxymap gm
                               LEFT JOIN galaxystruct gs ON gs.galaxyStruct_ID = gm.galaxyStruct_ID
                               LEFT JOIN galaxyloot gl ON gl.galaxyLoot_ID = gm.galaxyLoot_ID
                               LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = gm.SpiritManager_ID
                               WHERE gm.galaxyworld_ID = 0 AND gm.Active = 1");
  while ($r && ($t = mysqli_fetch_assoc($r))) { $tiles[] = $t; }
  // structures of the sector, shown on the map too (they used to appear only when zoomed out)
  $structs = [];
  $r = mysqli_query($connect, "SELECT PosX, PosY, structName, structAbrv FROM galaxystruct WHERE Active = 1 AND galaxySector_ID = 2");
  while ($r && ($t = mysqli_fetch_assoc($r))) { $structs[] = $t; }
  $drones = [];
  $r = mysqli_query($connect, "SELECT SpiritManager_ID, ManagerName, dPosX, dPosY FROM spiritmanager WHERE Active = 1");
  while ($r && ($t = mysqli_fetch_assoc($r))) { $drones[] = $t; }

  $minX = $maxX = $minY = $maxY = 0;
  $grow = function($x, $y) use (&$minX, &$maxX, &$minY, &$maxY) { $minX = min($minX, (int)$x); $maxX = max($maxX, (int)$x); $minY = min($minY, (int)$y); $maxY = max($maxY, (int)$y); };
  foreach ($tiles as $t) { $grow($t['PosX'], $t['PosY']); }
  foreach ($structs as $t) { $grow($t['PosX'], $t['PosY']); }
  foreach ($drones as $t) { $grow($t['dPosX'], $t['dPosY']); }
  $pad = 3;
  $minX -= $pad; $maxX += $pad; $minY -= $pad; $maxY += $pad;
  $pos = function($x, $y) use ($minX, $maxY) { return '--x:'.((int)$x - $minX).';--y:'.($maxY - (int)$y).';'; };

  $html = '';
  foreach ($tiles as $t) {
    $isStruct = ((int)$t['galaxyStruct_ID'] > 0);
    $label = $isStruct ? $t['structAbrv'] : $t['lootAbrv'];
    $bg = ((int)$t['SpiritManager_ID'] > 0 && $t['mapColor']) ? 'background:#'.htmlspecialchars($t['mapColor']).';' : '';
    $name = $isStruct ? $t['structName'] : ('Tier '.(int)$t['tierLevel'].' '.($t['lootName'] ?: 'empty space'));
    $html .= '<div class="gObj gTile'.($isStruct ? ' gStruct' : '').'" style="'.$pos($t['PosX'], $t['PosY']).$bg.'" title="'.htmlspecialchars($t['PosX'].', '.$t['PosY']."\n".$name).'">'.htmlspecialchars($label ?? '').'</div>';
  }
  foreach ($structs as $t) {
    $html .= '<div class="gObj gTile gStruct" style="'.$pos($t['PosX'], $t['PosY']).'" title="'.htmlspecialchars($t['PosX'].', '.$t['PosY']."\n".$t['structName']).'">'.htmlspecialchars($t['structAbrv']).'</div>';
  }
  $me = null;
  foreach ($drones as $d) {
    if ((int)$d['SpiritManager_ID'] == (int)$managerId) { $me = $d; continue; }
    $html .= '<div class="gObj gDrone" style="'.$pos($d['dPosX'], $d['dPosY']).'" title="'.htmlspecialchars($d['ManagerName']).'"></div>';
  }
  if ($me) {
    $html .= '<button type="button" class="gObj gDrone gMe" id="gMe" data-x="'.((int)$me['dPosX'] - $minX).'" data-y="'.($maxY - (int)$me['dPosY']).'" style="'.$pos($me['dPosX'], $me['dPosY']).'" title="Your drone: click to explore"></button>';
  }
  return '<div class="gmapView" id="gmapView"><div class="gmap" id="gmap" style="--cols:'.($maxX - $minX + 1).';--rows:'.($maxY - $minY + 1).'">'.$html.'</div></div>';
}

// Popup of the drone: a button per direction with what is known about that space, once per turn
function mapDronePopupHtml($connect, $managerId) {
  $drone = mapDrone($connect, $managerId);
  if (!$drone) { return ''; }
  $choice = mapTurnChoice($connect, $managerId, $drone);
  $moved = (!$choice || (int)$choice['droneDir'] > 0);
  $x = (int)$drone['dPosX']; $y = (int)$drone['dPosY'];
  $arrows = [1 => '&uarr;', 2 => '&rarr;', 3 => '&darr;', 4 => '&larr;'];
  $html = '<div class="ctnFxdWindow" id="ctnDrone"><div class="ctnCardDetail droneDetail">
            <h3>Drone scout</h3>
            <p class="droneInfo">Position <b>'.$x.', '.$y.'</b> &middot; Turn '.MAP_TURN.'</p>';
  $under = mapTile($connect, $x, $y);
  if ($under && (int)$under['galaxyLoot_ID'] > 0) {
    $html .= '<form method="post" action="" class="formStyle"><input type="hidden" name="mapAction" value="mine"><button type="submit" class="button1 small">Mine '.htmlspecialchars($under['lootName']).' (+'.MAP_MINE_CREDITS.' cr)</button></form>';
  }
  if ($moved) {
    $html .= '<p class="droneInfo">Your drone already moved this turn. Wait for the next turn to explore again.</p>';
  } else {
    $html .= '<p class="droneInfo">Choose a direction. The drone moves one space and scans it if it is new. One move per turn.</p>
              <form method="post" action="" id="droneForm" class="formStyle"><input type="hidden" name="mapAction" value="explore"><input type="hidden" name="dir" id="droneDir" value="0">
              <div class="droneDirs">';
    foreach (MAP_DIRS as $dir => $d) {
      $tx = $x + $d[1]; $ty = $y + $d[2];
      $t = mapTile($connect, $tx, $ty);
      $res = $t ? 'Explored'.((int)$t['galaxyLoot_ID'] > 0 ? ' &middot; '.htmlspecialchars($t['lootName']) : ' &middot; empty') : 'Unexplored &middot; '.MAP_ROCK_CHANCE.'% Tier 1 Rock';
      $html .= '<button type="button" class="droneDir dir'.$dir.'" data-dir="'.$dir.'"><span class="arrow">'.$arrows[$dir].'</span><b>'.$tx.', '.$ty.'</b><small>'.$res.'</small></button>';
    }
    $html .= '</div><div class="blockBt"><a href="javascript:;" class="button1 btCancel droneClose">Close</a><button type="submit" class="button1" id="droneGo" disabled>Move</button></div></form>';
  }
  if ($moved) { $html .= '<div class="blockBt"><a href="javascript:;" class="button1 droneClose">Close</a></div>'; }
  return $html.'</div></div>';
}

// Result of the last action, shown once
function mapResultHtml() {
  if (empty($_SESSION['mapResult'])) { return ''; }
  $res = $_SESSION['mapResult']; unset($_SESSION['mapResult']);
  $html = '<div class="ctnFxdWindow alert" id="ctnMapResult"><div class="ctnCardDetail droneDetail"><h3>'.htmlspecialchars($res['title']).'</h3>';
  foreach ($res['lines'] as $i => $line) { $html .= '<p class="droneInfo'.($i == 0 ? ' first' : '').'">'.htmlspecialchars($line).'</p>'; }
  return $html.'<div class="blockBt"><a href="javascript:;" class="button1 droneClose">Close</a></div></div></div>';
}
