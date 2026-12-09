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
