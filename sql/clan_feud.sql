-- Clan Feud: one row per played round (score gained or miss), plus a "Movie / TV" ranking category.
-- Safe to run twice. The surveycat id 12 must match feudCategories() in module/functions.php (change both if 12 is taken).
CREATE TABLE IF NOT EXISTS `gfeudround` (
  `gfeudround_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `roundNo` int(11) NOT NULL DEFAULT 1,
  `surveyCat_ID` int(11) NOT NULL DEFAULT 0,
  `survey_ID` int(11) NOT NULL,
  `surveyanswer_ID` int(11) NOT NULL DEFAULT 0,
  `textAnswer` varchar(255) NOT NULL DEFAULT '',
  `nbPoint` int(11) NOT NULL DEFAULT 0,
  `isMiss` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gfeudround_ID`),
  KEY `manager_step` (`spiritmanager_ID`,`galaxyactivitystep_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `surveycat` (`surveyCat_ID`, `active`, `tierLevel`, `Title`)
SELECT 12, 1, 1, 'Movie / TV Ranking' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveycat` WHERE `surveyCat_ID` = 12);
