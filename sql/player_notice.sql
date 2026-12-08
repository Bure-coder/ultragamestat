-- Player notices: the list behind the bell in the sticky header (module/playerNotice.php).
-- Things a player should not miss: shards sent by an admin, raid rewards, guild level ups. Not every XP gain.
-- seen = 0: not opened yet (counts on the bell); a notice with a reward (shards sent by an admin) gives it when the player opens it; notices that were already shown as a toast are stored with seen = 1.
CREATE TABLE IF NOT EXISTS `playernotice` (
  `playernotice_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `kind` varchar(20) NOT NULL DEFAULT 'info',
  `text` varchar(255) NOT NULL,
  `rewardKind` varchar(10) NOT NULL DEFAULT '' COMMENT 'lore, npc or card shards given when the player opens the notice',
  `rewardTarget` int(11) NOT NULL DEFAULT 0,
  `rewardQty` int(11) NOT NULL DEFAULT 0,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`playernotice_ID`),
  KEY `idx_playernotice_player` (`spiritmanager_ID`, `playernotice_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- If the first version of this table already exists (without the reward columns), run this instead:
-- ALTER TABLE `playernotice` ADD COLUMN `rewardKind` varchar(10) NOT NULL DEFAULT '' AFTER `text`, ADD COLUMN `rewardTarget` int(11) NOT NULL DEFAULT 0 AFTER `rewardKind`, ADD COLUMN `rewardQty` int(11) NOT NULL DEFAULT 0 AFTER `rewardTarget`;
