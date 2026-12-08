<?php
/* Shards sent by an admin (survey overview on indexLive.php): logged in shardlog (sql/shard_log.sql) and announced
   once to the player as a toast on their next page. Both do nothing until the table exists. */

function shardLogReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $r = mysqli_query($connect, "SHOW TABLES LIKE 'shardlog'");
    $ready = ($r && mysqli_num_rows($r) > 0);
  }
  return $ready;
}

function shardLogAdd($connect, $toId, $sentById, $choiceId, $loreId, $nbShard) {
  if (!shardLogReady($connect)) { return; }
  mysqli_query($connect, "INSERT INTO shardlog (`spiritmanager_ID`, `sentBy_ID`, `surveyChoice_ID`, `galaxylore_ID`, `nbShard`)
                          VALUES (".(int)$toId.", ".(int)$sentById.", ".(int)$choiceId.", ".(int)$loreId.", ".(int)$nbShard.")");
}

/* Shards waiting to be announced: one toast line for all of them */
if ( isset($_SESSION["ManagerId"]) && shardLogReady($connect) ){
  $shardManagerId = (int)$_SESSION["ManagerId"];
  $result = mysqli_query($connect, "SELECT l.shardlog_ID, l.nbShard, gl.Title FROM shardlog l
                                    LEFT JOIN galaxylore gl ON gl.galaxylore_ID = l.galaxylore_ID
                                    WHERE l.spiritmanager_ID = $shardManagerId AND l.seen = 0 ORDER BY l.shardlog_ID");
  $ids = []; $parts = [];
  while ($result && ($row = mysqli_fetch_assoc($result))) {
    $ids[] = (int)$row['shardlog_ID'];
    $parts[] = (int)$row['nbShard'].' '.($row['Title'] ?: 'Codex').' shard'.((int)$row['nbShard'] > 1 ? 's' : '');
  }
  if ( count($ids) ){
    mysqli_query($connect, "UPDATE shardlog SET seen = 1 WHERE shardlog_ID IN (".implode(',', $ids).")");
    $note = "A reward for your support: ".implode(', ', $parts).". Check your Codex.";
    $_SESSION["toast"] = empty($_SESSION["toast"]) ? $note : $_SESSION["toast"]." ".$note;
  }
}
