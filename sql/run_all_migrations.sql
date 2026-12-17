-- ALL the database migrations of the game in one file, in dependency order, on top of sql/ultragamestat-04-12-2026.sql.
-- Safe to run more than once: columns and tables are only added when missing, starting rows are inserted once and one-time data
-- changes are guarded. Run it on the live database after deploying. The last section adds the Alpha 0.5 changelog.
-- Contents: codex_lore_tiers, codex_factions, survey_choice_lore, probe_launcher, probe_intel_tiers, special_tokens, energy_regen, energy_max, hero_battle, hero_battle_xp, understation, guild_raid, raid_log_kind, raid_fights, clan_feud, trivia_master, missions, shard_log, player_notice, gstorychoicejctmanager, drop_galaxystory_completed, bibbage, golra_dig, map_mine_cooldown, galaxystruct_layers, summon_types, news_alpha_0_5

-- ============ codex_lore_tiers ============
-- Codex lore tiers: a higher tier text can be attached to the first entry of the same subject.
-- The tier 2 entry is no longer a tile of its own: it is shown under the tier 1 text in the same window
-- and unlocks with its own intel shards (tier 2 = 2 shards, tier 3 = 4 ...).
ALTER TABLE `galaxylore` ADD COLUMN IF NOT EXISTS `parentLore_ID` int(10) NOT NULL DEFAULT 0 AFTER `galaxylorecat_ID`;

-- From the current data: "Malikwa's location" (7, tier 2) goes under "Malikwa" (6, tier 1)
UPDATE `galaxylore` SET `parentLore_ID` = 6 WHERE `galaxylore_ID` = 7 AND `parentLore_ID` = 0;

-- ============ codex_factions ============
-- Codex factions: a lore entry can belong to a faction (galaxyfaction_ID). When the player unlocks that entry with
-- intel shards (tier 1 = 1 shard, tier 2 = 2, tier 3 = 4 ...), the faction is unlocked in the Codex, its description
-- is the lore text, and a main faction's branches (sub-factions) appear after it.
ALTER TABLE `galaxylore` ADD COLUMN IF NOT EXISTS `galaxyfaction_ID` int(10) NOT NULL DEFAULT 0 AFTER `galaxylorecat_ID`;

-- Example: an intel entry for The Galactic Order (category 5 = Factions), tier 1
-- INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `galaxyfaction_ID`, `Tier`, `Title`, `Descr`)
-- VALUES (b'1', 5, 1, 1, 'The Galactic Order', 'Write the faction description here.');

-- ============ survey_choice_lore ============
-- A ranking choice can point to the galaxylore entry it is about (0 = none).
-- Used by the admin survey overview; rewards will use it later to know which lore subject to give shards for.
-- Safe to run twice (after codex_lore_tiers.sql).
ALTER TABLE `surveychoice` ADD COLUMN IF NOT EXISTS `galaxylore_ID` int(10) NOT NULL DEFAULT 0 AFTER `galaxycard_ID`;

-- ============ probe_launcher ============
-- Probe Launcher (module/probe.php): one row per launched probe. The row also keeps the recharge:
-- the basic probe is free once a day (recharges at midnight), a sponsored probe recharges per sponsor (12 hours),
-- a lucky probe recharges after `rechargeHours` (24 hours minus what the die saved).
CREATE TABLE IF NOT EXISTS `gprobelaunch` (
  `gprobelaunch_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `probeType` tinyint(4) NOT NULL DEFAULT 1,       -- 1 basic, 2 sponsored, 3 lucky
  `sponsor_ID` int(11) NOT NULL DEFAULT 0,         -- surveychoice_ID of the Tier 2+ choice that sponsored the probe
  `direction` tinyint(4) NOT NULL DEFAULT 1,       -- 1 left, 2 up, 3 right
  `range` tinyint(4) NOT NULL DEFAULT 1,           -- spaces scanned
  `credits` int(11) NOT NULL DEFAULT 0,
  `intel` int(11) NOT NULL DEFAULT 0,
  `rechargeHours` int(11) NOT NULL DEFAULT 0,      -- lucky probe only
  `result` text NULL,                              -- JSON of the scanned spaces
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gprobelaunch_ID`),
  KEY `idx_manager_type` (`spiritmanager_ID`, `probeType`, `DateCreated`),
  KEY `idx_manager_sponsor` (`spiritmanager_ID`, `sponsor_ID`, `DateCreated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Deep Space Intel shards traded for station location intel (module/probe.php): one row per trade
CREATE TABLE IF NOT EXISTS `gprobeintelspent` (
  `gprobeintelspent_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `shards` int(11) NOT NULL DEFAULT 0,             -- Deep Space Intel shards paid
  `lore_ID` int(11) NOT NULL DEFAULT 0,            -- galaxylore entry that got the location shard
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gprobeintelspent_ID`),
  KEY `idx_manager` (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Already ran the first version of this file? Add the column:
ALTER TABLE `gprobelaunch` ADD COLUMN IF NOT EXISTS `rechargeHours` int(11) NOT NULL DEFAULT 0 AFTER `intel`;

-- The generic intel entry that the probe scans give shards of is created by the game the first time it is needed
-- (galaxylore, category Intel, title "Deep Space Intel"): nothing else to run.

-- ============ probe_intel_tiers ============
-- Deep Space Intel: the Codex entry of the probe scans, with 3 more tier texts (tier 2 = 2 shards, tier 3 = 4, tier 4 = 8).
-- Probe shards fill the tiers in order. Run sql/codex_lore_tiers.sql first (galaxylore.parentLore_ID).
-- The texts can be edited in galaxylore afterwards.
INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, 1, 'Deep Space Intel', 'Scans of the void between the stars, gathered by probes. Every scan adds a little to what we know about deep space.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'Deep Space Intel');

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, (SELECT `galaxylore_ID` FROM `galaxylore` WHERE `Title` = 'Deep Space Intel' ORDER BY `galaxylore_ID` LIMIT 1), 2, 'Deep Space Intel: Drift Lanes',
       'Repeated scans show that the void is not empty: drifting rock fields gather along old trade lanes, and the densest ones sit closest to the stations of the Outer Rim.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'Deep Space Intel: Drift Lanes');

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, (SELECT `galaxylore_ID` FROM `galaxylore` WHERE `Title` = 'Deep Space Intel' ORDER BY `galaxylore_ID` LIMIT 1), 3, 'Deep Space Intel: Moved Rock',
       'Patterns in the probe data suggest some of the rocks were moved, not scattered. Something large passed through this stretch of space long ago, and the readings it left behind are still fading.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'Deep Space Intel: Moved Rock');

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, (SELECT `galaxylore_ID` FROM `galaxylore` WHERE `Title` = 'Deep Space Intel' ORDER BY `galaxylore_ID` LIMIT 1), 4, 'Deep Space Intel: The Pulse',
       'Cross-checked scans reveal a faint, regular pulse from beyond the edge of the charted galaxy, too steady to be natural. No one has claimed it yet.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'Deep Space Intel: The Pulse');

-- ============ special_tokens ============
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

-- ============ energy_regen ============
-- Player energy refills 1 point every 5 minutes until full (regenEnergy() in module/functions.php).
-- energyUpdated is the start of the current 5 minute step.
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `energyUpdated` datetime NULL DEFAULT NULL;

-- ============ energy_max ============
-- Max energy of a player (module/functions.php: energyMax()). Players start with 50; it can be raised later (upgrades, level).
-- Existing players above the new max are brought down to it.
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `maxEnergy` int(11) NOT NULL DEFAULT 50;
UPDATE `spiritmanager` SET `nbEnergy` = LEAST(`nbEnergy`, `maxEnergy`);
ALTER TABLE `spiritmanager` MODIFY `nbEnergy` int(10) NOT NULL DEFAULT 50;

-- ============ hero_battle ============
-- Hero Battle: one row per battle, the teams' stats are saved as JSON so replays never change
CREATE TABLE IF NOT EXISTS `gherobattle` (
  `gherobattle_ID` int(11) NOT NULL AUTO_INCREMENT,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `battleStatus` int(11) NOT NULL DEFAULT 1,      -- 1 choose team, 2 ready to fight, 3 done
  `challenger_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL DEFAULT 0,  -- opponent, 0 = Station Defenders (NPC)
  `myTeam` text NULL,
  `oppTeam` text NULL,
  `result` int(11) NOT NULL DEFAULT 0,            -- 1 won, 2 lost, 3 draw (challenger's side)
  `rewards` text NULL,                            -- XP given to each hero (result screen)
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gherobattle_ID`),
  KEY `idx_challenger_status` (`challenger_ID`, `battleStatus`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Arena tokens now refill automatically (1 token every nbHour hours): the Arena token loot box (id 7)
-- is kept as the setting and hidden from the drawer.
UPDATE `galaxylootbox` SET `hidden` = 1, `nbHour` = 6, `lootAmount` = 1 WHERE `galaxylootbox_ID` = 7 AND `hidden` = 0;   -- only the first time (keeps later edits of the setting)

-- ============ hero_battle_xp ============
-- Only if sql/hero_battle.sql was run before the XP rewards existed: adds the column the result screen reads
ALTER TABLE `gherobattle` ADD COLUMN IF NOT EXISTS `rewards` text NULL AFTER `result`;

-- ============ understation ============
-- UnderStation dungeon crawler (understation.php, module/underDungeon.php). Run after sql/hero_battle.sql.
-- Enemies come from the galaxyraid table: Name, maxHP, damage, expGain (existing) + the battle columns below.
-- Image of an enemy: DATA/RAID/<galaxyraid_ID>.png

ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `armor` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `m_hits` int(11) NOT NULL DEFAULT 1;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `m_damagetype_ID` int(11) NOT NULL DEFAULT 3;   -- damagetype table: pierce % (3 Bolt 20, 7 Shrapnel 50, 9 Heavy Round 55)
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `r_hits` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `r_damagetype_ID` int(11) NOT NULL DEFAULT 3;
ALTER TABLE `galaxyraid` ADD COLUMN IF NOT EXISTS `spread` tinyint(1) NOT NULL DEFAULT 0;         -- 1: melee hits are spread over all heroes (raid boss)

-- Starting values for the 3 enemies of floor 1 (set only while armor is still 0, so running the file twice keeps your edits) (Grunt, F-Grunt, Praetor). Edit freely: balance is a first guess.
-- Heroes have about 100-180 HP, 20-45 armor, 20-60 damage; a hit does max(damage - armor, damage x pierce %).
UPDATE `galaxyraid` SET `maxHP` = 110, `damage` = 36, `armor` = 12, `m_hits` = 2, `m_damagetype_ID` = 7 WHERE `galaxyraid_ID` = 3 AND `armor` = 0;                                   -- Grunt
UPDATE `galaxyraid` SET `maxHP` = 80,  `damage` = 30, `armor` = 5,  `m_hits` = 1, `m_damagetype_ID` = 7, `r_hits` = 2, `r_damagetype_ID` = 3 WHERE `galaxyraid_ID` = 4 AND `armor` = 0;    -- F-Grunt
UPDATE `galaxyraid` SET `maxHP` = 300, `damage` = 32, `armor` = 15, `m_hits` = 4, `m_damagetype_ID` = 9, `spread` = 1, `expGain` = 20 WHERE `galaxyraid_ID` = 6 AND `armor` = 0;          -- Praetor (boss)

-- One row per dungeon run. state = JSON (heroes, enemies, turn, acted, rewards...). version stops a double click
-- or a second tab from playing the same action twice. status: 1 active, 2 closed.
CREATE TABLE IF NOT EXISTS `gunderrun` (
  `gunderrun_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `floor` int(11) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `version` int(11) NOT NULL DEFAULT 0,
  `state` mediumtext NULL,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gunderrun_ID`),
  KEY `idx_manager_status` (`spiritmanager_ID`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Highest floor a player can enter (floor N+1 opens when the boss of floor N falls)
CREATE TABLE IF NOT EXISTS `gunderprogress` (
  `spiritmanager_ID` int(11) NOT NULL,
  `maxFloor` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- UnderStation token: refills by itself (1 every 10 hours, max 3), the amounts are constants in module/underDungeon.php
INSERT INTO `galaxytokentype` (`galaxytokentype_ID`, `active`, `Name`)
SELECT 10, b'0000000001', 'UnderStation' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxytokentype` WHERE `galaxytokentype_ID` = 10);

-- ============ guild_raid ============
-- Guild raid: defeat rewards, fight cooldown and the reward notices.
-- Safe to run twice.

ALTER TABLE `guildjctraid` ADD COLUMN IF NOT EXISTS `rewarded` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 once the defeat rewards were handed out';
ALTER TABLE `guildjctraid` ADD COLUMN IF NOT EXISTS `DateDefeated` timestamp NULL DEFAULT NULL;

-- a boss that is already at 0 HP does not pay out again
UPDATE `guildjctraid` SET `rewarded` = 1 WHERE `currentHP` <= 0 AND `rewarded` = 0 AND `DateDefeated` IS NULL;

ALTER TABLE `graidjctmanager` ADD COLUMN IF NOT EXISTS `totalFights` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `graidjctmanager` ADD UNIQUE KEY IF NOT EXISTS `uq_raid_manager` (`galaxyraid_ID`, `spiritmanager_ID`);   -- fails if a player has 2 rows for one boss: merge them first

-- One row per player and boss defeat; `seen` = 0 until the player has been told about it (toast on the guild page)
CREATE TABLE IF NOT EXISTS `guildraidreward` (
  `guildraidreward_ID` int(11) NOT NULL AUTO_INCREMENT,
  `guild_ID` int(11) NOT NULL,
  `galaxyraid_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `damage` int(11) NOT NULL DEFAULT 0,
  `credits` int(11) NOT NULL DEFAULT 0,
  `exp` int(11) NOT NULL DEFAULT 0,
  `activeBonus` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = threw a bomb in the 24 hours before the defeat',
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`guildraidreward_ID`),
  KEY `idx_manager_seen` (`spiritmanager_ID`, `seen`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Raid token: fights cost 1, it refills by itself (1 every 10 hours, max 3; the amounts are constants in module/guildRaid.php).
-- The id must match TOKEN_RAID in module/functions.php.
INSERT INTO `galaxytokentype` (`galaxytokentype_ID`, `active`, `Name`)
SELECT 11, b'0000000001', 'Raid' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxytokentype` WHERE `galaxytokentype_ID` = 11);

-- The first boss has 1000 HP (everyone in the guild fights it, over many fights). Guilds that already hit it keep their
-- progress in proportion (e.g. 80 / 100 becomes 800 / 1000).
-- (only while the boss still has its old max HP, so running the file twice does not multiply again)
UPDATE `guildjctraid` SET `currentHP` = `currentHP` * 10 WHERE `galaxyraid_ID` = 1 AND `currentHP` > 0 AND (SELECT `maxHP` FROM `galaxyraid` WHERE `galaxyraid_ID` = 1) < 1000;
UPDATE `galaxyraid` SET `maxHP` = 1000 WHERE `galaxyraid_ID` = 1 AND `maxHP` < 1000;

-- Guild XP: guild.guildLvl / guild.guildExp already exist. A level up is announced to every member once.
CREATE TABLE IF NOT EXISTS `guildnotice` (
  `guildnotice_ID` int(11) NOT NULL AUTO_INCREMENT,
  `guild_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `kind` varchar(20) NOT NULL DEFAULT 'levelup',
  `value` int(11) NOT NULL DEFAULT 0,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`guildnotice_ID`),
  KEY `idx_manager_seen` (`spiritmanager_ID`, `seen`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Next boss: 48 hours after a boss is defeated the guild gets its Tier 2 version (RAID_NEXT_BOSS in module/guildRaid.php).
INSERT INTO `galaxyraid` (`galaxyraid_ID`, `galaxyraidCat_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `maxHP`, `damage`, `movement`, `expGain`, `armor`, `m_hits`, `m_damagetype_ID`, `r_hits`, `r_damagetype_ID`, `spread`)
SELECT 101, 0, b'1', 'Rogue Crusher', '', 2, 1500, 0, 0, 0, 0, 1, 3, 0, 3, 0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxyraid` WHERE `galaxyraid_ID` = 101);

-- ============ raid_log_kind ============
-- The raid log (guildactivity) is the guild's own log, not a story activity: rows get a kind (1 bomb, 2 fight)
-- and no longer use galaxyactivity ids (16 and 17 clashed with Guild Raid / Trivia Master in galaxyactivity).
-- Safe to run twice. Run before sql/raid_fights.sql (which now reads kind).
ALTER TABLE `guildactivity` ADD COLUMN IF NOT EXISTS `kind` tinyint(4) NOT NULL DEFAULT 0 AFTER `galaxyactivity_ID`;
UPDATE `guildactivity` SET `kind` = 1 WHERE `galaxyactivity_ID` = 16;
UPDATE `guildactivity` SET `kind` = 2 WHERE `galaxyactivity_ID` = 17;
UPDATE `guildactivity` SET `galaxyactivity_ID` = 0 WHERE `kind` > 0;

-- ============ raid_fights ============
-- Raid fights are counted in graidjctmanager.totalFights (column from sql/guild_raid.sql) each time a player fights a boss.
-- Fights played before this change are rebuilt from the raid log (only the fights that hurt the boss were logged, id 17).
UPDATE `graidjctmanager` m
   SET m.`totalFights` = (SELECT COUNT(*) FROM `guildactivity` ga
                          WHERE ga.`kind` = 2 AND ga.`spiritmanager_ID` = m.`spiritmanager_ID` AND ga.`activityItem_ID` = m.`galaxyraid_ID`)
 WHERE m.`totalFights` = 0;

-- ============ clan_feud ============
-- Clan Feud: one row per played round (score gained or miss), plus a "Movie / TV" ranking category.
-- Safe to run twice. The surveycat id 12 must match feudCategories() in module/functions.php (change both if 12 is taken).
CREATE TABLE IF NOT EXISTS `gfeudround` (
  `gfeudround_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `roundNo` int(11) NOT NULL DEFAULT 1,
  `surveyCat_ID` int(11) NOT NULL DEFAULT 0,
  `survey_ID` int(11) NOT NULL,
  `surveyanswer_ID` int(11) NOT NULL DEFAULT 0,
  `textAnswer` varchar(255) NOT NULL DEFAULT '',
  `nbPoint` int(11) NOT NULL DEFAULT 0,
  `isMiss` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gfeudround_ID`),
  KEY `manager_step` (`spiritmanager_ID`,`galaxyactivitystep_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `surveycat` (`surveyCat_ID`, `active`, `tierLevel`, `Title`)
SELECT 12, 1, 1, 'Movie / TV Ranking' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `surveycat` WHERE `surveyCat_ID` = 12);

-- ============ trivia_master ============
-- Trivia Master (activity 17): a run climbs a ladder of TRIVIA_STEPS steps, one question per step, TRIVIA_LIVES lives.
-- Questions are surveys of the step's survey category with survey.trueAnswer filled in (same as Bibbage); the wrong options
-- are the survey's surveychoice titles. survey.tierLevel is the step the question belongs to (1-5).
-- Safe to run twice. See module/trivia.php.
CREATE TABLE IF NOT EXISTS `gtriviarun` (
  `gtriviarun_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 playing, 2 won (all steps), 3 out of lives',
  `step` int(11) NOT NULL DEFAULT 1 COMMENT 'step being played',
  `lives` int(11) NOT NULL DEFAULT 3,
  `score` int(11) NOT NULL DEFAULT 0 COMMENT 'questions answered right',
  `currentSurvey_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateEdit` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gtriviarun_ID`),
  KEY `idx_manager_step` (`spiritmanager_ID`, `galaxyactivitystep_ID`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `gtriviaround` (
  `gtriviaround_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gtriviarun_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `step` int(11) NOT NULL DEFAULT 1,
  `survey_ID` int(11) NOT NULL,
  `textAnswer` varchar(255) NOT NULL DEFAULT '',
  `isCorrect` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gtriviaround_ID`),
  KEY `idx_run` (`gtriviarun_ID`),
  KEY `idx_manager_survey` (`spiritmanager_ID`, `survey_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Rewards of a finished run (credits and player XP), kept for the result window and the stats.
-- Already ran the first version of this file? This adds the columns:
ALTER TABLE `gtriviarun` ADD COLUMN IF NOT EXISTS `rewardCredits` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `gtriviarun` ADD COLUMN IF NOT EXISTS `rewardXp` int(11) NOT NULL DEFAULT 0;

-- ============ missions ============
-- Mission rewards: one row per claimed mission (module/missions.php). The unique key lets a mission be claimed once.
-- Mission XP = SUM(xp) of the player's rows, the mission level comes from it.
CREATE TABLE IF NOT EXISTS `playermission` (
  `playermission_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `missionKey` varchar(30) NOT NULL,
  `xp` int(11) NOT NULL DEFAULT 0,
  `credits` int(11) NOT NULL DEFAULT 0,
  `DateClaimed` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`playermission_ID`),
  UNIQUE KEY `uq_mission_manager` (`spiritmanager_ID`, `missionKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============ shard_log ============
-- Shards an admin sends to a supporter from the survey overview (indexLive.php).
-- kind: 'lore' (galaxylore), 'npc' (galaxynpc) or 'card' (galaxycard, hero shards); target_ID is that table's id.
-- seen = 0 until the player was told (a toast on the next page).
CREATE TABLE IF NOT EXISTS `shardlog` (
  `shardlog_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL COMMENT 'player who got the shards',
  `sentBy_ID` int(11) NOT NULL COMMENT 'admin who sent them',
  `surveyChoice_ID` int(11) NOT NULL DEFAULT 0,
  `kind` varchar(10) NOT NULL DEFAULT 'lore',
  `target_ID` int(11) NOT NULL DEFAULT 0,
  `nbShard` int(11) NOT NULL DEFAULT 1,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`shardlog_ID`),
  KEY `idx_shardlog_player` (`spiritmanager_ID`, `seen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- If the first version of this table already exists (it had galaxylore_ID instead), run these instead:
-- ALTER TABLE `shardlog` ADD COLUMN `kind` varchar(10) NOT NULL DEFAULT 'lore' AFTER `surveyChoice_ID`, ADD COLUMN `target_ID` int(11) NOT NULL DEFAULT 0 AFTER `kind`;
-- UPDATE `shardlog` SET `target_ID` = `galaxylore_ID`;
-- ALTER TABLE `shardlog` DROP COLUMN `galaxylore_ID`;

-- ============ player_notice ============
-- Player notices: the list behind the bell in the sticky header (module/playerNotice.php).
-- Things a player should not miss: shards sent by an admin, raid rewards, guild level ups. Not every XP gain.
-- seen = 0: not opened yet (counts on the bell); a notice with a reward (shards sent by an admin) gives it when the player opens it; notices that were already shown as a toast are stored with seen = 1.
CREATE TABLE IF NOT EXISTS `playernotice` (
  `playernotice_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `kind` varchar(20) NOT NULL DEFAULT 'info',
  `text` varchar(255) NOT NULL,
  `rewardKind` varchar(10) NOT NULL DEFAULT '' COMMENT 'lore, npc or card shards given when the player opens the notice',
  `rewardTarget` int(11) NOT NULL DEFAULT 0,
  `rewardQty` int(11) NOT NULL DEFAULT 0,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`playernotice_ID`),
  KEY `idx_playernotice_player` (`spiritmanager_ID`, `playernotice_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- If the first version of this table already exists (without the reward columns), run this instead:
-- ALTER TABLE `playernotice` ADD COLUMN `rewardKind` varchar(10) NOT NULL DEFAULT '' AFTER `text`, ADD COLUMN `rewardTarget` int(11) NOT NULL DEFAULT 0 AFTER `rewardKind`, ADD COLUMN `rewardQty` int(11) NOT NULL DEFAULT 0 AFTER `rewardTarget`;

-- ============ gstorychoicejctmanager ============
-- Remembers which choice a player made in each story scene, so older chapters can be replayed
-- with "Your choice" shown instead of the choice buttons.
-- Safe to run twice on the game database (same naming pattern as gskilljctmanager, glootboxjctmanager).
CREATE TABLE IF NOT EXISTS gstorychoicejctmanager (
  gStoryChoiceJctManager_ID INT NOT NULL AUTO_INCREMENT,
  galaxystory_ID            INT NOT NULL,
  galaxystorychoice_ID      INT NOT NULL,
  SpiritManager_ID          INT NOT NULL,
  DateChosen                DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (gStoryChoiceJctManager_ID),
  UNIQUE KEY uq_player_scene (SpiritManager_ID, galaxystory_ID)
);

-- ============ drop_galaxystory_completed ============
-- The "completed" column of galaxystory is not used anymore: chapters can be replayed from the story page.
-- Safe to run twice.

ALTER TABLE galaxystory DROP COLUMN IF EXISTS completed;

-- Optional: row 17 was only the old "completed" summary entry ('Battle Station Alpha', inactive, completed = 1).
-- DELETE FROM galaxystory WHERE galaxystory_ID = 17;

-- ============ bibbage ============
-- Bibbage: asynchronous guild games (mode 1) and the public question of the week (mode 2). See module/bibbage.php.
-- gameStatus_ID: 1 lobby, 2 writing lies, 3 picking the truth, 4 finished. Safe to run twice.
-- Marker table for one-time data changes of the migration files.
CREATE TABLE IF NOT EXISTS `gmigration` (`name` varchar(80) NOT NULL, `DateRun` timestamp NOT NULL DEFAULT current_timestamp(), PRIMARY KEY (`name`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Bibbage already set up (its tables exist)? Then the old rooms were handled: mark it before the tables are created below.
INSERT IGNORE INTO `gmigration` (`name`) SELECT 'bibbage_close_old_rooms' FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gplayerpick';

ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `maxRounds` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 to 3 rounds';
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `mode` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 guild room, 2 public question of the week';
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `deadline` datetime DEFAULT NULL COMMENT 'public mode: end of the current phase';
ALTER TABLE `gplayergame` ADD COLUMN IF NOT EXISTS `finishedDate` datetime DEFAULT NULL;

-- gplayeranswer.gplayergameround_ID is the id of the round (not of the room); one lie per player and round
ALTER TABLE `gplayeranswer` ADD UNIQUE KEY IF NOT EXISTS `uq_round_manager` (`gplayergameround_ID`, `spiritmanager_ID`);

-- A pick: pickAnswer_ID 0 = the true answer, else the gplayeranswer (lie) that was chosen
CREATE TABLE IF NOT EXISTS `gplayerpick` (
  `gplayerpick_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergameround_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `pickAnswer_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gplayerpick_ID`),
  UNIQUE KEY `uq_round_manager` (`gplayergameround_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Result of a finished game for each player (recent history: only the latest games of a guild are kept)
CREATE TABLE IF NOT EXISTS `gplayerresult` (
  `gplayerresult_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `truthFound` int(11) NOT NULL DEFAULT 0,
  `fooled` int(11) NOT NULL DEFAULT 0,
  `finalRank` int(11) NOT NULL DEFAULT 0,
  `rewardCredits` int(11) NOT NULL DEFAULT 0,
  `rewardXp` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`gplayerresult_ID`),
  UNIQUE KEY `uq_game_manager` (`gplayergame_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Lifetime stats, kept when the detail of old games is deleted: games, wins (games won ratio), total points, players fooled
CREATE TABLE IF NOT EXISTS `gplayerstat` (
  `spiritmanager_ID` int(11) NOT NULL,
  `games` int(11) NOT NULL DEFAULT 0,
  `wins` int(11) NOT NULL DEFAULT 0,
  `points` int(11) NOT NULL DEFAULT 0,
  `truthFound` int(11) NOT NULL DEFAULT 0,
  `fooled` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Rooms started before this file have their rounds linked by room id: they are not finished by the new flow, close them. Done only once (a marker row).
UPDATE `gplayergame` SET `active` = 0 WHERE `mode` = 1 AND `gameStatus_ID` IN (2, 3) AND NOT EXISTS (SELECT 1 FROM `gmigration` WHERE `name` = 'bibbage_close_old_rooms');
INSERT IGNORE INTO `gmigration` (`name`) VALUES ('bibbage_close_old_rooms');

-- ============ golra_dig ============
-- Golra digging job: players scan tiles of the job's world map and dig dirt / rock, with a chance to find iron ore. See module/mining.php.
-- galaxymap tile (galaxyworld_ID > 0): blockMaterial_ID = what it is made of (2 Dirt, 3 Stone are diggable), digsLeft = digs before it is empty.
ALTER TABLE `galaxymap` ADD COLUMN IF NOT EXISTS `digsLeft` int(11) NOT NULL DEFAULT 0;

CREATE TABLE IF NOT EXISTS `galaxyresource` (
  `galaxyResource_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `sellPrice` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`galaxyResource_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO `galaxyresource` (`galaxyResource_ID`, `Name`, `sellPrice`) VALUES (1, 'Dirt', 2), (2, 'Rock', 5), (3, 'Iron Ore', 40);

CREATE TABLE IF NOT EXISTS `gresourcejctmanager` (
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyResource_ID` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 0,
  `totalFound` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`spiritmanager_ID`, `galaxyResource_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Golra Digging has a fixed map written in this table: scanned = 1 when a player uncovered it (the base is uncovered from the start),
-- digsLeft = how many times a Dirt / Stone tile can be dug. Tiles scanned before this column existed stay uncovered.
ALTER TABLE `galaxymap` ADD COLUMN IF NOT EXISTS `scanned` tinyint(1) NOT NULL DEFAULT 0;
UPDATE `galaxymap` SET `scanned` = 1 WHERE `galaxyworld_ID` > 0 AND (`galaxyStruct_ID` > 0 OR `SpiritManager_ID` > 0);

-- ============ map_mine_cooldown ============
-- Map 0: a Rock stays in its space and can be mined again 24h after it was last mined (MAP_MINE_COOLDOWN_H in module/mapExplore.php).
ALTER TABLE `galaxymap` ADD COLUMN IF NOT EXISTS `minedAt` datetime DEFAULT NULL;

-- ============ galaxystruct_layers ============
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

-- ============ summon_types ============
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

-- Own odds and card pool per type (all optional): rarityWeights "5=3,4=10,3=20,2=30,1=37" (empty = default odds),
-- galaxyFaction_ID / className limit the cards that can be summoned (0 / empty = all cards).
ALTER TABLE `galaxysummontype` ADD COLUMN IF NOT EXISTS `rarityWeights` varchar(255) NOT NULL DEFAULT '';
ALTER TABLE `galaxysummontype` ADD COLUMN IF NOT EXISTS `galaxyFaction_ID` int(11) NOT NULL DEFAULT 0;
ALTER TABLE `galaxysummontype` ADD COLUMN IF NOT EXISTS `className` varchar(255) NOT NULL DEFAULT '';

INSERT INTO `galaxysummontype` (`galaxySummonType_ID`, `active`, `lstOrder`, `Name`, `galaxytokentype_ID`, `tokenCost`)
SELECT 1, 1, 1, 'Battle Cards', 5, 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxysummontype` WHERE `galaxySummonType_ID` = 1);

-- ============ news_alpha_0_5 ============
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

-- ---- admin_skill.sql ----
-- Admin skill: trained when an admin approves a player request (Admin > Request processing). Safe to run twice.
INSERT INTO `galaxyskill` (`galaxyskill_ID`, `galaxyskillParent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`)
SELECT 15, 0, b'1', 'Admin', '', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxyskill` WHERE `galaxyskill_ID` = 15);

-- ---- drone_scan.sql ----
-- Drone scan: which drones (white dots on the galaxy map) a player has scanned, so the owner's name stays revealed. Safe to run twice.
CREATE TABLE IF NOT EXISTS `gdronescan` (
  `gDroneScan_ID` int(10) NOT NULL AUTO_INCREMENT,
  `SpiritManager_ID` int(10) NOT NULL,
  `target_ID` int(10) NOT NULL,
  `DateScanned` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gDroneScan_ID`),
  UNIQUE KEY `scanner_target` (`SpiritManager_ID`, `target_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ---- card_sets.sql ----
-- Card sets: every card belongs to a set (BattleCard First Edition is the first one). Safe to run twice.
CREATE TABLE IF NOT EXISTS `galaxycardset` (
  `galaxyCardSet_ID` int(10) NOT NULL AUTO_INCREMENT,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(20) NOT NULL DEFAULT '',
  `releaseOrder` int(10) NOT NULL DEFAULT 0,
  PRIMARY KEY (`galaxyCardSet_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `galaxycardset` (`galaxyCardSet_ID`, `Active`, `Name`, `Abrv`, `releaseOrder`)
SELECT 1, b'1', 'BattleCard First Edition', 'BC1', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxycardset` WHERE `galaxyCardSet_ID` = 1);

SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxycard' AND COLUMN_NAME = 'galaxyCardSet_ID');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxycard` ADD COLUMN `galaxyCardSet_ID` int(10) NOT NULL DEFAULT 1', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- ---- energy_level.sql ----
-- Max energy +1 per player level (module/functions.php: levelEnergySync()). energyLevel = the player level the bonus was last paid for.
-- NULL = never checked: on the player's next page view the levels they already have are paid silently (retroactive, no popup);
-- after that every new level up gives +1 max energy, a refill and the level up popup.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'energyLevel');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `energyLevel` int(11) DEFAULT NULL', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
-- Survey, BattleSpirit, C-Token and Request tokens now refill by themselves (1 token every nbHour hours, up to 10),
-- like Arena and BattleCard tokens. Their loot box rows stay as the setting only: hidden from the drawer, 1 token per tick.
-- Same pace as before (+3 / 6h, +5 / 5h): Survey 2h, BattleSpirit 1h, C-Token 2h, Request 2h. Change nbHour to taste.
UPDATE `galaxylootbox` SET `hidden` = 1, `lootAmount` = 1, `nbHour` = 2, `Name` = 'Survey Tokens' WHERE `galaxytokentype_ID` = 3;
UPDATE `galaxylootbox` SET `hidden` = 1, `lootAmount` = 1, `nbHour` = 1, `Name` = 'BattleSpirit Tokens' WHERE `galaxytokentype_ID` = 6;
UPDATE `galaxylootbox` SET `hidden` = 1, `lootAmount` = 1, `nbHour` = 2, `Name` = 'C-Token' WHERE `galaxytokentype_ID` = 7;
UPDATE `galaxylootbox` SET `hidden` = 1, `lootAmount` = 1, `nbHour` = 2, `Name` = 'Request Tokens' WHERE `galaxytokentype_ID` = 8;
-- Gradual unlock of the Codex through the story.
-- 1) A story choice can give a lore / faction shard (galaxystorychoice.galaxylore_ID = a galaxylore entry, 0 = none), like galaxycard_ID gives a card.
--    The player's first lore shard opens the Lore section of the Codex, the first faction shard opens Factions (Cards open with the Codex itself).
-- 2) galaxycard_ID (the card a choice gives) is added too if the table does not have it yet.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxystorychoice' AND COLUMN_NAME = 'galaxylore_ID');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxystorychoice` ADD COLUMN `galaxylore_ID` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxystorychoice' AND COLUMN_NAME = 'galaxycard_ID');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxystorychoice` ADD COLUMN `galaxycard_ID` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Main Plaza of Battle Station Alpha (after the last story chapter). spiritmanager.stationAreas is a bit mask:
--   1 = Arena visited (opens Battle), 2 = Archives visited (opens the Lore and Faction Codex), 4 = Drone Center visited (opens the Galaxy Map)
--   8 / 16 / 32 = the tutorial popup of the Arena / Archives / Drone Center was already shown
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'stationAreas');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `stationAreas` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Main Plaza as a story chapter (story.php draws it like a visual novel scene when its block has choices that lead to a place).
-- 1) galaxystorychoice.stationArea: the place a choice leads to (0 = a normal choice, 1 = Arena opens Battle, 2 = Archives opens the Lore/Faction Codex,
--    3 = Drone Center opens the Galaxy Map). The choice's "Result text" (fcnText) is the description of the place, its button text is the place name.
-- 2) The chapter, its scene and its 3 choices (only when the chapter does not exist yet). The scene's step number is the story progress it opens at: the
--    step after the last other chapter. If a chapter is added after it, raise the step number of the Plaza scene (Admin > Story steps).
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxystorychoice' AND COLUMN_NAME = 'stationArea');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxystorychoice` ADD COLUMN `stationArea` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

INSERT INTO galaxystorycat (active, Title, Descr)
SELECT b'1', 'Main Plaza', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'Main Plaza');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'Main Plaza' ORDER BY galaxystoryCat_ID LIMIT 1);

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, COALESCE((SELECT MAX(Tier) FROM galaxystory g2 WHERE g2.galaxystoryCat_ID <> @cat AND g2.Active = 1), 0) + 1,
       'Main Plaza', 'Main Plaza',
       'The Main Plaza of Battle Station Alpha. Traders haggle, fighters cross paths under the holo-banner, and three passages lead deeper into the station.', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystory WHERE galaxystoryCat_ID = @cat);
SET @scene := (SELECT galaxystory_ID FROM galaxystory WHERE galaxystoryCat_ID = @cat ORDER BY galaxystory_ID LIMIT 1);

INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @scene, 1, 'Arena', 'Floodlit combat decks where challengers duel with battle cards under the roar of the crowd.', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @scene AND stationArea = 1);
INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @scene, 1, 'Drone Center', 'Docking cradles of scout drones. Launch one into deep space and chart what the station sensors cannot reach.', 3 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @scene AND stationArea = 3);
INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @scene, 1, 'Archives', 'Data vaults humming behind sealed glass. Everything the station knows is stored here, ready to be researched.', 2 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @scene AND stationArea = 2);

-- Stats Master (Main Plaza NPC): the player picks a specialty, which opens Rankings with one starter survey.
-- 1) spiritmanager.statsSpecialty: 0 = not chosen, 1 = Gaming, 2 = Vids (Movies / TV), 3 = Music
-- 2) surveychoice.youtubeId: YouTube video id of a choice (a video button next to the choice opens it in a popup)
-- 3) Plaza: the Stats Master as a 4th "place" of the Main Plaza scene (stationArea 4; shown once the player has visited a place)
-- 4) Starter surveys: Vids "Favorite Movie / TV Genre" (category 12), Music "Best Synthwave Song" (category 6, 2 choices with a video).
--    Gaming starts with the existing "Video Game Genres" survey of Game Rankings.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'statsSpecialty');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `statsSpecialty` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'surveychoice' AND COLUMN_NAME = 'youtubeId');
SET @sql := IF(@col = 0, 'ALTER TABLE `surveychoice` ADD COLUMN `youtubeId` varchar(32) NULL DEFAULT NULL', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- the Stats Master in the Main Plaza scene
SET @scene := (SELECT gs.galaxystory_ID FROM galaxystory gs INNER JOIN galaxystorycat gc ON gc.galaxystoryCat_ID = gs.galaxystoryCat_ID
               WHERE gc.Title = 'Main Plaza' ORDER BY gs.galaxystory_ID LIMIT 1);
INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @scene, 1, 'Stats Master', 'A data broker with a coat full of glowing chips. He pays credits and resources for survey data of every kind.', 4 FROM DUAL
WHERE @scene IS NOT NULL AND NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @scene AND stationArea = 4);

-- Vids starter survey
INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Favorite Movie / TV Genre', 'Favorite Movie / TV Genre', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Favorite Movie / TV Genre' AND surveyCat_ID = 12);
SET @vids := (SELECT survey_ID FROM survey WHERE Title = 'Favorite Movie / TV Genre' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @vids, t.title, t.pts, 0 FROM (SELECT 'Sci-Fi' AS title, 30 AS pts UNION SELECT 'Fantasy', 20 UNION SELECT 'Drama', 10) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @vids AND Title = t.title);

-- Music starter survey
INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 6, 2, 1, 'Best Synthwave Song', 'Best Synthwave Song', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Synthwave Song' AND surveyCat_ID = 6);
SET @synth := (SELECT survey_ID FROM survey WHERE Title = 'Best Synthwave Song' AND surveyCat_ID = 6 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`, youtubeId)
SELECT @synth, 'Battle Station Alpha', 20, 0, 'yIlyOpaPmCo' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @synth AND Title = 'Battle Station Alpha');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`, youtubeId)
SELECT @synth, 'Time Maze', 10, 0, 's9iuv7YKFw8' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @synth AND Title = 'Time Maze');

-- Stats Master topics: spiritmanager.statsCats is a bit mask of the extra ranking topics the player learned about
-- (1 Gaming, 2 Vids, 4 Music, 8 Best of the Year, 16 Requests, 32 Battle Spirits); the specialty is always open.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'statsCats');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `statsCats` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Battle Spirits bets: a player bets 25, 50 or 100 credits on a fighter (a ranking choice of the Battle Spirits category) to win its next fight.
-- status: 0 = open, 1 = won, 2 = lost, 3 = refunded. The payout comes with the fight results (later): for now a bet only spends the credits and is shown in the Bet column.
CREATE TABLE IF NOT EXISTS `gsurveybet` (
  `gSurveyBet_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `surveychoice_ID` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `payout` int(11) NOT NULL DEFAULT 0,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gSurveyBet_ID`),
  KEY `bet_manager` (`spiritmanager_ID`, `status`),
  KEY `bet_choice` (`surveychoice_ID`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============ notice_link ============
-- Notices can open a page when tapped (e.g. a Bibbage game invite opens its lobby). Safe to run twice.
ALTER TABLE `playernotice` ADD COLUMN IF NOT EXISTS `link` varchar(120) NOT NULL DEFAULT '' COMMENT 'page opened when the player taps the notice';

-- ============ bibbage_invite ============
-- Guild members invited to a Bibbage game: they are listed in the lobby (inactive) until they join. Safe to run twice.
CREATE TABLE IF NOT EXISTS `gplayerinvite` (
  `gplayerinvite_ID` int(11) NOT NULL AUTO_INCREMENT,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `invitedBy_ID` int(11) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gplayerinvite_ID`),
  UNIQUE KEY `uq_game_invited` (`gplayergame_ID`, `spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============ clan_feud_reward ============
-- Clan Feud rewards: one row per player and game, written when the game ends (so the reward is paid once). Safe to run twice.
CREATE TABLE IF NOT EXISTS `gfeudresult` (
  `gfeudresult_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `finished` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = played all the rounds (3 misses ends the game early)',
  `rewardCredits` int(11) NOT NULL DEFAULT 0,
  `rewardXp` int(11) NOT NULL DEFAULT 0,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gfeudresult_ID`),
  UNIQUE KEY `uq_feud_player_step` (`spiritmanager_ID`, `galaxyactivitystep_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============ feedback ============
-- Player feedback from the footer (module/feedback.php): one message per player and game version (a new major version allows a new one). Safe to run twice.
CREATE TABLE IF NOT EXISTS `gfeedback` (
  `gfeedback_ID` int(11) NOT NULL AUTO_INCREMENT,
  `spiritmanager_ID` int(11) NOT NULL,
  `version` varchar(30) NOT NULL,
  `text` varchar(500) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gfeedback_ID`),
  UNIQUE KEY `uq_feedback_player_version` (`spiritmanager_ID`, `version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Username + password login (module/account.php). The uuid login keeps working for the testers. Safe to run twice.
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `loginName` varchar(30) DEFAULT NULL COMMENT 'username, unique, not case sensitive';
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `passwordHash` varchar(255) DEFAULT NULL COMMENT 'password_hash() value, never the password';
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `email` varchar(120) DEFAULT NULL COMMENT 'optional contact email';
ALTER TABLE `spiritmanager` ADD UNIQUE KEY IF NOT EXISTS `uq_spiritmanager_loginName` (`loginName`);

-- Failed password logins, to slow down guessing (per username and per IP)
CREATE TABLE IF NOT EXISTS `gloginfail` (
  `gloginfail_ID` int(11) NOT NULL AUTO_INCREMENT,
  `loginName` varchar(30) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gloginfail_ID`),
  KEY `idx_gloginfail_name` (`loginName`, `DateAdded`),
  KEY `idx_gloginfail_ip` (`ip`, `DateAdded`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Trivia Master questions (category 10, see module/trivia.php): 3 "community pick" copies of Clan Feud rankings and 6 general knowledge questions.
-- A question is a survey with trueAnswer; the other choices of the survey are the wrong options shown as buttons. tierLevel = ladder step (1-5).
-- The Clan Feud rankings are only read, never changed. Safe to run twice (a question that already exists, by title, is skipped).

-- 1) Community picks: the true answer is the top scored choice of the ranking, the options are the choices of that ranking

-- Community pick: Best JRPG Series

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 1, 'Community pick: Best JRPG Series', 'In the Clan Feud ranking of the Best JRPG Series, which answer is number 1?', (SELECT sc.Title FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID WHERE r.Title = 'Best JRPG Series' AND r.surveyType_ID = 2 ORDER BY sc.nbPoint DESC, sc.surveyChoice_ID LIMIT 1)
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Best JRPG Series');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Best JRPG Series' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
  SELECT @tq, sc.Title, 0, 0 FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID
  WHERE r.Title = 'Best JRPG Series' AND r.surveyType_ID = 2 AND @tq IS NOT NULL
    AND NOT EXISTS (SELECT 1 FROM surveychoice x WHERE x.survey_ID = @tq AND x.Title = sc.Title);

-- Community pick: Best FPS

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 2, 'Community pick: Best FPS', 'In the Clan Feud ranking of the Best First Person Shooter, which answer is number 1?', (SELECT sc.Title FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID WHERE r.Title = 'Best FPS' AND r.surveyType_ID = 2 ORDER BY sc.nbPoint DESC, sc.surveyChoice_ID LIMIT 1)
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Best FPS');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Best FPS' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
  SELECT @tq, sc.Title, 0, 0 FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID
  WHERE r.Title = 'Best FPS' AND r.surveyType_ID = 2 AND @tq IS NOT NULL
    AND NOT EXISTS (SELECT 1 FROM surveychoice x WHERE x.survey_ID = @tq AND x.Title = sc.Title);

-- Community pick: Metal Band

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 3, 'Community pick: Metal Band', 'In the Clan Feud ranking of the Best Metal Band, which answer is number 1?', (SELECT sc.Title FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID WHERE r.Title = 'Metal Band' AND r.surveyType_ID = 2 ORDER BY sc.nbPoint DESC, sc.surveyChoice_ID LIMIT 1)
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Metal Band');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Metal Band' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
  SELECT @tq, sc.Title, 0, 0 FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID
  WHERE r.Title = 'Metal Band' AND r.surveyType_ID = 2 AND @tq IS NOT NULL
    AND NOT EXISTS (SELECT 1 FROM surveychoice x WHERE x.survey_ID = @tq AND x.Title = sc.Title);

-- 2) General knowledge

-- Trivia: Red Planet

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 1, 'Trivia: Red Planet', 'Which planet is known as the Red Planet?', 'Mars'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Red Planet');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Red Planet' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Venus', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Venus');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Jupiter', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Jupiter');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Mercury', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Mercury');

-- Trivia: Largest ocean

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 2, 'Trivia: Largest ocean', 'What is the largest ocean on Earth?', 'Pacific Ocean'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Largest ocean');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Largest ocean' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Atlantic Ocean', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Atlantic Ocean');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Indian Ocean', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Indian Ocean');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Arctic Ocean', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Arctic Ocean');

-- Trivia: Super Mario Bros.

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 3, 'Trivia: Super Mario Bros.', 'In what year was the first Super Mario Bros. released in Japan?', '1985'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Super Mario Bros.');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Super Mario Bros.' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1983', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1983');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1987', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1987');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1990', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1990');

-- Trivia: Capital of Australia

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 4, 'Trivia: Capital of Australia', 'What is the capital city of Australia?', 'Canberra'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Capital of Australia');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Capital of Australia' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Sydney', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Sydney');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Melbourne', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Melbourne');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Perth', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Perth');

-- Trivia: Symbol of gold

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 4, 'Trivia: Symbol of gold', 'What is the chemical symbol for gold?', 'Au'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Symbol of gold');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Symbol of gold' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Ag', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Ag');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Gd', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Gd');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Go', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Go');

-- Trivia: Berlin Wall

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 5, 'Trivia: Berlin Wall', 'In what year did the Berlin Wall fall?', '1989'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Berlin Wall');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Berlin Wall' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1985', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1985');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1987', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1987');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1991', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1991');

-- Codex: "World building" lore category + the Standard Space Calendar entry (explains the clock in the top bar).
-- Safe to run more than once.
INSERT INTO `galaxylorecat` (`Active`, `Title`)
  SELECT b'1', 'World building' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxylorecat` WHERE `Title` = 'World building');
SET @wb := (SELECT `galaxylorecat_ID` FROM `galaxylorecat` WHERE `Title` = 'World building' LIMIT 1);

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `Tier`, `Title`, `Descr`)
  SELECT b'1', @wb, 1, 'The Standard Space Calendar',
'Every station, ship and colony keeps the same time: the Standard Space Calendar.

A day lasts 25 hours. The clock starts at midnight, 00:00, and every month has exactly 30 days.

The Star Date under the clock has four numbers: the millennium, the year, the month and the day.'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'The Standard Space Calendar');

-- Star Date clock + the "Standard Time" story chapter.
-- 1) spiritmanager.starDate: the player's current Star Date as minutes since 00-0-01-01 00:00 (25 h days of 60 min, 30-day months, 12 months a year,
--    1000 years a millennium). Every player starts at 53-3-03-01 00:00 = 28621710000; actions move it forward (starAdvance in module/functions.php).
-- 2) galaxystorycat.unlockQuest = 1: the chapter opens when the Survey Quest is done and does not move storyProgress (it is finished with the AREA_CLOCKDONE bit).
-- 3) The chapter: A short tutorial about the clock and the numbers of the Star Date; its last pick adds the World building lore entry to the Codex.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'starDate');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `starDate` bigint(20) NOT NULL DEFAULT 28621710000', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxystorycat' AND COLUMN_NAME = 'unlockQuest');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxystorycat` ADD COLUMN `unlockQuest` tinyint(1) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

INSERT INTO galaxystorycat (active, Title, Descr, unlockQuest)
SELECT b'1', 'Standard Time', '', 1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'Standard Time');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'Standard Time' ORDER BY galaxystoryCat_ID LIMIT 1);
UPDATE galaxystorycat SET unlockQuest = 1 WHERE galaxystoryCat_ID = @cat;

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 3, 'Standard Time', '', '<b>Standard Time.</b> Every station, ship and colony in the galaxy keeps the same clock. You will find yours in the top right corner, or in the menu on a phone.', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystory WHERE galaxystoryCat_ID = @cat);
INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 3, 'Standard Time', '', 'The top line is the <b>time</b>. A day lasts <b>25 hours</b>, counted from <b>00:00</b> at midnight.', 0
FROM DUAL WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 1;
INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 3, 'Standard Time', '', 'The bottom line is the <b>Star Date</b>: <b>millennium</b>, <b>year</b>, <b>month</b> and <b>day</b>. Every month has exactly <b>30 days</b>.', 0
FROM DUAL WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 2;
INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 3, 'Standard Time', '', 'You can read all of this again in the Codex, under <b>World building</b>.', 0
FROM DUAL WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 3;
SET @last := (SELECT galaxystory_ID FROM galaxystory WHERE galaxystoryCat_ID = @cat ORDER BY galaxystory_ID DESC LIMIT 1);

-- the last scene: one pick that gives the World building lore entry (needs sql/codex_worldbuilding.sql)
SET @lore := (SELECT galaxylore_ID FROM galaxylore WHERE Title = 'The Standard Space Calendar' ORDER BY galaxylore_ID LIMIT 1);
INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, galaxylore_ID)
SELECT @last, 1, 'Add it to the Codex', '', COALESCE(@lore, 0) FROM DUAL
WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 4
  AND NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @last);

-- Character creator (story chapter "Station Registry", opens after "Standard Time").
-- 1) spiritmanager: charHair / charFace / charBody = 1-3 (0 = not created yet), mainAttr / secondAttr = 1 STR, 2 DEF, 3 MAG, 4 DEX (0 = not chosen).
--    The main color is the existing spiritmanager.mapColor (6 hex digits, no #).
-- 2) The chapter: galaxystorycat.unlockQuest = 2 (opens when chapter 1 "Standard Time" is finished). Its last scene has one choice with
--    stationArea = 5, which opens the creator popup instead of answering; saving the creator finishes the chapter.
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'spiritmanager' AND COLUMN_NAME = 'mainAttr');
SET @sql := IF(@col = 0, 'ALTER TABLE `spiritmanager` ADD COLUMN `charHair` tinyint(4) NOT NULL DEFAULT 0, ADD COLUMN `charFace` tinyint(4) NOT NULL DEFAULT 0, ADD COLUMN `charBody` tinyint(4) NOT NULL DEFAULT 0, ADD COLUMN `mainAttr` tinyint(4) NOT NULL DEFAULT 0, ADD COLUMN `secondAttr` tinyint(4) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

INSERT INTO galaxystorycat (active, Title, Descr, unlockQuest)
SELECT b'1', 'Station Registry', '', 2 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'Station Registry');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'Station Registry' ORDER BY galaxystoryCat_ID LIMIT 1);
UPDATE galaxystorycat SET unlockQuest = 2 WHERE galaxystoryCat_ID = @cat;

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 4, 'Station Registry', '', 'A registry terminal blinks beside the plaza clock. Every pilot on Battle Station Alpha has a file, and yours is still blank.', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystory WHERE galaxystoryCat_ID = @cat);
INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 4, 'Station Registry', 'Registry Terminal', 'Please confirm your appearance and your strengths. Your file will be issued once you are done.', 0
FROM DUAL WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 1;
SET @last := (SELECT galaxystory_ID FROM galaxystory WHERE galaxystoryCat_ID = @cat ORDER BY galaxystory_ID DESC LIMIT 1);

INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @last, 1, 'Create your character', '', 5 FROM DUAL
WHERE (SELECT COUNT(*) FROM galaxystory WHERE galaxystoryCat_ID = @cat) = 2
  AND NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @last);

-- Story chapter "First Mission" (opens after "Station Registry"): a mission giver explores the UnderStation with the new character.
-- 1) galaxystory.speakerCard = a card whose picture (DATA/CARD/<id>_tn.jpg) is the speaker's portrait next to the text (0 = none).
-- 2) galaxystory.originOnly = the background (galaxyorigin_ID) a scene is for: 0 = everyone, -1 = every background that has no scene of its own
--    in that chapter (the fallback). Bounty Hunter (2) -> Zeros (card 6), Arena Fighter (6) -> Cyklops (card 8), Soldier (10) -> Bayton (card 14,
--    class HeavyTrooper). The other backgrounds get the fallback notice until their mission giver is chosen.
-- 3) The chapter: galaxystorycat.unlockQuest = 3 (opens when "Station Registry" is finished). Its last scene has one pick, "Accept the mission".
SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galaxystory' AND COLUMN_NAME = 'originOnly');
SET @sql := IF(@col = 0, 'ALTER TABLE `galaxystory` ADD COLUMN `speakerCard` int(10) NOT NULL DEFAULT 0, ADD COLUMN `originOnly` int(10) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

INSERT INTO galaxystorycat (active, Title, Descr, unlockQuest)
SELECT b'1', 'First Mission', '', 3 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'First Mission');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'First Mission' ORDER BY galaxystoryCat_ID LIMIT 1);
UPDATE galaxystorycat SET unlockQuest = 3 WHERE galaxystoryCat_ID = @cat;

-- every scene is added once (the text identifies it), in the order they are played
INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, speakerCard, originOnly, Descr, replyToChoice_ID)
SELECT b'1', @cat, 5, 'First Mission', t.speaker, t.card, t.origin, t.descr, 0
FROM (
  SELECT 1 AS ord, '' AS speaker, 0 AS card, 0 AS origin, 'Your file is in the system and the station has already noticed. A message lands on your wrist-comm: a job is waiting for a new arrival.' AS descr
  UNION SELECT 2, 'Zeros', 6, 2, 'So you are the new Bounty Hunter. I am Zeros. On this station the best jobs go to whoever shows up first, and you just did.'
  UNION SELECT 3, 'Zeros', 6, 2, 'There is a lead in the <b>UnderStation</b>, the old levels under our feet. Go down, <b>explore</b> it and tell me what is moving down there.'
  UNION SELECT 4, 'Cyklops', 8, 6, 'Another fighter out of the arenas? I am Cyklops, B-Sec. The levels under the station, the <b>UnderStation</b>, have been acting up and my officers are stretched thin.'
  UNION SELECT 5, 'Cyklops', 8, 6, 'You know how to take a hit. Go down, <b>explore</b> the UnderStation and report what you find.'
  UNION SELECT 6, 'Bayton', 14, 10, 'A soldier, are you? Good. Stand easy. Orders have been scarce around here, so I will give you one myself.'
  UNION SELECT 7, 'Bayton', 14, 10, 'Something is stirring in the <b>UnderStation</b>, below the station. Go down, <b>explore</b> it and report back to me.'
  UNION SELECT 8, '', 0, -1, 'The message is a plain mission notice with no name on it: <b>explore the UnderStation</b>, the old levels under the station, and report what you find.'
) t
WHERE NOT EXISTS (SELECT 1 FROM galaxystory g WHERE g.galaxystoryCat_ID = @cat AND g.Descr = t.descr)
ORDER BY t.ord;

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, speakerCard, originOnly, Descr, replyToChoice_ID)
SELECT b'1', @cat, 5, 'First Mission', '', 0, 0,
  '<b>Mission:</b> explore the <b>UnderStation</b>. You will find it under <b>Activities</b> in the Story page. You need at least <b>3 characters</b> to go down.', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystory g WHERE g.galaxystoryCat_ID = @cat AND g.Descr LIKE '<b>Mission:</b>%');
SET @last := (SELECT galaxystory_ID FROM galaxystory WHERE galaxystoryCat_ID = @cat ORDER BY galaxystory_ID DESC LIMIT 1);

INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText)
SELECT @last, 1, 'Accept the mission', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @last);

-- Story chapter "The UnderStation" (opens after "First Mission"): a short intro, then Floor 0, a tutorial floor played in a popup.
-- 1) gunderstory: where the player is on Floor 0 (posRow 0 = top, with the elevator, 2 = bottom, the entrance) and what each scanned room held (JSON).
-- 2) The Codex entry "UnderStation Intel" (category Intel) with 3 more tier texts, filled by the shards the scans find (like Deep Space Intel).
-- 3) The chapter: galaxystorycat.unlockQuest = 4. Its last scene has one pick with stationArea = 6, which opens the Floor 0 popup instead of answering;
--    reaching the elevator with at least 3 characters finishes the chapter.
CREATE TABLE IF NOT EXISTS `gunderstory` (
  `spiritmanager_ID` int(11) NOT NULL,
  `posRow` tinyint(4) NOT NULL DEFAULT 2,
  `scans` text NULL,
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`spiritmanager_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, 1, 'UnderStation Intel', 'The service levels under Battle Station Alpha were sealed long ago. Every room you scan down there adds a little to what we know about them.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'UnderStation Intel');
SET @root := (SELECT `galaxylore_ID` FROM `galaxylore` WHERE `Title` = 'UnderStation Intel' ORDER BY `galaxylore_ID` LIMIT 1);

INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, @root, 2, 'UnderStation Intel: Dead Rooms', 'Most rooms are stripped bare. Whoever left in a hurry took what mattered and locked the lifts behind them.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'UnderStation Intel: Dead Rooms');
INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, @root, 3, 'UnderStation Intel: Still Powered', 'The corridors are dark, yet the elevators still have power. Something down there is keeping the lights alive for someone.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'UnderStation Intel: Still Powered');
INSERT INTO `galaxylore` (`Active`, `galaxylorecat_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`)
SELECT 1, 1, @root, 4, 'UnderStation Intel: Lower Floors', 'The deeper floors are not on any plan of the station. They were dug later, by hands that never signed the blueprints.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `galaxylore` WHERE `Title` = 'UnderStation Intel: Lower Floors');

INSERT INTO galaxystorycat (active, Title, Descr, unlockQuest)
SELECT b'1', 'The UnderStation', '', 4 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM galaxystorycat WHERE Title = 'The UnderStation');
SET @cat := (SELECT galaxystoryCat_ID FROM galaxystorycat WHERE Title = 'The UnderStation' ORDER BY galaxystoryCat_ID LIMIT 1);
UPDATE galaxystorycat SET unlockQuest = 4 WHERE galaxystoryCat_ID = @cat;

INSERT INTO galaxystory (Active, galaxystoryCat_ID, Tier, Title, speakerName, Descr, replyToChoice_ID)
SELECT b'1', @cat, 6, 'The UnderStation', '', t.descr, 0
FROM (
  SELECT 1 AS ord, 'The <b>UnderStation</b> is a maze of service levels sealed under Battle Station Alpha. Nobody has mapped it in years.' AS descr
  UNION SELECT 2, 'Every floor is a <b>3x3 grid</b>. You walk the <b>middle corridor</b> and <b>scan</b> the rooms on each side. Use the <b>elevator</b> at the top to go deeper.'
  UNION SELECT 3, 'Floor 0 is quiet: <b>no enemies</b>. Take your time and learn how it works.'
) t
WHERE NOT EXISTS (SELECT 1 FROM galaxystory g WHERE g.galaxystoryCat_ID = @cat AND g.Descr = t.descr)
ORDER BY t.ord;
SET @last := (SELECT galaxystory_ID FROM galaxystory WHERE galaxystoryCat_ID = @cat ORDER BY galaxystory_ID DESC LIMIT 1);

INSERT INTO galaxystorychoice (galaxystory_ID, Active, btText, fcnText, stationArea)
SELECT @last, 1, 'Go down to Floor 0', '', 6 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM galaxystorychoice WHERE galaxystory_ID = @last);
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

-- ============ bibbage_questions ============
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

