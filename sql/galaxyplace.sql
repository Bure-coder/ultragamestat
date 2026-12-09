-- Places shown on the zoom layers of the map 0 (module/mapExplore.php). Each place says on which layer (zoom view) it appears:
--   sys  = planetary view   (grid relative to the home station, 1 space = a planetary system)
--   star = star system view (grid relative to the home station)
--   sub  = sub-sector view  (grid of about 50x50 spaces, 0,0 in the middle)
--   gal  = galaxy picture   (PosX / PosY = % of the picture, y going down)
-- size = number of spaces covered (odd number), home = the player's home place, charted 0 = shown as uncharted space (?).
-- A layer without any place is skipped when zooming. The coordinates below are PLACEHOLDERS to adjust.
CREATE TABLE IF NOT EXISTS `galaxyplace` (
  `place_ID` int(11) NOT NULL AUTO_INCREMENT,
  `layer` varchar(8) NOT NULL,
  `kind` varchar(12) NOT NULL DEFAULT 'station',
  `name` varchar(80) NOT NULL,
  `abrv` varchar(10) NOT NULL DEFAULT '',
  `PosX` int(11) NOT NULL DEFAULT 0,
  `PosY` int(11) NOT NULL DEFAULT 0,
  `size` tinyint(4) NOT NULL DEFAULT 1,
  `home` tinyint(1) NOT NULL DEFAULT 0,
  `charted` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`place_ID`),
  KEY `layer` (`layer`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Epheria system, seen from the planetary view: the star and planets lie south of the Omega Station (reached after 1 zoom step + scroll)
INSERT INTO `galaxyplace` (`layer`, `kind`, `name`, `abrv`, `PosX`, `PosY`, `size`) VALUES
('sys', 'star',   'Epheria',     '',    0, -17, 3),
('sys', 'planet', 'Epheria I',   'I',  -10, -14, 1),
('sys', 'planet', 'Epheria II',  'II',   9, -20, 1),
('sys', 'planet', 'Epheria III', 'III', -3, -25, 1),
-- star system view
('star', 'station', 'Omega Station', 'OM', 0, 0, 1),
('star', 'station', 'Old Junkyard',  'JY', -1, -1, 1),
('star', 'star',    'Epheria',       '',    0, -3, 1),
('star', 'planet',  'Epheria I',     'I',  -2, -3, 1),
('star', 'planet',  'Epheria II',    'II',  2, -4, 1),
('star', 'planet',  'Epheria III',   'III', -1, -5, 1),
-- sub-sector view: Q3 Outer Rim 2-2, Omega Station near the top middle
('sub', 'system', 'Epheria system (Omega Station)', 'EP', 0, 20, 1),
-- galaxy picture: Omega Station, Q3, outer rim
('gal', 'station', 'Omega Station (Q3 OR 2-2)', 'OM', 17, 74, 1);
