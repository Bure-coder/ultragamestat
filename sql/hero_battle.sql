-- Hero Battle: one row per battle, the teams' stats are saved as JSON so replays never change
CREATE TABLE IF NOT EXISTS `gherobattle` (
  `gherobattle_ID` int(11) NOT NULL AUTO_INCREMENT,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `battleStatus` int(11) NOT NULL DEFAULT 1,      -- 1 choose team, 2 ready to fight, 3 done
  `challenger_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL DEFAULT 0,  -- opponent, 0 = Station Defenders (NPC)
  `myTeam` text NULL,
  `oppTeam` text NULL,
  `result` int(11) NOT NULL DEFAULT 0,            -- 1 won, 2 lost, 3 draw (challenger's side)
  `rewards` text NULL,                            -- XP given to each hero (result screen)
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gherobattle_ID`),
  KEY `idx_challenger_status` (`challenger_ID`, `battleStatus`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Arena tokens now refill automatically (1 token every nbHour hours): the Arena token loot box (id 7)
-- is kept as the setting and hidden from the drawer.
UPDATE `galaxylootbox` SET `hidden` = 1, `nbHour` = 6, `lootAmount` = 1 WHERE `galaxylootbox_ID` = 7 AND `hidden` = 0;   -- only the first time (keeps later edits of the setting)
