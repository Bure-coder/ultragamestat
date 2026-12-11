-- Admin skill (trained when an admin approves a request)
INSERT INTO `galaxyskill` (`galaxyskill_ID`, `galaxyskillParent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`)
SELECT 15, 0, b'1', 'Admin', '', 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxyskill` WHERE `galaxyskill_ID` = 15);

-- Drone scan (which drones a player has scanned)
CREATE TABLE IF NOT EXISTS `gdronescan` (
  `gDroneScan_ID` int(10) NOT NULL AUTO_INCREMENT,
  `SpiritManager_ID` int(10) NOT NULL,
  `target_ID` int(10) NOT NULL,
  `DateScanned` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gDroneScan_ID`),
  UNIQUE KEY `scanner_target` (`SpiritManager_ID`, `target_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Card sets (BattleCard First Edition = set 1, all current cards go in it)
CREATE TABLE IF NOT EXISTS `galaxycardset` (
  `galaxyCardSet_ID` int(10) NOT NULL AUTO_INCREMENT,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(20) NOT NULL DEFAULT '',
  `releaseOrder` int(10) NOT NULL DEFAULT 0,
  PRIMARY KEY (`galaxyCardSet_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
INSERT INTO `galaxycardset` (`galaxyCardSet_ID`, `Active`, `Name`, `Abrv`, `releaseOrder`)
SELECT 1, b'1', 'BattleCard First Edition', 'BC1', 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxycardset` WHERE `galaxyCardSet_ID` = 1);
ALTER TABLE `galaxycard` ADD COLUMN IF NOT EXISTS `galaxyCardSet_ID` int(10) NOT NULL DEFAULT 1;

-- Max energy +1 per level (existing levels are paid silently on the next page view)
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `energyLevel` int(11) DEFAULT NULL;
