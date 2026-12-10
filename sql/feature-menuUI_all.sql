-- ALL the migrations of the feature-menuUI branch in one file. Safe to run more than once (every statement checks first).
-- Run it on the live database after deploying the branch. Contents, in order:
--   probe_launcher.sql: Probe Launcher tables (also needed by the Galaxy Map intel shards)
--   bibbage.sql: Bibbage (async guild games, weekly public question)
--   golra_dig.sql: Golra digging job
--   energy_max.sql: Max energy per player
--   map_mine_cooldown.sql: Map 0: 24h mining cooldown
--   galaxystruct_layers.sql: Map 0: zoom layers (places in galaxystruct)
--   summon_types.sql: Summon types
-- Not included: the one-time cleanup of old Bibbage lobby rooms at the end of bibbage.sql (it would close games in progress if run again).
-- Run that single UPDATE yourself only if rooms created before Bibbage was rebuilt are still open.



-- ============ probe_launcher ============
-- Probe Launcher (module/probe.php): one row per launched probe. The row also keeps the recharge:
-- the basic probe is free once a day (recharges at midnight), a sponsored probe recharges per sponsor (12 hours),
-- a lucky probe recharges after `rechargeHours` (24 hours minus what the die saved).
CREATE TABLE IF NOT EXISTS `gprobelaunch` (
  `gprobelaunch_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `probeType` tinyint(4) NOT NULL DEFAULT 1,       -- 1 basic, 2 sponsored, 3 lucky
  `sponsor_ID` int(11) NOT NULL DEFAULT 0,         -- surveychoice_ID of the Tier 2+ choice that sponsored the probe
  `direction` tinyint(4) NOT NULL DEFAULT 1,       -- 1 left, 2 up, 3 right
  `range` tinyint(4) NOT NULL DEFAULT 1,           -- spaces scanned
  `credits` int(11) NOT NULL DEFAULT 0,
  `intel` int(11) NOT NULL DEFAULT 0,
  `rechargeHours` int(11) NOT NULL DEFAULT 0,      -- lucky probe only
  `result` text NULL,                              -- JSON of the scanned spaces
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gprobelaunch_ID`),
  KEY `idx_manager_type` (`spiritmanager_ID`, `probeType`, `DateCreated`),
  KEY `idx_manager_sponsor` (`spiritmanager_ID`, `sponsor_ID`, `DateCreated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Deep Space Intel shards traded for station location intel (module/probe.php): one row per trade
CREATE TABLE IF NOT EXISTS `gprobeintelspent` (
  `gprobeintelspent_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `shards` int(11) NOT NULL DEFAULT 0,             -- Deep Space Intel shards paid
  `lore_ID` int(11) NOT NULL DEFAULT 0,            -- galaxylore entry that got the location shard
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gprobeintelspent_ID`),
  KEY `idx_manager` (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Already ran the first version of this file? Add the column:
ALTER TABLE `gprobelaunch` ADD COLUMN IF NOT EXISTS `rechargeHours` int(11) NOT NULL DEFAULT 0 AFTER `intel`;

-- The generic intel entry that the probe scans give shards of is created by the game the first time it is needed
-- (galaxylore, category Intel, title "Deep Space Intel"): nothing else to run.

-- ============ bibbage ============
-- Bibbage: asynchronous guild games (mode 1) and the public question of the week (mode 2). See module/bibbage.php.
-- gameStatus_ID: 1 lobby, 2 writing lies, 3 picking the truth, 4 finished. Run once.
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

-- ============ golra_dig ============
-- Golra digging job: players scan tiles of the job's world map and dig dirt / rock, with a chance to find iron ore. See module/mining.php.
-- galaxymap tile (galaxyworld_ID > 0): blockMaterial_ID = what it is made of (2 Dirt, 3 Stone are diggable), digsLeft = digs before it is empty.
ALTER TABLE `galaxymap` ADD COLUMN IF NOT EXISTS `digsLeft` int(11) NOT NULL DEFAULT 0;

CREATE TABLE IF NOT EXISTS `galaxyresource` (
  `galaxyResource_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `sellPrice` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`galaxyResource_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO `galaxyresource` (`galaxyResource_ID`, `Name`, `sellPrice`) VALUES (1, 'Dirt', 2), (2, 'Rock', 5), (3, 'Iron Ore', 40);

CREATE TABLE IF NOT EXISTS `gresourcejctmanager` (
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyResource_ID` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 0,
  `totalFound` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`spiritmanager_ID`, `galaxyResource_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Golra Digging has a fixed map written in this table: scanned = 1 when a player uncovered it (the base is uncovered from the start),
-- digsLeft = how many times a Dirt / Stone tile can be dug. Tiles scanned before this column existed stay uncovered.
ALTER TABLE `galaxymap` ADD COLUMN IF NOT EXISTS `scanned` tinyint(1) NOT NULL DEFAULT 0;
UPDATE `galaxymap` SET `scanned` = 1 WHERE `galaxyworld_ID` > 0 AND (`galaxyStruct_ID` > 0 OR `SpiritManager_ID` > 0);

-- ============ energy_max ============
-- Max energy of a player (module/functions.php: energyMax()). Players start with 50; it can be raised later (upgrades, level).
-- Existing players above the new max are brought down to it.
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `maxEnergy` int(11) NOT NULL DEFAULT 50;
UPDATE `spiritmanager` SET `nbEnergy` = LEAST(`nbEnergy`, `maxEnergy`);
ALTER TABLE `spiritmanager` MODIFY `nbEnergy` int(10) NOT NULL DEFAULT 50;

-- ============ map_mine_cooldown ============
-- Map 0: a Rock stays in its space and can be mined again 24h after it was last mined (MAP_MINE_COOLDOWN_H in module/mapExplore.php).
ALTER TABLE `galaxymap` ADD COLUMN IF NOT EXISTS `minedAt` datetime DEFAULT NULL;

-- ============ galaxystruct_layers ============
-- Places on the zoom layers of the map 0 (module/mapExplore.php), stored in galaxystruct. The new columns:
--   layer   = the zoom view the row is drawn on: 'sys' planetary view (grid relative to the home station, 1 space = a planetary system),
--             'star' star system view (same centre), 'sub' sub-sector view (same grid sizes, 1 space = about a solar system),
--             'gal' galaxy picture (PosX / PosY = % of the picture, y going down).
--             '' (the default, the existing stations) = not drawn from this table: they are shown through the galaxymap spaces of the planetary view.
--   size    = number of spaces covered (odd number), home = the player's home place, charted 0 = shown as uncharted space (?).
-- galaxystructType_ID: 1 station, 2 star, 3 planet, 4 star system. A layer without any row is skipped when zooming.
-- The coordinates below are PLACEHOLDERS to adjust.
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `layer` varchar(8) NOT NULL DEFAULT '';
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `size` tinyint(4) NOT NULL DEFAULT 1;
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `home` tinyint(1) NOT NULL DEFAULT 0;
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `charted` tinyint(1) NOT NULL DEFAULT 1;

-- Placeholder rows (inserted only once):
INSERT INTO `galaxystruct` (`galaxystructType_ID`, `galaxySector_ID`, `Active`, `structName`, `structAbrv`, `PosX`, `PosY`, `layer`, `size`, `home`)
SELECT * FROM (
SELECT 2 AS t, 1 AS sec, 1 AS act, 'Epheria' AS nm, '' AS ab, 0 AS px, -17 AS py, 'sys' AS lay, 3 AS sz, 0 AS hm
UNION ALL SELECT 3, 1, 1, 'Epheria I',   'I',  -10, -14, 'sys', 1, 0
UNION ALL SELECT 3, 1, 1, 'Epheria II',  'II',   9, -20, 'sys', 1, 0
UNION ALL SELECT 3, 1, 1, 'Epheria III', 'III', -3, -25, 'sys', 1, 0
UNION ALL SELECT 1, 1, 1, 'Omega Station', 'OM',  0, 8, 'star', 1, 1
UNION ALL SELECT 1, 1, 1, 'Old Junkyard',  'JY', -1, 7, 'star', 1, 0
UNION ALL SELECT 2, 1, 1, 'Epheria',       '',    0, 0, 'star', 1, 0
UNION ALL SELECT 3, 1, 1, 'Epheria I',     'I',  -4, -1, 'star', 1, 0
UNION ALL SELECT 3, 1, 1, 'Epheria II',    'II',  4, -4, 'star', 1, 0
UNION ALL SELECT 3, 1, 1, 'Epheria III',   'III',-1, -6, 'star', 1, 0
UNION ALL SELECT 4, 1, 1, 'Epheria system (Omega Station)', 'EP', 0, 8, 'sub', 1, 1
UNION ALL SELECT 1, 1, 1, 'Omega Station (Q3 OR 2-2)', 'OM', 17, 74, 'gal', 1, 1
) AS new_places
WHERE NOT EXISTS (SELECT 1 FROM `galaxystruct` WHERE `layer` <> '');   -- only when no layered place exists yet (safe to run twice)

-- ============ summon_types ============
-- Summon types: each one has its own token type and cost per summon (admin tools > Loot, tokens & summons > Summon types).
-- The drawer shows one Summon row per active type. Without this table the game keeps the old single summon (token type 5, cost 1).
CREATE TABLE IF NOT EXISTS `galaxysummontype` (
  `galaxySummonType_ID` int(11) NOT NULL AUTO_INCREMENT,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `lstOrder` int(11) NOT NULL DEFAULT 999,
  `Name` varchar(255) NOT NULL,
  `galaxytokentype_ID` int(11) NOT NULL DEFAULT 5,
  `tokenCost` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`galaxySummonType_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Own odds and card pool per type (all optional): rarityWeights "5=3,4=10,3=20,2=30,1=37" (empty = default odds),
-- galaxyFaction_ID / className limit the cards that can be summoned (0 / empty = all cards).
ALTER TABLE `galaxysummontype` ADD COLUMN IF NOT EXISTS `rarityWeights` varchar(255) NOT NULL DEFAULT '';
ALTER TABLE `galaxysummontype` ADD COLUMN IF NOT EXISTS `galaxyFaction_ID` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `galaxysummontype` ADD COLUMN IF NOT EXISTS `className` varchar(255) NOT NULL DEFAULT '';

INSERT INTO `galaxysummontype` (`galaxySummonType_ID`, `active`, `lstOrder`, `Name`, `galaxytokentype_ID`, `tokenCost`)
SELECT 1, 1, 1, 'Battle Cards', 5, 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxysummontype` WHERE `galaxySummonType_ID` = 1);
