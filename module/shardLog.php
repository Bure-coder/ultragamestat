<?php
/* Shards sent by an admin (survey overview on indexLive.php): logged in shardlog (sql/shard_log.sql) and announced
   once to the player as a toast on their next page. Both do nothing until the table exists. */

function shardLogReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $r = mysqli_query($connect, "SHOW COLUMNS FROM shardlog LIKE 'target_ID'");   // table and the kind/target columns of sql/shard_log.sql
    $ready = ($r && mysqli_num_rows($r) > 0);
  }
  return $ready;
}

// Gives shards: 'lore' (Codex intel shards), 'npc' (NPC shards) or 'card' (hero shards). $targetId is that table's id.
// Returns what the result window shows: ['name', 'sub', 'img', 'before', 'after'] (shard counts of the player), or null if nothing was given.
function grantShardReward($connect, $toId, $kind, $targetId, $nbShard) {
  $toId = (int)$toId; $targetId = (int)$targetId; $nbShard = max(1, (int)$nbShard);
  $one = function ($sql, $col) use ($connect) { $r = mysqli_query($connect, $sql); $row = $r ? mysqli_fetch_assoc($r) : null; return $row ? (int)$row[$col] : 0; };

  if ($kind === 'lore') {
    $chain = probeLoreChain($connect, $targetId);   // the entry and its higher tiers share the shards
    if (!$chain) { return null; }
    $ids = implode(',', array_column($chain, 0));
    $count = fn() => $one("SELECT COALESCE(SUM(NbShard), 0) AS n FROM glorejctmanager WHERE spiritmanager_ID = $toId AND galaxylore_ID IN ($ids)", 'n');
    $before = $count();
    probeGrantShards($connect, $toId, $targetId, $nbShard);
    $r = mysqli_query($connect, "SELECT Title FROM galaxylore WHERE galaxylore_ID = $targetId");
    $t = $r ? mysqli_fetch_assoc($r) : null;
    return ['name' => $t ? $t['Title'] : 'Codex', 'sub' => 'Codex intel', 'img' => '', 'before' => $before, 'after' => $count()];
  }

  if ($kind === 'npc') {
    $r = mysqli_query($connect, "SELECT galaxynpc_ID, tierLevel, Dmg, Stamina, npcName FROM galaxynpc WHERE galaxynpc_ID = $targetId");
    $npc = $r ? mysqli_fetch_assoc($r) : null;
    if (!$npc) { return null; }
    $count = fn() => $one("SELECT shardQty FROM gnpcjctmanager WHERE galaxynpc_ID = $targetId AND spiritmanager_ID = $toId", 'shardQty');
    $before = $count();
    giveNpcShards($connect, $toId, $npc, $nbShard);
    return ['name' => $npc['npcName'], 'sub' => 'NPC shards', 'img' => 'DATA/NPC/'.$targetId.'_tn.png', 'before' => $before, 'after' => $count()];
  }

  if ($kind === 'card') {
    $r = mysqli_query($connect, "SELECT cardName FROM galaxycard WHERE galaxycard_ID = $targetId");
    $card = $r ? mysqli_fetch_assoc($r) : null;
    if (!$card) { return null; }
    $count = fn() => $one("SELECT Qty FROM gshardjctmanager WHERE galaxyshard_ID = $targetId AND spiritmanager_ID = $toId", 'Qty');
    $before = $count();
    mysqli_query($connect, "UPDATE gshardjctmanager SET Qty = Qty + $nbShard, totalClaim = totalClaim + 1, DateLastClaim = NOW() WHERE galaxyshard_ID = $targetId AND spiritmanager_ID = $toId");
    if (mysqli_affected_rows($connect) < 1) {
      mysqli_query($connect, "INSERT INTO gshardjctmanager (`galaxyshard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`) VALUES ('$targetId', '$toId', $nbShard, 1)");
    }
    return ['name' => $card['cardName'], 'sub' => 'Hero shards', 'img' => 'DATA/CARD/'.$targetId.'_tn.jpg', 'before' => $before, 'after' => $count()];
  }
  return null;
}

// Logs a shard sent by an admin. $pending = true: the shards are NOT given yet, the notice in the player's bell menu gives them when opened.
// $kind: 'lore' (galaxylore), 'npc' (galaxynpc) or 'card' (galaxycard); $targetId is that table's id.
function shardLogAdd($connect, $toId, $sentById, $choiceId, $kind, $targetId, $nbShard, $targetName = '', $pending = false) {
  // the player finds it in the bell menu of the sticky bar (unread until opened)
  if ($targetName !== '' && function_exists('playerNoticeAdd')) {
    playerNoticeAdd($connect, $toId, 'shard', 'Reward for your support: '.(int)$nbShard.' '.$targetName.' shard'.((int)$nbShard > 1 ? 's' : '').'.', 0,
                    $pending ? [$kind, $targetId, $nbShard] : null);
  }
  if (!shardLogReady($connect)) { return; }
  $kind = mysqli_real_escape_string($connect, $kind);
  mysqli_query($connect, "INSERT INTO shardlog (`spiritmanager_ID`, `sentBy_ID`, `surveyChoice_ID`, `kind`, `target_ID`, `nbShard`)
                          VALUES (".(int)$toId.", ".(int)$sentById.", ".(int)$choiceId.", '$kind', ".(int)$targetId.", ".(int)$nbShard.")");
}

/* Shards waiting to be announced: one toast line for all of them */
if ( isset($_SESSION["ManagerId"]) && shardLogReady($connect) && !playerNoticeReady($connect) ){   // with the bell menu, shards wait there instead
  $shardManagerId = (int)$_SESSION["ManagerId"];
  $result = mysqli_query($connect, "SELECT l.shardlog_ID, l.nbShard, COALESCE(gl.Title, gn.npcName, gc.cardName) AS Title FROM shardlog l
                                    LEFT JOIN galaxylore gl ON l.kind = 'lore' AND gl.galaxylore_ID = l.target_ID
                                    LEFT JOIN galaxynpc gn ON l.kind = 'npc' AND gn.galaxynpc_ID = l.target_ID
                                    LEFT JOIN galaxycard gc ON l.kind = 'card' AND gc.galaxycard_ID = l.target_ID
                                    WHERE l.spiritmanager_ID = $shardManagerId AND l.seen = 0 ORDER BY l.shardlog_ID");
  $ids = []; $parts = [];
  while ($result && ($row = mysqli_fetch_assoc($result))) {
    $ids[] = (int)$row['shardlog_ID'];
    $parts[] = (int)$row['nbShard'].' '.($row['Title'] ?: 'Codex').' shard'.((int)$row['nbShard'] > 1 ? 's' : '');
  }
  if ( count($ids) ){
    mysqli_query($connect, "UPDATE shardlog SET seen = 1 WHERE shardlog_ID IN (".implode(',', $ids).")");
    $note = "A reward for your support: ".implode(', ', $parts).". Check your collection.";
    $_SESSION["toast"] = empty($_SESSION["toast"]) ? $note : $_SESSION["toast"]." ".$note;
  }
}
