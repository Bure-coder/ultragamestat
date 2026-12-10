-- Summon types: each one has its own token type and cost per summon (admin tools > Loot, tokens & summons > Summon types).
-- The drawer shows one Summon row per active type. Without this table the game keeps the old single summon (token type 5, cost 1).
CREATE TABLE IF NOT EXISTS `galaxysummontype` (
  `galaxySummonType_ID` int(11) NOT NULL AUTO_INCREMENT,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `lstOrder` int(11) NOT NULL DEFAULT 999,
  `Name` varchar(255) NOT NULL,
  `galaxytokentype_ID` int(11) NOT NULL DEFAULT 5,
  `tokenCost` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`galaxySummonType_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `galaxysummontype` (`galaxySummonType_ID`, `active`, `lstOrder`, `Name`, `galaxytokentype_ID`, `tokenCost`)
SELECT 1, 1, 1, 'Battle Cards', 5, 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxysummontype` WHERE `galaxySummonType_ID` = 1);
