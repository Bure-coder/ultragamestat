-- Codex: "World building" lore category + the Standard Space Calendar entry (explains the clock in the top bar).
-- Safe to run more than once.
INSERT INTO `galaxylorecat` (`Active`, `Title`)
  SELECT b'1', 'World building' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxylorecat` WHERE `Title` = 'World building');
SET @wb := (SELECT `galaxylorecat_ID` FROM `galaxylorecat` WHERE `Title` = 'World building' LIMIT 1);

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `Tier`, `Title`, `Descr`)
  SELECT b'1', @wb, 1, 'The Standard Space Calendar',
'Every station, ship and colony keeps the same time: the Standard Space Calendar.

A day lasts 25 hours. The clock starts at midnight, 00:00, and every month has exactly 30 days.

The Star Date under the clock has four numbers: millennium, year, month and day. 53-3-03-01 is the first day of the third month of year 3, in the 53rd millennium.'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'The Standard Space Calendar');
