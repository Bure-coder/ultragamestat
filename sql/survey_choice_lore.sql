-- A ranking choice can point to the galaxylore entry it is about (0 = none).
-- Used by the admin survey overview; rewards will use it later to know which lore subject to give shards for.
-- Safe to run twice (after codex_lore_tiers.sql).
ALTER TABLE `surveychoice` ADD COLUMN IF NOT EXISTS `galaxylore_ID` int(10) NOT NULL DEFAULT 0 AFTER `galaxycard_ID`;
