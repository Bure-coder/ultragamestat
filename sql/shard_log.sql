-- Shards an admin sends to a supporter from the survey overview (indexLive.php).
-- kind: 'lore' (galaxylore), 'npc' (galaxynpc) or 'card' (galaxycard, hero shards); target_ID is that table's id.
-- seen = 0 until the player was told (a toast on the next page).
CREATE TABLE IF NOT EXISTS `shardlog` (
  `shardlog_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL COMMENT 'player who got the shards',
  `sentBy_ID` int(11) NOT NULL COMMENT 'admin who sent them',
  `surveyChoice_ID` int(11) NOT NULL DEFAULT 0,
  `kind` varchar(10) NOT NULL DEFAULT 'lore',
  `target_ID` int(11) NOT NULL DEFAULT 0,
  `nbShard` int(11) NOT NULL DEFAULT 1,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`shardlog_ID`),
  KEY `idx_shardlog_player` (`spiritmanager_ID`, `seen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- If the first version of this table already exists (it had galaxylore_ID instead), run these instead:
-- ALTER TABLE `shardlog` ADD COLUMN `kind` varchar(10) NOT NULL DEFAULT 'lore' AFTER `surveyChoice_ID`, ADD COLUMN `target_ID` int(11) NOT NULL DEFAULT 0 AFTER `kind`;
-- UPDATE `shardlog` SET `target_ID` = `galaxylore_ID`;
-- ALTER TABLE `shardlog` DROP COLUMN `galaxylore_ID`;
