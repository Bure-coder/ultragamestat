<?php
/* Golra digging job (tables in sql/golra_dig.sql). The map of a job's world (galaxymap rows with galaxyworld_ID > 0) is shared by all players:
   - Scan: reveals an unknown tile next to a known one (a tile row is created, with its material). Costs MINE_TOKENS token.
   - Dig: a Dirt or Stone tile gives 1 Dirt or 1 Rock, and a chance to find 1 Iron Ore. A tile can be dug MINE_DIGS times by everybody.
   - Resources are kept per player and sold for credits. Digging also gives Mining skill exp (galaxyskill 12). */

const MINE_TOKENS = 1;          // tokens per scan or dig
const MINE_DIGS = 5;            // digs in a new diggable tile
const MINE_MAT_DIRT = 2;
const MINE_MAT_STONE = 3;
const MINE_RES_DIRT = 1;
const MINE_RES_ROCK = 2;
const MINE_RES_IRON = 3;
const MINE_IRON_CHANCE = [MINE_MAT_DIRT => 8, MINE_MAT_STONE => 20];   // % per dig
const MINE_SKILL_ID = 12;
const MINE_SAME_MATERIAL = 65;  // % that a scanned tile has the material of a neighbour (makes patches)
const MINE_MATERIALS = [1 => 25, 2 => 30, 3 => 25, 4 => 5, 5 => 5, 6 => 10];   // material id => weight of a random tile

function miningReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $a = @mysqli_query($connect, "SHOW COLUMNS FROM galaxymap LIKE 'digsLeft'");
    $b = @mysqli_query($connect, "SHOW TABLES LIKE 'gresourcejctmanager'");
    $ready = ($a && mysqli_num_rows($a) > 0 && $b && mysqli_num_rows($b) > 0);
  }
  return $ready;
}

// The world of the active digging job (the job that has a galaxy map), or 0
function miningWorldId($connect) {
  $r = mysqli_query($connect, "SELECT galaxyworld_ID FROM galaxyjob WHERE Active = 1 AND galaxyworld_ID > 0 ORDER BY galaxyJob_ID LIMIT 1");
  $row = $r ? mysqli_fetch_row($r) : null;
  return $row ? (int)$row[0] : 0;
}

function miningTile($connect, $worldId, $x, $y) {
  $r = mysqli_query($connect, "SELECT gm.*, bm.Title AS materialName FROM galaxymap gm LEFT JOIN blockmaterial bm ON bm.blockMaterial_ID = gm.blockMaterial_ID
                               WHERE gm.galaxyworld_ID = ".(int)$worldId." AND gm.PosX = ".(int)$x." AND gm.PosY = ".(int)$y." LIMIT 1");
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

// Takes the tokens of an action. False when the player has not enough.
function miningSpendTokens($connect, $managerId) {
  mysqli_query($connect, "UPDATE spiritmanager SET nbToken = nbToken - ".MINE_TOKENS.", DateUpdated = NOW()
                          WHERE SpiritManager_ID = ".(int)$managerId." AND nbToken >= ".MINE_TOKENS);
  return mysqli_affected_rows($connect) > 0;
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

// Is a tile a scan target: unknown, and next to a known tile of the world
function miningCanScan($connect, $worldId, $x, $y) {
  if (miningTile($connect, $worldId, $x, $y)) { return false; }
  $r = mysqli_query($connect, "SELECT 1 FROM galaxymap WHERE galaxyworld_ID = ".(int)$worldId."
                               AND ((PosX = ".($x - 1)." AND PosY = $y) OR (PosX = ".($x + 1)." AND PosY = $y) OR (PosX = $x AND PosY = ".($y - 1).") OR (PosX = $x AND PosY = ".($y + 1).")) LIMIT 1");
  return $r && mysqli_num_rows($r) > 0;
}

// Returns [message, ok]
function miningScan($connect, $managerId, $worldId, $x, $y) {
  if (!miningCanScan($connect, $worldId, $x, $y)) { return ['You can only scan an unknown space next to a known one.', false]; }
  if (!miningSpendTokens($connect, $managerId)) { return ['Not enough tokens.', false]; }
  $mat = miningPickMaterial($connect, $worldId, $x, $y);
  $digs = in_array($mat, [MINE_MAT_DIRT, MINE_MAT_STONE]) ? MINE_DIGS : 0;
  mysqli_query($connect, "INSERT INTO galaxymap (galaxyworld_ID, PosX, PosY, tierLevel, galaxyStruct_ID, galaxyLoot_ID, SpiritManager_ID, blockMaterial_ID, digsLeft)
                          SELECT ".(int)$worldId.", $x, $y, 1, 0, 0, ".(int)$managerId.", $mat, $digs FROM DUAL
                          WHERE NOT EXISTS (SELECT 1 FROM galaxymap WHERE galaxyworld_ID = ".(int)$worldId." AND PosX = $x AND PosY = $y)");
  if (mysqli_affected_rows($connect) < 1) {   // somebody scanned it at the same time: give the token back
    mysqli_query($connect, "UPDATE spiritmanager SET nbToken = nbToken + ".MINE_TOKENS." WHERE SpiritManager_ID = ".(int)$managerId);
    return ['Someone just scanned this space.', false];
  }
  addSkillExp($managerId, 11, 'Scan', $connect);
  $names = [1 => 'Grass', 2 => 'Dirt', 3 => 'Stone', 4 => 'Water', 5 => 'Sand', 6 => 'Forest'];
  return ['Scanned: '.$names[$mat].($digs ? ' you can dig here.' : '.'), true];
}

function miningDig($connect, $managerId, $worldId, $x, $y) {
  $tile = miningTile($connect, $worldId, $x, $y);
  if (!$tile || (int)$tile['galaxyStruct_ID'] > 0 || !in_array((int)$tile['blockMaterial_ID'], [MINE_MAT_DIRT, MINE_MAT_STONE])) { return ['There is nothing to dig here.', false]; }
  if ((int)$tile['digsLeft'] < 1) { return ['This space is empty.', false]; }
  if (!miningSpendTokens($connect, $managerId)) { return ['Not enough tokens.', false]; }
  mysqli_query($connect, "UPDATE galaxymap SET digsLeft = digsLeft - 1 WHERE galaxymap_ID = ".(int)$tile['galaxymap_ID']." AND digsLeft > 0");
  if (mysqli_affected_rows($connect) < 1) {
    mysqli_query($connect, "UPDATE spiritmanager SET nbToken = nbToken + ".MINE_TOKENS." WHERE SpiritManager_ID = ".(int)$managerId);
    return ['This space is empty.', false];
  }
  $mat = (int)$tile['blockMaterial_ID'];
  $base = ($mat == MINE_MAT_STONE) ? MINE_RES_ROCK : MINE_RES_DIRT;
  miningAddResource($connect, $managerId, $base, 1);
  $msg = 'You dug 1 '.($base == MINE_RES_ROCK ? 'Rock' : 'Dirt');
  if (mt_rand(1, 100) <= MINE_IRON_CHANCE[$mat]) { miningAddResource($connect, $managerId, MINE_RES_IRON, 1); $msg .= ' and found 1 Iron Ore!'; } else { $msg .= '.'; }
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
  $worldId = miningWorldId($connect);
  $x = (int)($_POST['x'] ?? 0); $y = (int)($_POST['y'] ?? 0);
  $back = 'galaxymap.php?mapId='.$worldId.'&x='.$x.'&y='.$y;
  if (!miningReady($connect) || !$worldId) { $_SESSION['toast'] = 'The digging job is not set up yet: run sql/golra_dig.sql on the database.'; header('Location: story.php'); exit; }
  if ($_POST['miningAction'] == 'scan') { list($msg) = miningScan($connect, $managerId, $worldId, $x, $y); }
  elseif ($_POST['miningAction'] == 'dig') { list($msg) = miningDig($connect, $managerId, $worldId, $x, $y); }
  elseif ($_POST['miningAction'] == 'sell') { list($msg) = miningSell($connect, $managerId, (int)($_POST['resId'] ?? 0)); }
  else { return; }
  $_SESSION['toast'] = $msg;
  header('Location: '.$back); exit;
}

/* --- Display -------------------------------------------------------------------------------------------------------- */

// Map of the world: known tiles in the color of their material, the spaces that can be scanned as "?"; click one to act on it
function miningMapHtml($connect, $managerId, $worldId, $selX, $selY, $hasSel) {
  $tiles = []; $minX = 0; $maxX = 0; $minY = 0; $maxY = 0;
  $r = mysqli_query($connect, "SELECT gm.PosX, gm.PosY, gm.galaxyStruct_ID, gm.blockMaterial_ID, gm.digsLeft, gs.structAbrv, bm.mapColor, bm.Title
                               FROM galaxymap gm LEFT JOIN galaxystruct gs ON gs.galaxyStruct_ID = gm.galaxyStruct_ID LEFT JOIN blockmaterial bm ON bm.blockMaterial_ID = gm.blockMaterial_ID
                               WHERE gm.galaxyworld_ID = ".(int)$worldId." AND gm.Active = 1");
  while ($r && ($t = mysqli_fetch_assoc($r))) {
    $tiles[$t['PosX'].','.$t['PosY']] = $t;
    $minX = min($minX, (int)$t['PosX']); $maxX = max($maxX, (int)$t['PosX']); $minY = min($minY, (int)$t['PosY']); $maxY = max($maxY, (int)$t['PosY']);
  }
  $minX -= 1; $maxX += 1; $minY -= 1; $maxY += 1;
  $cols = $maxX - $minX + 1;
  $html = '<div class="mineMap" style="--cols:'.$cols.'">';
  for ($y = $maxY; $y >= $minY; $y--) {
    for ($x = $minX; $x <= $maxX; $x++) {
      $t = $tiles[$x.','.$y] ?? null;
      $sel = ($hasSel && $x == $selX && $y == $selY) ? ' sel' : '';
      $href = 'galaxymap.php?mapId='.(int)$worldId.'&x='.$x.'&y='.$y;
      if ($t) {
        if ((int)$t['galaxyStruct_ID'] > 0) { $html .= '<a class="mineTile base'.$sel.'" href="'.$href.'" title="'.htmlspecialchars($t['structAbrv'] ?? '').'">'.htmlspecialchars($t['structAbrv'] ?? 'B').'</a>'; continue; }
        $left = (int)$t['digsLeft'];
        $dig = in_array((int)$t['blockMaterial_ID'], [MINE_MAT_DIRT, MINE_MAT_STONE]);
        $html .= '<a class="mineTile'.$sel.($dig && $left < 1 ? ' empty' : '').'" href="'.$href.'" style="background:#'.htmlspecialchars($t['mapColor'] ?? '444').'" title="'.htmlspecialchars($t['Title'] ?? '').'">'
               . ($dig ? '<span>'.$left.'</span>' : '').'</a>';
      } elseif (miningCanScan($connect, $worldId, $x, $y)) {
        $html .= '<a class="mineTile unknown'.$sel.'" href="'.$href.'" title="Scan">?</a>';
      } else {
        $html .= '<span class="mineTile void"></span>';
      }
    }
  }
  return $html.'</div>';
}

// Action panel of the selected tile + the player's resources
function miningPanelHtml($connect, $managerId, $worldId, $x, $y, $hasSel) {
  $tokens = (int)(mysqli_fetch_row(mysqli_query($connect, "SELECT nbToken FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId))[0] ?? 0);
  $html = '<div class="mineSide"><p class="taskDescr">Tokens: <b>'.$tokens.'</b>. Scan or dig costs '.MINE_TOKENS.' token.</p>';
  if ($hasSel) {
    $t = miningTile($connect, $worldId, $x, $y);
    $form = function($action, $label) use ($x, $y) {
      return '<form method="post" action="" class="formStyle"><input type="hidden" name="miningAction" value="'.$action.'"><input type="hidden" name="x" value="'.$x.'"><input type="hidden" name="y" value="'.$y.'"><button type="submit" class="button1 small">'.$label.'</button></form>';
    };
    $html .= '<h3>Space '.$x.', '.$y.'</h3>';
    if ($t) {
      $mat = (int)$t['blockMaterial_ID'];
      if ((int)$t['galaxyStruct_ID'] > 0) { $html .= '<p class="taskDescr">Base.</p>'; }
      elseif (in_array($mat, [MINE_MAT_DIRT, MINE_MAT_STONE])) {
        $html .= '<p class="taskDescr">'.htmlspecialchars($t['materialName']).' &middot; '.(int)$t['digsLeft'].' digs left &middot; iron ore chance '.MINE_IRON_CHANCE[$mat].'%.</p>'
               . ((int)$t['digsLeft'] > 0 ? $form('dig', 'Dig') : '<p class="taskDescr">Empty.</p>');
      } else { $html .= '<p class="taskDescr">'.htmlspecialchars($t['materialName'] ?? 'Unknown').': nothing to dig here.</p>'; }
    } elseif (miningCanScan($connect, $worldId, $x, $y)) {
      $html .= '<p class="taskDescr">Unknown space.</p>'.$form('scan', 'Scan');
    } else { $html .= '<p class="taskDescr">Too far: scan the spaces next to known ones first.</p>'; }
  } else {
    $html .= '<p class="taskDescr">Pick a space: <b>?</b> can be scanned, brown (dirt) and grey (stone) spaces can be dug. The number is the digs left.</p>';
  }
  $html .= '<h3>Resources</h3><div class="cList">';
  foreach (miningResources($connect, $managerId) as $id => $res) {
    $html .= '<div class="cRow"><span class="cMain"><b>'.htmlspecialchars($res['Name']).'</b><span class="cSub">'.(int)$res['sellPrice'].' cr each</span></span><span class="cPts"><b>'.(int)$res['qty'].'</b></span></div>';
  }
  $html .= '</div><form method="post" action="" class="formStyle"><input type="hidden" name="miningAction" value="sell"><input type="hidden" name="resId" value="0">
            <input type="hidden" name="x" value="'.(int)$x.'"><input type="hidden" name="y" value="'.(int)$y.'"><button type="submit" class="button1 small">Sell everything</button></form></div>';
  return $html;
}
