-- Battle Spirits bets: a player bets 25, 50 or 100 credits on a fighter (a ranking choice of the Battle Spirits category) to win its next fight.
-- status: 0 = open, 1 = won, 2 = lost, 3 = refunded. The payout comes with the fight results (later): for now a bet only spends the credits and is shown in the Bet column.
CREATE TABLE IF NOT EXISTS `gsurveybet` (
  `gSurveyBet_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `surveychoice_ID` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `payout` int(11) NOT NULL DEFAULT 0,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gSurveyBet_ID`),
  KEY `bet_manager` (`spiritmanager_ID`, `status`),
  KEY `bet_choice` (`surveychoice_ID`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
