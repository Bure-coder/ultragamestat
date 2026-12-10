-- Places on the zoom layers of the map 0 (module/mapExplore.php), stored in galaxystruct. The new columns:
--   layer   = the zoom view the row is drawn on: 'sys' planetary view (grid relative to the home station, 1 space = a planetary system),
--             'star' star system view (same centre), 'sub' sub-sector view (same grid sizes, 1 space = about a solar system),
--             'gal' galaxy picture (PosX / PosY = % of the picture, y going down).
--             '' (the default, the existing stations) = not drawn from this table: they are shown through the galaxymap spaces of the planetary view.
--   size    = number of spaces covered (odd number), home = the player's home place, charted 0 = shown as uncharted space (?).
-- galaxystructType_ID: 1 station, 2 star, 3 planet, 4 star system. A layer without any row is skipped when zooming.
-- The coordinates below are PLACEHOLDERS to adjust.
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `layer` varchar(8) NOT NULL DEFAULT '';
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `size` tinyint(4) NOT NULL DEFAULT 1;
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `home` tinyint(1) NOT NULL DEFAULT 0;
ALTER TABLE `galaxystruct` ADD COLUMN IF NOT EXISTS `charted` tinyint(1) NOT NULL DEFAULT 1;

-- Placeholder rows (inserted only once):
INSERT INTO `galaxystruct` (`galaxystructType_ID`, `galaxySector_ID`, `Active`, `structName`, `structAbrv`, `PosX`, `PosY`, `layer`, `size`, `home`)
SELECT * FROM (
SELECT 1 AS t, 1 AS sec, 1 AS act, 'Omega Station' AS nm, 'OM' AS ab, 0 AS px, 16 AS py, 'star' AS lay, 1 AS sz, 1 AS hm
UNION ALL SELECT 1, 1, 1, 'Old Junkyard',  'JY', -2, 15, 'star', 1, 0
UNION ALL SELECT 2, 1, 1, 'Epheria',       '',    0, 0, 'star', 1, 0
UNION ALL SELECT 3, 1, 1, 'Epheria I',     'I',  -4, -1, 'star', 1, 0
UNION ALL SELECT 3, 1, 1, 'Epheria II',    'II',  4, -4, 'star', 1, 0
UNION ALL SELECT 3, 1, 1, 'Epheria III',   'III',-1, -6, 'star', 1, 0
UNION ALL SELECT 4, 1, 1, 'Epheria system (Omega Station)', 'EP', 0, 8, 'sub', 1, 1
UNION ALL SELECT 1, 1, 1, 'Omega Station (Q3 OR 2-2)', 'OM', 17, 74, 'gal', 1, 1
) AS new_places
WHERE NOT EXISTS (SELECT 1 FROM `galaxystruct` WHERE `layer` <> '');   -- only when no layered place exists yet (safe to run twice)

-- The star and the planets belong to the star system view, not to the planetary view: remove the first placeholders of the planetary layer
-- (only the rows named Epheria... of the star / planet kind; run once, safe to repeat)
DELETE FROM `galaxystruct` WHERE `layer` = 'sys' AND `galaxystructType_ID` IN (2, 3) AND `structName` LIKE 'Epheria%';

-- The stations orbit the star at the edge of the system, much further out than the outermost planet (about 6 spaces): move the first placeholders
UPDATE `galaxystruct` SET `PosX` = 0, `PosY` = 16 WHERE `layer` = 'star' AND `structName` = 'Omega Station' AND `PosY` = 8;
UPDATE `galaxystruct` SET `PosX` = -2, `PosY` = 15 WHERE `layer` = 'star' AND `structName` = 'Old Junkyard' AND `PosY` = 7;
