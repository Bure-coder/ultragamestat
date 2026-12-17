-- Golra digging: a real starting area. The map of world 1 is a 7x7 grid with the base in the middle: the 3x3 around the base is clear from the
-- start, the rest is fog (surface only) until players scan next to it. Spaces that already exist are kept. Safe to run more than once.
INSERT INTO `galaxymap` (`galaxyworld_ID`, `Active`, `PosX`, `PosY`, `tierLevel`, `galaxyStruct_ID`, `galaxyLoot_ID`, `SpiritManager_ID`, `blockMaterial_ID`, `digsLeft`, `scanned`)
SELECT 1, b'1', t.x, t.y, 1, 0, 0, 0, t.m, t.d, 0 FROM (
SELECT -3 AS x, 3 AS y, 6 AS m, 0 AS d
UNION ALL SELECT -2, 3, 6, 0
UNION ALL SELECT -1, 3, 1, 0
UNION ALL SELECT 0, 3, 1, 0
UNION ALL SELECT 1, 3, 1, 0
UNION ALL SELECT 2, 3, 5, 0
UNION ALL SELECT 3, 3, 5, 0
UNION ALL SELECT -3, 2, 6, 0
UNION ALL SELECT -2, 2, 1, 0
UNION ALL SELECT -1, 2, 2, 5
UNION ALL SELECT 0, 2, 2, 5
UNION ALL SELECT 1, 2, 3, 5
UNION ALL SELECT 2, 2, 1, 0
UNION ALL SELECT 3, 2, 5, 0
UNION ALL SELECT -3, 1, 1, 0
UNION ALL SELECT -2, 1, 2, 5
UNION ALL SELECT -1, 1, 2, 5
UNION ALL SELECT 0, 1, 3, 5
UNION ALL SELECT 1, 1, 3, 5
UNION ALL SELECT 2, 1, 2, 5
UNION ALL SELECT 3, 1, 1, 0
UNION ALL SELECT -3, 0, 1, 0
UNION ALL SELECT -2, 0, 2, 5
UNION ALL SELECT -1, 0, 3, 5
UNION ALL SELECT 2, 0, 2, 5
UNION ALL SELECT 3, 0, 3, 5
UNION ALL SELECT -3, -1, 1, 0
UNION ALL SELECT -2, -1, 2, 5
UNION ALL SELECT -1, -1, 2, 5
UNION ALL SELECT 1, -1, 3, 5
UNION ALL SELECT 2, -1, 3, 5
UNION ALL SELECT 3, -1, 1, 0
UNION ALL SELECT -3, -2, 6, 0
UNION ALL SELECT -2, -2, 2, 5
UNION ALL SELECT -1, -2, 3, 5
UNION ALL SELECT 0, -2, 3, 5
UNION ALL SELECT 1, -2, 2, 5
UNION ALL SELECT 2, -2, 2, 5
UNION ALL SELECT 3, -2, 4, 0
UNION ALL SELECT -3, -3, 6, 0
UNION ALL SELECT -2, -3, 6, 0
UNION ALL SELECT -1, -3, 1, 0
UNION ALL SELECT 0, -3, 4, 0
UNION ALL SELECT 1, -3, 4, 0
UNION ALL SELECT 2, -3, 1, 0
UNION ALL SELECT 3, -3, 1, 0
) t
WHERE EXISTS (SELECT 1 FROM `galaxymap` b WHERE b.`galaxyworld_ID` = 1 AND b.`PosX` = 0 AND b.`PosY` = 0 AND b.`galaxyStruct_ID` > 0)
  AND NOT EXISTS (SELECT 1 FROM `galaxymap` g WHERE g.`galaxyworld_ID` = 1 AND g.`PosX` = t.x AND g.`PosY` = t.y);
UPDATE `galaxymap` SET `scanned` = 1 WHERE `galaxyworld_ID` = 1 AND `PosX` BETWEEN -1 AND 1 AND `PosY` BETWEEN -1 AND 1 AND `scanned` = 0;
-- spaces outside the 3x3 that were uncovered by the start area of an earlier version (nobody scanned them) go back under the fog
UPDATE `galaxymap` SET `scanned` = 0 WHERE `galaxyworld_ID` = 1 AND `SpiritManager_ID` = 0 AND `galaxyStruct_ID` = 0 AND (`PosX` NOT BETWEEN -1 AND 1 OR `PosY` NOT BETWEEN -1 AND 1);
