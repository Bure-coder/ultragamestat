<?php
/* Golra digging job (tables in sql/golra_dig.sql). The map of a job's world (galaxymap rows with galaxyworld_ID > 0) is shared by all players:
   - Scan: uncovers a tile of the map next to an uncovered one (galaxymap.scanned = 1). Costs MINE_ENERGY_SCAN energy.
     Golra Digging has a fixed map written in the database. A job that explores unknown space (Golra Scouting) calls the scan with
     $generate = true: the tile does not exist yet, it is created with a material that looks like its neighbours.
   - Dig (Golra Digging only): a Grass, Dirt or Stone tile gives 1 Dirt or 1 Rock (Stone can also give Iron Ore). Costs MINE_ENERGY_DIG energy. A tile can be dug
     digsLeft times (set in the map) by everybody.
   - Resources are kept per player and sold for credits. Digging also gives Mining skill exp (galaxyskill 12). */

const MINE_ENERGY_SCAN = 5;     // energy per scan
const MINE_ENERGY_DIG = 10;     // energy per dig
const MINE_GENERATED_WORLDS = [2];   // Golra Scouting: the map is created by the scans, not written in advance. Scouting only scans: nothing can be dug there
const MINE_MAT_GRASS = 1;
const MINE_MAT_DIRT = 2;
const MINE_MAT_STONE = 3;
const MINE_RES_DIRT = 1;
const MINE_RES_ROCK = 2;
const MINE_RES_IRON = 3;
const MINE_IRON_CHANCE = [MINE_MAT_STONE => 20];   // % of finding Iron Ore per dig, only in Stone
const MINE_SKILL_ID = 12;
const MINE_SAME_MATERIAL = 65;  // % that a scanned tile has the material of a neighbour (makes patches)
const MINE_MATERIALS = [1 => 25, 2 => 30, 3 => 25, 4 => 5, 5 => 5, 6 => 10];   // material id => weight of a random tile

function miningReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $a = @mysqli_query($connect, "SHOW COLUMNS FROM galaxymap LIKE 'scanned'");
    $b = @mysqli_query($connect, "SHOW TABLES LIKE 'gresourcejctmanager'");
    $ready = ($a && mysqli_num_rows($a) > 0 && $b && mysqli_num_rows($b) > 0);
  }
  return $ready;
}

// Is the world the map of an active job?
function miningWorldValid($connect, $worldId) {
  $r = mysqli_query($connect, "SELECT 1 FROM galaxyjob WHERE Active = 1 AND galaxyworld_ID = ".(int)$worldId." AND galaxyworld_ID > 0 LIMIT 1");
  return $r && mysqli_num_rows($r) > 0;
}

// Generated map (Golra Scouting) or fixed map (Golra Digging)
function miningIsGenerated($worldId) { return in_array((int)$worldId, MINE_GENERATED_WORLDS, true); }

// Digging happens only in Golra Digging (fixed map): Grass and Dirt give Dirt, Stone gives Rock. Golra Scouting only scans.
function miningDiggable($worldId, $mat) { return !miningIsGenerated($worldId) && in_array((int)$mat, [MINE_MAT_GRASS, MINE_MAT_DIRT, MINE_MAT_STONE], true); }

function miningTile($connect, $worldId, $x, $y) {
  $r = mysqli_query($connect, "SELECT gm.*, bm.Title AS materialName FROM galaxymap gm LEFT JOIN blockmaterial bm ON bm.blockMaterial_ID = gm.blockMaterial_ID
                               WHERE gm.galaxyworld_ID = ".(int)$worldId." AND gm.PosX = ".(int)$x." AND gm.PosY = ".(int)$y." LIMIT 1");
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

function miningAddResource($connect, $managerId, $resId, $qty) {
  mysqli_query($connect, "INSERT INTO gresourcejctmanager (spiritmanager_ID, galaxyResource_ID, qty, totalFound) VALUES (".(int)$managerId.", ".(int)$resId.", $qty, $qty)
                          ON DUPLICATE KEY UPDATE qty = qty + $qty, totalFound = totalFound + $qty");
}

function miningResources($connect, $managerId) {
  $list = [];
  $r = mysqli_query($connect, "SELECT gr.galaxyResource_ID, gr.Name, gr.sellPrice, COALESCE(j.qty, 0) AS qty
                               FROM galaxyresource gr LEFT JOIN gresourcejctmanager j ON j.galaxyResource_ID = gr.galaxyResource_ID AND j.spiritmanager_ID = ".(int)$managerId."
                               ORDER BY gr.galaxyResource_ID");
  while ($r && ($row = mysqli_fetch_assoc($r))) { $list[(int)$row['galaxyResource_ID']] = $row; }
  return $list;
}

// Material of a new tile: usually the one of a neighbour, else a weighted random one
function miningPickMaterial($connect, $worldId, $x, $y) {
  $r = mysqli_query($connect, "SELECT blockMaterial_ID FROM galaxymap WHERE galaxyworld_ID = ".(int)$worldId." AND galaxyStruct_ID = 0 AND blockMaterial_ID > 0
                               AND ((PosX = ".($x - 1)." AND PosY = $y) OR (PosX = ".($x + 1)." AND PosY = $y) OR (PosX = $x AND PosY = ".($y - 1).") OR (PosX = $x AND PosY = ".($y + 1)."))");
  $near = [];
  while ($r && ($row = mysqli_fetch_row($r))) { $near[] = (int)$row[0]; }
  if ($near && mt_rand(1, 100) <= MINE_SAME_MATERIAL) { return $near[array_rand($near)]; }
  $roll = mt_rand(1, array_sum(MINE_MATERIALS));
  foreach (MINE_MATERIALS as $id => $w) { if (($roll -= $w) <= 0) { return $id; } }
  return 1;
}

// Can the tile be scanned: next to an uncovered tile, and not uncovered itself.
// Fixed map: the tile exists in the map but is not scanned yet. Generated map: the tile does not exist yet.
function miningCanScan($connect, $worldId, $x, $y, $generate = false) {
  $tile = miningTile($connect, $worldId, $x, $y);
  if ($generate ? $tile : (!$tile || (int)$tile['scanned'] == 1)) { return false; }
  $r = mysqli_query($connect, "SELECT 1 FROM galaxymap WHERE galaxyworld_ID = ".(int)$worldId." AND scanned = 1
                               AND ((PosX = ".($x - 1)." AND PosY = $y) OR (PosX = ".($x + 1)." AND PosY = $y) OR (PosX = $x AND PosY = ".($y - 1).") OR (PosX = $x AND PosY = ".($y + 1).")) LIMIT 1");
  return $r && mysqli_num_rows($r) > 0;
}

// Returns [message, ok]
function miningScan($connect, $managerId, $worldId, $x, $y, $generate = false) {
  if (!miningCanScan($connect, $worldId, $x, $y, $generate)) { return ['You can only scan a space next to an uncovered one.', false]; }
  if (!spendEnergy($connect, $managerId, MINE_ENERGY_SCAN)) { return ['Not enough energy: a scan costs '.MINE_ENERGY_SCAN.'.', false]; }
  $names = [0 => 'Void', 1 => 'Grass', 2 => 'Dirt', 3 => 'Stone', 4 => 'Water', 5 => 'Sand', 6 => 'Forest'];
  if ($generate) {
    $mat = miningPickMaterial($connect, $worldId, $x, $y);
    $digs = 0;   // a scouted space is never dug
    mysqli_query($connect, "INSERT INTO galaxymap (galaxyworld_ID, PosX, PosY, tierLevel, galaxyStruct_ID, galaxyLoot_ID, SpiritManager_ID, blockMaterial_ID, digsLeft, scanned)
                            SELECT ".(int)$worldId.", $x, $y, 1, 0, 0, ".(int)$managerId.", $mat, $digs, 1 FROM DUAL
                            WHERE NOT EXISTS (SELECT 1 FROM galaxymap WHERE galaxyworld_ID = ".(int)$worldId." AND PosX = $x AND PosY = $y)");
  } else {
    $tile = miningTile($connect, $worldId, $x, $y);
    $mat = (int)$tile['blockMaterial_ID']; $digs = (int)$tile['digsLeft'];
    mysqli_query($connect, "UPDATE galaxymap SET scanned = 1, SpiritManager_ID = ".(int)$managerId." WHERE galaxymap_ID = ".(int)$tile['galaxymap_ID']." AND scanned = 0");
  }
  if (mysqli_affected_rows($connect) < 1) {   // somebody scanned it at the same time: give the energy back
    mysqli_query($connect, "UPDATE spiritmanager SET nbEnergy = LEAST(nbEnergy + ".MINE_ENERGY_SCAN.", ".(energyMaxReady($connect) ? "maxEnergy" : ENERGY_MAX).") WHERE SpiritManager_ID = ".(int)$managerId);
    return ['Someone just scanned this space.', false];
  }
  addSkillExp($managerId, 11, 'Scan', $connect);
  return ['Scanned: '.($names[$mat] ?? 'Unknown').($digs > 0 ? ', you can dig here.' : '.'), true];
}

function miningDig($connect, $managerId, $worldId, $x, $y) {
  $tile = miningTile($connect, $worldId, $x, $y);
  if (!$tile || (int)$tile['scanned'] != 1 || (int)$tile['galaxyStruct_ID'] > 0 || !miningDiggable($worldId, $tile['blockMaterial_ID'])) { return ['There is nothing to dig here.', false]; }
  if ((int)$tile['digsLeft'] < 1) { return ['This space is empty.', false]; }
  if (!spendEnergy($connect, $managerId, MINE_ENERGY_DIG)) { return ['Not enough energy: a dig costs '.MINE_ENERGY_DIG.'.', false]; }
  mysqli_query($connect, "UPDATE galaxymap SET digsLeft = digsLeft - 1 WHERE galaxymap_ID = ".(int)$tile['galaxymap_ID']." AND digsLeft > 0");
  if (mysqli_affected_rows($connect) < 1) {
    mysqli_query($connect, "UPDATE spiritmanager SET nbEnergy = LEAST(nbEnergy + ".MINE_ENERGY_DIG.", ".(energyMaxReady($connect) ? "maxEnergy" : ENERGY_MAX).") WHERE SpiritManager_ID = ".(int)$managerId);
    return ['This space is empty.', false];
  }
  $mat = (int)$tile['blockMaterial_ID'];
  $base = ($mat == MINE_MAT_STONE) ? MINE_RES_ROCK : MINE_RES_DIRT;
  miningAddResource($connect, $managerId, $base, 1);
  $msg = 'You dug 1 '.($base == MINE_RES_ROCK ? 'Rock' : 'Dirt');
  if (mt_rand(1, 100) <= (MINE_IRON_CHANCE[$mat] ?? 0)) { miningAddResource($connect, $managerId, MINE_RES_IRON, 1); $msg .= ' and found 1 Iron Ore!'; } else { $msg .= '.'; }
  addSkillExp($managerId, MINE_SKILL_ID, 'Mining', $connect);
  return [$msg, true];
}

// Sells everything of one resource (or of all when $resId is 0)
function miningSell($connect, $managerId, $resId) {
  $total = 0; $nb = 0;
  foreach (miningResources($connect, $managerId) as $id => $res) {
    if (($resId && $id != $resId) || (int)$res['qty'] < 1) { continue; }
    mysqli_query($connect, "UPDATE gresourcejctmanager SET qty = 0 WHERE spiritmanager_ID = ".(int)$managerId." AND galaxyResource_ID = $id AND qty = ".(int)$res['qty']);
    if (mysqli_affected_rows($connect) < 1) { continue; }
    $total += (int)$res['qty'] * (int)$res['sellPrice']; $nb += (int)$res['qty'];
  }
  if ($total < 1) { return ['Nothing to sell.', false]; }
  mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $total, DateUpdated = NOW() WHERE SpiritManager_ID = ".(int)$managerId);
  return ["Sold $nb resources for $total credits.", true];
}

function miningHandle($connect) {
  if (!isset($_POST['miningAction']) || !isset($_SESSION['ManagerId'])) { return; }
  $managerId = (int)$_SESSION['ManagerId'];
  $worldId = (int)($_POST['mapId'] ?? 0);
  if (!miningWorldValid($connect, $worldId)) { $worldId = 0; }
  $x = (int)($_POST['x'] ?? 0); $y = (int)($_POST['y'] ?? 0);
  $back = 'galaxymap.php?mapId='.$worldId.'&x='.$x.'&y='.$y;
  if (!miningReady($connect) || !$worldId) { $_SESSION['toast'] = 'This map is not set up yet: run sql/run_all_migrations.sql on the database.'; header('Location: story.php'); exit; }
  if ($_POST['miningAction'] == 'scan') { list($msg) = miningScan($connect, $managerId, $worldId, $x, $y, miningIsGenerated($worldId)); }
  elseif ($_POST['miningAction'] == 'dig') { list($msg) = miningDig($connect, $managerId, $worldId, $x, $y); }
  elseif ($_POST['miningAction'] == 'sell') { list($msg) = miningSell($connect, $managerId, (int)($_POST['resId'] ?? 0)); }
  else { return; }
  $_SESSION['toast'] = $msg;
  header('Location: '.$back); exit;
}

/* --- Display -------------------------------------------------------------------------------------------------------- */

// Fog of the map (shared by all players). Per existing tile:
//   clear  = scanned: everything is known
//   seen   = not scanned, in range 1 of a space a PLAYER scanned: the fog is cleared, the digs left are shown
//   fog    = not scanned, in range 2 of a scanned space: only the surface (the material) is shown
//   hidden = further away
function miningStates($tiles, $generated = false) {
  $states = [];
  foreach ($tiles as $key => $t) { if ((int)$t['scanned'] == 1) { $states[$key] = 'clear'; } }
  if ($generated) { return $states; }   // no fog: the unknown spaces do not exist yet
  $clearKeys = array_keys($states);
  foreach ($clearKeys as $key) {
    $t = $tiles[$key];
    $byPlayer = ((int)$t['SpiritManager_ID'] > 0);
    for ($dx = -1; $dx <= 1; $dx++) {
      for ($dy = -1; $dy <= 1; $dy++) {
        $nk = ((int)$t['PosX'] + $dx).','.((int)$t['PosY'] + $dy);
        if (!isset($tiles[$nk]) || isset($states[$nk]) && $states[$nk] === 'clear') { continue; }
        $near = (abs($dx) <= 1 && abs($dy) <= 1);
        if ($near && $byPlayer) { $states[$nk] = 'seen'; }
        elseif (!isset($states[$nk])) { $states[$nk] = 'fog'; }
      }
    }
  }
  return $states;
}

function miningLoadTiles($connect, $worldId) {
  $tiles = [];
  $r = mysqli_query($connect, "SELECT gm.PosX, gm.PosY, gm.scanned, gm.SpiritManager_ID, gm.galaxyStruct_ID, gm.blockMaterial_ID, gm.digsLeft, gs.structAbrv, bm.mapColor, bm.Title
                               FROM galaxymap gm LEFT JOIN galaxystruct gs ON gs.galaxyStruct_ID = gm.galaxyStruct_ID LEFT JOIN blockmaterial bm ON bm.blockMaterial_ID = gm.blockMaterial_ID
                               WHERE gm.galaxyworld_ID = ".(int)$worldId." AND gm.Active = 1");
  while ($r && ($t = mysqli_fetch_assoc($r))) { $tiles[$t['PosX'].','.$t['PosY']] = $t; }
  return $tiles;
}

// Map of the world: scanned tiles in the color of their material, around them the fog (see miningStates); click one to act on it.
function miningMapHtml($connect, $managerId, $worldId, $selX, $selY, $hasSel) {
  $tiles = miningLoadTiles($connect, $worldId);
  $gen = miningIsGenerated($worldId);
  $states = miningStates($tiles, $gen);
  if (!$states) { return '<p class="taskDescr">This map is empty.</p>'; }
  // generated map: the spaces next to a scanned one can be scanned, they are shown as unknown spaces
  $frontier = [];
  if ($gen) {
    foreach ($tiles as $t) {
      foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as $d) {
        $nk = ((int)$t['PosX'] + $d[0]).','.((int)$t['PosY'] + $d[1]);
        if (!isset($tiles[$nk])) { $frontier[$nk] = [(int)$t['PosX'] + $d[0], (int)$t['PosY'] + $d[1]]; }
      }
    }
  }
  $minX = 0; $maxX = 0; $minY = 0; $maxY = 0;
  foreach ($frontier as $f) {
    $minX = min($minX, $f[0]); $maxX = max($maxX, $f[0]); $minY = min($minY, $f[1]); $maxY = max($maxY, $f[1]);
  }
  foreach ($tiles as $t) {   // the whole map: what is out of sight is shown as dark unknown spaces
    $minX = min($minX, (int)$t['PosX']); $maxX = max($maxX, (int)$t['PosX']);
    $minY = min($minY, (int)$t['PosY']); $maxY = max($maxY, (int)$t['PosY']);
  }
  $cols = $maxX - $minX + 1;
  $html = '<div class="mineMap" style="--cols:'.$cols.'">';
  for ($y = $maxY; $y >= $minY; $y--) {
    for ($x = $minX; $x <= $maxX; $x++) {
      $key = $x.','.$y;
      if (isset($frontier[$key])) {
        $sel = ($hasSel && $x == $selX && $y == $selY) ? ' sel' : '';
        $html .= '<a class="mineTile frontier'.$sel.'" href="galaxymap.php?mapId='.(int)$worldId.'&x='.$x.'&y='.$y.'" title="Unknown space"><span>?</span></a>'; continue;
      }
      if (!isset($tiles[$key])) { $html .= '<span class="mineTile void"></span>'; continue; }
      if (empty($states[$key])) { $html .= '<span class="mineTile unknown"><span>?</span></span>'; continue; }
      $t = $tiles[$key];
      $st = $states[$key];
      $sel = ($hasSel && $x == $selX && $y == $selY) ? ' sel' : '';
      $href = 'galaxymap.php?mapId='.(int)$worldId.'&x='.$x.'&y='.$y;
      $color = 'background:#'.htmlspecialchars($t['mapColor'] ?? '444').'"';
      $dig = miningDiggable($worldId, $t['blockMaterial_ID']);
      if ($st === 'fog') { $html .= '<a class="mineTile fog'.$sel.'" href="'.$href.'" style="'.$color.' title="Fog"><span>?</span></a>'; continue; }
      if ($st === 'seen') { $html .= '<a class="mineTile seen'.$sel.'" href="'.$href.'" style="'.$color.' title="'.htmlspecialchars($t['Title'] ?? '').'">'.($dig ? '<span>'.(int)$t['digsLeft'].'</span>' : '').'</a>'; continue; }
      if ((int)$t['galaxyStruct_ID'] > 0) { $html .= '<a class="mineTile base'.$sel.'" href="'.$href.'">'.htmlspecialchars($t['structAbrv'] ?? 'B').'</a>'; continue; }
      $left = (int)$t['digsLeft'];
      $html .= '<a class="mineTile'.$sel.($dig && $left < 1 ? ' empty' : '').'" href="'.$href.'" style="'.$color.' title="'.htmlspecialchars($t['Title'] ?? '').'">'
             . ($dig ? '<span>'.$left.'</span>' : '').'</a>';
    }
  }
  return $html.'</div>';
}

// Action panel of the selected tile + the player's resources
function miningPanelHtml($connect, $managerId, $worldId, $x, $y, $hasSel) {
  $energy = regenEnergy($connect, $managerId);
  $bolt = '<svg class="hudIcon energyIcon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13 2 4 14h7l-2 8 11-13h-7z"/></svg>';   // same icon as the energy in the top bar
  $html = '<div class="mineSide"><div class="mineStats"><span><i>Energy</i><b>'.$bolt.(int)$energy['energy'].' / '.(int)$energy['max'].'</b></span><span><i>Scan</i><b>'.$bolt.MINE_ENERGY_SCAN.'</b></span>'.(miningIsGenerated($worldId) ? '' : '<span><i>Dig</i><b>'.$bolt.MINE_ENERGY_DIG.'</b></span>').'</div>';
  if ($hasSel) {
    $t = miningTile($connect, $worldId, $x, $y);
    $gen = miningIsGenerated($worldId);
    $form = function($action, $label) use ($x, $y, $worldId) {
      return '<form method="post" action="" class="formStyle"><input type="hidden" name="mapId" value="'.(int)$worldId.'"><input type="hidden" name="miningAction" value="'.$action.'"><input type="hidden" name="x" value="'.$x.'"><input type="hidden" name="y" value="'.$y.'"><button type="submit" class="button1 small">'.$label.'</button></form>';
    };
    $html .= '<h3>Space '.$x.', '.$y.'</h3>';
    if ($t) {
      $mat = (int)$t['blockMaterial_ID'];
      if ((int)$t['scanned'] != 1) {
        $st = miningStates(miningLoadTiles($connect, $worldId), $gen)[$x.','.$y] ?? 'hidden';
        if ($st === 'seen') { $html .= '<p class="taskDescr"><b>'.htmlspecialchars($t['materialName'] ?? 'Unknown').'</b> &middot; <b>'.(int)$t['digsLeft'].'</b> digs. Scan to dig.</p>'; }
        else { $html .= '<p class="taskDescr"><b>Fog</b> &middot; <b>'.htmlspecialchars($t['materialName'] ?? 'Unknown').'</b> on the surface.</p>'; }
        $html .= miningCanScan($connect, $worldId, $x, $y) ? $form('scan', 'Scan ('.MINE_ENERGY_SCAN.' energy)') : '<p class="taskDescr">Too far: scan next to a <b>clear</b> space.</p>';
      }
      elseif ((int)$t['galaxyStruct_ID'] > 0) { $html .= '<p class="taskDescr">Base.</p>'; }
      elseif (miningDiggable($worldId, $mat)) {
        $html .= '<p class="taskDescr"><b>'.htmlspecialchars($t['materialName']).'</b> &middot; <b>'.(int)$t['digsLeft'].'</b> digs left'.(isset(MINE_IRON_CHANCE[$mat]) ? ' &middot; iron ore <b>'.MINE_IRON_CHANCE[$mat].'%</b>' : '').'</p>'
               . ((int)$t['digsLeft'] > 0 ? $form('dig', 'Dig ('.MINE_ENERGY_DIG.' energy)') : '<p class="taskDescr">Empty.</p>');
      } else { $html .= '<p class="taskDescr"><b>'.htmlspecialchars($t['materialName'] ?? 'Unknown').'</b>'.($gen ? '' : ': nothing to dig').'.</p>'; }
    } elseif ($gen && miningCanScan($connect, $worldId, $x, $y, true)) { $html .= '<p class="taskDescr"><b>Unknown space</b>. Scan it to find out what is here.</p>'.$form('scan', 'Scan ('.MINE_ENERGY_SCAN.' energy)'); }
    else { $html .= '<p class="taskDescr">Nothing here.</p>'; }
  } else {
    $html .= miningIsGenerated($worldId)
      ? '<p class="taskDescr"><b>Scan</b> a <b>?</b> next to the map to find out what is there. Scouting is for exploring: nothing can be dug here.</p>'
      : '<p class="taskDescr"><b>Scan</b> clears the fog in range <b>1</b>. <b>Dig</b> green (Grass), brown (Dirt) and grey (Stone). The number is the digs left.</p>';
  }
  if (miningIsGenerated($worldId)) { return $html.'</div>'; }   // Golra Scouting does not dig: no resources to show or sell
  $html .= '<h3>Resources</h3><div class="cList">';
  foreach (miningResources($connect, $managerId) as $id => $res) {
    $html .= '<div class="cRow"><span class="cMain"><b>'.htmlspecialchars($res['Name']).'</b><span class="cSub">'.(int)$res['sellPrice'].' cr each</span></span><span class="cPts"><b>'.(int)$res['qty'].'</b></span></div>';
  }
  $html .= '</div><form method="post" action="" class="formStyle mineSell"><input type="hidden" name="mapId" value="'.(int)$worldId.'"><input type="hidden" name="miningAction" value="sell"><input type="hidden" name="resId" value="0">
            <input type="hidden" name="x" value="'.(int)$x.'"><input type="hidden" name="y" value="'.(int)$y.'"><button type="submit" class="button1 small">Sell everything</button></form></div>';
  return $html;
}
