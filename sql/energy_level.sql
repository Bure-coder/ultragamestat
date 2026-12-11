-- Max energy +1 per player level (module/functions.php: levelEnergySync()). energyLevel = the player level the bonus was last paid for.
-- NULL = never checked: on the player's next page view the levels they already have are paid silently (retroactive, no popup);
-- after that every new level up gives +1 max energy, a refill and the level up popup.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'energyLevel');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `energyLevel` int(11) DEFAULT NULL', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
