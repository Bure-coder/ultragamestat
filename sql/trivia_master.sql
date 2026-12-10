-- Trivia Master (activity 17): a run climbs a ladder of TRIVIA_STEPS steps, one question per step, TRIVIA_LIVES lives.
-- Questions are surveys of the step's survey category with survey.trueAnswer filled in (same as Bibbage); the wrong options
-- are the survey's surveychoice titles. survey.tierLevel is the step the question belongs to (1-5).
-- Safe to run twice. See module/trivia.php.
CREATE TABLE IF NOT EXISTS `gtriviarun` (
  `gtriviarun_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 playing, 2 won (all steps), 3 out of lives',
  `step` int(11) NOT NULL DEFAULT 1 COMMENT 'step being played',
  `lives` int(11) NOT NULL DEFAULT 3,
  `score` int(11) NOT NULL DEFAULT 0 COMMENT 'questions answered right',
  `currentSurvey_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateEdit` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gtriviarun_ID`),
  KEY `idx_manager_step` (`spiritmanager_ID`, `galaxyactivitystep_ID`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `gtriviaround` (
  `gtriviaround_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gtriviarun_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `step` int(11) NOT NULL DEFAULT 1,
  `survey_ID` int(11) NOT NULL,
  `textAnswer` varchar(255) NOT NULL DEFAULT '',
  `isCorrect` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gtriviaround_ID`),
  KEY `idx_run` (`gtriviarun_ID`),
  KEY `idx_manager_survey` (`spiritmanager_ID`, `survey_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Rewards of a finished run (credits and player XP), kept for the result window and the stats.
-- Already ran the first version of this file? This adds the columns:
ALTER TABLE `gtriviarun` ADD COLUMN IF NOT EXISTS `rewardCredits` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `gtriviarun` ADD COLUMN IF NOT EXISTS `rewardXp` int(11) NOT NULL DEFAULT 0;
