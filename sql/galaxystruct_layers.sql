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

INSERT INTO `galaxystruct` (`galaxystructType_ID`, `galaxySector_ID`, `Active`, `structName`, `structAbrv`, `PosX`, `PosY`, `layer`, `size`, `home`) VALUES
-- Epheria system seen from the planetary view: the star and planets lie south of the Omega Station (reached after 1 zoom step + scroll)
(2, 1, 1, 'Epheria',     '',     0, -17, 'sys', 3, 0),
(3, 1, 1, 'Epheria I',   'I',  -10, -14, 'sys', 1, 0),
(3, 1, 1, 'Epheria II',  'II',   9, -20, 'sys', 1, 0),
(3, 1, 1, 'Epheria III', 'III', -3, -25, 'sys', 1, 0),
-- star system view (the stations near the top)
(1, 1, 1, 'Omega Station', 'OM',  0, 8, 'star', 1, 1),
(1, 1, 1, 'Old Junkyard',  'JY', -1, 7, 'star', 1, 0),
(2, 1, 1, 'Epheria',       '',    0, 0, 'star', 1, 0),
(3, 1, 1, 'Epheria I',     'I',  -4, -1, 'star', 1, 0),
(3, 1, 1, 'Epheria II',    'II',  4, -4, 'star', 1, 0),
(3, 1, 1, 'Epheria III',   'III',-1, -6, 'star', 1, 0),
-- sub-sector view: Q3 Outer Rim 2-2, Epheria (Omega Station) near the top middle
(4, 1, 1, 'Epheria system (Omega Station)', 'EP', 0, 8, 'sub', 1, 1),
-- galaxy picture: Omega Station, Q3, outer rim
(1, 1, 1, 'Omega Station (Q3 OR 2-2)', 'OM', 17, 74, 'gal', 1, 1);
