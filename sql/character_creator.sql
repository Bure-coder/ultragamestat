-- Character creator (story chapter "Station Registry", opens after "Standard Time").
-- 1) spiritmanager: charHair / charFace / charBody = 1-3 (0 = not created yet), mainAttr / secondAttr = 1 STR, 2 DEF, 3 MAG, 4 DEX (0 = not chosen).
--    The main color is the existing spiritmanager.mapColor (6 hex digits, no #).
-- 2) The chapter: galaxystorycat.unlockQuest = 2 (opens when chapter 1 "Standard Time" is finished). Its last scene has one choice with
--    stationArea = 5, which opens the creator popup instead of answering; saving the creator finishes the chapter.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'mainAttr');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `charHair` tinyint(4) NOT NULL DEFAULT 0, ADD COLUMN `charFace` tinyint(4) NOT NULL DEFAULT 0, ADD COLUMN `charBody` tinyint(4) NOT NULL DEFAULT 0, ADD COLUMN `mainAttr` tinyint(4) NOT NULL DEFAULT 0, ADD COLUMN `secondAttr` tinyint(4) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

INSERT INTO galaxystorycat (active, Title, Descr, unlockQuest)
SELECT b'1', 'Station Registry', '', 2 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'Station Registry');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'Station Registry' ORDER BY galaxystoryCat_ID LIMIT 1);
UPDATE galaxystorycat SET unlockQuest = 2 WHERE galaxystoryCat_ID = @cat;

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 4, 'Station Registry', '', 'A registry terminal blinks beside the plaza clock. Every pilot on Battle Station Alpha has a file, and yours is still blank.', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystory WHERE galaxystoryCat_ID = @cat);
INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 4, 'Station Registry', 'Registry Terminal', 'Please confirm your appearance and your strengths. Your file will be issued once you are done.', 0
FROM DUAL WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 1;
SET @last := (SELECT galaxystory_ID FROM galaxystory WHERE galaxystoryCat_ID = @cat ORDER BY galaxystory_ID DESC LIMIT 1);

INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @last, 1, 'Create your character', '', 5 FROM DUAL
WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 2
  AND NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @last);
