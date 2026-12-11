-- Survey, BattleSpirit, C-Token and Request tokens now refill by themselves (1 token every nbHour hours, up to 10),
-- like Arena and BattleCard tokens. Their loot box rows stay as the setting only: hidden from the drawer, 1 token per tick.
-- Same pace as before (+3 / 6h, +5 / 5h): Survey 2h, BattleSpirit 1h, C-Token 2h, Request 2h. Change nbHour to taste.
UPDATE `galaxylootbox` SET `hidden` = 1, `lootAmount` = 1, `nbHour` = 2, `Name` = 'Survey Tokens' WHERE `galaxytokentype_ID` = 3;
UPDATE `galaxylootbox` SET `hidden` = 1, `lootAmount` = 1, `nbHour` = 1, `Name` = 'BattleSpirit Tokens' WHERE `galaxytokentype_ID` = 6;
UPDATE `galaxylootbox` SET `hidden` = 1, `lootAmount` = 1, `nbHour` = 2, `Name` = 'C-Token' WHERE `galaxytokentype_ID` = 7;
UPDATE `galaxylootbox` SET `hidden` = 1, `lootAmount` = 1, `nbHour` = 2, `Name` = 'Request Tokens' WHERE `galaxytokentype_ID` = 8;
