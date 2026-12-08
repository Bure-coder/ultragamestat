-- Shards an admin sends to a supporter from the survey overview (indexLive.php).
-- seen = 0 until the player was told (a toast on the next page).
CREATE TABLE IF NOT EXISTS `shardlog` (
  `shardlog_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL COMMENT 'player who got the shards',
  `sentBy_ID` int(11) NOT NULL COMMENT 'admin who sent them',
  `surveyChoice_ID` int(11) NOT NULL DEFAULT 0,
  `galaxylore_ID` int(11) NOT NULL,
  `nbShard` int(11) NOT NULL DEFAULT 1,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`shardlog_ID`),
  KEY `idx_shardlog_player` (`spiritmanager_ID`, `seen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
