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
-- Main Plaza as a story chapter (story.php draws it like a visual novel scene when its block has choices that lead to a place).
-- 1) galaxystorychoice.stationArea: the place a choice leads to (0 = a normal choice, 1 = Arena opens Battle, 2 = Archives opens the Lore/Faction Codex,
--    3 = Drone Center opens the Galaxy Map). The choice's "Result text" (fcnText) is the description of the place, its button text is the place name.
-- 2) The chapter, its scene and its 3 choices (only when the chapter does not exist yet). The scene's step number is the story progress it opens at: the
--    step after the last other chapter. If a chapter is added after it, raise the step number of the Plaza scene (Admin > Story steps).
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxystorychoice' AND COLUMN_NAME = 'stationArea');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxystorychoice` ADD COLUMN `stationArea` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

INSERT INTO galaxystorycat (active, Title, Descr)
SELECT b'1', 'Main Plaza', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'Main Plaza');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'Main Plaza' ORDER BY galaxystoryCat_ID LIMIT 1);

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, COALESCE((SELECT MAX(Tier) FROM galaxystory g2 WHERE g2.galaxystoryCat_ID <> @cat AND g2.Active = 1), 0) + 1,
       'Main Plaza', 'Main Plaza',
       'The Main Plaza of Battle Station Alpha. Traders haggle, fighters cross paths under the holo-banner, and three passages lead deeper into the station.', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystory WHERE galaxystoryCat_ID = @cat);
SET @scene := (SELECT galaxystory_ID FROM galaxystory WHERE galaxystoryCat_ID = @cat ORDER BY galaxystory_ID LIMIT 1);

INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @scene, 1, 'Arena', 'Floodlit combat decks where challengers duel with battle cards under the roar of the crowd.', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @scene AND stationArea = 1);
INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @scene, 1, 'Drone Center', 'Docking cradles of scout drones. Launch one into deep space and chart what the station sensors cannot reach.', 3 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @scene AND stationArea = 3);
INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @scene, 1, 'Archives', 'Data vaults humming behind sealed glass. Everything the station knows is stored here, ready to be researched.', 2 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @scene AND stationArea = 2);
