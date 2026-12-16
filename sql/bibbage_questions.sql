-- Bibbage: players of a guild lobby can add their own question and true answer. At the start of the game these become extra rounds
-- before the final round, which always comes from the game's own questions (survey.trueAnswer). Safe to run more than once.
ALTER TABLE `gplayergameround` ADD COLUMN IF NOT EXISTS `question` varchar(200) DEFAULT NULL COMMENT 'player question (survey_ID 0)';
ALTER TABLE `gplayergameround` ADD COLUMN IF NOT EXISTS `trueAnswer` varchar(80) DEFAULT NULL;
ALTER TABLE `gplayergameround` ADD COLUMN IF NOT EXISTS `author_ID` int(11) NOT NULL DEFAULT 0 COMMENT 'the player who wrote the question, 0 = the game';
CREATE TABLE IF NOT EXISTS `gplayerquestion` (
  `gplayerquestion_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `question` varchar(200) NOT NULL,
  `trueAnswer` varchar(80) NOT NULL,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gplayerquestion_ID`),
  UNIQUE KEY `uq_game_manager` (`gplayergame_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
