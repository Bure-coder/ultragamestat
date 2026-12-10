-- The raid log (guildactivity) is the guild's own log, not a story activity: rows get a kind (1 bomb, 2 fight)
-- and no longer use galaxyactivity ids (16 and 17 clashed with Guild Raid / Trivia Master in galaxyactivity).
-- Safe to run twice. Run before sql/raid_fights.sql (which now reads kind).
ALTER TABLE `guildactivity` ADD COLUMN IF NOT EXISTS `kind` tinyint(4) NOT NULL DEFAULT 0 AFTER `galaxyactivity_ID`;
UPDATE `guildactivity` SET `kind` = 1 WHERE `galaxyactivity_ID` = 16;
UPDATE `guildactivity` SET `kind` = 2 WHERE `galaxyactivity_ID` = 17;
UPDATE `guildactivity` SET `galaxyactivity_ID` = 0 WHERE `kind` > 0;
