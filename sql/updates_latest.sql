-- Gradual unlock of the Codex through the story.
-- 1) A story choice can give a lore / faction shard (galaxystorychoice.galaxylore_ID = a galaxylore entry, 0 = none), like galaxycard_ID gives a card.
--    The player's first lore shard opens the Lore section of the Codex, the first faction shard opens Factions (Cards open with the Codex itself).
-- 2) galaxycard_ID (the card a choice gives) is added too if the table does not have it yet.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxystorychoice' AND COLUMN_NAME = 'galaxylore_ID');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxystorychoice` ADD COLUMN `galaxylore_ID` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxystorychoice' AND COLUMN_NAME = 'galaxycard_ID');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxystorychoice` ADD COLUMN `galaxycard_ID` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
-- Main Plaza of Battle Station Alpha (after the last story chapter). spiritmanager.stationAreas is a bit mask:
--   1 = Arena visited (opens Battle), 2 = Archives visited (opens the Lore and Faction Codex), 4 = Drone Center visited (opens the Galaxy Map)
--   8 / 16 / 32 = the tutorial popup of the Arena / Archives / Drone Center was already shown
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'stationAreas');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `stationAreas` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
