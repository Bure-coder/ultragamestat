-- Codex lore stats (Admin > Lore): how many times each lore entry was researched (1 energy each). Counting starts when this is run.
-- Shards found and players are counted from glorejctmanager. Safe to run more than once.
ALTER TABLE `galaxylore` ADD COLUMN IF NOT EXISTS `nbResearched` int(10) NOT NULL DEFAULT 0;
