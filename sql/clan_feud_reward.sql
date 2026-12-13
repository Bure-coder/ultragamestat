-- Clan Feud rewards: one row per player and game, written when the game ends (so the reward is paid once). Safe to run twice.
CREATE TABLE IF NOT EXISTS `gfeudresult` (
  `gfeudresult_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `finished` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = played all the rounds (3 misses ends the game early)',
  `rewardCredits` int(11) NOT NULL DEFAULT 0,
  `rewardXp` int(11) NOT NULL DEFAULT 0,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gfeudresult_ID`),
  UNIQUE KEY `uq_feud_player_step` (`spiritmanager_ID`, `galaxyactivitystep_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
