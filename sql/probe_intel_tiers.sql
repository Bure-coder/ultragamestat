-- Deep Space Intel: the Codex entry of the probe scans, with 3 more tier texts (tier 2 = 2 shards, tier 3 = 4, tier 4 = 8).
-- Probe shards fill the tiers in order. Run sql/codex_lore_tiers.sql first (galaxylore.parentLore_ID).
-- The texts can be edited in galaxylore afterwards.
INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, 1, 'Deep Space Intel', 'Scans of the void between the stars, gathered by probes. Every scan adds a little to what we know about deep space.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'Deep Space Intel');

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, (SELECT `galaxylore_ID` FROM `galaxylore` WHERE `Title` = 'Deep Space Intel' ORDER BY `galaxylore_ID` LIMIT 1), 2, 'Deep Space Intel: Drift Lanes',
       'Repeated scans show that the void is not empty: drifting rock fields gather along old trade lanes, and the densest ones sit closest to the stations of the Outer Rim.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'Deep Space Intel: Drift Lanes');

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, (SELECT `galaxylore_ID` FROM `galaxylore` WHERE `Title` = 'Deep Space Intel' ORDER BY `galaxylore_ID` LIMIT 1), 3, 'Deep Space Intel: Moved Rock',
       'Patterns in the probe data suggest some of the rocks were moved, not scattered. Something large passed through this stretch of space long ago, and the readings it left behind are still fading.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'Deep Space Intel: Moved Rock');

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, (SELECT `galaxylore_ID` FROM `galaxylore` WHERE `Title` = 'Deep Space Intel' ORDER BY `galaxylore_ID` LIMIT 1), 4, 'Deep Space Intel: The Pulse',
       'Cross-checked scans reveal a faint, regular pulse from beyond the edge of the charted galaxy, too steady to be natural. No one has claimed it yet.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'Deep Space Intel: The Pulse');
