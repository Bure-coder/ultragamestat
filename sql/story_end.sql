-- Story chapter "The End of Act 1" (opens after "The UnderStation"): the player says it is getting late, the night passes (the clock jumps to 08:00
-- the next morning, STORY_END_TITLE in module/functions.php) and the story content of this version ends: the player is free to explore the plaza,
-- play the Activities and take Jobs. Safe to run more than once.
INSERT INTO galaxystorycat (active, Title, Descr, unlockQuest)
SELECT b'1', 'The End of Act 1', '', 5 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'The End of Act 1');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'The End of Act 1' ORDER BY galaxystoryCat_ID LIMIT 1);
UPDATE galaxystorycat SET unlockQuest = 5 WHERE galaxystoryCat_ID = @cat;

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 7, 'The End of Act 1', '', t.descr, 0
FROM (
  SELECT 1 AS ord, 'The lights of the station are dimming one deck at a time. You have been on your feet since you arrived, and it shows.' AS descr
  UNION SELECT 2, '&ldquo;It is getting late,&rdquo; you tell yourself. &ldquo;Whatever is down there will still be there in the morning.&rdquo;'
  UNION SELECT 3, 'You find a bunk, drop your gear and sleep. The station hums around you until the <b>morning lights</b> come on at <b>08:00</b>.'
  UNION SELECT 4, '<b>End of Act 1.</b> That is all the story for this version. The rest of the station is yours: walk the <b>Main Plaza</b>, play the <b>Activities</b> and look at the <b>Jobs</b> on the bounty board.'
) t
WHERE NOT EXISTS (SELECT 1 FROM galaxystory g WHERE g.galaxystoryCat_ID = @cat AND g.Descr = t.descr)
ORDER BY t.ord;
