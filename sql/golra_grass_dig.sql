-- Golra Digging: Grass can be dug (5 digs, like Dirt). Golra Scouting only scans: its spaces have no digs.
-- Safe to run again: the grass is only filled while no grass space of the map has digs left.
UPDATE `galaxymap` SET `digsLeft` = 5
 WHERE `galaxyworld_ID` = 1 AND `blockMaterial_ID` = 1 AND `galaxyStruct_ID` = 0 AND `digsLeft` = 0
   AND NOT EXISTS (SELECT 1 FROM (SELECT 1 FROM `galaxymap` WHERE `galaxyworld_ID` = 1 AND `blockMaterial_ID` = 1 AND `digsLeft` > 0 LIMIT 1) AS g);
UPDATE `galaxymap` SET `digsLeft` = 0 WHERE `galaxyworld_ID` = 2 AND `digsLeft` > 0;
