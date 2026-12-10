-- Admin skill: trained when an admin approves a player request (Admin > Request processing). Safe to run twice.
INSERT INTO `galaxyskill` (`galaxyskill_ID`, `galaxyskillParent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`)
SELECT 15, 0, b'1', 'Admin', '', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxyskill` WHERE `galaxyskill_ID` = 15);
