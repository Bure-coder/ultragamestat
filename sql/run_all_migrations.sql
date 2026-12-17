-- PENDING database changes: everything not yet in sql/ultragamestat-17-12-2026.sql (the live database of Dec 17, 2026). Safe to run more than once.
-- Contents: lore_stats, rank_lists, vids_category (only the table granklistseen is new; the rest is already in the dump).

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
