-- Main Plaza of Battle Station Alpha (after the last story chapter). spiritmanager.stationAreas is a bit mask:
--   1 = Arena visited (opens Battle), 2 = Archives visited (opens the Lore and Faction Codex), 4 = Drone Center visited (opens the Galaxy Map)
--   8 / 16 / 32 = the tutorial popup of the Arena / Archives / Drone Center was already shown
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'stationAreas');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `stationAreas` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
