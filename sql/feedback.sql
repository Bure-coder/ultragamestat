-- Player feedback from the footer (module/feedback.php): one message per player and game version (a new major version allows a new one). Safe to run twice.
CREATE TABLE IF NOT EXISTS `gfeedback` (
  `gfeedback_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `version` varchar(30) NOT NULL,
  `text` varchar(500) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gfeedback_ID`),
  UNIQUE KEY `uq_feedback_player_version` (`spiritmanager_ID`, `version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
