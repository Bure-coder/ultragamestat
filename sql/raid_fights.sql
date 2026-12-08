-- Raid fights are counted in graidjctmanager.totalFights (column from sql/guild_raid.sql) each time a player fights a boss.
-- Fights played before this change are rebuilt from the raid log (only the fights that hurt the boss were logged, id 17).
UPDATE `graidjctmanager` m
   SET m.`totalFights` = (SELECT COUNT(*) FROM `guildactivity` ga
                          WHERE ga.`galaxyactivity_ID` = 17 AND ga.`spiritmanager_ID` = m.`spiritmanager_ID` AND ga.`activityItem_ID` = m.`galaxyraid_ID`)
 WHERE m.`totalFights` = 0;
