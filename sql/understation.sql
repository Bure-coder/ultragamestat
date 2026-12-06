-- UnderStation: fights against enemy groups and bosses with the Hero Battle engine (module/heroBattle.php).
-- Run after sql/hero_battle.sql. Stats are on the hero scale (heroes: ~100-180 HP, 20-45 armor, 20-60 damage), tune freely.
-- damagetype ids come from the damagetype table (3 Bolt 20%, 9 Heavy Round 55%, 5 Direct 100%).

-- A battle started from UnderStation keeps the encounter it was started against (0 = normal Hero Battle)
ALTER TABLE `gherobattle` ADD COLUMN `encounter_ID` int(11) NOT NULL DEFAULT 0 AFTER `spiritmanager_ID`;

-- Enemy types. spread = 1: the hits of the melee attack are shared between ALL the heroes in the line (one hit
-- each, in order, starting with the front hero) instead of all going to the front hero. Used by raid bosses.
CREATE TABLE IF NOT EXISTS `gunderenemy` (
  `gunderenemy_ID` int(11) NOT NULL AUTO_INCREMENT,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `name` varchar(255) NOT NULL,
  `level` int(11) NOT NULL DEFAULT 1,            -- enemy level: scales the XP the heroes earn
  `hp` int(11) NOT NULL,
  `armor` int(11) NOT NULL DEFAULT 0,
  `dmg` int(11) NOT NULL,
  `m_hits` int(11) NOT NULL DEFAULT 1,
  `m_damagetype_ID` int(11) NOT NULL DEFAULT 3,
  `r_hits` int(11) NOT NULL DEFAULT 0,
  `r_damagetype_ID` int(11) NOT NULL DEFAULT 0,
  `spread` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`gunderenemy_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Encounters: a group of enemies in line order (front first). enemyIds is a comma list, repeat an id for several
-- copies ("1,1,2"). isBoss = 1 marks a raid boss encounter.
CREATE TABLE IF NOT EXISTS `gunderencounter` (
  `gunderencounter_ID` int(11) NOT NULL AUTO_INCREMENT,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `listOrder` int(11) NOT NULL DEFAULT 0,
  `isBoss` tinyint(1) NOT NULL DEFAULT 0,
  `name` varchar(255) NOT NULL,
  `descr` varchar(255) NOT NULL DEFAULT '',
  `enemyIds` varchar(255) NOT NULL,
  PRIMARY KEY (`gunderencounter_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `gunderenemy` (`gunderenemy_ID`, `name`, `level`, `hp`, `armor`, `dmg`, `m_hits`, `m_damagetype_ID`, `r_hits`, `r_damagetype_ID`, `spread`) VALUES
(1, 'Grunt',          1,  70, 10, 30, 2, 3, 0, 0, 0),
(2, 'F-Grunt',        1,  55,  5, 28, 1, 3, 2, 3, 0),
(3, 'R-Warrior',      2,  90, 18, 34, 2, 3, 0, 0, 0),
(4, 'Slasher',        3, 150, 22, 36, 3, 3, 0, 0, 0),
(5, 'Rogue Crusher',  3, 200, 30, 40, 2, 9, 0, 0, 0),
(6, 'Praetor',        5, 900, 35, 32, 6, 9, 0, 0, 1);

INSERT INTO `gunderencounter` (`listOrder`, `isBoss`, `name`, `descr`, `enemyIds`) VALUES
(1, 0, 'Grunt Patrol',    'Three light enemies, one of them shoots from behind.', '1,1,2'),
(2, 0, 'Warrior Ambush',  'Heavier front line backed by two shooters.',            '3,2,2'),
(3, 0, 'Slasher Pack',    'Fast multi-hit slashers.',                              '4,1,1'),
(4, 0, 'Crusher Squad',   'Armored enemies: bring high pierce attacks.',           '5,3,3'),
(9, 1, 'Raid Boss: Praetor', 'One huge enemy whose 6 hits are spread across your whole team.', '6');
