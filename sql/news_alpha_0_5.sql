-- Changelog of Alpha 0.5 for the footer "What's new" window (galaxynews, newest first). Edit the text as you like.
-- Safe to run again: the entry is created once, and running the file again replaces its text with the one below.
SET @news_descr = '<h3>New Stuff</h3>
<ul>
  <li>Galaxy Map: click your drone to choose a direction and explore a new space each turn. Mine rocks you find for credits and Mining experience (a rock can be mined again after 24 hours), and look for intel and the spatial anomaly. The further from the station, the better the chances.</li>
  <li>Galaxy Map zoom: zoom out from the planetary view to the star system and the sub-sector, and up to a picture of the whole galaxy.</li>
  <li>Golra Digging job (Story > Jobs): scan the Golra map for 5 energy, dig dirt and rock for 10 energy, find iron ore in the stone and sell what you collect for credits.</li>
  <li>Bibbage: write bluffs for a real answer and find the truth. Play with your guild in the Guild lobby, or answer the public question of the week. Earn credits and XP, with results and your history.</li>
  <li>Probe Launcher: launch a basic, sponsored or lucky probe to scan space for space rocks and intel.</li>
  <li>UnderStation: a turn-based dungeon crawler with its own tokens.</li>
  <li>Codex: research entries for 1 energy, tiered Deep Space Intel and trading for station intel.</li>
  <li>Rules page and a footer with the version and the latest news.</li>
</ul>
<h3>Changes</h3>
<ul>
  <li>Energy: you start with 50 maximum energy (shown next to your energy) and it recharges 1 point every 5 minutes.</li>
  <li>The Jobs panel in the Story page is open to every player who started the story.</li>
  <li>Clan Feud reworked, Rankings lists are more compact and show the survey category.</li>
  <li>Updated look of buttons, popups and the Stats menu.</li>
</ul>';

INSERT INTO `galaxynews` (`galaxynewsCat_ID`, `active`, `Title`, `Descr`)
SELECT 1, 1, 'Update Ver. Alpha 0.5', @news_descr FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxynews` WHERE `Title` = 'Update Ver. Alpha 0.5');

UPDATE `galaxynews` SET `Descr` = @news_descr WHERE `Title` = 'Update Ver. Alpha 0.5';
