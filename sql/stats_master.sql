-- Stats Master (Main Plaza NPC): the player picks a specialty, which opens Rankings with one starter survey.
-- 1) spiritmanager.statsSpecialty: 0 = not chosen, 1 = Gaming, 2 = Vids (Movies / TV), 3 = Music
-- 2) surveychoice.youtubeId: YouTube video id of a choice (a video button next to the choice opens it in a popup)
-- 3) Plaza: the Stats Master as a 4th "place" of the Main Plaza scene (stationArea 4; shown once the player has visited a place)
-- 4) Starter surveys: Vids "Favorite Movie / TV Genre" (category 12), Music "Best Synthwave Song" (category 6, 2 choices with a video).
--    Gaming starts with the existing "Video Game Genres" survey of Game Rankings.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'statsSpecialty');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `statsSpecialty` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'surveychoice' AND COLUMN_NAME = 'youtubeId');
SET @sql := IF(@col = 0, 'ALTER TABLE `surveychoice` ADD COLUMN `youtubeId` varchar(32) NULL DEFAULT NULL', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- the Stats Master in the Main Plaza scene
SET @scene := (SELECT gs.galaxystory_ID FROM galaxystory gs INNER JOIN galaxystorycat gc ON gc.galaxystoryCat_ID = gs.galaxystoryCat_ID
               WHERE gc.Title = 'Main Plaza' ORDER BY gs.galaxystory_ID LIMIT 1);
INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @scene, 1, 'Stats Master', 'A data broker with a coat full of glowing chips. He pays credits and resources for survey data of every kind.', 4 FROM DUAL
WHERE @scene IS NOT NULL AND NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @scene AND stationArea = 4);

-- Vids starter survey
INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Favorite Movie / TV Genre', 'Favorite Movie / TV Genre', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Favorite Movie / TV Genre' AND surveyCat_ID = 12);
SET @vids := (SELECT survey_ID FROM survey WHERE Title = 'Favorite Movie / TV Genre' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @vids, t.title, t.pts, 0 FROM (SELECT 'Sci-Fi' AS title, 30 AS pts UNION SELECT 'Fantasy', 20 UNION SELECT 'Drama', 10) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @vids AND Title = t.title);

-- Music starter survey
INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 6, 2, 1, 'Best Synthwave Song', 'Best Synthwave Song', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Synthwave Song' AND surveyCat_ID = 6);
SET @synth := (SELECT survey_ID FROM survey WHERE Title = 'Best Synthwave Song' AND surveyCat_ID = 6 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`, youtubeId)
SELECT @synth, 'Battle Station Alpha', 20, 0, 'yIlyOpaPmCo' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @synth AND Title = 'Battle Station Alpha');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`, youtubeId)
SELECT @synth, 'Time Maze', 10, 0, 's9iuv7YKFw8' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @synth AND Title = 'Time Maze');
