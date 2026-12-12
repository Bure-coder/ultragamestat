-- Stats Master topics: spiritmanager.statsCats is a bit mask of the extra ranking topics the player learned about
-- (1 Gaming, 2 Vids, 4 Music, 8 Best of the Year, 16 Requests, 32 Battle Spirits); the specialty is always open.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'statsCats');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `statsCats` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
