-- RECAP of the SQL changes of the latest work (ranking lists, Featured tab, Vids surveys, End of Act 1, Bibbage player questions, changelog).
-- Everything here is safe to run more than once. This file is only the RECAP of the newest work: it needs the earlier migrations (e.g. sql/story_plaza.sql, the
-- column galaxystorychoice.stationArea). A live database that has not run sql/updates_latest.sql yet must run THAT file instead (it contains all of this).
-- Admin "Send resources" and the sell popup / toasts need no SQL.
-- Order: 1 rank_lists, 2 vids_surveys, 3 story_end, 4 bibbage_questions, 5 changelog.

-- ======== 1. rank_lists.sql: Ranking lists, Data Broker and the survey.featured flag (Featured tab, double Ranking exp) ========
-- Ranking lists: a player builds a top 3 / 5 / 10 list of one ranking survey, locks the choices in order, then can submit it to the science
-- archives for review (the super admin gives it a score of 1 to 5) and share it with the guild (guild members vote Agree / Disagree).
-- Safe to run more than once.
ALTER TABLE `survey` ADD COLUMN IF NOT EXISTS `featured` tinyint(1) NOT NULL DEFAULT 0;   -- featured ranking: first Rankings tab, double Ranking exp for lists
UPDATE `survey` SET `featured` = 1 WHERE `Title` = 'Game of the Year 2026' AND `surveyType_ID` = 2;
CREATE TABLE IF NOT EXISTS `granklist` (
  `granklist_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `survey_ID` int(11) NOT NULL,
  `size` tinyint(4) NOT NULL,                       -- 3, 5 or 10
  `status` tinyint(4) NOT NULL DEFAULT 0,           -- 0 = being built (draft), 1 = complete
  `featured` tinyint(1) NOT NULL DEFAULT 0,         -- built on the featured survey (double experience)
  `cost` int(11) NOT NULL DEFAULT 0,                -- credits paid to start it
  `expGained` int(11) NOT NULL DEFAULT 0,           -- Ranking skill experience given when it was completed
  `reviewStatus` tinyint(4) NOT NULL DEFAULT 0,     -- 0 = not sent, 1 = waiting for science review, 2 = reviewed
  `score` tinyint(4) NOT NULL DEFAULT 0,            -- 1 to 5, given by the super admin
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateCompleted` datetime DEFAULT NULL,
  `DateSubmitted` datetime DEFAULT NULL,
  `DateShared` datetime DEFAULT NULL,
  `guild_ID` int(11) NOT NULL DEFAULT 0,            -- the guild it was shared with
  `DateSold` datetime DEFAULT NULL,                 -- a copy was sold to the Data Broker
  `soldFor` int(11) NOT NULL DEFAULT 0,             -- credits paid for it
  PRIMARY KEY (`granklist_ID`),
  KEY `spiritmanager_ID` (`spiritmanager_ID`),
  KEY `guild_ID` (`guild_ID`, `DateShared`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `granklistitem` (
  `granklistitem_ID` int(11) NOT NULL AUTO_INCREMENT,
  `granklist_ID` int(11) NOT NULL,
  `surveychoice_ID` int(11) NOT NULL DEFAULT 0,     -- 0 for a choice the player added with a Survey token
  `title` varchar(120) NOT NULL,
  `pos` int(11) NOT NULL,                           -- order in the list (locked choices come first)
  `locked` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`granklistitem_ID`),
  KEY `granklist_ID` (`granklist_ID`, `pos`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `granklistvote` (
  `granklist_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `vote` tinyint(4) NOT NULL,                       -- 1 = Agree, -1 = Disagree
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`granklist_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- lists made before the Data Broker (DateSold, soldFor)
ALTER TABLE `granklist` ADD COLUMN IF NOT EXISTS `DateSold` datetime DEFAULT NULL;
ALTER TABLE `granklist` ADD COLUMN IF NOT EXISTS `soldFor` int(11) NOT NULL DEFAULT 0;

-- The Data Broker: a choice of the Main Plaza scene (stationArea 7), it shows once the player met the Stats Master. No door and no character on the plaza.
INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT gs.galaxystory_ID, 1, 'Data Broker', 'A quiet trader who buys what the science archives have reviewed.', 7
FROM galaxystory gs INNER JOIN galaxystorycat gc ON gc.galaxystoryCat_ID = gs.galaxystoryCat_ID
WHERE gc.Title = 'Main Plaza' AND NOT EXISTS (SELECT 1 FROM galaxystorychoice c WHERE c.galaxystory_ID = gs.galaxystory_ID AND c.stationArea = 7)
ORDER BY gs.galaxystory_ID LIMIT 1;

-- ======== 2. vids_surveys.sql: 7 new Vids surveys (10 choices each) and more genres ========
-- Vids ranking category (surveyCat 12): more surveys, each with 10 choices (no videos). Safe to run more than once.
INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Sci-Fi Movie', 'Best Sci-Fi Movie', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Sci-Fi Movie' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Sci-Fi Movie' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'Blade Runner' AS title, 10 AS pts
 UNION ALL   SELECT 'The Matrix', 9
 UNION ALL   SELECT 'Alien', 8
 UNION ALL   SELECT 'Star Wars: A New Hope', 7
 UNION ALL   SELECT 'Interstellar', 6
 UNION ALL   SELECT 'Back to the Future', 5
 UNION ALL   SELECT 'Terminator 2', 4
 UNION ALL   SELECT 'Arrival', 3
 UNION ALL   SELECT '2001: A Space Odyssey', 2
 UNION ALL   SELECT 'Dune: Part Two', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best TV Series of All Time', 'Best TV Series of All Time', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best TV Series of All Time' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best TV Series of All Time' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'Breaking Bad' AS title, 10 AS pts
 UNION ALL   SELECT 'The Wire', 9
 UNION ALL   SELECT 'The Sopranos', 8
 UNION ALL   SELECT 'Game of Thrones', 7
 UNION ALL   SELECT 'Chernobyl', 6
 UNION ALL   SELECT 'Better Call Saul', 5
 UNION ALL   SELECT 'Stranger Things', 4
 UNION ALL   SELECT 'The Office', 3
 UNION ALL   SELECT 'Succession', 2
 UNION ALL   SELECT 'Dark', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Animated Series', 'Best Animated Series', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Animated Series' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Animated Series' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'Avatar: The Last Airbender' AS title, 10 AS pts
 UNION ALL   SELECT 'Arcane', 9
 UNION ALL   SELECT 'Rick and Morty', 8
 UNION ALL   SELECT 'The Simpsons', 7
 UNION ALL   SELECT 'BoJack Horseman', 6
 UNION ALL   SELECT 'Futurama', 5
 UNION ALL   SELECT 'South Park', 4
 UNION ALL   SELECT 'Gravity Falls', 3
 UNION ALL   SELECT 'Adventure Time', 2
 UNION ALL   SELECT 'Invincible', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Anime', 'Best Anime', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Anime' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Anime' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'Cowboy Bebop' AS title, 10 AS pts
 UNION ALL   SELECT 'Fullmetal Alchemist: Brotherhood', 9
 UNION ALL   SELECT 'Attack on Titan', 8
 UNION ALL   SELECT 'Death Note', 7
 UNION ALL   SELECT 'Neon Genesis Evangelion', 6
 UNION ALL   SELECT 'Steins;Gate', 5
 UNION ALL   SELECT 'One Piece', 4
 UNION ALL   SELECT 'Demon Slayer', 3
 UNION ALL   SELECT 'Vinland Saga', 2
 UNION ALL   SELECT 'Mob Psycho 100', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Movie Villain', 'Best Movie Villain', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Movie Villain' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Movie Villain' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'Darth Vader' AS title, 10 AS pts
 UNION ALL   SELECT 'The Joker (Heath Ledger)', 9
 UNION ALL   SELECT 'Hannibal Lecter', 8
 UNION ALL   SELECT 'Hans Gruber', 7
 UNION ALL   SELECT 'Anton Chigurh', 6
 UNION ALL   SELECT 'Agent Smith', 5
 UNION ALL   SELECT 'Thanos', 4
 UNION ALL   SELECT 'Roy Batty', 3
 UNION ALL   SELECT 'Sauron', 2
 UNION ALL   SELECT 'Gollum', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Horror Movie', 'Best Horror Movie', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Horror Movie' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Horror Movie' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'The Shining' AS title, 10 AS pts
 UNION ALL   SELECT 'Alien', 9
 UNION ALL   SELECT 'The Thing', 8
 UNION ALL   SELECT 'Get Out', 7
 UNION ALL   SELECT 'Hereditary', 6
 UNION ALL   SELECT 'The Exorcist', 5
 UNION ALL   SELECT 'Halloween', 4
 UNION ALL   SELECT 'Psycho', 3
 UNION ALL   SELECT 'A Nightmare on Elm Street', 2
 UNION ALL   SELECT 'Evil Dead II', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Movie Trilogy', 'Best Movie Trilogy', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Movie Trilogy' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Movie Trilogy' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'The Lord of the Rings' AS title, 10 AS pts
 UNION ALL   SELECT 'The Dark Knight', 9
 UNION ALL   SELECT 'Original Star Wars', 8
 UNION ALL   SELECT 'Back to the Future', 7
 UNION ALL   SELECT 'Toy Story', 6
 UNION ALL   SELECT 'The Dollars Trilogy', 5
 UNION ALL   SELECT 'Mad Max', 4
 UNION ALL   SELECT 'The Godfather', 3
 UNION ALL   SELECT 'Matrix', 2
 UNION ALL   SELECT 'How to Train Your Dragon', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

-- More choices for the Vids starter survey
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Favorite Movie / TV Genre' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, 5, 0 FROM (
  SELECT 'Comedy' AS title
 UNION ALL   SELECT 'Horror'
 UNION ALL   SELECT 'Action'
 UNION ALL   SELECT 'Animation'
 UNION ALL   SELECT 'Documentary'
 UNION ALL   SELECT 'Mystery'
) t
WHERE @v IS NOT NULL AND NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

-- ======== 3. story_end.sql: Story chapter "The End of Act 1" ========
-- Story chapter "The End of Act 1" (opens after "The UnderStation"): the player says it is getting late, the night passes (the clock jumps to 08:00
-- the next morning, STORY_END_TITLE in module/functions.php) and the story content of this version ends: the player is free to explore the plaza,
-- play the Activities and take Jobs. Safe to run more than once.
INSERT INTO galaxystorycat (active, Title, Descr, unlockQuest)
SELECT b'1', 'The End of Act 1', '', 5 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'The End of Act 1');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'The End of Act 1' ORDER BY galaxystoryCat_ID LIMIT 1);
UPDATE galaxystorycat SET unlockQuest = 5 WHERE galaxystoryCat_ID = @cat;

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 7, 'The End of Act 1', '', t.descr, 0
FROM (
  SELECT 1 AS ord, 'The lights of the station are dimming one deck at a time. You have been on your feet since you arrived, and it shows.' AS descr
  UNION SELECT 2, '&ldquo;It is getting late,&rdquo; you tell yourself. &ldquo;Whatever is down there will still be there in the morning.&rdquo;'
  UNION SELECT 3, 'You find a bunk, drop your gear and sleep. The station hums around you until the <b>morning lights</b> come on at <b>08:00</b>.'
  UNION SELECT 4, '<b>End of Act 1.</b> That is all the story for this version. The rest of the station is yours: walk the <b>Main Plaza</b>, play the <b>Activities</b> and look at the <b>Jobs</b> on the bounty board.'
) t
WHERE NOT EXISTS (SELECT 1 FROM galaxystory g WHERE g.galaxystoryCat_ID = @cat AND g.Descr = t.descr)
ORDER BY t.ord;

-- ======== 4. bibbage_questions.sql: Bibbage: player questions (replace the middle round) ========
-- Bibbage: players of a guild lobby can add their own question and true answer. At the start of the game these become extra rounds
-- before the final round, which always comes from the game's own questions (survey.trueAnswer). Safe to run more than once.
ALTER TABLE `gplayergameround` ADD COLUMN IF NOT EXISTS `question` varchar(200) DEFAULT NULL COMMENT 'player question (survey_ID 0)';
ALTER TABLE `gplayergameround` ADD COLUMN IF NOT EXISTS `trueAnswer` varchar(80) DEFAULT NULL;
ALTER TABLE `gplayergameround` ADD COLUMN IF NOT EXISTS `author_ID` int(11) NOT NULL DEFAULT 0 COMMENT 'the player who wrote the question, 0 = the game';
CREATE TABLE IF NOT EXISTS `gplayerquestion` (
  `gplayerquestion_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `question` varchar(200) NOT NULL,
  `trueAnswer` varchar(80) NOT NULL,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gplayerquestion_ID`),
  UNIQUE KEY `uq_game_manager` (`gplayergame_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ======== 5. Changelog of Alpha 0.5 (footer "What's new") ========
-- Changelog of Alpha 0.5 for the footer "What's new" window (galaxynews, newest first). Edit the text as you like.
-- Safe to run again: the entry is created once, and running the file again replaces its text with the one below.
SET @news_descr = '<h3>New Stuff</h3>
<ul>
  <li><b>Galaxy Map:</b> click your drone to choose a direction and explore a new space each turn. Mine rocks you find for <b>credits</b> and Mining experience (a rock can be mined again after 24 hours), and look for intel and the spatial anomaly. The further from the station, the better the chances.</li>
  <li><b>Galaxy Map zoom:</b> zoom out from the planetary view to the star system and the sub-sector, and up to a picture of the whole galaxy.</li>
  <li><b>Golra Digging job</b> (Story > Jobs): scan the Golra map for <b>5&nbsp;energy</b>, dig dirt and rock for <b>10&nbsp;energy</b>, find iron ore in the stone and sell what you collect for <b>credits</b>.</li>
  <li><b>Bibbage:</b> write bluffs for a real answer and find the truth. Play with your guild in the Guild lobby, or answer the public question of the week. Earn <b>credits</b> and <b>XP</b>, with results and your history.</li>
  <li><b>Probe Launcher:</b> launch a basic, sponsored or lucky probe to scan space for space rocks and intel.</li>
  <li><b>UnderStation:</b> a turn-based dungeon crawler with its own tokens.</li>
  <li><b>Codex:</b> research entries for <b>1&nbsp;energy</b>, tiered Deep Space Intel and trading for station intel.</li>
  <li><b>Rules page</b> and a footer with the version and the latest news.</li>
  <li><b>Stats Master (Main Plaza):</b> pick a specialty (Gaming, Vids or Music), learn the Rankings with short tutorials, then take the Survey Quest. Learn the other categories, Best of the Year, Requests and Battle Spirits from him.</li>
  <li><b>Survey Quest rewards:</b> Tier 1 pays <b>100&nbsp;credits</b>, <b>5&nbsp;tokens</b> and <b>1&nbsp;lore shard</b>; Tier 2 pays <b>200&nbsp;credits</b>, <b>8&nbsp;tokens</b> and <b>2&nbsp;lore shards</b>. Completing Tier 1 opens the other activities, the Guild, Hero Battle and Feedback.</li>
  <li><b>Rankings:</b> a Vids category, video buttons on some choices, and Battle Spirits bets (<b>25, 50&nbsp;or 100&nbsp;credits</b>) in the + menu of a Tier 2 choice. Bets are saved; payouts come later.</li>
  <li><b>Story chapters:</b> Standard Time, Station Registry, First Mission and The UnderStation, with a <b>Star Date clock</b> saved for each player and a short tutorial floor (<b>Floor 0</b>) in the UnderStation.</li>
  <li><b>Profile page:</b> your player info, character, tokens and skills in one place; Home keeps a short summary.</li>
  <li><b>Ranking lists:</b> build a <b>top 3, 5 or 10</b> from a ranking survey in your profile (<b>100, 200 or 300&nbsp;credits</b>), drag and lock your choices in order, and earn <b>Ranking</b> experience. Submit a list for review, share it with your guild once every <b>24&nbsp;hours</b> and vote <b>Agree</b> or <b>Disagree</b> on guild lists.</li>
  <li><b>Data Broker (Main Plaza):</b> sell a copy of a reviewed ranking list for <b>credits</b>; the better its score, the more it pays.</li>
  <li><b>Featured rankings:</b> a new <b>Featured</b> tab in Rankings lists the featured surveys, newest first. Ranking lists made on them give <b>double experience</b>.</li>
  <li><b>Character creator:</b> after your registration at the station, design your character: pick the <b>hair</b>, <b>face</b>, <b>body</b> and <b>main color</b>, then a <b>main and secondary attribute</b>.</li>
  <li><b>End of Act 1:</b> the story of this version now ends after the UnderStation. Your character calls it a night, the clock jumps to <b>08:00</b> and you are free to explore the Main Plaza, play the Activities and take Jobs.</li>
  <li><b>Feedback:</b> the button in the footer opens a popup to send us up to 500 characters; your message stays in the popup until the next major update.</li>
  <li><b>Guild:</b> start the Guild Raid when your guild has none, and invite guild members to a Bibbage game (the invite shows in your notices).</li>
</ul>
<h3>Changes</h3>
<ul>
  <li><b>Energy:</b> you start with <b>50&nbsp;maximum energy</b> (shown next to your energy) and it recharges <b>1&nbsp;point</b> every 5 minutes.</li>
  <li>The <b>Jobs panel</b> in the Story page is open to every player who started the story.</li>
  <li><b>Clan Feud</b> reworked, <b>Rankings</b> lists are more compact and show the survey category.</li>
  <li><b>Updated look</b> of buttons, popups and the Stats menu.</li>
  <li><b>Clan Feud</b> is now 5 rounds and pays <b>credits</b> and <b>XP</b> when the game ends.</li>
  <li><b>Hero Battle</b> and <b>UnderStation</b> need at least <b>3&nbsp;characters</b>, <b>Guild Raid</b> fights need at least <b>1&nbsp;character</b>.</li>
  <li>The <b>card picker</b> in battles shows portrait cards with life and power.</li>
  <li><b>Shorter tutorial popups</b>, and locked buttons explain how to unlock them.</li>
</ul>';

INSERT INTO `galaxynews` (`galaxynewsCat_ID`, `active`, `Title`, `Descr`)
SELECT 1, 1, 'Update Ver. Alpha 0.5', @news_descr FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxynews` WHERE `Title` = 'Update Ver. Alpha 0.5');

UPDATE `galaxynews` SET `Descr` = @news_descr WHERE `Title` = 'Update Ver. Alpha 0.5';

-- ============ lore_stats ============
-- Codex lore stats (Admin > Lore): how many times each lore entry was researched (1 energy each). Counting starts when this is run.
-- Shards found and players are counted from glorejctmanager. Safe to run more than once.
ALTER TABLE `galaxylore` ADD COLUMN IF NOT EXISTS `nbResearched` int(10) NOT NULL DEFAULT 0;

-- Which shared lists a member has looked at (the guild menu button and the list get a green dot until then)
CREATE TABLE IF NOT EXISTS `granklistseen` (
  `granklist_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `DateSeen` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`granklist_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============ surveys_2026 ============
-- Best of the Year surveys: TV 2026, Movies 2026, Most Anticipated Game 2027 (Rankings > Best of the Year). Choices are in the order listed. Safe to run more than once.
-- Best TV Series 2026
INSERT INTO `survey` (`surveyParent_ID`,`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`)
SELECT 0,1,5,2,1,'Best TV Series 2026','Best TV Series of the Year 2026','',0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best TV Series 2026' AND `surveyType_ID`=2);
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`)
SELECT s.`survey_ID`, c.`t`, 0, 0 FROM `survey` s JOIN (
  SELECT 'One Piece - Season 2' AS t
  UNION ALL SELECT 'Fallout - Season 2' AS t
  UNION ALL SELECT 'The Boys - Season 5' AS t
  UNION ALL SELECT 'House of The Dragon - Season 3' AS t
  UNION ALL SELECT 'VisionQuest' AS t
  UNION ALL SELECT 'A Knight of the Seven Kingdoms - Season 1' AS t
  UNION ALL SELECT 'The Pitt - Season 2' AS t
  UNION ALL SELECT 'Dexter: Resurrection - Season 2' AS t
  UNION ALL SELECT 'Daredevil: Born Again - Season 2' AS t
  UNION ALL SELECT 'Spider-Noir - Season 1' AS t
) c WHERE s.`Title`='Best TV Series 2026' AND s.`surveyType_ID`=2
  AND NOT EXISTS (SELECT 1 FROM `surveychoice` x WHERE x.`survey_ID`=s.`survey_ID`);

-- Best Movie 2026
INSERT INTO `survey` (`surveyParent_ID`,`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`)
SELECT 0,1,5,2,1,'Best Movie 2026','Best Movie of the Year 2026','',0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2);
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`)
SELECT s.`survey_ID`, c.`t`, 0, 0 FROM `survey` s JOIN (
  SELECT 'Spider-Man: Brand New Day' AS t
  UNION ALL SELECT 'Avengers: Doomsday' AS t
  UNION ALL SELECT 'The Odyssey' AS t
  UNION ALL SELECT 'Dune: Part Three' AS t
  UNION ALL SELECT 'Project Hail Mary' AS t
  UNION ALL SELECT 'Resident Evil (2026)' AS t
  UNION ALL SELECT 'Mortal Kombat II' AS t
  UNION ALL SELECT 'Toy Story 5' AS t
  UNION ALL SELECT 'Street Fighter (2026)' AS t
  UNION ALL SELECT 'The Super Mario Galaxy Movie' AS t
) c WHERE s.`Title`='Best Movie 2026' AND s.`surveyType_ID`=2
  AND NOT EXISTS (SELECT 1 FROM `surveychoice` x WHERE x.`survey_ID`=s.`survey_ID`);

-- Most Anticipated Game 2027
INSERT INTO `survey` (`surveyParent_ID`,`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`)
SELECT 0,1,5,2,1,'Most Anticipated Game 2027','Most Anticipated Video Game 2027','',0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Most Anticipated Game 2027' AND `surveyType_ID`=2);
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`)
SELECT s.`survey_ID`, c.`t`, 0, 0 FROM `survey` s JOIN (
  SELECT 'Final Fantasy VII Revelation' AS t
  UNION ALL SELECT 'Fable' AS t
  UNION ALL SELECT 'God of War: Laufey' AS t
  UNION ALL SELECT 'The Witcher 4' AS t
  UNION ALL SELECT 'Exodus' AS t
  UNION ALL SELECT 'Stranger Than Heaven' AS t
  UNION ALL SELECT 'Intergalactic: The Heretic Prophet' AS t
  UNION ALL SELECT 'Divinity' AS t
  UNION ALL SELECT 'Kingdom Hearts IV' AS t
  UNION ALL SELECT 'Star Wars: Fate of the Old Republic' AS t
) c WHERE s.`Title`='Most Anticipated Game 2027' AND s.`surveyType_ID`=2
  AND NOT EXISTS (SELECT 1 FROM `surveychoice` x WHERE x.`survey_ID`=s.`survey_ID`);

