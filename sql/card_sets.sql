-- Card sets: every card belongs to a set (BattleCard First Edition is the first one). Safe to run twice.
CREATE TABLE IF NOT EXISTS `galaxycardset` (
  `galaxyCardSet_ID` int(10) NOT NULL AUTO_INCREMENT,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(20) NOT NULL DEFAULT '',
  `releaseOrder` int(10) NOT NULL DEFAULT 0,
  PRIMARY KEY (`galaxyCardSet_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `galaxycardset` (`galaxyCardSet_ID`, `Active`, `Name`, `Abrv`, `releaseOrder`)
SELECT 1, b'1', 'BattleCard First Edition', 'BC1', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxycardset` WHERE `galaxyCardSet_ID` = 1);

SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxycard' AND COLUMN_NAME = 'galaxyCardSet_ID');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxycard` ADD COLUMN `galaxyCardSet_ID` int(10) NOT NULL DEFAULT 1', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
