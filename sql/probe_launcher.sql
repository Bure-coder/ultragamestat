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
