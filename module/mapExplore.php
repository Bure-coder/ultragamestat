<?php
/* Galaxy Map (world 0): drone exploration, one move per 24 hours (the travel time of the drone).
   Every player has a drone (spiritmanager.dPosX / dPosY). Every MAP_MOVE_HOURS the player can pick a direction (up, right, down, left): the drone
   moves one space and, when the space was never explored, scans it (MAP_ROCK_CHANCE % to find Rock). Each move is saved in
   gturnchoice (turn_ID 0, droneDir > 0, dateLogin = time of the move): the drone cannot move again until the travel time has passed.
   What a new space holds depends on its distance from the station at the centre (0, 0): the further, the better the chances of a Rock
   (to mine) and of Deep Space Intel (shards of the Codex entry, as the Probe Launcher). The space MAP_ANOMALY is a fixed spatial anomaly:
   whoever moves the drone there gets Spatial Anomaly and Deep Space Intel shards (module/probe.php).
   Mining the loot of the space under the drone gives credits and Mining exp. POST mapAction = explore (dir) | mine. The result of an
   action is kept in $_SESSION['mapResult'] and shown once in a popup. */

const MAP_TURN = 4;               // turn of the lore choices of galaxymap.php (gturnchoice.turn_ID); the drone itself no longer depends on it
const MAP_MOVE_HOURS = 24;        // travel time of the drone: hours before it can move again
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
   shows more spaces (each one smaller). The layers are (the places shown on them are rows of galaxystruct with a layer, see sql/galaxystruct_layers.sql):
   'sys'  Planetary view: a space is a planetary system (room for moons and stations); centred on the player's drone.
   'star' Star system view: the whole star system, centred on the home station.
   'sub'  Sub-sector view: same grid sizes as the others, a space is about a solar system.
   'gal'  Galaxy view: a picture of the whole galaxy with dots on the important places (placeholder drawing for now).
   A layer without any place is skipped when zooming (mapLevels). */
const MAP_LEVELS = [['sys', 50, 10, 'Planetary view'], ['sys', 25, 20, 'Planetary view'], ['sys', 10, 40, 'Planetary view'],
                    ['star', 50, 10, 'Star system view'], ['star', 25, 20, 'Star system view'], ['star', 10, 40, 'Star system view'],
                    ['sub', 50, 10, 'Sub-sector view'], ['sub', 25, 20, 'Sub-sector view'], ['sub', 10, 40, 'Sub-sector view'],
                    ['gal', 0, 0, 'Galaxy view']];
const MAP_STRUCT_KIND = [1 => 'station', 2 => 'star', 3 => 'planet', 4 => 'system'];   // galaxystructType_ID
const MAP_LAYER_CLASS = ['sys' => 'gSys', 'star' => 'gStar', 'sub' => 'gSub'];
// The zoom levels that have something to show: the planetary layer always, the others when galaxystruct has a place on them
function mapLevels($connect) {
  $has = [];
  $r = mysqli_query($connect, "SELECT DISTINCT layer FROM galaxystruct WHERE Active = 1 AND layer <> ''");
  while ($r && ($t = mysqli_fetch_assoc($r))) { $has[$t['layer']] = true; }
  return array_values(array_filter(MAP_LEVELS, function($l) use ($has) { return $l[0] == 'sys' || isset($has[$l[0]]); }));
}
function mapTipHtml($x, $y, $text) { return '<span class="gTip" role="tooltip"><b>'.(int)$x.', '.(int)$y.'</b> · '.htmlspecialchars($text).'</span>'; }

function mapIsAnomaly($x, $y) { return ((int)$x == MAP_ANOMALY[0] && (int)$y == MAP_ANOMALY[1]); }

function mapDrone($connect, $managerId) {
  $r = mysqli_query($connect, "SELECT SpiritManager_ID, ManagerName, dPosX, dPosY FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

// Travel time of the drone: ['left' => seconds before it can move again (0 = ready), 'total' => seconds of a whole trip]
function mapDroneTravel($connect, $managerId) {
  $total = MAP_MOVE_HOURS * 3600;
  $r = mysqli_query($connect, "SELECT TIMESTAMPDIFF(SECOND, NOW(), dateLogin + INTERVAL ".MAP_MOVE_HOURS." HOUR) AS secLeft
                               FROM gturnchoice WHERE spiritmanager_ID = ".(int)$managerId." AND droneDir > 0
                               ORDER BY dateLogin DESC, gTurnChoice_ID DESC LIMIT 1");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return ['left' => max(0, min($total, (int)($row['secLeft'] ?? 0))), 'total' => $total];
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
  $travel = mapDroneTravel($connect, $managerId);
  if ($travel['left'] > 0) { return ['title' => $title, 'lines' => ['Your drone is still travelling.', 'It can move again in '.mapCooldownText($travel['left']).'.'], 'ok' => false]; }

  list($dirName, $dx, $dy) = MAP_DIRS[$dir];
  $x = (int)$drone['dPosX']; $y = (int)$drone['dPosY'];
  $nx = $x + $dx; $ny = $y + $dy;

  // claim the move first: the row is only added when the drone has not moved during the travel time, so two clicks cannot move it twice
  mysqli_query($connect, "INSERT INTO gturnchoice (turn_ID, spiritmanager_ID, droneDir, dPosX, dPosY, loginStreak, rewardCredit)
                          SELECT 0, ".(int)$managerId.", $dir, $nx, $ny, 0, 0 FROM DUAL
                          WHERE NOT EXISTS (SELECT 1 FROM gturnchoice WHERE spiritmanager_ID = ".(int)$managerId." AND droneDir > 0
                                            AND dateLogin > NOW() - INTERVAL ".MAP_MOVE_HOURS." HOUR)");
  if (mysqli_affected_rows($connect) < 1) { return ['title' => $title, 'lines' => ['Your drone is still travelling.', 'Wait for it to arrive before moving again.'], 'ok' => false]; }
  mysqli_query($connect, "UPDATE spiritmanager SET dPosX = $nx, dPosY = $ny, droneDir = $dir WHERE SpiritManager_ID = ".(int)$managerId);
  $_SESSION['ExploreDir'] = $dir;
  stationGuideFinish($connect, $managerId, AREA_DRONE, 'Tutorial complete! Your drone can move again in '.MAP_MOVE_HOURS.' hours.');

  $lines = ["Moved $dirName", "$x, $y \u{2192} $nx, $ny"];   // the second line is the arrow between the two positions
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

// Scanning the drone of another player (a white dot) reveals whose it is, and the player keeps it (table gdronescan, sql/drone_scan.sql)
const MAP_SCAN_ENERGY = 1;
const MAP_SCAN_SKILL_ID = 11;   // galaxyskill 'Scan'
function mapScanReady($connect) {
  static $ok = null;
  if ($ok === null) { $r = mysqli_query($connect, "SHOW TABLES LIKE 'gdronescan'"); $ok = ($r && mysqli_num_rows($r) > 0); }
  return $ok;
}
function mapScannedIds($connect, $managerId) {
  $ids = [];
  if (!mapScanReady($connect)) { return $ids; }
  $r = mysqli_query($connect, "SELECT target_ID FROM gdronescan WHERE SpiritManager_ID = ".(int)$managerId);
  while ($r && ($t = mysqli_fetch_row($r))) { $ids[(int)$t[0]] = true; }
  return $ids;
}
function mapScanDrone($connect, $managerId, $targetId) {
  $title = 'Drone scan';
  if (!mapScanReady($connect)) { return ['title' => $title, 'lines' => ['Scanning is not set up yet (sql/drone_scan.sql).'], 'ok' => false]; }
  $r = mysqli_query($connect, "SELECT ManagerName FROM spiritmanager WHERE SpiritManager_ID = $targetId AND Active = 1 AND SpiritManager_ID != $managerId");
  $t = $r ? mysqli_fetch_assoc($r) : null;
  if (!$t) { return ['title' => $title, 'lines' => ['There is no drone to scan here.'], 'ok' => false]; }
  if (isset(mapScannedIds($connect, $managerId)[$targetId])) { return ['title' => $title, 'lines' => ['You already scanned this drone: it belongs to '.$t['ManagerName'].'.'], 'ok' => true]; }
  if (!spendEnergy($connect, $managerId, MAP_SCAN_ENERGY)) { return ['title' => $title, 'lines' => ['Not enough energy: a scan costs '.MAP_SCAN_ENERGY.'.'], 'ok' => false]; }
  mysqli_query($connect, "INSERT IGNORE INTO gdronescan (SpiritManager_ID, target_ID) VALUES ($managerId, $targetId)");
  $skill = addSkillExp($managerId, MAP_SCAN_SKILL_ID, 'Scan', $connect);
  return ['title' => $title, 'lines' => ['Scan complete: this drone belongs to '.$t['ManagerName'].'.', $skill], 'ok' => true];
}

function mapHandle($connect) {
  if (!isset($_POST['mapAction']) || !isset($_SESSION['ManagerId'])) { return; }
  $managerId = (int)$_SESSION['ManagerId'];
  if ($_POST['mapAction'] == 'explore') { $_SESSION['mapResult'] = mapExplore($connect, $managerId, (int)($_POST['dir'] ?? 0)); }
  elseif ($_POST['mapAction'] == 'mine') { $_SESSION['mapResult'] = mapMine($connect, $managerId); }
  elseif ($_POST['mapAction'] == 'scan') { $_SESSION['mapResult'] = mapScanDrone($connect, $managerId, (int)($_POST['target'] ?? 0)); }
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
  $anomalyShown = false;
  foreach ($tiles as $t) {
    $isStruct = ((int)$t['galaxyStruct_ID'] > 0);
    $isAnomaly = (!$isStruct && mapIsAnomaly($t['PosX'], $t['PosY']));
    $label = $isStruct ? $t['structAbrv'] : $t['lootAbrv'];
    $bg = ((int)$t['SpiritManager_ID'] > 0 && $t['mapColor']) ? 'background:#'.htmlspecialchars($t['mapColor']).';' : '';
    $name = $isStruct ? $t['structName'] : ('Tier '.(int)$t['tierLevel'].' '.($t['lootName'] ?: 'empty space'));
    if ($isAnomaly) { $label = '?'; $name = 'Spatial anomaly'; }
    $html .= '<div class="gObj gSys gTile'.($isStruct ? ' gStruct' : '').($isAnomaly ? ' gAnomaly' : '').((int)$t['cooling'] ? ' gCool' : '').'" style="'.$pos($t['PosX'], $t['PosY']).$bg.'" ">'.htmlspecialchars($label ?? '').mapTipHtml($t['PosX'], $t['PosY'], $name).'</div>';
    if ($isAnomaly) { $anomalyShown = true; }
  }
  if (!$anomalyShown) {   // the anomaly is always on the map, even before anyone explored its space
    $html .= '<div class="gObj gSys gTile gAnomaly" style="'.$pos(MAP_ANOMALY[0], MAP_ANOMALY[1]).'" ">?'.mapTipHtml(MAP_ANOMALY[0], MAP_ANOMALY[1], 'Spatial anomaly').'</div>';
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
      $html .= '<div class="gObj gSys gAdj" style="'.$pos($tx, $ty).'" ">'.mapTipHtml($tx, $ty, $tip).'</div>';
    }
  }
  $scanned = mapScannedIds($connect, $managerId);
  foreach ($drones as $d) {
    if ((int)$d['SpiritManager_ID'] == (int)$managerId) { continue; }
    $known = isset($scanned[(int)$d['SpiritManager_ID']]);
    $html .= '<button type="button" class="gObj gSys gDrone gOther" style="'.$pos($d['dPosX'], $d['dPosY']).'" data-id="'.(int)$d['SpiritManager_ID'].'" data-name="'.($known ? htmlspecialchars($d['ManagerName'], ENT_QUOTES) : '').'" aria-label="'.($known ? htmlspecialchars($d['ManagerName'], ENT_QUOTES) : 'Unknown drone').'"></button>';
  }
  if ($me) {
    $html .= '<button type="button" class="gObj gSys gDrone gMe" id="gMe" style="'.$pos($me['dPosX'], $me['dPosY']).'" title="Your drone: click to explore"></button>';
  }

  /* places of the other layers (galaxystruct): size = spaces covered (odd), home = where the player's station is, charted 0 = uncharted */
  $r = mysqli_query($connect, "SELECT layer, galaxystructType_ID AS kind, structName AS name, structAbrv AS abrv, PosX, PosY, size, home, charted
                               FROM galaxystruct WHERE Active = 1 AND layer IN ('sys', 'star', 'sub')
                                 AND NOT (layer = 'sys' AND galaxystructType_ID IN (2, 3))   /* a star or a planet is too big for the planetary view, whatever the table holds */
                               ORDER BY galaxyStruct_ID");
  while ($r && ($t = mysqli_fetch_assoc($r))) {
    $charted = ((int)$t['charted'] == 1);
    $n = max(1, (int)$t['size']);
    $html .= '<div class="gObj '.MAP_LAYER_CLASS[$t['layer']].' gTile gStruct gPlace gK'.(MAP_STRUCT_KIND[(int)$t['kind']] ?? 'station').((int)$t['home'] ? ' gHome' : '').(!$charted ? ' gUncharted' : '').'" style="'.$pos($t['PosX'], $t['PosY']).'--n:'.$n.';" title="'.htmlspecialchars($t['PosX'].', '.$t['PosY']."\n".($charted ? $t['name'] : 'Uncharted space')).'">'.($charted ? htmlspecialchars($t['abrv']) : '?').'</div>';
  }

  $homes = [];   // the view of a layer opens centred on its home place
  $r = mysqli_query($connect, "SELECT layer, PosX, PosY FROM galaxystruct WHERE Active = 1 AND home = 1 AND layer IN ('star', 'sub') ORDER BY galaxyStruct_ID DESC");
  while ($r && ($t = mysqli_fetch_assoc($r))) { $homes[$t['layer']] = [(int)$t['PosX'], (int)$t['PosY']]; }
  return '<div class="gmapView" id="gmapView"><div class="gmap" id="gmap" data-homes="'.htmlspecialchars(json_encode((object)$homes), ENT_QUOTES).'" data-layer="sys" data-dx="'.($me ? (int)$me['dPosX'] : 0).'" data-dy="'.($me ? (int)$me['dPosY'] : 0).'" data-levels="'.htmlspecialchars(json_encode(mapLevels($connect)), ENT_QUOTES).'">'.$html.'</div></div>'.mapGalaxyHtml($connect);
}

// Galaxy view: placeholder drawing (4 quadrants, the rings, Exo-Space around) with a dot for every place of the layer 'gal' (x, y in % of the picture)
function mapGalaxyHtml($connect) {
  $dots = '';
  $r = mysqli_query($connect, "SELECT structName AS name, PosX, PosY FROM galaxystruct WHERE Active = 1 AND layer = 'gal' ORDER BY galaxyStruct_ID");
  while ($r && ($t = mysqli_fetch_assoc($r))) {
    $dots .= '<circle cx="'.(float)$t['PosX'].'" cy="'.(float)$t['PosY'].'" r="1.2" class="gDot"><title>'.htmlspecialchars($t['name']).'</title></circle>';
  }
  return '<div class="gGalaxy" id="gGalaxy" style="display:none"><svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
    <circle cx="50" cy="50" r="47" class="gRing gOuter"/><circle cx="50" cy="50" r="38" class="gRing gVoid"/><circle cx="50" cy="50" r="30" class="gRing gInner"/>
    <circle cx="50" cy="50" r="19" class="gRing gCentre"/><circle cx="50" cy="50" r="9" class="gRing gCore"/>
    <path d="M50 0V100M0 50H100" class="gAxis"/>
    <text x="3" y="6" class="gLbl">Q1</text><text x="97" y="6" class="gLbl" text-anchor="end">Q2</text><text x="3" y="98" class="gLbl">Q3</text><text x="97" y="98" class="gLbl" text-anchor="end">Q4</text>
    <text x="50" y="52" class="gLbl gSm" text-anchor="middle">Core</text><text x="50" y="35" class="gLbl gSm" text-anchor="middle">Inner rim</text>
    <text x="50" y="7" class="gLbl gSm" text-anchor="middle">Outer rim</text><text x="50" y="99.5" class="gLbl gSm" text-anchor="middle">Exo-Space</text>'.$dots.'</svg></div>';
}

// Popup of the drone (window style of the upgrade results): the 4 directions when it is ready (what is around is shown on the map as tooltips),
// a progress bar and the time left while it travels
function mapDronePopupHtml($connect, $managerId) {
  $drone = mapDrone($connect, $managerId);
  if (!$drone) { return ''; }
  $travel = mapDroneTravel($connect, $managerId);
  $moved = ($travel['left'] > 0);
  $x = (int)$drone['dPosX']; $y = (int)$drone['dPosY'];
  $rot = [1 => 0, 2 => 90, 3 => 180, 4 => 270];   // one up arrow, rotated
  $html = '<div class="ctnFxdWindow" id="ctnDrone"><div class="ctnCardDetail upgradeResult droneWin">
            <button type="button" class="close-btn droneClose">&times;</button>
            <div class="urLabel">Drone scout</div>
            <div class="urSub">Position '.$x.', '.$y.' </div>';
  $under = mapTile($connect, $x, $y);
  if ($under && (int)$under['galaxyLoot_ID'] > 0) {
    if ((int)$under['cooldown'] > 0) { $html .= '<div class="urChange">'.htmlspecialchars($under['lootName']).' mining cooldown: '.mapCooldownText($under['cooldown']).'</div>'; }
    else $html .= '<form method="post" action="" class="droneMine"><input type="hidden" name="mapAction" value="mine"><button type="submit" class="button1 mapSmall">Mine '.htmlspecialchars($under['lootName']).' +'.mapScaled(MAP_MINE_CREDITS, $x, $y).' cr</button></form>';
  }
  if ($moved) {
    $pct = (int)round(100 * ($travel['total'] - $travel['left']) / $travel['total']);
    $html .= '<div class="urChange">Drone travelling</div>
              <div class="droneTravel" data-left="'.$travel['left'].'" data-total="'.$travel['total'].'"><div class="dtBar"><i style="width:'.$pct.'%"></i></div>
              <div class="dtInfo"><span class="dtPct">'.$pct.'%</span><span>Ready in <b class="dtLeft">'.mapCooldownText($travel['left']).'</b></span></div></div>
              <div class="urSub">It can move again after '.MAP_MOVE_HOURS.'h of travel.</div>';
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
  $position = (strpos((string)($lines[0] ?? ''), "\u{2192}") !== false) ? array_shift($lines) : '';   // "0, 0 -> 1, 0": own line, under the title
  if ($position !== '') { $html .= '<div class="urSub dronePos">'.implode(' '.arrowSvg().' ', array_map('htmlspecialchars', explode("\u{2192}", $position))).'</div>'; }
  foreach ($lines as $line) { $html .= '<div class="urChange">'.htmlspecialchars($line).'</div>'; }
  return $html.'<button type="button" class="button1 mapSmall droneClose">Close</button></div></div>';
}
