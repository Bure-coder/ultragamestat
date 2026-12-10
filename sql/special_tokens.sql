-- Special tokens: Request (ranking category "Request") and BattleCard (BattleCard battles, refills over time).
-- The ids must match TOKEN_REQUEST / TOKEN_BATTLECARD in module/header.php. If 8 or 9 is already used in your
-- galaxytokentype table, pick free ids here and change the two defines.
INSERT INTO `galaxytokentype` (`galaxytokentype_ID`, `active`, `Name`)
SELECT 8, b'0000000001', 'Request' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxytokentype` WHERE `galaxytokentype_ID` = 8);
INSERT INTO `galaxytokentype` (`galaxytokentype_ID`, `active`, `Name`)
SELECT 9, b'0000000001', 'BattleCard' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxytokentype` WHERE `galaxytokentype_ID` = 9);

-- BattleCard tokens refill by themselves (1 every nbHour hours, like Arena tokens): this hidden loot box row is only the setting.
INSERT INTO `galaxylootbox` (`galaxylootboxCat_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `nbHour`, `lootAmount`, `minCredit`, `maxCredit`, `galaxytokentype_ID`, `hidden`)
SELECT 4, b'1', 'BattleCard Tokens', '', 1, 6, 1, 0, 0, 9, 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxylootbox` WHERE `galaxytokentype_ID` = 9);

-- Request tokens come from a loot box in the drawer, like the other ranking tokens (change nbHour / lootAmount as you like).
INSERT INTO `galaxylootbox` (`galaxylootboxCat_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `nbHour`, `lootAmount`, `minCredit`, `maxCredit`, `galaxytokentype_ID`, `hidden`)
SELECT 4, b'1', 'Request Tokens (+3)', '', 1, 6, 3, 0, 0, 8, 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxylootbox` WHERE `galaxytokentype_ID` = 8);
