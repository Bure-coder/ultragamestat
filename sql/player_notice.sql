-- Player notices: the list behind the bell in the sticky header (module/playerNotice.php).
-- Things a player should not miss: shards sent by an admin, raid rewards, guild level ups. Not every XP gain.
-- seen = 0: not opened yet (counts on the bell); notices that were already shown as a toast are stored with seen = 1.
CREATE TABLE IF NOT EXISTS `playernotice` (
  `playernotice_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `kind` varchar(20) NOT NULL DEFAULT 'info',
  `text` varchar(255) NOT NULL,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`playernotice_ID`),
  KEY `idx_playernotice_player` (`spiritmanager_ID`, `playernotice_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
