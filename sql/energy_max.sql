-- Max energy of a player (module/functions.php: energyMax()). Players start with 50; it can be raised later (upgrades, level).
-- Existing players above the new max are brought down to it.
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `maxEnergy` int(11) NOT NULL DEFAULT 50;
UPDATE `spiritmanager` SET `nbEnergy` = LEAST(`nbEnergy`, `maxEnergy`);
ALTER TABLE `spiritmanager` MODIFY `nbEnergy` int(10) NOT NULL DEFAULT 50;
