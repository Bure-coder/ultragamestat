-- PENDING database changes: everything not yet in sql/ultragamestat-17-12-2026.sql (the live database of Dec 17, 2026). Safe to run more than once.
-- Contents: lore_stats, rank_lists, vids_category, golra_start_area (only the table granklistseen is new; the rest is already in the dump).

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
