-- Codex lore tiers: a higher tier text can be attached to the first entry of the same subject.
-- The tier 2 entry is no longer a tile of its own: it is shown under the tier 1 text in the same window
-- and unlocks with its own intel shards (tier 2 = 2 shards, tier 3 = 4 ...).
ALTER TABLE `galaxylore` ADD COLUMN IF NOT EXISTS `parentLore_ID` int(10) NOT NULL DEFAULT 0 AFTER `galaxylorecat_ID`;

-- From the current data: "Malikwa's location" (7, tier 2) goes under "Malikwa" (6, tier 1)
UPDATE `galaxylore` SET `parentLore_ID` = 6 WHERE `galaxylore_ID` = 7 AND `parentLore_ID` = 0;
