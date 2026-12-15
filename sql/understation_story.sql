-- Story chapter "The UnderStation" (opens after "First Mission"): a short intro, then Floor 0, a tutorial floor played in a popup.
-- 1) gunderstory: where the player is on Floor 0 (posRow 0 = top, with the elevator, 2 = bottom, the entrance) and what each scanned room held (JSON).
-- 2) The Codex entry "UnderStation Intel" (category Intel) with 3 more tier texts, filled by the shards the scans find (like Deep Space Intel).
-- 3) The chapter: galaxystorycat.unlockQuest = 4. Its last scene has one pick with stationArea = 6, which opens the Floor 0 popup instead of answering;
--    reaching the elevator with at least 3 characters finishes the chapter.
CREATE TABLE IF NOT EXISTS `gunderstory` (
  `spiritmanager_ID` int(11) NOT NULL,
  `posRow` tinyint(4) NOT NULL DEFAULT 2,
  `scans` text NULL,
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, 1, 'UnderStation Intel', 'The service levels under Battle Station Alpha were sealed long ago. Every room you scan down there adds a little to what we know about them.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'UnderStation Intel');
SET @root := (SELECT `galaxylore_ID` FROM `galaxylore` WHERE `Title` = 'UnderStation Intel' ORDER BY `galaxylore_ID` LIMIT 1);

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, @root, 2, 'UnderStation Intel: Dead Rooms', 'Most rooms are stripped bare. Whoever left in a hurry took what mattered and locked the lifts behind them.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'UnderStation Intel: Dead Rooms');
INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, @root, 3, 'UnderStation Intel: Still Powered', 'The corridors are dark, yet the elevators still have power. Something down there is keeping the lights alive for someone.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'UnderStation Intel: Still Powered');
INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, @root, 4, 'UnderStation Intel: Lower Floors', 'The deeper floors are not on any plan of the station. They were dug later, by hands that never signed the blueprints.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'UnderStation Intel: Lower Floors');

INSERT INTO galaxystorycat (active, Title, Descr, unlockQuest)
SELECT b'1', 'The UnderStation', '', 4 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'The UnderStation');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'The UnderStation' ORDER BY galaxystoryCat_ID LIMIT 1);
UPDATE galaxystorycat SET unlockQuest = 4 WHERE galaxystoryCat_ID = @cat;

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 6, 'The UnderStation', '', t.descr, 0
FROM (
  SELECT 1 AS ord, 'The <b>UnderStation</b> is a maze of service levels sealed under Battle Station Alpha. Nobody has mapped it in years.' AS descr
  UNION SELECT 2, 'Every floor is a <b>3x3 grid</b>. You walk the <b>middle corridor</b> and <b>scan</b> the rooms on each side. Use the <b>elevator</b> at the top to go deeper.'
  UNION SELECT 3, 'Floor 0 is quiet: <b>no enemies</b>. Take your time and learn how it works.'
) t
WHERE NOT EXISTS (SELECT 1 FROM galaxystory g WHERE g.galaxystoryCat_ID = @cat AND g.Descr = t.descr)
ORDER BY t.ord;
SET @last := (SELECT galaxystory_ID FROM galaxystory WHERE galaxystoryCat_ID = @cat ORDER BY galaxystory_ID DESC LIMIT 1);

INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @last, 1, 'Go down to Floor 0', '', 6 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @last);
