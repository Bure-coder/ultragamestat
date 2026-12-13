-- Notices can open a page when tapped (e.g. a Bibbage game invite opens its lobby). Safe to run twice.
ALTER TABLE `playernotice` ADD COLUMN IF NOT EXISTS `link` varchar(120) NOT NULL DEFAULT '' COMMENT 'page opened when the player taps the notice';
