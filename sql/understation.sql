-- UnderStation dungeon crawler (understation.php, module/underDungeon.php). Run after sql/hero_battle.sql.
-- Enemies come from the galaxyraid table: Name, maxHP, damage, expGain (existing) + the battle columns below.
-- Image of an enemy: DATA/RAID/<galaxyraid_ID>.png

ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `armor` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `m_hits` int(11) NOT NULL DEFAULT 1;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `m_damagetype_ID` int(11) NOT NULL DEFAULT 3;   -- damagetype table: pierce % (3 Bolt 20, 7 Shrapnel 50, 9 Heavy Round 55)
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `r_hits` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `r_damagetype_ID` int(11) NOT NULL DEFAULT 3;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `spread` tinyint(1) NOT NULL DEFAULT 0;         -- 1: melee hits are spread over all heroes (raid boss)

-- Starting values for the 3 enemies of floor 1 (set only while armor is still 0, so running the file twice keeps your edits) (Grunt, F-Grunt, Praetor). Edit freely: balance is a first guess.
-- Heroes have about 100-180 HP, 20-45 armor, 20-60 damage; a hit does max(damage - armor, damage x pierce %).
UPDATE `galaxyraid` SET `maxHP` = 110, `damage` = 36, `armor` = 12, `m_hits` = 2, `m_damagetype_ID` = 7 WHERE `galaxyraid_ID` = 3 AND `armor` = 0;                                   -- Grunt
UPDATE `galaxyraid` SET `maxHP` = 80,  `damage` = 30, `armor` = 5,  `m_hits` = 1, `m_damagetype_ID` = 7, `r_hits` = 2, `r_damagetype_ID` = 3 WHERE `galaxyraid_ID` = 4 AND `armor` = 0;    -- F-Grunt
UPDATE `galaxyraid` SET `maxHP` = 300, `damage` = 32, `armor` = 15, `m_hits` = 4, `m_damagetype_ID` = 9, `spread` = 1, `expGain` = 20 WHERE `galaxyraid_ID` = 6 AND `armor` = 0;          -- Praetor (boss)

-- One row per dungeon run. state = JSON (heroes, enemies, turn, acted, rewards...). version stops a double click
-- or a second tab from playing the same action twice. status: 1 active, 2 closed.
CREATE TABLE IF NOT EXISTS `gunderrun` (
  `gunderrun_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `floor` int(11) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `version` int(11) NOT NULL DEFAULT 0,
  `state` mediumtext NULL,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gunderrun_ID`),
  KEY `idx_manager_status` (`spiritmanager_ID`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Highest floor a player can enter (floor N+1 opens when the boss of floor N falls)
CREATE TABLE IF NOT EXISTS `gunderprogress` (
  `spiritmanager_ID` int(11) NOT NULL,
  `maxFloor` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- UnderStation token: refills by itself (1 every 10 hours, max 3), the amounts are constants in module/underDungeon.php
INSERT INTO `galaxytokentype` (`galaxytokentype_ID`, `active`, `Name`)
SELECT 10, b'0000000001', 'UnderStation' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxytokentype` WHERE `galaxytokentype_ID` = 10);
