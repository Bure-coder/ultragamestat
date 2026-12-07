-- Player energy refills 1 point every 5 minutes until full (regenEnergy() in module/functions.php).
-- energyUpdated is the start of the current 5 minute step.
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `energyUpdated` datetime NULL DEFAULT NULL;
