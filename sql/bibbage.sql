-- Bibbage: asynchronous guild games (mode 1) and the public question of the week (mode 2). See module/bibbage.php.
-- gameStatus_ID: 1 lobby, 2 writing lies, 3 picking the truth, 4 finished. Safe to run twice.
-- Marker table for one-time data changes of the migration files.
CREATE TABLE IF NOT EXISTS `gmigration` (`name` varchar(80) NOT NULL, `DateRun` timestamp NOT NULL DEFAULT current_timestamp(), PRIMARY KEY (`name`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Bibbage already set up (its tables exist)? Then the old rooms were handled: mark it before the tables are created below.
INSERT IGNORE INTO `gmigration` (`name`) SELECT 'bibbage_close_old_rooms' FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gplayerpick';

ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `maxRounds` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 to 3 rounds';
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `mode` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 guild room, 2 public question of the week';
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `deadline` datetime DEFAULT NULL COMMENT 'public mode: end of the current phase';
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `finishedDate` datetime DEFAULT NULL;

-- gplayeranswer.gplayergameround_ID is the id of the round (not of the room); one lie per player and round
ALTER TABLE `gplayeranswer` ADD UNIQUE KEY IF NOT EXISTS `uq_round_manager` (`gplayergameround_ID`, `spiritmanager_ID`);

-- A pick: pickAnswer_ID 0 = the true answer, else the gplayeranswer (lie) that was chosen
CREATE TABLE IF NOT EXISTS `gplayerpick` (
  `gplayerpick_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergameround_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `pickAnswer_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gplayerpick_ID`),
  UNIQUE KEY `uq_round_manager` (`gplayergameround_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Result of a finished game for each player (recent history: only the latest games of a guild are kept)
CREATE TABLE IF NOT EXISTS `gplayerresult` (
  `gplayerresult_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `truthFound` int(11) NOT NULL DEFAULT 0,
  `fooled` int(11) NOT NULL DEFAULT 0,
  `finalRank` int(11) NOT NULL DEFAULT 0,
  `rewardCredits` int(11) NOT NULL DEFAULT 0,
  `rewardXp` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`gplayerresult_ID`),
  UNIQUE KEY `uq_game_manager` (`gplayergame_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Lifetime stats, kept when the detail of old games is deleted: games, wins (games won ratio), total points, players fooled
CREATE TABLE IF NOT EXISTS `gplayerstat` (
  `spiritmanager_ID` int(11) NOT NULL,
  `games` int(11) NOT NULL DEFAULT 0,
  `wins` int(11) NOT NULL DEFAULT 0,
  `points` int(11) NOT NULL DEFAULT 0,
  `truthFound` int(11) NOT NULL DEFAULT 0,
  `fooled` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Rooms started before this file have their rounds linked by room id: they are not finished by the new flow, close them. Done only once (a marker row).
UPDATE `gplayergame` SET `active` = 0 WHERE `mode` = 1 AND `gameStatus_ID` IN (2, 3) AND NOT EXISTS (SELECT 1 FROM `gmigration` WHERE `name` = 'bibbage_close_old_rooms');
INSERT IGNORE INTO `gmigration` (`name`) VALUES ('bibbage_close_old_rooms');
