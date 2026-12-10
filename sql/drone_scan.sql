-- Drone scan: which drones (white dots on the galaxy map) a player has scanned, so the owner's name stays revealed. Safe to run twice.
CREATE TABLE IF NOT EXISTS `gdronescan` (
  `gDroneScan_ID` int(10) NOT NULL AUTO_INCREMENT,
  `SpiritManager_ID` int(10) NOT NULL,
  `target_ID` int(10) NOT NULL,
  `DateScanned` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gDroneScan_ID`),
  UNIQUE KEY `scanner_target` (`SpiritManager_ID`, `target_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
