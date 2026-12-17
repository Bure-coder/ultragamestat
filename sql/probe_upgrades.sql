-- Probe upgrades: a Probe skill (XP = scanned spaces, levels like the player level, 1 upgrade point per level from level 2),
-- the progress of every direction and the bought upgrades. Safe to run more than once.
INSERT INTO `galaxyskill` (`galaxyskillParent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`)
SELECT 1, b'1', 'Probe', '', 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxyskill` WHERE `Name` = 'Probe');

-- spaces scanned and launches per direction (1 left, 2 up, 3 right, 4 up-left, 5 up-right)
CREATE TABLE IF NOT EXISTS `gprobeprogress` (
  `spiritmanager_ID` int(11) NOT NULL,
  `direction` tinyint(4) NOT NULL,
  `launches` int(11) NOT NULL DEFAULT 0,
  `scanned` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`spiritmanager_ID`, `direction`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- bought upgrades: recharge, range, master1 .. master5 (one master per direction)
CREATE TABLE IF NOT EXISTS `gprobeupgrade` (
  `spiritmanager_ID` int(11) NOT NULL,
  `upgrade` varchar(16) NOT NULL,
  `level` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`spiritmanager_ID`, `upgrade`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
