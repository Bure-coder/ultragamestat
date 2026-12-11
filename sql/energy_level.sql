-- Max energy +1 per player level (module/functions.php: levelEnergySync()). energyLevel = the player level the bonus was last paid for.
-- It starts at 1, so existing players get +1 for every level they already have on their next page view (and a refill + a toast).
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'energyLevel');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `energyLevel` int(11) NOT NULL DEFAULT 1', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
