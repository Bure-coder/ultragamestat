-- Star Date clock + the "Standard Time" story chapter.
-- 1) spiritmanager.starDate: the player's current Star Date as minutes since 00-0-01-01 00:00 (25 h days of 60 min, 30-day months, 12 months a year,
--    1000 years a millennium). Every player starts at 53-3-03-01 00:00 = 28621710000; actions move it forward (starAdvance in module/functions.php).
-- 2) galaxystorycat.unlockQuest = 1: the chapter opens when the Survey Quest is done and does not move storyProgress (it is finished with the AREA_CLOCKDONE bit).
-- 3) The chapter: Stats Master explains the clock and the numbers of the Star Date, its last pick records the World building lore entry in the Archives.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'starDate');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `starDate` bigint(20) NOT NULL DEFAULT 28621710000', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxystorycat' AND COLUMN_NAME = 'unlockQuest');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxystorycat` ADD COLUMN `unlockQuest` tinyint(1) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

INSERT INTO galaxystorycat (active, Title, Descr, unlockQuest)
SELECT b'1', 'Standard Time', '', 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'Standard Time');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'Standard Time' ORDER BY galaxystoryCat_ID LIMIT 1);
UPDATE galaxystorycat SET unlockQuest = 1 WHERE galaxystoryCat_ID = @cat;

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 3, 'Standard Time', '', 'Two lines of numbers glow in the corner of every screen on the station. You stop under the plaza clock and the Stats Master looks up from his chips.', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystory WHERE galaxystoryCat_ID = @cat);
INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 3, 'Standard Time', 'Stats Master', 'Everyone asks sooner or later. The top line is the time. A day lasts 25 hours, counted from 00:00 at midnight.', 0
FROM DUAL WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 1;
INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 3, 'Standard Time', 'Stats Master', 'The bottom line is the Star Date: millennium, year, month, day. Every month has exactly 30 days, no exceptions. Every deal, hunt and ranking on the station is stamped with it.', 0
FROM DUAL WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 2;
INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 3, 'Standard Time', 'Stats Master', 'Learn to read it and you will never miss a deadline. Log it in the Archives if you want it on file.', 0
FROM DUAL WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 3;
SET @last := (SELECT galaxystory_ID FROM galaxystory WHERE galaxystoryCat_ID = @cat ORDER BY galaxystory_ID DESC LIMIT 1);

-- the last scene: one pick that gives the World building lore entry (needs sql/codex_worldbuilding.sql)
SET @lore := (SELECT galaxylore_ID FROM galaxylore WHERE Title = 'The Standard Space Calendar' ORDER BY galaxylore_ID LIMIT 1);
INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, galaxylore_ID)
SELECT @last, 1, 'Log it in the Archives', '', COALESCE(@lore, 0) FROM DUAL
WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 4
  AND NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @last);
