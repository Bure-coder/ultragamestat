-- Golra Scouting: a second map job. World 2 is NOT written in advance: only the 3x3 start around the base exists, every scan next to an
-- uncovered space creates a new random space (material like its neighbours or a weighted random one, see module/mining.php). The map is
-- shared by all players. Safe to run more than once.
INSERT INTO `galaxyjob` (`galaxyworld_ID`, `Parent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `descr`, `bonus`)
SELECT 2, 1, b'1', 'Golra Scouting', 'GS', 1, 'MinePeon needs scouts in the unmapped part of Golra: every space you scan is new ground, and nobody knows what is under it.', ''
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxyjob` WHERE `Name` = 'Golra Scouting');

-- the base (same Battle Station as the digging map) and the 3x3 around it, all scanned
INSERT INTO `galaxymap` (`galaxyworld_ID`, `Active`, `PosX`, `PosY`, `tierLevel`, `galaxyStruct_ID`, `galaxyLoot_ID`, `SpiritManager_ID`, `blockMaterial_ID`, `digsLeft`, `scanned`)
SELECT 2, b'1', t.x, t.y, 1, t.s, 0, 0, t.m, t.d, 1 FROM (
SELECT -1 AS x, 1 AS y, 1 AS m, 0 AS d, 0 AS s
UNION ALL SELECT 0, 1, 2, 5, 0
UNION ALL SELECT 1, 1, 3, 5, 0
UNION ALL SELECT -1, 0, 3, 5, 0
UNION ALL SELECT 0, 0, 0, 0, 1
UNION ALL SELECT 1, 0, 2, 5, 0
UNION ALL SELECT -1, -1, 2, 5, 0
UNION ALL SELECT 0, -1, 1, 0, 0
UNION ALL SELECT 1, -1, 3, 5, 0
) t
WHERE NOT EXISTS (SELECT 1 FROM `galaxymap` g WHERE g.`galaxyworld_ID` = 2 AND g.`PosX` = t.x AND g.`PosY` = t.y);
