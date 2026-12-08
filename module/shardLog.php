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

// $kind: 'lore' (galaxylore), 'npc' (galaxynpc) or 'card' (galaxycard, hero shards); $targetId is that table's id
function shardLogAdd($connect, $toId, $sentById, $choiceId, $kind, $targetId, $nbShard, $targetName = '') {
  // the player finds it in the bell menu of the sticky bar (unread until opened)
  if ($targetName !== '' && function_exists('playerNoticeAdd')) {
    playerNoticeAdd($connect, $toId, 'shard', 'You received '.(int)$nbShard.' '.$targetName.' shard'.((int)$nbShard > 1 ? 's' : '').' for your support.', 0);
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
