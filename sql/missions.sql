-- Mission rewards: one row per claimed mission (module/missions.php). The unique key lets a mission be claimed once.
-- Mission XP = SUM(xp) of the player's rows, the mission level comes from it.
CREATE TABLE IF NOT EXISTS `playermission` (
  `playermission_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `missionKey` varchar(30) NOT NULL,
  `xp` int(11) NOT NULL DEFAULT 0,
  `credits` int(11) NOT NULL DEFAULT 0,
  `DateClaimed` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`playermission_ID`),
  UNIQUE KEY `uq_mission_manager` (`spiritmanager_ID`, `missionKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
