-- Only if sql/hero_battle.sql was run before the XP rewards existed: adds the column the result screen reads
ALTER TABLE `gherobattle` ADD COLUMN IF NOT EXISTS `rewards` text NULL AFTER `result`;
