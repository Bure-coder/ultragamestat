-- Max energy +1 per player level (module/functions.php: levelEnergySync()). energyLevel = the player level the bonus was last paid for;
-- it stays NULL until the player's next page view, which only records the current level (no bonus for levels reached before this update).
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'energyLevel');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `energyLevel` int(11) DEFAULT NULL', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
