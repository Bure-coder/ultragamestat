-- Guild members invited to a Bibbage game: they are listed in the lobby (inactive) until they join. Safe to run twice.
CREATE TABLE IF NOT EXISTS `gplayerinvite` (
  `gplayerinvite_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `invitedBy_ID` int(11) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gplayerinvite_ID`),
  UNIQUE KEY `uq_game_invited` (`gplayergame_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
