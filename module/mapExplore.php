<?php
/* Galaxy Map (world 0): drone exploration by turns.
   Every player has a drone (spiritmanager.dPosX / dPosY). Once per turn the player picks a direction (up, right, down, left): the drone
   moves one space and, when the space was never explored, scans it (MAP_ROCK_CHANCE % to find Rock). The move of the turn is saved in
   gturnchoice (one row per player and turn_ID), so the drone cannot move again until the turn changes.
   What a new space holds depends on its distance from the station at the centre (0, 0): the further, the better the chances of a Rock
   (to mine) and of Deep Space Intel (shards of the Codex entry, as the Probe Launcher). The space MAP_ANOMALY is a fixed spatial anomaly:
   whoever moves the drone there gets Spatial Anomaly and Deep Space Intel shards (module/probe.php).
   Mining the loot of the space under the drone gives credits and Mining exp. POST mapAction = explore (dir) | mine. The result of an
   action is kept in $_SESSION['mapResult'] and shown once in a popup. */

const MAP_TURN = 4;               // current turn: gturnchoice.turn_ID (moved by hand for now)
const MAP_ROCK_CHANCE = [25, 25, 3, 75]; // % of a Rock in a new space: [at the station, more per band, spaces per band, max]
const MAP_INTEL_CHANCE = [10, 8, 60];    // % of 1 Deep Space Intel shard when a new space is scanned
const MAP_ANOMALY = [-3, 3];              // the fixed spatial anomaly
const MAP_ANOMALY_INTEL = 2;             // Deep Space Intel shards of the anomaly (+ 1 Spatial Anomaly shard)
const MAP_MINE_COOLDOWN_H = 24;           // hours before a mined Rock can be mined again
const MAP_MINE_CREDITS = [15, 5, 50];    // credits of a mined Rock: [at the station, more per space of distance, max]
const MAP_SKILL_MINING = 12;
const MAP_DIRS = [1 => ['up', 0, 1], 2 => ['right', 1, 0], 3 => ['down', 0, -1], 4 => ['left', -1, 0]];   // dir => [name, dx, dy]

// Distance from the station (spaces, diagonals count as 1)
function mapDistance($x, $y) { return max(abs((int)$x), abs((int)$y)); }

function mapScaled($rule, $x, $y) { return min($rule[2], $rule[0] + $rule[1] * mapDistance($x, $y)); }
// Rock chance: +25% every 3 spaces away from the station (25, 50, 75 max)
function mapRockChance($x, $y) { return min(MAP_ROCK_CHANCE[3], MAP_ROCK_CHANCE[0] + MAP_ROCK_CHANCE[1] * intdiv(mapDistance($x, $y), MAP_ROCK_CHANCE[2])); }

/* Zoom levels of the map: [layer, size of a space in px, radius shown around the centre, name]. The window keeps its size: zooming out
   shows more spaces (each one smaller). Layer 'sys': a space is a planetary system (room for moons and stations), the map is centred on
   the player's drone. Layer 'sub': a space is a solar system, centred on the home system, with the structures of the sub-sector.
   Layers 'cl' (star clusters), 'sec' (sectors), 'quad' (quadrants) and 'gal' (the whole galaxy) group the structures of the sub-sector
   in cells of MAP_GROUPS[layer] sub-sector spaces (cell 0 is centred on the home system). */
const MAP_GROUPS = ['cl' => ['Star cluster', 8], 'sec' => ['Sector', 64], 'quad' => ['Quadrant', 512], 'gal' => ['Galaxy', 4096]];
const MAP_LEVELS = [['sys', 50, 10, 'System view'], ['sys', 25, 20, 'System view'], ['sys', 10, 40, 'System view'],
                    ['sub', 50, 10, 'Sub-sector view'], ['sub', 25, 20, 'Sub-sector view'], ['sub', 10, 40, 'Sub-sector view'],
                    ['cl', 50, 10, 'Cluster view'], ['cl', 20, 25, 'Cluster view'], ['sec', 50, 10, 'Sector view'], ['sec', 20, 25, 'Sector view'],
                    ['quad', 50, 10, 'Quadrant view'], ['quad', 20, 25, 'Quadrant view'], ['gal', 50, 10, 'Galaxy view'], ['gal', 20, 25, 'Galaxy view']];
function mapIsAnomaly($x, $y) { return ((int)$x == MAP_ANOMALY[0] && (int)$y == MAP_ANOMALY[1]); }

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
  $r = mysqli_query($connect, "SELECT gm.galaxymap_ID, gm.galaxyLoot_ID, gl.Name AS lootName, gl.tierLevel AS lootTier,
                                      GREATEST(0, TIMESTAMPDIFF(SECOND, NOW(), gm.minedAt + INTERVAL ".MAP_MINE_COOLDOWN_H." HOUR)) AS cooldown
                               FROM galaxymap gm LEFT JOIN galaxyloot gl ON gl.galaxyLoot_ID = gm.galaxyLoot_ID
                               WHERE gm.galaxyworld_ID = 0 AND gm.PosX = ".(int)$x." AND gm.PosY = ".(int)$y." LIMIT 1");
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

function mapCooldownText($sec) {
  $sec = (int)$sec; $h = intdiv($sec, 3600); $m = intdiv($sec % 3600, 60);
  return $h > 0 ? $h.'h '.$m.'m' : max(1, $m).'m';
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
    $loot = (mt_rand(1, 100) <= mapRockChance($nx, $ny)) ? 1 : 0;
    mysqli_query($connect, "INSERT INTO galaxymap (galaxyworld_ID, PosX, PosY, tierLevel, galaxyStruct_ID, galaxyLoot_ID, SpiritManager_ID)
                            SELECT 0, $nx, $ny, 1, 0, $loot, ".(int)$managerId." FROM DUAL
                            WHERE NOT EXISTS (SELECT 1 FROM galaxymap WHERE galaxyworld_ID = 0 AND PosX = $nx AND PosY = $ny)");
    $lines[] = 'New space scanned!';
    $lines[] = $loot ? 'Found: Tier 1 Rock. You can mine it.' : 'Nothing to mine here.';
    if (mt_rand(1, 100) <= mapScaled(MAP_INTEL_CHANCE, $nx, $ny)) {
      probeGrantShards($connect, $managerId, probeIntelLoreId($connect), 1);
      $lines[] = 'Intel: +1 Deep Space Intel shard.';
    }
  } else {
    mysqli_query($connect, "UPDATE galaxymap SET SpiritManager_ID = ".(int)$managerId." WHERE galaxymap_ID = ".(int)$tile['galaxymap_ID']);
    $lines[] = 'Already explored space.';
    if ((int)$tile['galaxyLoot_ID'] > 0) { $lines[] = (int)$tile['cooldown'] > 0 ? $tile['lootName'].' here: mining cooldown ('.mapCooldownText($tile['cooldown']).').' : $tile['lootName'].' here. You can mine it.'; }
  }
  if (mapIsAnomaly($nx, $ny)) {   // fixed: every visit of the space
    probeGrantShards($connect, $managerId, probeAnomalyLoreId($connect), 1);
    probeGrantShards($connect, $managerId, probeIntelLoreId($connect), MAP_ANOMALY_INTEL);
    $lines[] = 'A spatial anomaly! +1 Spatial Anomaly shard, +'.MAP_ANOMALY_INTEL.' Deep Space Intel shards.';
  }
  return ['title' => $title, 'lines' => $lines, 'ok' => true];
}

// Mines the loot of the space under the drone
function mapMine($connect, $managerId) {
  $title = 'Drone mining';
  $drone = mapDrone($connect, $managerId);
  $tile = $drone ? mapTile($connect, $drone['dPosX'], $drone['dPosY']) : null;
  if (!$tile || (int)$tile['galaxyLoot_ID'] < 1) { return ['title' => $title, 'lines' => ['There is nothing to mine here.'], 'ok' => false]; }
  if ((int)$tile['cooldown'] > 0) { return ['title' => $title, 'lines' => ['This rock was mined recently.', 'Available again in '.mapCooldownText($tile['cooldown']).'.'], 'ok' => false]; }
  // the cooldown is claimed first: two clicks cannot mine it twice
  mysqli_query($connect, "UPDATE galaxymap SET minedAt = NOW() WHERE galaxymap_ID = ".(int)$tile['galaxymap_ID']." AND galaxyLoot_ID > 0
                          AND (minedAt IS NULL OR minedAt <= NOW() - INTERVAL ".MAP_MINE_COOLDOWN_H." HOUR)");
  if (mysqli_affected_rows($connect) < 1) { return ['title' => $title, 'lines' => ['This rock was mined recently.'], 'ok' => false]; }
  $credits = mapScaled(MAP_MINE_CREDITS, $drone['dPosX'], $drone['dPosY']);
  mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $credits, DateUpdated = NOW() WHERE SpiritManager_ID = ".(int)$managerId);
  $skill = addSkillExp($managerId, MAP_SKILL_MINING, 'Mining', $connect);
  return ['title' => $title, 'lines' => ['Mined tier '.(int)$tile['lootTier'].' '.$tile['lootName'].'.', 'Sold for '.$credits.' credits.', $skill], 'ok' => true];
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

// The map: an empty grid as the background of one element (a CSS gradient, no cell elements) and the objects on top, placed by their
// world coordinates with --wx / --wy; --s (size of a space), --R (radius shown) and --cx / --cy (the centre) are set by the zoom level, so
// a zoom only changes those variables and the window shows more or fewer spaces. Two layers share the grid: the spaces of the drone map
// (gSys, centred on the player's drone) and the sub-sector (gSub: the home system and the structures around it).
// The drone of the player is a button that opens the direction popup.
function mapHtml($connect, $managerId) {
  $tiles = [];
  $r = mysqli_query($connect, "SELECT gm.PosX, gm.PosY, gm.tierLevel, gm.galaxyStruct_ID, gm.galaxyLoot_ID, gm.SpiritManager_ID, (gm.minedAt > NOW() - INTERVAL ".MAP_MINE_COOLDOWN_H." HOUR) AS cooling,
                                      gs.structName, gs.structAbrv, gl.Name AS lootName, gl.Abrv AS lootAbrv, sm.mapColor, sm.ManagerName
                               FROM galaxymap gm
                               LEFT JOIN galaxystruct gs ON gs.galaxyStruct_ID = gm.galaxyStruct_ID
                               LEFT JOIN galaxyloot gl ON gl.galaxyLoot_ID = gm.galaxyLoot_ID
                               LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = gm.SpiritManager_ID
                               WHERE gm.galaxyworld_ID = 0 AND gm.Active = 1");
  while ($r && ($t = mysqli_fetch_assoc($r))) { $tiles[] = $t; }
  $drones = [];
  $r = mysqli_query($connect, "SELECT SpiritManager_ID, ManagerName, dPosX, dPosY FROM spiritmanager WHERE Active = 1");
  while ($r && ($t = mysqli_fetch_assoc($r))) { $drones[] = $t; }
  $pos = function($x, $y) { return '--wx:'.(int)$x.';--wy:'.(int)$y.';'; };

  $html = '';
  /* system layer */
  foreach ($tiles as $t) {
    $isStruct = ((int)$t['galaxyStruct_ID'] > 0);
    $isAnomaly = (!$isStruct && mapIsAnomaly($t['PosX'], $t['PosY']));
    $label = $isStruct ? $t['structAbrv'] : $t['lootAbrv'];
    $bg = ((int)$t['SpiritManager_ID'] > 0 && $t['mapColor']) ? 'background:#'.htmlspecialchars($t['mapColor']).';' : '';
    $name = $isStruct ? $t['structName'] : ('Tier '.(int)$t['tierLevel'].' '.($t['lootName'] ?: 'empty space'));
    if ($isAnomaly) { $label = '!'; $name = 'Spatial anomaly'; }
    $html .= '<div class="gObj gSys gTile'.($isStruct ? ' gStruct' : '').($isAnomaly ? ' gAnomaly' : '').((int)$t['cooling'] ? ' gCool' : '').'" style="'.$pos($t['PosX'], $t['PosY']).$bg.'" title="'.htmlspecialchars($t['PosX'].', '.$t['PosY']."\n".$name).'">'.htmlspecialchars($label ?? '').'</div>';
  }
  // the 4 spaces around the drone: tooltip with what is known about them (the drone popup only has the directions)
  $me = null;
  foreach ($drones as $d) { if ((int)$d['SpiritManager_ID'] == (int)$managerId) { $me = $d; } }
  if ($me) {
    $known = [];
    foreach ($tiles as $t) { $known[$t['PosX'].','.$t['PosY']] = $t; }
    foreach (MAP_DIRS as $dir => $dd) {
      $tx = (int)$me['dPosX'] + $dd[1]; $ty = (int)$me['dPosY'] + $dd[2];
      $t = $known[$tx.','.$ty] ?? null;
      if ($t) {
        $tip = mapIsAnomaly($tx, $ty) ? 'Spatial anomaly' : ((int)$t['galaxyLoot_ID'] > 0 ? 'Explored: '.$t['lootName'] : 'Explored: nothing to mine');
      } else {
        $tip = 'Unexplored: '.mapRockChance($tx, $ty).'% rock, '.mapScaled(MAP_INTEL_CHANCE, $tx, $ty).'% intel';
      }
      $html .= '<div class="gObj gSys gAdj" style="'.$pos($tx, $ty).'" data-tip="'.htmlspecialchars($tx.', '.$ty.' · '.$tip, ENT_QUOTES).'"></div>';
    }
  }
  foreach ($drones as $d) {
    if ((int)$d['SpiritManager_ID'] == (int)$managerId) { continue; }
    $html .= '<div class="gObj gSys gDrone" style="'.$pos($d['dPosX'], $d['dPosY']).'" title="'.htmlspecialchars($d['ManagerName']).'"></div>';
  }
  if ($me) {
    $html .= '<button type="button" class="gObj gSys gDrone gMe" id="gMe" style="'.$pos($me['dPosX'], $me['dPosY']).'" title="Your drone: click to explore"></button>';
  }

  /* sub-sector layer: the home system at 0, 0 (all the stations of sector 1) and the structures of sector 2 at their position */
  $r = mysqli_query($connect, "SELECT PosX, PosY, galaxySector_ID, GROUP_CONCAT(structName ORDER BY galaxyStruct_ID SEPARATOR ', ') AS names, MIN(structAbrv) AS abrv
                               FROM galaxystruct WHERE Active = 1 AND galaxySector_ID IN (1, 2) GROUP BY galaxySector_ID, PosX, PosY");
  while ($r && ($t = mysqli_fetch_assoc($r))) {
    $home = ((int)$t['galaxySector_ID'] == 1);
    $html .= '<div class="gObj gSub gTile gStruct'.($home ? ' gHome' : '').'" style="'.$pos($t['PosX'], $t['PosY']).'" title="'.htmlspecialchars($t['PosX'].', '.$t['PosY']."\n".$t['names']).'">'.($home ? 'OM' : htmlspecialchars($t['abrv'])).'</div>';
  }

  /* grouped layers: the structures of every sector, grouped in cells of group size */
  $structs = [];
  $r = mysqli_query($connect, "SELECT galaxySector_ID, PosX, PosY, structName, structAbrv FROM galaxystruct WHERE Active = 1 ORDER BY galaxyStruct_ID");
  while ($r && ($t = mysqli_fetch_assoc($r))) { $structs[] = $t; }
  foreach (MAP_GROUPS as $layer => $g) {
    $cells = [];
    foreach ($structs as $t) {
      $cx = (int)floor(($t['PosX'] + $g[1] / 2) / $g[1]); $cy = (int)floor(($t['PosY'] + $g[1] / 2) / $g[1]);
      $k = $cx.','.$cy;
      if (!isset($cells[$k])) { $cells[$k] = ['x' => $cx, 'y' => $cy, 'home' => false, 'abrv' => $t['structAbrv'], 'names' => []]; }
      $cells[$k]['names'][] = $t['structName'];
      if ((int)$t['galaxySector_ID'] == 1) { $cells[$k]['home'] = true; }
    }
    foreach ($cells as $c) {
      $html .= '<div class="gObj gL'.$layer.' gTile gStruct'.($c['home'] ? ' gHome' : '').'" style="'.$pos($c['x'], $c['y']).'" title="'.htmlspecialchars($g[0].' '.$c['x'].', '.$c['y']."\n".implode(', ', $c['names'])).'">'.($c['home'] ? 'OM' : htmlspecialchars($c['abrv'])).'</div>';
    }
  }

  return '<div class="gmapView" id="gmapView"><div class="gmap" id="gmap" data-layer="sys" data-dx="'.($me ? (int)$me['dPosX'] : 0).'" data-dy="'.($me ? (int)$me['dPosY'] : 0).'" data-levels="'.htmlspecialchars(json_encode(MAP_LEVELS), ENT_QUOTES).'">'.$html.'</div></div>';
}

// Popup of the drone (window style of the upgrade results): only the 4 directions (what is around is shown on the map as tooltips), once per turn
function mapDronePopupHtml($connect, $managerId) {
  $drone = mapDrone($connect, $managerId);
  if (!$drone) { return ''; }
  $choice = mapTurnChoice($connect, $managerId, $drone);
  $moved = (!$choice || (int)$choice['droneDir'] > 0);
  $x = (int)$drone['dPosX']; $y = (int)$drone['dPosY'];
  $rot = [1 => 0, 2 => 90, 3 => 180, 4 => 270];   // one up arrow, rotated
  $html = '<div class="ctnFxdWindow" id="ctnDrone"><div class="ctnCardDetail upgradeResult droneWin">
            <button type="button" class="close-btn droneClose">&times;</button>
            <div class="urLabel">Drone scout</div>
            <div class="urSub">Position '.$x.', '.$y.' &middot; Turn '.MAP_TURN.'</div>';
  $under = mapTile($connect, $x, $y);
  if ($under && (int)$under['galaxyLoot_ID'] > 0) {
    if ((int)$under['cooldown'] > 0) { $html .= '<div class="urChange">'.htmlspecialchars($under['lootName']).' mining cooldown: '.mapCooldownText($under['cooldown']).'</div>'; }
    else $html .= '<form method="post" action="" class="droneMine"><input type="hidden" name="mapAction" value="mine"><button type="submit" class="button1 mapSmall">Mine '.htmlspecialchars($under['lootName']).' +'.mapScaled(MAP_MINE_CREDITS, $x, $y).' cr</button></form>';
  }
  if ($moved) {
    $html .= '<div class="urChange">Already moved this turn</div><div class="urSub">Come back on the next turn.</div>';
  } else {
    $html .= '<form method="post" action="" id="droneForm"><input type="hidden" name="mapAction" value="explore"><input type="hidden" name="dir" id="droneDir" value="0">
              <div class="droneDirs">';
    foreach (MAP_DIRS as $dir => $d) {
      $html .= '<button type="button" class="droneDir dir'.$dir.'" data-dir="'.$dir.'" title="Go '.$d[0].' to '.($x + $d[1]).', '.($y + $d[2]).'"><svg viewBox="0 0 24 24" width="20" height="20" style="transform:rotate('.$rot[$dir].'deg)"><path d="M12 20V5M5 11.5l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="square"/></svg></button>';
    }
    $html .= '</div><button type="submit" class="button1 mapSmall" id="droneGo" disabled>Move</button></form>';
  }
  return $html.'</div></div>';
}

// Result of the last action, shown once
function mapResultHtml() {
  if (empty($_SESSION['mapResult'])) { return ''; }
  $res = $_SESSION['mapResult']; unset($_SESSION['mapResult']);
  $lines = $res['lines'];
  $first = array_shift($lines);
  $html = '<div class="ctnFxdWindow alertX" id="ctnMapResult"><div class="ctnCardDetail upgradeResult droneWin">
            <button type="button" class="close-btn droneClose">&times;</button>
            <div class="urLabel">'.htmlspecialchars($res['title']).'</div>
            <div class="urName">'.htmlspecialchars((string)$first).'</div>';
  foreach ($lines as $line) { $html .= '<div class="urChange">'.htmlspecialchars($line).'</div>'; }
  return $html.'<button type="button" class="button1 droneClose">Close</button></div></div>';
}
