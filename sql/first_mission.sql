-- Story chapter "First Mission" (opens after "Station Registry"): a mission giver explores the UnderStation with the new character.
-- 1) galaxystory.speakerCard = a card whose picture (DATA/CARD/<id>_tn.jpg) is the speaker's portrait next to the text (0 = none).
-- 2) galaxystory.originOnly = the background (galaxyorigin_ID) a scene is for: 0 = everyone, -1 = every background that has no scene of its own
--    in that chapter (the fallback). Bounty Hunter (2) -> Zeros (card 6), Arena Fighter (6) -> Cyklops (card 8), Soldier (10) -> Bayton (card 14,
--    class HeavyTrooper). The other backgrounds get the fallback notice until their mission giver is chosen.
-- 3) The chapter: galaxystorycat.unlockQuest = 3 (opens when "Station Registry" is finished). Its last scene has one pick, "Accept the mission".
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxystory' AND COLUMN_NAME = 'originOnly');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxystory` ADD COLUMN `speakerCard` int(10) NOT NULL DEFAULT 0, ADD COLUMN `originOnly` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

INSERT INTO galaxystorycat (active, Title, Descr, unlockQuest)
SELECT b'1', 'First Mission', '', 3 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'First Mission');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'First Mission' ORDER BY galaxystoryCat_ID LIMIT 1);
UPDATE galaxystorycat SET unlockQuest = 3 WHERE galaxystoryCat_ID = @cat;

-- every scene is added once (the text identifies it), in the order they are played
INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, speakerCard, originOnly, Descr, replyToChoice_ID)
SELECT b'1', @cat, 5, 'First Mission', t.speaker, t.card, t.origin, t.descr, 0
FROM (
  SELECT 1 AS ord, '' AS speaker, 0 AS card, 0 AS origin, 'Your file is in the system and the station has already noticed. A message lands on your wrist-comm: a job is waiting for a new arrival.' AS descr
  UNION SELECT 2, 'Zeros', 6, 2, 'So you are the new Bounty Hunter. I am Zeros. On this station the best jobs go to whoever shows up first, and you just did.'
  UNION SELECT 3, 'Zeros', 6, 2, 'There is a lead in the <b>UnderStation</b>, the old levels under our feet. Go down, <b>explore</b> it and tell me what is moving down there.'
  UNION SELECT 4, 'Cyklops', 8, 6, 'Another fighter out of the arenas? I am Cyklops, B-Sec. The levels under the station, the <b>UnderStation</b>, have been acting up and my officers are stretched thin.'
  UNION SELECT 5, 'Cyklops', 8, 6, 'You know how to take a hit. Go down, <b>explore</b> the UnderStation and report what you find.'
  UNION SELECT 6, 'Bayton', 14, 10, 'A soldier, are you? Good. Stand easy. Orders have been scarce around here, so I will give you one myself.'
  UNION SELECT 7, 'Bayton', 14, 10, 'Something is stirring in the <b>UnderStation</b>, below the station. Go down, <b>explore</b> it and report back to me.'
  UNION SELECT 8, '', 0, -1, 'The message is a plain mission notice with no name on it: <b>explore the UnderStation</b>, the old levels under the station, and report what you find.'
) t
WHERE NOT EXISTS (SELECT 1 FROM galaxystory g WHERE g.galaxystoryCat_ID = @cat AND g.Descr = t.descr)
ORDER BY t.ord;

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, speakerCard, originOnly, Descr, replyToChoice_ID)
SELECT b'1', @cat, 5, 'First Mission', '', 0, 0,
  '<b>Mission:</b> explore the <b>UnderStation</b>. You will find it under <b>Activities</b> in the Story page. You need at least <b>3 characters</b> to go down, and it costs <b>UnderStation tokens</b>.', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystory g WHERE g.galaxystoryCat_ID = @cat AND g.Descr LIKE '<b>Mission:</b>%');
SET @last := (SELECT galaxystory_ID FROM galaxystory WHERE galaxystoryCat_ID = @cat ORDER BY galaxystory_ID DESC LIMIT 1);

INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText)
SELECT @last, 1, 'Accept the mission', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @last);
