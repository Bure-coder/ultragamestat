-- Codex factions: a lore entry can belong to a faction (galaxyfaction_ID). When the player unlocks that entry with
-- intel shards (tier 1 = 1 shard, tier 2 = 2, tier 3 = 4 ...), the faction is unlocked in the Codex, its description
-- is the lore text, and a main faction's branches (sub-factions) appear after it.
ALTER TABLE `galaxylore` ADD COLUMN IF NOT EXISTS `galaxyfaction_ID` int(10) NOT NULL DEFAULT 0 AFTER `galaxylorecat_ID`;

-- Example: an intel entry for The Galactic Order (category 5 = Factions), tier 1
-- INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `galaxyfaction_ID`, `Tier`, `Title`, `Descr`)
-- VALUES (b'1', 5, 1, 1, 'The Galactic Order', 'Write the faction description here.');
