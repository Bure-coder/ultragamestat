-- Guild raid: defeat rewards, fight cooldown and the reward notices.
-- Safe to run twice.

ALTER TABLE `guildjctraid` ADD COLUMN IF NOT EXISTS `rewarded` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 once the defeat rewards were handed out';
ALTER TABLE `guildjctraid` ADD COLUMN IF NOT EXISTS `DateDefeated` timestamp NULL DEFAULT NULL;

-- a boss that is already at 0 HP does not pay out again
UPDATE `guildjctraid` SET `rewarded` = 1 WHERE `currentHP` <= 0 AND `rewarded` = 0 AND `DateDefeated` IS NULL;

ALTER TABLE `graidjctmanager` ADD COLUMN IF NOT EXISTS `totalFights` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `graidjctmanager` ADD UNIQUE KEY IF NOT EXISTS `uq_raid_manager` (`galaxyraid_ID`, `spiritmanager_ID`);   -- fails if a player has 2 rows for one boss: merge them first

-- One row per player and boss defeat; `seen` = 0 until the player has been told about it (toast on the guild page)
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
  KEY `idx_manager_seen` (`spiritmanager_ID`, `seen`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Raid token: fights cost 1, it refills by itself (1 every 10 hours, max 3; the amounts are constants in module/guildRaid.php).
-- The id must match TOKEN_RAID in module/functions.php.
INSERT INTO `galaxytokentype` (`galaxytokentype_ID`, `active`, `Name`)
SELECT 11, b'0000000001', 'Raid' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxytokentype` WHERE `galaxytokentype_ID` = 11);

-- The first boss has 1000 HP (everyone in the guild fights it, over many fights). Guilds that already hit it keep their
-- progress in proportion (e.g. 80 / 100 becomes 800 / 1000).
-- (only while the boss still has its old max HP, so running the file twice does not multiply again)
UPDATE `guildjctraid` SET `currentHP` = `currentHP` * 10 WHERE `galaxyraid_ID` = 1 AND `currentHP` > 0 AND (SELECT `maxHP` FROM `galaxyraid` WHERE `galaxyraid_ID` = 1) < 1000;
UPDATE `galaxyraid` SET `maxHP` = 1000 WHERE `galaxyraid_ID` = 1 AND `maxHP` < 1000;

-- Guild XP: guild.guildLvl / guild.guildExp already exist. A level up is announced to every member once.
CREATE TABLE IF NOT EXISTS `guildnotice` (
  `guildnotice_ID` int(11) NOT NULL AUTO_INCREMENT,
  `guild_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `kind` varchar(20) NOT NULL DEFAULT 'levelup',
  `value` int(11) NOT NULL DEFAULT 0,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`guildnotice_ID`),
  KEY `idx_manager_seen` (`spiritmanager_ID`, `seen`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Next boss: 48 hours after a boss is defeated the guild gets its Tier 2 version (RAID_NEXT_BOSS in module/guildRaid.php).
INSERT INTO `galaxyraid` (`galaxyraid_ID`, `galaxyraidCat_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `maxHP`, `damage`, `movement`, `expGain`, `armor`, `m_hits`, `m_damagetype_ID`, `r_hits`, `r_damagetype_ID`, `spread`)
SELECT 101, 0, b'1', 'Rogue Crusher', '', 2, 1500, 0, 0, 0, 0, 1, 3, 0, 3, 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxyraid` WHERE `galaxyraid_ID` = 101);
