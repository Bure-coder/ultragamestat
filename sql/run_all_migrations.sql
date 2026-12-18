-- PENDING database changes for the LIVE database (sql/ultragamestatLive-18-12-2026.sql, Dec 18, 2026). Safe to run more than once.
-- Contents: live_merge (live schema + branch content merged with the live data), lore_stats, rank_lists, vids_category, golra_start_area, probe_upgrades, golra_scouting, golra_digging_name.

-- ============ live_merge ============
-- Live merge: brings the LIVE database (sql/ultragamestatLive-18-12-2026.sql) up to this branch.
-- Live player data (stats, cards, shards, tokens, answers, guilds, arena history...) is never changed or deleted.
-- New player stats start at their default value. Branch content (stories, lore, tags, series, survey categories / surveys / choices...)
-- is added next to the live content. Live rows win when an ID exists on both sides. Safe to run more than once.
SET NAMES utf8mb4;

-- ===== 0. galaxyskill has no primary key on live: add it (needed for the new skills) =====
SET @pk := (SELECT COUNT(*) FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = 'galaxyskill' AND index_name = 'PRIMARY');
SET @sql := IF(@pk = 0, 'ALTER TABLE `galaxyskill` ADD PRIMARY KEY (`galaxyskill_ID`), MODIFY `galaxyskill_ID` int(11) NOT NULL AUTO_INCREMENT', 'SELECT 1');
PREPARE st FROM @sql; EXECUTE st; DEALLOCATE PREPARE st;

-- ===== 1. New tables (empty unless listed in step 4) =====
CREATE TABLE IF NOT EXISTS `damagetype` (
  `damagetype_ID` int(11) NOT NULL AUTO_INCREMENT,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `damageName` varchar(255) NOT NULL,
  `pierceRatio` int(11) NOT NULL,
  PRIMARY KEY (`damagetype_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `galaxycardset` (
  `galaxyCardSet_ID` int(10) NOT NULL AUTO_INCREMENT,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(20) NOT NULL DEFAULT '',
  `releaseOrder` int(10) NOT NULL DEFAULT 0,
  PRIMARY KEY (`galaxyCardSet_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `galaxyresource` (
  `galaxyResource_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `sellPrice` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`galaxyResource_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `galaxystorychoice` (
  `galaxystorychoice_ID` int(11) NOT NULL AUTO_INCREMENT,
  `galaxystory_ID` int(11) NOT NULL DEFAULT 0,
  `Active` int(11) NOT NULL DEFAULT 1,
  `galaxyskill_ID` int(10) NOT NULL DEFAULT 0,
  `galaxycard_ID` int(10) NOT NULL DEFAULT 0,
  `btText` varchar(255) NOT NULL,
  `fcnText` varchar(255) NOT NULL,
  `galaxylore_ID` int(10) NOT NULL DEFAULT 0,
  `stationArea` int(10) NOT NULL DEFAULT 0,
  PRIMARY KEY (`galaxystorychoice_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `galaxysummontype` (
  `galaxySummonType_ID` int(11) NOT NULL AUTO_INCREMENT,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `lstOrder` int(11) NOT NULL DEFAULT 999,
  `Name` varchar(255) NOT NULL,
  `galaxytokentype_ID` int(11) NOT NULL DEFAULT 5,
  `tokenCost` int(11) NOT NULL DEFAULT 1,
  `rarityWeights` varchar(255) NOT NULL DEFAULT '',
  `galaxyFaction_ID` int(11) NOT NULL DEFAULT 0,
  `className` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`galaxySummonType_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `galaxytree` (
  `galaxytree_ID` int(11) NOT NULL AUTO_INCREMENT,
  `galaxytreeParent_ID` int(10) NOT NULL DEFAULT 0,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `lstOrder` int(10) NOT NULL DEFAULT 999,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `title` varchar(255) NOT NULL,
  `survey_ID` int(11) NOT NULL,
  `surveyRank_ID` int(11) NOT NULL,
  PRIMARY KEY (`galaxytree_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `game` (
  `GAME_ID` int(10) NOT NULL AUTO_INCREMENT,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Type` int(11) NOT NULL DEFAULT 1,
  `ReleaseDate` date NOT NULL,
  `SERIES_ID` int(10) NOT NULL,
  `DEV_ID` int(10) NOT NULL,
  PRIMARY KEY (`GAME_ID`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `gamejctplatform` (
  `GAMEjctPLATFORM_ID` int(10) NOT NULL AUTO_INCREMENT,
  `GAME_ID` int(10) NOT NULL,
  `PLATFORM_ID` int(10) NOT NULL,
  PRIMARY KEY (`GAMEjctPLATFORM_ID`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `gdronescan` (
  `gDroneScan_ID` int(10) NOT NULL AUTO_INCREMENT,
  `SpiritManager_ID` int(10) NOT NULL,
  `target_ID` int(10) NOT NULL,
  `DateScanned` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gDroneScan_ID`),
  UNIQUE KEY `scanner_target` (`SpiritManager_ID`,`target_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `gfeedback` (
  `gfeedback_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `version` varchar(30) NOT NULL,
  `text` varchar(500) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gfeedback_ID`),
  UNIQUE KEY `uq_feedback_player_version` (`spiritmanager_ID`,`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  UNIQUE KEY `uq_feud_player_step` (`spiritmanager_ID`,`galaxyactivitystep_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gfeudround` (
  `gfeudround_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `roundNo` int(11) NOT NULL DEFAULT 1,
  `surveyCat_ID` int(11) NOT NULL DEFAULT 0,
  `survey_ID` int(11) NOT NULL,
  `surveyanswer_ID` int(11) NOT NULL DEFAULT 0,
  `textAnswer` varchar(255) NOT NULL DEFAULT '',
  `nbPoint` int(11) NOT NULL DEFAULT 0,
  `isMiss` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gfeudround_ID`),
  KEY `manager_step` (`spiritmanager_ID`,`galaxyactivitystep_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gherobattle` (
  `gherobattle_ID` int(11) NOT NULL AUTO_INCREMENT,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `battleStatus` int(11) NOT NULL DEFAULT 1,
  `challenger_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL DEFAULT 0,
  `myTeam` text DEFAULT NULL,
  `oppTeam` text DEFAULT NULL,
  `result` int(11) NOT NULL DEFAULT 0,
  `rewards` text DEFAULT NULL,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gherobattle_ID`),
  KEY `idx_challenger_status` (`challenger_ID`,`battleStatus`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gloginfail` (
  `gloginfail_ID` int(11) NOT NULL AUTO_INCREMENT,
  `loginName` varchar(30) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gloginfail_ID`),
  KEY `idx_gloginfail_name` (`loginName`,`DateAdded`),
  KEY `idx_gloginfail_ip` (`ip`,`DateAdded`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gmigration` (
  `name` varchar(80) NOT NULL,
  `DateRun` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gmission` (
  `gmission_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gmissionCat_ID` int(10) NOT NULL,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `name` varchar(255) NOT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `maxProgress` int(10) NOT NULL,
  PRIMARY KEY (`gmission_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `gplayeranswer` (
  `gplayeranswer_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergameround_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `textAnswer` varchar(255) NOT NULL,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gplayeranswer_ID`),
  UNIQUE KEY `uq_round_manager` (`gplayergameround_ID`,`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `gplayergameround` (
  `gplayergameround_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergame_ID` int(11) NOT NULL,
  `survey_ID` int(11) NOT NULL,
  `roundNb` int(11) NOT NULL DEFAULT 1,
  `question` varchar(200) DEFAULT NULL COMMENT 'player question (survey_ID 0)',
  `trueAnswer` varchar(80) DEFAULT NULL,
  `author_ID` int(11) NOT NULL DEFAULT 0 COMMENT 'the player who wrote the question, 0 = the game',
  PRIMARY KEY (`gplayergameround_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `gplayerinvite` (
  `gplayerinvite_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `invitedBy_ID` int(11) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gplayerinvite_ID`),
  UNIQUE KEY `uq_game_invited` (`gplayergame_ID`,`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gplayerjctmanager` (
  `gplayerjctmanager_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `playerStatus` int(11) NOT NULL DEFAULT 1,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gplayerjctmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `gplayerpick` (
  `gplayerpick_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergameround_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `pickAnswer_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gplayerpick_ID`),
  UNIQUE KEY `uq_round_manager` (`gplayergameround_ID`,`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gplayerquestion` (
  `gplayerquestion_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `question` varchar(200) NOT NULL,
  `trueAnswer` varchar(80) NOT NULL,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gplayerquestion_ID`),
  UNIQUE KEY `uq_game_manager` (`gplayergame_ID`,`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  UNIQUE KEY `uq_game_manager` (`gplayergame_ID`,`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gplayerstat` (
  `spiritmanager_ID` int(11) NOT NULL,
  `games` int(11) NOT NULL DEFAULT 0,
  `wins` int(11) NOT NULL DEFAULT 0,
  `points` int(11) NOT NULL DEFAULT 0,
  `truthFound` int(11) NOT NULL DEFAULT 0,
  `fooled` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gprobeintelspent` (
  `gprobeintelspent_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `shards` int(11) NOT NULL DEFAULT 0,
  `lore_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gprobeintelspent_ID`),
  KEY `idx_manager` (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gprobelaunch` (
  `gprobelaunch_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `probeType` tinyint(4) NOT NULL DEFAULT 1,
  `sponsor_ID` int(11) NOT NULL DEFAULT 0,
  `direction` tinyint(4) NOT NULL DEFAULT 1,
  `range` tinyint(4) NOT NULL DEFAULT 1,
  `credits` int(11) NOT NULL DEFAULT 0,
  `intel` int(11) NOT NULL DEFAULT 0,
  `rechargeHours` int(11) NOT NULL DEFAULT 0,
  `result` text DEFAULT NULL,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gprobelaunch_ID`),
  KEY `idx_manager_type` (`spiritmanager_ID`,`probeType`,`DateCreated`),
  KEY `idx_manager_sponsor` (`spiritmanager_ID`,`sponsor_ID`,`DateCreated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `granklist` (
  `granklist_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `survey_ID` int(11) NOT NULL,
  `size` tinyint(4) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `cost` int(11) NOT NULL DEFAULT 0,
  `expGained` int(11) NOT NULL DEFAULT 0,
  `reviewStatus` tinyint(4) NOT NULL DEFAULT 0,
  `score` tinyint(4) NOT NULL DEFAULT 0,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateCompleted` datetime DEFAULT NULL,
  `DateSubmitted` datetime DEFAULT NULL,
  `DateShared` datetime DEFAULT NULL,
  `guild_ID` int(11) NOT NULL DEFAULT 0,
  `DateSold` datetime DEFAULT NULL,
  `soldFor` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`granklist_ID`),
  KEY `spiritmanager_ID` (`spiritmanager_ID`),
  KEY `guild_ID` (`guild_ID`,`DateShared`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `granklistitem` (
  `granklistitem_ID` int(11) NOT NULL AUTO_INCREMENT,
  `granklist_ID` int(11) NOT NULL,
  `surveychoice_ID` int(11) NOT NULL DEFAULT 0,
  `title` varchar(120) NOT NULL,
  `pos` int(11) NOT NULL,
  `locked` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`granklistitem_ID`),
  KEY `granklist_ID` (`granklist_ID`,`pos`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `granklistvote` (
  `granklist_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `vote` tinyint(4) NOT NULL,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`granklist_ID`,`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gresourcejctmanager` (
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyResource_ID` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 0,
  `totalFound` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`spiritmanager_ID`,`galaxyResource_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gstorychoicejctmanager` (
  `gStoryChoiceJctManager_ID` int(11) NOT NULL AUTO_INCREMENT,
  `galaxystory_ID` int(11) NOT NULL,
  `galaxystorychoice_ID` int(11) NOT NULL,
  `SpiritManager_ID` int(11) NOT NULL,
  `DateChosen` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gStoryChoiceJctManager_ID`),
  UNIQUE KEY `uq_player_scene` (`SpiritManager_ID`,`galaxystory_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `gstoryprogressjctmanager` (
  `gStoryProgressJctManager_ID` int(11) NOT NULL AUTO_INCREMENT,
  `SpiritManager_ID` int(11) NOT NULL,
  `galaxystoryCat_ID` int(11) NOT NULL,
  `galaxystory_ID` int(11) NOT NULL DEFAULT 0,
  `DateEdit` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`gStoryProgressJctManager_ID`),
  UNIQUE KEY `uq_player_cat` (`SpiritManager_ID`,`galaxystoryCat_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `gsurveybet` (
  `gSurveyBet_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `surveychoice_ID` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `payout` int(11) NOT NULL DEFAULT 0,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gSurveyBet_ID`),
  KEY `bet_manager` (`spiritmanager_ID`,`status`),
  KEY `bet_choice` (`surveychoice_ID`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gtriviaround` (
  `gtriviaround_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gtriviarun_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `step` int(11) NOT NULL DEFAULT 1,
  `survey_ID` int(11) NOT NULL,
  `textAnswer` varchar(255) NOT NULL DEFAULT '',
  `isCorrect` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gtriviaround_ID`),
  KEY `idx_run` (`gtriviarun_ID`),
  KEY `idx_manager_survey` (`spiritmanager_ID`,`survey_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gtriviarun` (
  `gtriviarun_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 playing, 2 won (all steps), 3 out of lives',
  `step` int(11) NOT NULL DEFAULT 1 COMMENT 'step being played',
  `lives` int(11) NOT NULL DEFAULT 3,
  `score` int(11) NOT NULL DEFAULT 0 COMMENT 'questions answered right',
  `currentSurvey_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateEdit` timestamp NOT NULL DEFAULT current_timestamp(),
  `rewardCredits` int(11) NOT NULL DEFAULT 0,
  `rewardXp` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`gtriviarun_ID`),
  KEY `idx_manager_step` (`spiritmanager_ID`,`galaxyactivitystep_ID`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `guildnotice` (
  `guildnotice_ID` int(11) NOT NULL AUTO_INCREMENT,
  `guild_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `kind` varchar(20) NOT NULL DEFAULT 'levelup',
  `value` int(11) NOT NULL DEFAULT 0,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`guildnotice_ID`),
  KEY `idx_manager_seen` (`spiritmanager_ID`,`seen`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `guildraidreward` (
  `guildraidreward_ID` int(11) NOT NULL AUTO_INCREMENT,
  `guild_ID` int(11) NOT NULL,
  `galaxyraid_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `damage` int(11) NOT NULL DEFAULT 0,
  `credits` int(11) NOT NULL DEFAULT 0,
  `exp` int(11) NOT NULL DEFAULT 0,
  `activeBonus` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = threw a bomb in the 24 hours before the defeat',
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`guildraidreward_ID`),
  KEY `idx_manager_seen` (`spiritmanager_ID`,`seen`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `gunderprogress` (
  `spiritmanager_ID` int(11) NOT NULL,
  `maxFloor` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gunderrun` (
  `gunderrun_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `floor` int(11) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `version` int(11) NOT NULL DEFAULT 0,
  `state` mediumtext DEFAULT NULL,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gunderrun_ID`),
  KEY `idx_manager_status` (`spiritmanager_ID`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `gunderstory` (
  `spiritmanager_ID` int(11) NOT NULL,
  `posRow` tinyint(4) NOT NULL DEFAULT 2,
  `scans` text DEFAULT NULL,
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `leveltype` (
  `LEVELTYPE_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  PRIMARY KEY (`LEVELTYPE_ID`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `platform` (
  `PLATFORM_ID` int(10) NOT NULL AUTO_INCREMENT,
  `FullName` varchar(255) NOT NULL,
  `ShortName` varchar(255) NOT NULL,
  `ReleaseDate` date DEFAULT NULL,
  PRIMARY KEY (`PLATFORM_ID`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `playermission` (
  `playermission_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `missionKey` varchar(30) NOT NULL,
  `xp` int(11) NOT NULL DEFAULT 0,
  `credits` int(11) NOT NULL DEFAULT 0,
  `DateClaimed` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`playermission_ID`),
  UNIQUE KEY `uq_mission_manager` (`spiritmanager_ID`,`missionKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `link` varchar(120) NOT NULL DEFAULT '' COMMENT 'page opened when the player taps the notice',
  PRIMARY KEY (`playernotice_ID`),
  KEY `idx_playernotice_player` (`spiritmanager_ID`,`playernotice_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `series` (
  `SERIES_ID` int(10) NOT NULL AUTO_INCREMENT,
  `PARENT_ID` int(10) DEFAULT NULL,
  `Active` tinyint(1) NOT NULL DEFAULT 1,
  `Name` varchar(255) NOT NULL,
  PRIMARY KEY (`SERIES_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
  KEY `idx_shardlog_player` (`spiritmanager_ID`,`seen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `spiritchar` (
  `SPIRITCHAR_ID` int(255) NOT NULL AUTO_INCREMENT,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` char(255) NOT NULL,
  `Fighter_ID` int(11) DEFAULT NULL,
  `Level` int(11) NOT NULL DEFAULT 5,
  `Type_ID` int(11) DEFAULT 1,
  `Series_ID` int(11) DEFAULT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `DateUpdated` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`SPIRITCHAR_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `spiritmatch` (
  `Match_ID` int(255) NOT NULL AUTO_INCREMENT,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `MatchDate` date DEFAULT NULL,
  `Title` varchar(255) DEFAULT NULL,
  `Mode` varchar(255) DEFAULT NULL,
  `Rules` varchar(255) DEFAULT NULL,
  `Stage_ID` int(10) DEFAULT NULL,
  `WinnerChar_ID` int(10) DEFAULT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`Match_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `spiritmatchchar` (
  `MatchChar_ID` int(255) NOT NULL AUTO_INCREMENT,
  `Match_ID` int(10) DEFAULT NULL,
  `Char_ID` int(10) DEFAULT NULL,
  `Level` int(10) DEFAULT NULL,
  `NbKo` int(10) DEFAULT 0,
  `NbFall` int(10) DEFAULT 0,
  `NbFame` int(10) DEFAULT 0,
  `NbDefame` int(10) DEFAULT 0,
  `SpiritManager_ID` int(255) NOT NULL,
  `Team_ID` int(10) DEFAULT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`MatchChar_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `spiritmatchmedal` (
  `MatchMedal_ID` int(255) NOT NULL AUTO_INCREMENT,
  `MatchChar_ID` int(10) DEFAULT NULL,
  `Medal_ID` int(10) NOT NULL,
  `NbMedal` int(10) DEFAULT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`MatchMedal_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `spiritmedal` (
  `medal_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `PointValue` int(100) NOT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`medal_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `tag` (
  `TAG_ID` int(10) NOT NULL AUTO_INCREMENT,
  `TAGCAT_ID` int(10) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  PRIMARY KEY (`TAG_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `tagcat` (
  `TAGCAT_ID` int(10) NOT NULL AUTO_INCREMENT,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  PRIMARY KEY (`TAGCAT_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `tagjctgame` (
  `TAGJCTGAME_ID` int(10) NOT NULL AUTO_INCREMENT,
  `TAG_ID` int(10) NOT NULL,
  `GAME_ID` int(10) NOT NULL,
  PRIMARY KEY (`TAGJCTGAME_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ===== 2. New columns on existing tables (existing rows get the default value) =====
ALTER TABLE `galaxycard` ADD COLUMN IF NOT EXISTS `galaxyCardSet_ID` int(10) NOT NULL DEFAULT 1;
ALTER TABLE `galaxylootbox` ADD COLUMN IF NOT EXISTS `hidden` tinyint(1) NOT NULL DEFAULT 0;
ALTER TABLE `galaxylore` ADD COLUMN IF NOT EXISTS `galaxyfaction_ID` int(10) NOT NULL DEFAULT 0;
ALTER TABLE `galaxylore` ADD COLUMN IF NOT EXISTS `parentLore_ID` int(10) NOT NULL DEFAULT 0;
ALTER TABLE `galaxymap` ADD COLUMN IF NOT EXISTS `digsLeft` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `galaxymap` ADD COLUMN IF NOT EXISTS `scanned` tinyint(1) NOT NULL DEFAULT 0;
ALTER TABLE `galaxymap` ADD COLUMN IF NOT EXISTS `minedAt` datetime DEFAULT NULL;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `damage` int(10) NOT NULL;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `movement` int(11) NOT NULL;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `expGain` int(11) NOT NULL;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `armor` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `m_hits` int(11) NOT NULL DEFAULT 1;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `m_damagetype_ID` int(11) NOT NULL DEFAULT 3;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `r_hits` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `r_damagetype_ID` int(11) NOT NULL DEFAULT 3;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `spread` tinyint(1) NOT NULL DEFAULT 0;
ALTER TABLE `galaxystory` ADD COLUMN IF NOT EXISTS `replyToChoice_ID` int(1) NOT NULL DEFAULT 0;
ALTER TABLE `galaxystory` ADD COLUMN IF NOT EXISTS `speakerName` varchar(255) NOT NULL;
ALTER TABLE `galaxystory` ADD COLUMN IF NOT EXISTS `speakerCard` int(10) NOT NULL DEFAULT 0;
ALTER TABLE `galaxystory` ADD COLUMN IF NOT EXISTS `originOnly` int(10) NOT NULL DEFAULT 0;
ALTER TABLE `galaxystorycat` ADD COLUMN IF NOT EXISTS `unlockQuest` tinyint(1) NOT NULL DEFAULT 0;
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `layer` varchar(8) NOT NULL DEFAULT '';
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `size` tinyint(4) NOT NULL DEFAULT 1;
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `home` tinyint(1) NOT NULL DEFAULT 0;
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `charted` tinyint(1) NOT NULL DEFAULT 1;
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `spiritmanager_ID` int(10) NOT NULL DEFAULT 0;
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `guild_ID` int(10) NOT NULL DEFAULT 0;
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `currentRound` int(11) NOT NULL DEFAULT 1;
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `maxRounds` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 to 3 rounds';
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `mode` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 guild room, 2 public question of the week';
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `deadline` datetime DEFAULT NULL COMMENT 'public mode: end of the current phase';
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `finishedDate` datetime DEFAULT NULL;
ALTER TABLE `graidjctmanager` ADD COLUMN IF NOT EXISTS `totalFights` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `gskilljctmanager` ADD COLUMN IF NOT EXISTS `alertMsg` int(1) NOT NULL DEFAULT 0;
ALTER TABLE `guildactivity` ADD COLUMN IF NOT EXISTS `kind` tinyint(4) NOT NULL DEFAULT 0;
ALTER TABLE `guildjctraid` ADD COLUMN IF NOT EXISTS `rewarded` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 once the defeat rewards were handed out';
ALTER TABLE `guildjctraid` ADD COLUMN IF NOT EXISTS `DateDefeated` timestamp NULL DEFAULT NULL;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `maxEnergy` int(11) NOT NULL DEFAULT 50;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `energyUpdated` datetime DEFAULT NULL;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `energyLevel` int(11) DEFAULT NULL;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `stationAreas` int(10) NOT NULL DEFAULT 0;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `statsSpecialty` int(10) NOT NULL DEFAULT 0;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `statsCats` int(10) NOT NULL DEFAULT 0;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `loginName` varchar(30) DEFAULT NULL COMMENT 'username, unique, not case sensitive';
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `passwordHash` varchar(255) DEFAULT NULL COMMENT 'password_hash() value, never the password';
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `email` varchar(120) DEFAULT NULL COMMENT 'optional contact email';
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `starDate` bigint(20) NOT NULL DEFAULT 28621710000;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `charHair` tinyint(4) NOT NULL DEFAULT 0;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `charFace` tinyint(4) NOT NULL DEFAULT 0;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `charBody` tinyint(4) NOT NULL DEFAULT 0;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `mainAttr` tinyint(4) NOT NULL DEFAULT 0;
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `secondAttr` tinyint(4) NOT NULL DEFAULT 0;
ALTER TABLE `survey` ADD COLUMN IF NOT EXISTS `featured` tinyint(1) NOT NULL DEFAULT 0;
ALTER TABLE `surveychoice` ADD COLUMN IF NOT EXISTS `galaxylore_ID` int(10) NOT NULL DEFAULT 0;
ALTER TABLE `surveychoice` ADD COLUMN IF NOT EXISTS `youtubeId` varchar(32) DEFAULT NULL;

-- ===== 3. Survey categories, surveys and choices =====
-- Matched by Title + type + category. Skipped as duplicates of live surveys: Feature Request (live Feature Requests), Game of the Year 2026 (live GOTY 2026 Ranking), Best Xbox Character (live Xbox Characters).
INSERT IGNORE INTO `surveycat` (`surveyCat_ID`,`active`,`tierLevel`,`Title`) VALUES (12,1,1,'Movie / TV Ranking');
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','9','1','1','El Colacho','El Colacho is an old festival where people dress up like devils and jump over ______.','Babies','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='El Colacho' AND `surveyType_ID`=1 AND `surveyCat_ID`=9);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','12','2','1','Favorite Movie / TV Genre','Favorite Movie / TV Genre','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','6','2','1','Best Synthwave Song','Best Synthwave Song','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Synthwave Song' AND `surveyType_ID`=2 AND `surveyCat_ID`=6);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','10','1','1','Community pick: Best JRPG Series','In the Clan Feud ranking of the Best JRPG Series, which answer is number 1?','Final Fantasy','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Community pick: Best JRPG Series' AND `surveyType_ID`=1 AND `surveyCat_ID`=10);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','10','1','2','Community pick: Best FPS','In the Clan Feud ranking of the Best First Person Shooter, which answer is number 1?','Halo','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Community pick: Best FPS' AND `surveyType_ID`=1 AND `surveyCat_ID`=10);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','10','1','3','Community pick: Metal Band','In the Clan Feud ranking of the Best Metal Band, which answer is number 1?','Metallica','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Community pick: Metal Band' AND `surveyType_ID`=1 AND `surveyCat_ID`=10);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','10','1','1','Trivia: Red Planet','Which planet is known as the Red Planet?','Mars','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Trivia: Red Planet' AND `surveyType_ID`=1 AND `surveyCat_ID`=10);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','10','1','2','Trivia: Largest ocean','What is the largest ocean on Earth?','Pacific Ocean','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Trivia: Largest ocean' AND `surveyType_ID`=1 AND `surveyCat_ID`=10);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','10','1','3','Trivia: Super Mario Bros.','In what year was the first Super Mario Bros. released in Japan?','1985','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Trivia: Super Mario Bros.' AND `surveyType_ID`=1 AND `surveyCat_ID`=10);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','10','1','4','Trivia: Capital of Australia','What is the capital city of Australia?','Canberra','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Trivia: Capital of Australia' AND `surveyType_ID`=1 AND `surveyCat_ID`=10);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','10','1','4','Trivia: Symbol of gold','What is the chemical symbol for gold?','Au','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Trivia: Symbol of gold' AND `surveyType_ID`=1 AND `surveyCat_ID`=10);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','10','1','5','Trivia: Berlin Wall','In what year did the Berlin Wall fall?','1989','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Trivia: Berlin Wall' AND `surveyType_ID`=1 AND `surveyCat_ID`=10);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','12','2','1','Best Sci-Fi Movie','Best Sci-Fi Movie','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','12','2','1','Best TV Series of All Time','Best TV Series of All Time','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','12','2','1','Best Animated Series','Best Animated Series','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','12','2','1','Best Anime','Best Anime','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','12','2','1','Best Movie Villain','Best Movie Villain','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','12','2','1','Best Horror Movie','Best Horror Movie','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','12','2','1','Best Movie Trilogy','Best Movie Trilogy','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','1','1','2','Best First Person Shooter','Best First Person Shooter','Halo','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best First Person Shooter' AND `surveyType_ID`=1 AND `surveyCat_ID`=1);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','1','1','2','Best Playstation Character','Best Playstation Character','Cloud','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Playstation Character' AND `surveyType_ID`=1 AND `surveyCat_ID`=1);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','1','1','2','Best Video Game Platform','Best Video Game Platform','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Video Game Platform' AND `surveyType_ID`=1 AND `surveyCat_ID`=1);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','5','2','1','Best Movie 2026','Best Movie of the Year 2026','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5);
INSERT INTO `survey` (`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`,`surveyParent_ID`)
SELECT '1','5','2','1','Most Anticipated Game 2027','Most Anticipated Video Game 2027','','0',0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5);
UPDATE `survey` SET `surveyParent_ID`=2 WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best First Person Shooter' AND `surveyType_ID`=1 AND `surveyCat_ID`=1) x) AND `surveyParent_ID`=0;
-- featured flag for matched surveys
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 54,'Final Fantasy','50','0','7','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=54 AND `Title`='Final Fantasy');
UPDATE `surveychoice` SET `series_ID`=7,`youtubeId`='NULL' WHERE `survey_ID`=54 AND `Title`='Final Fantasy';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 54,'Persona','40','0','27','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=54 AND `Title`='Persona');
UPDATE `surveychoice` SET `series_ID`=27,`youtubeId`='NULL' WHERE `survey_ID`=54 AND `Title`='Persona';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 54,'Paper Mario','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=54 AND `Title`='Paper Mario');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=54 AND `Title`='Paper Mario';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 54,'Tales of...','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=54 AND `Title`='Tales of...');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=54 AND `Title`='Tales of...';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 54,'Dragon Quest','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=54 AND `Title`='Dragon Quest');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=54 AND `Title`='Dragon Quest';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 56,'Metallica','50','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=56 AND `Title`='Metallica');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=56 AND `Title`='Metallica';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 56,'Trivium','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=56 AND `Title`='Trivium');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=56 AND `Title`='Trivium';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 56,'Disturbed','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=56 AND `Title`='Disturbed');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=56 AND `Title`='Disturbed';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 56,'Avenged Sevenfold','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=56 AND `Title`='Avenged Sevenfold');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=56 AND `Title`='Avenged Sevenfold';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 56,'Atreyu','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=56 AND `Title`='Atreyu');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=56 AND `Title`='Atreyu';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 58,'Fury Weekend','50','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=58 AND `Title`='Fury Weekend');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=58 AND `Title`='Fury Weekend';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 58,'Dance With the Dead','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=58 AND `Title`='Dance With the Dead');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=58 AND `Title`='Dance With the Dead';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 58,'Gunship','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=58 AND `Title`='Gunship');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=58 AND `Title`='Gunship';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 58,'Scandroid','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=58 AND `Title`='Scandroid');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=58 AND `Title`='Scandroid';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 58,'Carpenter Brut','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=58 AND `Title`='Carpenter Brut');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=58 AND `Title`='Carpenter Brut';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 58,'Essenger','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=58 AND `Title`='Essenger');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=58 AND `Title`='Essenger';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 57,'Led Zepelin','50','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=57 AND `Title`='Led Zepelin');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=57 AND `Title`='Led Zepelin';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 57,'The Rolling Stones','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=57 AND `Title`='The Rolling Stones');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=57 AND `Title`='The Rolling Stones';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 57,'Queen','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=57 AND `Title`='Queen');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=57 AND `Title`='Queen';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 57,'Pink Floyd','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=57 AND `Title`='Pink Floyd');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=57 AND `Title`='Pink Floyd';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 57,'The Who','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=57 AND `Title`='The Who');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=57 AND `Title`='The Who';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 57,'Lynyrd Skynyrd','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=57 AND `Title`='Lynyrd Skynyrd');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=57 AND `Title`='Lynyrd Skynyrd';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 59,'Halo','50','0','3','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=59 AND `Title`='Halo');
UPDATE `surveychoice` SET `series_ID`=3,`youtubeId`='NULL' WHERE `survey_ID`=59 AND `Title`='Halo';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 59,'DOOM','40','0','82','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=59 AND `Title`='DOOM');
UPDATE `surveychoice` SET `series_ID`=82,`youtubeId`='NULL' WHERE `survey_ID`=59 AND `Title`='DOOM';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 59,'Titanfall','30','0','40','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=59 AND `Title`='Titanfall');
UPDATE `surveychoice` SET `series_ID`=40,`youtubeId`='NULL' WHERE `survey_ID`=59 AND `Title`='Titanfall';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 59,'Call of Duty','20','0','33','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=59 AND `Title`='Call of Duty');
UPDATE `surveychoice` SET `series_ID`=33,`youtubeId`='NULL' WHERE `survey_ID`=59 AND `Title`='Call of Duty';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 59,'Battlefield','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=59 AND `Title`='Battlefield');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=59 AND `Title`='Battlefield';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 60,'Gears of War','50','0','12','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=60 AND `Title`='Gears of War');
UPDATE `surveychoice` SET `series_ID`=12,`youtubeId`='NULL' WHERE `survey_ID`=60 AND `Title`='Gears of War';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 60,'Uncharted','40','0','86','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=60 AND `Title`='Uncharted');
UPDATE `surveychoice` SET `series_ID`=86,`youtubeId`='NULL' WHERE `survey_ID`=60 AND `Title`='Uncharted';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 60,'Fortnite','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=60 AND `Title`='Fortnite');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=60 AND `Title`='Fortnite';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 60,'Max Payne','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=60 AND `Title`='Max Payne');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=60 AND `Title`='Max Payne';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 60,'Tomb Raider','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=60 AND `Title`='Tomb Raider');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=60 AND `Title`='Tomb Raider';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 60,'Warhammer 40,000: Space Marine','5','0','87','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=60 AND `Title`='Warhammer 40,000: Space Marine');
UPDATE `surveychoice` SET `series_ID`=87,`youtubeId`='NULL' WHERE `survey_ID`=60 AND `Title`='Warhammer 40,000: Space Marine';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 62,'Warhammer 40,000','50','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=62 AND `Title`='Warhammer 40,000');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=62 AND `Title`='Warhammer 40,000';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 62,'Star Wars','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=62 AND `Title`='Star Wars');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=62 AND `Title`='Star Wars';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 63,'Final Fantasy VII Rebirth','50','1','7','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=63 AND `Title`='Final Fantasy VII Rebirth');
UPDATE `surveychoice` SET `series_ID`=7,`youtubeId`='NULL' WHERE `survey_ID`=63 AND `Title`='Final Fantasy VII Rebirth';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 63,'Marvels Spider-Man 2','40','2','85','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=63 AND `Title`='Marvels Spider-Man 2');
UPDATE `surveychoice` SET `series_ID`=85,`youtubeId`='NULL' WHERE `survey_ID`=63 AND `Title`='Marvels Spider-Man 2';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 63,'Astrobot','30','3','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=63 AND `Title`='Astrobot');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=63 AND `Title`='Astrobot';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 63,'God of War Ragnarok','20','4','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=63 AND `Title`='God of War Ragnarok');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=63 AND `Title`='God of War Ragnarok';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 63,'Ghost of Tsushima: Director Cut','10','5','89','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=63 AND `Title`='Ghost of Tsushima: Director Cut');
UPDATE `surveychoice` SET `series_ID`=89,`youtubeId`='NULL' WHERE `survey_ID`=63 AND `Title`='Ghost of Tsushima: Director Cut';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 63,'Ratchet & Clank: Rift Apart','5','6','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=63 AND `Title`='Ratchet & Clank: Rift Apart');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=63 AND `Title`='Ratchet & Clank: Rift Apart';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 64,'Samus','50','0','0','0','0','0','https://ssb.wiki.gallery/images/thumb/0/03/Samus_SSBU.png/250px-Samus_SSBU.png','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=64 AND `Title`='Samus');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=64 AND `Title`='Samus';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 64,'Link','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=64 AND `Title`='Link');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=64 AND `Title`='Link';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 64,'Princess Peach','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=64 AND `Title`='Princess Peach');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=64 AND `Title`='Princess Peach';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 64,'Sonic','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=64 AND `Title`='Sonic');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=64 AND `Title`='Sonic';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 64,'Mario','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=64 AND `Title`='Mario');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=64 AND `Title`='Mario';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 64,'Mr. Game & Watch','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=64 AND `Title`='Mr. Game & Watch');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=64 AND `Title`='Mr. Game & Watch';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 66,'Donkey Kong Bananza','50','0','60','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=66 AND `Title`='Donkey Kong Bananza');
UPDATE `surveychoice` SET `series_ID`=60,`youtubeId`='NULL' WHERE `survey_ID`=66 AND `Title`='Donkey Kong Bananza';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 66,'Clair Obscur: Expedition 33','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=66 AND `Title`='Clair Obscur: Expedition 33');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=66 AND `Title`='Clair Obscur: Expedition 33';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 66,'Metroid Prime 4: Beyond','30','0','22','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=66 AND `Title`='Metroid Prime 4: Beyond');
UPDATE `surveychoice` SET `series_ID`=22,`youtubeId`='NULL' WHERE `survey_ID`=66 AND `Title`='Metroid Prime 4: Beyond';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 66,'Hades II','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=66 AND `Title`='Hades II');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=66 AND `Title`='Hades II';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 66,'Blue Prince','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=66 AND `Title`='Blue Prince');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=66 AND `Title`='Blue Prince';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 66,'Hollow Knight: Silksong','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=66 AND `Title`='Hollow Knight: Silksong');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=66 AND `Title`='Hollow Knight: Silksong';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 66,'Dispatch','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=66 AND `Title`='Dispatch');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=66 AND `Title`='Dispatch';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 66,'BALL x PIT','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=66 AND `Title`='BALL x PIT');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=66 AND `Title`='BALL x PIT';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 66,'Avowed','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=66 AND `Title`='Avowed');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=66 AND `Title`='Avowed';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 66,'Mario Kart World','5','0','66','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=66 AND `Title`='Mario Kart World');
UPDATE `surveychoice` SET `series_ID`=66,`youtubeId`='NULL' WHERE `survey_ID`=66 AND `Title`='Mario Kart World';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 67,'Ultramarines','50','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=67 AND `Title`='Ultramarines');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=67 AND `Title`='Ultramarines';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 67,'Necrons','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=67 AND `Title`='Necrons');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=67 AND `Title`='Necrons';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 67,'Black Legion','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=67 AND `Title`='Black Legion');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=67 AND `Title`='Black Legion';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 68,'RPG','50','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=68 AND `Title`='RPG');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=68 AND `Title`='RPG';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 68,'Survival Craft','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=68 AND `Title`='Survival Craft');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=68 AND `Title`='Survival Craft';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 68,'Shooter','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=68 AND `Title`='Shooter');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=68 AND `Title`='Shooter';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 68,'Action RPG','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=68 AND `Title`='Action RPG');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=68 AND `Title`='Action RPG';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 68,'Hack n Slash / Character Action','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=68 AND `Title`='Hack n Slash / Character Action');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=68 AND `Title`='Hack n Slash / Character Action';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 69,'Tifa','50','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=69 AND `Title`='Tifa');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=69 AND `Title`='Tifa';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 69,'Aerith','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=69 AND `Title`='Aerith');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=69 AND `Title`='Aerith';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 69,'Rinoa','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=69 AND `Title`='Rinoa');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=69 AND `Title`='Rinoa';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 69,'2B','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=69 AND `Title`='2B');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=69 AND `Title`='2B';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 69,'Ann (Persona 5)','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=69 AND `Title`='Ann (Persona 5)');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=69 AND `Title`='Ann (Persona 5)';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 69,'Sheena (Tales of Symphonia)','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=69 AND `Title`='Sheena (Tales of Symphonia)');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=69 AND `Title`='Sheena (Tales of Symphonia)';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 69,'Tharja (Fire Emblem)','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=69 AND `Title`='Tharja (Fire Emblem)');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=69 AND `Title`='Tharja (Fire Emblem)';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 69,'Lightning (FFXIII)','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=69 AND `Title`='Lightning (FFXIII)');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=69 AND `Title`='Lightning (FFXIII)';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 70,'Nezuko (Demon Slayer)','50','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=70 AND `Title`='Nezuko (Demon Slayer)');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=70 AND `Title`='Nezuko (Demon Slayer)';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 70,'Yoruichi (Bleach)','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=70 AND `Title`='Yoruichi (Bleach)');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=70 AND `Title`='Yoruichi (Bleach)';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 70,'Hinata (Naruto)','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=70 AND `Title`='Hinata (Naruto)');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=70 AND `Title`='Hinata (Naruto)';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 70,'Android 18 (Dragonball)','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=70 AND `Title`='Android 18 (Dragonball)');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=70 AND `Title`='Android 18 (Dragonball)';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 70,'Mikasa (Attack on Titan)','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=70 AND `Title`='Mikasa (Attack on Titan)');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=70 AND `Title`='Mikasa (Attack on Titan)';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 70,'Erza (Fairy Tail)','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=70 AND `Title`='Erza (Fairy Tail)');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=70 AND `Title`='Erza (Fairy Tail)';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 70,'Yor Forger (Spy x Family)','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=70 AND `Title`='Yor Forger (Spy x Family)');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=70 AND `Title`='Yor Forger (Spy x Family)';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'Final Fantasy VII','50','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='Final Fantasy VII');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='Final Fantasy VII';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'Final Fantasy VIII','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='Final Fantasy VIII');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='Final Fantasy VIII';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'Super Mario RPG','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='Super Mario RPG');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='Super Mario RPG';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'Persona 5','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='Persona 5');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='Persona 5';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'Halo 3','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='Halo 3');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='Halo 3';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'The Legend of Zelda: Ocarina of Time','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='The Legend of Zelda: Ocarina of Time');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='The Legend of Zelda: Ocarina of Time';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'DOOM','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='DOOM');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='DOOM';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'Super Metroid','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='Super Metroid');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='Super Metroid';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'NieR: Automata','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='NieR: Automata');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='NieR: Automata';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'Sonic Adventure 2','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='Sonic Adventure 2');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='Sonic Adventure 2';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'Lost Odyssey','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='Lost Odyssey');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='Lost Odyssey';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'The Witcher 3: Wild Hunt','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='The Witcher 3: Wild Hunt');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='The Witcher 3: Wild Hunt';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'Mega Man 2','1','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='Mega Man 2');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='Mega Man 2';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'Eternal Sonata','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='Eternal Sonata');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='Eternal Sonata';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 72,'Killer Instinct','5','0','11','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=72 AND `Title`='Killer Instinct');
UPDATE `surveychoice` SET `series_ID`=11,`youtubeId`='NULL' WHERE `survey_ID`=72 AND `Title`='Killer Instinct';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 71,'Unholy Maiden','50','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=71 AND `Title`='Unholy Maiden');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=71 AND `Title`='Unholy Maiden';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 71,'Klynns Prison','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=71 AND `Title`='Klynns Prison');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=71 AND `Title`='Klynns Prison';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 71,'Fake Lay','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=71 AND `Title`='Fake Lay');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=71 AND `Title`='Fake Lay';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 71,'Merge Nymphs','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=71 AND `Title`='Merge Nymphs');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=71 AND `Title`='Merge Nymphs';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 71,'Fap Titans','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=71 AND `Title`='Fap Titans');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=71 AND `Title`='Fap Titans';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 73,'Johanna','50','0','0','0','0','1','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=73 AND `Title`='Johanna');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=73 AND `Title`='Johanna';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 73,'Cylia','40','0','0','0','0','2','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=73 AND `Title`='Cylia');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=73 AND `Title`='Cylia';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 73,'Offelia','30','0','0','0','0','3','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=73 AND `Title`='Offelia');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=73 AND `Title`='Offelia';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 74,'Sera','50','0','0','12','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=74 AND `Title`='Sera');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=74 AND `Title`='Sera';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 74,'Leon','40','0','0','4','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=74 AND `Title`='Leon');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=74 AND `Title`='Leon';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 74,'Neon','30','0','0','2','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=74 AND `Title`='Neon');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=74 AND `Title`='Neon';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 74,'Megarms','20','0','0','3','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=74 AND `Title`='Megarms');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=74 AND `Title`='Megarms';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 74,'Cyklops','10','0','0','8','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=74 AND `Title`='Cyklops');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=74 AND `Title`='Cyklops';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 74,'Scrappy','5','0','0','5','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=74 AND `Title`='Scrappy');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=74 AND `Title`='Scrappy';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 74,'Bayton','5','0','0','14','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=74 AND `Title`='Bayton');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=74 AND `Title`='Bayton';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 74,'Reyno','5','0','0','18','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=74 AND `Title`='Reyno');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=74 AND `Title`='Reyno';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 75,'Sinners','50','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=75 AND `Title`='Sinners');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=75 AND `Title`='Sinners';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 75,'Mickey 17','40','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=75 AND `Title`='Mickey 17');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=75 AND `Title`='Mickey 17';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 75,'One Battle After Another','30','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=75 AND `Title`='One Battle After Another');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=75 AND `Title`='One Battle After Another';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 75,'The Naked Gun','20','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=75 AND `Title`='The Naked Gun');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=75 AND `Title`='The Naked Gun';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 75,'Thunderbolts*','10','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=75 AND `Title`='Thunderbolts*');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=75 AND `Title`='Thunderbolts*';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 75,'Captain America: Brave New World','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=75 AND `Title`='Captain America: Brave New World');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=75 AND `Title`='Captain America: Brave New World';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 75,'Weapons','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=75 AND `Title`='Weapons');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=75 AND `Title`='Weapons';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 75,'Wake Up Dead Man: A Knives Out','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=75 AND `Title`='Wake Up Dead Man: A Knives Out');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=75 AND `Title`='Wake Up Dead Man: A Knives Out';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 75,'Predator: Badlands','5','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=75 AND `Title`='Predator: Badlands');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=75 AND `Title`='Predator: Badlands';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 87,'Lake','50','0','0','0','0','5','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=87 AND `Title`='Lake');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=87 AND `Title`='Lake';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 87,'Frost','0','0','0','0','0','6','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=87 AND `Title`='Frost');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=87 AND `Title`='Frost';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 87,'Forest','0','0','0','0','0','7','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=87 AND `Title`='Forest');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=87 AND `Title`='Forest';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 87,'Wood','0','0','0','0','0','8','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=87 AND `Title`='Wood');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=87 AND `Title`='Wood';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 87,'Earth','0','0','0','0','0','9','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=87 AND `Title`='Earth');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=87 AND `Title`='Earth';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 87,'Rock','0','0','0','0','0','10','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=87 AND `Title`='Rock');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=87 AND `Title`='Rock';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 87,'Blaze','0','0','0','0','0','11','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=87 AND `Title`='Blaze');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=87 AND `Title`='Blaze';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Sci-Fi','30','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Sci-Fi');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Fantasy','20','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Fantasy');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Drama','10','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Drama');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Synthwave Song' AND `surveyType_ID`=2 AND `surveyCat_ID`=6) x),'Battle Station Alpha','20','0','0','0','0','0','NULL','NULL','yIlyOpaPmCo' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Synthwave Song' AND `surveyType_ID`=2 AND `surveyCat_ID`=6) x) AND `Title`='Battle Station Alpha');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Synthwave Song' AND `surveyType_ID`=2 AND `surveyCat_ID`=6) x),'Time Maze','10','0','0','0','0','0','NULL','NULL','s9iuv7YKFw8' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Synthwave Song' AND `surveyType_ID`=2 AND `surveyCat_ID`=6) x) AND `Title`='Time Maze');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best JRPG Series' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Final Fantasy','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best JRPG Series' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Final Fantasy');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best JRPG Series' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Persona','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best JRPG Series' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Persona');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best JRPG Series' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Paper Mario','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best JRPG Series' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Paper Mario');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best JRPG Series' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Tales of...','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best JRPG Series' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Tales of...');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best JRPG Series' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Dragon Quest','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best JRPG Series' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Dragon Quest');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best FPS' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Halo','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best FPS' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Halo');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best FPS' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'DOOM','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best FPS' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='DOOM');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best FPS' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Titanfall','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best FPS' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Titanfall');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best FPS' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Call of Duty','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best FPS' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Call of Duty');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best FPS' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Battlefield','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Best FPS' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Battlefield');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Metal Band' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Metallica','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Metal Band' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Metallica');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Metal Band' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Trivium','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Metal Band' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Trivium');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Metal Band' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Disturbed','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Metal Band' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Disturbed');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Metal Band' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Avenged Sevenfold','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Metal Band' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Avenged Sevenfold');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Metal Band' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Atreyu','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Community pick: Metal Band' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Atreyu');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Red Planet' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Venus','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Red Planet' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Venus');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Red Planet' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Jupiter','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Red Planet' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Jupiter');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Red Planet' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Mercury','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Red Planet' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Mercury');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Largest ocean' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Atlantic Ocean','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Largest ocean' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Atlantic Ocean');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Largest ocean' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Indian Ocean','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Largest ocean' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Indian Ocean');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Largest ocean' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Arctic Ocean','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Largest ocean' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Arctic Ocean');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Super Mario Bros.' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'1983','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Super Mario Bros.' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='1983');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Super Mario Bros.' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'1987','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Super Mario Bros.' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='1987');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Super Mario Bros.' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'1990','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Super Mario Bros.' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='1990');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Capital of Australia' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Sydney','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Capital of Australia' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Sydney');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Capital of Australia' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Melbourne','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Capital of Australia' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Melbourne');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Capital of Australia' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Perth','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Capital of Australia' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Perth');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Symbol of gold' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Ag','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Symbol of gold' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Ag');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Symbol of gold' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Gd','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Symbol of gold' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Gd');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Symbol of gold' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'Go','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Symbol of gold' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='Go');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Berlin Wall' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'1985','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Berlin Wall' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='1985');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Berlin Wall' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'1987','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Berlin Wall' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='1987');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Berlin Wall' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x),'1991','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Trivia: Berlin Wall' AND `surveyType_ID`=1 AND `surveyCat_ID`=10) x) AND `Title`='1991');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Blade Runner','10','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Blade Runner');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Matrix','9','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Matrix');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Alien','8','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Alien');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Star Wars: A New Hope','7','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Star Wars: A New Hope');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Interstellar','6','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Interstellar');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Back to the Future','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Back to the Future');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Terminator 2','4','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Terminator 2');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Arrival','3','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Arrival');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'2001: A Space Odyssey','2','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='2001: A Space Odyssey');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Dune: Part Two','1','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Sci-Fi Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Dune: Part Two');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Breaking Bad','10','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Breaking Bad');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Wire','9','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Wire');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Sopranos','8','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Sopranos');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Game of Thrones','7','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Game of Thrones');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Chernobyl','6','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Chernobyl');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Better Call Saul','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Better Call Saul');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Stranger Things','4','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Stranger Things');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Office','3','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Office');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Succession','2','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Succession');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Dark','1','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best TV Series of All Time' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Dark');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Avatar: The Last Airbender','10','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Avatar: The Last Airbender');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Arcane','9','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Arcane');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Rick and Morty','8','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Rick and Morty');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Simpsons','7','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Simpsons');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'BoJack Horseman','6','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='BoJack Horseman');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Futurama','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Futurama');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'South Park','4','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='South Park');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Gravity Falls','3','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Gravity Falls');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Adventure Time','2','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Adventure Time');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Invincible','1','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Animated Series' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Invincible');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Cowboy Bebop','10','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Cowboy Bebop');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Fullmetal Alchemist: Brotherhood','9','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Fullmetal Alchemist: Brotherhood');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Attack on Titan','8','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Attack on Titan');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Death Note','7','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Death Note');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Neon Genesis Evangelion','6','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Neon Genesis Evangelion');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Steins;Gate','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Steins;Gate');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'One Piece','4','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='One Piece');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Demon Slayer','3','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Demon Slayer');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Bleach','2','0','0','0','0','0','','','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Bleach');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Mob Psycho 100','1','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Anime' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Mob Psycho 100');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Darth Vader','10','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Darth Vader');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Joker (Heath Ledger)','9','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Joker (Heath Ledger)');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Hannibal Lecter','8','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Hannibal Lecter');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Hans Gruber','7','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Hans Gruber');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Anton Chigurh','6','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Anton Chigurh');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Agent Smith','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Agent Smith');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Thanos','4','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Thanos');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Roy Batty','3','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Roy Batty');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Sauron','2','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Sauron');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Gollum','1','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Villain' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Gollum');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Shining','10','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Shining');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Alien','9','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Alien');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Thing','8','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Thing');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Get Out','7','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Get Out');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Hereditary','6','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Hereditary');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Exorcist','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Exorcist');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Halloween','4','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Halloween');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Psycho','3','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Psycho');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'A Nightmare on Elm Street','2','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='A Nightmare on Elm Street');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Evil Dead II','1','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Horror Movie' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Evil Dead II');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Lord of the Rings','10','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Lord of the Rings');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Dark Knight','9','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Dark Knight');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Original Star Wars','8','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Original Star Wars');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Back to the Future','7','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Back to the Future');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Toy Story','6','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Toy Story');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Dollars Trilogy','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Dollars Trilogy');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Mad Max','4','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Mad Max');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'The Godfather','3','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='The Godfather');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Matrix','2','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Matrix');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'How to Train Your Dragon','1','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie Trilogy' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='How to Train Your Dragon');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Comedy','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Comedy');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Horror','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Horror');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Action','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Action');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Animation','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Animation');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Documentary','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Documentary');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x),'Mystery','5','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Favorite Movie / TV Genre' AND `surveyType_ID`=2 AND `surveyCat_ID`=12) x) AND `Title`='Mystery');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 82,'One Piece - Season 2','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=82 AND `Title`='One Piece - Season 2');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=82 AND `Title`='One Piece - Season 2';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 82,'Fallout - Season 2','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=82 AND `Title`='Fallout - Season 2');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=82 AND `Title`='Fallout - Season 2';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 82,'The Boys - Season 5','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=82 AND `Title`='The Boys - Season 5');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=82 AND `Title`='The Boys - Season 5';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 82,'House of The Dragon - Season 3','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=82 AND `Title`='House of The Dragon - Season 3');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=82 AND `Title`='House of The Dragon - Season 3';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 82,'VisionQuest','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=82 AND `Title`='VisionQuest');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=82 AND `Title`='VisionQuest';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 82,'A Knight of the Seven Kingdoms - Season 1','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=82 AND `Title`='A Knight of the Seven Kingdoms - Season 1');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=82 AND `Title`='A Knight of the Seven Kingdoms - Season 1';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 82,'The Pitt - Season 2','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=82 AND `Title`='The Pitt - Season 2');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=82 AND `Title`='The Pitt - Season 2';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 82,'Dexter: Resurrection - Season 2','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=82 AND `Title`='Dexter: Resurrection - Season 2');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=82 AND `Title`='Dexter: Resurrection - Season 2';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 82,'Daredevil: Born Again - Season 2','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=82 AND `Title`='Daredevil: Born Again - Season 2');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=82 AND `Title`='Daredevil: Born Again - Season 2';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT 82,'Spider-Noir - Season 1','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=82 AND `Title`='Spider-Noir - Season 1');
UPDATE `surveychoice` SET `youtubeId`='NULL' WHERE `survey_ID`=82 AND `Title`='Spider-Noir - Season 1';
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Spider-Man: Brand New Day','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Spider-Man: Brand New Day');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Avengers: Doomsday','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Avengers: Doomsday');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'The Odyssey','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='The Odyssey');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Dune: Part Three','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Dune: Part Three');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Project Hail Mary','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Project Hail Mary');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Resident Evil (2026)','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Resident Evil (2026)');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Mortal Kombat II','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Mortal Kombat II');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Toy Story 5','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Toy Story 5');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Street Fighter (2026)','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Street Fighter (2026)');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'The Super Mario Galaxy Movie','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='The Super Mario Galaxy Movie');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Final Fantasy VII Revelation','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Final Fantasy VII Revelation');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Fable','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Fable');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'God of War: Laufey','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='God of War: Laufey');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'The Witcher 4','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='The Witcher 4');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Exodus','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Exodus');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Stranger Than Heaven','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Stranger Than Heaven');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Intergalactic: The Heretic Prophet','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Intergalactic: The Heretic Prophet');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Divinity','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Divinity');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Kingdom Hearts IV','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Kingdom Hearts IV');
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`,`series_ID`,`galaxycard_ID`,`galaxylore_ID`,`npcImg_ID`,`externalImg`,`externalLink`,`youtubeId`)
SELECT (SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x),'Star Wars: Fate of the Old Republic','0','0','0','0','0','0','NULL','NULL','NULL' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveychoice` WHERE `survey_ID`=(SELECT `survey_ID` FROM (SELECT MIN(`survey_ID`) AS survey_ID FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2 AND `surveyCat_ID`=5) x) AND `Title`='Star Wars: Fate of the Old Republic');
-- ===== 4. Branch content (added next to the live content) =====
-- 4a. New content tables with data
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('1',b'1','Bio','35');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('2',b'1','Blast','15');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('3',b'1','Bolt','20');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('4',b'1','Chain','20');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('5',b'1','Direct','100');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('6',b'1','Beam','30');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('7',b'1','Shrapnel','50');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('8',b'1','Blaze','25');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('9',b'1','Heavy Round','55');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('10',b'1','Laz','10');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('11',b'1','Lava','75');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('12',b'1','Molecular','60');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('13',b'1','Particule','35');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('14',b'1','Physical','1');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('15',b'1','Piercing','80');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('16',b'1','Plasma','65');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('17',b'1','Power','40');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('18',b'1','Bullet','15');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('19',b'1','Biotic','95');
INSERT IGNORE INTO `damagetype` (`damagetype_ID`,`active`,`damageName`,`pierceRatio`) VALUES ('20',b'1','Toxic','70');
INSERT IGNORE INTO `galaxycardset` (`galaxyCardSet_ID`,`Active`,`Name`,`Abrv`,`releaseOrder`) VALUES ('1',b'1','BattleCard First Edition','BC1','1');
INSERT IGNORE INTO `galaxyresource` (`galaxyResource_ID`,`Name`,`sellPrice`) VALUES ('1','Dirt','2');
INSERT IGNORE INTO `galaxyresource` (`galaxyResource_ID`,`Name`,`sellPrice`) VALUES ('2','Rock','5');
INSERT IGNORE INTO `galaxyresource` (`galaxyResource_ID`,`Name`,`sellPrice`) VALUES ('3','Iron Ore','40');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('1','21','1','2','0','I''m here for the Arena','','0','0');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('2','21','1','1','0','Exploring deep space','','0','0');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('3','21','1','3','0','Research','','0','0');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('4','23','1','0','8','Continue','','0','0');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('5','26','1','0','0','Arena','Floodlit combat decks where challengers duel with battle cards under the roar of the crowd.','0','1');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('6','26','1','0','0','Drone Center','Docking cradles of scout drones. Launch one into deep space and chart what the station sensors cannot reach.','0','3');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('7','26','1','0','0','Archives','Data vaults humming behind sealed glass. Everything the station knows is stored here, ready to be researched.','0','2');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('8','26','1','0','0','Stats Master','A data broker with a coat full of glowing chips. He pays credits and resources for survey data of every kind.','0','4');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('9','30','1','0','0','Add it to the Codex','','18','0');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('10','32','1','0','0','Create your character','','0','5');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('11','48','1','0','0','Accept the mission','','0','0');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('12','51','1','0','0','Go down to Floor 0','','0','6');
INSERT IGNORE INTO `galaxystorychoice` (`galaxystorychoice_ID`,`galaxystory_ID`,`Active`,`galaxyskill_ID`,`galaxycard_ID`,`btText`,`fcnText`,`galaxylore_ID`,`stationArea`) VALUES ('13','26','1','0','0','Data Broker','A quiet trader who buys what the science archives have reviewed.','0','7');
INSERT IGNORE INTO `galaxysummontype` (`galaxySummonType_ID`,`active`,`lstOrder`,`Name`,`galaxytokentype_ID`,`tokenCost`,`rarityWeights`,`galaxyFaction_ID`,`className`) VALUES ('1','1','1','Battle Cards','5','1','','0','');
INSERT IGNORE INTO `leveltype` (`LEVELTYPE_ID`,`Name`) VALUES ('1','Level');
INSERT IGNORE INTO `leveltype` (`LEVELTYPE_ID`,`Name`) VALUES ('2','Mission');
INSERT IGNORE INTO `leveltype` (`LEVELTYPE_ID`,`Name`) VALUES ('3','Quest');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('1','Xbox One','XB1','2013-11-22');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('2','Xbox 360','360','2005-11-22');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('3','Wii U','WiiU','2012-11-18');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('4','Nintendo 3DS','3DS','0000-00-00');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('5','Playstation Vita','Vita','0000-00-00');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('6','PC','PC','0000-00-00');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('7','Windows Phone','WP','0000-00-00');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('8','Playstation','PS1','0000-00-00');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('9','Playstation 2','PS2','0000-00-00');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('10','Playstation 3','PS3','0000-00-00');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('11','Playstation 4','PS4','0000-00-00');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('12','PSP','PSP','0000-00-00');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('13','Super Nintendo','SNES','0000-00-00');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('14','Game Boy Advance','GBA','0000-00-00');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('15','Game Boy','GB','NULL');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('16','NES','NES','NULL');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('17','Nintendo 64','N64','NULL');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('18','Gamecube','GC','NULL');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('19','Wii','Wii','NULL');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('20','Nintendo DS','DS','NULL');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('21','Xbox','XB','NULL');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('22','iOS','iOS','NULL');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('23','Android','ANDR','NULL');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('24','Switch','NSW','2017-03-03');
INSERT IGNORE INTO `platform` (`PLATFORM_ID`,`FullName`,`ShortName`,`ReleaseDate`) VALUES ('25','Xbox Series X','XSX','2020-11-10');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('1','NULL','1','Super Mario Bros.');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('2','NULL','1','Fallout');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('3','NULL','1','Halo');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('4','NULL','1','Diablo');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('5','NULL','1','Mass Effect');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('6','NULL','1','Dragon Age');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('7','NULL','1','Final Fantasy');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('8','7','1','Theatrhythm Final Fantasy');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('9','NULL','1','Super Smash Bros.');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('10','NULL','1','Borderlands');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('11','NULL','1','Killer Instinct');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('12','NULL','1','Gears of War');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('13','NULL','1','Fable');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('14','NULL','1','The Elder Scrolls');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('15','NULL','1','LEGO');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('16','15','1','LEGO Batman');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('17','NULL','1','Fire Emblem');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('18','NULL','1','The Witcher');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('19','NULL','1','Batman: Arkham');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('20','NULL','1','Xenosaga');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('21','NULL','1','Assassin''s Creed');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('22','NULL','1','Metroid');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('23','NULL','1','Devil May Cry');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('24','NULL','1','Minecraft');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('25','NULL','1','Grand Theft Auto');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('26','NULL','1','Treasures of Montezuma');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('27','NULL','1','Persona');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('28','NULL','1','Resident Evil');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('29','NULL','1','XCOM');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('30','NULL','1','Magic: The Gathering');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('31','NULL','1','Guitar Hero');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('32','NULL','1','StarCraft');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('33','NULL','1','Call of Duty');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('34','NULL','1','The Jackbox Party Pack');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('35','NULL','1','The Legend of Zelda');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('36','NULL','1','Fruit Ninja');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('37','NULL','1','Plants vs. Zombies');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('38','NULL','1','Dead Rising');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('39','NULL','1','Deus Ex');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('40','NULL','1','Titanfall');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('41','NULL','1','Final Fantasy Tactics');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('42','NULL','1','Halo Wars');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('43','NULL','1','Tales');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('44','NULL','1','Metal Gear');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('45','NULL','1','Pokemon');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('46','NULL','1','Hitman');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('47','NULL','1','Street Fighter');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('48','NULL','1','Banjo-Kazooie');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('49','NULL','1','Forza');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('50','NULL','1','Dark Souls');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('51','NULL','1','Far Cry');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('52','NULL','1','Angry Birds');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('53','NULL','1','Saints Row');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('54','NULL','1','Square Enix GO');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('55','NULL','1','Destiny');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('56','NULL','1','Injustice');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('57','NULL','1','Sonic The Hedgehog');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('58','NULL','1','Mortal Kombat');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('59','NULL','1','Dragon Ball');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('60','NULL','1','Donkey Kong');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('61','NULL','1','SteamWorld');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('62','NULL','1','Life Is Strange');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('63','NULL','1','Wolfenstein');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('64','NULL','1','WarioWare');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('65','NULL','1','Star Wars Battlefront');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('66','NULL','1','Mario Kart');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('67','NULL','1','Overcooked');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('68','NULL','1','Middle-earth');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('69','NULL','1','Phantasy Star');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('70','NULL','1','Kirby');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('71','NULL','1','Star Fox');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('72','NULL','1','Dragon Quest');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('73','NULL','1','Earthbound');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('74','NULL','1','F-ZERO');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('75','NULL','1','Nier');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('76','NULL','1','Crash Bandicoot');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('77','NULL','1','Ninja Gaiden');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('78','NULL','1','Yakuza');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('79','NULL','1','Guardians of the Galaxy');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('80','NULL','1','Marvel');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('81','80','1','Marvel Snap');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('82','NULL','1','DOOM');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('84','NULL','1','Paper Mario');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('85','80','1','Spider-Man');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('86','NULL','1','Uncharted');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('87','NULL','1','Warhammer');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('88','NULL','1','God of War');
INSERT IGNORE INTO `series` (`SERIES_ID`,`PARENT_ID`,`Active`,`Name`) VALUES ('89','NULL','1','Ghost of Tsushima');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('1','2',b'1','Action-Adventure');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('2','2',b'1','Open World');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('3','2',b'1','Stealth');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('4','2',b'1','First Person Shooter');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('5','2',b'1','Third Person Shooter');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('6','2',b'1','Twin Stick Shooter');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('7','2',b'1','Rail Shooter');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('8','2',b'1','2D Platformer');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('9','2',b'1','3D Platformer');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('10','2',b'1','Roguelike');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('11','2',b'1','Card & Board');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('12','2',b'1','Role-Playing');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('13','2',b'1','Turn-Based RPG');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('14','2',b'1','Metroidvania');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('15','2',b'1','Level Editor');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('16','2',b'1','Fighting');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('17','2',b'1','Action RPG');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('18','2',b'1','Loot RPG');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('19','2',b'1','Action');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('20','4',b'1','Kinect');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('21','2',b'1','Game Collection');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('22','2',b'1','Vehicular Combat');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('23','2',b'1','Digging');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('24','2',b'1','Puzzle');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('25','2',b'1','Physics Puzzle');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('26','2',b'1','Tactical RPG');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('27','2',b'1','Matching Puzzle');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('28','2',b'1','Strategy');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('29','2',b'1','Real Time Strategy');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('30','2',b'1','Turn-Based Strategy');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('31','2',b'1','Dongeon Crawler');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('32','2',b'1','Tower Defense');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('33','2',b'1','Music & Rhythm');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('34','2',b'1','Mech Shooter');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('35','2',b'1','Hack & Slash');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('36','2',b'1','Run & Gun');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('37','2',b'1','Puzzle Platformer');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('38','4',b'1','VR');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('39','2',b'1','Simulation');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('40','2',b'1','Racing');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('41','2',b'1','Card Collecting');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('42','2',b'1','Survival Craft');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('43','2',b'1','Point & Click Adventure');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('44','2',b'1','MMORPG');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('45','2',b'1','Survival Horror');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('46','2',b'1','Brick Building');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('47','2',b'1','Puzzle Shooter');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('48','2',b'1','Urban Sandbox');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('49','2',b'1','Brawler');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('50','2',b'1','Class-Based Shooter');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('51','2',b'1','Idle Game');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('52','2',b'1','Platform Fighter');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('53','2',b'1','Battle Royale');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('54','2',b'1','Pinball');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('55','2',b'1','Souls-like');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('56','2',b'1','Naval');
INSERT IGNORE INTO `tag` (`TAG_ID`,`TAGCAT_ID`,`Active`,`Name`) VALUES ('57','2',b'1','Sandbox');
INSERT IGNORE INTO `tagcat` (`TAGCAT_ID`,`Active`,`Name`) VALUES ('1',b'1','Genreral');
INSERT IGNORE INTO `tagcat` (`TAGCAT_ID`,`Active`,`Name`) VALUES ('2',b'1','Genre');
INSERT IGNORE INTO `tagcat` (`TAGCAT_ID`,`Active`,`Name`) VALUES ('3',b'1','Universe');
INSERT IGNORE INTO `tagcat` (`TAGCAT_ID`,`Active`,`Name`) VALUES ('4',b'1','Accessory');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('1',b'1','Sunset Overdrive','1','2014-10-28','0','36');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('2',b'1','Halo Channel','2','2014-11-11','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('3',b'1','Destiny','1','2014-00-00','55','13');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('15',b'1','Borderlands 2','1','0000-00-00','10','7');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('14',b'1','Halo: The Master Chief Collection','1','2014-11-11','3','3');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('11',b'1','L.A. Noire','1','2011-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('16',b'1','Grand Theft Auto V','1','2013-01-02','25','38');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('17',b'1','Dishonored','1','2012-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('18',b'1','Killer Instinct','1','2013-00-00','11','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('19',b'1','Super Smash Bros. for Wii U','1','2014-11-21','9','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('20',b'1','Project Spark','1','0000-00-00','0','35');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('21',b'1','LIMBO','1','0000-00-00','0','23');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('22',b'1','Persona 4: Golden','1','0000-00-00','27','42');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('23',b'1','Bad Piggies','1','0000-00-00','0','56');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('24',b'1','Theatrhythm Final Fantasy: Curtain Call','1','2014-04-24','8','4');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('25',b'1','Dragon Age II','1','0000-00-00','6','14');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('26',b'1','Magic 2013','1','0000-00-00','30','29');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('27',b'1','Ryse: Son of Rome','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('28',b'1','Middle-earth: Shadow of Mordor','1','0000-00-00','68','20');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('29',b'1','Game of Thrones - A Telltale Games Series','1','2014-12-03','0','6');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('30',b'0','Viva PiÃ±ata: TIP','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('31',b'1','Catherine','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('32',b'1','Diablo III: Reaper of Souls','1','2014-08-19','4','17');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('33',b'1','Halo 5: Guardians','1','2015-11-27','3','3');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('34',b'1','Force Unleashed II','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('35',b'1','RESIDENT EVIL 6','1','0000-00-00','28','11');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('36',b'1','Minecraft: Xbox 360 Edition','1','0000-00-00','24','37');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('37',b'1','XCOM: Enemy Within','1','2013-11-12','29','43');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('38',b'1','Defiance','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('39',b'1','D4: Dark Dreams Dont Die','1','2014-09-19','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('40',b'1','StarCraft II','1','0000-00-00','32','17');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('49',b'1','Fallout 4','1','0000-00-00','2','2');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('42',b'1','BioShock Infinite','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('43',b'1','Tales from the Borderlands','1','2014-11-26','0','6');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('44',b'1','Halo: Spartan Assault','1','2013-12-23','3','3');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('45',b'1','Dragon Age: Inquisition','1','2014-11-18','6','14');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('46',b'1','LEGO Marvel Super Heroes','1','0000-00-00','15','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('47',b'1','Ori and the Blind Forest','1','0000-00-00','72','15');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('48',b'1','Eternal Poison','1','2008-11-11','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('50',b'1','MASSIVE CHALICE','1','0000-00-00','0','8');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('51',b'1','Desert Ashes','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('52',b'1','Super Mario Maker','1','0000-00-00','1','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('53',b'1','LEGO Batman 3: Beyond Gotham','1','0000-00-00','16','10');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('54',b'1','Rare Replay','1','0000-00-00','0','16');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('55',b'1','Dissidia: Final Fantasy','1','0000-00-00','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('56',b'1','Fire Emblem: Awakening','1','0000-00-00','17','18');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('57',b'1','Might & Magic: Clash of Heroes','1','0000-00-00','0','19');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('58',b'1','Batman: Arkham Knight','1','0000-00-00','19','9');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('59',b'1','Tom Clancy The Division','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('60',b'1','The Jackbox Party Pack','1','0000-00-00','34','22');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('61',b'1','Xenosaga','1','0000-00-00','20','21');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('62',b'1','The Witcher 3: Wild Hunt','1','0000-00-00','18','24');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('63',b'1','Microsoft Mahjong','1','0000-00-00','0','34');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('64',b'1','Final Fantasy X HD','1','0000-00-00','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('65',b'1','The Jackbox Party Pack 2','1','0000-00-00','34','22');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('66',b'1','Assassin''s Creed IV: Black Flag','1','2013-09-19','21','25');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('67',b'1','Call of Duty: Advanced Warfare','1','0000-00-00','33','28');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('68',b'1','Magic Duels','1','0000-00-00','30','29');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('69',b'1','Forza Horizon 2 Presents Fast & Furious','1','0000-00-00','49','30');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('70',b'1','Fire Emblem Fates: Birthright','1','2016-02-00','17','18');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('71',b'1','Defense Grid 2','1','0000-00-00','0','27');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('72',b'1','DmC Devil May Cry: Definitive Edition','1','0000-00-00','23','31');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('73',b'1','Strider','1','0000-00-00','0','32');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('74',b'1','Plants vs. Zombies Garden Warfare','1','0000-00-00','37','33');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('75',b'1','Microsoft Solitaire Collection','1','0000-00-00','0','34');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('76',b'1','Life Is Strange','1','0000-00-00','62','26');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('77',b'1','Borderlands','1','0000-00-00','10','7');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('78',b'1','Hand of Fate','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('79',b'1','Steamworld Dig','1','0000-00-00','61','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('80',b'1','Lords of the Fallen','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('81',b'1','Super Metroid','1','0000-00-00','22','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('82',b'1','Super Time Force','1','0000-00-00','0','19');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('83',b'1','Xbox Fitness','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('84',b'1','Minecraft: Xbox One Edition','1','0000-00-00','24','37');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('85',b'1','Final Fantasy Type-0 HD','1','0000-00-00','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('86',b'1','Titanfall','1','0000-00-00','40','49');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('87',b'1','Minecraft','1','0000-00-00','24','37');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('88',b'1','Quantum Break','1','2016-04-00','0','39');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('89',b'1','What in the World?','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('90',b'1','FINAL FANTASY XV','1','2016-11-29','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('91',b'1','Fallout 3','1','0000-00-00','2','2');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('92',b'1','TRON RUN/r','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('93',b'1','Rocksmith 2014','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('94',b'1','Fusion Dots','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('95',b'1','Dance Dance Revolution X2','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('96',b'1','Battleborn','1','2016-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('97',b'1','The Swapper','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('98',b'1','Treasures of Montezuma Blitz','1','0000-00-00','26','40');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('99',b'1','WarioWare, inc.','1','0000-00-00','64','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('100',b'1','Gears of War 4','1','2016-00-00','12','45');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('101',b'1','Treasures of Montezuma Arena','1','0000-00-00','26','40');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('102',b'1','Mass Effect: Infiltrator','1','0000-00-00','5','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('103',b'1','Overwatch','1','2016-00-00','0','17');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('104',b'1','Disney Fantasia: Music Evolved','1','0000-00-00','0','41');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('105',b'1','Final Fantasy','1','0000-00-00','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('106',b'1','The Wolf Among Us','1','0000-00-00','0','6');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('107',b'1','Chaos Rings','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('108',b'1','So Many Me','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('109',b'1','Rogue Legacy','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('110',b'1','Guitar Hero Live','1','0000-00-00','31','44');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('111',b'1','Killer Instinct 2 Classic','1','0000-00-00','11','47');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('112',b'1','The Legend of Zelda: The Minish Cap','1','0000-00-00','35','11');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('113',b'1','Hexic 2','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('114',b'1','Fruit Ninja Kinect 2','1','0000-00-00','36','46');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('115',b'1','Mega Man X5','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('116',b'1','Tactics Ogre: Let Us Cling Together','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('117',b'1','Chivalry: Medieval Warfare','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('118',b'1','Xenosaga Episode II','1','0000-00-00','20','21');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('119',b'1','Dead Rising 3','1','0000-00-00','38','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('120',b'1','Metroid Fusion','1','0000-00-00','22','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('121',b'1','Alan Wake','1','0000-00-00','0','39');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('122',b'1','Rocket League','1','2015-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('123',b'1','The Legend of Zelda: The Wind Waker HD','1','0000-00-00','35','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('124',b'1','Killer Instinct Classic','1','0000-00-00','11','47');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('125',b'1','Deus Ex: Human Revolution','1','0000-00-00','39','48');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('126',b'1','Conker''s Bad Fur Day','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('127',b'1','Dead or Alive 5 Last Round','1','0000-00-00','69','64');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('128',b'1','Final Fantasy Tactics: The War of the Lions','1','0000-00-00','41','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('129',b'1','Halo Wars 2 Beta','1','0000-00-00','42','50');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('130',b'1','Tales of Symphonia','1','0000-00-00','43','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('131',b'1','The Crew','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('132',b'1','Neverwinter','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('133',b'1','Vitamin Z','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('134',b'1','Goat Simulator','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('135',b'1','Pocket Trains','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('136',b'1','Killer Instinct Gold','1','0000-00-00','11','16');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('137',b'1','Blast Corps','1','0000-00-00','0','16');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('138',b'1','Angry Birds Stella','1','0000-00-00','52','56');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('139',b'1','Metal Gear Solid V: Ground Zeroes','1','0000-00-00','44','51');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('140',b'1','Tumblestone','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('141',b'1','Fat Princess: Piece of Cake','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('142',b'1','Gears of War: Judgment','1','0000-00-00','12','12');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('143',b'1','Crystal Defenders','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('144',b'1','Battlefield Hardline','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('145',b'1','PokÃ©mon GO','1','2016-00-00','45','52');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('146',b'1','Tap My Katamari','1','2016-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('147',b'1','Tap Titans','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('148',b'1','Final Fantasy: Record Keeper','1','0000-00-00','7','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('149',b'1','Hawken','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('150',b'1','StreetPass Mii Plaza','1','0000-00-00','0','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('151',b'1','Hitman GO','1','0000-00-00','54','53');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('152',b'1','Red Dead Redemption','1','0000-00-00','73','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('153',b'1','FRU','1','2016-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('154',b'1','Street Fighter V','1','2016-00-00','47','11');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('155',b'1','Job Simulator','1','2016-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('156',b'1','Titanfall 2','1','2016-00-00','40','49');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('157',b'1','Divekick','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('158',b'1','Deus Ex: Mankind Divided','1','2016-08-01','39','48');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('159',b'1','Hearthstone: Heroes of Warcraft','1','0000-00-00','0','17');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('160',b'1','Sportsfriends','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('161',b'1','Space Pirate Trainer','1','2016-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('162',b'1','Banjo-Kazooie','1','0000-00-00','48','16');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('163',b'1','Crimson Dragon','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('164',b'1','Forza Horizon','1','0000-00-00','49','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('165',b'1','Picross 3D: Round 2','1','2016-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('166',b'1','Assassin''s Creed Chronicles: China','1','0000-00-00','21','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('167',b'1','Xenosaga Episode III','1','0000-00-00','20','21');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('168',b'1','Fallout Shelter','1','2015-00-00','2','2');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('169',b'1','Warframe','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('170',b'1','Gems of War','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('171',b'1','Murdered: Soul Suspect','1','2014-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('172',b'1','Metal Gear Solid V: The Phantom Pain','1','2015-00-00','44','51');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('173',b'1','Burrito Bison: Launcha Libre','1','2016-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('174',b'1','ReCore','1','2016-09-13','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('175',b'1','Terraria','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('176',b'1','Minecraft: Story Mode','1','0000-00-00','0','6');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('177',b'1','Batman - The Telltale Series ','1','2016-08-02','0','6');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('178',b'1','Grow Up','1','2016-08-16','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('179',b'1','Spelunky','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('180',b'1','XCOM 2','1','2016-09-27','29','43');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('181',b'1','HITMAN','1','2016-03-11','46','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('182',b'1','Dark Souls','1','2011-00-00','50','59');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('183',b'1','Crypt of the NecroDancer','1','2015-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('184',b'1','Super Mario Galaxy 2','1','2010-00-00','1','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('185',b'1','Call of Duty: Infinite Warfare','1','2016-11-04','33','54');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('186',b'1','Super Meat Boy','1','2010-01-01','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('187',b'1','Far Cry 4','1','2014-11-18','51','55');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('188',b'1','LEGO Dimensions','1','2015-09-27','0','10');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('189',b'1','Metroid II: Return of Samus','1','1991-00-00','22','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('190',b'1','SUPERHOT','1','2016-05-03','75','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('191',b'1','Deus Ex GO','1','2016-08-18','54','53');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('192',b'1','The Jackbox Party Pack 3','1','2016-10-21','34','22');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('193',b'1','Unravel','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('194',b'1','Perfect Dark','1','0000-00-00','0','16');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('195',b'1','Assassin''s Creed Syndicate','1','0000-00-00','21','25');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('196',b'1','Tomb Raider - Definitive Edition','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('197',b'1','Gravity Rush','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('198',b'1','Zelda II: The Adventure of Link','1','0000-00-00','35','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('199',b'1','Saints Row: Gat Out of Hell','1','0000-00-00','53','57');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('200',b'1','Injustice: Gods Among Us','1','0000-00-00','56','58');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('201',b'1','Final Fantasy Tactics A2: Grimoire of the Rift','1','0000-00-00','41','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('202',b'1','Final Fantasy: Brave Exvius','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('203',b'1','Sleeping Dogs: Definitive Edition','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('204',b'1','Fire Emblem Heroes','1','2017-02-02','17','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('205',b'1','Lara Croft GO','1','0000-00-00','54','53');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('206',b'1','Gwent: The Witcher Card Game','1','0000-00-00','0','24');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('207',b'1','Wolfenstein: The New Order','1','0000-00-00','63','61');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('208',b'1','For Honor','1','2017-02-14','0','55');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('209',b'1','Halo Wars 2','1','2017-02-21','42','50');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('210',b'1','The Legend of Zelda: Skyward Sword','1','0000-00-00','35','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('211',b'1','PewDiePie''s Tuber Simulator','1','2016-09-20','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('212',b'1','Dragon Ball Xenoverse 2','1','0000-00-00','59','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('213',b'1','The Banner Saga','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('214',b'1','A King''s Tale: Final Fantasy XV','1','2016-11-29','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('215',b'1','Lies of Astaroth','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('216',b'1','Evolve','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('217',b'1','Mass Effect: Andromeda','1','2017-03-21','5','14');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('218',b'1','Back to the Future: The Game','1','0000-00-00','0','6');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('219',b'1','Super Mario Run','1','2017-03-22','1','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('220',b'1','Trove','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('221',b'1','Axiom Verge','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('222',b'1','The Legend of Zelda: Breath of the Wild','1','2017-03-03','35','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('223',b'1','Prey','1','2017-05-05','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('224',b'1','Snipperclips: Cut It Out, Together!','1','2017-03-03','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('225',b'1','Rick and Morty: Virtual Rick-ality','1','2017-04-20','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('226',b'1','Blue Dragon','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('227',b'1','Phantom Dust','1','2017-05-16','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('228',b'1','Jet Force Gemini','1','0000-00-00','0','16');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('229',b'1','Beyond Good & Evil HD','1','0000-00-00','0','25');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('230',b'1','Ultimate Chicken Horse','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('231',b'1','Watch_Dogs','1','0000-00-00','0','55');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('232',b'1','Destiny 2 Beta','1','0000-00-00','55','13');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('233',b'1','#IDARB','1','2015-01-30','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('234',b'1','Peggle 2','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('235',b'1','Runbow','1','2017-07-16','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('236',b'1','Toto Temple Deluxe','1','2015-09-30','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('237',b'1','Devil May Cry 4 Special Edition','1','0000-00-00','23','11');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('238',b'1','Injustice 2','1','2017-05-16','56','58');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('239',b'1','Marvel Heroes Omega','1','2017-06-30','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('240',b'1','Mario Kart 64','1','0000-00-00','66','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('241',b'1','Rivals of Aether','1','2017-08-22','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('242',b'1','Path of Exile','1','2017-08-23','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('243',b'1','Mario + Rabbids: Kingdom Battle','1','2017-08-29','0','25');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('244',b'1','Metroid: Samus Returns','1','2017-09-15','22','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('245',b'1','NeuroVoider','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('246',b'1','Overcooked Special Edition','1','0000-00-00','67','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('247',b'1','Oxenfree','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('248',b'1','Clicker Heroes','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('249',b'1','Super Mario Odyssey','1','2017-10-27','1','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('250',b'1','Dark Souls III','1','0000-00-00','50','59');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('251',b'1','Assassin''s Creed Origins','1','2017-10-27','21','55');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('252',b'1','Stranger Things: The Game','1','2017-10-04','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('254',b'1','Sonic Adventure 2','1','0000-00-00','57','60');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('255',b'1','Mortal Kombat X','1','0000-00-00','58','58');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('256',b'1','Chariot','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('257',b'1','Lovers in a Dangerous Spacetime','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('258',b'1','No Heroes Allowed: No Puzzles Either!','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('259',b'1','Microsoft Bingo','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('260',b'1','Destiny 2','1','2017-09-06','55','13');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('261',b'1','The Walking Dead: Michonne','1','0000-00-00','0','6');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('262',b'1','HQ Trivia','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('263',b'1','SUPERHOT VR','1','0000-00-00','75','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('264',b'1','Microsoft Ultimate Word Games','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('265',b'1','Shadow Complex Remastered','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('266',b'1','Naruto Shippuden: Ultimate Ninja Storm 4','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('267',b'1','Gang Beasts','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('268',b'1','Pit People','1','2018-03-02','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('269',b'1','Burnout Paradise','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('270',b'1','The Witness','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('271',b'1','Octopath Traveler','1','2018-07-13','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('272',b'1','The Legend of Zelda: A Link to the Past','1','0000-00-00','35','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('273',b'1','Donkey Kong Country','1','0000-00-00','60','16');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('274',b'1','Dragon Ball Legends','1','2018-05-18','59','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('275',b'1','Inside','1','0000-00-00','0','23');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('276',b'1','SteamWorld Dig 2','1','0000-00-00','61','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('277',b'1','The Awesome Adventures of Captain Spirit','1','2018-06-25','62','26');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('278',b'1','Slime Rancher','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('279',b'1','Death Squared','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('280',b'1','OnRush','1','2018-06-05','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('281',b'1','Thumper','1','2017-07-18','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('282',b'1','Dark Souls: Remastered','1','2018-05-25','50','59');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('283',b'1','Super Mario World','1','0000-00-00','1','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('284',b'1','Super Mario World 2: Yoshi''s Island','1','1995-08-04','0','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('285',b'1','Super Bomberman R','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('286',b'1','DOOM','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('287',b'1','Sonic CD','1','0000-00-00','57','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('288',b'1','Life is Strange 2','1','2018-09-27','62','26');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('289',b'1','Brawlhalla','1','2018-11-06','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('290',b'1','Far Cry 5','1','2018-03-27','51','55');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('291',b'1','Star Fox 2','1','0000-00-00','0','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('292',b'1','Super Smash Bros. Ultimate','1','2018-12-07','9','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('293',b'1','Max: The Curse of Brotherhood','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('294',b'1','Call of Duty: WWII','1','0000-00-00','33','28');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('295',b'1','Rayman Legends','1','0000-00-00','0','25');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('296',b'1','SpeedRunners','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('297',b'1','Overcooked','1','0000-00-00','67','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('298',b'1','Drawful 2','1','0000-00-00','34','22');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('299',b'1','Donut County','1','2018-12-18','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('300',b'1','WarioWare Gold','1','2018-01-04','64','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('301',b'1','Celeste','1','2018-01-26','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('302',b'1','Warios Woods','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('303',b'1','Mario Kart 8 Deluxe','1','0000-00-00','66','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('304',b'1','Super Mario Party','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('305',b'1','Anthem','1','2019-02-22','0','14');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('306',b'1','Apex Legends','1','2019-02-04','0','49');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('307',b'1','Life is Strange: Before The Storm','1','0000-00-00','62','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('308',b'1','Crackdown 3','1','2019-02-15','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('309',b'1','Devil May Cry 5','1','2019-03-08','23','11');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('310',b'1','Mutant Year Zero: Road to Eden','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('311',b'1','SOUL CALIBUR VI','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('312',b'1','Marvel vs. Capcom: Infinite','1','0000-00-00','0','11');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('313',b'1','Star Wars Battlefront II','1','0000-00-00','65','62');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('314',b'1','Monster Hunter: World','1','0000-00-00','0','11');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('315',b'1','Final Fantasy VII','1','2019-03-26','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('316',b'1','Joggernauts','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('317',b'1','Wargroove','1','2019-02-01','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('318',b'1','NieR: Automata','1','0000-00-00','75','63');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('319',b'1','Surviving Mars','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('320',b'1','Magic: The Gathering Arena','1','2018-00-00','30','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('321',b'1','The Elder Scrolls: Blades','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('322',b'1','Human Fall Flat','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('323',b'1','Wolfenstein II: The New Colossus','1','0000-00-00','63','61');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('324',b'1','Hollow Knight','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('325',b'1','Fallout 76','1','0000-00-00','2','2');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('326',b'1','Cadence of Hyrule','1','2019-06-12','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('327',b'1','Halo: Reach','1','0000-00-00','3','13');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('328',b'1','Super Smash Bros. Brawl','1','0000-00-00','9','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('329',b'1','Mario Kart Wii','1','0000-00-00','66','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('330',b'1','Overcooked! 2','1','0000-00-00','67','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('331',b'1','Super Mario Maker 2','1','2019-06-28','1','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('332',b'1','Castlevania: Symphony of the Night','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('333',b'1','Middle-earth: Shadow of War','1','0000-00-00','68','20');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('334',b'1','Stardew Valley','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('335',b'1','Void Bastards','1','2019-05-29','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('336',b'1','Dragon Ball FighterZ','1','0000-00-00','59','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('337',b'1','Phantasy Star Online Episode I & II','1','0000-00-00','71','65');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('338',b'1','Outer Wilds','1','2019-05-29','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('339',b'1','Gears of War: Ultimate Edition','1','0000-00-00','12','45');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('340',b'1','Tom Clancy''s Rainbow Six Siege','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('341',b'1','Yoku''s Island Express','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('342',b'1','Final Fantasy VIII Remastered','1','2019-09-03','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('343',b'1','Portal Knights','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('344',b'1','Gears POP!','1','2019-08-22','12','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('345',b'1','Dead Cells','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('346',b'1','Gears 5','1','2019-09-10','12','45');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('347',b'1','Cuphead','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('348',b'1','Wild Guns','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('349',b'1','The King of Dragons','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('350',b'1','Jump Force','1','2019-02-15','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('351',b'1','Gears of War 2','1','0000-00-00','12','12');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('352',b'1','Yooka-Laylee','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('353',b'1','The Outer Worlds','1','2019-10-25','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('354',b'1','Minit','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('355',b'1','Control','1','2019-08-27','0','39');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('356',b'1','Dead or Alive 6','1','2019-03-01','69','64');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('357',b'1','Hellblade: Senua''s Sacrifice','1','0000-00-00','0','31');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('358',b'1','Dead Rising 4','1','0000-00-00','38','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('359',b'1','Rise of the Tomb Raider','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('360',b'1','Afterparty','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('361',b'1','The Jackbox Party Pack 5','1','0000-00-00','34','22');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('362',b'1','Saints Row IV: Re-Elected','1','0000-00-00','53','57');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('363',b'1','Bloodstained: Ritual of the Night','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('364',b'1','Marvel''s Spider-Man','1','0000-00-00','69','36');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('365',b'1','Sonic Mania','1','0000-00-00','57','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('366',b'1','Heave Ho','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('367',b'1','Batman: Arkham Asylum','1','0000-00-00','19','9');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('368',b'1','Poopdie','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('369',b'1','Phantasy Star Online 2','1','2020-03-16','69','65');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('370',b'1','God of War','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('371',b'1','Sayonara Wild Hearts','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('372',b'1','DEATH STRANDING','1','0000-00-00','0','51');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('373',b'1','Yakuza 0','1','2020-02-26','78','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('374',b'1','Ori and the Will of the Wisps','1','2020-03-11','72','15');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('375',b'1','LEGO Worlds','1','0000-00-00','0','10');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('376',b'1','Dreams','1','2020-02-14','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('377',b'1','Beyond: Two Souls','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('378',b'1','Pewdiepie''s Pixelings','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('379',b'1','Pikuniku','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('380',b'1','Final Fantasy VII Remake','1','2020-04-10','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('381',b'1','Bridge Constructor Portal','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('382',b'1','The Jackbox Party Pack 6','1','0000-00-00','34','22');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('383',b'1','Streets of Rage 4','1','2020-04-30','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('384',b'1','Forza Horizon 4','1','0000-00-00','49','67');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('385',b'1','The Last Remnant Remastered','1','0000-00-00','0','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('386',b'1','Uncharted: Drake''s Fortune','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('387',b'1','Minecraft Dungeons','1','2020-05-26','24','37');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('388',b'1','Journey to the Savage Planet','1','2020-01-28','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('389',b'1','Yakuza Kiwami','1','2020-04-22','78','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('390',b'1','Thronebreaker: The Witcher Tales','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('391',b'1','The Messenger','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('392',b'1','Red Dead Redemption 2','1','0000-00-00','73','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('393',b'1','Paper Mario: The Origami King','1','2020-07-17','74','18');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('394',b'1','Cities: Skylines','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('395',b'1','SUPERHOT: Mind Control Delete','1','2020-07-16','75','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('396',b'1','Battletoads','1','2020-08-20','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('397',b'1','Tell Me Why','1','2020-08-27','0','26');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('398',b'1','Final Fantasy Crystal Chronicles Remastered','1','2020-08-27','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('399',b'1','Enter the Gungeon','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('400',b'1','Neon Abyss','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('401',b'1','Carrion','1','2020-07-23','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('402',b'1','Spiritfarer','1','2020-08-18','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('403',b'1','Genshin Impact','1','2020-09-28','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('404',b'1','Super Mario Bros. 35','1','2020-10-01','1','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('405',b'1','Wasteland 3','1','2020-08-28','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('406',b'1','Dragon''s Dogma: Dark Arisen','1','0000-00-00','0','11');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('407',b'1','Gears Tactics','1','2020-04-28','12','45');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('408',b'1','Marvel''s Spider-Man: Miles Morales','1','2020-11-12','76','36');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('409',b'1','Hades','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('410',b'1','Lightning Returns: Final Fantasy XIII','1','0000-00-00','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('411',b'1','Sonic Adventure','1','0000-00-00','57','60');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('412',b'1','What Remains of Edith Finch','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('413',b'1','Cyberpunk 2077','1','2020-12-10','0','24');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('414',b'1','Tetris Effect: Connected','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('415',b'1','Star Wars Jedi: Fallen Order','1','0000-00-00','0','49');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('416',b'1','Forza Motorsport 6','1','0000-00-00','49','30');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('417',b'1','Sea of Thieves','1','0000-00-00','0','16');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('418',b'1','Persona 5 Royal','1','0000-00-00','27','42');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('419',b'1','Phantasy Star Online: Blue Burst','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('420',b'1','Final Fantasy XII The Zodiac Age','1','0000-00-00','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('421',b'1','Fallout: New Vegas','1','0000-00-00','2','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('422',b'1','Narita Boy','1','2021-03-30','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('423',b'1','Outriders','1','2021-04-01','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('424',b'1','Horizon Zero Dawn','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('425',b'1','Slay The Spire','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('426',b'1','No Man''s Sky','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('427',b'1','Scarlet Nexus','1','2021-06-25','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('428',b'1','Maneater','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('429',b'1','Yakuza: Like a Dragon','1','0000-00-00','78','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('430',b'1','Darkest Dungeon','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('431',b'1','World of Final Fantasy Maxima','1','0000-00-00','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('432',b'1','Marvel''s Avengers','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('433',b'1','The Ascent','1','2021-07-29','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('434',b'1','Katamari Damacy Reroll','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('435',b'1','Psychonauts 2','1','2021-08-25','0','8');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('436',b'1','Microsoft Wordament','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('437',b'1','The Artful Escape','1','2021-09-09','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('438',b'1','Metroid Dread','1','2021-10-08','22','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('439',b'1','Final Fantasy XIII','1','0000-00-00','7','5');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('440',b'1','Marvel''s Guardians of the Galaxy','1','2021-10-26','0','48');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('441',b'1','Halo Infinite','1','2021-12-08','3','3');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('442',b'1','Halo: Spartan Strike','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('443',b'1','The Forgotten City','1','2021-07-28','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('444',b'1','Forza Horizon 5','1','2021-11-09','49','64');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('445',b'1','Life is Strange: True Colors','1','2021-09-09','62','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('446',b'1','Splitgate','1','2021-07-27','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('447',b'1','Monster Train','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('448',b'1','Dragon Quest Builders 2','1','2021-05-04','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('449',b'1','Unpacking','1','2021-11-02','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('450',b'1','The Gunk','1','2021-12-16','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('451',b'1','Nobody Saves the World','1','2022-01-18','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('452',b'1','Super Puzzle Fighter II Turbo','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('453',b'1','Max Payne 2: The Fall of Max Payne','1','0000-00-00','0','39');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('454',b'1','South Park: The Stick of Truth','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('455',b'1','Elden Ring','1','2022-02-25','0','59');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('456',b'1','Triangle Strategy','1','2022-03-04','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('457',b'1','Super Mario 3D World + Bowsers Fury','1','0000-00-00','1','1');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('458',b'1','Tunic','1','2022-03-16','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('459',b'1','Stranger of Paradise: Final Fantasy Origin','1','2022-03-18','7','66');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('460',b'1','Star Wars: Squadrons','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('461',b'1','Phoenix Wright: Ace Attorney Trilogy','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('462',b'1','Ghost of Tsushima','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('463',b'1','Bugsnax','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('464',b'1','Rogue Legacy 2','1','2022-04-28','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('465',b'1','Fall Guys','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('466',b'1','PowerWash Simulator','1','0000-00-00','0','0');
INSERT IGNORE INTO `game` (`GAME_ID`,`Active`,`Name`,`Type`,`ReleaseDate`,`SERIES_ID`,`DEV_ID`) VALUES ('467',b'1','Tinykin','1','2022-08-30','0','0');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('1','1','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('2','2','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('3','3','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('14','16','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('13','15','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('12','14','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('9','11','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('15','17','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('16','18','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('17','19','3');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('18','20','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('19','21','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('20','22','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('21','23','7');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('22','24','4');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('23','25','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('24','26','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('25','27','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('26','28','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('27','29','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('28','30','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('29','31','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('30','32','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('31','33','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('32','34','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('33','35','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('34','36','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('35','37','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('36','38','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('37','39','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('38','40','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('39','41','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('40','42','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('41','43','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('42','44','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('43','45','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('44','46','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('45','47','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('46','15','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('47','48','9');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('48','49','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('49','50','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('50','51','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('51','51','0');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('52','52','3');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('53','53','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('54','54','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('55','55','12');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('56','56','4');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('57','57','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('58','58','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('59','59','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('60','60','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('61','61','9');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('62','62','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('63','63','7');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('64','64','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('65','65','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('66','67','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('67','66','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('68','68','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('69','69','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('70','70','4');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('71','71','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('72','72','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('73','73','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('74','74','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('75','75','7');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('76','76','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('77','77','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('78','78','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('79','79','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('80','80','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('81','81','13');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('82','82','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('83','83','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('84','84','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('85','85','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('86','86','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('87','87','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('88','88','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('89','89','7');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('90','90','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('91','91','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('92','92','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('93','93','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('94','94','7');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('95','75','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('96','95','9');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('97','96','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('98','97','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('99','98','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('100','99','14');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('101','100','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('102','101','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('103','102','7');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('104','103','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('105','104','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('106','105','7');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('107','106','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('108','107','7');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('109','108','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('110','109','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('111','110','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('112','111','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('113','112','14');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('114','113','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('115','114','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('116','115','8');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('117','116','12');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('118','117','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('119','118','9');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('120','119','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('121','120','14');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('122','121','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('123','122','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('124','123','3');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('125','124','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('126','125','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('127','126','17');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('128','127','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('129','128','12');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('130','129','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('131','130','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('132','130','18');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('133','131','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('134','132','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('135','133','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('136','134','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('137','135','22');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('138','136','17');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('139','137','17');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('140','138','7');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('141','139','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('142','140','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('143','141','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('144','142','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('145','143','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('146','144','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('147','145','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('148','146','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('149','147','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('150','148','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('151','149','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('152','150','4');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('153','151','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('154','152','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('155','153','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('156','154','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('157','155','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('158','156','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('159','157','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('160','158','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('161','159','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('162','160','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('163','161','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('164','162','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('165','163','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('166','164','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('167','165','4');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('168','166','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('169','167','9');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('170','168','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('171','169','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('172','170','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('173','171','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('174','172','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('175','173','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('176','174','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('177','175','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('178','176','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('179','177','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('180','178','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('181','179','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('182','180','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('183','181','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('184','182','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('185','183','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('186','184','19');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('187','185','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('188','186','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('189','187','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('190','188','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('191','189','15');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('192','190','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('193','191','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('194','192','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('195','193','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('196','194','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('197','195','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('198','196','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('199','197','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('200','198','16');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('201','199','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('202','200','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('203','201','20');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('204','202','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('205','203','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('206','204','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('207','205','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('208','206','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('209','207','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('210','208','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('211','209','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('212','168','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('213','210','19');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('214','211','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('215','212','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('216','213','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('217','214','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('218','215','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('219','216','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('220','217','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('221','218','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('222','219','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('223','220','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('224','221','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('225','222','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('226','223','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('227','224','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('228','225','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('229','226','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('230','227','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('231','228','17');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('232','229','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('233','230','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('234','231','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('235','232','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('236','233','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('237','234','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('238','235','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('239','236','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('240','237','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('241','238','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('242','239','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('243','240','17');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('244','241','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('245','60','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('246','243','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('247','242','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('248','244','4');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('249','245','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('250','246','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('251','247','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('252','248','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('253','249','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('254','250','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('255','251','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('256','252','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('257','253','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('258','254','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('259','255','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('260','256','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('261','257','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('262','258','5');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('263','259','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('264','260','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('265','261','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('266','262','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('267','263','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('268','264','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('269','265','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('270','266','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('271','267','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('272','122','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('273','268','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('274','269','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('275','270','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('276','271','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('277','272','13');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('278','273','13');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('279','274','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('280','275','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('281','276','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('282','277','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('283','278','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('284','279','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('285','280','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('286','281','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('287','282','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('288','283','13');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('289','284','13');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('290','285','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('291','286','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('292','287','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('293','288','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('294','183','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('295','289','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('296','290','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('297','291','13');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('298','292','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('299','293','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('300','294','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('301','295','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('302','296','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('303','297','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('304','298','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('305','299','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('306','300','4');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('307','238','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('308','301','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('309','302','16');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('310','303','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('311','304','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('312','305','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('313','306','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('314','307','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('315','308','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('316','309','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('317','310','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('318','311','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('319','312','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('320','313','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('321','314','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('322','315','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('323','316','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('324','317','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('325','318','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('326','319','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('327','320','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('328','321','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('329','322','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('330','323','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('331','324','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('332','325','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('333','326','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('334','327','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('335','328','19');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('336','329','19');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('337','330','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('338','331','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('339','332','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('340','333','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('341','334','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('342','335','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('343','336','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('344','337','18');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('345','338','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('346','339','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('347','340','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('348','341','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('349','342','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('350','343','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('351','344','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('352','345','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('353','346','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('354','347','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('355','348','13');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('356','349','13');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('357','350','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('358','351','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('359','352','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('360','353','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('361','354','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('362','355','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('363','356','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('364','357','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('365','358','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('366','359','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('367','360','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('368','87','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('369','330','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('370','361','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('371','362','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('372','16','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('373','363','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('374','364','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('375','365','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('376','366','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('377','109','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('378','367','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('379','365','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('380','368','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('381','369','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('382','370','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('383','371','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('384','372','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('385','373','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('386','374','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('387','375','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('388','376','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('389','377','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('390','378','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('391','379','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('392','380','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('393','381','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('394','382','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('395','298','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('396','383','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('397','384','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('398','260','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('399','385','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('400','386','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('401','387','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('402','388','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('403','389','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('404','390','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('405','391','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('406','392','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('407','393','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('408','394','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('409','395','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('410','396','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('411','397','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('412','398','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('413','399','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('414','400','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('415','401','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('416','402','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('417','403','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('418','404','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('419','405','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('420','406','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('421','407','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('422','408','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('423','409','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('424','410','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('425','411','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('426','412','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('427','177','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('428','412','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('429','413','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('430','414','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('431','415','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('432','416','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('433','417','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('434','418','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('435','419','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('436','420','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('437','421','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('438','422','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('439','423','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('440','424','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('441','425','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('442','423','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('443','260','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('444','414','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('445','395','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('446','384','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('447','426','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('448','427','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('449','428','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('450','429','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('451','430','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('452','431','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('453','432','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('454','433','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('455','434','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('456','435','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('457','436','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('458','409','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('459','374','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('460','437','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('461','438','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('462','439','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('463','440','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('464','441','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('465','442','6');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('466','443','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('467','444','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('468','445','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('469','446','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('470','447','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('471','448','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('472','449','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('473','450','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('474','451','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('475','452','2');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('476','453','21');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('477','454','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('478','455','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('479','456','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('480','457','24');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('481','458','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('482','459','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('483','460','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('484','461','1');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('485','75','23');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('486','462','11');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('487','463','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('488','464','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('489','465','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('490','466','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('491','413','25');
INSERT IGNORE INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`,`GAME_ID`,`PLATFORM_ID`) VALUES ('492','467','25');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('1','1','66');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('2','2','66');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('3','1','28');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('4','2','28');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('5','8','109');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('6','10','109');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('7','4','3');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('8','11','75');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('9','4','33');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('10','12','118');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('11','13','118');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('12','12','61');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('13','13','61');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('14','8','81');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('15','14','81');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('16','16','18');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('17','16','127');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('18','16','124');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('19','16','111');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('20','12','45');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('21','17','45');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('23','12','125');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('24','3','125');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('25','18','3');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('26','8','120');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('27','14','120');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('28','19','114');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('29','20','114');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('30','8','79');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('31','16','136');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('32','19','54');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('33','21','54');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('34','19','137');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('35','22','137');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('36','23','79');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('37','24','138');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('38','25','138');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('39','4','67');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('40','4','14');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('41','21','14');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('42','12','70');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('43','26','70');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('44','12','49');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('45','17','49');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('46','5','139');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('47','3','139');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('48','24','140');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('49','27','140');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('50','28','50');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('51','30','50');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('52','28','129');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('53','29','129');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('54','12','116');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('55','26','116');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('56','12','128');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('57','26','128');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('58','12','62');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('59','17','62');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('60','2','62');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('61','5','142');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('62','12','32');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('63','18','32');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('64','31','32');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('65','24','141');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('66','27','141');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('67','24','98');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('68','27','98');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('69','24','101');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('70','27','101');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('71','28','143');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('72','32','143');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('73','8','52');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('74','15','52');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('75','1','123');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('76','12','64');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('77','13','64');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('78','33','110');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('79','1','119');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('80','2','119');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('81','12','57');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('82','24','57');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('83','4','149');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('84','34','149');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('85','21','150');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('86','4','15');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('87','18','15');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('88','35','72');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('89','24','151');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('90','16','154');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('91','8','82');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('92','36','82');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('93','4','86');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('94','34','86');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('95','8','153');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('96','37','153');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('97','20','153');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('98','4','156');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('99','34','156');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('100','16','157');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('102','12','158');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('103','3','158');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('104','4','161');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('105','38','161');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('106','39','155');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('107','38','155');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('108','9','162');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('109','9','126');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('110','33','24');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('111','12','85');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('112','17','85');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('113','40','164');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('114','40','69');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('115','24','165');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('116','4','103');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('117','8','166');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('118','3','166');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('119','41','68');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('120','41','159');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('121','12','91');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('122','17','91');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('123','5','169');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('124','18','169');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('125','32','71');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('126','24','170');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('127','27','170');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('128','7','163');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('129','5','100');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('130','2','152');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('131','5','88');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('132','5','74');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('133','5','172');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('134','3','172');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('135','13','167');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('136','42','84');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('137','42','36');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('138','29','40');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('139','42','87');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('140','42','175');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('141','1','1');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('142','2','1');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('143','43','176');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('144','43','29');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('145','43','106');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('146','43','39');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('147','43','76');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('148','43','43');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('149','43','177');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('150','9','178');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('151','8','179');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('152','12','55');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('153','17','55');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('154','12','167');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('155','3','181');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('156','12','132');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('157','44','132');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('158','12','182');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('159','17','182');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('160','28','37');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('161','30','37');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('162','28','180');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('163','30','180');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('164','10','183');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('165','33','183');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('166','33','93');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('167','9','184');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('168','4','185');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('169','8','186');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('170','4','187');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('171','2','187');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('172','33','104');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('173','6','44');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('174','8','47');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('175','14','47');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('176','35','27');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('177','8','108');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('178','37','108');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('179','12','90');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('180','17','90');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('181','5','35');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('182','45','35');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('183','5','121');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('184','45','121');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('185','4','77');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('186','18','77');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('187','1','188');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('188','46','188');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('189','1','53');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('190','46','53');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('191','8','189');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('192','14','189');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('193','4','190');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('194','47','190');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('195','43','171');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('196','24','191');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('197','20','104');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('198','21','60');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('199','21','192');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('200','21','65');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('201','8','193');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('202','37','193');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('203','4','194');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('204','1','58');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('205','1','195');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('206','8','97');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('207','37','97');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('208','26','51');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('209','12','51');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('210','4','144');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('211','1','196');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('212','12','198');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('213','1','198');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('214','2','199');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('215','48','199');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('216','2','16');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('217','48','16');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('218','16','200');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('219','12','201');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('220','26','201');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('221','12','202');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('222','13','202');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('223','17','158');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('224','17','125');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('225','24','205');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('226','2','203');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('227','48','203');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('228','41','206');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('229','4','207');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('230','35','208');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('231','12','204');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('232','26','204');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('233','28','209');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('234','29','209');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('235','1','210');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('236','39','211');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('237','39','168');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('238','19','212');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('239','12','213');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('240','26','213');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('241','49','214');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('242','50','103');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('243','4','216');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('244','50','216');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('245','50','74');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('246','12','217');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('247','5','217');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('248','43','218');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('249','8','219');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('251','41','215');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('252','4','42');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('253','44','220');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('254','42','220');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('255','8','221');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('256','14','221');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('257','1','222');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('258','2','222');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('259','4','223');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('260','24','224');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('261','39','225');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('262','38','225');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('263','2','195');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('264','12','226');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('265','13','226');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('266','19','228');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('267','5','228');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('268','8','21');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('269','37','21');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('270','8','230');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('271','1','229');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('272','2','231');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('273','48','231');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('274','4','232');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('275','18','232');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('276','24','234');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('277','8','235');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('278','35','237');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('279','17','239');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('280','44','239');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('281','16','238');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('282','30','243');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('283','12','242');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('284','18','242');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('285','31','242');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('286','8','244');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('287','14','244');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('288','6','245');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('289','43','247');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('290','16','241');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('291','9','249');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('292','51','248');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('293','51','147');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('294','51','146');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('295','12','250');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('296','17','250');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('297','1','251');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('298','2','251');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('299','1','254');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('300','9','254');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('301','16','255');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('302','8','256');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('303','4','260');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('304','18','260');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('305','12','22');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('306','13','22');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('307','5','174');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('308','1','174');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('309','24','258');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('310','27','258');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('311','43','261');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('312','1','252');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('313','4','263');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('314','38','263');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('315','8','265');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('316','14','265');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('317','11','264');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('318','11','259');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('319','28','268');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('320','30','268');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('321','40','269');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('322','24','270');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('323','1','272');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('324','8','273');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('325','8','276');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('326','23','276');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('327','8','275');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('328','37','275');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('329','12','271');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('330','13','271');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('331','14','276');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('332','39','135');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('333','43','277');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('334','24','279');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('335','22','280');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('336','12','282');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('337','17','282');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('338','8','283');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('339','8','284');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('340','4','286');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('341','8','287');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('342','43','288');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('343','52','241');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('344','52','289');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('345','52','19');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('346','4','290');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('347','2','290');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('348','9','197');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('349','52','292');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('350','39','278');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('351','8','293');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('352','37','293');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('353','4','294');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('354','21','300');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('355','21','99');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('356','8','301');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('357','24','302');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('358','27','302');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('359','5','305');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('360','4','306');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('361','53','306');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('362','43','307');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('363','5','308');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('364','2','308');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('365','8','295');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('366','35','309');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('367','28','310');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('368','30','310');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('369','4','313');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('370','12','314');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('371','12','315');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('372','13','315');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('373','40','303');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('374','16','311');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('375','16','312');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('376','8','316');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('377','28','317');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('378','30','317');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('379','12','318');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('380','17','318');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('381','39','319');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('382','41','320');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('383','37','322');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('384','4','323');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('385','8','324');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('386','14','324');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('387','12','325');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('388','17','325');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('389','4','327');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('390','40','240');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('391','40','329');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('392','52','328');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('393','8','331');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('394','15','331');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('395','8','332');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('396','14','332');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('397','1','333');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('398','2','333');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('399','12','334');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('400','39','334');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('401','4','335');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('402','10','335');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('403','16','336');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('404','12','337');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('405','44','337');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('406','18','337');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('407','5','339');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('408','4','340');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('409','50','340');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('410','14','341');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('411','54','341');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('412','12','342');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('413','13','342');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('414','12','343');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('415','17','343');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('416','42','343');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('417','28','344');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('418','10','326');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('419','33','326');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('420','8','345');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('421','10','345');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('422','5','346');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('423','8','347');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('424','36','347');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('425','5','348');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('426','5','351');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('427','9','352');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('428','12','353');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('429','4','353');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('430','17','353');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('431','8','437');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('432','9','435');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('433','37','435');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('434','8','438');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('435','14','438');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('436','12','439');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('437','13','439');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('438','1','440');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('439','5','440');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('440','4','441');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('441','6','442');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('442','43','443');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('443','40','444');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('444','2','444');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('445','43','445');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('446','12','369');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('447','17','369');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('448','18','369');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('449','4','446');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('450','1','389');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('451','10','447');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('452','41','447');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('453','35','409');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('454','10','409');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('455','1','450');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('456','5','453');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('457','12','454');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('458','13','454');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('459','12','455');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('460','17','455');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('461','12','456');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('462','30','456');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('463','9','457');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('464','1','458');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('465','55','458');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('466','12','459');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('467','17','459');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('468','55','459');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('469','55','455');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('470','22','460');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('471','1','462');
INSERT IGNORE INTO `tagjctgame` (`TAGJCTGAME_ID`,`TAG_ID`,`GAME_ID`) VALUES ('472','2','462');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('1',b'1','Cloud','1','6','1','7','2022-03-12 00:00:00','2022-11-06 00:00:00');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('2',b'1','Spirit Aerith','2','6','2','7','2022-03-12 16:51:31','2022-03-12 16:51:31');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('3',b'1','Tifa','NULL','5','2','7','2022-03-12 16:59:32','2022-03-12 16:59:32');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('4',b'1','Yuffie','NULL','5','2','7','2022-03-12 16:59:32','2022-03-12 16:59:32');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('5',b'1','Barret','NULL','5','2','7','2022-03-12 17:01:14','2022-03-12 17:01:14');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('6',b'1','Red XIII','NULL','5','2','7','2022-03-12 17:01:14','2022-03-12 17:01:14');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('7',b'1','Cid','NULL','5','2','7','2022-03-12 17:02:11','2022-03-12 17:02:11');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('8',b'1','Vincent','NULL','5','2','7','2022-03-12 17:02:11','2022-11-06 17:02:11');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('9',b'1','Spirit Sephiroth','NULL','0','2','7','2022-11-08 18:56:46','2022-11-08 18:56:46');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('10',b'1','JENOVA','NULL','0','1','7','2022-11-08 18:56:46','2022-11-08 18:57:46');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('11',b'1','Hojo','NULL','0','1','7','2022-11-08 19:01:39','2022-11-08 19:01:39');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('12',b'1','Reno','NULL','0','1','7','2022-11-08 19:01:39','2022-11-08 19:02:39');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('13',b'1','Rude','NULL','0','1','7','2022-11-08 19:07:53','2022-11-08 19:07:53');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('14',b'1','Elena','NULL','0','1','7','2022-11-08 19:11:07','2022-11-08 19:11:07');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('15',b'1','Rufus','NULL','0','2','7','2022-11-08 19:11:29','2022-11-08 19:11:29');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('16',b'1','Sephiroth','NULL','5','1','7','2022-11-14 13:24:36','2022-11-14 13:24:36');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('17',b'1','Mario','NULL','0','1','1','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('18',b'1','Link','NULL','0','1','35','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('19',b'1','Samus','NULL','6','1','22','2022-11-19 07:12:33','2022-11-19 07:12:33');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('20',b'1','Donkey Kong','NULL','5','1','60','2022-11-19 07:12:33','2022-11-19 07:12:33');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('21',b'1','Yoshi','NULL','5','1','1','2022-11-19 07:12:56','2022-11-19 07:12:56');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('22',b'1','Kirby','NULL','5','1','70','2022-11-19 07:12:56','2022-11-19 07:12:56');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('23',b'1','Fox','NULL','5','1','71','2022-11-19 07:13:15','2022-11-19 07:13:15');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('24',b'1','Pikachu','NULL','5','1','45','2022-11-19 07:13:15','2022-11-19 07:13:15');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('25',b'1','Sonic','NULL','6','1','57','2022-11-19 16:33:35','2022-11-19 16:33:35');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('26',b'1','Hero','NULL','5','1','72','2022-11-19 16:37:52','2022-11-19 16:37:52');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('27',b'1','Marth','NULL','5','1','17','2022-11-19 16:41:30','2022-11-19 16:41:30');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('28',b'1','Snake','NULL','5','1','44','2022-11-19 16:41:39','2022-11-19 16:41:39');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('29',b'1','Luigi','NULL','5','1','1','2022-11-19 16:45:06','2022-11-19 16:45:06');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('30',b'1','Jigglypuff','NULL','5','1','45','2022-11-19 16:45:06','2022-11-19 16:45:06');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('31',b'1','Ness','NULL','5','1','73','2022-11-19 16:45:52','2022-11-19 16:45:52');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('32',b'1','Captain Falcon','NULL','5','1','74','2022-11-19 16:45:52','2022-11-19 16:45:52');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('33',b'1','Chocobo','NULL','5','2','7','2022-11-21 16:01:35','2022-11-21 16:01:35');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('34',b'1','Ifrit','NULL','5','2','7','2022-11-21 16:02:36','2022-11-21 16:02:36');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('35',b'1','Shiva','NULL','5','1','7','2022-11-21 16:02:36','2022-11-21 16:02:36');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('36',b'1','Cait Sith','NULL','5','1','7','2022-11-21 16:03:15','2022-11-21 16:03:15');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('37',b'1','2B','NULL','6','1','75','2022-11-21 16:48:12','2022-11-21 16:48:12');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('38',b'1','Crash Bandicoot','NULL','5','1','76','2022-11-21 21:16:34','2022-11-21 21:16:34');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('39',b'1','Kiryu','NULL','5','1','78','2022-11-21 21:16:34','2022-11-21 21:16:34');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('40',b'1','Ryu Hayabusa','NULL','5','1','77','2022-11-21 21:17:39','2022-11-21 21:17:39');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('41',b'1','Ashen One','NULL','5','1','50','2022-11-21 21:17:39','2022-11-21 21:17:39');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('42',b'1','Chris Redfield','NULL','5','1','28','2022-11-21 21:19:13','2022-11-21 21:19:13');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('43',b'1','Eggman','NULL','5','1','57','2022-11-21 21:19:13','2022-11-21 21:19:13');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('44',b'1','Master Chief','NULL','5','1','3','2022-11-21 21:19:25','2022-11-21 21:19:25');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('45',b'1','Tails','NULL','5','1','57','2022-11-22 08:56:54','2022-11-22 08:56:54');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('46',b'1','Pyro','NULL','5','1','0','2022-11-22 08:56:54','2022-11-22 08:56:54');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('47',b'1','Ichiban','NULL','5','1','78','2022-11-22 08:57:25','2022-11-22 08:57:25');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('48',b'1','Stone Block','NULL','5','1','0','2022-11-22 08:57:25','2022-11-22 08:57:25');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('49',b'1','Kamala Khan','NULL','5','1','80','2022-11-22 08:58:13','2022-11-22 08:58:13');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('50',b'1','Hulk','NULL','5','1','80','2022-11-22 08:58:13','2022-11-22 08:58:13');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('51',b'1','Zombie (SoD)','NULL','5','1','0','2022-11-22 08:59:10','2022-11-22 08:59:10');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('52',b'1','Zagreus','NULL','5','1','0','2022-11-22 08:59:10','2022-11-22 08:59:10');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('53',b'1','Dante','NULL','6','1','23','2022-11-23 18:21:55','2022-11-23 18:21:55');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('54',b'1','Doom Slayer','NULL','5','1','0','2022-11-23 18:21:55','2022-11-23 18:21:55');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('55',b'1','Geno','NULL','5','1','0','2022-11-23 18:22:46','2022-11-23 18:22:46');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('56',b'1','Waluigi','NULL','5','1','1','2022-11-23 18:22:46','2022-11-23 18:22:46');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('57',b'1','Ori','NULL','5','1','0','2022-11-23 18:24:21','2022-11-23 18:24:21');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('58',b'1','Tracer','NULL','5','1','0','2022-11-23 18:24:21','2022-11-23 18:24:21');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('59',b'1','Fortnite Player','NULL','5','1','NULL','2022-11-23 18:25:07','2022-11-23 18:25:07');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('60',b'1','Lloyd','NULL','5','1','NULL','2022-11-23 18:25:07','2022-11-23 18:25:07');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('61',b'1','Star-Lord','NULL','5','1','79','2023-07-01 07:19:18','2023-07-01 07:19:18');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('62',b'1','Rocket','NULL','5','1','79','2023-07-01 07:19:18','2023-07-01 07:19:18');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('63',b'1','Groot','NULL','5','1','79','2023-07-01 07:20:02','2023-07-01 07:20:02');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('64',b'1','Gamora','NULL','5','1','79','2023-07-01 07:20:02','2023-07-01 07:20:02');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('65',b'1','Drax','NULL','5','1','79','2023-07-01 07:20:17','2023-07-01 07:20:17');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('66',b'1','Young Link','NULL','6','1','35','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('67',b'1','Young Zelda','NULL','5','2','35','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('68',b'1','Zelda','NULL','5','1','35','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('69',b'1','Ganondorf','NULL','5','1','35','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('70',b'1','Sheik','NULL','5','1','35','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('71',b'1','Toon Link','NULL','5','1','35','2023-07-01 19:23:41','2023-07-01 19:23:41');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('72',b'1','Deku Link','NULL','5','2','35','2023-07-01 19:23:41','2023-07-01 19:23:41');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('73',b'1','Skull Kid','NULL','5','2','35','2023-07-01 19:23:41','2023-07-01 19:23:41');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('74',b'1','Paper Mario','NULL','5','2','1','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('76',b'1','Peach','NULL','5','1','1','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('77',b'1','Daisy','NULL','5','1','1','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('78',b'1','Bowser','NULL','5','1','1','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('79',b'1','Bowser jr.','NULL','5','1','1','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('80',b'1','Yoshi','NULL','5','1','1','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('81',b'1','Wario','NULL','5','1','1','2022-11-19 07:07:59','2022-11-19 07:07:59');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('82',b'1','Humar','NULL','5','1','NULL','2024-03-02 18:54:08','2024-03-02 18:54:08');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('83',b'1','The Ascent','NULL','5','1','NULL','2024-03-02 18:54:08','2024-03-02 18:54:08');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('84',b'1','Raz','NULL','5','1','NULL','2024-03-02 20:01:25','2024-03-02 20:01:25');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('85',b'1','Golden Statue','NULL','5','1','NULL','2024-03-02 20:01:25','2024-03-02 20:01:25');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('86',b'1','Iron Man','NULL','5','1','80','2024-03-02 20:01:58','2024-03-02 20:01:58');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('87',b'1','Splitgate','NULL','5','1','NULL','2024-03-02 20:01:58','2024-03-02 20:01:58');
INSERT IGNORE INTO `spiritchar` (`SPIRITCHAR_ID`,`Active`,`Name`,`Fighter_ID`,`Level`,`Type_ID`,`Series_ID`,`DateAdded`,`DateUpdated`) VALUES ('88',b'1','Rani','NULL','5','1','NULL','2024-03-02 20:02:16','2024-03-02 20:02:16');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('1',b'1','K.O.','10','2022-11-06 08:50:05');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('2',b'1','Double K.O.','20','2022-11-06 08:50:05');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('3',b'1','Tripple K.O.','30','2022-11-06 08:56:29');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('4',b'1','Quad K.O.','40','2022-11-06 08:56:29');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('5',b'1','Penta K.O.','50','2022-11-06 08:56:35');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('6',b'1','First Blood','25','2022-11-06 08:56:35');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('7',b'1','FS K.O.','25','2022-11-06 09:37:34');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('8',b'1','2FS K.O.','100','2022-11-06 09:37:34');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('9',b'1','3FS K.O.','200','2022-11-06 09:54:24');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('10',b'1','4FS K.O.','300','2022-11-06 09:54:24');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('11',b'1','5FS K.O.','400','2022-11-06 09:54:37');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('12',b'1','FS Finish','25','2022-11-06 10:07:24');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('13',b'1','Winner','100','2022-11-06 10:08:37');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('14',b'1','Tourney Win','200','2022-11-06 10:08:37');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('15',b'1','Champion','500','2022-11-06 10:08:50');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('16',b'1','Stuck','20','2022-11-06 10:17:45');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('17',b'1','Spike','20','2022-11-06 10:17:45');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('18',b'1','SD','-20','2022-11-06 10:34:03');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('19',b'1','Most Damage','10','2022-11-06 10:34:03');
INSERT IGNORE INTO `spiritmedal` (`medal_ID`,`Active`,`Name`,`PointValue`,`DateAdded`) VALUES ('20',b'1','MVP','15','2022-11-21 16:16:57');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('1','0',b'1','999','1','Video Game Genres',2,68);
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('2','0',b'1','999','1','Lore Universe','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('3','0',b'1','999','1','Platform','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('4','0',b'1','999','1','Music Genres','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('5','1',b'1','999','2','RPG',36,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('6','1',b'1','999','2','Survival Craft','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('7','1',b'1','999','2','Shooter','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('8','5',b'1','999','3','JRPG','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('9','5',b'1','999','3','ARPG','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('10','5',b'1','999','3','CRPG','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('11','8',b'1','999','4','Series',53,54);
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('12','8',b'1','999','4','Games','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('13','8',b'1','999','4','Characters','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('14','11',b'1','999','5','Final Fantasy','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('15','11',b'1','999','5','Tales of...','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('16','11',b'1','999','5','Paper Mario','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('17','14',b'1','999','6','Games',65,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('18','14',b'1','999','6','Characters','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('19','14',b'1','999','6','Enemies','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('20','17',b'1','999','7','Final Fantasy VII','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('21','17',b'1','999','7','Final Fantasy X','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('22','17',b'1','999','7','Final Fantasy IV','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('23','20',b'1','999','8','Party Members','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('24','20',b'1','999','8','Bosses','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('25','20',b'1','999','8','Locations','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('26','2',b'1','999','2','Sci-Fi Universe',3,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('27','2',b'1','999','2','Fantasy Universe','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('28','2',b'1','999','2','Real Life','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('29','26',b'1','999','3','Near Future Sci-Fi','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('30','26',b'1','999','3','Space Sci-Fi','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('31','26',b'1','999','3','Sci-Fi Fantasy','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('32','29',b'1','999','4','Cyberpunk','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('33','29',b'1','999','4','Devil May Cry','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('34','29',b'1','999','4','Mortal Kombat','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('35','30',b'1','999','4','Star Trek','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('36','30',b'1','999','4','Alien','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('37','30',b'1','999','4','The Bobiverse','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('38','31',b'1','999','4','Star Wars','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('39','31',b'1','999','4','Warhammer 40,000','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('40','31',b'1','999','4','Doctor Who','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('41','31',b'1','999','4','Guardians of the Galaxy','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('42','31',b'1','999','4','Dune','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('43','29',b'1','999','4','Marvel','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('44','29',b'1','999','4','DC Comics','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('45','30',b'1','999','4','Mass Effect','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('46','30',b'1','999','4','The Expanse','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('47','27',b'1','999','3','Epic Fantasy','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('48','27',b'1','999','3','Dark Fantasy','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('49','27',b'1','999','3','Urban Fantasy','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('50','47',b'1','999','4','The Lord of the Rings','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('51','47',b'1','999','4','Dungeons & Dragons','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('52','47',b'1','999','4','Once Upon a Time','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('53','48',b'1','999','4','A Song of Ice and Fire','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('54','48',b'1','999','4','The Witcher','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('55','48',b'1','999','4','Dragon Age','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('56','48',b'1','999','4','Diablo','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('57','48',b'1','999','4','Elden Ring','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('58','47',b'1','999','4','The Elder Scrolls','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('59','47',b'1','999','4','The Wheel of Time','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('60','27',b'1','999','3','High Fantasy','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('61','60',b'1','999','4','Final Fantasy XIV','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('62','60',b'1','999','4','The Legend of Zelda','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('63','60',b'1','999','4','World of Warcraft','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('64','60',b'1','999','4','League of Legends','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('65','60',b'1','999','4','The Legend of Vox Machina','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('66','49',b'1','999','4','Supernatural','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('67','49',b'1','999','4','Lucifer','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('68','49',b'1','999','4','Jujutsu Kaisen','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('69','49',b'1','999','4','Buffy','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('70','49',b'1','999','4','American Gods','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('71','48',b'1','999','4','Carte Noire','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('72','31',b'1','999','4','Foundation','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('73','31',b'1','999','4','Burarria Galaxy','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('74','39',b'1','999','5','Factions','0',67);
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('75','3',b'1','999','2','Nintendo','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('76','75',b'1','999','3','Consoles',8,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('77','75',b'1','999','3','Series',7,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('78','75',b'1','999','3','Characters',1,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('79','76',b'1','999','4','NES',86,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('80','76',b'1','999','4','SNES',19,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('81','76',b'1','999','4','N64',20,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('82','76',b'1','999','4','GameCube',21,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('83','3',b'1','999','2','Xbox','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('84','83',b'1','999','3','Consoles','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('85','83',b'1','999','3','Series','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('86','83',b'1','999','3','Characters','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('87','84',b'1','999','4','Xbox',27,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('88','84',b'1','999','4','Xbox 360',28,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('89','84',b'1','999','4','Xbox One',29,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('90','84',b'1','999','4','Xbox Series X',30,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('91','3',b'1','999','2','PlayStation','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('92','91',b'1','999','3','Consoles','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('93','91',b'1','999','3','Series','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('94','91',b'1','999','3','Characters','0','0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('95','92',b'1','999','4','PlayStation',22,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('96','92',b'1','999','4','PlayStation 2',23,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('97','92',b'1','999','4','PlayStation 3',24,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('98','92',b'1','999','4','PlayStation 4',25,'0');
INSERT IGNORE INTO `galaxytree` (`galaxytree_ID`,`galaxytreeParent_ID`,`active`,`lstOrder`,`tierLevel`,`title`,`survey_ID`,`surveyRank_ID`) VALUES ('99','92',b'1','999','4','PlayStation 5',26,'0');
-- 4b. Content rows that exist only in the branch (same IDs; live has none of them)
INSERT IGNORE INTO `galaxyactivity` (`galaxyactivity_ID`,`parent_ID`,`active`,`lstOrder`,`title`,`descr`) VALUES ('17','5',b'1','999','Trivia Master','Answer increasingly difficult trivia questions until you run out of lives and climb the ladder to become the Trivia Master!');
INSERT IGNORE INTO `galaxyactivity` (`galaxyactivity_ID`,`parent_ID`,`active`,`lstOrder`,`title`,`descr`) VALUES ('18','4',b'1','999','UnderStation','Fight enemies and explore the depths of the UnderStation.');
INSERT IGNORE INTO `galaxyactivitystep` (`galaxyactivitystep_ID`,`galaxyactivity_ID`,`surveyCat_ID`,`surveyType_ID`,`Active`,`listOrder`,`tierLevel`,`minProgress`,`maxProgress`,`title`,`descr`) VALUES ('6','17','10','1',b'1','NULL','1','0','1','Trivia Master - Tier 1','Answer trivia questions until you run out of lives to climb the ladder and become the Trivia Master!');
INSERT IGNORE INTO `galaxyactivitystep` (`galaxyactivitystep_ID`,`galaxyactivity_ID`,`surveyCat_ID`,`surveyType_ID`,`Active`,`listOrder`,`tierLevel`,`minProgress`,`maxProgress`,`title`,`descr`) VALUES ('7','18','11','1',b'1','NULL','1','0','1','UnderStation','');
INSERT IGNORE INTO `galaxylore` (`galaxylore_ID`,`Active`,`galaxylorecat_ID`,`galaxyfaction_ID`,`parentLore_ID`,`Tier`,`Title`,`Descr`) VALUES ('14',b'1','1','0','0','1','Deep Space Intel','Scans of the void between the stars, gathered by probes. Every scan adds a little to what we know about deep space.');
INSERT IGNORE INTO `galaxylore` (`galaxylore_ID`,`Active`,`galaxylorecat_ID`,`galaxyfaction_ID`,`parentLore_ID`,`Tier`,`Title`,`Descr`) VALUES ('15',b'1','1','0','14','2','Deep Space Intel: Drift Lanes','Repeated scans show that the void is not empty: drifting rock fields gather along old trade lanes, and the densest ones sit closest to the stations of the Outer Rim.');
INSERT IGNORE INTO `galaxylore` (`galaxylore_ID`,`Active`,`galaxylorecat_ID`,`galaxyfaction_ID`,`parentLore_ID`,`Tier`,`Title`,`Descr`) VALUES ('16',b'1','1','0','14','3','Deep Space Intel: Moved Rock','Patterns in the probe data suggest some of the rocks were moved, not scattered. Something large passed through this stretch of space long ago, and the readings it left behind are still fading.');
INSERT IGNORE INTO `galaxylore` (`galaxylore_ID`,`Active`,`galaxylorecat_ID`,`galaxyfaction_ID`,`parentLore_ID`,`Tier`,`Title`,`Descr`) VALUES ('17',b'1','1','0','14','4','Deep Space Intel: The Pulse','Cross-checked scans reveal a faint, regular pulse from beyond the edge of the charted galaxy, too steady to be natural. No one has claimed it yet.');
INSERT IGNORE INTO `galaxylore` (`galaxylore_ID`,`Active`,`galaxylorecat_ID`,`galaxyfaction_ID`,`parentLore_ID`,`Tier`,`Title`,`Descr`) VALUES ('18',b'1','6','0','0','1','The Standard Space Calendar','Every station, ship and colony keeps the same time: the Standard Space Calendar.\r\n\r\nA day lasts 25 hours. The clock starts at midnight, 00:00, and every month has exactly 30 days.\r\n\r\nThe Star Date under the clock has four numbers: the millennium, the year, the month and the day.');
INSERT IGNORE INTO `galaxylore` (`galaxylore_ID`,`Active`,`galaxylorecat_ID`,`galaxyfaction_ID`,`parentLore_ID`,`Tier`,`Title`,`Descr`) VALUES ('19',b'1','1','0','0','1','UnderStation Intel','The service levels under Battle Station Alpha were sealed long ago. Every room you scan down there adds a little to what we know about them.');
INSERT IGNORE INTO `galaxylore` (`galaxylore_ID`,`Active`,`galaxylorecat_ID`,`galaxyfaction_ID`,`parentLore_ID`,`Tier`,`Title`,`Descr`) VALUES ('20',b'1','1','0','19','2','UnderStation Intel: Dead Rooms','Most rooms are stripped bare. Whoever left in a hurry took what mattered and locked the lifts behind them.');
INSERT IGNORE INTO `galaxylore` (`galaxylore_ID`,`Active`,`galaxylorecat_ID`,`galaxyfaction_ID`,`parentLore_ID`,`Tier`,`Title`,`Descr`) VALUES ('21',b'1','1','0','19','3','UnderStation Intel: Still Powered','The corridors are dark, yet the elevators still have power. Something down there is keeping the lights alive for someone.');
INSERT IGNORE INTO `galaxylore` (`galaxylore_ID`,`Active`,`galaxylorecat_ID`,`galaxyfaction_ID`,`parentLore_ID`,`Tier`,`Title`,`Descr`) VALUES ('22',b'1','1','0','19','4','UnderStation Intel: Lower Floors','The deeper floors are not on any plan of the station. They were dug later, by hands that never signed the blueprints.');
INSERT IGNORE INTO `galaxylorecat` (`galaxylorecat_ID`,`Active`,`Title`) VALUES ('6',b'1','World building');
INSERT IGNORE INTO `galaxyskill` (`galaxyskill_ID`,`galaxyskillParent_ID`,`Active`,`Name`,`Abrv`,`tierLevel`) VALUES ('15','0',b'1','Admin','','1');
INSERT IGNORE INTO `galaxystorycat` (`galaxystoryCat_ID`,`active`,`Title`,`Descr`,`unlockQuest`) VALUES ('2',b'1','Battle Station Alpha','','0');
INSERT IGNORE INTO `galaxystorycat` (`galaxystoryCat_ID`,`active`,`Title`,`Descr`,`unlockQuest`) VALUES ('3',b'1','Main Plaza','','0');
INSERT IGNORE INTO `galaxystorycat` (`galaxystoryCat_ID`,`active`,`Title`,`Descr`,`unlockQuest`) VALUES ('4',b'1','Standard Time','','1');
INSERT IGNORE INTO `galaxystorycat` (`galaxystoryCat_ID`,`active`,`Title`,`Descr`,`unlockQuest`) VALUES ('5',b'1','Station Registry','','2');
INSERT IGNORE INTO `galaxystorycat` (`galaxystoryCat_ID`,`active`,`Title`,`Descr`,`unlockQuest`) VALUES ('6',b'1','First Mission','','3');
INSERT IGNORE INTO `galaxystorycat` (`galaxystoryCat_ID`,`active`,`Title`,`Descr`,`unlockQuest`) VALUES ('7',b'1','The UnderStation','','4');
INSERT IGNORE INTO `galaxystorycat` (`galaxystoryCat_ID`,`active`,`Title`,`Descr`,`unlockQuest`) VALUES ('8',b'1','The End of Act 1','','5');
INSERT IGNORE INTO `galaxystruct` (`galaxystruct_ID`,`galaxystructType_ID`,`galaxySector_ID`,`Active`,`structName`,`structAbrv`,`PosX`,`PosY`,`layer`,`size`,`home`,`charted`) VALUES ('9','1','1','1','Omega Station','OM','0','16','star','1','1','1');
INSERT IGNORE INTO `galaxystruct` (`galaxystruct_ID`,`galaxystructType_ID`,`galaxySector_ID`,`Active`,`structName`,`structAbrv`,`PosX`,`PosY`,`layer`,`size`,`home`,`charted`) VALUES ('10','1','1','1','Old Junkyard','JY','-2','15','star','1','0','1');
INSERT IGNORE INTO `galaxystruct` (`galaxystruct_ID`,`galaxystructType_ID`,`galaxySector_ID`,`Active`,`structName`,`structAbrv`,`PosX`,`PosY`,`layer`,`size`,`home`,`charted`) VALUES ('11','2','1','1','Epheria','','0','0','star','1','0','1');
INSERT IGNORE INTO `galaxystruct` (`galaxystruct_ID`,`galaxystructType_ID`,`galaxySector_ID`,`Active`,`structName`,`structAbrv`,`PosX`,`PosY`,`layer`,`size`,`home`,`charted`) VALUES ('12','3','1','1','Epheria I','I','-4','-1','star','1','0','1');
INSERT IGNORE INTO `galaxystruct` (`galaxystruct_ID`,`galaxystructType_ID`,`galaxySector_ID`,`Active`,`structName`,`structAbrv`,`PosX`,`PosY`,`layer`,`size`,`home`,`charted`) VALUES ('13','3','1','1','Epheria II','II','4','-4','star','1','0','1');
INSERT IGNORE INTO `galaxystruct` (`galaxystruct_ID`,`galaxystructType_ID`,`galaxySector_ID`,`Active`,`structName`,`structAbrv`,`PosX`,`PosY`,`layer`,`size`,`home`,`charted`) VALUES ('14','3','1','1','Epheria III','III','-1','-6','star','1','0','1');
INSERT IGNORE INTO `galaxystruct` (`galaxystruct_ID`,`galaxystructType_ID`,`galaxySector_ID`,`Active`,`structName`,`structAbrv`,`PosX`,`PosY`,`layer`,`size`,`home`,`charted`) VALUES ('15','4','1','1','Epheria system (Omega Station)','EP','0','8','sub','1','1','1');
INSERT IGNORE INTO `galaxystruct` (`galaxystruct_ID`,`galaxystructType_ID`,`galaxySector_ID`,`Active`,`structName`,`structAbrv`,`PosX`,`PosY`,`layer`,`size`,`home`,`charted`) VALUES ('16','1','1','1','Omega Station (Q3 OR 2-2)','OM','17','74','gal','1','1','1');
INSERT IGNORE INTO `galaxytokentype` (`galaxytokentype_ID`,`active`,`Name`) VALUES ('8',b'1','Request');
INSERT IGNORE INTO `galaxytokentype` (`galaxytokentype_ID`,`active`,`Name`) VALUES ('9',b'1','BattleCard');
INSERT IGNORE INTO `galaxytokentype` (`galaxytokentype_ID`,`active`,`Name`) VALUES ('10',b'1','UnderStation');
INSERT IGNORE INTO `galaxytokentype` (`galaxytokentype_ID`,`active`,`Name`) VALUES ('11',b'1','Raid');
INSERT IGNORE INTO `galaxylootbox` (`galaxylootbox_ID`,`galaxylootboxCat_ID`,`Active`,`Name`,`Abrv`,`tierLevel`,`nbHour`,`lootAmount`,`minCredit`,`maxCredit`,`galaxytokentype_ID`,`hidden`) VALUES ('9','4',b'1','C-Token Box','','1','6','3','0','0','7','1');
INSERT IGNORE INTO `galaxylootbox` (`galaxylootbox_ID`,`galaxylootboxCat_ID`,`Active`,`Name`,`Abrv`,`tierLevel`,`nbHour`,`lootAmount`,`minCredit`,`maxCredit`,`galaxytokentype_ID`,`hidden`) VALUES ('10','4',b'1','BattleCard Tokens','','1','6','1','0','0','9','1');
INSERT IGNORE INTO `galaxylootbox` (`galaxylootbox_ID`,`galaxylootboxCat_ID`,`Active`,`Name`,`Abrv`,`tierLevel`,`nbHour`,`lootAmount`,`minCredit`,`maxCredit`,`galaxytokentype_ID`,`hidden`) VALUES ('11','4',b'1','Request Tokens (+3)','','1','6','3','0','0','8','0');
INSERT IGNORE INTO `galaxyraid` (`galaxyraid_ID`,`galaxyraidCat_ID`,`Active`,`Name`,`Abrv`,`tierLevel`,`maxHP`,`damage`,`movement`,`expGain`,`armor`,`m_hits`,`m_damagetype_ID`,`r_hits`,`r_damagetype_ID`,`spread`) VALUES ('2','0',b'1','R-Warrior','','1','44','12','0','0','0','1','3','0','3','0');
INSERT IGNORE INTO `galaxyraid` (`galaxyraid_ID`,`galaxyraidCat_ID`,`Active`,`Name`,`Abrv`,`tierLevel`,`maxHP`,`damage`,`movement`,`expGain`,`armor`,`m_hits`,`m_damagetype_ID`,`r_hits`,`r_damagetype_ID`,`spread`) VALUES ('3','0',b'1','Grunt','','1','110','36','12','1','12','2','7','0','3','0');
INSERT IGNORE INTO `galaxyraid` (`galaxyraid_ID`,`galaxyraidCat_ID`,`Active`,`Name`,`Abrv`,`tierLevel`,`maxHP`,`damage`,`movement`,`expGain`,`armor`,`m_hits`,`m_damagetype_ID`,`r_hits`,`r_damagetype_ID`,`spread`) VALUES ('4','0',b'1','F-Grunt','','1','80','30','23','1','5','1','7','2','3','0');
INSERT IGNORE INTO `galaxyraid` (`galaxyraid_ID`,`galaxyraidCat_ID`,`Active`,`Name`,`Abrv`,`tierLevel`,`maxHP`,`damage`,`movement`,`expGain`,`armor`,`m_hits`,`m_damagetype_ID`,`r_hits`,`r_damagetype_ID`,`spread`) VALUES ('5','0',b'1','Slasher','','1','400','15','14','2','0','1','3','0','3','0');
INSERT IGNORE INTO `galaxyraid` (`galaxyraid_ID`,`galaxyraidCat_ID`,`Active`,`Name`,`Abrv`,`tierLevel`,`maxHP`,`damage`,`movement`,`expGain`,`armor`,`m_hits`,`m_damagetype_ID`,`r_hits`,`r_damagetype_ID`,`spread`) VALUES ('6','0',b'1','Praetor','','1','300','32','12','20','15','4','9','0','3','1');
-- Story: live only has the 4 first story rows and no player progress, so the branch story replaces them
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('14',b'1','1','0','0','Intro Galaxy BSA','','In the 54th millennium, at the center of the massive  Burarria galaxy, the union of worlds known as The Galactic Order has been prospering in the longest era of peace in history for more than 3000 years.\n\n','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('15',b'1','1','0','0','Intro Galaxy 2','','On the very edge of the galaxy, where the Order’s influence still can’t reach, near an old mining station, a new powerful rare mineral and something far more valuable has been discovered in the 3rd Quadrant’s Exo-Space. This discovery could change the balance of power for many factions in the surrounding sectors.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('16',b'1','1','0','0','Intro Galaxy 3','','You find yourself on the independant Battle Station Alpha on the border of the galaxy for the first time. After waiting in line for a while it is now your turn to register. What is your background?','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('17',b'0','1','1','0','Battle Station Alpha\n','','You boarded the Battle Station Alpha on the border of the galaxy for the first time and registered at the entrance.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('20',b'1','2','1','0','','','On your way to the main plaza you are greeted by a B-Sec security guard standing at the door.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('21',b'1','2','1','0','B-Sec Guard','B-Sec Guard','Hi there, I just need to look at your ID before I let you in. Standard procedure.\n...Alright, seems to be in order. What brings you to the Battle Station Alpha today?','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('22',b'1','2','1','1','','B-Sec Guard','You''re going to the Arena? Well you''re in luck! I happen to be an arena fighter myself when I''m off duty. Let me give you my card, if you can support in the rankings for my next match, I''d really appreciate it! ;)','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('23',b'1','2','1','2','','B-Sec Guard','Exploring? Well you''re in the right place! I happen to be an arena fighter when I''m off duty. Let me give you my card, if you can support me in the rankings for my next match, I''d really appreciate it! ;)','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('24',b'1','2','1','3','','B-Sec Guard','Researching, huh? We don''t see that very often here. I happen to be an arena fighter when I''m off duty. Let me give you my card, if you can support me in the rankings for my next match, I''d really appreciate it! ;)','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('25',b'1','2','1','0','','B-Sec Guard','See you around.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('26',b'1','3','2','0','Main Plaza','Main Plaza','The Main Plaza of Battle Station Alpha. Traders haggle, fighters cross paths under the holo-banner, and three passages lead deeper into the station.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('27',b'1','4','3','0','Standard Time','','<b>Standard Time.</b> Every station, ship and colony in the galaxy keeps the same clock. You will find yours in the top right corner, or in the menu on a phone.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('28',b'1','4','3','0','Standard Time','','The top line is the <b>time</b>. A day lasts <b>25 hours</b>, counted from <b>00:00</b> at midnight.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('29',b'1','4','3','0','Standard Time','','The bottom line is the <b>Star Date</b>: <b>millennium</b>, <b>year</b>, <b>month</b> and <b>day</b>. Every month has exactly <b>30 days</b>.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('30',b'1','4','3','0','Standard Time','','You can read all of this again in the Codex, under <b>World building</b>.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('31',b'1','5','4','0','Station Registry','','A registry terminal blinks beside the plaza clock. Every pilot on Battle Station Alpha has a file, and yours is still blank.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('32',b'1','5','4','0','Station Registry','Registry Terminal','Please confirm your appearance and your strengths. Your file will be issued once you are done.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('33',b'1','6','5','0','First Mission','','Your file is in the system and the station has already noticed. A message lands on your wrist-comm: a job is waiting for a new arrival.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('34',b'1','6','5','0','First Mission','Zeros','So you are the new Bounty Hunter. I am Zeros. On this station the best jobs go to whoever shows up first, and you just did.','6','2');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('35',b'1','6','5','0','First Mission','Zeros','There is a lead in the <b>UnderStation</b>, the old levels under our feet. Go down, <b>explore</b> it and tell me what is moving down there.','6','2');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('36',b'1','6','5','0','First Mission','Cyklops','Another fighter out of the arenas? I am Cyklops, B-Sec. The levels under the station, the <b>UnderStation</b>, have been acting up and my officers are stretched thin.','8','6');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('37',b'1','6','5','0','First Mission','Cyklops','You know how to take a hit. Go down, <b>explore</b> the UnderStation and report what you find.','8','6');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('38',b'1','6','5','0','First Mission','Bayton','A soldier, are you? Good. Stand easy. Orders have been scarce around here, so I will give you one myself.','14','10');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('39',b'1','6','5','0','First Mission','Bayton','Something is stirring in the <b>UnderStation</b>, below the station. Go down, <b>explore</b> it and report back to me.','14','10');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('40',b'1','6','5','0','First Mission','','The message is a plain mission notice with no name on it: <b>explore the UnderStation</b>, the old levels under the station, and report what you find.','0','-1');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('48',b'1','6','5','0','First Mission','','<b>Mission:</b> explore the <b>UnderStation</b>. You will find it under <b>Activities</b> in the Story page. You need at least <b>3 characters</b> to go down.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('49',b'1','7','6','0','The UnderStation','','The <b>UnderStation</b> is a maze of service levels sealed under Battle Station Alpha. Nobody has mapped it in years.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('50',b'1','7','6','0','The UnderStation','','Every floor is a <b>3x3 grid</b>. You walk the <b>middle corridor</b> and <b>scan</b> the rooms on each side. Use the <b>elevator</b> at the top to go deeper.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('51',b'1','7','6','0','The UnderStation','','Floor 0 is quiet: <b>no enemies</b>. Take your time and learn how it works.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('52',b'1','8','7','0','The End of Act 1','','The lights of the station are dimming one deck at a time. You have been on your feet since you arrived, and it shows.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('53',b'1','8','7','0','The End of Act 1','','&ldquo;It is getting late,&rdquo; you tell yourself. &ldquo;Whatever is down there will still be there in the morning.&rdquo;','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('54',b'1','8','7','0','The End of Act 1','','You find a bunk, drop your gear and sleep. The station hums around you until the <b>morning lights</b> come on at <b>08:00</b>.','0','0');
REPLACE INTO `galaxystory` (`galaxystory_ID`,`Active`,`galaxystoryCat_ID`,`Tier`,`replyToChoice_ID`,`Title`,`speakerName`,`Descr`,`speakerCard`,`originOnly`) VALUES ('55',b'1','8','7','0','The End of Act 1','','<b>End of Act 1.</b> That is all the story for this version. The rest of the station is yours: walk the <b>Main Plaza</b>, play the <b>Activities</b> and look at the <b>Jobs</b> on the bounty board.','0','0');
-- 4c. New fields on content rows that already exist live (live values of the old fields are kept)
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=1;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=2;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=3;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=4;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=5;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=6;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=7;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=8;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=9;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=10;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=11;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=12;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=13;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=14;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=15;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=16;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=17;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=18;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=19;
UPDATE `galaxycard` SET `galaxyCardSet_ID`='1' WHERE `galaxycard_ID`=20;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=1;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=2;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=3;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=4;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=5;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=6;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='6' WHERE `galaxylore_ID`=7;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=8;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=9;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=10;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=11;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=12;
UPDATE `galaxylore` SET `galaxyfaction_ID`='0',`parentLore_ID`='0' WHERE `galaxylore_ID`=13;
UPDATE `galaxystruct` SET `layer`='',`size`='1',`home`='0',`charted`='1' WHERE `galaxystruct_ID`=1;
UPDATE `galaxystruct` SET `layer`='',`size`='1',`home`='0',`charted`='1' WHERE `galaxystruct_ID`=2;
UPDATE `galaxystruct` SET `layer`='',`size`='1',`home`='0',`charted`='1' WHERE `galaxystruct_ID`=3;
UPDATE `galaxystruct` SET `layer`='',`size`='1',`home`='0',`charted`='1' WHERE `galaxystruct_ID`=4;
UPDATE `galaxystorycat` SET `unlockQuest`='0' WHERE `galaxystoryCat_ID`=1;
UPDATE `galaxylootbox` SET `hidden`='0' WHERE `galaxylootbox_ID`=1;
UPDATE `galaxylootbox` SET `hidden`='0' WHERE `galaxylootbox_ID`=2;
UPDATE `galaxylootbox` SET `hidden`='0' WHERE `galaxylootbox_ID`=3;
UPDATE `galaxylootbox` SET `hidden`='0' WHERE `galaxylootbox_ID`=4;
UPDATE `galaxylootbox` SET `hidden`='0' WHERE `galaxylootbox_ID`=5;
UPDATE `galaxylootbox` SET `hidden`='0' WHERE `galaxylootbox_ID`=6;
UPDATE `galaxylootbox` SET `hidden`='1' WHERE `galaxylootbox_ID`=7;
UPDATE `galaxylootbox` SET `hidden`='0' WHERE `galaxylootbox_ID`=8;
UPDATE `galaxyraid` SET `damage`='0',`movement`='0',`expGain`='0',`armor`='0',`m_hits`='1',`m_damagetype_ID`='3',`r_hits`='0',`r_damagetype_ID`='3',`spread`='0' WHERE `galaxyraid_ID`=1;
UPDATE `ghero` SET `m_damagetype_ID`=17,`r_damagetype_ID`=3 WHERE `ghero_ID`=1 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
UPDATE `ghero` SET `m_damagetype_ID`=17,`r_damagetype_ID`=0 WHERE `ghero_ID`=2 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
UPDATE `ghero` SET `m_damagetype_ID`=15,`r_damagetype_ID`=0 WHERE `ghero_ID`=3 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
UPDATE `ghero` SET `m_damagetype_ID`=15,`r_damagetype_ID`=0 WHERE `ghero_ID`=4 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
UPDATE `ghero` SET `m_damagetype_ID`=17,`r_damagetype_ID`=3 WHERE `ghero_ID`=5 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
UPDATE `ghero` SET `m_damagetype_ID`=14,`r_damagetype_ID`=3 WHERE `ghero_ID`=6 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
UPDATE `ghero` SET `m_damagetype_ID`=17,`r_damagetype_ID`=0 WHERE `ghero_ID`=7 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
UPDATE `ghero` SET `m_damagetype_ID`=17,`r_damagetype_ID`=3 WHERE `ghero_ID`=8 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
UPDATE `ghero` SET `m_damagetype_ID`=14,`r_damagetype_ID`=6 WHERE `ghero_ID`=9 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
UPDATE `ghero` SET `m_damagetype_ID`=19,`r_damagetype_ID`=19 WHERE `ghero_ID`=10 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
UPDATE `ghero` SET `m_damagetype_ID`=14,`r_damagetype_ID`=2 WHERE `ghero_ID`=11 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
UPDATE `ghero` SET `m_damagetype_ID`=6,`r_damagetype_ID`=0 WHERE `ghero_ID`=12 AND `m_damagetype_ID`=0 AND `r_damagetype_ID`=0;
-- 4d. The digging job is called Golra Digging
UPDATE `galaxyjob` SET `Name`='Golra Digging',`Abrv`='GD' WHERE `Name` IN ('Golra Mining','Golra BureCraft');


-- ============ lore_stats ============
-- Codex lore stats (Admin > Lore): how many times each lore entry was researched (1 energy each). Counting starts when this is run.
-- Shards found and players are counted from glorejctmanager. Safe to run more than once.
ALTER TABLE `galaxylore` ADD COLUMN IF NOT EXISTS `nbResearched` int(10) NOT NULL DEFAULT 0;

-- ============ rank_lists ============
-- Ranking lists: a player builds a top 3 / 5 / 10 list of one ranking survey, locks the choices in order, then can submit it to the science
-- archives for review (the super admin gives it a score of 1 to 5) and share it with the guild (guild members vote Agree / Disagree).
-- Safe to run more than once.
ALTER TABLE `survey` ADD COLUMN IF NOT EXISTS `featured` tinyint(1) NOT NULL DEFAULT 0;   -- featured ranking: first Rankings tab, double Ranking exp for lists
UPDATE `survey` SET `featured` = 1 WHERE `Title` = 'Game of the Year 2026' AND `surveyType_ID` = 2;
CREATE TABLE IF NOT EXISTS `granklist` (
  `granklist_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `survey_ID` int(11) NOT NULL,
  `size` tinyint(4) NOT NULL,                       -- 3, 5 or 10
  `status` tinyint(4) NOT NULL DEFAULT 0,           -- 0 = being built (draft), 1 = complete
  `featured` tinyint(1) NOT NULL DEFAULT 0,         -- built on the featured survey (double experience)
  `cost` int(11) NOT NULL DEFAULT 0,                -- credits paid to start it
  `expGained` int(11) NOT NULL DEFAULT 0,           -- Ranking skill experience given when it was completed
  `reviewStatus` tinyint(4) NOT NULL DEFAULT 0,     -- 0 = not sent, 1 = waiting for science review, 2 = reviewed
  `score` tinyint(4) NOT NULL DEFAULT 0,            -- 1 to 5, given by the super admin
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateCompleted` datetime DEFAULT NULL,
  `DateSubmitted` datetime DEFAULT NULL,
  `DateShared` datetime DEFAULT NULL,
  `guild_ID` int(11) NOT NULL DEFAULT 0,            -- the guild it was shared with
  `DateSold` datetime DEFAULT NULL,                 -- a copy was sold to the Data Broker
  `soldFor` int(11) NOT NULL DEFAULT 0,             -- credits paid for it
  PRIMARY KEY (`granklist_ID`),
  KEY `spiritmanager_ID` (`spiritmanager_ID`),
  KEY `guild_ID` (`guild_ID`, `DateShared`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `granklistitem` (
  `granklistitem_ID` int(11) NOT NULL AUTO_INCREMENT,
  `granklist_ID` int(11) NOT NULL,
  `surveychoice_ID` int(11) NOT NULL DEFAULT 0,     -- 0 for a choice the player added with a Survey token
  `title` varchar(120) NOT NULL,
  `pos` int(11) NOT NULL,                           -- order in the list (locked choices come first)
  `locked` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`granklistitem_ID`),
  KEY `granklist_ID` (`granklist_ID`, `pos`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `granklistvote` (
  `granklist_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `vote` tinyint(4) NOT NULL,                       -- 1 = Agree, -1 = Disagree
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`granklist_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- lists made before the Data Broker (DateSold, soldFor)
ALTER TABLE `granklist` ADD COLUMN IF NOT EXISTS `DateSold` datetime DEFAULT NULL;
ALTER TABLE `granklist` ADD COLUMN IF NOT EXISTS `soldFor` int(11) NOT NULL DEFAULT 0;

-- The Data Broker: a choice of the Main Plaza scene (stationArea 7), it shows once the player met the Stats Master. No door and no character on the plaza.
INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT gs.galaxystory_ID, 1, 'Data Broker', 'A quiet trader who buys what the science archives have reviewed.', 7
FROM galaxystory gs INNER JOIN galaxystorycat gc ON gc.galaxystoryCat_ID = gs.galaxystoryCat_ID
WHERE gc.Title = 'Main Plaza' AND NOT EXISTS (SELECT 1 FROM galaxystorychoice c WHERE c.galaxystory_ID = gs.galaxystory_ID AND c.stationArea = 7)
ORDER BY gs.galaxystory_ID LIMIT 1;

-- Which shared lists a member has looked at (the guild menu button and the list get a green dot until then)
CREATE TABLE IF NOT EXISTS `granklistseen` (
  `granklist_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `DateSeen` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`granklist_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============ vids_category ============
-- The category 12 is called Vids (short for Vids: TV and Movies), like in the Rankings tabs and the plaza. Safe to run more than once.
UPDATE `surveycat` SET `Title` = 'Vids' WHERE `surveyCat_ID` = 12;

-- ============ golra_start_area ============
-- Golra digging: a real starting area. The map of world 1 is a 7x7 grid with the base in the middle: the 3x3 around the base is clear from the
-- start, the rest is fog (surface only) until players scan next to it. Spaces that already exist are kept. Safe to run more than once.
INSERT INTO `galaxymap` (`galaxyworld_ID`, `Active`, `PosX`, `PosY`, `tierLevel`, `galaxyStruct_ID`, `galaxyLoot_ID`, `SpiritManager_ID`, `blockMaterial_ID`, `digsLeft`, `scanned`)
SELECT 1, b'1', t.x, t.y, 1, 0, 0, 0, t.m, t.d, 0 FROM (
SELECT -3 AS x, 3 AS y, 6 AS m, 0 AS d
UNION ALL SELECT -2, 3, 6, 0
UNION ALL SELECT -1, 3, 1, 0
UNION ALL SELECT 0, 3, 1, 0
UNION ALL SELECT 1, 3, 1, 0
UNION ALL SELECT 2, 3, 5, 0
UNION ALL SELECT 3, 3, 5, 0
UNION ALL SELECT -3, 2, 6, 0
UNION ALL SELECT -2, 2, 1, 0
UNION ALL SELECT -1, 2, 2, 5
UNION ALL SELECT 0, 2, 2, 5
UNION ALL SELECT 1, 2, 3, 5
UNION ALL SELECT 2, 2, 1, 0
UNION ALL SELECT 3, 2, 5, 0
UNION ALL SELECT -3, 1, 1, 0
UNION ALL SELECT -2, 1, 2, 5
UNION ALL SELECT -1, 1, 2, 5
UNION ALL SELECT 0, 1, 3, 5
UNION ALL SELECT 1, 1, 3, 5
UNION ALL SELECT 2, 1, 2, 5
UNION ALL SELECT 3, 1, 1, 0
UNION ALL SELECT -3, 0, 1, 0
UNION ALL SELECT -2, 0, 2, 5
UNION ALL SELECT -1, 0, 3, 5
UNION ALL SELECT 2, 0, 2, 5
UNION ALL SELECT 3, 0, 3, 5
UNION ALL SELECT -3, -1, 1, 0
UNION ALL SELECT -2, -1, 2, 5
UNION ALL SELECT -1, -1, 2, 5
UNION ALL SELECT 1, -1, 3, 5
UNION ALL SELECT 2, -1, 3, 5
UNION ALL SELECT 3, -1, 1, 0
UNION ALL SELECT -3, -2, 6, 0
UNION ALL SELECT -2, -2, 2, 5
UNION ALL SELECT -1, -2, 3, 5
UNION ALL SELECT 0, -2, 3, 5
UNION ALL SELECT 1, -2, 2, 5
UNION ALL SELECT 2, -2, 2, 5
UNION ALL SELECT 3, -2, 4, 0
UNION ALL SELECT -3, -3, 6, 0
UNION ALL SELECT -2, -3, 6, 0
UNION ALL SELECT -1, -3, 1, 0
UNION ALL SELECT 0, -3, 4, 0
UNION ALL SELECT 1, -3, 4, 0
UNION ALL SELECT 2, -3, 1, 0
UNION ALL SELECT 3, -3, 1, 0
) t
WHERE EXISTS (SELECT 1 FROM `galaxymap` b WHERE b.`galaxyworld_ID` = 1 AND b.`PosX` = 0 AND b.`PosY` = 0 AND b.`galaxyStruct_ID` > 0)
  AND NOT EXISTS (SELECT 1 FROM `galaxymap` g WHERE g.`galaxyworld_ID` = 1 AND g.`PosX` = t.x AND g.`PosY` = t.y);
UPDATE `galaxymap` SET `scanned` = 1 WHERE `galaxyworld_ID` = 1 AND `PosX` BETWEEN -1 AND 1 AND `PosY` BETWEEN -1 AND 1 AND `scanned` = 0;
-- spaces outside the 3x3 that were uncovered by the start area of an earlier version (nobody scanned them) go back under the fog
UPDATE `galaxymap` SET `scanned` = 0 WHERE `galaxyworld_ID` = 1 AND `SpiritManager_ID` = 0 AND `galaxyStruct_ID` = 0 AND (`PosX` NOT BETWEEN -1 AND 1 OR `PosY` NOT BETWEEN -1 AND 1);

-- ===== probe_upgrades.sql =====
-- Probe upgrades: a Probe skill (XP = scanned spaces, levels like the player level, 1 upgrade point per level from level 2),
-- the progress of every direction and the bought upgrades. Safe to run more than once.
INSERT INTO `galaxyskill` (`galaxyskillParent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`)
SELECT 1, b'1', 'Probe', '', 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxyskill` WHERE `Name` = 'Probe');

-- spaces scanned and launches per direction (1 left, 2 up, 3 right, 4 up-left, 5 up-right)
CREATE TABLE IF NOT EXISTS `gprobeprogress` (
  `spiritmanager_ID` int(11) NOT NULL,
  `direction` tinyint(4) NOT NULL,
  `launches` int(11) NOT NULL DEFAULT 0,
  `scanned` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`spiritmanager_ID`, `direction`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- bought upgrades: recharge, range, master1 .. master5 (one master per direction)
CREATE TABLE IF NOT EXISTS `gprobeupgrade` (
  `spiritmanager_ID` int(11) NOT NULL,
  `upgrade` varchar(16) NOT NULL,
  `level` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`spiritmanager_ID`, `upgrade`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===== golra_scouting.sql =====
-- Golra Scouting: a second map job. World 2 is NOT written in advance: only the 3x3 start around the base exists, every scan next to an
-- uncovered space creates a new random space (material like its neighbours or a weighted random one, see module/mining.php). The map is
-- shared by all players. Safe to run more than once.
INSERT INTO `galaxyjob` (`galaxyworld_ID`, `Parent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `descr`, `bonus`)
SELECT 2, 1, b'1', 'Golra Scouting', 'GS', 1, 'MinePeon needs scouts in the unmapped part of Golra: every space you scan is new ground, and nobody knows what is under it.', ''
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxyjob` WHERE `Name` = 'Golra Scouting');

-- the base (same Battle Station as the digging map) and the 3x3 around it, all scanned
INSERT INTO `galaxymap` (`galaxyworld_ID`, `Active`, `PosX`, `PosY`, `tierLevel`, `galaxyStruct_ID`, `galaxyLoot_ID`, `SpiritManager_ID`, `blockMaterial_ID`, `digsLeft`, `scanned`)
SELECT 2, b'1', t.x, t.y, 1, t.s, 0, 0, t.m, t.d, 1 FROM (
SELECT -1 AS x, 1 AS y, 1 AS m, 0 AS d, 0 AS s
UNION ALL SELECT 0, 1, 2, 5, 0
UNION ALL SELECT 1, 1, 3, 5, 0
UNION ALL SELECT -1, 0, 3, 5, 0
UNION ALL SELECT 0, 0, 0, 0, 1
UNION ALL SELECT 1, 0, 2, 5, 0
UNION ALL SELECT -1, -1, 2, 5, 0
UNION ALL SELECT 0, -1, 1, 0, 0
UNION ALL SELECT 1, -1, 3, 5, 0
) t
WHERE NOT EXISTS (SELECT 1 FROM `galaxymap` g WHERE g.`galaxyworld_ID` = 2 AND g.`PosX` = t.x AND g.`PosY` = t.y);

-- ===== golra_digging_name.sql =====
-- The digging job is called Golra Digging (it was Golra BureCraft). Safe to run more than once.
UPDATE `galaxyjob` SET `Name` = 'Golra Digging', `Abrv` = 'GD' WHERE `Name` = 'Golra BureCraft';
