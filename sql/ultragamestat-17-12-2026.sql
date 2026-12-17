-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 06:58 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ultragamestat`
--

-- --------------------------------------------------------

--
-- Table structure for table `blockmaterial`
--

CREATE TABLE `blockmaterial` (
  `blockMaterial_ID` int(11) NOT NULL,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `Title` varchar(255) NOT NULL,
  `mapColor` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `blockmaterial`
--

INSERT INTO `blockmaterial` (`blockMaterial_ID`, `active`, `Title`, `mapColor`) VALUES
(1, b'1', 'Grass', '6fb063'),
(2, b'1', 'Dirt', '904e0a'),
(3, b'1', 'Stone', 'b7b7b7'),
(4, b'1', 'Water', '3c78d8'),
(5, b'1', 'Sand', 'fff2cc'),
(6, b'1', 'Forest', '38761d');

-- --------------------------------------------------------

--
-- Table structure for table `damagetype`
--

CREATE TABLE `damagetype` (
  `damagetype_ID` int(11) NOT NULL,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `damageName` varchar(255) NOT NULL,
  `pierceRatio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `damagetype`
--

INSERT INTO `damagetype` (`damagetype_ID`, `active`, `damageName`, `pierceRatio`) VALUES
(1, b'1', 'Bio', 35),
(2, b'1', 'Blast', 15),
(3, b'1', 'Bolt', 20),
(4, b'1', 'Chain', 20),
(5, b'1', 'Direct', 100),
(6, b'1', 'Beam', 30),
(7, b'1', 'Shrapnel', 50),
(8, b'1', 'Blaze', 25),
(9, b'1', 'Heavy Round', 55),
(10, b'1', 'Laz', 10),
(11, b'1', 'Lava', 75),
(12, b'1', 'Molecular', 60),
(13, b'1', 'Particule', 35),
(14, b'1', 'Physical', 1),
(15, b'1', 'Piercing', 80),
(16, b'1', 'Plasma', 65),
(17, b'1', 'Power', 40),
(18, b'1', 'Bullet', 15),
(19, b'1', 'Biotic', 95),
(20, b'1', 'Toxic', 70);

-- --------------------------------------------------------

--
-- Table structure for table `gactivityjctmanager`
--

CREATE TABLE `gactivityjctmanager` (
  `gactivityjctmanager_ID` int(11) NOT NULL,
  `galaxyactivity_ID` int(10) NOT NULL,
  `galaxyactivitystep_ID` int(10) NOT NULL,
  `spiritmanager_ID` int(10) NOT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `progressLvl` int(10) NOT NULL DEFAULT 1,
  `intelLvl` int(10) NOT NULL DEFAULT 0,
  `complete` bit(1) NOT NULL DEFAULT b'0',
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateEdit` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateCompleted` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gactivityjctmanager`
--

INSERT INTO `gactivityjctmanager` (`gactivityjctmanager_ID`, `galaxyactivity_ID`, `galaxyactivitystep_ID`, `spiritmanager_ID`, `tierLevel`, `progressLvl`, `intelLvl`, `complete`, `DateAdded`, `DateEdit`, `DateCompleted`) VALUES
(2, 9, 1, 7, 2, 5, 0, b'1', '2026-03-21 03:12:45', '2026-03-21 20:02:04', '2026-03-21 20:02:04'),
(3, 11, 3, 7, 1, 1, 0, b'0', '2026-03-21 03:37:55', '2026-03-21 03:37:55', NULL),
(4, 9, 2, 7, 2, 1, 0, b'0', '2026-03-21 18:17:35', '2026-03-21 18:17:35', NULL),
(5, 11, 3, 3, 1, 1, 0, b'1', '2026-03-21 23:27:24', '2026-03-21 23:31:37', '2026-03-21 23:31:37'),
(6, 9, 1, 3, 1, 1, 0, b'0', '2026-03-24 16:23:03', '2026-03-24 16:23:03', NULL),
(8, 9, 1, 5, 1, 1, 0, b'0', '2026-03-24 17:00:31', '2026-03-24 17:00:31', NULL),
(9, 11, 3, 5, 1, 1, 0, b'1', '2026-03-24 17:19:18', '2026-03-24 17:20:02', '2026-03-24 17:20:02'),
(11, 9, 2, 5, 1, 1, 0, b'0', '2026-03-24 17:22:28', '2026-03-24 17:22:28', NULL),
(13, 12, 4, 7, 1, 1, 0, b'1', '2026-03-27 21:23:18', '2026-03-27 22:31:13', '2026-03-27 22:31:13'),
(14, 12, 4, 3, 1, 1, 0, b'0', '2026-03-29 02:03:57', '2026-03-29 02:03:57', NULL),
(15, 12, 5, 7, 1, 1, 0, b'0', '2026-04-07 01:58:39', '2026-04-07 01:58:39', NULL),
(16, 11, 3, 4, 1, 1, 0, b'0', '2026-04-19 19:54:48', '2026-04-19 19:54:48', NULL),
(17, 12, 4, 4, 1, 1, 0, b'0', '2026-04-19 20:00:09', '2026-04-19 20:00:09', NULL),
(18, 13, 5, 4, 1, 1, 0, b'0', '2026-04-19 20:00:41', '2026-04-19 20:00:41', NULL),
(19, 9, 1, 4, 1, 5, 0, b'1', '2026-04-19 20:00:50', '2026-04-19 20:01:16', '2026-04-19 20:01:16'),
(20, 17, 6, 7, 1, 1, 0, b'0', '2026-05-24 19:53:47', '2026-05-24 19:53:47', NULL),
(21, 18, 7, 7, 1, 1, 0, b'0', '2026-06-28 20:03:50', '2026-06-28 20:03:50', NULL),
(22, 12, 4, 5, 1, 1, 0, b'0', '2026-07-23 18:27:24', '2026-07-23 18:27:24', NULL),
(23, 9, 1, 11, 1, 1, 0, b'0', '2026-12-05 00:11:53', '2026-12-05 00:11:53', NULL),
(24, 11, 3, 11, 1, 1, 0, b'0', '2026-12-05 01:34:03', '2026-12-05 01:34:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `galaxyactivity`
--

CREATE TABLE `galaxyactivity` (
  `galaxyactivity_ID` int(10) NOT NULL,
  `parent_ID` int(10) NOT NULL DEFAULT 0,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `lstOrder` int(10) NOT NULL DEFAULT 999,
  `title` varchar(255) NOT NULL,
  `descr` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxyactivity`
--

INSERT INTO `galaxyactivity` (`galaxyactivity_ID`, `parent_ID`, `active`, `lstOrder`, `title`, `descr`) VALUES
(1, 0, b'1', 1, 'Story', ''),
(2, 0, b'1', 2, 'Bounty', ''),
(3, 0, b'1', 999, 'Activities', ''),
(4, 0, b'1', 999, 'Battle', ''),
(5, 0, b'1', 999, 'Survey', ''),
(6, 0, b'1', 999, 'Mini Games', ''),
(7, 0, b'1', 999, 'Research', ''),
(8, 0, b'1', 999, 'Explore', ''),
(9, 5, b'1', 999, 'Survey Quest', 'Answer branching survey questions to gather data and intel.'),
(10, 5, b'1', 999, 'Ranking Surveys', 'Spend tokens to rank your favorite choices and gain influence.'),
(11, 5, b'1', 999, 'Clan Feud', 'Guess the most popular survey answer to win the most points!'),
(12, 5, b'1', 999, 'Bibbage', 'A Bluffing trivia game where players try to fool eacher other with their anwsers.'),
(13, 5, b'1', 999, 'Sketcher', 'A drawing game where players try to guess what the others had to draw.'),
(14, 4, b'1', 999, 'Battle Cards', 'Play random cards from your deck in order to defeat your opponent\'s cards.'),
(15, 4, b'1', 999, 'Strike Team', 'Make a 3 character Strike Team to fight other teams'),
(16, 4, b'1', 999, 'Guild Raid', 'Fight against raid bosses and defeat them along with your guildmates.'),
(17, 5, b'1', 999, 'Trivia Master', 'Answer increasingly difficult trivia questions until you run out of lives and climb the ladder to become the Trivia Master!'),
(18, 4, b'1', 999, 'UnderStation', 'Fight enemies and explore the depths of the UnderStation.');

-- --------------------------------------------------------

--
-- Table structure for table `galaxyactivitystep`
--

CREATE TABLE `galaxyactivitystep` (
  `galaxyactivitystep_ID` int(10) NOT NULL,
  `galaxyactivity_ID` int(10) NOT NULL DEFAULT 0,
  `surveyCat_ID` int(10) NOT NULL DEFAULT 0,
  `surveyType_ID` int(10) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `listOrder` int(11) DEFAULT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `minProgress` int(10) NOT NULL DEFAULT 0,
  `maxProgress` int(10) NOT NULL DEFAULT 1,
  `title` varchar(255) NOT NULL,
  `descr` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxyactivitystep`
--

INSERT INTO `galaxyactivitystep` (`galaxyactivitystep_ID`, `galaxyactivity_ID`, `surveyCat_ID`, `surveyType_ID`, `Active`, `listOrder`, `tierLevel`, `minProgress`, `maxProgress`, `title`, `descr`) VALUES
(1, 9, 1, 1, b'1', NULL, 1, 3, 5, 'Survey Quest - Tier 1', 'Answer 3 of 5 surveys to unlock the next tier.'),
(2, 9, 1, 1, b'1', NULL, 2, 4, 8, 'Survey Quest - Tier 2', 'Answer 5 of 8 surveys to unlock the next tier.'),
(3, 11, 4, 2, b'1', NULL, 1, 0, 1, 'Clan Feud - Game 1 (Practice)', 'Choose one of the 3 questions below<br>\r\nTry to guess the most popular survey answer to get the most points.<br>\r\nThe game ends after 3 misses.'),
(4, 12, 9, 1, b'1', NULL, 1, 0, 1, 'Bibbage - Game 1 (Practice)', 'Write a believable fake answers to fill in the blanks in the question:'),
(5, 13, 0, 1, b'1', NULL, 1, 0, 1, 'Sketcher - Game 1', 'Draw this: Someone surfing a volcano'),
(6, 17, 10, 1, b'1', NULL, 1, 0, 1, 'Trivia Master - Tier 1', 'Answer trivia questions until you run out of lives to climb the ladder and become the Trivia Master!'),
(7, 18, 11, 1, b'1', NULL, 1, 0, 1, 'UnderStation', '');

-- --------------------------------------------------------

--
-- Table structure for table `galaxycard`
--

CREATE TABLE `galaxycard` (
  `galaxycard_ID` int(10) NOT NULL,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `cardName` varchar(255) NOT NULL,
  `className` varchar(255) NOT NULL,
  `perkActivation` varchar(255) NOT NULL,
  `perk` varchar(255) NOT NULL,
  `galaxyFaction_ID` int(10) NOT NULL DEFAULT 0,
  `Cost` int(10) NOT NULL,
  `Dmg` int(10) NOT NULL,
  `galaxyCardSet_ID` int(10) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxycard`
--

INSERT INTO `galaxycard` (`galaxycard_ID`, `active`, `tierLevel`, `cardName`, `className`, `perkActivation`, `perk`, `galaxyFaction_ID`, `Cost`, `Dmg`, `galaxyCardSet_ID`) VALUES
(1, b'1', 4, 'Arkturus', 'TechCrusader', '', 'Freeze target for 1 turn', 0, 2, 2, 1),
(2, b'1', 1, 'Neon', 'CyBorg', '', 'Speed Strike', 0, 1, 1, 1),
(3, b'1', 1, 'Megarms', 'CyBrawler', '', 'Armor +1', 0, 2, 1, 1),
(4, b'1', 2, 'Leon', 'BeastKnight', 'First Turn', 'Power +2', 0, 3, 2, 1),
(5, b'1', 2, 'Scrappy', 'Scav Grunt', 'Before Turn', 'Shield adjacent ally +1', 0, 2, 1, 1),
(6, b'1', 3, 'Zeros', 'BountyHunter', '', 'Disable target\'s Shields', 0, 2, 1, 1),
(7, b'1', 3, 'Asha', 'Pyro', '', '2x Damage Vs Armor', 0, 2, 1, 1),
(8, b'1', 1, 'Cyklops', 'CyWarrior', '', 'Range +1', 0, 2, 1, 1),
(9, b'1', 4, 'Zara', 'TechRogue', '', 'Shield Boost +2 for 1 turn', 0, 3, 2, 1),
(10, b'1', 3, 'Thoroulde', 'HellGuard', '', 'Critical chance 50%, Slow Strike', 0, 3, 2, 1),
(11, b'1', 5, 'Dismas', 'VoidRider', '', 'Speed +3', 0, 2, 2, 1),
(12, b'1', 1, 'Sera', 'CyberMaiden', '', 'Create a HoloDecoy', 0, 1, 1, 1),
(13, b'1', 3, 'Brain', 'Exomancer', '', 'Front Row Shield +1', 0, 3, 2, 1),
(14, b'1', 1, 'Bayton', 'HeavyTrooper', '', '', 0, 2, 3, 1),
(15, b'1', 3, 'Dex', 'TechCrusader', '', 'Piercing Rounds', 0, 2, 1, 1),
(16, b'1', 3, 'Villon', '', '', '', 0, 2, 1, 1),
(17, b'1', 4, 'Falaiz', '', '', '', 0, 2, 1, 1),
(18, b'1', 2, 'Reyno', '', '', '', 0, 2, 2, 1),
(19, b'1', 2, 'Brolar', 'Heliomancer', '', '', 0, 2, 1, 1),
(20, b'1', 5, 'Sune', 'Heliomancer', '', '', 0, 3, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `galaxycardbattle`
--

CREATE TABLE `galaxycardbattle` (
  `galaxycardbattle_ID` int(11) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `battleStatus` int(11) NOT NULL DEFAULT 1,
  `challenger_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxycard_ID` int(11) NOT NULL DEFAULT 0,
  `winningManager_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `galaxycardbattle`
--

INSERT INTO `galaxycardbattle` (`galaxycardbattle_ID`, `active`, `battleStatus`, `challenger_ID`, `spiritmanager_ID`, `galaxycard_ID`, `winningManager_ID`, `DateCreated`, `DateEdit`) VALUES
(1, 1, 3, 7, 5, 3, 3, '2025-12-02 19:44:29', '2026-03-08 23:48:32'),
(2, 1, 3, 7, 1, 14, 14, '2025-12-02 19:44:48', '2026-03-08 23:53:20'),
(3, 1, 3, 7, 2, 4, 4, '2025-12-02 19:48:34', '2026-03-08 23:54:55'),
(4, 1, 1, 2, 1, 0, 0, '2025-12-04 12:13:32', '2026-01-29 15:56:52'),
(5, 1, 1, 2, 5, 0, 0, '2025-12-21 12:59:09', '2026-01-29 15:56:52'),
(6, 1, 1, 4, 1, 0, 0, '2025-12-21 14:33:04', '2026-01-29 15:56:52'),
(7, 1, 1, 4, 1, 0, 0, '2025-12-21 14:33:24', '2026-01-29 15:56:52'),
(8, 1, 1, 3, 5, 0, 0, '2025-12-21 18:52:20', '2026-01-29 15:56:52'),
(9, 1, 1, 2, 5, 0, 0, '2025-12-22 12:10:12', '2026-01-29 15:56:52'),
(10, 1, 1, 2, 7, 0, 0, '2025-12-22 12:10:16', '2026-01-29 15:56:52'),
(11, 1, 1, 2, 4, 0, 0, '2025-12-22 12:10:34', '2026-01-29 15:56:52'),
(12, 1, 1, 2, 4, 0, 0, '2025-12-22 12:10:40', '2026-01-29 15:56:52'),
(13, 1, 1, 2, 1, 0, 0, '2025-12-22 12:10:51', '2026-01-29 15:56:52'),
(14, 1, 1, 2, 5, 0, 0, '2025-12-22 12:10:56', '2026-01-29 15:56:52'),
(15, 1, 1, 2, 1, 0, 0, '2025-12-22 12:11:01', '2026-01-29 15:56:52'),
(16, 1, 1, 2, 7, 0, 0, '2025-12-22 12:11:03', '2026-01-29 15:56:52'),
(17, 1, 1, 2, 3, 0, 0, '2025-12-22 12:11:07', '2026-01-29 15:56:52'),
(18, 1, 1, 2, 3, 0, 0, '2025-12-22 12:11:11', '2026-01-29 15:56:52'),
(19, 1, 1, 2, 12, 0, 0, '2025-12-22 12:11:14', '2026-01-29 15:56:52'),
(20, 1, 1, 14, 1, 0, 0, '2026-01-05 17:25:49', '2026-01-29 15:56:52'),
(21, 1, 1, 14, 1, 0, 0, '2026-01-05 17:26:08', '2026-01-29 15:56:52'),
(22, 1, 1, 14, 1, 0, 0, '2026-01-05 17:26:12', '2026-01-29 15:56:52'),
(23, 1, 1, 14, 1, 0, 0, '2026-01-05 17:26:16', '2026-01-29 15:56:52'),
(24, 1, 1, 14, 12, 0, 0, '2026-01-05 17:26:20', '2026-01-29 15:56:52'),
(25, 1, 1, 14, 5, 0, 0, '2026-01-05 17:26:23', '2026-01-29 15:56:52'),
(26, 1, 1, 14, 12, 0, 0, '2026-01-05 17:26:27', '2026-01-29 15:56:52'),
(27, 1, 1, 14, 10, 0, 0, '2026-01-05 17:26:30', '2026-01-29 15:56:52'),
(28, 1, 3, 7, 3, 2, 7, '2026-01-20 15:45:43', '2026-03-08 23:49:00'),
(41, 1, 3, 7, 5, 12, 0, '2026-03-10 14:36:14', '2026-03-10 14:38:14'),
(42, 1, 3, 7, 5, 14, 7, '2026-03-10 14:53:59', '2026-03-10 15:02:33'),
(43, 1, 3, 7, 5, 5, 7, '2026-03-10 17:13:25', '2026-03-10 17:14:12'),
(44, 1, 3, 7, 5, 4, 7, '2026-03-19 16:35:32', '2026-03-19 16:35:52'),
(46, 1, 3, 7, 5, 4, 0, '2026-12-03 00:53:07', '2026-12-09 20:27:31'),
(47, 1, 3, 7, 5, 19, 0, '2026-12-09 20:28:47', '2026-12-09 20:30:06'),
(48, 1, 3, 7, 5, 5, 7, '2026-12-09 20:30:09', '2026-12-09 20:30:46'),
(49, 1, 3, 7, 5, 4, 7, '2026-12-10 14:31:19', '2026-12-16 20:09:01'),
(50, 1, 3, 7, 11, 5, 7, '2026-12-16 20:51:55', '2026-12-16 20:52:22'),
(51, 1, 3, 7, 11, 19, 7, '2026-12-16 20:52:28', '2026-12-16 20:52:58');

-- --------------------------------------------------------

--
-- Table structure for table `galaxycardset`
--

CREATE TABLE `galaxycardset` (
  `galaxyCardSet_ID` int(10) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(20) NOT NULL DEFAULT '',
  `releaseOrder` int(10) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxycardset`
--

INSERT INTO `galaxycardset` (`galaxyCardSet_ID`, `Active`, `Name`, `Abrv`, `releaseOrder`) VALUES
(1, b'1', 'BattleCard First Edition', 'BC1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `galaxyfaction`
--

CREATE TABLE `galaxyfaction` (
  `galaxyfaction_ID` int(255) NOT NULL,
  `Parent_ID` int(10) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `tierRank` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxyfaction`
--

INSERT INTO `galaxyfaction` (`galaxyfaction_ID`, `Parent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `tierRank`) VALUES
(1, 0, b'1', 'The Galactic Order', 'TGO', 1, 'SS'),
(2, 1, b'1', 'PeaceKeepers', 'PK', 1, 'A'),
(3, 1, b'1', 'WarMechs', 'WM', 1, 'AA'),
(4, 1, b'1', 'WarDrones', 'WD', 1, 'B'),
(5, 1, b'1', 'Shock Troopers', 'ST', 1, 'A'),
(6, 1, b'1', 'X-Company', 'XC', 1, 'A'),
(7, 1, b'1', 'Seeker Swarms', 'SSW', 1, 'AAA'),
(8, 1, b'1', 'LightKeepers', 'LK', 1, 'AA'),
(9, 1, b'1', 'Aetherians', 'AE', 1, 'AA'),
(10, 0, b'1', 'The Arcane Collective', 'AC', 1, 'S'),
(11, 10, b'1', 'Quantumancers', 'QM', 1, 'AAA'),
(12, 10, b'1', 'FarSight', 'FS', 1, 'AA'),
(13, 10, b'1', 'GW', 'GW', 1, 'A'),
(14, 10, b'1', 'Enforcers', 'ENF', 1, 'B'),
(15, 10, b'1', 'NovaKor', 'NK', 1, 'BBB'),
(16, 0, b'1', 'Drauids', 'DRD', 1, 'S'),
(17, 16, b'1', 'Saviours', 'SV', 1, 'AA'),
(18, 16, b'1', 'Chaos Angels', 'CA', 1, 'A'),
(19, 16, b'1', 'Beast Lords', 'BL', 1, 'AA'),
(20, 16, b'1', 'Black Beasts', 'BB', 1, 'A'),
(21, 16, b'1', 'ShieldBearers', 'SB', 1, 'B'),
(22, 0, b'1', 'Altered Alliance', 'A3', 1, 'AAA'),
(23, 22, b'1', 'Ascended', 'ASD', 1, 'AA'),
(24, 22, b'1', 'Augmented', 'AGM', 1, 'BB'),
(25, 22, b'1', 'Awoken', 'AW', 1, '?'),
(26, 22, b'1', 'Demihumans', 'DH', 1, 'B'),
(27, 22, b'1', 'Beastly', 'BST', 1, 'BBB'),
(28, 22, b'1', 'Mutants', 'MT', 1, 'A'),
(29, 22, b'1', 'Cy', 'Cy', 1, 'AA'),
(30, 0, b'1', 'Voiders', 'VD', 1, 'AAA'),
(31, 30, b'1', 'Scavs', 'SCV', 1, 'A'),
(32, 30, b'1', 'BlueVoid', 'BV', 1, 'A'),
(33, 30, b'1', 'BloodReign', 'BR', 1, 'BB'),
(34, 30, b'1', 'Reavers', 'RV', 1, 'BB'),
(35, 30, b'1', 'Omega Ogres', 'OMGR', 1, 'A'),
(36, 30, b'1', 'ArexClan', 'ARX', 1, 'C'),
(37, 0, b'1', 'The Gem Dynasty', 'GD', 1, 'AAA'),
(38, 37, b'1', 'IceTek', 'ITK', 1, 'A'),
(39, 37, b'1', 'Emberers', 'EMBR', 1, 'A'),
(40, 37, b'1', 'EarthClan', 'EC', 1, 'A'),
(41, 37, b'1', 'Kazai', 'KZ', 1, 'A'),
(42, 0, b'1', 'Synths', 'STS', 1, 'S'),
(43, 42, b'1', 'Rogai', 'RG', 1, 'B'),
(44, 42, b'1', 'Rogue Hunters', 'RGH', 1, 'BB'),
(45, 42, b'1', 'RogueSpawn', 'RSW', 1, '?'),
(46, 42, b'1', 'Daemons', 'DAE', 1, 'A'),
(47, 42, b'1', 'The Divine Code', 'TDC', 1, 'AA');

-- --------------------------------------------------------

--
-- Table structure for table `galaxyjob`
--

CREATE TABLE `galaxyjob` (
  `galaxyJob_ID` int(255) NOT NULL,
  `galaxyworld_ID` int(10) NOT NULL DEFAULT 0,
  `Parent_ID` int(10) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `descr` text NOT NULL,
  `bonus` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxyjob`
--

INSERT INTO `galaxyjob` (`galaxyJob_ID`, `galaxyworld_ID`, `Parent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `descr`, `bonus`) VALUES
(1, 0, 0, b'1', 'VoidSalvage', 'VS', 1, 'Salvage parts of destroyed Starships floating in the void or explore wrecks to bring back precious cargo', 'OuterRim Intel +10%'),
(2, 0, 1, b'1', 'TombWorld Salvage', 'TWS', 2, 'Technomancers are looking to train new recruits for a dangerous expedition on a remote frozen TombWorld planet.', ''),
(3, 0, 1, b'1', 'TombWorld Dig', 'TWD', 1, 'Digging contracts on the frozen TombWorld Aurelia', ''),
(4, 1, 1, b'1', 'Golra BureCraft', 'GBC', 1, 'MinePeon is opening new mining contracts in their Golra harvesting zone and is looking for drone operators.', ''),
(5, 0, 0, b'1', 'DesertWorld Dig', 'DWD', 3, 'TeraCorp is contracting drones to harvest sand on an inhabited DesertWorld in a remote corner of O-Q2S2', 'Exo-Space Intel +10%'),
(6, 0, 5, b'1', 'Barrens Bunktropolis', 'BBK', 1, 'FarSight\'s top researchers created a shield underground city in the wastelands of BarrenPrime to study and reverse the effects of super radiations. They need workers to build new bunkers further in the wastelands where the radiation is stronger.', ''),
(7, 0, 5, b'1', 'Golra Forest Recon', 'GFR', 1, 'Scout the Golra Forest for intel of possible new dig sites and evaluate threat level.', ''),
(8, 0, 5, b'1', 'RedRock Recon', 'RR', 2, 'All contact has been lost with the RedRock Outpost in the TZ system. Gather any intel available on the situation', ''),
(9, 0, 0, b'1', 'Diafor Quest', 'DQ', 3, '', 'InnerRim Intel +10%'),
(10, 0, 9, b'1', 'Thazuruta Dust Outpost', 'TDO', 2, '', ''),
(11, 0, 9, b'1', 'Barrens City Trade', 'BCT', 3, 'The StarGuilds faction is investing in the Barrens City Trade with plans to rebuild the once vibrant StarRail trade network.', ''),
(12, 0, 9, b'1', 'UnderStation Turf War', 'USTW', 1, 'A GW Bounty Hunter with a large bounty on his head needs an extraction from the UnderStation', '');

-- --------------------------------------------------------

--
-- Table structure for table `galaxyjobsupport`
--

CREATE TABLE `galaxyjobsupport` (
  `galaxyJobSupport_ID` int(10) NOT NULL,
  `galaxyJob_ID` int(10) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `tokenNb` int(11) NOT NULL,
  `supportNb` int(10) NOT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxyjobsupport`
--

INSERT INTO `galaxyjobsupport` (`galaxyJobSupport_ID`, `galaxyJob_ID`, `spiritmanager_ID`, `tokenNb`, `supportNb`, `DateAdded`, `DateEdit`) VALUES
(1, 12, 7, 2, 2, '2025-01-02 15:05:54', '2025-07-25 12:15:17'),
(2, 1, 7, 4, 4, '2025-01-02 15:05:54', '2026-03-02 19:12:00'),
(3, 3, 7, 3, 3, '2025-01-02 15:05:54', '2026-03-06 15:12:34'),
(8, 4, 4, 1, 1, '2025-01-02 15:05:54', '2025-01-02 15:05:54'),
(9, 3, 4, 1, 1, '2025-01-02 15:05:54', '2025-01-02 15:05:54'),
(10, 1, 4, 1, 1, '2025-01-02 15:05:54', '2025-01-02 15:05:54'),
(13, 6, 4, 1, 1, '2025-01-02 15:05:54', '2025-01-02 15:05:54'),
(15, 4, 7, 1, 1, '2025-01-02 16:37:11', '2025-01-02 16:37:11');

-- --------------------------------------------------------

--
-- Table structure for table `galaxyloot`
--

CREATE TABLE `galaxyloot` (
  `galaxyloot_ID` int(255) NOT NULL,
  `galaxylootcat_ID` int(10) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxyloot`
--

INSERT INTO `galaxyloot` (`galaxyloot_ID`, `galaxylootcat_ID`, `Active`, `Name`, `Abrv`, `tierLevel`) VALUES
(1, 0, b'1', 'Rock', 'R', 1),
(2, 1, b'1', 'Random T1 Card Shard', 'RT1-Card', 1);

-- --------------------------------------------------------

--
-- Table structure for table `galaxylootbox`
--

CREATE TABLE `galaxylootbox` (
  `galaxylootbox_ID` int(11) NOT NULL,
  `galaxylootboxCat_ID` int(11) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `nbHour` int(11) NOT NULL DEFAULT 24,
  `lootAmount` int(11) NOT NULL DEFAULT 0,
  `minCredit` int(11) NOT NULL DEFAULT 0,
  `maxCredit` int(11) NOT NULL DEFAULT 0,
  `galaxytokentype_ID` int(11) NOT NULL DEFAULT 0,
  `hidden` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxylootbox`
--

INSERT INTO `galaxylootbox` (`galaxylootbox_ID`, `galaxylootboxCat_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `nbHour`, `lootAmount`, `minCredit`, `maxCredit`, `galaxytokentype_ID`, `hidden`) VALUES
(1, 1, b'1', 'T1 Card Shard Box', 'T1-CSBX', 1, 24, 2, 0, 0, 0, 0),
(2, 1, b'1', 'T2 Card Shard Box', '', 2, 24, 2, 0, 0, 0, 0),
(3, 2, b'1', 'Token Box', '', 1, 6, 3, 0, 0, 0, 0),
(4, 3, b'1', 'Credit Box', '', 1, 24, 0, 50, 100, 0, 0),
(5, 4, b'1', 'Card Summon Token', '', 1, 24, 1, 0, 0, 5, 0),
(6, 4, b'1', 'Survey Tokens (+3)', '', 1, 6, 3, 0, 0, 3, 0),
(7, 4, b'1', 'Arena Tokens (+3)', '', 1, 6, 1, 0, 0, 2, 1),
(8, 4, b'1', 'BattleSpirit Tokens (+5)', '', 1, 5, 5, 0, 0, 6, 0),
(9, 4, b'1', 'C-Token Box', '', 1, 6, 3, 0, 0, 7, 1),
(10, 4, b'1', 'BattleCard Tokens', '', 1, 6, 1, 0, 0, 9, 1),
(11, 4, b'1', 'Request Tokens (+3)', '', 1, 6, 3, 0, 0, 8, 0);

-- --------------------------------------------------------

--
-- Table structure for table `galaxylore`
--

CREATE TABLE `galaxylore` (
  `galaxylore_ID` int(10) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `galaxylorecat_ID` int(10) NOT NULL,
  `galaxyfaction_ID` int(10) NOT NULL DEFAULT 0,
  `parentLore_ID` int(10) NOT NULL DEFAULT 0,
  `Tier` int(10) NOT NULL DEFAULT 0,
  `Title` varchar(255) NOT NULL,
  `Descr` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxylore`
--

INSERT INTO `galaxylore` (`galaxylore_ID`, `Active`, `galaxylorecat_ID`, `galaxyfaction_ID`, `parentLore_ID`, `Tier`, `Title`, `Descr`) VALUES
(1, b'1', 3, 0, 0, 1, 'Epheria Station', 'An old deep space mining outpost on the very edge of the galaxy, Epheria Station has recently become the largest trading center in the Zephir system. Thanks to a new influx of space miners seeking newly discovered rich minerals and the new management under the NovaKor megacorp.'),
(2, b'1', 3, 0, 0, 1, 'Battle Station Alpha', 'The first nomad space station to openly operate a death battle arena on the very edge of the outer rim, just beyond reach of galactic law.'),
(3, b'1', 3, 0, 0, 1, '(O)mega Station', 'The furthest station still under the protection of galactic law on the edge of the 3rd Quadrant\'s Outer Rim. It is the last stop for all authorized space travel in the system.'),
(4, b'1', 3, 0, 0, 1, 'Planet Thazuruta', 'A small mining colony on a dust world planet in the third quadrant\'s exo-space.'),
(5, b'1', 2, 0, 0, 1, 'Zeros', 'A young but very skilled female bounty hunter with long blond hair wearing a dark blue CyberSuit.'),
(6, b'1', 2, 0, 0, 1, 'Malikwa', 'A Tier 1 recruiter for the Saviours PMC on Battle Station A. Also a firm believer in his mission, he will tell the tale of the Mythical Savior to anyone who’ll listen.'),
(7, b'1', 2, 0, 6, 2, 'Malikwa\'s location', 'He usually hangs out in the plaza or in Waja’s Den, a bar used as a meeting place for the local Saviors.'),
(8, b'1', 2, 0, 0, 1, 'Farwa', 'A new PeaceKeeper recruit working bounties for the local voiders on the side, she is trying to recruit a team on the behalf of a renowned bounty hunter currently hiding on a distant DustWorld.'),
(9, b'1', 2, 0, 0, 1, 'Sheila', 'A missionary for the ShieldBearers, she finds herself far from home in the reaches of dark space, always looking to expand her energy shields arsenal and send home useful tech to help in the war effort.'),
(10, b'1', 1, 0, 0, 1, 'Rogue Planet', 'A mysterious Rogue Planet containing new Top Tier rare metal is rumored to have been discovered far north of (O)mega Station in a dark void outside the Galaxy. '),
(11, b'1', 1, 0, 0, 1, 'Derelict Ship', 'Scanvenger activity detected around an old derelict ship around 30 space NW of the Battle Station'),
(12, b'1', 1, 0, 0, 1, 'Tier 3 Asteroid', 'Large Tier 3 Asteroid spotted around 25 space NW heading towards the Battle Station'),
(13, b'1', 1, 0, 0, 1, 'The Clown', 'Rumors that a bounty hunter named Akmi is performing clown shows under a bridge in the lower levels of the Battle Station are spreading fast from multiple sources.'),
(14, b'1', 1, 0, 0, 1, 'Deep Space Intel', 'Scans of the void between the stars, gathered by probes. Every scan adds a little to what we know about deep space.'),
(15, b'1', 1, 0, 14, 2, 'Deep Space Intel: Drift Lanes', 'Repeated scans show that the void is not empty: drifting rock fields gather along old trade lanes, and the densest ones sit closest to the stations of the Outer Rim.'),
(16, b'1', 1, 0, 14, 3, 'Deep Space Intel: Moved Rock', 'Patterns in the probe data suggest some of the rocks were moved, not scattered. Something large passed through this stretch of space long ago, and the readings it left behind are still fading.'),
(17, b'1', 1, 0, 14, 4, 'Deep Space Intel: The Pulse', 'Cross-checked scans reveal a faint, regular pulse from beyond the edge of the charted galaxy, too steady to be natural. No one has claimed it yet.'),
(18, b'1', 6, 0, 0, 1, 'The Standard Space Calendar', 'Every station, ship and colony keeps the same time: the Standard Space Calendar.\r\n\r\nA day lasts 25 hours. The clock starts at midnight, 00:00, and every month has exactly 30 days.\r\n\r\nThe Star Date under the clock has four numbers: the millennium, the year, the month and the day.'),
(19, b'1', 1, 0, 0, 1, 'UnderStation Intel', 'The service levels under Battle Station Alpha were sealed long ago. Every room you scan down there adds a little to what we know about them.'),
(20, b'1', 1, 0, 19, 2, 'UnderStation Intel: Dead Rooms', 'Most rooms are stripped bare. Whoever left in a hurry took what mattered and locked the lifts behind them.'),
(21, b'1', 1, 0, 19, 3, 'UnderStation Intel: Still Powered', 'The corridors are dark, yet the elevators still have power. Something down there is keeping the lights alive for someone.'),
(22, b'1', 1, 0, 19, 4, 'UnderStation Intel: Lower Floors', 'The deeper floors are not on any plan of the station. They were dug later, by hands that never signed the blueprints.');

-- --------------------------------------------------------

--
-- Table structure for table `galaxylorecat`
--

CREATE TABLE `galaxylorecat` (
  `galaxylorecat_ID` int(10) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxylorecat`
--

INSERT INTO `galaxylorecat` (`galaxylorecat_ID`, `Active`, `Title`) VALUES
(1, b'1', 'Intel'),
(2, b'1', 'Characters'),
(3, b'1', 'Locations'),
(4, b'1', 'Books'),
(5, b'1', 'Factions'),
(6, b'1', 'World building');

-- --------------------------------------------------------

--
-- Table structure for table `galaxymap`
--

CREATE TABLE `galaxymap` (
  `galaxymap_ID` int(255) NOT NULL,
  `galaxyworld_ID` int(10) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `PosX` int(255) NOT NULL,
  `PosY` int(255) NOT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `galaxyStruct_ID` int(10) NOT NULL,
  `galaxyLoot_ID` int(10) NOT NULL,
  `SpiritManager_ID` int(10) NOT NULL,
  `blockMaterial_ID` int(11) NOT NULL DEFAULT 1,
  `digsLeft` int(11) NOT NULL DEFAULT 0,
  `scanned` tinyint(1) NOT NULL DEFAULT 0,
  `minedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxymap`
--

INSERT INTO `galaxymap` (`galaxymap_ID`, `galaxyworld_ID`, `Active`, `PosX`, `PosY`, `tierLevel`, `galaxyStruct_ID`, `galaxyLoot_ID`, `SpiritManager_ID`, `blockMaterial_ID`, `digsLeft`, `scanned`, `minedAt`) VALUES
(1, 0, b'1', 0, 0, 1, 1, 0, 0, 0, 0, 0, NULL),
(2, 0, b'1', 1, 0, 1, 0, 1, 9, 1, 0, 0, NULL),
(3, 0, b'1', 0, 1, 1, 0, 0, 7, 1, 0, 0, NULL),
(4, 0, b'1', -1, 0, 1, 0, 0, 11, 1, 0, 0, NULL),
(5, 0, b'1', 0, -1, 1, 2, 0, 0, 0, 0, 0, NULL),
(6, 0, b'1', 0, 2, 1, 0, 0, 1, 1, 0, 0, NULL),
(7, 0, b'1', 1, 1, 1, 0, 0, 7, 1, 0, 0, NULL),
(8, 0, b'1', -1, 1, 1, 0, 0, 4, 1, 0, 0, NULL),
(9, 0, b'1', 2, 0, 1, 0, 0, 3, 1, 0, 0, NULL),
(10, 0, b'1', -1, 2, 1, 0, 0, 4, 1, 0, 0, NULL),
(11, 0, b'1', 2, 1, 1, 0, 0, 3, 1, 0, 0, NULL),
(12, 0, b'1', -2, 0, 1, 0, 1, 2, 1, 0, 0, NULL),
(13, 0, b'1', 3, 0, 1, 0, 0, 3, 1, 0, 0, NULL),
(14, 0, b'1', 0, 3, 1, 0, 0, 1, 1, 0, 0, NULL),
(15, 0, b'1', -3, 0, 1, 0, 0, 2, 1, 0, 0, NULL),
(16, 0, b'1', -2, 2, 1, 0, 0, 4, 1, 0, 0, NULL),
(17, 0, b'1', -3, 2, 1, 0, 1, 4, 1, 0, 0, NULL),
(18, 0, b'1', -3, -1, 1, 0, 0, 2, 1, 0, 0, NULL),
(19, 0, b'1', -1, 3, 1, 0, 0, 1, 1, 0, 0, NULL),
(20, 1, b'1', 0, 0, 1, 1, 0, 0, 0, 0, 1, NULL),
(21, 1, b'1', 0, -1, 1, 0, 0, 7, 4, 0, 1, NULL),
(22, 1, b'1', 1, 0, 1, 0, 0, 7, 1, 0, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `galaxynews`
--

CREATE TABLE `galaxynews` (
  `galaxynews_ID` int(11) NOT NULL,
  `galaxynewsCat_ID` int(11) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `Title` varchar(255) NOT NULL,
  `Descr` text NOT NULL,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `DatePublished` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxynews`
--

INSERT INTO `galaxynews` (`galaxynews_ID`, `galaxynewsCat_ID`, `active`, `Title`, `Descr`, `DateCreated`, `DatePublished`) VALUES
(1, 1, 1, 'Update Ver. 0.1.1', '<h3>New Stuff</h3> <ul>   <li>Story - Activities     <ul>       <li>Survey Quests and other survey mini games have been regrouped in Activities in the Story section.</li>       <li>New Activities: Clan Feud, Bibbage</li>     </ul>   </li>   <li>New Section: Guild     <ul>       <li>A new Guild section is now in early access for selected players.</li>       <li>Guild Members: A list of all guild members with progress stats, guild role and last active date.</li>       <li>Guild Raid: Fight against bosses along with your guildmates, send a bomb with a cooldown, attack the boss with your units (coming soon).</li>       <li>Guild Stats: Track your guild\'s most popular survey categories and choices with a top players leaderboard for each choice.</li>     </ul>   </li> </ul>', '2026-04-30 19:13:05', '2026-04-30 19:13:05'),
(2, 1, 1, 'Update Ver. Alpha 0.5', '<h3>New Stuff</h3>\r\n<ul>\r\n  <li><b>Galaxy Map:</b> click your drone to choose a direction and explore a new space each turn. Mine rocks you find for <b>credits</b> and Mining experience (a rock can be mined again after 24 hours), and look for intel and the spatial anomaly. The further from the station, the better the chances.</li>\r\n  <li><b>Galaxy Map zoom:</b> zoom out from the planetary view to the star system and the sub-sector, and up to a picture of the whole galaxy.</li>\r\n  <li><b>Golra Digging job</b> (Story > Jobs): scan the Golra map for <b>5&nbsp;energy</b>, dig dirt and rock for <b>10&nbsp;energy</b>, find iron ore in the stone and sell what you collect for <b>credits</b>.</li>\r\n  <li><b>Bibbage:</b> write bluffs for a real answer and find the truth. Play with your guild in the Guild lobby, or answer the public question of the week. Earn <b>credits</b> and <b>XP</b>, with results and your history.</li>\r\n  <li><b>Probe Launcher:</b> launch a basic, sponsored or lucky probe to scan space for space rocks and intel.</li>\r\n  <li><b>UnderStation:</b> a turn-based dungeon crawler with its own tokens.</li>\r\n  <li><b>Codex:</b> research entries for <b>1&nbsp;energy</b>, tiered Deep Space Intel and trading for station intel.</li>\r\n  <li><b>Rules page</b> and a footer with the version and the latest news.</li>\r\n  <li><b>Stats Master (Main Plaza):</b> pick a specialty (Gaming, Vids or Music), learn the Rankings with short tutorials, then take the Survey Quest. Learn the other categories, Best of the Year, Requests and Battle Spirits from him.</li>\r\n  <li><b>Survey Quest rewards:</b> Tier 1 pays <b>100&nbsp;credits</b>, <b>5&nbsp;tokens</b> and <b>1&nbsp;lore shard</b>; Tier 2 pays <b>200&nbsp;credits</b>, <b>8&nbsp;tokens</b> and <b>2&nbsp;lore shards</b>. Completing Tier 1 opens the other activities, the Guild, Hero Battle and Feedback.</li>\r\n  <li><b>Rankings:</b> a Vids category, video buttons on some choices, and Battle Spirits bets (<b>25, 50&nbsp;or 100&nbsp;credits</b>) in the + menu of a Tier 2 choice. Bets are saved; payouts come later.</li>\r\n  <li><b>Story chapters:</b> Standard Time, Station Registry, First Mission and The UnderStation, with a <b>Star Date clock</b> saved for each player and a short tutorial floor (<b>Floor 0</b>) in the UnderStation.</li>\r\n  <li><b>Profile page:</b> your player info, character, tokens and skills in one place; Home keeps a short summary.</li>\r\n  <li><b>Ranking lists:</b> build a <b>top 3, 5 or 10</b> from a ranking survey in your profile (<b>100, 200 or 300&nbsp;credits</b>), drag and lock your choices in order, and earn <b>Ranking</b> experience. Submit a list for review, share it with your guild once every <b>24&nbsp;hours</b> and vote <b>Agree</b> or <b>Disagree</b> on guild lists.</li>\r\n  <li><b>Data Broker (Main Plaza):</b> sell a copy of a reviewed ranking list for <b>credits</b>; the better its score, the more it pays.</li>\r\n  <li><b>Featured rankings:</b> a new <b>Featured</b> tab in Rankings lists the featured surveys, newest first. Ranking lists made on them give <b>double experience</b>.</li>\r\n  <li><b>Character creator:</b> after your registration at the station, design your character: pick the <b>hair</b>, <b>face</b>, <b>body</b> and <b>main color</b>, then a <b>main and secondary attribute</b>.</li>\r\n  <li><b>End of Act 1:</b> the story of this version now ends after the UnderStation. Your character calls it a night, the clock jumps to <b>08:00</b> and you are free to explore the Main Plaza, play the Activities and take Jobs.</li>\r\n  <li><b>Feedback:</b> the button in the footer opens a popup to send us up to 500 characters; your message stays in the popup until the next major update.</li>\r\n  <li><b>Guild:</b> start the Guild Raid when your guild has none, and invite guild members to a Bibbage game (the invite shows in your notices).</li>\r\n</ul>\r\n<h3>Changes</h3>\r\n<ul>\r\n  <li><b>Energy:</b> you start with <b>50&nbsp;maximum energy</b> (shown next to your energy) and it recharges <b>1&nbsp;point</b> every 5 minutes.</li>\r\n  <li>The <b>Jobs panel</b> in the Story page is open to every player who started the story.</li>\r\n  <li><b>Clan Feud</b> reworked, <b>Rankings</b> lists are more compact and show the survey category.</li>\r\n  <li><b>Updated look</b> of buttons, popups and the Stats menu.</li>\r\n  <li><b>Clan Feud</b> is now 5 rounds and pays <b>credits</b> and <b>XP</b> when the game ends.</li>\r\n  <li><b>Hero Battle</b> and <b>UnderStation</b> need at least <b>3&nbsp;characters</b>, <b>Guild Raid</b> fights need at least <b>1&nbsp;character</b>.</li>\r\n  <li>The <b>card picker</b> in battles shows portrait cards with life and power.</li>\r\n  <li><b>Shorter tutorial popups</b>, and locked buttons explain how to unlock them.</li>\r\n</ul>', '2026-12-10 01:34:40', '2026-12-10 01:34:40');

-- --------------------------------------------------------

--
-- Table structure for table `galaxynpc`
--

CREATE TABLE `galaxynpc` (
  `galaxynpc_ID` int(11) NOT NULL,
  `galaxynpcCat_ID` int(10) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `npcName` varchar(255) NOT NULL,
  `className` varchar(255) NOT NULL,
  `typeName` varchar(255) NOT NULL,
  `typeSymbol` text NOT NULL,
  `Cost` int(10) NOT NULL,
  `Dmg` int(10) NOT NULL DEFAULT 1,
  `Stamina` int(10) NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxynpc`
--

INSERT INTO `galaxynpc` (`galaxynpc_ID`, `galaxynpcCat_ID`, `active`, `tierLevel`, `npcName`, `className`, `typeName`, `typeSymbol`, `Cost`, `Dmg`, `Stamina`) VALUES
(1, 1, 1, 1, 'Johanna', '', '', '', 0, 1, 2),
(2, 1, 1, 1, 'Cylia', '', '', '', 0, 1, 2),
(3, 1, 1, 1, 'Offelia', '', '', '', 0, 1, 2),
(4, 1, 0, 1, 'Sanguine', '', '', '', 0, 1, 2),
(5, 2, 1, 1, 'Lake', 'Harvester', 'Water', '', 0, 1, 2),
(6, 2, 1, 1, 'Frost', 'Builder', 'Ice', '', 0, 1, 2),
(7, 2, 1, 1, 'Forest', 'Harvester', 'Grass', '', 0, 1, 2),
(8, 2, 1, 1, 'Wood', 'Fighter', 'Grass', '', 0, 1, 2),
(9, 2, 1, 1, 'Earth', 'Harvester', 'Ground', '', 0, 1, 2),
(10, 2, 1, 2, 'Rock', 'Builder', 'Ground', '', 0, 2, 3),
(11, 2, 1, 2, 'Blaze', 'Fighter', 'Fire', '', 0, 2, 3),
(12, 2, 1, 2, 'Beach', 'Harvester', 'Water', '', 0, 2, 3),
(13, 2, 1, 2, 'Slime', 'Builder', 'Poison', '', 0, 2, 3),
(14, 2, 1, 2, 'Pixie', 'Fighter', 'Light', '', 0, 2, 3),
(15, 2, 0, 3, 'Thunder', 'Fighter', 'Electric', '', 0, 3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `galaxyorigin`
--

CREATE TABLE `galaxyorigin` (
  `galaxyOrigin_ID` int(255) NOT NULL,
  `Parent_ID` int(10) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `descr` text NOT NULL,
  `bonus` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxyorigin`
--

INSERT INTO `galaxyorigin` (`galaxyOrigin_ID`, `Parent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `descr`, `bonus`) VALUES
(1, 0, b'1', 'Newcomer', '', 1, 'Newly arrived from a neighboring sector, you travelled to this remote outpost in search of riches and glory.', 'OuterRim Intel +10%'),
(2, 1, b'1', 'Bounty Hunter', 'BH', 1, 'Often working for a larger faction, Bounty Hunters mostly operate alone and they always compete for the highest paying jobs. Which is what brought you to this frontier station.', ''),
(3, 1, b'1', 'Space Miner', 'SM', 1, 'As a pro Space Miner, you go where the ore is. You moved here after hearing about the most valuable ore ever seen just outside the galaxy.', ''),
(4, 1, b'1', 'Explorer', 'EX', 1, 'An independant explorer, you\'re here at the Battle Station until you have enough money to explore the deep space then sell their mapping data back in the outer rim.', ''),
(5, 0, b'1', 'Local', '', 1, 'You\'ve lived your whole life on space stations and you never left the sub-sector.', 'Exo-Space Intel +10%'),
(6, 5, b'1', 'Arena Fighter', 'AF', 1, 'Coming from a clan of void fighter, you\'ve spent years training to win enough fights to have the credits to finally leave this station.', ''),
(7, 5, b'1', 'Security', 'SS', 1, 'Born and raised on (O)mega Station, you joined the local security to help keep the peace. Now a special assignement brings you outside the galaxy for the first time.', ''),
(8, 5, b'1', 'Fixer', 'FX', 1, 'A somewhat well-known local fixer on Battle Station Alpha. You\'re someone who can usually fix any problem, for a price.', ''),
(9, 0, b'1', 'Transfered', '', 1, 'Either by choice or as a punishement, you were transfered from a cushy job in the inner rim all the way to the edge of the galaxy.', 'InnerRim Intel +10%'),
(10, 9, b'1', 'Soldier', 'SLD', 1, 'You\'re a soldier that was transfered here from far away and told to await further orders. Now you\'re trying to find out why the new orders never came. ', ''),
(11, 9, b'1', 'Researcher', 'RSH', 1, 'A mid-level researcher, you seek to increase your knowledge and notoriety by analysing new scientific data coming from Exo-Space in person, then sell it back to the science megacorps.', ''),
(12, 9, b'1', 'Pilot', 'P', 1, 'A regular shuttle pilot, transfered to a higher risk sector for a bigger pay. Your services are needed more and more with each arrival.', '');

-- --------------------------------------------------------

--
-- Table structure for table `galaxyraid`
--

CREATE TABLE `galaxyraid` (
  `galaxyraid_ID` int(255) NOT NULL,
  `galaxyraidCat_ID` int(10) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `maxHP` int(10) NOT NULL,
  `damage` int(10) NOT NULL,
  `movement` int(11) NOT NULL,
  `expGain` int(11) NOT NULL,
  `armor` int(11) NOT NULL DEFAULT 0,
  `m_hits` int(11) NOT NULL DEFAULT 1,
  `m_damagetype_ID` int(11) NOT NULL DEFAULT 3,
  `r_hits` int(11) NOT NULL DEFAULT 0,
  `r_damagetype_ID` int(11) NOT NULL DEFAULT 3,
  `spread` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxyraid`
--

INSERT INTO `galaxyraid` (`galaxyraid_ID`, `galaxyraidCat_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `maxHP`, `damage`, `movement`, `expGain`, `armor`, `m_hits`, `m_damagetype_ID`, `r_hits`, `r_damagetype_ID`, `spread`) VALUES
(1, 0, b'1', 'Rogue Crusher', '', 1, 1000, 0, 0, 0, 0, 1, 3, 0, 3, 0),
(2, 0, b'1', 'R-Warrior', '', 1, 44, 12, 0, 0, 0, 1, 3, 0, 3, 0),
(3, 0, b'1', 'Grunt', '', 1, 110, 36, 12, 1, 12, 2, 7, 0, 3, 0),
(4, 0, b'1', 'F-Grunt', '', 1, 80, 30, 23, 1, 5, 1, 7, 2, 3, 0),
(5, 0, b'1', 'Slasher', '', 1, 400, 15, 14, 2, 0, 1, 3, 0, 3, 0),
(6, 0, b'1', 'Praetor', '', 1, 300, 32, 12, 20, 15, 4, 9, 0, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `galaxyresource`
--

CREATE TABLE `galaxyresource` (
  `galaxyResource_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `sellPrice` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `galaxyresource`
--

INSERT INTO `galaxyresource` (`galaxyResource_ID`, `Name`, `sellPrice`) VALUES
(1, 'Dirt', 2),
(2, 'Rock', 5),
(3, 'Iron Ore', 40);

-- --------------------------------------------------------

--
-- Table structure for table `galaxyskill`
--

CREATE TABLE `galaxyskill` (
  `galaxyskill_ID` int(255) NOT NULL,
  `galaxyskillParent_ID` int(10) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxyskill`
--

INSERT INTO `galaxyskill` (`galaxyskill_ID`, `galaxyskillParent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`) VALUES
(1, 0, b'1', 'Explore', 'R', 1),
(2, 0, b'1', 'Fight', '', 1),
(3, 0, b'1', 'Lore', '', 1),
(4, 2, b'1', 'Street Brawl', '', 1),
(5, 2, b'1', 'Arena', '', 1),
(6, 2, b'1', 'Manage Fights', '', 1),
(7, 3, b'1', 'Intel', '', 1),
(8, 3, b'1', 'Characters', '', 1),
(9, 3, b'1', 'Galaxy', '', 1),
(10, 1, b'1', 'Trade', '', 1),
(11, 1, b'1', 'Scan', '', 1),
(12, 1, b'1', 'Mining', 'Mng', 1),
(13, 2, b'1', 'Raid', '', 1),
(14, 3, b'1', 'Ranking', '', 1),
(15, 0, b'1', 'Admin', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `galaxystory`
--

CREATE TABLE `galaxystory` (
  `galaxystory_ID` int(10) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `galaxystoryCat_ID` int(10) NOT NULL DEFAULT 0,
  `Tier` int(10) NOT NULL DEFAULT 0,
  `replyToChoice_ID` int(1) NOT NULL DEFAULT 0,
  `Title` varchar(255) NOT NULL,
  `speakerName` varchar(255) NOT NULL,
  `Descr` text NOT NULL,
  `speakerCard` int(10) NOT NULL DEFAULT 0,
  `originOnly` int(10) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxystory`
--

INSERT INTO `galaxystory` (`galaxystory_ID`, `Active`, `galaxystoryCat_ID`, `Tier`, `replyToChoice_ID`, `Title`, `speakerName`, `Descr`, `speakerCard`, `originOnly`) VALUES
(14, b'1', 1, 0, 0, 'Intro Galaxy BSA', '', 'In the 54th millennium, at the center of the massive  Burarria galaxy, the union of worlds known as The Galactic Order has been prospering in the longest era of peace in history for more than 3000 years.\n\n', 0, 0),
(15, b'1', 1, 0, 0, 'Intro Galaxy 2', '', 'On the very edge of the galaxy, where the Order’s influence still can’t reach, near an old mining station, a new powerful rare mineral and something far more valuable has been discovered in the 3rd Quadrant’s Exo-Space. This discovery could change the balance of power for many factions in the surrounding sectors.', 0, 0),
(16, b'1', 1, 0, 0, 'Intro Galaxy 3', '', 'You find yourself on the independant Battle Station Alpha on the border of the galaxy for the first time. After waiting in line for a while it is now your turn to register. What is your background?', 0, 0),
(17, b'0', 1, 1, 0, 'Battle Station Alpha\n', '', 'You boarded the Battle Station Alpha on the border of the galaxy for the first time and registered at the entrance.', 0, 0),
(20, b'1', 2, 1, 0, '', '', 'On your way to the main plaza you are greeted by a B-Sec security guard standing at the door.', 0, 0),
(21, b'1', 2, 1, 0, 'B-Sec Guard', 'B-Sec Guard', 'Hi there, I just need to look at your ID before I let you in. Standard procedure.\n...Alright, seems to be in order. What brings you to the Battle Station Alpha today?', 0, 0),
(22, b'1', 2, 1, 1, '', 'B-Sec Guard', 'You\'re going to the Arena? Well you\'re in luck! I happen to be an arena fighter myself when I\'m off duty. Let me give you my card, if you can support in the rankings for my next match, I\'d really appreciate it! ;)', 0, 0),
(23, b'1', 2, 1, 2, '', 'B-Sec Guard', 'Exploring? Well you\'re in the right place! I happen to be an arena fighter when I\'m off duty. Let me give you my card, if you can support me in the rankings for my next match, I\'d really appreciate it! ;)', 0, 0),
(24, b'1', 2, 1, 3, '', 'B-Sec Guard', 'Researching, huh? We don\'t see that very often here. I happen to be an arena fighter when I\'m off duty. Let me give you my card, if you can support me in the rankings for my next match, I\'d really appreciate it! ;)', 0, 0),
(25, b'1', 2, 1, 0, '', 'B-Sec Guard', 'See you around.', 0, 0),
(26, b'1', 3, 2, 0, 'Main Plaza', 'Main Plaza', 'The Main Plaza of Battle Station Alpha. Traders haggle, fighters cross paths under the holo-banner, and three passages lead deeper into the station.', 0, 0),
(27, b'1', 4, 3, 0, 'Standard Time', '', '<b>Standard Time.</b> Every station, ship and colony in the galaxy keeps the same clock. You will find yours in the top right corner, or in the menu on a phone.', 0, 0),
(28, b'1', 4, 3, 0, 'Standard Time', '', 'The top line is the <b>time</b>. A day lasts <b>25 hours</b>, counted from <b>00:00</b> at midnight.', 0, 0),
(29, b'1', 4, 3, 0, 'Standard Time', '', 'The bottom line is the <b>Star Date</b>: <b>millennium</b>, <b>year</b>, <b>month</b> and <b>day</b>. Every month has exactly <b>30 days</b>.', 0, 0),
(30, b'1', 4, 3, 0, 'Standard Time', '', 'You can read all of this again in the Codex, under <b>World building</b>.', 0, 0),
(31, b'1', 5, 4, 0, 'Station Registry', '', 'A registry terminal blinks beside the plaza clock. Every pilot on Battle Station Alpha has a file, and yours is still blank.', 0, 0),
(32, b'1', 5, 4, 0, 'Station Registry', 'Registry Terminal', 'Please confirm your appearance and your strengths. Your file will be issued once you are done.', 0, 0),
(33, b'1', 6, 5, 0, 'First Mission', '', 'Your file is in the system and the station has already noticed. A message lands on your wrist-comm: a job is waiting for a new arrival.', 0, 0),
(34, b'1', 6, 5, 0, 'First Mission', 'Zeros', 'So you are the new Bounty Hunter. I am Zeros. On this station the best jobs go to whoever shows up first, and you just did.', 6, 2),
(35, b'1', 6, 5, 0, 'First Mission', 'Zeros', 'There is a lead in the <b>UnderStation</b>, the old levels under our feet. Go down, <b>explore</b> it and tell me what is moving down there.', 6, 2),
(36, b'1', 6, 5, 0, 'First Mission', 'Cyklops', 'Another fighter out of the arenas? I am Cyklops, B-Sec. The levels under the station, the <b>UnderStation</b>, have been acting up and my officers are stretched thin.', 8, 6),
(37, b'1', 6, 5, 0, 'First Mission', 'Cyklops', 'You know how to take a hit. Go down, <b>explore</b> the UnderStation and report what you find.', 8, 6),
(38, b'1', 6, 5, 0, 'First Mission', 'Bayton', 'A soldier, are you? Good. Stand easy. Orders have been scarce around here, so I will give you one myself.', 14, 10),
(39, b'1', 6, 5, 0, 'First Mission', 'Bayton', 'Something is stirring in the <b>UnderStation</b>, below the station. Go down, <b>explore</b> it and report back to me.', 14, 10),
(40, b'1', 6, 5, 0, 'First Mission', '', 'The message is a plain mission notice with no name on it: <b>explore the UnderStation</b>, the old levels under the station, and report what you find.', 0, -1),
(48, b'1', 6, 5, 0, 'First Mission', '', '<b>Mission:</b> explore the <b>UnderStation</b>. You will find it under <b>Activities</b> in the Story page. You need at least <b>3 characters</b> to go down.', 0, 0),
(49, b'1', 7, 6, 0, 'The UnderStation', '', 'The <b>UnderStation</b> is a maze of service levels sealed under Battle Station Alpha. Nobody has mapped it in years.', 0, 0),
(50, b'1', 7, 6, 0, 'The UnderStation', '', 'Every floor is a <b>3x3 grid</b>. You walk the <b>middle corridor</b> and <b>scan</b> the rooms on each side. Use the <b>elevator</b> at the top to go deeper.', 0, 0),
(51, b'1', 7, 6, 0, 'The UnderStation', '', 'Floor 0 is quiet: <b>no enemies</b>. Take your time and learn how it works.', 0, 0),
(52, b'1', 8, 7, 0, 'The End of Act 1', '', 'The lights of the station are dimming one deck at a time. You have been on your feet since you arrived, and it shows.', 0, 0),
(53, b'1', 8, 7, 0, 'The End of Act 1', '', '&ldquo;It is getting late,&rdquo; you tell yourself. &ldquo;Whatever is down there will still be there in the morning.&rdquo;', 0, 0),
(54, b'1', 8, 7, 0, 'The End of Act 1', '', 'You find a bunk, drop your gear and sleep. The station hums around you until the <b>morning lights</b> come on at <b>08:00</b>.', 0, 0),
(55, b'1', 8, 7, 0, 'The End of Act 1', '', '<b>End of Act 1.</b> That is all the story for this version. The rest of the station is yours: walk the <b>Main Plaza</b>, play the <b>Activities</b> and look at the <b>Jobs</b> on the bounty board.', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `galaxystorycat`
--

CREATE TABLE `galaxystorycat` (
  `galaxystoryCat_ID` int(10) NOT NULL,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `Title` varchar(255) NOT NULL,
  `Descr` text NOT NULL,
  `unlockQuest` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxystorycat`
--

INSERT INTO `galaxystorycat` (`galaxystoryCat_ID`, `active`, `Title`, `Descr`, `unlockQuest`) VALUES
(1, b'1', 'Prologue', '', 0),
(2, b'1', 'Battle Station Alpha', '', 0),
(3, b'1', 'Main Plaza', '', 0),
(4, b'1', 'Standard Time', '', 1),
(5, b'1', 'Station Registry', '', 2),
(6, b'1', 'First Mission', '', 3),
(7, b'1', 'The UnderStation', '', 4),
(8, b'1', 'The End of Act 1', '', 5);

-- --------------------------------------------------------

--
-- Table structure for table `galaxystorychoice`
--

CREATE TABLE `galaxystorychoice` (
  `galaxystorychoice_ID` int(11) NOT NULL,
  `galaxystory_ID` int(11) NOT NULL DEFAULT 0,
  `Active` int(11) NOT NULL DEFAULT 1,
  `galaxyskill_ID` int(10) NOT NULL DEFAULT 0,
  `galaxycard_ID` int(10) NOT NULL DEFAULT 0,
  `btText` varchar(255) NOT NULL,
  `fcnText` varchar(255) NOT NULL,
  `galaxylore_ID` int(10) NOT NULL DEFAULT 0,
  `stationArea` int(10) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxystorychoice`
--

INSERT INTO `galaxystorychoice` (`galaxystorychoice_ID`, `galaxystory_ID`, `Active`, `galaxyskill_ID`, `galaxycard_ID`, `btText`, `fcnText`, `galaxylore_ID`, `stationArea`) VALUES
(1, 21, 1, 2, 0, 'I\'m here for the Arena', '', 0, 0),
(2, 21, 1, 1, 0, 'Exploring deep space', '', 0, 0),
(3, 21, 1, 3, 0, 'Research', '', 0, 0),
(4, 23, 1, 0, 8, 'Continue', '', 0, 0),
(5, 26, 1, 0, 0, 'Arena', 'Floodlit combat decks where challengers duel with battle cards under the roar of the crowd.', 0, 1),
(6, 26, 1, 0, 0, 'Drone Center', 'Docking cradles of scout drones. Launch one into deep space and chart what the station sensors cannot reach.', 0, 3),
(7, 26, 1, 0, 0, 'Archives', 'Data vaults humming behind sealed glass. Everything the station knows is stored here, ready to be researched.', 0, 2),
(8, 26, 1, 0, 0, 'Stats Master', 'A data broker with a coat full of glowing chips. He pays credits and resources for survey data of every kind.', 0, 4),
(9, 30, 1, 0, 0, 'Add it to the Codex', '', 18, 0),
(10, 32, 1, 0, 0, 'Create your character', '', 0, 5),
(11, 48, 1, 0, 0, 'Accept the mission', '', 0, 0),
(12, 51, 1, 0, 0, 'Go down to Floor 0', '', 0, 6),
(13, 26, 1, 0, 0, 'Data Broker', 'A quiet trader who buys what the science archives have reviewed.', 0, 7);

-- --------------------------------------------------------

--
-- Table structure for table `galaxystruct`
--

CREATE TABLE `galaxystruct` (
  `galaxystruct_ID` int(10) NOT NULL,
  `galaxystructType_ID` int(10) NOT NULL DEFAULT 1,
  `galaxySector_ID` int(11) NOT NULL DEFAULT 1,
  `Active` int(11) NOT NULL DEFAULT 1,
  `structName` varchar(255) NOT NULL,
  `structAbrv` varchar(10) NOT NULL,
  `PosX` int(11) NOT NULL,
  `PosY` int(11) NOT NULL,
  `layer` varchar(8) NOT NULL DEFAULT '',
  `size` tinyint(4) NOT NULL DEFAULT 1,
  `home` tinyint(1) NOT NULL DEFAULT 0,
  `charted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxystruct`
--

INSERT INTO `galaxystruct` (`galaxystruct_ID`, `galaxystructType_ID`, `galaxySector_ID`, `Active`, `structName`, `structAbrv`, `PosX`, `PosY`, `layer`, `size`, `home`, `charted`) VALUES
(1, 1, 1, 1, 'Battle Station', 'BS', 0, 0, '', 1, 0, 1),
(2, 1, 1, 1, '(O)mega Station', 'M', 0, 0, '', 1, 0, 1),
(3, 1, 1, 1, 'Epheria Station', 'E', 0, 0, '', 1, 0, 1),
(4, 1, 2, 1, 'Old Junkyard', 'JY', -5, -4, '', 1, 0, 1),
(9, 1, 1, 1, 'Omega Station', 'OM', 0, 16, 'star', 1, 1, 1),
(10, 1, 1, 1, 'Old Junkyard', 'JY', -2, 15, 'star', 1, 0, 1),
(11, 2, 1, 1, 'Epheria', '', 0, 0, 'star', 1, 0, 1),
(12, 3, 1, 1, 'Epheria I', 'I', -4, -1, 'star', 1, 0, 1),
(13, 3, 1, 1, 'Epheria II', 'II', 4, -4, 'star', 1, 0, 1),
(14, 3, 1, 1, 'Epheria III', 'III', -1, -6, 'star', 1, 0, 1),
(15, 4, 1, 1, 'Epheria system (Omega Station)', 'EP', 0, 8, 'sub', 1, 1, 1),
(16, 1, 1, 1, 'Omega Station (Q3 OR 2-2)', 'OM', 17, 74, 'gal', 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `galaxysummontype`
--

CREATE TABLE `galaxysummontype` (
  `galaxySummonType_ID` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `lstOrder` int(11) NOT NULL DEFAULT 999,
  `Name` varchar(255) NOT NULL,
  `galaxytokentype_ID` int(11) NOT NULL DEFAULT 5,
  `tokenCost` int(11) NOT NULL DEFAULT 1,
  `rarityWeights` varchar(255) NOT NULL DEFAULT '',
  `galaxyFaction_ID` int(11) NOT NULL DEFAULT 0,
  `className` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `galaxysummontype`
--

INSERT INTO `galaxysummontype` (`galaxySummonType_ID`, `active`, `lstOrder`, `Name`, `galaxytokentype_ID`, `tokenCost`, `rarityWeights`, `galaxyFaction_ID`, `className`) VALUES
(1, 1, 1, 'Battle Cards', 5, 1, '', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `galaxysurveysupport`
--

CREATE TABLE `galaxysurveysupport` (
  `galaxySurveySupport_ID` int(11) NOT NULL,
  `surveyanswer_ID` int(11) NOT NULL DEFAULT 0,
  `surveychoice_ID` int(11) NOT NULL DEFAULT 0,
  `spiritmanager_ID` int(11) NOT NULL,
  `tokenNb` int(11) NOT NULL,
  `supportNb` int(11) NOT NULL,
  `influenceNb` int(11) NOT NULL DEFAULT 0,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `alertMsg` int(1) NOT NULL DEFAULT 0,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxysurveysupport`
--

INSERT INTO `galaxysurveysupport` (`galaxySurveySupport_ID`, `surveyanswer_ID`, `surveychoice_ID`, `spiritmanager_ID`, `tokenNb`, `supportNb`, `influenceNb`, `tierLevel`, `alertMsg`, `DateAdded`, `DateEdit`) VALUES
(1, 89, 0, 7, 3, 3, 0, 1, 0, '2025-11-27 16:32:54', '2026-12-16 23:19:39'),
(2, 88, 0, 7, 1, 1, 0, 1, 0, '2025-11-27 16:56:09', '2025-11-27 16:56:09'),
(4, 12, 0, 7, 1, 1, 0, 1, 0, '2025-12-02 19:10:33', '2025-12-02 19:10:33'),
(5, 90, 0, 7, 4, 4, 0, 1, 0, '2025-12-03 21:57:13', '2026-12-10 16:46:41'),
(6, 111, 0, 2, 1, 1, 0, 1, 0, '2025-12-04 12:26:41', '2025-12-04 12:26:41'),
(7, 108, 0, 2, 1, 1, 0, 1, 0, '2025-12-04 12:26:43', '2025-12-04 12:26:43'),
(8, 110, 0, 2, 2, 2, 0, 1, 0, '2025-12-04 12:26:46', '2025-12-22 12:14:02'),
(9, 43, 0, 2, 1, 1, 0, 1, 0, '2025-12-04 12:26:48', '2025-12-04 12:26:48'),
(10, 54, 0, 7, 1, 1, 0, 1, 0, '2025-12-13 19:14:55', '2025-12-13 19:14:55'),
(11, 0, 42, 7, 4, 4, 0, 2, 0, '2025-12-16 19:50:30', '2026-03-18 18:06:37'),
(12, 0, 36, 7, 3, 3, 0, 2, 0, '2025-12-16 20:48:06', '2026-03-18 18:05:50'),
(13, 0, 1, 7, 11, 11, 0, 2, 0, '2025-12-19 17:23:30', '2026-12-16 19:00:58'),
(14, 0, 23, 7, 3, 3, 0, 1, 0, '2025-12-19 19:14:27', '2026-03-31 12:39:43'),
(15, 0, 43, 7, 1, 1, 0, 1, 0, '2025-12-19 19:16:49', '2025-12-19 19:16:49'),
(16, 0, 44, 7, 1, 1, 0, 1, 0, '2025-12-19 19:17:02', '2025-12-19 19:17:02'),
(17, 0, 45, 7, 1, 1, 0, 1, 0, '2025-12-19 19:17:16', '2025-12-19 19:17:16'),
(18, 0, 37, 7, 1, 1, 0, 1, 0, '2025-12-19 19:17:41', '2025-12-19 19:17:41'),
(19, 0, 46, 7, 1, 1, 0, 1, 0, '2025-12-19 19:18:06', '2025-12-19 19:18:06'),
(20, 0, 47, 7, 1, 1, 0, 1, 0, '2025-12-19 19:18:16', '2025-12-19 19:18:16'),
(21, 0, 23, 3, 1, 1, 0, 1, 0, '2025-12-19 19:21:33', '2025-12-19 19:21:33'),
(22, 0, 47, 4, 1, 1, 0, 1, 0, '2025-12-21 14:34:54', '2025-12-21 14:34:54'),
(23, 0, 45, 10, 1, 1, 0, 1, 0, '2025-12-21 14:39:07', '2025-12-21 14:39:07'),
(24, 0, 46, 9, 2, 2, 0, 1, 0, '2025-12-29 19:49:50', '2026-01-27 18:47:32'),
(25, 0, 27, 9, 1, 1, 0, 1, 0, '2025-12-29 19:50:06', '2025-12-29 19:50:06'),
(26, 0, 2, 7, 1, 1, 0, 1, 0, '2026-01-12 16:06:35', '2026-01-12 16:06:35'),
(27, 0, 48, 7, 4, 4, 0, 2, 0, '2026-01-12 17:39:29', '2026-09-29 20:01:01'),
(28, 0, 58, 7, 2, 2, 0, 1, 0, '2026-01-24 15:49:27', '2026-12-16 20:06:00'),
(29, 0, 61, 7, 5, 5, 0, 2, 0, '2026-01-27 18:21:48', '2026-11-04 15:01:21'),
(30, 0, 61, 2, 7, 7, 0, 1, 0, '2026-01-27 18:36:50', '2026-02-21 21:12:41'),
(31, 0, 65, 3, 3, 3, 0, 1, 0, '2026-01-27 18:38:29', '2026-03-28 22:04:25'),
(32, 0, 62, 4, 3, 3, 0, 2, 0, '2026-01-27 18:41:04', '2026-04-19 16:03:15'),
(33, 0, 63, 14, 2, 2, 0, 1, 0, '2026-01-27 18:43:41', '2026-01-27 18:43:47'),
(34, 0, 62, 12, 2, 2, 0, 1, 0, '2026-01-27 18:45:58', '2026-01-27 18:46:05'),
(35, 0, 63, 9, 2, 2, 0, 1, 0, '2026-01-27 18:47:58', '2026-01-27 18:48:06'),
(36, 0, 64, 1, 2, 2, 0, 1, 0, '2026-01-27 18:54:07', '2026-01-27 18:54:23'),
(37, 0, 49, 1, 1, 1, 0, 1, 0, '2026-01-27 18:55:34', '2026-01-27 18:55:34'),
(38, 0, 44, 1, 1, 1, 0, 1, 0, '2026-01-27 18:57:10', '2026-01-27 18:57:10'),
(39, 0, 23, 4, 1, 1, 0, 1, 0, '2026-01-31 16:28:18', '2026-01-31 16:28:18'),
(40, 0, 3, 4, 1, 1, 0, 1, 0, '2026-01-31 16:28:32', '2026-01-31 16:28:32'),
(41, 0, 57, 4, 1, 1, 0, 1, 0, '2026-01-31 16:28:51', '2026-01-31 16:28:51'),
(42, 0, 9, 4, 1, 1, 0, 1, 0, '2026-01-31 16:29:05', '2026-01-31 16:29:05'),
(43, 0, 20, 4, 1, 1, 0, 1, 0, '2026-01-31 16:29:32', '2026-01-31 16:29:32'),
(44, 0, 19, 4, 1, 1, 0, 1, 0, '2026-01-31 16:29:45', '2026-01-31 16:29:45'),
(45, 0, 62, 10, 1, 1, 0, 1, 0, '2026-01-31 20:53:36', '2026-01-31 20:53:36'),
(46, 0, 59, 10, 1, 1, 0, 1, 0, '2026-01-31 20:53:51', '2026-01-31 20:53:51'),
(47, 0, 23, 10, 1, 1, 0, 1, 0, '2026-01-31 20:54:09', '2026-01-31 20:54:09'),
(48, 0, 1, 10, 1, 1, 0, 1, 0, '2026-01-31 20:54:38', '2026-01-31 20:54:38'),
(49, 0, 20, 10, 1, 1, 0, 1, 0, '2026-01-31 20:55:34', '2026-01-31 20:55:34'),
(50, 0, 50, 7, 3, 3, 0, 1, 0, '2026-02-05 18:28:55', '2026-09-29 20:01:09'),
(51, 0, 67, 7, 4, 4, 0, 2, 0, '2026-02-05 20:33:54', '2026-09-30 17:45:58'),
(52, 0, 6, 7, 1, 1, 0, 1, 0, '2026-02-05 22:20:10', '2026-02-05 22:20:10'),
(53, 0, 81, 7, 5, 5, 0, 2, 0, '2026-02-05 22:51:14', '2026-12-17 00:17:14'),
(54, 0, 82, 7, 1, 1, 0, 1, 0, '2026-02-05 22:51:19', '2026-02-05 22:51:19'),
(55, 0, 83, 7, 3, 3, 0, 2, 0, '2026-02-05 22:51:22', '2026-03-18 18:07:19'),
(56, 0, 95, 7, 1, 1, 0, 1, 0, '2026-02-05 23:12:08', '2026-02-05 23:12:08'),
(57, 0, 90, 7, 1, 1, 0, 1, 0, '2026-02-05 23:12:38', '2026-02-05 23:12:38'),
(58, 0, 85, 7, 3, 3, 0, 2, 0, '2026-02-05 23:12:42', '2026-10-06 16:09:57'),
(59, 0, 96, 1, 1, 1, 0, 1, 0, '2026-02-19 14:28:40', '2026-02-19 14:28:40'),
(60, 0, 97, 1, 1, 1, 0, 1, 0, '2026-02-19 14:28:49', '2026-02-19 14:28:49'),
(61, 0, 80, 1, 3, 3, 0, 1, 0, '2026-02-19 14:29:28', '2026-02-19 14:29:37'),
(62, 0, 67, 1, 1, 1, 0, 1, 0, '2026-02-19 14:31:07', '2026-02-19 14:31:07'),
(63, 0, 69, 1, 2, 2, 0, 1, 0, '2026-02-19 14:31:16', '2026-02-19 14:31:20'),
(64, 0, 66, 2, 1, 1, 0, 1, 0, '2026-02-21 21:10:42', '2026-02-21 21:10:42'),
(65, 0, 64, 2, 2, 2, 0, 1, 0, '2026-02-21 21:12:08', '2026-02-21 21:12:23'),
(66, 0, 117, 2, 1, 1, 0, 1, 0, '2026-02-21 21:13:00', '2026-02-21 21:13:00'),
(67, 0, 57, 2, 1, 1, 0, 1, 0, '2026-02-21 21:13:09', '2026-02-21 21:13:09'),
(68, 0, 81, 2, 1, 1, 0, 1, 0, '2026-02-21 21:13:17', '2026-02-21 21:13:17'),
(69, 0, 11, 2, 1, 1, 0, 1, 0, '2026-02-21 21:13:31', '2026-02-21 21:13:31'),
(70, 0, 21, 2, 1, 1, 0, 1, 0, '2026-02-21 21:13:39', '2026-02-21 21:13:39'),
(71, 0, 6, 2, 1, 1, 0, 1, 0, '2026-02-21 21:13:43', '2026-02-21 21:13:43'),
(72, 0, 102, 2, 1, 1, 0, 1, 0, '2026-02-21 21:14:15', '2026-02-21 21:14:15'),
(73, 0, 98, 2, 1, 1, 0, 1, 0, '2026-02-21 21:14:25', '2026-02-21 21:14:25'),
(74, 0, 74, 2, 2, 2, 0, 1, 0, '2026-02-21 21:14:44', '2026-02-21 21:14:58'),
(75, 0, 75, 2, 1, 1, 0, 1, 0, '2026-02-21 21:14:48', '2026-02-21 21:14:48'),
(76, 0, 79, 2, 1, 1, 0, 1, 0, '2026-02-21 21:15:02', '2026-02-21 21:15:02'),
(77, 0, 7, 7, 1, 1, 0, 1, 0, '2026-02-22 20:55:43', '2026-02-22 20:55:43'),
(78, 0, 66, 7, 1, 1, 0, 1, 0, '2026-02-22 21:04:30', '2026-02-22 21:04:30'),
(79, 0, 71, 7, 1, 1, 0, 1, 0, '2026-02-22 21:04:34', '2026-02-22 21:04:34'),
(80, 0, 104, 7, 5, 5, 0, 2, 0, '2026-02-22 21:05:15', '2026-09-22 13:35:16'),
(81, 0, 63, 7, 1, 1, 0, 1, 0, '2026-03-12 18:06:43', '2026-03-12 18:06:43'),
(82, 0, 88, 7, 1, 1, 0, 1, 0, '2026-03-19 18:01:37', '2026-03-19 18:01:37'),
(83, 0, 13, 7, 1, 1, 0, 1, 0, '2026-03-19 18:01:59', '2026-03-19 18:01:59'),
(84, 0, 59, 7, 3, 3, 0, 1, 0, '2026-03-27 16:06:57', '2026-04-14 20:42:26'),
(85, 0, 81, 3, 3, 3, 0, 1, 0, '2026-03-28 22:05:57', '2026-03-28 22:05:59'),
(86, 0, 87, 7, 1, 1, 0, 1, 0, '2026-03-29 13:18:25', '2026-03-29 13:18:25'),
(87, 0, 8, 7, 1, 1, 0, 1, 0, '2026-03-29 13:23:02', '2026-03-29 13:23:02'),
(88, 0, 102, 7, 3, 3, 0, 2, 0, '2026-04-29 15:57:18', '2026-04-29 15:58:04'),
(89, 0, 62, 7, 3, 3, 0, 2, 0, '2026-09-05 17:34:50', '2026-11-04 15:14:36'),
(90, 0, 51, 7, 3, 3, 0, 2, 0, '2026-09-05 17:35:19', '2026-09-05 17:35:36'),
(91, 0, 24, 7, 2, 2, 0, 1, 0, '2026-09-08 17:41:59', '2026-09-29 19:11:43'),
(92, 0, 25, 7, 1, 1, 0, 1, 0, '2026-09-08 17:42:06', '2026-09-08 17:42:06'),
(93, 0, 26, 7, 1, 1, 0, 1, 0, '2026-09-08 17:42:13', '2026-09-08 17:42:13'),
(94, 0, 99, 7, 1, 1, 0, 1, 0, '2026-09-15 13:14:59', '2026-09-15 13:14:59'),
(95, 0, 121, 7, 26, 26, 0, 3, 0, '2026-09-16 17:17:02', '2026-10-01 14:27:39'),
(96, 0, 70, 7, 1, 1, 0, 1, 0, '2026-09-16 17:19:40', '2026-09-16 17:19:40'),
(97, 0, 122, 7, 15, 15, 0, 3, 0, '2026-09-19 00:52:15', '2026-12-03 00:37:28'),
(98, 0, 123, 7, 3, 3, 0, 2, 0, '2026-09-22 13:55:17', '2026-09-30 17:38:57'),
(99, 0, 57, 7, 1, 1, 0, 1, 0, '2026-09-29 20:01:04', '2026-09-29 20:01:04'),
(100, 0, 23, 11, 1, 1, 0, 1, 0, '2026-09-29 20:33:40', '2026-09-29 20:33:40'),
(101, 0, 40, 11, 1, 1, 0, 1, 0, '2026-09-29 20:34:09', '2026-09-29 20:34:09'),
(102, 0, 84, 7, 1, 1, 0, 1, 0, '2026-09-30 13:34:44', '2026-09-30 13:34:44'),
(103, 0, 86, 7, 1, 1, 0, 1, 0, '2026-09-30 13:35:23', '2026-09-30 13:35:23'),
(104, 0, 105, 7, 1, 1, 0, 1, 0, '2026-09-30 15:55:51', '2026-09-30 15:55:51'),
(105, 0, 124, 7, 1, 1, 0, 1, 0, '2026-09-30 16:22:14', '2026-09-30 16:22:14'),
(106, 0, 106, 7, 4, 4, 0, 2, 0, '2026-10-01 17:22:14', '2026-12-16 23:15:32'),
(107, 0, 36, 11, 3, 3, 0, 1, 0, '2026-10-06 16:17:16', '2026-10-06 16:17:30'),
(108, 0, 128, 7, 2, 2, 0, 1, 0, '2026-10-20 14:27:37', '2026-11-03 18:46:33'),
(109, 0, 3, 7, 1, 1, 0, 1, 0, '2026-11-04 15:15:57', '2026-11-04 15:15:57'),
(110, 0, 111, 11, 3, 3, 0, 2, 0, '2026-12-10 16:03:27', '2026-12-10 16:03:52'),
(111, 53, 0, 7, 3, 3, 0, 1, 0, '2026-12-10 16:46:36', '2026-12-16 23:19:42'),
(112, 56, 0, 7, 1, 1, 0, 1, 0, '2026-12-10 16:46:38', '2026-12-10 16:46:38'),
(113, 86, 0, 7, 1, 1, 0, 1, 0, '2026-12-10 16:47:25', '2026-12-10 16:47:25'),
(114, 0, 4, 7, 1, 1, 0, 1, 0, '2026-12-16 19:01:02', '2026-12-16 19:01:02'),
(115, 0, 227, 7, 1, 1, 0, 1, 0, '2026-12-16 19:27:28', '2026-12-16 19:27:28'),
(116, 0, 206, 7, 1, 1, 0, 1, 0, '2026-12-16 21:03:25', '2026-12-16 21:03:25'),
(117, 0, 111, 7, 2, 2, 0, 1, 0, '2026-12-16 23:16:30', '2026-12-16 23:49:49'),
(118, 0, 108, 7, 1, 1, 0, 1, 0, '2026-12-16 23:49:56', '2026-12-16 23:49:56'),
(119, 0, 317, 7, 3, 3, 0, 1, 0, '2026-12-17 00:37:32', '2026-12-17 00:37:44'),
(120, 0, 320, 7, 1, 1, 0, 1, 0, '2026-12-17 00:43:46', '2026-12-17 00:43:46'),
(121, 0, 318, 7, 1, 1, 0, 1, 0, '2026-12-17 00:43:50', '2026-12-17 00:43:50');

-- --------------------------------------------------------

--
-- Table structure for table `galaxytokentype`
--

CREATE TABLE `galaxytokentype` (
  `galaxytokentype_ID` int(11) NOT NULL,
  `active` bit(10) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `galaxytokentype`
--

INSERT INTO `galaxytokentype` (`galaxytokentype_ID`, `active`, `Name`) VALUES
(1, b'0000000001', 'General'),
(2, b'0000000001', 'Arena'),
(3, b'0000000001', 'Survey'),
(4, b'0000000001', 'Research'),
(5, b'0000000001', 'Card Summon'),
(6, b'0000000001', 'BattleSpirit'),
(7, b'0000000001', 'C-Token'),
(8, b'0000000001', 'Request'),
(9, b'0000000001', 'BattleCard'),
(10, b'0000000001', 'UnderStation'),
(11, b'0000000001', 'Raid');

-- --------------------------------------------------------

--
-- Table structure for table `galaxytree`
--

CREATE TABLE `galaxytree` (
  `galaxytree_ID` int(11) NOT NULL,
  `galaxytreeParent_ID` int(10) NOT NULL DEFAULT 0,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `lstOrder` int(10) NOT NULL DEFAULT 999,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `title` varchar(255) NOT NULL,
  `survey_ID` int(11) NOT NULL,
  `surveyRank_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `galaxytree`
--

INSERT INTO `galaxytree` (`galaxytree_ID`, `galaxytreeParent_ID`, `active`, `lstOrder`, `tierLevel`, `title`, `survey_ID`, `surveyRank_ID`) VALUES
(1, 0, b'1', 999, 1, 'Video Game Genres', 2, 68),
(2, 0, b'1', 999, 1, 'Lore Universe', 0, 0),
(3, 0, b'1', 999, 1, 'Platform', 0, 0),
(4, 0, b'1', 999, 1, 'Music Genres', 0, 0),
(5, 1, b'1', 999, 2, 'RPG', 36, 0),
(6, 1, b'1', 999, 2, 'Survival Craft', 0, 0),
(7, 1, b'1', 999, 2, 'Shooter', 0, 0),
(8, 5, b'1', 999, 3, 'JRPG', 0, 0),
(9, 5, b'1', 999, 3, 'ARPG', 0, 0),
(10, 5, b'1', 999, 3, 'CRPG', 0, 0),
(11, 8, b'1', 999, 4, 'Series', 53, 54),
(12, 8, b'1', 999, 4, 'Games', 0, 0),
(13, 8, b'1', 999, 4, 'Characters', 0, 0),
(14, 11, b'1', 999, 5, 'Final Fantasy', 0, 0),
(15, 11, b'1', 999, 5, 'Tales of...', 0, 0),
(16, 11, b'1', 999, 5, 'Paper Mario', 0, 0),
(17, 14, b'1', 999, 6, 'Games', 65, 0),
(18, 14, b'1', 999, 6, 'Characters', 0, 0),
(19, 14, b'1', 999, 6, 'Enemies', 0, 0),
(20, 17, b'1', 999, 7, 'Final Fantasy VII', 0, 0),
(21, 17, b'1', 999, 7, 'Final Fantasy X', 0, 0),
(22, 17, b'1', 999, 7, 'Final Fantasy IV', 0, 0),
(23, 20, b'1', 999, 8, 'Party Members', 0, 0),
(24, 20, b'1', 999, 8, 'Bosses', 0, 0),
(25, 20, b'1', 999, 8, 'Locations', 0, 0),
(26, 2, b'1', 999, 2, 'Sci-Fi Universe', 3, 0),
(27, 2, b'1', 999, 2, 'Fantasy Universe', 0, 0),
(28, 2, b'1', 999, 2, 'Real Life', 0, 0),
(29, 26, b'1', 999, 3, 'Near Future Sci-Fi', 0, 0),
(30, 26, b'1', 999, 3, 'Space Sci-Fi', 0, 0),
(31, 26, b'1', 999, 3, 'Sci-Fi Fantasy', 0, 0),
(32, 29, b'1', 999, 4, 'Cyberpunk', 0, 0),
(33, 29, b'1', 999, 4, 'Devil May Cry', 0, 0),
(34, 29, b'1', 999, 4, 'Mortal Kombat', 0, 0),
(35, 30, b'1', 999, 4, 'Star Trek', 0, 0),
(36, 30, b'1', 999, 4, 'Alien', 0, 0),
(37, 30, b'1', 999, 4, 'The Bobiverse', 0, 0),
(38, 31, b'1', 999, 4, 'Star Wars', 0, 0),
(39, 31, b'1', 999, 4, 'Warhammer 40,000', 0, 0),
(40, 31, b'1', 999, 4, 'Doctor Who', 0, 0),
(41, 31, b'1', 999, 4, 'Guardians of the Galaxy', 0, 0),
(42, 31, b'1', 999, 4, 'Dune', 0, 0),
(43, 29, b'1', 999, 4, 'Marvel', 0, 0),
(44, 29, b'1', 999, 4, 'DC Comics', 0, 0),
(45, 30, b'1', 999, 4, 'Mass Effect', 0, 0),
(46, 30, b'1', 999, 4, 'The Expanse', 0, 0),
(47, 27, b'1', 999, 3, 'Epic Fantasy', 0, 0),
(48, 27, b'1', 999, 3, 'Dark Fantasy', 0, 0),
(49, 27, b'1', 999, 3, 'Urban Fantasy', 0, 0),
(50, 47, b'1', 999, 4, 'The Lord of the Rings', 0, 0),
(51, 47, b'1', 999, 4, 'Dungeons & Dragons', 0, 0),
(52, 47, b'1', 999, 4, 'Once Upon a Time', 0, 0),
(53, 48, b'1', 999, 4, 'A Song of Ice and Fire', 0, 0),
(54, 48, b'1', 999, 4, 'The Witcher', 0, 0),
(55, 48, b'1', 999, 4, 'Dragon Age', 0, 0),
(56, 48, b'1', 999, 4, 'Diablo', 0, 0),
(57, 48, b'1', 999, 4, 'Elden Ring', 0, 0),
(58, 47, b'1', 999, 4, 'The Elder Scrolls', 0, 0),
(59, 47, b'1', 999, 4, 'The Wheel of Time', 0, 0),
(60, 27, b'1', 999, 3, 'High Fantasy', 0, 0),
(61, 60, b'1', 999, 4, 'Final Fantasy XIV', 0, 0),
(62, 60, b'1', 999, 4, 'The Legend of Zelda', 0, 0),
(63, 60, b'1', 999, 4, 'World of Warcraft', 0, 0),
(64, 60, b'1', 999, 4, 'League of Legends', 0, 0),
(65, 60, b'1', 999, 4, 'The Legend of Vox Machina', 0, 0),
(66, 49, b'1', 999, 4, 'Supernatural', 0, 0),
(67, 49, b'1', 999, 4, 'Lucifer', 0, 0),
(68, 49, b'1', 999, 4, 'Jujutsu Kaisen', 0, 0),
(69, 49, b'1', 999, 4, 'Buffy', 0, 0),
(70, 49, b'1', 999, 4, 'American Gods', 0, 0),
(71, 48, b'1', 999, 4, 'Carte Noire', 0, 0),
(72, 31, b'1', 999, 4, 'Foundation', 0, 0),
(73, 31, b'1', 999, 4, 'Burarria Galaxy', 0, 0),
(74, 39, b'1', 999, 5, 'Factions', 0, 67),
(75, 3, b'1', 999, 2, 'Nintendo', 0, 0),
(76, 75, b'1', 999, 3, 'Consoles', 8, 0),
(77, 75, b'1', 999, 3, 'Series', 7, 0),
(78, 75, b'1', 999, 3, 'Characters', 1, 0),
(79, 76, b'1', 999, 4, 'NES', 82, 0),
(80, 76, b'1', 999, 4, 'SNES', 19, 0),
(81, 76, b'1', 999, 4, 'N64', 20, 0),
(82, 76, b'1', 999, 4, 'GameCube', 21, 0),
(83, 3, b'1', 999, 2, 'Xbox', 0, 0),
(84, 83, b'1', 999, 3, 'Consoles', 0, 0),
(85, 83, b'1', 999, 3, 'Series', 0, 0),
(86, 83, b'1', 999, 3, 'Characters', 0, 0),
(87, 84, b'1', 999, 4, 'Xbox', 27, 0),
(88, 84, b'1', 999, 4, 'Xbox 360', 28, 0),
(89, 84, b'1', 999, 4, 'Xbox One', 29, 0),
(90, 84, b'1', 999, 4, 'Xbox Series X', 30, 0),
(91, 3, b'1', 999, 2, 'PlayStation', 0, 0),
(92, 91, b'1', 999, 3, 'Consoles', 0, 0),
(93, 91, b'1', 999, 3, 'Series', 0, 0),
(94, 91, b'1', 999, 3, 'Characters', 0, 0),
(95, 92, b'1', 999, 4, 'PlayStation', 22, 0),
(96, 92, b'1', 999, 4, 'PlayStation 2', 23, 0),
(97, 92, b'1', 999, 4, 'PlayStation 3', 24, 0),
(98, 92, b'1', 999, 4, 'PlayStation 4', 25, 0),
(99, 92, b'1', 999, 4, 'PlayStation 5', 26, 0);

-- --------------------------------------------------------

--
-- Table structure for table `game`
--

CREATE TABLE `game` (
  `GAME_ID` int(10) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Type` int(11) NOT NULL DEFAULT 1,
  `ReleaseDate` date NOT NULL,
  `SERIES_ID` int(10) NOT NULL,
  `DEV_ID` int(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `game`
--

INSERT INTO `game` (`GAME_ID`, `Active`, `Name`, `Type`, `ReleaseDate`, `SERIES_ID`, `DEV_ID`) VALUES
(1, b'1', 'Sunset Overdrive', 1, '2014-10-28', 0, 36),
(2, b'1', 'Halo Channel', 2, '2014-11-11', 0, 0),
(3, b'1', 'Destiny', 1, '2014-00-00', 55, 13),
(15, b'1', 'Borderlands 2', 1, '0000-00-00', 10, 7),
(14, b'1', 'Halo: The Master Chief Collection', 1, '2014-11-11', 3, 3),
(11, b'1', 'L.A. Noire', 1, '2011-00-00', 0, 0),
(16, b'1', 'Grand Theft Auto V', 1, '2013-01-02', 25, 38),
(17, b'1', 'Dishonored', 1, '2012-00-00', 0, 0),
(18, b'1', 'Killer Instinct', 1, '2013-00-00', 11, 0),
(19, b'1', 'Super Smash Bros. for Wii U', 1, '2014-11-21', 9, 1),
(20, b'1', 'Project Spark', 1, '0000-00-00', 0, 35),
(21, b'1', 'LIMBO', 1, '0000-00-00', 0, 23),
(22, b'1', 'Persona 4: Golden', 1, '0000-00-00', 27, 42),
(23, b'1', 'Bad Piggies', 1, '0000-00-00', 0, 56),
(24, b'1', 'Theatrhythm Final Fantasy: Curtain Call', 1, '2014-04-24', 8, 4),
(25, b'1', 'Dragon Age II', 1, '0000-00-00', 6, 14),
(26, b'1', 'Magic 2013', 1, '0000-00-00', 30, 29),
(27, b'1', 'Ryse: Son of Rome', 1, '0000-00-00', 0, 0),
(28, b'1', 'Middle-earth: Shadow of Mordor', 1, '0000-00-00', 68, 20),
(29, b'1', 'Game of Thrones - A Telltale Games Series', 1, '2014-12-03', 0, 6),
(30, b'0', 'Viva PiÃ±ata: TIP', 1, '0000-00-00', 0, 0),
(31, b'1', 'Catherine', 1, '0000-00-00', 0, 0),
(32, b'1', 'Diablo III: Reaper of Souls', 1, '2014-08-19', 4, 17),
(33, b'1', 'Halo 5: Guardians', 1, '2015-11-27', 3, 3),
(34, b'1', 'Force Unleashed II', 1, '0000-00-00', 0, 0),
(35, b'1', 'RESIDENT EVIL 6', 1, '0000-00-00', 28, 11),
(36, b'1', 'Minecraft: Xbox 360 Edition', 1, '0000-00-00', 24, 37),
(37, b'1', 'XCOM: Enemy Within', 1, '2013-11-12', 29, 43),
(38, b'1', 'Defiance', 1, '0000-00-00', 0, 0),
(39, b'1', 'D4: Dark Dreams Dont Die', 1, '2014-09-19', 0, 0),
(40, b'1', 'StarCraft II', 1, '0000-00-00', 32, 17),
(49, b'1', 'Fallout 4', 1, '0000-00-00', 2, 2),
(42, b'1', 'BioShock Infinite', 1, '0000-00-00', 0, 0),
(43, b'1', 'Tales from the Borderlands', 1, '2014-11-26', 0, 6),
(44, b'1', 'Halo: Spartan Assault', 1, '2013-12-23', 3, 3),
(45, b'1', 'Dragon Age: Inquisition', 1, '2014-11-18', 6, 14),
(46, b'1', 'LEGO Marvel Super Heroes', 1, '0000-00-00', 15, 0),
(47, b'1', 'Ori and the Blind Forest', 1, '0000-00-00', 72, 15),
(48, b'1', 'Eternal Poison', 1, '2008-11-11', 0, 0),
(50, b'1', 'MASSIVE CHALICE', 1, '0000-00-00', 0, 8),
(51, b'1', 'Desert Ashes', 1, '0000-00-00', 0, 0),
(52, b'1', 'Super Mario Maker', 1, '0000-00-00', 1, 1),
(53, b'1', 'LEGO Batman 3: Beyond Gotham', 1, '0000-00-00', 16, 10),
(54, b'1', 'Rare Replay', 1, '0000-00-00', 0, 16),
(55, b'1', 'Dissidia: Final Fantasy', 1, '0000-00-00', 7, 5),
(56, b'1', 'Fire Emblem: Awakening', 1, '0000-00-00', 17, 18),
(57, b'1', 'Might & Magic: Clash of Heroes', 1, '0000-00-00', 0, 19),
(58, b'1', 'Batman: Arkham Knight', 1, '0000-00-00', 19, 9),
(59, b'1', 'Tom Clancy The Division', 1, '0000-00-00', 0, 0),
(60, b'1', 'The Jackbox Party Pack', 1, '0000-00-00', 34, 22),
(61, b'1', 'Xenosaga', 1, '0000-00-00', 20, 21),
(62, b'1', 'The Witcher 3: Wild Hunt', 1, '0000-00-00', 18, 24),
(63, b'1', 'Microsoft Mahjong', 1, '0000-00-00', 0, 34),
(64, b'1', 'Final Fantasy X HD', 1, '0000-00-00', 7, 5),
(65, b'1', 'The Jackbox Party Pack 2', 1, '0000-00-00', 34, 22),
(66, b'1', 'Assassin\'s Creed IV: Black Flag', 1, '2013-09-19', 21, 25),
(67, b'1', 'Call of Duty: Advanced Warfare', 1, '0000-00-00', 33, 28),
(68, b'1', 'Magic Duels', 1, '0000-00-00', 30, 29),
(69, b'1', 'Forza Horizon 2 Presents Fast & Furious', 1, '0000-00-00', 49, 30),
(70, b'1', 'Fire Emblem Fates: Birthright', 1, '2016-02-00', 17, 18),
(71, b'1', 'Defense Grid 2', 1, '0000-00-00', 0, 27),
(72, b'1', 'DmC Devil May Cry: Definitive Edition', 1, '0000-00-00', 23, 31),
(73, b'1', 'Strider', 1, '0000-00-00', 0, 32),
(74, b'1', 'Plants vs. Zombies Garden Warfare', 1, '0000-00-00', 37, 33),
(75, b'1', 'Microsoft Solitaire Collection', 1, '0000-00-00', 0, 34),
(76, b'1', 'Life Is Strange', 1, '0000-00-00', 62, 26),
(77, b'1', 'Borderlands', 1, '0000-00-00', 10, 7),
(78, b'1', 'Hand of Fate', 1, '0000-00-00', 0, 0),
(79, b'1', 'Steamworld Dig', 1, '0000-00-00', 61, 0),
(80, b'1', 'Lords of the Fallen', 1, '0000-00-00', 0, 0),
(81, b'1', 'Super Metroid', 1, '0000-00-00', 22, 1),
(82, b'1', 'Super Time Force', 1, '0000-00-00', 0, 19),
(83, b'1', 'Xbox Fitness', 1, '0000-00-00', 0, 0),
(84, b'1', 'Minecraft: Xbox One Edition', 1, '0000-00-00', 24, 37),
(85, b'1', 'Final Fantasy Type-0 HD', 1, '0000-00-00', 7, 5),
(86, b'1', 'Titanfall', 1, '0000-00-00', 40, 49),
(87, b'1', 'Minecraft', 1, '0000-00-00', 24, 37),
(88, b'1', 'Quantum Break', 1, '2016-04-00', 0, 39),
(89, b'1', 'What in the World?', 1, '0000-00-00', 0, 0),
(90, b'1', 'FINAL FANTASY XV', 1, '2016-11-29', 7, 5),
(91, b'1', 'Fallout 3', 1, '0000-00-00', 2, 2),
(92, b'1', 'TRON RUN/r', 1, '0000-00-00', 0, 0),
(93, b'1', 'Rocksmith 2014', 1, '0000-00-00', 0, 0),
(94, b'1', 'Fusion Dots', 1, '0000-00-00', 0, 0),
(95, b'1', 'Dance Dance Revolution X2', 1, '0000-00-00', 0, 0),
(96, b'1', 'Battleborn', 1, '2016-00-00', 0, 0),
(97, b'1', 'The Swapper', 1, '0000-00-00', 0, 0),
(98, b'1', 'Treasures of Montezuma Blitz', 1, '0000-00-00', 26, 40),
(99, b'1', 'WarioWare, inc.', 1, '0000-00-00', 64, 1),
(100, b'1', 'Gears of War 4', 1, '2016-00-00', 12, 45),
(101, b'1', 'Treasures of Montezuma Arena', 1, '0000-00-00', 26, 40),
(102, b'1', 'Mass Effect: Infiltrator', 1, '0000-00-00', 5, 0),
(103, b'1', 'Overwatch', 1, '2016-00-00', 0, 17),
(104, b'1', 'Disney Fantasia: Music Evolved', 1, '0000-00-00', 0, 41),
(105, b'1', 'Final Fantasy', 1, '0000-00-00', 7, 5),
(106, b'1', 'The Wolf Among Us', 1, '0000-00-00', 0, 6),
(107, b'1', 'Chaos Rings', 1, '0000-00-00', 0, 0),
(108, b'1', 'So Many Me', 1, '0000-00-00', 0, 0),
(109, b'1', 'Rogue Legacy', 1, '0000-00-00', 0, 0),
(110, b'1', 'Guitar Hero Live', 1, '0000-00-00', 31, 44),
(111, b'1', 'Killer Instinct 2 Classic', 1, '0000-00-00', 11, 47),
(112, b'1', 'The Legend of Zelda: The Minish Cap', 1, '0000-00-00', 35, 11),
(113, b'1', 'Hexic 2', 1, '0000-00-00', 0, 0),
(114, b'1', 'Fruit Ninja Kinect 2', 1, '0000-00-00', 36, 46),
(115, b'1', 'Mega Man X5', 1, '0000-00-00', 0, 0),
(116, b'1', 'Tactics Ogre: Let Us Cling Together', 1, '0000-00-00', 0, 0),
(117, b'1', 'Chivalry: Medieval Warfare', 1, '0000-00-00', 0, 0),
(118, b'1', 'Xenosaga Episode II', 1, '0000-00-00', 20, 21),
(119, b'1', 'Dead Rising 3', 1, '0000-00-00', 38, 0),
(120, b'1', 'Metroid Fusion', 1, '0000-00-00', 22, 1),
(121, b'1', 'Alan Wake', 1, '0000-00-00', 0, 39),
(122, b'1', 'Rocket League', 1, '2015-00-00', 0, 0),
(123, b'1', 'The Legend of Zelda: The Wind Waker HD', 1, '0000-00-00', 35, 1),
(124, b'1', 'Killer Instinct Classic', 1, '0000-00-00', 11, 47),
(125, b'1', 'Deus Ex: Human Revolution', 1, '0000-00-00', 39, 48),
(126, b'1', 'Conker\'s Bad Fur Day', 1, '0000-00-00', 0, 0),
(127, b'1', 'Dead or Alive 5 Last Round', 1, '0000-00-00', 69, 64),
(128, b'1', 'Final Fantasy Tactics: The War of the Lions', 1, '0000-00-00', 41, 5),
(129, b'1', 'Halo Wars 2 Beta', 1, '0000-00-00', 42, 50),
(130, b'1', 'Tales of Symphonia', 1, '0000-00-00', 43, 0),
(131, b'1', 'The Crew', 1, '0000-00-00', 0, 0),
(132, b'1', 'Neverwinter', 1, '0000-00-00', 0, 0),
(133, b'1', 'Vitamin Z', 1, '0000-00-00', 0, 0),
(134, b'1', 'Goat Simulator', 1, '0000-00-00', 0, 0),
(135, b'1', 'Pocket Trains', 1, '0000-00-00', 0, 0),
(136, b'1', 'Killer Instinct Gold', 1, '0000-00-00', 11, 16),
(137, b'1', 'Blast Corps', 1, '0000-00-00', 0, 16),
(138, b'1', 'Angry Birds Stella', 1, '0000-00-00', 52, 56),
(139, b'1', 'Metal Gear Solid V: Ground Zeroes', 1, '0000-00-00', 44, 51),
(140, b'1', 'Tumblestone', 1, '0000-00-00', 0, 0),
(141, b'1', 'Fat Princess: Piece of Cake', 1, '0000-00-00', 0, 0),
(142, b'1', 'Gears of War: Judgment', 1, '0000-00-00', 12, 12),
(143, b'1', 'Crystal Defenders', 1, '0000-00-00', 0, 0),
(144, b'1', 'Battlefield Hardline', 1, '0000-00-00', 0, 0),
(145, b'1', 'PokÃ©mon GO', 1, '2016-00-00', 45, 52),
(146, b'1', 'Tap My Katamari', 1, '2016-00-00', 0, 0),
(147, b'1', 'Tap Titans', 1, '0000-00-00', 0, 0),
(148, b'1', 'Final Fantasy: Record Keeper', 1, '0000-00-00', 7, 0),
(149, b'1', 'Hawken', 1, '0000-00-00', 0, 0),
(150, b'1', 'StreetPass Mii Plaza', 1, '0000-00-00', 0, 1),
(151, b'1', 'Hitman GO', 1, '0000-00-00', 54, 53),
(152, b'1', 'Red Dead Redemption', 1, '0000-00-00', 73, 0),
(153, b'1', 'FRU', 1, '2016-00-00', 0, 0),
(154, b'1', 'Street Fighter V', 1, '2016-00-00', 47, 11),
(155, b'1', 'Job Simulator', 1, '2016-00-00', 0, 0),
(156, b'1', 'Titanfall 2', 1, '2016-00-00', 40, 49),
(157, b'1', 'Divekick', 1, '0000-00-00', 0, 0),
(158, b'1', 'Deus Ex: Mankind Divided', 1, '2016-08-01', 39, 48),
(159, b'1', 'Hearthstone: Heroes of Warcraft', 1, '0000-00-00', 0, 17),
(160, b'1', 'Sportsfriends', 1, '0000-00-00', 0, 0),
(161, b'1', 'Space Pirate Trainer', 1, '2016-00-00', 0, 0),
(162, b'1', 'Banjo-Kazooie', 1, '0000-00-00', 48, 16),
(163, b'1', 'Crimson Dragon', 1, '0000-00-00', 0, 0),
(164, b'1', 'Forza Horizon', 1, '0000-00-00', 49, 0),
(165, b'1', 'Picross 3D: Round 2', 1, '2016-00-00', 0, 0),
(166, b'1', 'Assassin\'s Creed Chronicles: China', 1, '0000-00-00', 21, 0),
(167, b'1', 'Xenosaga Episode III', 1, '0000-00-00', 20, 21),
(168, b'1', 'Fallout Shelter', 1, '2015-00-00', 2, 2),
(169, b'1', 'Warframe', 1, '0000-00-00', 0, 0),
(170, b'1', 'Gems of War', 1, '0000-00-00', 0, 0),
(171, b'1', 'Murdered: Soul Suspect', 1, '2014-00-00', 0, 0),
(172, b'1', 'Metal Gear Solid V: The Phantom Pain', 1, '2015-00-00', 44, 51),
(173, b'1', 'Burrito Bison: Launcha Libre', 1, '2016-00-00', 0, 0),
(174, b'1', 'ReCore', 1, '2016-09-13', 0, 0),
(175, b'1', 'Terraria', 1, '0000-00-00', 0, 0),
(176, b'1', 'Minecraft: Story Mode', 1, '0000-00-00', 0, 6),
(177, b'1', 'Batman - The Telltale Series ', 1, '2016-08-02', 0, 6),
(178, b'1', 'Grow Up', 1, '2016-08-16', 0, 0),
(179, b'1', 'Spelunky', 1, '0000-00-00', 0, 0),
(180, b'1', 'XCOM 2', 1, '2016-09-27', 29, 43),
(181, b'1', 'HITMAN', 1, '2016-03-11', 46, 0),
(182, b'1', 'Dark Souls', 1, '2011-00-00', 50, 59),
(183, b'1', 'Crypt of the NecroDancer', 1, '2015-00-00', 0, 0),
(184, b'1', 'Super Mario Galaxy 2', 1, '2010-00-00', 1, 1),
(185, b'1', 'Call of Duty: Infinite Warfare', 1, '2016-11-04', 33, 54),
(186, b'1', 'Super Meat Boy', 1, '2010-01-01', 0, 0),
(187, b'1', 'Far Cry 4', 1, '2014-11-18', 51, 55),
(188, b'1', 'LEGO Dimensions', 1, '2015-09-27', 0, 10),
(189, b'1', 'Metroid II: Return of Samus', 1, '1991-00-00', 22, 1),
(190, b'1', 'SUPERHOT', 1, '2016-05-03', 75, 0),
(191, b'1', 'Deus Ex GO', 1, '2016-08-18', 54, 53),
(192, b'1', 'The Jackbox Party Pack 3', 1, '2016-10-21', 34, 22),
(193, b'1', 'Unravel', 1, '0000-00-00', 0, 0),
(194, b'1', 'Perfect Dark', 1, '0000-00-00', 0, 16),
(195, b'1', 'Assassin\'s Creed Syndicate', 1, '0000-00-00', 21, 25),
(196, b'1', 'Tomb Raider - Definitive Edition', 1, '0000-00-00', 0, 0),
(197, b'1', 'Gravity Rush', 1, '0000-00-00', 0, 0),
(198, b'1', 'Zelda II: The Adventure of Link', 1, '0000-00-00', 35, 1),
(199, b'1', 'Saints Row: Gat Out of Hell', 1, '0000-00-00', 53, 57),
(200, b'1', 'Injustice: Gods Among Us', 1, '0000-00-00', 56, 58),
(201, b'1', 'Final Fantasy Tactics A2: Grimoire of the Rift', 1, '0000-00-00', 41, 5),
(202, b'1', 'Final Fantasy: Brave Exvius', 1, '0000-00-00', 0, 0),
(203, b'1', 'Sleeping Dogs: Definitive Edition', 1, '0000-00-00', 0, 0),
(204, b'1', 'Fire Emblem Heroes', 1, '2017-02-02', 17, 0),
(205, b'1', 'Lara Croft GO', 1, '0000-00-00', 54, 53),
(206, b'1', 'Gwent: The Witcher Card Game', 1, '0000-00-00', 0, 24),
(207, b'1', 'Wolfenstein: The New Order', 1, '0000-00-00', 63, 61),
(208, b'1', 'For Honor', 1, '2017-02-14', 0, 55),
(209, b'1', 'Halo Wars 2', 1, '2017-02-21', 42, 50),
(210, b'1', 'The Legend of Zelda: Skyward Sword', 1, '0000-00-00', 35, 1),
(211, b'1', 'PewDiePie\'s Tuber Simulator', 1, '2016-09-20', 0, 0),
(212, b'1', 'Dragon Ball Xenoverse 2', 1, '0000-00-00', 59, 0),
(213, b'1', 'The Banner Saga', 1, '0000-00-00', 0, 0),
(214, b'1', 'A King\'s Tale: Final Fantasy XV', 1, '2016-11-29', 0, 0),
(215, b'1', 'Lies of Astaroth', 1, '0000-00-00', 0, 0),
(216, b'1', 'Evolve', 1, '0000-00-00', 0, 0),
(217, b'1', 'Mass Effect: Andromeda', 1, '2017-03-21', 5, 14),
(218, b'1', 'Back to the Future: The Game', 1, '0000-00-00', 0, 6),
(219, b'1', 'Super Mario Run', 1, '2017-03-22', 1, 1),
(220, b'1', 'Trove', 1, '0000-00-00', 0, 0),
(221, b'1', 'Axiom Verge', 1, '0000-00-00', 0, 0),
(222, b'1', 'The Legend of Zelda: Breath of the Wild', 1, '2017-03-03', 35, 1),
(223, b'1', 'Prey', 1, '2017-05-05', 0, 0),
(224, b'1', 'Snipperclips: Cut It Out, Together!', 1, '2017-03-03', 0, 0),
(225, b'1', 'Rick and Morty: Virtual Rick-ality', 1, '2017-04-20', 0, 0),
(226, b'1', 'Blue Dragon', 1, '0000-00-00', 0, 0),
(227, b'1', 'Phantom Dust', 1, '2017-05-16', 0, 0),
(228, b'1', 'Jet Force Gemini', 1, '0000-00-00', 0, 16),
(229, b'1', 'Beyond Good & Evil HD', 1, '0000-00-00', 0, 25),
(230, b'1', 'Ultimate Chicken Horse', 1, '0000-00-00', 0, 0),
(231, b'1', 'Watch_Dogs', 1, '0000-00-00', 0, 55),
(232, b'1', 'Destiny 2 Beta', 1, '0000-00-00', 55, 13),
(233, b'1', '#IDARB', 1, '2015-01-30', 0, 0),
(234, b'1', 'Peggle 2', 1, '0000-00-00', 0, 0),
(235, b'1', 'Runbow', 1, '2017-07-16', 0, 0),
(236, b'1', 'Toto Temple Deluxe', 1, '2015-09-30', 0, 0),
(237, b'1', 'Devil May Cry 4 Special Edition', 1, '0000-00-00', 23, 11),
(238, b'1', 'Injustice 2', 1, '2017-05-16', 56, 58),
(239, b'1', 'Marvel Heroes Omega', 1, '2017-06-30', 0, 0),
(240, b'1', 'Mario Kart 64', 1, '0000-00-00', 66, 1),
(241, b'1', 'Rivals of Aether', 1, '2017-08-22', 0, 0),
(242, b'1', 'Path of Exile', 1, '2017-08-23', 0, 0),
(243, b'1', 'Mario + Rabbids: Kingdom Battle', 1, '2017-08-29', 0, 25),
(244, b'1', 'Metroid: Samus Returns', 1, '2017-09-15', 22, 0),
(245, b'1', 'NeuroVoider', 1, '0000-00-00', 0, 0),
(246, b'1', 'Overcooked Special Edition', 1, '0000-00-00', 67, 0),
(247, b'1', 'Oxenfree', 1, '0000-00-00', 0, 0),
(248, b'1', 'Clicker Heroes', 1, '0000-00-00', 0, 0),
(249, b'1', 'Super Mario Odyssey', 1, '2017-10-27', 1, 1),
(250, b'1', 'Dark Souls III', 1, '0000-00-00', 50, 59),
(251, b'1', 'Assassin\'s Creed Origins', 1, '2017-10-27', 21, 55),
(252, b'1', 'Stranger Things: The Game', 1, '2017-10-04', 0, 0),
(254, b'1', 'Sonic Adventure 2', 1, '0000-00-00', 57, 60),
(255, b'1', 'Mortal Kombat X', 1, '0000-00-00', 58, 58),
(256, b'1', 'Chariot', 1, '0000-00-00', 0, 0),
(257, b'1', 'Lovers in a Dangerous Spacetime', 1, '0000-00-00', 0, 0),
(258, b'1', 'No Heroes Allowed: No Puzzles Either!', 1, '0000-00-00', 0, 0),
(259, b'1', 'Microsoft Bingo', 1, '0000-00-00', 0, 0),
(260, b'1', 'Destiny 2', 1, '2017-09-06', 55, 13),
(261, b'1', 'The Walking Dead: Michonne', 1, '0000-00-00', 0, 6),
(262, b'1', 'HQ Trivia', 1, '0000-00-00', 0, 0),
(263, b'1', 'SUPERHOT VR', 1, '0000-00-00', 75, 0),
(264, b'1', 'Microsoft Ultimate Word Games', 1, '0000-00-00', 0, 0),
(265, b'1', 'Shadow Complex Remastered', 1, '0000-00-00', 0, 0),
(266, b'1', 'Naruto Shippuden: Ultimate Ninja Storm 4', 1, '0000-00-00', 0, 0),
(267, b'1', 'Gang Beasts', 1, '0000-00-00', 0, 0),
(268, b'1', 'Pit People', 1, '2018-03-02', 0, 0),
(269, b'1', 'Burnout Paradise', 1, '0000-00-00', 0, 0),
(270, b'1', 'The Witness', 1, '0000-00-00', 0, 0),
(271, b'1', 'Octopath Traveler', 1, '2018-07-13', 0, 0),
(272, b'1', 'The Legend of Zelda: A Link to the Past', 1, '0000-00-00', 35, 1),
(273, b'1', 'Donkey Kong Country', 1, '0000-00-00', 60, 16),
(274, b'1', 'Dragon Ball Legends', 1, '2018-05-18', 59, 0),
(275, b'1', 'Inside', 1, '0000-00-00', 0, 23),
(276, b'1', 'SteamWorld Dig 2', 1, '0000-00-00', 61, 0),
(277, b'1', 'The Awesome Adventures of Captain Spirit', 1, '2018-06-25', 62, 26),
(278, b'1', 'Slime Rancher', 1, '0000-00-00', 0, 0),
(279, b'1', 'Death Squared', 1, '0000-00-00', 0, 0),
(280, b'1', 'OnRush', 1, '2018-06-05', 0, 0),
(281, b'1', 'Thumper', 1, '2017-07-18', 0, 0),
(282, b'1', 'Dark Souls: Remastered', 1, '2018-05-25', 50, 59),
(283, b'1', 'Super Mario World', 1, '0000-00-00', 1, 1),
(284, b'1', 'Super Mario World 2: Yoshi\'s Island', 1, '1995-08-04', 0, 1),
(285, b'1', 'Super Bomberman R', 1, '0000-00-00', 0, 0),
(286, b'1', 'DOOM', 1, '0000-00-00', 0, 0),
(287, b'1', 'Sonic CD', 1, '0000-00-00', 57, 0),
(288, b'1', 'Life is Strange 2', 1, '2018-09-27', 62, 26),
(289, b'1', 'Brawlhalla', 1, '2018-11-06', 0, 0),
(290, b'1', 'Far Cry 5', 1, '2018-03-27', 51, 55),
(291, b'1', 'Star Fox 2', 1, '0000-00-00', 0, 1),
(292, b'1', 'Super Smash Bros. Ultimate', 1, '2018-12-07', 9, 1),
(293, b'1', 'Max: The Curse of Brotherhood', 1, '0000-00-00', 0, 0),
(294, b'1', 'Call of Duty: WWII', 1, '0000-00-00', 33, 28),
(295, b'1', 'Rayman Legends', 1, '0000-00-00', 0, 25),
(296, b'1', 'SpeedRunners', 1, '0000-00-00', 0, 0),
(297, b'1', 'Overcooked', 1, '0000-00-00', 67, 0),
(298, b'1', 'Drawful 2', 1, '0000-00-00', 34, 22),
(299, b'1', 'Donut County', 1, '2018-12-18', 0, 0),
(300, b'1', 'WarioWare Gold', 1, '2018-01-04', 64, 1),
(301, b'1', 'Celeste', 1, '2018-01-26', 0, 0),
(302, b'1', 'Warios Woods', 1, '0000-00-00', 0, 0),
(303, b'1', 'Mario Kart 8 Deluxe', 1, '0000-00-00', 66, 1),
(304, b'1', 'Super Mario Party', 1, '0000-00-00', 0, 0),
(305, b'1', 'Anthem', 1, '2019-02-22', 0, 14),
(306, b'1', 'Apex Legends', 1, '2019-02-04', 0, 49),
(307, b'1', 'Life is Strange: Before The Storm', 1, '0000-00-00', 62, 0),
(308, b'1', 'Crackdown 3', 1, '2019-02-15', 0, 0),
(309, b'1', 'Devil May Cry 5', 1, '2019-03-08', 23, 11),
(310, b'1', 'Mutant Year Zero: Road to Eden', 1, '0000-00-00', 0, 0),
(311, b'1', 'SOUL CALIBUR VI', 1, '0000-00-00', 0, 0),
(312, b'1', 'Marvel vs. Capcom: Infinite', 1, '0000-00-00', 0, 11),
(313, b'1', 'Star Wars Battlefront II', 1, '0000-00-00', 65, 62),
(314, b'1', 'Monster Hunter: World', 1, '0000-00-00', 0, 11),
(315, b'1', 'Final Fantasy VII', 1, '2019-03-26', 7, 5),
(316, b'1', 'Joggernauts', 1, '0000-00-00', 0, 0),
(317, b'1', 'Wargroove', 1, '2019-02-01', 0, 0),
(318, b'1', 'NieR: Automata', 1, '0000-00-00', 75, 63),
(319, b'1', 'Surviving Mars', 1, '0000-00-00', 0, 0),
(320, b'1', 'Magic: The Gathering Arena', 1, '2018-00-00', 30, 0),
(321, b'1', 'The Elder Scrolls: Blades', 1, '0000-00-00', 0, 0),
(322, b'1', 'Human Fall Flat', 1, '0000-00-00', 0, 0),
(323, b'1', 'Wolfenstein II: The New Colossus', 1, '0000-00-00', 63, 61),
(324, b'1', 'Hollow Knight', 1, '0000-00-00', 0, 0),
(325, b'1', 'Fallout 76', 1, '0000-00-00', 2, 2),
(326, b'1', 'Cadence of Hyrule', 1, '2019-06-12', 0, 0),
(327, b'1', 'Halo: Reach', 1, '0000-00-00', 3, 13),
(328, b'1', 'Super Smash Bros. Brawl', 1, '0000-00-00', 9, 1),
(329, b'1', 'Mario Kart Wii', 1, '0000-00-00', 66, 1),
(330, b'1', 'Overcooked! 2', 1, '0000-00-00', 67, 0),
(331, b'1', 'Super Mario Maker 2', 1, '2019-06-28', 1, 1),
(332, b'1', 'Castlevania: Symphony of the Night', 1, '0000-00-00', 0, 0),
(333, b'1', 'Middle-earth: Shadow of War', 1, '0000-00-00', 68, 20),
(334, b'1', 'Stardew Valley', 1, '0000-00-00', 0, 0),
(335, b'1', 'Void Bastards', 1, '2019-05-29', 0, 0),
(336, b'1', 'Dragon Ball FighterZ', 1, '0000-00-00', 59, 0),
(337, b'1', 'Phantasy Star Online Episode I & II', 1, '0000-00-00', 71, 65),
(338, b'1', 'Outer Wilds', 1, '2019-05-29', 0, 0),
(339, b'1', 'Gears of War: Ultimate Edition', 1, '0000-00-00', 12, 45),
(340, b'1', 'Tom Clancy\'s Rainbow Six Siege', 1, '0000-00-00', 0, 0),
(341, b'1', 'Yoku\'s Island Express', 1, '0000-00-00', 0, 0),
(342, b'1', 'Final Fantasy VIII Remastered', 1, '2019-09-03', 7, 5),
(343, b'1', 'Portal Knights', 1, '0000-00-00', 0, 0),
(344, b'1', 'Gears POP!', 1, '2019-08-22', 12, 0),
(345, b'1', 'Dead Cells', 1, '0000-00-00', 0, 0),
(346, b'1', 'Gears 5', 1, '2019-09-10', 12, 45),
(347, b'1', 'Cuphead', 1, '0000-00-00', 0, 0),
(348, b'1', 'Wild Guns', 1, '0000-00-00', 0, 0),
(349, b'1', 'The King of Dragons', 1, '0000-00-00', 0, 0),
(350, b'1', 'Jump Force', 1, '2019-02-15', 0, 0),
(351, b'1', 'Gears of War 2', 1, '0000-00-00', 12, 12),
(352, b'1', 'Yooka-Laylee', 1, '0000-00-00', 0, 0),
(353, b'1', 'The Outer Worlds', 1, '2019-10-25', 0, 0),
(354, b'1', 'Minit', 1, '0000-00-00', 0, 0),
(355, b'1', 'Control', 1, '2019-08-27', 0, 39),
(356, b'1', 'Dead or Alive 6', 1, '2019-03-01', 69, 64),
(357, b'1', 'Hellblade: Senua\'s Sacrifice', 1, '0000-00-00', 0, 31),
(358, b'1', 'Dead Rising 4', 1, '0000-00-00', 38, 0),
(359, b'1', 'Rise of the Tomb Raider', 1, '0000-00-00', 0, 0),
(360, b'1', 'Afterparty', 1, '0000-00-00', 0, 0),
(361, b'1', 'The Jackbox Party Pack 5', 1, '0000-00-00', 34, 22),
(362, b'1', 'Saints Row IV: Re-Elected', 1, '0000-00-00', 53, 57),
(363, b'1', 'Bloodstained: Ritual of the Night', 1, '0000-00-00', 0, 0),
(364, b'1', 'Marvel\'s Spider-Man', 1, '0000-00-00', 69, 36),
(365, b'1', 'Sonic Mania', 1, '0000-00-00', 57, 0),
(366, b'1', 'Heave Ho', 1, '0000-00-00', 0, 0),
(367, b'1', 'Batman: Arkham Asylum', 1, '0000-00-00', 19, 9),
(368, b'1', 'Poopdie', 1, '0000-00-00', 0, 0),
(369, b'1', 'Phantasy Star Online 2', 1, '2020-03-16', 69, 65),
(370, b'1', 'God of War', 1, '0000-00-00', 0, 0),
(371, b'1', 'Sayonara Wild Hearts', 1, '0000-00-00', 0, 0),
(372, b'1', 'DEATH STRANDING', 1, '0000-00-00', 0, 51),
(373, b'1', 'Yakuza 0', 1, '2020-02-26', 78, 0),
(374, b'1', 'Ori and the Will of the Wisps', 1, '2020-03-11', 72, 15),
(375, b'1', 'LEGO Worlds', 1, '0000-00-00', 0, 10),
(376, b'1', 'Dreams', 1, '2020-02-14', 0, 0),
(377, b'1', 'Beyond: Two Souls', 1, '0000-00-00', 0, 0),
(378, b'1', 'Pewdiepie\'s Pixelings', 1, '0000-00-00', 0, 0),
(379, b'1', 'Pikuniku', 1, '0000-00-00', 0, 0),
(380, b'1', 'Final Fantasy VII Remake', 1, '2020-04-10', 7, 5),
(381, b'1', 'Bridge Constructor Portal', 1, '0000-00-00', 0, 0),
(382, b'1', 'The Jackbox Party Pack 6', 1, '0000-00-00', 34, 22),
(383, b'1', 'Streets of Rage 4', 1, '2020-04-30', 0, 0),
(384, b'1', 'Forza Horizon 4', 1, '0000-00-00', 49, 67),
(385, b'1', 'The Last Remnant Remastered', 1, '0000-00-00', 0, 5),
(386, b'1', 'Uncharted: Drake\'s Fortune', 1, '0000-00-00', 0, 0),
(387, b'1', 'Minecraft Dungeons', 1, '2020-05-26', 24, 37),
(388, b'1', 'Journey to the Savage Planet', 1, '2020-01-28', 0, 0),
(389, b'1', 'Yakuza Kiwami', 1, '2020-04-22', 78, 0),
(390, b'1', 'Thronebreaker: The Witcher Tales', 1, '0000-00-00', 0, 0),
(391, b'1', 'The Messenger', 1, '0000-00-00', 0, 0),
(392, b'1', 'Red Dead Redemption 2', 1, '0000-00-00', 73, 0),
(393, b'1', 'Paper Mario: The Origami King', 1, '2020-07-17', 74, 18),
(394, b'1', 'Cities: Skylines', 1, '0000-00-00', 0, 0),
(395, b'1', 'SUPERHOT: Mind Control Delete', 1, '2020-07-16', 75, 0),
(396, b'1', 'Battletoads', 1, '2020-08-20', 0, 0),
(397, b'1', 'Tell Me Why', 1, '2020-08-27', 0, 26),
(398, b'1', 'Final Fantasy Crystal Chronicles Remastered', 1, '2020-08-27', 7, 5),
(399, b'1', 'Enter the Gungeon', 1, '0000-00-00', 0, 0),
(400, b'1', 'Neon Abyss', 1, '0000-00-00', 0, 0),
(401, b'1', 'Carrion', 1, '2020-07-23', 0, 0),
(402, b'1', 'Spiritfarer', 1, '2020-08-18', 0, 0),
(403, b'1', 'Genshin Impact', 1, '2020-09-28', 0, 0),
(404, b'1', 'Super Mario Bros. 35', 1, '2020-10-01', 1, 0),
(405, b'1', 'Wasteland 3', 1, '2020-08-28', 0, 0),
(406, b'1', 'Dragon\'s Dogma: Dark Arisen', 1, '0000-00-00', 0, 11),
(407, b'1', 'Gears Tactics', 1, '2020-04-28', 12, 45),
(408, b'1', 'Marvel\'s Spider-Man: Miles Morales', 1, '2020-11-12', 76, 36),
(409, b'1', 'Hades', 1, '0000-00-00', 0, 0),
(410, b'1', 'Lightning Returns: Final Fantasy XIII', 1, '0000-00-00', 7, 5),
(411, b'1', 'Sonic Adventure', 1, '0000-00-00', 57, 60),
(412, b'1', 'What Remains of Edith Finch', 1, '0000-00-00', 0, 0),
(413, b'1', 'Cyberpunk 2077', 1, '2020-12-10', 0, 24),
(414, b'1', 'Tetris Effect: Connected', 1, '0000-00-00', 0, 0),
(415, b'1', 'Star Wars Jedi: Fallen Order', 1, '0000-00-00', 0, 49),
(416, b'1', 'Forza Motorsport 6', 1, '0000-00-00', 49, 30),
(417, b'1', 'Sea of Thieves', 1, '0000-00-00', 0, 16),
(418, b'1', 'Persona 5 Royal', 1, '0000-00-00', 27, 42),
(419, b'1', 'Phantasy Star Online: Blue Burst', 1, '0000-00-00', 0, 0),
(420, b'1', 'Final Fantasy XII The Zodiac Age', 1, '0000-00-00', 7, 5),
(421, b'1', 'Fallout: New Vegas', 1, '0000-00-00', 2, 0),
(422, b'1', 'Narita Boy', 1, '2021-03-30', 0, 0),
(423, b'1', 'Outriders', 1, '2021-04-01', 0, 0),
(424, b'1', 'Horizon Zero Dawn', 1, '0000-00-00', 0, 0),
(425, b'1', 'Slay The Spire', 1, '0000-00-00', 0, 0),
(426, b'1', 'No Man\'s Sky', 1, '0000-00-00', 0, 0),
(427, b'1', 'Scarlet Nexus', 1, '2021-06-25', 0, 0),
(428, b'1', 'Maneater', 1, '0000-00-00', 0, 0),
(429, b'1', 'Yakuza: Like a Dragon', 1, '0000-00-00', 78, 0),
(430, b'1', 'Darkest Dungeon', 1, '0000-00-00', 0, 0),
(431, b'1', 'World of Final Fantasy Maxima', 1, '0000-00-00', 7, 5),
(432, b'1', 'Marvel\'s Avengers', 1, '0000-00-00', 0, 0),
(433, b'1', 'The Ascent', 1, '2021-07-29', 0, 0),
(434, b'1', 'Katamari Damacy Reroll', 1, '0000-00-00', 0, 0),
(435, b'1', 'Psychonauts 2', 1, '2021-08-25', 0, 8),
(436, b'1', 'Microsoft Wordament', 1, '0000-00-00', 0, 0),
(437, b'1', 'The Artful Escape', 1, '2021-09-09', 0, 0),
(438, b'1', 'Metroid Dread', 1, '2021-10-08', 22, 0),
(439, b'1', 'Final Fantasy XIII', 1, '0000-00-00', 7, 5),
(440, b'1', 'Marvel\'s Guardians of the Galaxy', 1, '2021-10-26', 0, 48),
(441, b'1', 'Halo Infinite', 1, '2021-12-08', 3, 3),
(442, b'1', 'Halo: Spartan Strike', 1, '0000-00-00', 0, 0),
(443, b'1', 'The Forgotten City', 1, '2021-07-28', 0, 0),
(444, b'1', 'Forza Horizon 5', 1, '2021-11-09', 49, 64),
(445, b'1', 'Life is Strange: True Colors', 1, '2021-09-09', 62, 0),
(446, b'1', 'Splitgate', 1, '2021-07-27', 0, 0),
(447, b'1', 'Monster Train', 1, '0000-00-00', 0, 0),
(448, b'1', 'Dragon Quest Builders 2', 1, '2021-05-04', 0, 0),
(449, b'1', 'Unpacking', 1, '2021-11-02', 0, 0),
(450, b'1', 'The Gunk', 1, '2021-12-16', 0, 0),
(451, b'1', 'Nobody Saves the World', 1, '2022-01-18', 0, 0),
(452, b'1', 'Super Puzzle Fighter II Turbo', 1, '0000-00-00', 0, 0),
(453, b'1', 'Max Payne 2: The Fall of Max Payne', 1, '0000-00-00', 0, 39),
(454, b'1', 'South Park: The Stick of Truth', 1, '0000-00-00', 0, 0),
(455, b'1', 'Elden Ring', 1, '2022-02-25', 0, 59),
(456, b'1', 'Triangle Strategy', 1, '2022-03-04', 0, 0),
(457, b'1', 'Super Mario 3D World + Bowsers Fury', 1, '0000-00-00', 1, 1),
(458, b'1', 'Tunic', 1, '2022-03-16', 0, 0),
(459, b'1', 'Stranger of Paradise: Final Fantasy Origin', 1, '2022-03-18', 7, 66),
(460, b'1', 'Star Wars: Squadrons', 1, '0000-00-00', 0, 0),
(461, b'1', 'Phoenix Wright: Ace Attorney Trilogy', 1, '0000-00-00', 0, 0),
(462, b'1', 'Ghost of Tsushima', 1, '0000-00-00', 0, 0),
(463, b'1', 'Bugsnax', 1, '0000-00-00', 0, 0),
(464, b'1', 'Rogue Legacy 2', 1, '2022-04-28', 0, 0),
(465, b'1', 'Fall Guys', 1, '0000-00-00', 0, 0),
(466, b'1', 'PowerWash Simulator', 1, '0000-00-00', 0, 0),
(467, b'1', 'Tinykin', 1, '2022-08-30', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `gamejctplatform`
--

CREATE TABLE `gamejctplatform` (
  `GAMEjctPLATFORM_ID` int(10) NOT NULL,
  `GAME_ID` int(10) NOT NULL,
  `PLATFORM_ID` int(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gamejctplatform`
--

INSERT INTO `gamejctplatform` (`GAMEjctPLATFORM_ID`, `GAME_ID`, `PLATFORM_ID`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 1),
(14, 16, 2),
(13, 15, 2),
(12, 14, 1),
(9, 11, 2),
(15, 17, 2),
(16, 18, 1),
(17, 19, 3),
(18, 20, 1),
(19, 21, 1),
(20, 22, 5),
(21, 23, 7),
(22, 24, 4),
(23, 25, 2),
(24, 26, 2),
(25, 27, 1),
(26, 28, 1),
(27, 29, 1),
(28, 30, 2),
(29, 31, 2),
(30, 32, 1),
(31, 33, 1),
(32, 34, 2),
(33, 35, 2),
(34, 36, 2),
(35, 37, 2),
(36, 38, 2),
(37, 39, 1),
(38, 40, 6),
(39, 41, 2),
(40, 42, 2),
(41, 43, 1),
(42, 44, 1),
(43, 45, 1),
(44, 46, 1),
(45, 47, 1),
(46, 15, 1),
(47, 48, 9),
(48, 49, 1),
(49, 50, 1),
(50, 51, 5),
(51, 51, 0),
(52, 52, 3),
(53, 53, 1),
(54, 54, 1),
(55, 55, 12),
(56, 56, 4),
(57, 57, 2),
(58, 58, 1),
(59, 59, 1),
(60, 60, 1),
(61, 61, 9),
(62, 62, 1),
(63, 63, 7),
(64, 64, 5),
(65, 65, 6),
(66, 67, 1),
(67, 66, 1),
(68, 68, 1),
(69, 69, 1),
(70, 70, 4),
(71, 71, 1),
(72, 72, 1),
(73, 73, 1),
(74, 74, 1),
(75, 75, 7),
(76, 76, 1),
(77, 77, 2),
(78, 78, 1),
(79, 79, 5),
(80, 80, 1),
(81, 81, 13),
(82, 82, 1),
(83, 83, 1),
(84, 84, 1),
(85, 85, 1),
(86, 86, 1),
(87, 87, 6),
(88, 88, 1),
(89, 89, 7),
(90, 90, 1),
(91, 91, 2),
(92, 92, 1),
(93, 93, 1),
(94, 94, 7),
(95, 75, 6),
(96, 95, 9),
(97, 96, 1),
(98, 97, 5),
(99, 98, 5),
(100, 99, 14),
(101, 100, 1),
(102, 101, 5),
(103, 102, 7),
(104, 103, 1),
(105, 104, 1),
(106, 105, 7),
(107, 106, 1),
(108, 107, 7),
(109, 108, 1),
(110, 109, 5),
(111, 110, 1),
(112, 111, 1),
(113, 112, 14),
(114, 113, 2),
(115, 114, 1),
(116, 115, 8),
(117, 116, 12),
(118, 117, 1),
(119, 118, 9),
(120, 119, 1),
(121, 120, 14),
(122, 121, 2),
(123, 122, 1),
(124, 123, 3),
(125, 124, 1),
(126, 125, 2),
(127, 126, 17),
(128, 127, 1),
(129, 128, 12),
(130, 129, 1),
(131, 130, 1),
(132, 130, 18),
(133, 131, 1),
(134, 132, 1),
(135, 133, 5),
(136, 134, 1),
(137, 135, 22),
(138, 136, 17),
(139, 137, 17),
(140, 138, 7),
(141, 139, 1),
(142, 140, 1),
(143, 141, 5),
(144, 142, 2),
(145, 143, 2),
(146, 144, 1),
(147, 145, 23),
(148, 146, 23),
(149, 147, 23),
(150, 148, 23),
(151, 149, 1),
(152, 150, 4),
(153, 151, 6),
(154, 152, 2),
(155, 153, 1),
(156, 154, 11),
(157, 155, 6),
(158, 156, 1),
(159, 157, 1),
(160, 158, 1),
(161, 159, 23),
(162, 160, 11),
(163, 161, 6),
(164, 162, 2),
(165, 163, 1),
(166, 164, 2),
(167, 165, 4),
(168, 166, 1),
(169, 167, 9),
(170, 168, 23),
(171, 169, 1),
(172, 170, 1),
(173, 171, 1),
(174, 172, 1),
(175, 173, 23),
(176, 174, 1),
(177, 175, 1),
(178, 176, 1),
(179, 177, 1),
(180, 178, 1),
(181, 179, 2),
(182, 180, 1),
(183, 181, 1),
(184, 182, 2),
(185, 183, 6),
(186, 184, 19),
(187, 185, 1),
(188, 186, 2),
(189, 187, 1),
(190, 188, 1),
(191, 189, 15),
(192, 190, 1),
(193, 191, 23),
(194, 192, 1),
(195, 193, 1),
(196, 194, 2),
(197, 195, 1),
(198, 196, 1),
(199, 197, 5),
(200, 198, 16),
(201, 199, 1),
(202, 200, 5),
(203, 201, 20),
(204, 202, 23),
(205, 203, 1),
(206, 204, 23),
(207, 205, 23),
(208, 206, 1),
(209, 207, 1),
(210, 208, 1),
(211, 209, 1),
(212, 168, 1),
(213, 210, 19),
(214, 211, 23),
(215, 212, 1),
(216, 213, 1),
(217, 214, 1),
(218, 215, 1),
(219, 216, 1),
(220, 217, 1),
(221, 218, 1),
(222, 219, 23),
(223, 220, 1),
(224, 221, 1),
(225, 222, 24),
(226, 223, 1),
(227, 224, 24),
(228, 225, 6),
(229, 226, 2),
(230, 227, 1),
(231, 228, 17),
(232, 229, 2),
(233, 230, 6),
(234, 231, 1),
(235, 232, 1),
(236, 233, 1),
(237, 234, 1),
(238, 235, 1),
(239, 236, 1),
(240, 237, 1),
(241, 238, 11),
(242, 239, 1),
(243, 240, 17),
(244, 241, 1),
(245, 60, 6),
(246, 243, 24),
(247, 242, 1),
(248, 244, 4),
(249, 245, 24),
(250, 246, 24),
(251, 247, 1),
(252, 248, 1),
(253, 249, 24),
(254, 250, 1),
(255, 251, 1),
(256, 252, 1),
(257, 253, 23),
(258, 254, 2),
(259, 255, 1),
(260, 256, 1),
(261, 257, 1),
(262, 258, 5),
(263, 259, 6),
(264, 260, 1),
(265, 261, 1),
(266, 262, 23),
(267, 263, 6),
(268, 264, 6),
(269, 265, 1),
(270, 266, 1),
(271, 267, 11),
(272, 122, 11),
(273, 268, 1),
(274, 269, 2),
(275, 270, 1),
(276, 271, 24),
(277, 272, 13),
(278, 273, 13),
(279, 274, 23),
(280, 275, 1),
(281, 276, 24),
(282, 277, 1),
(283, 278, 1),
(284, 279, 1),
(285, 280, 1),
(286, 281, 1),
(287, 282, 1),
(288, 283, 13),
(289, 284, 13),
(290, 285, 1),
(291, 286, 1),
(292, 287, 2),
(293, 288, 1),
(294, 183, 1),
(295, 289, 1),
(296, 290, 1),
(297, 291, 13),
(298, 292, 24),
(299, 293, 1),
(300, 294, 1),
(301, 295, 1),
(302, 296, 1),
(303, 297, 1),
(304, 298, 1),
(305, 299, 1),
(306, 300, 4),
(307, 238, 1),
(308, 301, 1),
(309, 302, 16),
(310, 303, 24),
(311, 304, 24),
(312, 305, 1),
(313, 306, 1),
(314, 307, 1),
(315, 308, 1),
(316, 309, 1),
(317, 310, 1),
(318, 311, 1),
(319, 312, 1),
(320, 313, 1),
(321, 314, 1),
(322, 315, 1),
(323, 316, 6),
(324, 317, 1),
(325, 318, 1),
(326, 319, 1),
(327, 320, 6),
(328, 321, 23),
(329, 322, 1),
(330, 323, 1),
(331, 324, 1),
(332, 325, 1),
(333, 326, 24),
(334, 327, 2),
(335, 328, 19),
(336, 329, 19),
(337, 330, 6),
(338, 331, 24),
(339, 332, 2),
(340, 333, 1),
(341, 334, 24),
(342, 335, 1),
(343, 336, 1),
(344, 337, 18),
(345, 338, 1),
(346, 339, 1),
(347, 340, 1),
(348, 341, 1),
(349, 342, 1),
(350, 343, 24),
(351, 344, 23),
(352, 345, 1),
(353, 346, 1),
(354, 347, 6),
(355, 348, 13),
(356, 349, 13),
(357, 350, 1),
(358, 351, 2),
(359, 352, 1),
(360, 353, 1),
(361, 354, 1),
(362, 355, 1),
(363, 356, 1),
(364, 357, 1),
(365, 358, 1),
(366, 359, 1),
(367, 360, 1),
(368, 87, 1),
(369, 330, 1),
(370, 361, 1),
(371, 362, 1),
(372, 16, 1),
(373, 363, 1),
(374, 364, 11),
(375, 365, 11),
(376, 366, 6),
(377, 109, 11),
(378, 367, 1),
(379, 365, 1),
(380, 368, 23),
(381, 369, 1),
(382, 370, 11),
(383, 371, 11),
(384, 372, 11),
(385, 373, 1),
(386, 374, 1),
(387, 375, 1),
(388, 376, 11),
(389, 377, 11),
(390, 378, 23),
(391, 379, 1),
(392, 380, 11),
(393, 381, 1),
(394, 382, 6),
(395, 298, 6),
(396, 383, 1),
(397, 384, 1),
(398, 260, 11),
(399, 385, 11),
(400, 386, 11),
(401, 387, 1),
(402, 388, 1),
(403, 389, 1),
(404, 390, 1),
(405, 391, 1),
(406, 392, 1),
(407, 393, 24),
(408, 394, 1),
(409, 395, 1),
(410, 396, 1),
(411, 397, 1),
(412, 398, 11),
(413, 399, 1),
(414, 400, 1),
(415, 401, 1),
(416, 402, 1),
(417, 403, 11),
(418, 404, 24),
(419, 405, 1),
(420, 406, 1),
(421, 407, 1),
(422, 408, 11),
(423, 409, 24),
(424, 410, 2),
(425, 411, 2),
(426, 412, 11),
(427, 177, 11),
(428, 412, 1),
(429, 413, 1),
(430, 414, 1),
(431, 415, 1),
(432, 416, 1),
(433, 417, 1),
(434, 418, 11),
(435, 419, 6),
(436, 420, 1),
(437, 421, 2),
(438, 422, 1),
(439, 423, 1),
(440, 424, 11),
(441, 425, 23),
(442, 423, 25),
(443, 260, 25),
(444, 414, 25),
(445, 395, 25),
(446, 384, 25),
(447, 426, 25),
(448, 427, 25),
(449, 428, 25),
(450, 429, 25),
(451, 430, 1),
(452, 431, 1),
(453, 432, 25),
(454, 433, 25),
(455, 434, 1),
(456, 435, 25),
(457, 436, 23),
(458, 409, 25),
(459, 374, 25),
(460, 437, 25),
(461, 438, 24),
(462, 439, 2),
(463, 440, 25),
(464, 441, 25),
(465, 442, 6),
(466, 443, 25),
(467, 444, 25),
(468, 445, 25),
(469, 446, 1),
(470, 447, 25),
(471, 448, 1),
(472, 449, 1),
(473, 450, 25),
(474, 451, 25),
(475, 452, 2),
(476, 453, 21),
(477, 454, 1),
(478, 455, 25),
(479, 456, 24),
(480, 457, 24),
(481, 458, 25),
(482, 459, 11),
(483, 460, 25),
(484, 461, 1),
(485, 75, 23),
(486, 462, 11),
(487, 463, 25),
(488, 464, 25),
(489, 465, 25),
(490, 466, 25),
(491, 413, 25),
(492, 467, 25);

-- --------------------------------------------------------

--
-- Table structure for table `gdronescan`
--

CREATE TABLE `gdronescan` (
  `gDroneScan_ID` int(10) NOT NULL,
  `SpiritManager_ID` int(10) NOT NULL,
  `target_ID` int(10) NOT NULL,
  `DateScanned` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gdronescan`
--

INSERT INTO `gdronescan` (`gDroneScan_ID`, `SpiritManager_ID`, `target_ID`, `DateScanned`) VALUES
(1, 7, 9, '2026-12-16 19:59:54'),
(2, 7, 10, '2026-12-16 20:00:13'),
(3, 7, 5, '2026-12-16 20:00:38'),
(4, 7, 2, '2026-12-16 20:00:50'),
(5, 7, 4, '2026-12-16 20:04:48'),
(6, 7, 11, '2026-12-16 23:48:37');

-- --------------------------------------------------------

--
-- Table structure for table `gfeedback`
--

CREATE TABLE `gfeedback` (
  `gfeedback_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `version` varchar(30) NOT NULL,
  `text` varchar(500) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `gfeudresult`
--

CREATE TABLE `gfeudresult` (
  `gfeudresult_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `finished` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = played all the rounds (3 misses ends the game early)',
  `rewardCredits` int(11) NOT NULL DEFAULT 0,
  `rewardXp` int(11) NOT NULL DEFAULT 0,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `gfeudround`
--

CREATE TABLE `gfeudround` (
  `gfeudround_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `roundNo` int(11) NOT NULL DEFAULT 1,
  `surveyCat_ID` int(11) NOT NULL DEFAULT 0,
  `survey_ID` int(11) NOT NULL,
  `surveyanswer_ID` int(11) NOT NULL DEFAULT 0,
  `textAnswer` varchar(255) NOT NULL DEFAULT '',
  `nbPoint` int(11) NOT NULL DEFAULT 0,
  `isMiss` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `ghero`
--

CREATE TABLE `ghero` (
  `ghero_ID` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `name` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `galaxycard_ID` int(10) NOT NULL DEFAULT 0,
  `galaxyfaction_ID` int(10) NOT NULL DEFAULT 0,
  `basePower` int(10) NOT NULL DEFAULT 150,
  `health` int(10) NOT NULL,
  `armor` int(10) NOT NULL,
  `damage` int(10) NOT NULL,
  `movement` int(10) NOT NULL DEFAULT 3,
  `m_hits` int(10) NOT NULL DEFAULT 3,
  `m_damagetype_ID` int(10) NOT NULL DEFAULT 0,
  `r_hits` int(10) NOT NULL DEFAULT 1,
  `r_damagetype_ID` int(10) NOT NULL DEFAULT 0,
  `note` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ghero`
--

INSERT INTO `ghero` (`ghero_ID`, `active`, `tierLevel`, `name`, `title`, `galaxycard_ID`, `galaxyfaction_ID`, `basePower`, `health`, `armor`, `damage`, `movement`, `m_hits`, `m_damagetype_ID`, `r_hits`, `r_damagetype_ID`, `note`) VALUES
(1, 1, 1, 'Asha', 'ArexClan First Lieutenant', 7, 36, 160, 171, 43, 43, 3, 2, 17, 3, 3, 'Morvenn Vahl'),
(2, 1, 1, 'Villon', 'Battle Medic', 16, 31, 100, 126, 29, 35, 3, 3, 17, 0, 0, 'Baldr'),
(3, 1, 1, 'Reyno', 'Void Crusader', 18, 31, 100, 133, 26, 21, 4, 3, 15, 0, 0, 'Hascule'),
(4, 1, 5, '', '', 0, 0, 150, 180, 45, 19, 3, 3, 15, 0, 0, 'Trajann'),
(5, 1, 5, '', '', 0, 0, 157, 171, 39, 27, 3, 6, 17, 3, 3, 'Helbrecht'),
(6, 1, 1, 'Cyklops', 'B-Sec Officer', 8, 0, 100, 60, 18, 55, 2, 1, 14, 1, 3, 'Certus'),
(7, 1, 1, 'Bayton', '', 14, 0, 120, 95, 24, 60, 3, 1, 17, 0, 0, 'Godswyl'),
(8, 1, 1, 'Megarms', '', 3, 0, 125, 120, 22, 18, 2, 3, 17, 3, 3, 'Burchard'),
(9, 1, 1, 'Neon', '', 2, 0, 115, 70, 18, 45, 3, 1, 14, 3, 6, 'Calandis'),
(10, 1, 1, 'Sera', '', 12, 0, 105, 55, 11, 15, 3, 2, 19, 2, 19, 'Xybia'),
(11, 1, 2, 'Leon', '', 4, 0, 130, 108, 30, 36, 3, 4, 14, 3, 2, 'Lucien'),
(12, 1, 1, 'Scrappy', '', 5, 0, 125, 96, 20, 36, 4, 2, 6, 0, 0, 'Exitor-Rho');

-- --------------------------------------------------------

--
-- Table structure for table `gherobattle`
--

CREATE TABLE `gherobattle` (
  `gherobattle_ID` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `battleStatus` int(11) NOT NULL DEFAULT 1,
  `challenger_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL DEFAULT 0,
  `myTeam` text DEFAULT NULL,
  `oppTeam` text DEFAULT NULL,
  `result` int(11) NOT NULL DEFAULT 0,
  `rewards` text DEFAULT NULL,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gherobattle`
--

INSERT INTO `gherobattle` (`gherobattle_ID`, `active`, `battleStatus`, `challenger_ID`, `spiritmanager_ID`, `myTeam`, `oppTeam`, `result`, `rewards`, `DateCreated`, `DateEdit`) VALUES
(1, 1, 3, 7, 0, '[{\"heroId\":5,\"level\":1,\"name\":\"Bayton\",\"img\":14,\"power\":396,\"hp\":95,\"armor\":24,\"dmg\":60,\"mHits\":1,\"mPierce\":40,\"rHits\":0,\"rPierce\":0},{\"heroId\":9,\"level\":1,\"name\":\"Cyklops\",\"img\":8,\"power\":331,\"hp\":60,\"armor\":18,\"dmg\":55,\"mHits\":1,\"mPierce\":1,\"rHits\":1,\"rPierce\":20},{\"heroId\":4,\"level\":1,\"name\":\"Neon\",\"img\":2,\"power\":321,\"hp\":70,\"armor\":18,\"dmg\":45,\"mHits\":1,\"mPierce\":1,\"rHits\":3,\"rPierce\":30}]', '[{\"name\":\"Station Defender\",\"img\":0,\"power\":236,\"hp\":81,\"armor\":19,\"dmg\":24,\"mHits\":2,\"mPierce\":20,\"rHits\":0,\"rPierce\":0,\"heroId\":0,\"level\":1},{\"name\":\"Station Defender\",\"img\":0,\"power\":236,\"hp\":81,\"armor\":19,\"dmg\":24,\"mHits\":2,\"mPierce\":20,\"rHits\":0,\"rPierce\":0,\"heroId\":0,\"level\":1},{\"name\":\"Station Defender\",\"img\":0,\"power\":236,\"hp\":81,\"armor\":19,\"dmg\":24,\"mHits\":2,\"mPierce\":20,\"rHits\":0,\"rPierce\":0,\"heroId\":0,\"level\":1}]', 1, '[{\"heroId\":5,\"name\":\"Bayton\",\"img\":14,\"xp\":16,\"ko\":3,\"dmg\":123,\"levelBefore\":1,\"expBefore\":0,\"needBefore\":25,\"levelAfter\":1,\"expAfter\":16,\"needAfter\":25},{\"heroId\":9,\"name\":\"Cyklops\",\"img\":8,\"xp\":10,\"ko\":0,\"dmg\":108,\"levelBefore\":1,\"expBefore\":0,\"needBefore\":25,\"levelAfter\":1,\"expAfter\":10,\"needAfter\":25},{\"heroId\":4,\"name\":\"Neon\",\"img\":2,\"xp\":10,\"ko\":0,\"dmg\":234,\"levelBefore\":1,\"expBefore\":15,\"needBefore\":25,\"levelAfter\":2,\"expAfter\":0,\"needAfter\":42}]', '2026-12-09 20:49:16', '2026-12-09 21:49:19'),
(2, 1, 3, 7, 0, '[{\"heroId\":5,\"level\":1,\"name\":\"Bayton\",\"img\":14,\"power\":396,\"hp\":95,\"armor\":24,\"dmg\":60,\"mHits\":1,\"mPierce\":40,\"rHits\":0,\"rPierce\":0},{\"heroId\":9,\"level\":1,\"name\":\"Cyklops\",\"img\":8,\"power\":331,\"hp\":60,\"armor\":18,\"dmg\":55,\"mHits\":1,\"mPierce\":1,\"rHits\":1,\"rPierce\":20},{\"heroId\":4,\"level\":2,\"name\":\"Neon\",\"img\":2,\"power\":321,\"hp\":70,\"armor\":18,\"dmg\":45,\"mHits\":1,\"mPierce\":1,\"rHits\":3,\"rPierce\":30}]', '[{\"name\":\"Station Defender\",\"img\":0,\"power\":236,\"hp\":81,\"armor\":19,\"dmg\":24,\"mHits\":2,\"mPierce\":20,\"rHits\":0,\"rPierce\":0,\"heroId\":0,\"level\":1},{\"name\":\"Station Defender\",\"img\":0,\"power\":236,\"hp\":81,\"armor\":19,\"dmg\":24,\"mHits\":2,\"mPierce\":20,\"rHits\":0,\"rPierce\":0,\"heroId\":0,\"level\":1},{\"name\":\"Station Defender\",\"img\":0,\"power\":236,\"hp\":81,\"armor\":19,\"dmg\":24,\"mHits\":2,\"mPierce\":20,\"rHits\":0,\"rPierce\":0,\"heroId\":0,\"level\":1}]', 1, '[{\"heroId\":5,\"name\":\"Bayton\",\"img\":14,\"xp\":16,\"ko\":3,\"dmg\":123,\"levelBefore\":1,\"expBefore\":16,\"needBefore\":25,\"levelAfter\":2,\"expAfter\":7,\"needAfter\":42},{\"heroId\":9,\"name\":\"Cyklops\",\"img\":8,\"xp\":10,\"ko\":0,\"dmg\":108,\"levelBefore\":1,\"expBefore\":10,\"needBefore\":25,\"levelAfter\":1,\"expAfter\":20,\"needAfter\":25},{\"heroId\":4,\"name\":\"Neon\",\"img\":2,\"xp\":9,\"ko\":0,\"dmg\":234,\"levelBefore\":2,\"expBefore\":0,\"needBefore\":42,\"levelAfter\":2,\"expAfter\":9,\"needAfter\":42}]', '2026-12-10 14:31:35', '2026-12-10 14:41:14'),
(3, 1, 3, 7, 0, '[{\"heroId\":5,\"level\":2,\"name\":\"Bayton\",\"img\":14,\"power\":396,\"hp\":95,\"armor\":24,\"dmg\":60,\"mHits\":1,\"mPierce\":40,\"rHits\":0,\"rPierce\":0},{\"heroId\":9,\"level\":2,\"name\":\"Cyklops\",\"img\":8,\"power\":331,\"hp\":60,\"armor\":18,\"dmg\":55,\"mHits\":1,\"mPierce\":1,\"rHits\":1,\"rPierce\":20},{\"heroId\":4,\"level\":2,\"name\":\"Neon\",\"img\":2,\"power\":321,\"hp\":70,\"armor\":18,\"dmg\":45,\"mHits\":1,\"mPierce\":1,\"rHits\":3,\"rPierce\":30}]', '[{\"name\":\"Station Defender\",\"img\":0,\"power\":236,\"hp\":81,\"armor\":19,\"dmg\":24,\"mHits\":2,\"mPierce\":20,\"rHits\":0,\"rPierce\":0,\"heroId\":0,\"level\":1},{\"name\":\"Station Defender\",\"img\":0,\"power\":236,\"hp\":81,\"armor\":19,\"dmg\":24,\"mHits\":2,\"mPierce\":20,\"rHits\":0,\"rPierce\":0,\"heroId\":0,\"level\":1},{\"name\":\"Station Defender\",\"img\":0,\"power\":236,\"hp\":81,\"armor\":19,\"dmg\":24,\"mHits\":2,\"mPierce\":20,\"rHits\":0,\"rPierce\":0,\"heroId\":0,\"level\":1}]', 1, '[{\"heroId\":5,\"name\":\"Bayton\",\"img\":14,\"xp\":15,\"ko\":3,\"dmg\":123,\"levelBefore\":2,\"expBefore\":7,\"needBefore\":42,\"levelAfter\":2,\"expAfter\":22,\"needAfter\":42},{\"heroId\":9,\"name\":\"Cyklops\",\"img\":8,\"xp\":9,\"ko\":0,\"dmg\":108,\"levelBefore\":2,\"expBefore\":24,\"needBefore\":42,\"levelAfter\":2,\"expAfter\":33,\"needAfter\":42},{\"heroId\":4,\"name\":\"Neon\",\"img\":2,\"xp\":9,\"ko\":0,\"dmg\":234,\"levelBefore\":2,\"expBefore\":38,\"needBefore\":42,\"levelAfter\":3,\"expAfter\":5,\"needAfter\":63}]', '2026-12-16 20:09:18', '2026-12-16 20:09:56');

-- --------------------------------------------------------

--
-- Table structure for table `gherojctmanager`
--

CREATE TABLE `gherojctmanager` (
  `gherojctmanager_ID` int(11) NOT NULL,
  `ghero_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(10) NOT NULL DEFAULT 0,
  `exp` int(10) NOT NULL DEFAULT 0,
  `galaxycard_ID` int(10) NOT NULL DEFAULT 0,
  `heroLevel` int(10) NOT NULL DEFAULT 1,
  `starLevel` int(10) NOT NULL DEFAULT 1,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `basePower` int(10) NOT NULL DEFAULT 150,
  `health` int(10) NOT NULL,
  `armor` int(10) NOT NULL,
  `damage` int(10) NOT NULL,
  `alertMsg` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gherojctmanager`
--

INSERT INTO `gherojctmanager` (`gherojctmanager_ID`, `ghero_ID`, `spiritmanager_ID`, `exp`, `galaxycard_ID`, `heroLevel`, `starLevel`, `tierLevel`, `basePower`, `health`, `armor`, `damage`, `alertMsg`) VALUES
(1, 10, 7, 22, 12, 1, 2, 1, 105, 55, 11, 15, 0),
(4, 9, 7, 49, 2, 3, 1, 1, 115, 70, 18, 45, 0),
(5, 7, 7, 12, 14, 3, 1, 1, 120, 95, 24, 60, 0),
(8, 8, 7, 4, 3, 2, 1, 1, 125, 120, 22, 18, 0),
(9, 6, 7, 35, 8, 3, 1, 1, 100, 60, 18, 55, 0);

-- --------------------------------------------------------

--
-- Table structure for table `gloginfail`
--

CREATE TABLE `gloginfail` (
  `gloginfail_ID` int(11) NOT NULL,
  `loginName` varchar(30) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `glootboxjctmanager`
--

CREATE TABLE `glootboxjctmanager` (
  `gLootboxJctManager_ID` int(10) NOT NULL,
  `galaxylootbox_ID` int(10) NOT NULL,
  `spiritmanager_ID` int(10) NOT NULL,
  `Qty` int(100) NOT NULL,
  `totalClaim` int(11) NOT NULL,
  `totalOpen` int(11) NOT NULL,
  `DateLastClaim` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateNextClaim` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateLastOpen` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `glootboxjctmanager`
--

INSERT INTO `glootboxjctmanager` (`gLootboxJctManager_ID`, `galaxylootbox_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`, `totalOpen`, `DateLastClaim`, `DateNextClaim`, `DateLastOpen`) VALUES
(1, 1, 7, 3, 41, 1, '2026-12-17 01:53:11', '2026-12-18 01:53:11', '2026-12-03 02:27:28'),
(5, 2, 7, 2, 28, 2, '2026-12-17 01:53:11', '2026-12-19 01:53:11', '2026-12-10 02:01:37'),
(6, 1, 4, 1, 3, 1, '2025-08-01 16:34:05', '2025-08-02 16:34:05', '2025-07-18 18:53:48'),
(7, 2, 4, 2, 2, 0, '2025-07-18 18:53:37', '2025-07-20 18:53:37', NULL),
(8, 1, 9, 1, 2, 2, '2025-07-12 16:01:06', '2025-07-13 16:01:06', '2025-07-12 16:01:24'),
(9, 2, 9, 2, 2, 0, '2025-07-12 16:01:16', '2025-07-14 16:01:16', NULL),
(17, 2, 5, 0, 2, 1, '2026-09-16 21:03:01', '2026-09-18 21:03:01', '2026-09-16 21:03:02'),
(18, 1, 5, 0, 2, 1, '2026-09-16 20:59:53', '2026-09-17 20:59:53', '2026-09-16 20:59:54'),
(19, 3, 5, 1, 3, 1, '2026-03-24 17:01:35', '2026-03-24 23:01:35', '2025-08-30 20:50:26'),
(20, 3, 7, 25, 26, 1, '2026-12-17 01:53:11', '2026-12-17 07:53:11', '2025-09-14 17:19:24'),
(21, 7, 7, 6, 6, 0, '2026-12-03 03:21:25', '2026-12-03 15:21:25', NULL),
(22, 4, 7, 15, 15, 0, '2026-12-17 01:53:11', '2026-12-18 01:53:11', NULL),
(23, 5, 7, 41, 41, 0, '2026-12-17 01:53:11', '2026-12-18 01:53:11', NULL),
(24, 1, 2, 0, 1, 1, '2026-03-17 17:39:42', '2026-03-18 17:39:42', '2026-03-17 17:39:44'),
(25, 5, 2, 1, 1, 0, '2026-03-17 18:34:53', '2026-03-18 18:34:53', NULL),
(26, 2, 2, 0, 1, 1, '2026-03-18 02:51:13', '2026-03-20 02:51:13', '2026-03-18 02:51:21'),
(27, 5, 3, 3, 3, 0, '2026-03-29 02:02:54', '2026-03-30 02:02:54', NULL),
(28, 3, 3, 2, 2, 0, '2026-03-29 02:03:00', '2026-03-29 08:03:00', NULL),
(29, 5, 5, 1, 1, 0, '2026-03-24 16:47:17', '2026-03-25 16:47:17', NULL),
(30, 6, 5, 1, 1, 0, '2026-03-24 17:01:40', '2026-03-24 23:01:40', NULL),
(31, 6, 7, 5, 5, 0, '2026-12-17 01:53:11', '2026-12-17 07:53:11', NULL),
(32, 4, 3, 1, 1, 0, '2026-03-29 02:03:06', '2026-03-30 02:03:06', NULL),
(33, 5, 4, 1, 1, 0, '2026-04-19 19:55:26', '2026-04-20 19:55:26', NULL),
(34, 7, 4, 1, 1, 0, '2026-04-19 19:55:36', '2026-04-20 07:55:36', NULL),
(35, 3, 4, 1, 1, 0, '2026-04-19 19:55:52', '2026-04-20 01:55:52', NULL),
(36, 9, 7, 1, 3, 0, '2026-09-30 17:20:23', '2026-09-30 23:20:23', NULL),
(37, 3, 11, 4, 4, 0, '2026-12-17 04:30:40', '2026-12-17 10:30:40', NULL),
(38, 5, 11, 5, 5, 0, '2026-12-17 04:30:40', '2026-12-18 04:30:40', NULL),
(39, 9, 11, 1, 1, 0, '2026-09-30 00:32:36', '2026-09-30 06:32:36', NULL),
(40, 8, 7, 5, 5, 0, '2026-12-17 01:53:11', '2026-12-17 06:53:11', NULL),
(41, 1, 11, 2, 3, 3, '2026-12-17 04:30:40', '2026-12-18 04:30:40', '2026-12-17 04:30:50'),
(42, 2, 11, 2, 3, 1, '2026-12-17 04:30:40', '2026-12-19 04:30:40', '2026-12-04 21:04:28'),
(43, 4, 11, 3, 3, 0, '2026-12-17 04:30:40', '2026-12-18 04:30:40', NULL),
(44, 6, 11, 3, 3, 0, '2026-12-17 04:30:40', '2026-12-17 10:30:40', NULL),
(45, 7, 11, 1, 1, 0, '2026-12-03 07:11:30', '2026-12-03 19:11:30', NULL),
(46, 11, 7, 2, 2, 0, '2026-12-17 01:53:11', '2026-12-17 07:53:11', NULL),
(47, 8, 11, 2, 2, 0, '2026-12-17 04:30:40', '2026-12-17 09:30:40', NULL),
(48, 11, 11, 2, 2, 0, '2026-12-17 04:30:40', '2026-12-17 10:30:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `glorejctmanager`
--

CREATE TABLE `glorejctmanager` (
  `glorejctmanager_ID` int(10) NOT NULL,
  `galaxylore_ID` int(10) NOT NULL,
  `spiritmanager_ID` int(10) NOT NULL,
  `NbShard` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `glorejctmanager`
--

INSERT INTO `glorejctmanager` (`glorejctmanager_ID`, `galaxylore_ID`, `spiritmanager_ID`, `NbShard`) VALUES
(1, 3, 4, 1),
(7, 10, 1, 1),
(8, 3, 2, 1),
(9, 13, 3, 1),
(10, 4, 5, 1),
(11, 6, 2, 1),
(12, 4, 4, 1),
(13, 5, 7, 4),
(14, 6, 1, 1),
(15, 10, 7, 2),
(16, 11, 7, 7),
(17, 14, 7, 1),
(18, 15, 7, 2),
(19, 6, 7, 1),
(20, 7, 7, 2),
(21, 16, 7, 4),
(22, 13, 7, 2),
(23, 12, 7, 1),
(24, 1, 7, 1),
(25, 2, 7, 3),
(26, 18, 7, 1),
(27, 19, 7, 1),
(28, 20, 7, 2),
(29, 17, 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `gmigration`
--

CREATE TABLE `gmigration` (
  `name` varchar(80) NOT NULL,
  `DateRun` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gmigration`
--

INSERT INTO `gmigration` (`name`, `DateRun`) VALUES
('bibbage_close_old_rooms', '2026-12-10 01:48:35');

-- --------------------------------------------------------

--
-- Table structure for table `gmission`
--

CREATE TABLE `gmission` (
  `gmission_ID` int(11) NOT NULL,
  `gmissionCat_ID` int(10) NOT NULL,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `name` varchar(255) NOT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `maxProgress` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gmission`
--

INSERT INTO `gmission` (`gmission_ID`, `gmissionCat_ID`, `active`, `name`, `tierLevel`, `maxProgress`) VALUES
(1, 1, b'1', 'Answer 3 Survey questions', 1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `gnpcjctmanager`
--

CREATE TABLE `gnpcjctmanager` (
  `gnpcjctmanager_ID` int(11) NOT NULL,
  `galaxynpc_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(10) NOT NULL DEFAULT 0,
  `exp` int(10) NOT NULL DEFAULT 0,
  `heroLevel` int(10) NOT NULL DEFAULT 1,
  `shardQty` int(10) NOT NULL DEFAULT 0,
  `starLevel` int(10) NOT NULL DEFAULT 0,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `basePower` int(10) NOT NULL DEFAULT 1,
  `health` int(10) NOT NULL DEFAULT 1,
  `armor` int(10) NOT NULL DEFAULT 0,
  `damage` int(10) NOT NULL DEFAULT 1,
  `alertMsg` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gnpcjctmanager`
--

INSERT INTO `gnpcjctmanager` (`gnpcjctmanager_ID`, `galaxynpc_ID`, `spiritmanager_ID`, `exp`, `heroLevel`, `shardQty`, `starLevel`, `tierLevel`, `basePower`, `health`, `armor`, `damage`, `alertMsg`) VALUES
(10, 5, 7, 0, 1, 1, 1, 1, 1, 2, 0, 1, 1),
(11, 6, 7, 0, 1, 1, 0, 1, 1, 2, 0, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `gplayeranswer`
--

CREATE TABLE `gplayeranswer` (
  `gplayeranswer_ID` int(11) NOT NULL,
  `gplayergameround_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `textAnswer` varchar(255) NOT NULL,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gplayeranswer`
--

INSERT INTO `gplayeranswer` (`gplayeranswer_ID`, `gplayergameround_ID`, `spiritmanager_ID`, `textAnswer`, `DateCreated`) VALUES
(2, 1, 7, 'Samus', '2026-06-01 21:42:09'),
(4, 1, 4, 'Gamecube', '2026-06-07 21:41:36');

-- --------------------------------------------------------

--
-- Table structure for table `gplayergame`
--

CREATE TABLE `gplayergame` (
  `gplayergame_ID` int(11) NOT NULL,
  `galaxyactivity_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(10) NOT NULL DEFAULT 0,
  `guild_ID` int(10) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `title` varchar(255) NOT NULL,
  `gameStatus_ID` int(11) NOT NULL DEFAULT 1,
  `gameItem_ID` int(11) NOT NULL DEFAULT 0,
  `currentRound` int(11) NOT NULL DEFAULT 1,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateEdit` timestamp NOT NULL DEFAULT current_timestamp(),
  `maxRounds` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 to 3 rounds',
  `mode` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 guild room, 2 public question of the week',
  `deadline` datetime DEFAULT NULL COMMENT 'public mode: end of the current phase',
  `finishedDate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gplayergame`
--

INSERT INTO `gplayergame` (`gplayergame_ID`, `galaxyactivity_ID`, `spiritmanager_ID`, `guild_ID`, `active`, `title`, `gameStatus_ID`, `gameItem_ID`, `currentRound`, `DateCreated`, `DateEdit`, `maxRounds`, `mode`, `deadline`, `finishedDate`) VALUES
(1, 12, 7, 4, 1, 'Guild Bibbage 1', 3, 0, 1, '2026-05-07 19:23:53', '2026-06-07 21:56:06', 1, 1, NULL, NULL),
(2, 12, 7, 4, 1, 'Guild Bibbage 2', 1, 0, 1, '2026-05-11 19:08:02', '2026-05-11 19:08:02', 1, 1, NULL, NULL),
(3, 12, 0, 0, 1, 'Question of the week', 2, 0, 1, '2026-12-10 01:52:01', '2026-12-10 01:52:01', 1, 2, '2026-12-16 20:52:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gplayergameround`
--

CREATE TABLE `gplayergameround` (
  `gplayergameround_ID` int(11) NOT NULL,
  `gplayergame_ID` int(11) NOT NULL,
  `survey_ID` int(11) NOT NULL,
  `roundNb` int(11) NOT NULL DEFAULT 1,
  `question` varchar(200) DEFAULT NULL COMMENT 'player question (survey_ID 0)',
  `trueAnswer` varchar(80) DEFAULT NULL,
  `author_ID` int(11) NOT NULL DEFAULT 0 COMMENT 'the player who wrote the question, 0 = the game'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gplayergameround`
--

INSERT INTO `gplayergameround` (`gplayergameround_ID`, `gplayergame_ID`, `survey_ID`, `roundNb`, `question`, `trueAnswer`, `author_ID`) VALUES
(1, 1, 79, 1, NULL, NULL, 0),
(2, 1, 78, 2, NULL, NULL, 0),
(3, 2, 78, 1, NULL, NULL, 0),
(4, 3, 78, 1, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `gplayerinvite`
--

CREATE TABLE `gplayerinvite` (
  `gplayerinvite_ID` int(11) NOT NULL,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `invitedBy_ID` int(11) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gplayerinvite`
--

INSERT INTO `gplayerinvite` (`gplayerinvite_ID`, `gplayergame_ID`, `spiritmanager_ID`, `invitedBy_ID`, `DateAdded`) VALUES
(1, 2, 9, 7, '2026-12-17 01:21:54');

-- --------------------------------------------------------

--
-- Table structure for table `gplayerjctmanager`
--

CREATE TABLE `gplayerjctmanager` (
  `gplayerjctmanager_ID` int(11) NOT NULL,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `playerStatus` int(11) NOT NULL DEFAULT 1,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gplayerjctmanager`
--

INSERT INTO `gplayerjctmanager` (`gplayerjctmanager_ID`, `gplayergame_ID`, `spiritmanager_ID`, `playerStatus`, `DateCreated`) VALUES
(1, 1, 7, 2, '2026-05-09 20:59:08'),
(3, 2, 7, 2, '2026-05-11 20:30:27'),
(4, 1, 4, 2, '2026-05-20 17:49:42');

-- --------------------------------------------------------

--
-- Table structure for table `gplayerpick`
--

CREATE TABLE `gplayerpick` (
  `gplayerpick_ID` int(11) NOT NULL,
  `gplayergameround_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `pickAnswer_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gplayerpick`
--

INSERT INTO `gplayerpick` (`gplayerpick_ID`, `gplayergameround_ID`, `spiritmanager_ID`, `pickAnswer_ID`, `DateCreated`) VALUES
(1, 1, 7, 4, '2026-12-10 20:11:28');

-- --------------------------------------------------------

--
-- Table structure for table `gplayerquestion`
--

CREATE TABLE `gplayerquestion` (
  `gplayerquestion_ID` int(11) NOT NULL,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `question` varchar(200) NOT NULL,
  `trueAnswer` varchar(80) NOT NULL,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gplayerquestion`
--

INSERT INTO `gplayerquestion` (`gplayerquestion_ID`, `gplayergame_ID`, `spiritmanager_ID`, `question`, `trueAnswer`, `DateCreated`) VALUES
(1, 2, 7, 'Oh really at least 10 character', 'Gnaaa', '2026-12-17 01:22:44');

-- --------------------------------------------------------

--
-- Table structure for table `gplayerresult`
--

CREATE TABLE `gplayerresult` (
  `gplayerresult_ID` int(11) NOT NULL,
  `gplayergame_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `truthFound` int(11) NOT NULL DEFAULT 0,
  `fooled` int(11) NOT NULL DEFAULT 0,
  `finalRank` int(11) NOT NULL DEFAULT 0,
  `rewardCredits` int(11) NOT NULL DEFAULT 0,
  `rewardXp` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `gplayerstat`
--

CREATE TABLE `gplayerstat` (
  `spiritmanager_ID` int(11) NOT NULL,
  `games` int(11) NOT NULL DEFAULT 0,
  `wins` int(11) NOT NULL DEFAULT 0,
  `points` int(11) NOT NULL DEFAULT 0,
  `truthFound` int(11) NOT NULL DEFAULT 0,
  `fooled` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `gprobeintelspent`
--

CREATE TABLE `gprobeintelspent` (
  `gprobeintelspent_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `shards` int(11) NOT NULL DEFAULT 0,
  `lore_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gprobeintelspent`
--

INSERT INTO `gprobeintelspent` (`gprobeintelspent_ID`, `spiritmanager_ID`, `shards`, `lore_ID`, `DateCreated`) VALUES
(1, 7, 2, 2, '2026-12-10 19:02:56'),
(2, 7, 2, 2, '2026-12-10 19:03:14');

-- --------------------------------------------------------

--
-- Table structure for table `gprobelaunch`
--

CREATE TABLE `gprobelaunch` (
  `gprobelaunch_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `probeType` tinyint(4) NOT NULL DEFAULT 1,
  `sponsor_ID` int(11) NOT NULL DEFAULT 0,
  `direction` tinyint(4) NOT NULL DEFAULT 1,
  `range` tinyint(4) NOT NULL DEFAULT 1,
  `credits` int(11) NOT NULL DEFAULT 0,
  `intel` int(11) NOT NULL DEFAULT 0,
  `rechargeHours` int(11) NOT NULL DEFAULT 0,
  `result` text DEFAULT NULL,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gprobelaunch`
--

INSERT INTO `gprobelaunch` (`gprobelaunch_ID`, `spiritmanager_ID`, `probeType`, `sponsor_ID`, `direction`, `range`, `credits`, `intel`, `rechargeHours`, `result`, `DateCreated`) VALUES
(1, 7, 1, 0, 2, 1, 9, 1, 0, '{\"type\":1,\"dir\":2,\"range\":1,\"size\":5,\"center\":2,\"sponsor\":null,\"spaces\":[{\"x\":2,\"y\":1,\"credits\":9,\"anomaly\":false}],\"credits\":9,\"intel\":1,\"anomalies\":0,\"dice\":0,\"bonus\":0,\"saved\":0,\"rechargeHours\":0}', '2026-12-09 21:00:27'),
(2, 7, 3, 0, 1, 1, 0, 1, 30, '{\"type\":3,\"dir\":1,\"range\":1,\"size\":5,\"center\":2,\"sponsor\":null,\"spaces\":[{\"x\":1,\"y\":2,\"credits\":0,\"anomaly\":false}],\"credits\":0,\"intel\":1,\"anomalies\":0,\"dice\":1,\"bonus\":0,\"saved\":-6,\"rechargeHours\":30}', '2026-12-09 21:21:17'),
(3, 7, 2, 1, 2, 2, 24, 2, 0, '{\"type\":2,\"dir\":2,\"range\":2,\"size\":5,\"center\":2,\"sponsor\":\"Final Fantasy\",\"spaces\":[{\"x\":2,\"y\":1,\"credits\":0,\"anomaly\":false},{\"x\":2,\"y\":0,\"credits\":24,\"anomaly\":false}],\"credits\":24,\"intel\":2,\"anomalies\":0,\"dice\":0,\"bonus\":0,\"saved\":0,\"rechargeHours\":0}', '2026-12-10 18:02:55'),
(4, 7, 3, 0, 2, 2, 0, 2, 24, '{\"type\":3,\"dir\":2,\"range\":2,\"size\":5,\"center\":2,\"sponsor\":null,\"spaces\":[{\"x\":2,\"y\":1,\"credits\":0,\"anomaly\":false},{\"x\":2,\"y\":0,\"credits\":0,\"anomaly\":false}],\"credits\":0,\"intel\":2,\"anomalies\":0,\"dice\":3,\"bonus\":1,\"saved\":0,\"rechargeHours\":24}', '2026-12-16 20:55:58'),
(5, 7, 1, 0, 1, 1, 24, 1, 0, '{\"type\":1,\"dir\":1,\"range\":1,\"size\":5,\"center\":2,\"sponsor\":null,\"spaces\":[{\"x\":1,\"y\":2,\"credits\":24,\"anomaly\":false}],\"credits\":24,\"intel\":1,\"anomalies\":0,\"dice\":0,\"bonus\":0,\"saved\":0,\"rechargeHours\":0}', '2026-12-16 20:56:33');

-- --------------------------------------------------------

--
-- Table structure for table `graidjctmanager`
--

CREATE TABLE `graidjctmanager` (
  `gRaidJctManager_ID` int(10) NOT NULL,
  `galaxyraid_ID` int(10) NOT NULL,
  `spiritmanager_ID` int(10) NOT NULL,
  `guild_ID` int(11) NOT NULL DEFAULT 0,
  `Qty` int(100) NOT NULL,
  `totalClaim` int(11) NOT NULL,
  `totalDamage` int(11) NOT NULL,
  `DateLastClaim` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateNextClaim` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateLastOpen` timestamp NULL DEFAULT NULL,
  `totalFights` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `graidjctmanager`
--

INSERT INTO `graidjctmanager` (`gRaidJctManager_ID`, `galaxyraid_ID`, `spiritmanager_ID`, `guild_ID`, `Qty`, `totalClaim`, `totalDamage`, `DateLastClaim`, `DateNextClaim`, `DateLastOpen`, `totalFights`) VALUES
(4, 1, 5, 0, 0, 1, 5, '2025-08-31 15:57:29', '2025-09-01 03:57:29', NULL, 0),
(5, 1, 7, 4, 0, 15, 854, '2026-12-17 01:20:25', '2026-12-17 13:20:25', NULL, 2),
(6, 1, 4, 4, 0, 1, 3, '2026-04-19 19:35:20', '2026-04-20 07:35:20', NULL, 0),
(7, 1, 2, 5, 0, 3, 8, '2026-04-21 20:35:14', '2026-04-22 08:35:14', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `granklist`
--

CREATE TABLE `granklist` (
  `granklist_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `survey_ID` int(11) NOT NULL,
  `size` tinyint(4) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `cost` int(11) NOT NULL DEFAULT 0,
  `expGained` int(11) NOT NULL DEFAULT 0,
  `reviewStatus` tinyint(4) NOT NULL DEFAULT 0,
  `score` tinyint(4) NOT NULL DEFAULT 0,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateCompleted` datetime DEFAULT NULL,
  `DateSubmitted` datetime DEFAULT NULL,
  `DateShared` datetime DEFAULT NULL,
  `guild_ID` int(11) NOT NULL DEFAULT 0,
  `DateSold` datetime DEFAULT NULL,
  `soldFor` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `granklist`
--

INSERT INTO `granklist` (`granklist_ID`, `spiritmanager_ID`, `survey_ID`, `size`, `status`, `featured`, `cost`, `expGained`, `reviewStatus`, `score`, `DateCreated`, `DateCompleted`, `DateSubmitted`, `DateShared`, `guild_ID`, `DateSold`, `soldFor`) VALUES
(2, 7, 81, 3, 1, 1, 100, 6, 2, 5, '2026-12-16 22:23:28', '2026-12-16 22:34:56', '2026-12-16 22:41:57', '2026-12-16 22:41:54', 4, NULL, 0),
(3, 7, 72, 3, 1, 0, 100, 3, 0, 0, '2026-12-16 22:54:23', '2026-12-16 22:58:50', NULL, NULL, 0, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `granklistitem`
--

CREATE TABLE `granklistitem` (
  `granklistitem_ID` int(11) NOT NULL,
  `granklist_ID` int(11) NOT NULL,
  `surveychoice_ID` int(11) NOT NULL DEFAULT 0,
  `title` varchar(120) NOT NULL,
  `pos` int(11) NOT NULL,
  `locked` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `granklistitem`
--

INSERT INTO `granklistitem` (`granklistitem_ID`, `granklist_ID`, `surveychoice_ID`, `title`, `pos`, `locked`) VALUES
(5, 2, 128, 'Fire Emblem: Fortunes Weave', 2, 1),
(6, 2, 129, 'Grand Theft Auto VI', 1, 1),
(8, 2, 0, 'Gears of War: E-Day', 3, 1),
(9, 3, 81, 'Final Fantasy VII', 1, 1),
(10, 3, 83, 'Super Mario RPG', 2, 1),
(12, 3, 82, 'Final Fantasy VIII', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `granklistvote`
--

CREATE TABLE `granklistvote` (
  `granklist_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `vote` tinyint(4) NOT NULL,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `gresourcejctmanager`
--

CREATE TABLE `gresourcejctmanager` (
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyResource_ID` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 0,
  `totalFound` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `gshardjctmanager`
--

CREATE TABLE `gshardjctmanager` (
  `gShardJctManager_ID` int(10) NOT NULL,
  `galaxyShardType_ID` int(10) NOT NULL,
  `galaxyshard_ID` int(10) NOT NULL,
  `spiritmanager_ID` int(10) NOT NULL,
  `Qty` int(100) NOT NULL,
  `totalClaim` int(11) NOT NULL,
  `DateLastClaim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gshardjctmanager`
--

INSERT INTO `gshardjctmanager` (`gShardJctManager_ID`, `galaxyShardType_ID`, `galaxyshard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`, `DateLastClaim`) VALUES
(1, 0, 2, 7, 4, 12, '2026-12-01 22:32:48'),
(2, 0, 3, 7, 2, 9, '2026-09-16 20:48:57'),
(3, 0, 14, 7, 5, 13, '2026-09-22 19:56:29'),
(4, 0, 8, 7, 5, 10, '2026-09-30 17:25:03'),
(5, 0, 12, 7, 1, 17, '2026-12-17 05:49:20'),
(6, 0, 8, 4, 2, 2, '2025-07-18 18:53:48'),
(7, 0, 5, 7, 7, 7, '2025-08-01 14:10:34'),
(8, 0, 4, 7, 16, 13, '2026-12-03 04:12:34'),
(9, 0, 2, 9, 1, 1, '2025-07-12 16:01:24'),
(10, 0, 13, 5, 1, 1, '2025-08-15 14:20:25'),
(11, 0, 15, 5, 1, 1, '2025-08-30 20:50:26'),
(12, 0, 10, 7, 1, 1, '2025-09-14 17:19:24'),
(13, 0, 14, 2, 2, 1, '2026-03-17 17:39:44'),
(14, 0, 5, 2, 2, 1, '2026-03-18 02:51:21'),
(15, 0, 18, 7, 10, 5, '2026-10-01 19:00:11'),
(16, 0, 19, 7, 6, 3, '2026-12-10 02:01:37'),
(17, 0, 2, 5, 4, 2, '2026-09-16 20:59:54'),
(18, 0, 19, 5, 2, 1, '2026-09-16 20:57:56'),
(19, 0, 5, 5, 2, 1, '2026-09-16 21:03:02'),
(20, 0, 18, 11, 2, 1, '2026-12-04 21:04:28'),
(21, 0, 2, 11, 2, 1, '2026-12-17 04:30:50');

-- --------------------------------------------------------

--
-- Table structure for table `gskilljctmanager`
--

CREATE TABLE `gskilljctmanager` (
  `gskilljctmanager_ID` int(10) NOT NULL,
  `galaxyskill_ID` int(10) NOT NULL,
  `spiritmanager_ID` int(10) NOT NULL,
  `NbExp` int(10) NOT NULL,
  `tierLevel` int(10) NOT NULL DEFAULT 1,
  `alertMsg` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gskilljctmanager`
--

INSERT INTO `gskilljctmanager` (`gskilljctmanager_ID`, `galaxyskill_ID`, `spiritmanager_ID`, `NbExp`, `tierLevel`, `alertMsg`) VALUES
(14, 9, 4, 2, 1, 0),
(15, 12, 3, 1, 1, 0),
(16, 12, 2, 1, 1, 0),
(17, 8, 2, 1, 1, 0),
(18, 12, 4, 1, 1, 0),
(19, 8, 7, 1, 1, 0),
(20, 8, 1, 1, 1, 0),
(21, 13, 7, 16, 1, 0),
(22, 13, 4, 1, 1, 0),
(23, 13, 2, 4, 1, 0),
(24, 14, 7, 16, 1, 0),
(25, 1, 7, 1, 1, 0),
(26, 2, 11, 1, 1, 0),
(27, 11, 7, 8, 1, 0),
(28, 14, 11, 1, 1, 0),
(29, 15, 7, 2, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `gstorychoicejctmanager`
--

CREATE TABLE `gstorychoicejctmanager` (
  `gStoryChoiceJctManager_ID` int(11) NOT NULL,
  `galaxystory_ID` int(11) NOT NULL,
  `galaxystorychoice_ID` int(11) NOT NULL,
  `SpiritManager_ID` int(11) NOT NULL,
  `DateChosen` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gstorychoicejctmanager`
--

INSERT INTO `gstorychoicejctmanager` (`gStoryChoiceJctManager_ID`, `galaxystory_ID`, `galaxystorychoice_ID`, `SpiritManager_ID`, `DateChosen`) VALUES
(1, 21, 1, 11, '2026-12-04 16:07:01'),
(2, 23, 4, 11, '2026-12-04 16:07:21'),
(3, 21, 1, 7, '2026-12-04 18:45:19'),
(4, 30, 9, 7, '2026-12-16 19:50:08'),
(5, 48, 11, 7, '2026-12-16 19:52:37'),
(6, 26, 5, 7, '2026-12-16 20:37:56');

-- --------------------------------------------------------

--
-- Table structure for table `gstoryprogressjctmanager`
--

CREATE TABLE `gstoryprogressjctmanager` (
  `gStoryProgressJctManager_ID` int(11) NOT NULL,
  `SpiritManager_ID` int(11) NOT NULL,
  `galaxystoryCat_ID` int(11) NOT NULL,
  `galaxystory_ID` int(11) NOT NULL DEFAULT 0,
  `DateEdit` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `gsummon`
--

CREATE TABLE `gsummon` (
  `gsummon_ID` int(10) NOT NULL,
  `galaxySummonType_ID` int(10) NOT NULL,
  `galaxycard_ID` int(10) NOT NULL,
  `spiritmanager_ID` int(10) NOT NULL,
  `Qty` int(100) NOT NULL,
  `totalClaim` int(11) NOT NULL,
  `pending` int(10) NOT NULL DEFAULT 1,
  `nbSummoned` int(11) NOT NULL DEFAULT 0,
  `DateLastClaim` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateFirstClaim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gsummon`
--

INSERT INTO `gsummon` (`gsummon_ID`, `galaxySummonType_ID`, `galaxycard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`, `pending`, `nbSummoned`, `DateLastClaim`, `DateFirstClaim`) VALUES
(1, 0, 12, 7, 7, 7, 0, 0, '2026-05-20 16:23:07', '2026-03-18 19:40:22'),
(2, 0, 8, 7, 5, 5, 0, 1, '2026-12-10 02:01:33', '2026-03-18 19:49:37'),
(3, 0, 13, 7, 2, 2, 0, 1, '2026-05-25 22:41:16', '2026-03-18 19:49:44'),
(4, 0, 3, 7, 14, 14, 0, 1, '2026-10-06 19:50:19', '2026-03-18 19:51:23'),
(5, 0, 19, 7, 4, 4, 0, 1, '2026-06-24 19:19:17', '2026-03-18 19:55:07'),
(6, 0, 16, 7, 1, 1, 0, 1, '2026-03-18 20:12:08', '2026-03-18 20:10:24'),
(7, 0, 10, 7, 2, 2, 0, 1, '2026-03-18 20:12:08', '2026-03-18 20:11:32'),
(8, 0, 14, 7, 11, 11, 0, 1, '2026-12-03 04:14:04', '2026-03-18 20:11:49'),
(9, 0, 18, 7, 3, 3, 0, 1, '2026-12-17 01:56:44', '2026-03-18 20:21:14'),
(10, 0, 5, 7, 1, 1, 0, 1, '2026-03-18 20:24:25', '2026-03-18 20:24:02'),
(11, 0, 1, 7, 3, 3, 0, 1, '2026-11-20 23:50:34', '2026-03-18 20:24:07'),
(12, 0, 2, 7, 7, 7, 0, 1, '2026-10-01 16:16:58', '2026-03-18 20:24:16'),
(13, 0, 12, 3, 7, 7, 0, 3, '2026-03-18 20:56:41', '2026-03-18 20:26:34'),
(14, 0, 8, 3, 3, 3, 0, 3, '2026-03-18 20:55:47', '2026-03-18 20:26:57'),
(15, 0, 19, 3, 3, 3, 0, 2, '2026-03-18 20:55:33', '2026-03-18 20:27:03'),
(16, 0, 14, 3, 7, 7, 0, 5, '2026-03-21 23:27:06', '2026-03-18 20:27:07'),
(17, 0, 3, 3, 2, 2, 0, 4, '2026-03-18 20:55:27', '2026-03-18 20:27:10'),
(18, 0, 2, 3, 5, 5, 0, 1, '2026-03-18 20:56:30', '2026-03-18 20:28:09'),
(19, 0, 4, 3, 2, 2, 0, 1, '2026-03-18 20:52:14', '2026-03-18 20:33:34'),
(20, 0, 16, 3, 2, 2, 0, 2, '2026-03-18 20:49:11', '2026-03-18 20:40:05'),
(21, 0, 18, 3, 2, 2, 0, 2, '2026-03-18 20:56:22', '2026-03-18 20:50:08'),
(22, 0, 7, 3, 1, 1, 0, 1, '2026-03-18 21:02:32', '2026-03-18 20:56:44'),
(23, 0, 7, 7, 1, 1, 0, 2, '2026-03-18 21:22:58', '2026-03-18 21:22:53'),
(24, 0, 15, 7, 3, 3, 0, 1, '2026-09-16 20:40:25', '2026-03-18 21:41:28'),
(25, 0, 15, 3, 1, 1, 0, 2, '2026-03-21 23:27:00', '2026-03-21 23:26:57'),
(26, 0, 5, 3, 2, 2, 0, 2, '2026-03-29 02:03:09', '2026-03-21 23:27:01'),
(27, 0, 14, 5, 1, 1, 0, 13, '2026-03-24 16:47:27', '2026-03-24 16:47:25'),
(28, 0, 8, 4, 2, 2, 0, 8, '2026-04-19 19:56:05', '2026-04-19 19:55:54'),
(29, 0, 4, 7, 4, 4, 0, 3, '2026-11-20 22:31:20', '2026-04-24 20:05:23'),
(30, 0, 17, 7, 1, 1, 0, 1, '2026-05-09 16:32:23', '2026-05-09 16:32:08'),
(31, 0, 12, 11, 1, 1, 0, 15, '2026-09-30 00:32:46', '2026-09-30 00:32:44'),
(32, 0, 18, 11, 1, 1, 0, 5, '2026-10-01 16:22:08', '2026-10-01 16:20:13'),
(34, 0, 8, 11, 1, 1, 0, 1, '2026-12-04 21:08:22', '2026-12-04 21:07:21'),
(35, 0, 7, 11, 1, 1, 0, 3, '2026-12-17 04:30:00', '2026-12-17 04:29:56');

-- --------------------------------------------------------

--
-- Table structure for table `gsurveybet`
--

CREATE TABLE `gsurveybet` (
  `gSurveyBet_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `surveychoice_ID` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `payout` int(11) NOT NULL DEFAULT 0,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gsurveybet`
--

INSERT INTO `gsurveybet` (`gSurveyBet_ID`, `spiritmanager_ID`, `surveychoice_ID`, `amount`, `status`, `payout`, `DateAdded`, `DateEdit`) VALUES
(1, 7, 104, 25, 0, 0, '2026-12-16 23:15:18', '2026-12-16 23:15:18'),
(2, 7, 106, 25, 0, 0, '2026-12-16 23:49:34', '2026-12-16 23:49:34');

-- --------------------------------------------------------

--
-- Table structure for table `gtokenjctmanager`
--

CREATE TABLE `gtokenjctmanager` (
  `gtokenjctmanager_ID` int(11) NOT NULL,
  `galaxytokentype_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `Qty` int(11) NOT NULL,
  `qtyMax` int(11) NOT NULL,
  `totalNb` int(11) NOT NULL,
  `DateLastClaim` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateLastOpen` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gtokenjctmanager`
--

INSERT INTO `gtokenjctmanager` (`gtokenjctmanager_ID`, `galaxytokentype_ID`, `spiritmanager_ID`, `Qty`, `qtyMax`, `totalNb`, `DateLastClaim`, `DateLastOpen`) VALUES
(5, 5, 7, 0, 10, 45, '2026-12-17 01:53:11', NULL),
(6, 5, 2, 2, 10, 3, '2026-03-17 18:34:54', NULL),
(7, 5, 4, 0, 10, 2, '2026-04-19 19:55:26', NULL),
(8, 3, 7, 8, 10, 18, '2026-12-17 03:17:27', NULL),
(9, 6, 7, 6, 10, 30, '2026-12-17 04:15:32', NULL),
(10, 2, 7, 9, 10, 24, '2026-12-17 01:09:18', NULL),
(11, 5, 3, 0, 10, 5, '2026-03-29 02:02:54', NULL),
(12, 5, 1, 1, 10, 1, '2026-02-12 21:25:51', NULL),
(13, 3, 2, 3, 0, 3, '2026-02-22 02:09:24', NULL),
(14, 2, 2, 3, 0, 3, '2026-02-22 02:09:26', NULL),
(15, 6, 2, 5, 0, 5, '2026-02-22 02:09:27', NULL),
(16, 3, 3, 3, 0, 3, '2026-02-22 02:11:31', NULL),
(17, 2, 3, 3, 0, 3, '2026-02-22 02:11:31', NULL),
(18, 6, 3, 5, 0, 5, '2026-02-22 02:11:33', NULL),
(19, 5, 5, 0, 10, 1, '2026-03-24 16:47:17', NULL),
(20, 3, 5, 3, 10, 3, '2026-03-24 17:01:40', NULL),
(21, 2, 4, 3, 10, 3, '2026-04-19 19:55:36', NULL),
(22, 5, 11, 2, 10, 5, '2026-12-17 04:30:40', NULL),
(23, 7, 7, 19, 10, 3, '2026-09-30 17:20:23', NULL),
(24, 3, 11, 10, 10, 13, '2026-12-17 04:30:40', NULL),
(25, 2, 11, 10, 10, 10, '2026-12-10 21:02:22', NULL),
(26, 9, 7, 8, 10, 3, '2026-12-17 01:51:55', NULL),
(27, 8, 7, 10, 10, 13, '2026-12-17 01:53:11', NULL),
(28, 11, 7, 2, 3, 1, '2026-12-17 02:07:55', NULL),
(29, 9, 11, 10, 10, 0, '2026-12-10 21:02:22', NULL),
(30, 6, 11, 10, 10, 18, '2026-12-17 04:30:40', NULL),
(31, 8, 11, 10, 10, 13, '2026-12-17 04:30:40', NULL),
(32, 10, 7, 2, 3, 0, '2026-12-17 01:44:26', NULL),
(33, 7, 11, 10, 10, 0, '2026-12-17 04:29:34', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gtriviaround`
--

CREATE TABLE `gtriviaround` (
  `gtriviaround_ID` int(11) NOT NULL,
  `gtriviarun_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `step` int(11) NOT NULL DEFAULT 1,
  `survey_ID` int(11) NOT NULL,
  `textAnswer` varchar(255) NOT NULL DEFAULT '',
  `isCorrect` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gtriviaround`
--

INSERT INTO `gtriviaround` (`gtriviaround_ID`, `gtriviarun_ID`, `spiritmanager_ID`, `step`, `survey_ID`, `textAnswer`, `isCorrect`, `DateCreated`) VALUES
(1, 1, 7, 1, 88, 'Mars', 1, '2026-12-17 02:59:28'),
(2, 1, 7, 2, 86, 'Titanfall', 0, '2026-12-17 02:59:31'),
(3, 1, 7, 2, 89, 'Atlantic Ocean', 0, '2026-12-17 02:59:34'),
(4, 1, 7, 2, 87, 'Trivium', 0, '2026-12-17 02:59:35'),
(5, 2, 7, 1, 85, 'Persona', 0, '2026-12-17 03:08:38'),
(6, 2, 7, 1, 90, '1983', 0, '2026-12-17 03:08:40'),
(7, 2, 7, 1, 91, 'Perth', 0, '2026-12-17 03:08:42');

-- --------------------------------------------------------

--
-- Table structure for table `gtriviarun`
--

CREATE TABLE `gtriviarun` (
  `gtriviarun_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 playing, 2 won (all steps), 3 out of lives',
  `step` int(11) NOT NULL DEFAULT 1 COMMENT 'step being played',
  `lives` int(11) NOT NULL DEFAULT 3,
  `score` int(11) NOT NULL DEFAULT 0 COMMENT 'questions answered right',
  `currentSurvey_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateEdit` timestamp NOT NULL DEFAULT current_timestamp(),
  `rewardCredits` int(11) NOT NULL DEFAULT 0,
  `rewardXp` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gtriviarun`
--

INSERT INTO `gtriviarun` (`gtriviarun_ID`, `spiritmanager_ID`, `galaxyactivitystep_ID`, `status`, `step`, `lives`, `score`, `currentSurvey_ID`, `DateCreated`, `DateEdit`, `rewardCredits`, `rewardXp`) VALUES
(1, 7, 6, 3, 2, 0, 1, 0, '2026-12-17 02:59:06', '2026-12-17 02:59:35', 10, 2),
(2, 7, 6, 3, 1, 0, 0, 0, '2026-12-17 03:08:35', '2026-12-17 03:08:42', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `gturnchoice`
--

CREATE TABLE `gturnchoice` (
  `gTurnChoice_ID` int(10) NOT NULL,
  `turn_ID` int(10) NOT NULL,
  `spiritmanager_ID` int(10) NOT NULL,
  `droneDir` int(10) NOT NULL DEFAULT 0,
  `dPosX` int(10) NOT NULL DEFAULT 0,
  `dPosY` int(10) NOT NULL DEFAULT 0,
  `fightSkill_ID` int(10) NOT NULL DEFAULT 0,
  `loreSkill_ID` int(10) NOT NULL DEFAULT 0,
  `dateLogin` timestamp NOT NULL DEFAULT current_timestamp(),
  `loginStreak` int(11) NOT NULL,
  `rewardCredit` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gturnchoice`
--

INSERT INTO `gturnchoice` (`gTurnChoice_ID`, `turn_ID`, `spiritmanager_ID`, `droneDir`, `dPosX`, `dPosY`, `fightSkill_ID`, `loreSkill_ID`, `dateLogin`, `loginStreak`, `rewardCredit`) VALUES
(7, 1, 1, 1, 0, 1, 0, 7, '2023-11-12 20:42:52', 0, 0),
(8, 1, 2, 4, -1, 0, 0, 9, '2023-11-12 20:42:52', 0, 0),
(9, 1, 3, 5, 1, 1, 0, 7, '2023-11-12 20:42:52', 0, 0),
(10, 1, 4, 8, -1, 1, 0, 9, '2023-11-12 20:42:52', 0, 0),
(11, 1, 5, 2, 1, 0, 0, 9, '2023-11-12 20:42:52', 0, 0),
(12, 2, 1, 1, 0, 2, 0, 8, '2023-11-12 20:42:52', 0, 0),
(13, 2, 2, 4, -2, 0, 6, 9, '2023-11-12 20:42:52', 0, 0),
(14, 2, 3, 2, 2, 1, 0, 8, '2023-11-12 20:42:52', 0, 0),
(15, 2, 4, 1, -2, 1, 6, 9, '2023-11-12 20:42:52', 0, 0),
(16, 2, 5, 2, 2, 0, 4, 7, '2023-11-12 20:42:52', 0, 0),
(18, 3, 1, 1, 0, 3, 0, 0, '2023-11-12 20:42:52', 0, 0),
(19, 3, 2, 4, -3, 0, 0, 0, '2023-11-12 20:42:52', 0, 0),
(20, 3, 3, 3, 0, 0, 0, 0, '2023-11-12 20:42:52', 0, 0),
(21, 3, 4, 4, -2, 2, 0, 9, '2023-11-12 20:42:52', 0, 0),
(22, 3, 5, 2, 3, 0, 0, 0, '2023-11-12 20:42:52', 0, 0),
(23, 4, 4, 4, -3, 2, 0, 9, '2023-11-12 20:42:52', 1, 0),
(24, 4, 1, 4, -1, 3, 0, 8, '2023-11-12 20:42:52', 1, 0),
(25, 4, 3, 2, 3, 0, 0, 0, '2023-11-12 20:42:52', 1, 0),
(26, 4, 2, 3, -3, -1, 0, 8, '2023-11-12 20:42:52', 1, 0),
(27, 4, 5, 0, 0, 0, 0, 0, '2024-02-26 21:33:29', 1, 50),
(28, 4, 7, 1, 0, 1, 0, 8, '2024-05-26 13:20:11', 0, 50),
(29, 4, 8, 4, -1, 0, 0, 0, '2024-07-19 16:03:56', 0, 50),
(30, 4, 9, 2, 1, 0, 0, 0, '2024-12-30 01:04:27', 0, 50),
(31, 4, 10, 0, 0, 0, 0, 0, '2025-08-01 17:44:31', 0, 50),
(32, 4, 11, 4, -1, 0, 0, 0, '2026-12-10 21:52:50', 0, 0),
(33, 0, 7, 2, 1, 1, 0, 0, '2026-12-17 00:59:24', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `guild`
--

CREATE TABLE `guild` (
  `guild_ID` int(10) NOT NULL,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Descr` text NOT NULL,
  `guildLvl` int(11) NOT NULL DEFAULT 1,
  `guildExp` int(11) NOT NULL DEFAULT 0,
  `guildLeader_ID` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `guild`
--

INSERT INTO `guild` (`guild_ID`, `active`, `Name`, `Descr`, `guildLvl`, `guildExp`, `guildLeader_ID`) VALUES
(1, b'1', 'Tech', '', 1, 0, 0),
(2, b'1', 'Warrior', '', 1, 0, 0),
(3, b'1', 'Psychic', '', 1, 0, 0),
(4, b'1', 'Bistou Guild', '', 2, 0, 0),
(5, b'1', 'Saiger Revengence', '', 1, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `guildactivity`
--

CREATE TABLE `guildactivity` (
  `guildactivity_ID` int(11) NOT NULL,
  `guild_ID` int(11) NOT NULL,
  `galaxyactivity_ID` int(11) NOT NULL,
  `kind` tinyint(4) NOT NULL DEFAULT 0,
  `activityItem_ID` int(11) NOT NULL DEFAULT 0,
  `spiritmanager_ID` int(11) NOT NULL,
  `totalDamage` int(11) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `guildactivity`
--

INSERT INTO `guildactivity` (`guildactivity_ID`, `guild_ID`, `galaxyactivity_ID`, `kind`, `activityItem_ID`, `spiritmanager_ID`, `totalDamage`, `DateCreated`) VALUES
(1, 4, 0, 1, 1, 4, 5, '2026-04-30 15:45:24'),
(2, 4, 0, 1, 1, 7, 4, '2026-04-30 16:50:35'),
(3, 4, 0, 1, 1, 7, 5, '2026-04-30 18:27:12'),
(4, 4, 0, 1, 1, 7, 5, '2026-05-04 19:57:29'),
(5, 4, 0, 1, 1, 7, 3, '2026-05-07 18:27:54'),
(6, 4, 0, 1, 1, 7, 3, '2026-05-09 16:44:03'),
(7, 4, 0, 1, 1, 7, 5, '2026-12-11 00:05:10'),
(8, 4, 0, 2, 1, 7, 564, '2026-12-11 00:05:33'),
(9, 4, 0, 1, 1, 7, 6, '2026-12-17 01:20:25'),
(10, 4, 0, 2, 1, 7, 225, '2026-12-17 02:07:55');

-- --------------------------------------------------------

--
-- Table structure for table `guildjctmanager`
--

CREATE TABLE `guildjctmanager` (
  `guildjctmanager_ID` int(11) NOT NULL,
  `guild_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `guildrole` int(11) NOT NULL DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `guildjctmanager`
--

INSERT INTO `guildjctmanager` (`guildjctmanager_ID`, `guild_ID`, `spiritmanager_ID`, `guildrole`) VALUES
(1, 4, 4, 1),
(2, 4, 10, 3),
(3, 4, 9, 3),
(4, 4, 7, 3),
(5, 5, 2, 1),
(6, 5, 3, 2),
(7, 5, 1, 3),
(8, 5, 5, 3);

-- --------------------------------------------------------

--
-- Table structure for table `guildjctraid`
--

CREATE TABLE `guildjctraid` (
  `guildjctraid_ID` int(11) NOT NULL,
  `guild_ID` int(11) NOT NULL,
  `galaxyraid_ID` int(11) NOT NULL,
  `currentHP` int(10) NOT NULL,
  `DateEdit` timestamp NOT NULL DEFAULT current_timestamp(),
  `rewarded` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 once the defeat rewards were handed out',
  `DateDefeated` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `guildjctraid`
--

INSERT INTO `guildjctraid` (`guildjctraid_ID`, `guild_ID`, `galaxyraid_ID`, `currentHP`, `DateEdit`, `rewarded`, `DateDefeated`) VALUES
(1, 5, 1, 970, '2026-04-21 20:35:14', 0, NULL),
(2, 4, 1, 0, '2026-12-17 02:07:55', 1, '2026-12-17 02:07:55');

-- --------------------------------------------------------

--
-- Table structure for table `guildnotice`
--

CREATE TABLE `guildnotice` (
  `guildnotice_ID` int(11) NOT NULL,
  `guild_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `kind` varchar(20) NOT NULL DEFAULT 'levelup',
  `value` int(11) NOT NULL DEFAULT 0,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `guildnotice`
--

INSERT INTO `guildnotice` (`guildnotice_ID`, `guild_ID`, `spiritmanager_ID`, `kind`, `value`, `seen`, `DateCreated`) VALUES
(1, 4, 4, 'levelup', 2, 0, '2026-12-17 02:07:55'),
(2, 4, 10, 'levelup', 2, 0, '2026-12-17 02:07:55'),
(3, 4, 9, 'levelup', 2, 0, '2026-12-17 02:07:55'),
(4, 4, 7, 'levelup', 2, 1, '2026-12-17 02:07:55');

-- --------------------------------------------------------

--
-- Table structure for table `guildraidreward`
--

CREATE TABLE `guildraidreward` (
  `guildraidreward_ID` int(11) NOT NULL,
  `guild_ID` int(11) NOT NULL,
  `galaxyraid_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `damage` int(11) NOT NULL DEFAULT 0,
  `credits` int(11) NOT NULL DEFAULT 0,
  `exp` int(11) NOT NULL DEFAULT 0,
  `activeBonus` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = threw a bomb in the 24 hours before the defeat',
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `guildraidreward`
--

INSERT INTO `guildraidreward` (`guildraidreward_ID`, `guild_ID`, `galaxyraid_ID`, `spiritmanager_ID`, `damage`, `credits`, `exp`, `activeBonus`, `seen`, `DateCreated`) VALUES
(1, 4, 1, 7, 854, 1096, 50, 1, 1, '2026-12-17 02:07:55'),
(2, 4, 1, 4, 3, 25, 0, 0, 0, '2026-12-17 02:07:55');

-- --------------------------------------------------------

--
-- Table structure for table `gunderprogress`
--

CREATE TABLE `gunderprogress` (
  `spiritmanager_ID` int(11) NOT NULL,
  `maxFloor` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `gunderrun`
--

CREATE TABLE `gunderrun` (
  `gunderrun_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `floor` int(11) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `version` int(11) NOT NULL DEFAULT 0,
  `state` mediumtext DEFAULT NULL,
  `DateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gunderrun`
--

INSERT INTO `gunderrun` (`gunderrun_ID`, `spiritmanager_ID`, `floor`, `status`, `version`, `state`, `DateCreated`, `DateEdit`) VALUES
(1, 7, 1, 2, 23, '{\"floor\":1,\"step\":2,\"turn\":2,\"phase\":\"lost\",\"acted\":[\"h4\",\"h9\"],\"heroes\":[{\"heroId\":9,\"level\":2,\"name\":\"Cyklops\",\"img\":8,\"power\":331,\"hp\":0,\"armor\":18,\"dmg\":55,\"mHits\":1,\"mPierce\":1,\"rHits\":1,\"rPierce\":20,\"key\":\"h9\",\"maxHp\":60},{\"heroId\":4,\"level\":3,\"name\":\"Neon\",\"img\":2,\"power\":321,\"hp\":0,\"armor\":18,\"dmg\":45,\"mHits\":1,\"mPierce\":1,\"rHits\":3,\"rPierce\":30,\"key\":\"h4\",\"maxHp\":70},{\"heroId\":1,\"level\":1,\"name\":\"Sera\",\"img\":12,\"power\":239,\"hp\":0,\"armor\":11,\"dmg\":15,\"mHits\":2,\"mPierce\":95,\"rHits\":2,\"rPierce\":95,\"key\":\"h1\",\"maxHp\":55}],\"enemies\":[{\"key\":\"e0\",\"raidId\":6,\"name\":\"Praetor\",\"level\":1,\"hp\":40,\"maxHp\":300,\"armor\":15,\"dmg\":32,\"mHits\":4,\"mPierce\":55,\"rHits\":0,\"rPierce\":20,\"spread\":1,\"expGain\":20}],\"rewards\":null}', '2026-12-16 20:44:26', '2026-12-16 20:46:25');

-- --------------------------------------------------------

--
-- Table structure for table `gunderstory`
--

CREATE TABLE `gunderstory` (
  `spiritmanager_ID` int(11) NOT NULL,
  `posRow` tinyint(4) NOT NULL DEFAULT 2,
  `scans` text DEFAULT NULL,
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gunderstory`
--

INSERT INTO `gunderstory` (`spiritmanager_ID`, `posRow`, `scans`, `DateEdit`) VALUES
(7, 0, '{\"2,0\":{\"k\":\"intel\"},\"2,2\":{\"k\":\"junk\",\"name\":\"Bent coupling\",\"credits\":8},\"1,2\":{\"k\":\"junk\",\"name\":\"Cracked data chip\",\"credits\":9},\"1,0\":{\"k\":\"intel\"},\"0,0\":{\"k\":\"intel\"},\"0,2\":{\"k\":\"junk\",\"name\":\"Rusty gear\",\"credits\":8}}', '2026-12-16 20:37:00');

-- --------------------------------------------------------

--
-- Table structure for table `leveltype`
--

CREATE TABLE `leveltype` (
  `LEVELTYPE_ID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `leveltype`
--

INSERT INTO `leveltype` (`LEVELTYPE_ID`, `Name`) VALUES
(1, 'Level'),
(2, 'Mission'),
(3, 'Quest');

-- --------------------------------------------------------

--
-- Table structure for table `platform`
--

CREATE TABLE `platform` (
  `PLATFORM_ID` int(10) NOT NULL,
  `FullName` varchar(255) NOT NULL,
  `ShortName` varchar(255) NOT NULL,
  `ReleaseDate` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `platform`
--

INSERT INTO `platform` (`PLATFORM_ID`, `FullName`, `ShortName`, `ReleaseDate`) VALUES
(1, 'Xbox One', 'XB1', '2013-11-22'),
(2, 'Xbox 360', '360', '2005-11-22'),
(3, 'Wii U', 'WiiU', '2012-11-18'),
(4, 'Nintendo 3DS', '3DS', '0000-00-00'),
(5, 'Playstation Vita', 'Vita', '0000-00-00'),
(6, 'PC', 'PC', '0000-00-00'),
(7, 'Windows Phone', 'WP', '0000-00-00'),
(8, 'Playstation', 'PS1', '0000-00-00'),
(9, 'Playstation 2', 'PS2', '0000-00-00'),
(10, 'Playstation 3', 'PS3', '0000-00-00'),
(11, 'Playstation 4', 'PS4', '0000-00-00'),
(12, 'PSP', 'PSP', '0000-00-00'),
(13, 'Super Nintendo', 'SNES', '0000-00-00'),
(14, 'Game Boy Advance', 'GBA', '0000-00-00'),
(15, 'Game Boy', 'GB', NULL),
(16, 'NES', 'NES', NULL),
(17, 'Nintendo 64', 'N64', NULL),
(18, 'Gamecube', 'GC', NULL),
(19, 'Wii', 'Wii', NULL),
(20, 'Nintendo DS', 'DS', NULL),
(21, 'Xbox', 'XB', NULL),
(22, 'iOS', 'iOS', NULL),
(23, 'Android', 'ANDR', NULL),
(24, 'Switch', 'NSW', '2017-03-03'),
(25, 'Xbox Series X', 'XSX', '2020-11-10');

-- --------------------------------------------------------

--
-- Table structure for table `playermission`
--

CREATE TABLE `playermission` (
  `playermission_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `missionKey` varchar(30) NOT NULL,
  `xp` int(11) NOT NULL DEFAULT 0,
  `credits` int(11) NOT NULL DEFAULT 0,
  `DateClaimed` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `playermission`
--

INSERT INTO `playermission` (`playermission_ID`, `spiritmanager_ID`, `missionKey`, `xp`, `credits`, `DateClaimed`) VALUES
(1, 7, 'card', 10, 25, '2026-12-10 01:53:36'),
(2, 7, 'survey', 10, 30, '2026-12-10 01:53:39'),
(3, 7, 'support', 10, 50, '2026-12-10 01:53:40'),
(4, 11, 'support', 10, 50, '2026-12-10 21:05:19'),
(5, 7, 'raid', 10, 44, '2026-12-11 00:08:58'),
(6, 7, 'arena', 10, 28, '2026-12-17 01:59:19');

-- --------------------------------------------------------

--
-- Table structure for table `playernotice`
--

CREATE TABLE `playernotice` (
  `playernotice_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `kind` varchar(20) NOT NULL DEFAULT 'info',
  `text` varchar(255) NOT NULL,
  `rewardKind` varchar(10) NOT NULL DEFAULT '' COMMENT 'lore, npc or card shards given when the player opens the notice',
  `rewardTarget` int(11) NOT NULL DEFAULT 0,
  `rewardQty` int(11) NOT NULL DEFAULT 0,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `link` varchar(120) NOT NULL DEFAULT '' COMMENT 'page opened when the player taps the notice'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `playernotice`
--

INSERT INTO `playernotice` (`playernotice_ID`, `spiritmanager_ID`, `kind`, `text`, `rewardKind`, `rewardTarget`, `rewardQty`, `seen`, `DateCreated`, `link`) VALUES
(2, 9, 'invite', 'Zeros invited you to the Bibbage game \"Guild Bibbage 2\"', '', 0, 0, 0, '2026-12-17 01:21:54', 'gameLobby.php?roomId=2'),
(3, 7, 'raid', 'The guild boss was defeated! Your reward: 1,096 credits and 50 XP.', '', 0, 0, 1, '2026-12-17 02:09:22', ''),
(4, 7, 'guild', 'Bistou Guild reached level 2: bombs do 7-11 damage now.', '', 0, 0, 1, '2026-12-17 02:09:22', ''),
(5, 11, 'account', 'Set a username and password to log in without your ID link.', '', 0, 0, 1, '2026-12-17 04:29:34', '?openAccount=1'),
(6, 7, 'shard', 'Reward for your support: 1 Sera shard.', 'card', 12, 1, 1, '2026-12-17 05:49:09', '');

-- --------------------------------------------------------

--
-- Table structure for table `series`
--

CREATE TABLE `series` (
  `SERIES_ID` int(10) NOT NULL,
  `PARENT_ID` int(10) DEFAULT NULL,
  `Active` tinyint(1) NOT NULL DEFAULT 1,
  `Name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `series`
--

INSERT INTO `series` (`SERIES_ID`, `PARENT_ID`, `Active`, `Name`) VALUES
(1, NULL, 1, 'Super Mario Bros.'),
(2, NULL, 1, 'Fallout'),
(3, NULL, 1, 'Halo'),
(4, NULL, 1, 'Diablo'),
(5, NULL, 1, 'Mass Effect'),
(6, NULL, 1, 'Dragon Age'),
(7, NULL, 1, 'Final Fantasy'),
(8, 7, 1, 'Theatrhythm Final Fantasy'),
(9, NULL, 1, 'Super Smash Bros.'),
(10, NULL, 1, 'Borderlands'),
(11, NULL, 1, 'Killer Instinct'),
(12, NULL, 1, 'Gears of War'),
(13, NULL, 1, 'Fable'),
(14, NULL, 1, 'The Elder Scrolls'),
(15, NULL, 1, 'LEGO'),
(16, 15, 1, 'LEGO Batman'),
(17, NULL, 1, 'Fire Emblem'),
(18, NULL, 1, 'The Witcher'),
(19, NULL, 1, 'Batman: Arkham'),
(20, NULL, 1, 'Xenosaga'),
(21, NULL, 1, 'Assassin\'s Creed'),
(22, NULL, 1, 'Metroid'),
(23, NULL, 1, 'Devil May Cry'),
(24, NULL, 1, 'Minecraft'),
(25, NULL, 1, 'Grand Theft Auto'),
(26, NULL, 1, 'Treasures of Montezuma'),
(27, NULL, 1, 'Persona'),
(28, NULL, 1, 'Resident Evil'),
(29, NULL, 1, 'XCOM'),
(30, NULL, 1, 'Magic: The Gathering'),
(31, NULL, 1, 'Guitar Hero'),
(32, NULL, 1, 'StarCraft'),
(33, NULL, 1, 'Call of Duty'),
(34, NULL, 1, 'The Jackbox Party Pack'),
(35, NULL, 1, 'The Legend of Zelda'),
(36, NULL, 1, 'Fruit Ninja'),
(37, NULL, 1, 'Plants vs. Zombies'),
(38, NULL, 1, 'Dead Rising'),
(39, NULL, 1, 'Deus Ex'),
(40, NULL, 1, 'Titanfall'),
(41, NULL, 1, 'Final Fantasy Tactics'),
(42, NULL, 1, 'Halo Wars'),
(43, NULL, 1, 'Tales'),
(44, NULL, 1, 'Metal Gear'),
(45, NULL, 1, 'Pokemon'),
(46, NULL, 1, 'Hitman'),
(47, NULL, 1, 'Street Fighter'),
(48, NULL, 1, 'Banjo-Kazooie'),
(49, NULL, 1, 'Forza'),
(50, NULL, 1, 'Dark Souls'),
(51, NULL, 1, 'Far Cry'),
(52, NULL, 1, 'Angry Birds'),
(53, NULL, 1, 'Saints Row'),
(54, NULL, 1, 'Square Enix GO'),
(55, NULL, 1, 'Destiny'),
(56, NULL, 1, 'Injustice'),
(57, NULL, 1, 'Sonic The Hedgehog'),
(58, NULL, 1, 'Mortal Kombat'),
(59, NULL, 1, 'Dragon Ball'),
(60, NULL, 1, 'Donkey Kong'),
(61, NULL, 1, 'SteamWorld'),
(62, NULL, 1, 'Life Is Strange'),
(63, NULL, 1, 'Wolfenstein'),
(64, NULL, 1, 'WarioWare'),
(65, NULL, 1, 'Star Wars Battlefront'),
(66, NULL, 1, 'Mario Kart'),
(67, NULL, 1, 'Overcooked'),
(68, NULL, 1, 'Middle-earth'),
(69, NULL, 1, 'Phantasy Star'),
(70, NULL, 1, 'Kirby'),
(71, NULL, 1, 'Star Fox'),
(72, NULL, 1, 'Dragon Quest'),
(73, NULL, 1, 'Earthbound'),
(74, NULL, 1, 'F-ZERO'),
(75, NULL, 1, 'Nier'),
(76, NULL, 1, 'Crash Bandicoot'),
(77, NULL, 1, 'Ninja Gaiden'),
(78, NULL, 1, 'Yakuza'),
(79, NULL, 1, 'Guardians of the Galaxy'),
(80, NULL, 1, 'Marvel'),
(81, 80, 1, 'Marvel Snap'),
(82, NULL, 1, 'DOOM'),
(84, NULL, 1, 'Paper Mario'),
(85, 80, 1, 'Spider-Man'),
(86, NULL, 1, 'Uncharted'),
(87, NULL, 1, 'Warhammer'),
(88, NULL, 1, 'God of War'),
(89, NULL, 1, 'Ghost of Tsushima');

-- --------------------------------------------------------

--
-- Table structure for table `shardlog`
--

CREATE TABLE `shardlog` (
  `shardlog_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL COMMENT 'player who got the shards',
  `sentBy_ID` int(11) NOT NULL COMMENT 'admin who sent them',
  `surveyChoice_ID` int(11) NOT NULL DEFAULT 0,
  `kind` varchar(10) NOT NULL DEFAULT 'lore',
  `target_ID` int(11) NOT NULL DEFAULT 0,
  `nbShard` int(11) NOT NULL DEFAULT 1,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `shardlog`
--

INSERT INTO `shardlog` (`shardlog_ID`, `spiritmanager_ID`, `sentBy_ID`, `surveyChoice_ID`, `kind`, `target_ID`, `nbShard`, `seen`, `DateCreated`) VALUES
(1, 7, 7, 104, 'card', 12, 1, 0, '2026-12-17 05:49:09');

-- --------------------------------------------------------

--
-- Table structure for table `spiritchar`
--

CREATE TABLE `spiritchar` (
  `SPIRITCHAR_ID` int(255) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` char(255) NOT NULL,
  `Fighter_ID` int(11) DEFAULT NULL,
  `Level` int(11) NOT NULL DEFAULT 5,
  `Type_ID` int(11) DEFAULT 1,
  `Series_ID` int(11) DEFAULT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `DateUpdated` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `spiritchar`
--

INSERT INTO `spiritchar` (`SPIRITCHAR_ID`, `Active`, `Name`, `Fighter_ID`, `Level`, `Type_ID`, `Series_ID`, `DateAdded`, `DateUpdated`) VALUES
(1, b'1', 'Cloud', 1, 6, 1, 7, '2022-03-12 00:00:00', '2022-11-06 00:00:00'),
(2, b'1', 'Spirit Aerith', 2, 6, 2, 7, '2022-03-12 16:51:31', '2022-03-12 16:51:31'),
(3, b'1', 'Tifa', NULL, 5, 2, 7, '2022-03-12 16:59:32', '2022-03-12 16:59:32'),
(4, b'1', 'Yuffie', NULL, 5, 2, 7, '2022-03-12 16:59:32', '2022-03-12 16:59:32'),
(5, b'1', 'Barret', NULL, 5, 2, 7, '2022-03-12 17:01:14', '2022-03-12 17:01:14'),
(6, b'1', 'Red XIII', NULL, 5, 2, 7, '2022-03-12 17:01:14', '2022-03-12 17:01:14'),
(7, b'1', 'Cid', NULL, 5, 2, 7, '2022-03-12 17:02:11', '2022-03-12 17:02:11'),
(8, b'1', 'Vincent', NULL, 5, 2, 7, '2022-03-12 17:02:11', '2022-11-06 17:02:11'),
(9, b'1', 'Spirit Sephiroth', NULL, 0, 2, 7, '2022-11-08 18:56:46', '2022-11-08 18:56:46'),
(10, b'1', 'JENOVA', NULL, 0, 1, 7, '2022-11-08 18:56:46', '2022-11-08 18:57:46'),
(11, b'1', 'Hojo', NULL, 0, 1, 7, '2022-11-08 19:01:39', '2022-11-08 19:01:39'),
(12, b'1', 'Reno', NULL, 0, 1, 7, '2022-11-08 19:01:39', '2022-11-08 19:02:39'),
(13, b'1', 'Rude', NULL, 0, 1, 7, '2022-11-08 19:07:53', '2022-11-08 19:07:53'),
(14, b'1', 'Elena', NULL, 0, 1, 7, '2022-11-08 19:11:07', '2022-11-08 19:11:07'),
(15, b'1', 'Rufus', NULL, 0, 2, 7, '2022-11-08 19:11:29', '2022-11-08 19:11:29'),
(16, b'1', 'Sephiroth', NULL, 5, 1, 7, '2022-11-14 13:24:36', '2022-11-14 13:24:36'),
(17, b'1', 'Mario', NULL, 0, 1, 1, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(18, b'1', 'Link', NULL, 0, 1, 35, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(19, b'1', 'Samus', NULL, 6, 1, 22, '2022-11-19 07:12:33', '2022-11-19 07:12:33'),
(20, b'1', 'Donkey Kong', NULL, 5, 1, 60, '2022-11-19 07:12:33', '2022-11-19 07:12:33'),
(21, b'1', 'Yoshi', NULL, 5, 1, 1, '2022-11-19 07:12:56', '2022-11-19 07:12:56'),
(22, b'1', 'Kirby', NULL, 5, 1, 70, '2022-11-19 07:12:56', '2022-11-19 07:12:56'),
(23, b'1', 'Fox', NULL, 5, 1, 71, '2022-11-19 07:13:15', '2022-11-19 07:13:15'),
(24, b'1', 'Pikachu', NULL, 5, 1, 45, '2022-11-19 07:13:15', '2022-11-19 07:13:15'),
(25, b'1', 'Sonic', NULL, 6, 1, 57, '2022-11-19 16:33:35', '2022-11-19 16:33:35'),
(26, b'1', 'Hero', NULL, 5, 1, 72, '2022-11-19 16:37:52', '2022-11-19 16:37:52'),
(27, b'1', 'Marth', NULL, 5, 1, 17, '2022-11-19 16:41:30', '2022-11-19 16:41:30'),
(28, b'1', 'Snake', NULL, 5, 1, 44, '2022-11-19 16:41:39', '2022-11-19 16:41:39'),
(29, b'1', 'Luigi', NULL, 5, 1, 1, '2022-11-19 16:45:06', '2022-11-19 16:45:06'),
(30, b'1', 'Jigglypuff', NULL, 5, 1, 45, '2022-11-19 16:45:06', '2022-11-19 16:45:06'),
(31, b'1', 'Ness', NULL, 5, 1, 73, '2022-11-19 16:45:52', '2022-11-19 16:45:52'),
(32, b'1', 'Captain Falcon', NULL, 5, 1, 74, '2022-11-19 16:45:52', '2022-11-19 16:45:52'),
(33, b'1', 'Chocobo', NULL, 5, 2, 7, '2022-11-21 16:01:35', '2022-11-21 16:01:35'),
(34, b'1', 'Ifrit', NULL, 5, 2, 7, '2022-11-21 16:02:36', '2022-11-21 16:02:36'),
(35, b'1', 'Shiva', NULL, 5, 1, 7, '2022-11-21 16:02:36', '2022-11-21 16:02:36'),
(36, b'1', 'Cait Sith', NULL, 5, 1, 7, '2022-11-21 16:03:15', '2022-11-21 16:03:15'),
(37, b'1', '2B', NULL, 6, 1, 75, '2022-11-21 16:48:12', '2022-11-21 16:48:12'),
(38, b'1', 'Crash Bandicoot', NULL, 5, 1, 76, '2022-11-21 21:16:34', '2022-11-21 21:16:34'),
(39, b'1', 'Kiryu', NULL, 5, 1, 78, '2022-11-21 21:16:34', '2022-11-21 21:16:34'),
(40, b'1', 'Ryu Hayabusa', NULL, 5, 1, 77, '2022-11-21 21:17:39', '2022-11-21 21:17:39'),
(41, b'1', 'Ashen One', NULL, 5, 1, 50, '2022-11-21 21:17:39', '2022-11-21 21:17:39'),
(42, b'1', 'Chris Redfield', NULL, 5, 1, 28, '2022-11-21 21:19:13', '2022-11-21 21:19:13'),
(43, b'1', 'Eggman', NULL, 5, 1, 57, '2022-11-21 21:19:13', '2022-11-21 21:19:13'),
(44, b'1', 'Master Chief', NULL, 5, 1, 3, '2022-11-21 21:19:25', '2022-11-21 21:19:25'),
(45, b'1', 'Tails', NULL, 5, 1, 57, '2022-11-22 08:56:54', '2022-11-22 08:56:54'),
(46, b'1', 'Pyro', NULL, 5, 1, 0, '2022-11-22 08:56:54', '2022-11-22 08:56:54'),
(47, b'1', 'Ichiban', NULL, 5, 1, 78, '2022-11-22 08:57:25', '2022-11-22 08:57:25'),
(48, b'1', 'Stone Block', NULL, 5, 1, 0, '2022-11-22 08:57:25', '2022-11-22 08:57:25'),
(49, b'1', 'Kamala Khan', NULL, 5, 1, 80, '2022-11-22 08:58:13', '2022-11-22 08:58:13'),
(50, b'1', 'Hulk', NULL, 5, 1, 80, '2022-11-22 08:58:13', '2022-11-22 08:58:13'),
(51, b'1', 'Zombie (SoD)', NULL, 5, 1, 0, '2022-11-22 08:59:10', '2022-11-22 08:59:10'),
(52, b'1', 'Zagreus', NULL, 5, 1, 0, '2022-11-22 08:59:10', '2022-11-22 08:59:10'),
(53, b'1', 'Dante', NULL, 6, 1, 23, '2022-11-23 18:21:55', '2022-11-23 18:21:55'),
(54, b'1', 'Doom Slayer', NULL, 5, 1, 0, '2022-11-23 18:21:55', '2022-11-23 18:21:55'),
(55, b'1', 'Geno', NULL, 5, 1, 0, '2022-11-23 18:22:46', '2022-11-23 18:22:46'),
(56, b'1', 'Waluigi', NULL, 5, 1, 1, '2022-11-23 18:22:46', '2022-11-23 18:22:46'),
(57, b'1', 'Ori', NULL, 5, 1, 0, '2022-11-23 18:24:21', '2022-11-23 18:24:21'),
(58, b'1', 'Tracer', NULL, 5, 1, 0, '2022-11-23 18:24:21', '2022-11-23 18:24:21'),
(59, b'1', 'Fortnite Player', NULL, 5, 1, NULL, '2022-11-23 18:25:07', '2022-11-23 18:25:07'),
(60, b'1', 'Lloyd', NULL, 5, 1, NULL, '2022-11-23 18:25:07', '2022-11-23 18:25:07'),
(61, b'1', 'Star-Lord', NULL, 5, 1, 79, '2023-07-01 07:19:18', '2023-07-01 07:19:18'),
(62, b'1', 'Rocket', NULL, 5, 1, 79, '2023-07-01 07:19:18', '2023-07-01 07:19:18'),
(63, b'1', 'Groot', NULL, 5, 1, 79, '2023-07-01 07:20:02', '2023-07-01 07:20:02'),
(64, b'1', 'Gamora', NULL, 5, 1, 79, '2023-07-01 07:20:02', '2023-07-01 07:20:02'),
(65, b'1', 'Drax', NULL, 5, 1, 79, '2023-07-01 07:20:17', '2023-07-01 07:20:17'),
(66, b'1', 'Young Link', NULL, 6, 1, 35, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(67, b'1', 'Young Zelda', NULL, 5, 2, 35, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(68, b'1', 'Zelda', NULL, 5, 1, 35, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(69, b'1', 'Ganondorf', NULL, 5, 1, 35, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(70, b'1', 'Sheik', NULL, 5, 1, 35, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(71, b'1', 'Toon Link', NULL, 5, 1, 35, '2023-07-01 19:23:41', '2023-07-01 19:23:41'),
(72, b'1', 'Deku Link', NULL, 5, 2, 35, '2023-07-01 19:23:41', '2023-07-01 19:23:41'),
(73, b'1', 'Skull Kid', NULL, 5, 2, 35, '2023-07-01 19:23:41', '2023-07-01 19:23:41'),
(74, b'1', 'Paper Mario', NULL, 5, 2, 1, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(76, b'1', 'Peach', NULL, 5, 1, 1, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(77, b'1', 'Daisy', NULL, 5, 1, 1, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(78, b'1', 'Bowser', NULL, 5, 1, 1, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(79, b'1', 'Bowser jr.', NULL, 5, 1, 1, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(80, b'1', 'Yoshi', NULL, 5, 1, 1, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(81, b'1', 'Wario', NULL, 5, 1, 1, '2022-11-19 07:07:59', '2022-11-19 07:07:59'),
(82, b'1', 'Humar', NULL, 5, 1, NULL, '2024-03-02 18:54:08', '2024-03-02 18:54:08'),
(83, b'1', 'The Ascent', NULL, 5, 1, NULL, '2024-03-02 18:54:08', '2024-03-02 18:54:08'),
(84, b'1', 'Raz', NULL, 5, 1, NULL, '2024-03-02 20:01:25', '2024-03-02 20:01:25'),
(85, b'1', 'Golden Statue', NULL, 5, 1, NULL, '2024-03-02 20:01:25', '2024-03-02 20:01:25'),
(86, b'1', 'Iron Man', NULL, 5, 1, 80, '2024-03-02 20:01:58', '2024-03-02 20:01:58'),
(87, b'1', 'Splitgate', NULL, 5, 1, NULL, '2024-03-02 20:01:58', '2024-03-02 20:01:58'),
(88, b'1', 'Rani', NULL, 5, 1, NULL, '2024-03-02 20:02:16', '2024-03-02 20:02:16');

-- --------------------------------------------------------

--
-- Table structure for table `spiritmanager`
--

CREATE TABLE `spiritmanager` (
  `SpiritManager_ID` int(255) NOT NULL,
  `Active` tinyint(1) NOT NULL DEFAULT 1,
  `ManagerName` varchar(255) NOT NULL,
  `mapColor` varchar(255) NOT NULL,
  `nbCredit` int(10) NOT NULL DEFAULT 0,
  `nbEnergy` int(10) NOT NULL DEFAULT 50,
  `nbToken` int(10) NOT NULL DEFAULT 0,
  `nbExp` int(10) NOT NULL DEFAULT 0,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateUpdated` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateLogin` timestamp NOT NULL DEFAULT current_timestamp(),
  `PosX` int(100) NOT NULL,
  `PosY` int(100) NOT NULL,
  `DposX` int(100) NOT NULL,
  `DposY` int(100) NOT NULL,
  `droneDir` int(11) NOT NULL,
  `galaxycard_ID` int(10) NOT NULL DEFAULT 0,
  `galaxyOrigin_ID` int(10) DEFAULT NULL,
  `storyProgress` int(10) NOT NULL DEFAULT 0,
  `uuid` varchar(255) NOT NULL,
  `maxEnergy` int(11) NOT NULL DEFAULT 50,
  `energyUpdated` datetime DEFAULT NULL,
  `energyLevel` int(11) DEFAULT NULL,
  `stationAreas` int(10) NOT NULL DEFAULT 0,
  `statsSpecialty` int(10) NOT NULL DEFAULT 0,
  `statsCats` int(10) NOT NULL DEFAULT 0,
  `loginName` varchar(30) DEFAULT NULL COMMENT 'username, unique, not case sensitive',
  `passwordHash` varchar(255) DEFAULT NULL COMMENT 'password_hash() value, never the password',
  `email` varchar(120) DEFAULT NULL COMMENT 'optional contact email',
  `starDate` bigint(20) NOT NULL DEFAULT 28621710000,
  `charHair` tinyint(4) NOT NULL DEFAULT 0,
  `charFace` tinyint(4) NOT NULL DEFAULT 0,
  `charBody` tinyint(4) NOT NULL DEFAULT 0,
  `mainAttr` tinyint(4) NOT NULL DEFAULT 0,
  `secondAttr` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `spiritmanager`
--

INSERT INTO `spiritmanager` (`SpiritManager_ID`, `Active`, `ManagerName`, `mapColor`, `nbCredit`, `nbEnergy`, `nbToken`, `nbExp`, `DateAdded`, `DateUpdated`, `DateLogin`, `PosX`, `PosY`, `DposX`, `DposY`, `droneDir`, `galaxycard_ID`, `galaxyOrigin_ID`, `storyProgress`, `uuid`, `maxEnergy`, `energyUpdated`, `energyLevel`, `stationAreas`, `statsSpecialty`, `statsCats`, `loginName`, `passwordHash`, `email`, `starDate`, `charHair`, `charFace`, `charBody`, `mainAttr`, `secondAttr`) VALUES
(1, 1, 'Sam T.', 'AA0000', 100, 50, 0, 3, '2022-11-20 13:46:58', '2023-04-16 19:08:34', '2025-01-19 16:28:38', 0, 0, -1, 3, 1, 0, NULL, 0, '02b2c63d-6847-46f8-a416-e288eae5cda8', 50, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, 28621710000, 0, 0, 0, 0, 0),
(2, 1, 'Xaneru', '7f6000', 120, 50, 0, 8, '2022-11-20 13:47:58', '2026-04-21 20:49:00', '2026-04-21 18:11:12', 0, 0, -3, -1, 4, 0, 8, 1, '22d2ff60-07fd-4e64-9fca-062eca97e686', 50, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, 28621710000, 0, 0, 0, 0, 0),
(3, 1, 'Karl', '4285f4', 197, 50, 0, 21, '2022-11-20 13:49:56', '2026-03-29 02:06:18', '2026-03-29 02:03:09', 0, 0, 3, 0, 6, 0, 10, 1, '110fb023-0b76-4e04-ae12-e790a09d9538', 50, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, 28621710000, 0, 0, 0, 0, 0),
(4, 1, 'Bistou', '6fb063', 120, 50, 0, 17, '2022-11-20 13:50:03', '2026-12-17 02:07:55', '2026-06-07 18:11:00', 0, 0, -3, 2, 4, 0, 7, 1, 'e49fac69-67d0-4cd8-8348-7c92188273d0', 50, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, 28621710000, 0, 0, 0, 0, 0),
(5, 1, 'Akmi', 'ff9900', 150, 50, 3, 11, '2023-01-08 19:58:58', '2026-09-16 21:03:02', '2026-09-16 21:15:58', 0, 0, 3, 0, 2, 12, 2, 1, 'e5c7e2d3-57d0-453c-b0c0-5c32625a6258', 50, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, 28621710000, 0, 0, 0, 0, 0),
(7, 1, 'Zeros', '4da3ff', 1536, 58, 7, 373, '2024-05-26 13:17:46', '2026-12-17 05:43:50', '2026-12-17 05:49:30', 0, 0, 1, 1, 2, 19, 2, 3, '24a1b514-6114-422f-8d3d-48d0d418fe0c', 58, '2026-12-17 00:49:09', 9, 2045949, 1, 18, 'Zeros1', '$2y$10$YDtnyXhbIdGRDbg5dExnDOQyvmsgINgn9nd.bHJ3apZzPf4NzZCFO', NULL, 28621711980, 1, 2, 3, 4, 1),
(8, 0, 'Pat', 'ebe53b', 100, 50, 0, 0, '2024-07-19 16:02:22', '2024-07-19 16:02:22', '2024-07-19 16:09:15', 0, 0, -1, 0, 0, 0, NULL, 0, 'e6c7e2d3-57d0-453c-b0c0-5c32625a6258', 50, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, 28621710000, 0, 0, 0, 0, 0),
(9, 1, 'Billexy', '660000', 150, 50, 0, 3, '2024-12-30 01:03:57', '2024-12-30 01:03:57', '2025-07-15 12:11:19', 0, 0, 1, 0, 0, 0, NULL, 0, '', 50, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, 28621710000, 0, 0, 0, 0, 0),
(10, 1, '???', '', 150, 50, 0, 0, '2025-08-01 17:43:57', '2025-08-01 17:43:57', '2025-08-01 17:44:31', 0, 0, 0, 0, 0, 0, NULL, 0, 'e1b8ae3a-e23f-4cc7-a74b-7329ee24285a', 50, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, 28621710000, 0, 0, 0, 0, 0),
(11, 1, 'Burezaa', '', 207, 51, 9, 19, '2026-09-30 00:28:54', '2026-12-17 04:30:50', '2026-12-17 04:30:00', 0, 0, -1, 0, 4, 18, 8, 2, '2379aa9ccdce212f', 51, '2026-12-16 23:29:34', 2, 0, 0, 0, NULL, NULL, NULL, 28621710000, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `spiritmatch`
--

CREATE TABLE `spiritmatch` (
  `Match_ID` int(255) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `MatchDate` date DEFAULT NULL,
  `Title` varchar(255) DEFAULT NULL,
  `Mode` varchar(255) DEFAULT NULL,
  `Rules` varchar(255) DEFAULT NULL,
  `Stage_ID` int(10) DEFAULT NULL,
  `WinnerChar_ID` int(10) DEFAULT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `spiritmatch`
--

INSERT INTO `spiritmatch` (`Match_ID`, `Active`, `MatchDate`, `Title`, `Mode`, `Rules`, `Stage_ID`, `WinnerChar_ID`, `DateAdded`) VALUES
(1, b'1', '2021-06-18', 'FFVII Tournament Match 1', '3 Stock', '8P FFA', NULL, NULL, '2022-11-20 13:56:35'),
(2, b'1', '2021-06-18', 'FFVII Tournament Match 2', '3 Stock', '8P FFA', NULL, NULL, '2022-11-20 13:56:35'),
(3, b'1', '2021-06-18', 'FFVII Tournament Match Semi-Final', '3 Stock', '8P FFA', NULL, NULL, '2022-11-20 13:56:35'),
(4, b'1', '2021-06-18', 'FFVII Tournament Match Final', '3 Stock', '4P FFA', NULL, NULL, '2022-11-20 13:56:35'),
(5, b'1', '2021-07-29', 'Classic Tournament Match 1', '2 Stock', '8P FFA', NULL, NULL, '2022-11-20 13:56:35'),
(6, b'1', '2021-07-29', 'Classic Tournament Match 2', '2 Stock', '8P FFA', NULL, NULL, '2022-11-20 13:56:35'),
(7, b'1', '2021-07-29', 'Classic Tournament Match Semi-Final', '2 Stock', '8P FFA', NULL, NULL, '2022-11-20 13:56:35'),
(8, b'1', '2021-07-29', 'Classic Tournament Match Final', '2 Stock', '4P FFA', NULL, NULL, '2022-11-20 13:56:35'),
(9, b'1', '2021-08-31', 'Special Event Summoned Spirit', '2 Stock', '3v3', NULL, NULL, '2022-11-21 09:58:07'),
(10, b'1', '2021-08-31', '2 Stock Backstage Match', '2 Stock', '2v1', NULL, NULL, '2022-11-21 09:59:07'),
(11, b'1', '2021-09-08', 'DLC Wish List Tournament Match 1', '2 Stock', '8P FFA\n', NULL, NULL, '2022-11-21 16:43:40'),
(12, b'1', '2021-09-08', 'Newcomer Match 1', '2 Stock', '8P FFA\n', NULL, NULL, '2022-11-21 16:43:40'),
(13, b'1', '2021-12-24', 'DLC Wish List Tournament Match 2', '2 Stock', '8P FFA', NULL, NULL, '2022-11-23 12:13:38'),
(14, b'1', '2021-12-24', 'DLC Wish List Tournament Semi-Final', '2 Stock', '8P FFA', NULL, NULL, '2022-11-23 12:14:57'),
(15, b'1', '2021-12-24', 'DLC Wish List Tournament Final', '2 Stock', '4P FFA', NULL, NULL, '2022-11-23 12:14:57'),
(16, b'1', '2022-01-19', 'Guardians of the Galaxy Event Match', '2 Stock', '5P FFA', NULL, NULL, '2023-01-17 11:56:07'),
(17, b'1', '2022-01-19', 'Guardians of the Galaxy Event Match 2', '2 Stock', '1v1', NULL, NULL, '2023-01-17 11:56:07'),
(18, b'1', '2022-03-08', 'Zelda v Mario Tournament Match 1', '2 Stock', '8P FFA', NULL, NULL, '2023-07-01 19:09:15'),
(19, b'1', '2022-03-08', 'Zelda v Mario Tournament Match 2', '2 Stock', '8P FFA', NULL, NULL, '2023-07-01 19:09:15'),
(20, b'1', '2022-03-08', 'Zelda v Mario Tournament Semi-Final', '2 Stock', '8P FFA', NULL, NULL, '2023-07-01 19:09:15'),
(21, b'1', '2022-03-08', 'Zelda v Mario Tournament Final', '2 Stock', '8P FFA', NULL, NULL, '2023-07-01 19:09:15'),
(22, b'1', '2022-05-09', 'Newcomer Match #2', '2 Stock', '8P FFA', NULL, NULL, '2024-03-02 18:43:17'),
(23, b'1', '2022-05-09', 'Newcomer Champion Title Defence', '2 Stock', '1v1', NULL, NULL, '2024-03-02 18:45:43');

-- --------------------------------------------------------

--
-- Table structure for table `spiritmatchchar`
--

CREATE TABLE `spiritmatchchar` (
  `MatchChar_ID` int(255) NOT NULL,
  `Match_ID` int(10) DEFAULT NULL,
  `Char_ID` int(10) DEFAULT NULL,
  `Level` int(10) DEFAULT NULL,
  `NbKo` int(10) DEFAULT 0,
  `NbFall` int(10) DEFAULT 0,
  `NbFame` int(10) DEFAULT 0,
  `NbDefame` int(10) DEFAULT 0,
  `SpiritManager_ID` int(255) NOT NULL,
  `Team_ID` int(10) DEFAULT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `spiritmatchchar`
--

INSERT INTO `spiritmatchchar` (`MatchChar_ID`, `Match_ID`, `Char_ID`, `Level`, `NbKo`, `NbFall`, `NbFame`, `NbDefame`, `SpiritManager_ID`, `Team_ID`, `DateAdded`) VALUES
(1, 1, 1, 6, 4, 3, 1, 0, 0, NULL, '2022-11-20 13:57:13'),
(2, 1, 2, 6, 7, 3, 1, 0, 1, NULL, '2022-11-20 13:57:13'),
(3, 1, 6, 5, 3, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(4, 1, 3, 5, 4, 3, 1, 0, 0, NULL, '2022-11-20 13:57:13'),
(5, 1, 4, 5, 1, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(6, 1, 5, 5, 2, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(7, 1, 7, 5, 2, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(8, 1, 8, 5, 2, 2, 2, 0, 0, NULL, '2022-11-20 13:57:13'),
(10, 2, 9, 6, 2, 2, 1, 0, 0, NULL, '2022-11-20 13:57:13'),
(11, 2, 10, 5, 3, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(12, 2, 11, 5, 3, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(13, 2, 12, 4, 3, 3, 1, 0, 0, NULL, '2022-11-20 13:57:13'),
(14, 2, 13, 4, 2, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(15, 2, 14, 4, 1, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(16, 2, 15, 5, 3, 3, 0, 1, 0, NULL, '2022-11-20 13:57:13'),
(17, 2, 16, 5, 6, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(18, 3, 9, 7, 3, 2, 1, 0, 0, NULL, '2022-11-20 13:57:13'),
(19, 3, 15, 6, 0, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(20, 3, 16, 8, 3, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(21, 3, 10, 5, 0, 3, 0, 1, 0, NULL, '2022-11-20 13:57:13'),
(22, 3, 8, 7, 7, 3, 1, 0, 0, NULL, '2022-11-20 13:57:13'),
(23, 3, 6, 6, 3, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(24, 3, 3, 5, 3, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(25, 3, 2, 6, 4, 3, 0, 0, 1, NULL, '2022-11-20 13:57:13'),
(26, 4, 9, 7, 3, 2, 1, 0, 0, NULL, '2022-11-20 13:57:13'),
(27, 4, 8, 7, 2, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(28, 4, 3, 5, 2, 3, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(29, 4, 2, 6, 4, 3, 1, 0, 1, NULL, '2022-11-20 13:57:13'),
(30, 5, 17, 6, 1, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(31, 5, 18, 5, 0, 2, 0, 1, 0, NULL, '2022-11-20 13:57:13'),
(32, 5, 19, 6, 3, 1, 1, 0, 2, NULL, '2022-11-20 13:57:13'),
(33, 5, 20, 5, 3, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(34, 5, 21, 5, 1, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(35, 5, 22, 5, 2, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(36, 5, 23, 5, 2, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(37, 5, 24, 5, 3, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(38, 6, 25, 6, 1, 1, 1, 0, 0, NULL, '2022-11-20 13:57:13'),
(39, 6, 26, 5, 0, 2, 0, 1, 0, NULL, '2022-11-20 13:57:13'),
(40, 6, 27, 5, 1, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(41, 6, 28, 5, 1, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(42, 6, 29, 5, 4, 2, 1, 0, 0, NULL, '2022-11-20 13:57:13'),
(43, 6, 30, 5, 0, 2, 0, 1, 0, NULL, '2022-11-20 13:57:13'),
(44, 6, 31, 5, 1, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(45, 6, 32, 5, 7, 2, 1, 0, 0, NULL, '2022-11-20 13:57:13'),
(46, 7, 25, 7, 4, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(47, 7, 32, 6, 1, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(48, 7, 27, 5, 2, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(49, 7, 29, 5, 1, 2, 0, 0, 0, NULL, '2022-11-20 13:57:13'),
(50, 7, 19, 6, 0, 2, 0, 0, 0, NULL, '2022-11-20 14:01:21'),
(51, 7, 24, 5, 0, 2, 0, 0, 0, NULL, '2022-11-20 14:03:48'),
(52, 7, 23, 5, 1, 2, 0, 0, 0, NULL, '2022-11-20 14:07:45'),
(53, 7, 17, 6, 6, 1, 1, 0, 0, NULL, '2022-11-20 14:18:23'),
(54, 8, 25, 7, 4, 2, 0, 0, 0, NULL, '2022-11-20 14:29:00'),
(55, 8, 17, 7, 2, 1, 1, 0, 0, NULL, '2022-11-20 14:32:53'),
(56, 8, 19, 6, 0, 2, 0, 0, 0, NULL, '2022-11-20 14:42:53'),
(57, 8, 23, 5, 1, 2, 0, 0, 0, NULL, '2022-11-20 14:43:37'),
(58, 9, 1, 6, 1, 2, 0, 0, 0, NULL, '2022-11-21 15:17:04'),
(59, 9, 5, 5, 2, 1, 1, 0, 0, NULL, '2022-11-21 15:32:31'),
(60, 9, 3, 5, 2, 1, 0, 0, 0, NULL, '2022-11-21 15:39:09'),
(61, 9, 33, 5, 0, 2, 0, 0, 0, NULL, '2022-11-21 16:06:17'),
(62, 9, 34, 5, 1, 2, 0, 0, 0, NULL, '2022-11-21 16:07:52'),
(63, 9, 35, 5, 3, 2, 0, 0, 0, NULL, '2022-11-21 16:10:49'),
(64, 10, 1, 6, 0, 1, 0, 0, 0, NULL, '2022-11-21 16:26:43'),
(65, 10, 16, 9, 1, 2, 0, 0, 0, NULL, '2022-11-21 16:28:49'),
(66, 10, 36, 5, 2, 0, 0, 0, 0, NULL, '2022-11-21 16:37:32'),
(67, 11, 37, 6, 0, 2, 0, 0, 0, NULL, '2022-11-21 21:09:18'),
(68, 11, 38, 5, 2, 1, 0, 0, 0, NULL, '2022-11-21 21:41:05'),
(69, 11, 39, 5, 1, 2, 0, 0, 0, NULL, '2022-11-21 21:50:39'),
(70, 11, 40, 5, 0, 2, 0, 0, 0, NULL, '2022-11-21 21:55:33'),
(71, 11, 41, 5, 0, 2, 0, 0, 0, NULL, '2022-11-21 21:55:41'),
(72, 11, 42, 5, 2, 2, 0, 0, 0, NULL, '2022-11-21 21:56:07'),
(73, 11, 43, 5, 10, 2, 1, 0, 0, NULL, '2022-11-21 22:09:03'),
(74, 11, 44, 6, 0, 2, 0, 0, 0, NULL, '2022-11-21 22:10:14'),
(75, 12, 45, 5, 0, 2, 0, 0, 0, NULL, '2022-11-22 09:00:44'),
(76, 12, 46, 5, 2, 1, 1, 0, 0, NULL, '2022-11-22 18:07:50'),
(77, 12, 47, 5, 0, 2, 0, 1, 0, NULL, '2022-11-22 18:14:41'),
(78, 12, 48, 5, 2, 2, 1, 0, 0, NULL, '2022-11-22 18:26:41'),
(79, 12, 49, 5, 4, 2, 0, 0, 0, NULL, '2022-11-22 18:29:05'),
(80, 12, 50, 5, 2, 1, 0, 0, 0, NULL, '2022-11-22 18:31:34'),
(81, 12, 51, 5, 0, 2, 0, 0, 0, NULL, '2022-11-22 18:36:09'),
(82, 12, 52, 5, 3, 1, 0, 0, 0, NULL, '2022-11-22 18:36:55'),
(83, 13, 53, 6, 3, 1, 1, 0, 3, NULL, '2022-11-23 18:27:10'),
(84, 13, 54, 5, 0, 2, 0, 1, 0, NULL, '2022-11-23 18:33:02'),
(85, 13, 55, 5, 5, 2, 1, 0, 0, NULL, '2022-11-23 18:36:57'),
(86, 13, 56, 5, 3, 2, 0, 0, 0, NULL, '2022-11-23 18:38:38'),
(87, 13, 57, 5, 2, 2, 0, 0, 0, NULL, '2022-11-23 18:39:10'),
(88, 13, 58, 5, 1, 2, 0, 0, 0, NULL, '2022-11-23 18:40:23'),
(89, 13, 59, 5, 0, 2, 0, 0, 0, NULL, '2022-11-23 18:40:46'),
(90, 13, 60, 5, 1, 2, 0, 0, 0, NULL, '2022-11-23 18:41:11'),
(91, 14, 53, 7, 0, 2, 0, 0, 3, NULL, '2022-11-24 09:20:17'),
(92, 14, 60, 5, 1, 2, 0, 0, 0, NULL, '2022-11-24 09:20:40'),
(93, 14, 55, 6, 5, 1, 1, 0, 0, NULL, '2022-11-24 09:22:16'),
(94, 14, 56, 6, 0, 2, 0, 1, 0, NULL, '2022-11-24 12:07:14'),
(95, 14, 38, 5, 3, 2, 1, 0, 0, NULL, '2022-11-24 12:10:12'),
(96, 14, 43, 5, 5, 2, 1, 0, 0, NULL, '2022-11-24 12:23:18'),
(97, 14, 37, 6, 1, 2, 0, 0, 0, NULL, '2022-11-24 12:28:20'),
(98, 14, 44, 5, 0, 2, 0, 0, 0, NULL, '2022-11-24 12:30:19'),
(99, 15, 53, 7, 0, 2, 0, 1, 0, NULL, '2022-11-24 17:40:25'),
(100, 15, 60, 7, 0, 2, 0, 0, 0, NULL, '2022-11-24 17:40:55'),
(101, 15, 55, 7, 4, 1, 1, 0, 0, NULL, '2022-11-24 17:41:28'),
(102, 15, 43, 7, 3, 2, 0, 0, 0, NULL, '2022-11-24 17:44:29'),
(103, 16, 61, 5, 0, 2, 0, 1, 0, NULL, '2023-07-01 07:26:29'),
(104, 16, 62, 5, 0, 2, 0, 0, 0, NULL, '2023-07-01 07:26:52'),
(105, 16, 63, 5, 3, 2, 0, 0, 0, NULL, '2023-07-01 07:28:28'),
(106, 16, 64, 5, 2, 2, 0, 0, 0, NULL, '2023-07-01 07:33:19'),
(107, 16, 65, 5, 4, 1, 1, 0, 0, NULL, '2023-07-01 07:38:15'),
(108, 17, 63, 6, 2, 1, 1, 0, 0, NULL, '2023-07-01 18:53:56'),
(109, 17, 65, 6, 1, 2, 0, 0, 0, NULL, '2023-07-01 18:54:34'),
(110, 18, 66, 6, 1, 2, 0, 0, 4, NULL, '2023-07-01 19:26:22'),
(111, 18, 67, 5, 3, 2, 0, 0, 0, NULL, '2023-07-01 19:28:52'),
(112, 18, 68, 5, 2, 2, 0, 0, 0, NULL, '2023-07-01 19:31:32'),
(113, 18, 69, 5, 1, 2, 0, 0, 0, NULL, '2023-07-01 19:33:13'),
(114, 18, 70, 5, 1, 2, 0, 0, 0, NULL, '2023-07-01 19:33:29'),
(115, 18, 71, 5, 1, 2, 0, 0, 0, NULL, '2023-07-01 19:34:59'),
(116, 18, 72, 5, 1, 2, 0, 0, 0, NULL, '2023-07-01 19:35:13'),
(117, 18, 73, 5, 5, 1, 1, 0, 0, NULL, '2023-07-01 19:36:51'),
(118, 19, 74, 5, 4, 1, 1, 0, 0, NULL, '2023-07-01 19:55:09'),
(119, 19, 29, 5, 0, 2, 0, 0, 0, NULL, '2023-07-01 20:00:43'),
(120, 19, 76, 5, 3, 2, 0, 0, 0, NULL, '2023-07-01 20:01:40'),
(121, 19, 77, 5, 0, 2, 0, 0, 0, NULL, '2023-07-01 20:03:17'),
(122, 19, 78, 5, 5, 2, 2, 0, 0, NULL, '2023-07-01 20:04:30'),
(123, 19, 79, 5, 1, 2, 0, 0, 0, NULL, '2023-07-01 20:04:50'),
(124, 19, 80, 5, 1, 2, 0, 0, 0, NULL, '2023-07-01 20:06:43'),
(125, 19, 81, 5, 1, 2, 0, 0, 0, NULL, '2023-07-01 20:06:52'),
(126, 20, 74, 6, 3, 2, 0, 0, 0, NULL, '2023-07-01 20:16:48'),
(127, 20, 81, 6, 2, 2, 0, 0, 0, NULL, '2023-07-01 20:18:59'),
(128, 20, 80, 6, 1, 2, 0, 0, 0, NULL, '2023-07-01 20:19:24'),
(129, 20, 78, 6, 5, 2, 0, 0, 0, NULL, '2023-07-01 20:26:51'),
(130, 20, 73, 6, 2, 1, 1, 0, 0, NULL, '2023-07-01 20:28:08'),
(131, 20, 72, 6, 3, 2, 0, 0, 0, NULL, '2023-07-01 20:29:22'),
(132, 20, 68, 6, 0, 2, 0, 0, 0, NULL, '2023-07-01 20:30:29'),
(133, 20, 67, 6, 0, 3, 0, 0, 0, NULL, '2023-07-01 20:30:39'),
(134, 21, 74, 6, 1, 2, 0, 0, 0, NULL, '2023-07-03 16:25:46'),
(135, 21, 80, 6, 0, 2, 0, 0, 0, NULL, '2023-07-03 16:26:04'),
(136, 21, 72, 6, 3, 2, 0, 0, 0, NULL, '2023-07-03 16:26:22'),
(137, 21, 73, 6, 3, 1, 1, 0, 0, NULL, '2023-07-03 16:26:57'),
(138, 22, 82, 6, 2, 2, 0, 0, 0, NULL, '2024-03-02 19:06:13'),
(139, 22, 83, 5, 3, 1, 1, 0, 0, NULL, '2024-03-02 19:09:06'),
(140, 22, 84, 5, 1, 2, 0, 0, 0, NULL, '2024-03-02 20:03:41'),
(141, 22, 85, 5, 4, 2, 0, 0, 0, NULL, '2024-03-02 20:04:04'),
(142, 22, 86, 5, 3, 2, 0, 0, 0, NULL, '2024-03-02 20:05:16'),
(143, 22, 87, 5, 1, 2, 0, 0, 0, NULL, '2024-03-02 20:06:30'),
(144, 22, 88, 5, 1, 2, 0, 0, 0, NULL, '2024-03-02 20:06:46'),
(145, 22, 18, 4, 0, 2, 0, 0, 0, NULL, '2024-03-02 20:09:07'),
(146, 23, 46, 6, 2, 1, 0, 0, 0, NULL, '2024-03-04 10:27:45'),
(147, 23, 83, 5, 1, 2, 0, 0, 0, NULL, '2024-03-04 10:27:55');

-- --------------------------------------------------------

--
-- Table structure for table `spiritmatchmedal`
--

CREATE TABLE `spiritmatchmedal` (
  `MatchMedal_ID` int(255) NOT NULL,
  `MatchChar_ID` int(10) DEFAULT NULL,
  `Medal_ID` int(10) NOT NULL,
  `NbMedal` int(10) DEFAULT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `spiritmatchmedal`
--

INSERT INTO `spiritmatchmedal` (`MatchMedal_ID`, `MatchChar_ID`, `Medal_ID`, `NbMedal`, `DateAdded`) VALUES
(2, 1, 7, 1, '2022-11-20 13:58:10'),
(3, 2, 7, 1, '2022-11-20 13:58:10'),
(4, 3, 7, 1, '2022-11-20 13:58:10'),
(5, 4, 7, 1, '2022-11-20 13:58:10'),
(6, 4, 19, 1, '2022-11-20 13:58:10'),
(7, 8, 13, 1, '2022-11-20 13:58:10'),
(8, 5, 1, 1, '2022-11-20 13:58:10'),
(9, 1, 1, 4, '2022-11-20 13:58:10'),
(10, 2, 1, 7, '2022-11-20 13:58:10'),
(11, 3, 1, 3, '2022-11-20 13:58:10'),
(12, 4, 1, 4, '2022-11-20 13:58:10'),
(13, 6, 1, 2, '2022-11-20 13:58:10'),
(14, 7, 1, 2, '2022-11-20 13:58:10'),
(15, 10, 1, 2, '2022-11-20 13:58:10'),
(16, 8, 1, 2, '2022-11-20 13:58:10'),
(17, 10, 13, 1, '2022-11-20 13:58:10'),
(18, 11, 1, 3, '2022-11-20 13:58:10'),
(19, 11, 8, 1, '2022-11-20 13:58:10'),
(20, 12, 1, 3, '2022-11-20 13:58:10'),
(21, 13, 1, 3, '2022-11-20 13:58:10'),
(22, 13, 8, 1, '2022-11-20 13:58:10'),
(23, 14, 1, 2, '2022-11-20 13:58:10'),
(24, 15, 1, 1, '2022-11-20 13:58:10'),
(25, 16, 1, 3, '2022-11-20 13:58:10'),
(26, 16, 18, 1, '2022-11-20 13:58:10'),
(27, 17, 1, 6, '2022-11-20 13:58:10'),
(28, 18, 1, 3, '2022-11-20 13:58:10'),
(30, 20, 1, 3, '2022-11-20 13:58:10'),
(31, 22, 1, 7, '2022-11-20 13:58:10'),
(32, 22, 7, 1, '2022-11-20 13:58:10'),
(33, 18, 2, 1, '2022-11-20 13:58:10'),
(34, 18, 13, 1, '2022-11-20 13:58:10'),
(35, 23, 1, 3, '2022-11-20 13:58:10'),
(36, 23, 7, 1, '2022-11-20 13:58:10'),
(37, 24, 1, 3, '2022-11-20 13:58:10'),
(38, 24, 7, 1, '2022-11-20 13:58:10'),
(39, 25, 1, 4, '2022-11-20 13:58:10'),
(40, 25, 7, 1, '2022-11-20 13:58:10'),
(41, 26, 1, 3, '2022-11-20 13:58:10'),
(42, 26, 14, 1, '2022-11-20 13:58:10'),
(43, 27, 1, 2, '2022-11-20 13:58:10'),
(44, 28, 1, 2, '2022-11-20 13:58:10'),
(45, 28, 17, 1, '2022-11-20 13:58:10'),
(46, 29, 1, 4, '2022-11-20 13:58:10'),
(47, 29, 7, 1, '2022-11-20 13:58:10'),
(48, 26, 19, 1, '2022-11-20 13:58:10'),
(49, 30, 1, 1, '2022-11-20 13:58:10'),
(50, 32, 1, 3, '2022-11-20 13:58:10'),
(51, 32, 8, 1, '2022-11-20 13:58:10'),
(52, 32, 13, 1, '2022-11-20 13:58:10'),
(53, 33, 1, 3, '2022-11-20 13:58:10'),
(54, 34, 1, 1, '2022-11-20 13:58:10'),
(55, 35, 1, 2, '2022-11-20 13:58:10'),
(56, 36, 1, 2, '2022-11-20 13:58:10'),
(57, 37, 1, 3, '2022-11-20 13:58:10'),
(58, 36, 7, 1, '2022-11-20 13:58:10'),
(59, 37, 7, 1, '2022-11-20 13:58:10'),
(60, 32, 19, 1, '2022-11-20 13:58:10'),
(61, 38, 1, 1, '2022-11-20 13:58:10'),
(62, 38, 13, 1, '2022-11-20 13:58:10'),
(63, 40, 1, 1, '2022-11-20 13:58:10'),
(64, 41, 1, 1, '2022-11-20 13:58:10'),
(65, 42, 1, 4, '2022-11-20 13:58:10'),
(66, 44, 1, 1, '2022-11-20 13:58:10'),
(67, 45, 1, 7, '2022-11-20 13:58:10'),
(68, 42, 8, 1, '2022-11-20 13:58:10'),
(69, 42, 19, 1, '2022-11-20 13:58:10'),
(70, 45, 7, 1, '2022-11-20 13:58:10'),
(71, 46, 1, 4, '2022-11-20 13:58:10'),
(72, 47, 1, 1, '2022-11-20 13:58:10'),
(73, 48, 1, 2, '2022-11-20 13:58:10'),
(74, 49, 1, 1, '2022-11-20 13:58:10'),
(76, 52, 1, 1, '2022-11-20 14:07:52'),
(77, 53, 1, 6, '2022-11-20 14:18:39'),
(78, 53, 13, 1, '2022-11-20 14:24:06'),
(79, 54, 1, 4, '2022-11-20 14:29:10'),
(80, 55, 1, 2, '2022-11-20 14:33:02'),
(81, 55, 14, 1, '2022-11-20 14:33:15'),
(82, 57, 1, 1, '2022-11-20 14:44:04'),
(83, 47, 7, 1, '2022-11-20 15:04:59'),
(84, 53, 7, 1, '2022-11-20 15:05:16'),
(85, 54, 7, 2, '2022-11-20 15:14:48'),
(86, 57, 7, 1, '2022-11-20 15:14:56'),
(87, 58, 1, 1, '2022-11-21 15:20:01'),
(88, 58, 7, 1, '2022-11-21 15:20:45'),
(89, 59, 1, 2, '2022-11-21 15:35:26'),
(90, 60, 1, 2, '2022-11-21 15:43:07'),
(91, 62, 1, 1, '2022-11-21 16:08:04'),
(92, 62, 7, 1, '2022-11-21 16:08:12'),
(93, 63, 1, 3, '2022-11-21 16:10:59'),
(94, 63, 8, 1, '2022-11-21 16:11:23'),
(95, 59, 19, 1, '2022-11-21 16:17:14'),
(96, 59, 20, 1, '2022-11-21 16:17:21'),
(97, 65, 1, 1, '2022-11-21 16:28:54'),
(98, 65, 7, 1, '2022-11-21 16:29:00'),
(99, 66, 1, 2, '2022-11-21 16:37:38'),
(100, 68, 1, 2, '2022-11-21 21:41:11'),
(101, 68, 13, 1, '2022-11-21 21:42:54'),
(102, 69, 1, 1, '2022-11-21 21:50:46'),
(103, 72, 1, 2, '2022-11-21 21:56:18'),
(104, 73, 1, 10, '2022-11-21 22:09:11'),
(105, 73, 10, 1, '2022-11-21 22:15:36'),
(106, 73, 19, 1, '2022-11-21 22:15:42'),
(107, 76, 1, 2, '2022-11-22 18:10:13'),
(108, 76, 7, 1, '2022-11-22 18:12:06'),
(109, 76, 13, 1, '2022-11-22 18:12:15'),
(110, 78, 1, 2, '2022-11-22 18:27:10'),
(111, 78, 8, 1, '2022-11-22 18:27:26'),
(112, 79, 1, 4, '2022-11-22 18:29:10'),
(113, 79, 7, 1, '2022-11-22 18:29:22'),
(114, 80, 1, 2, '2022-11-22 18:31:42'),
(115, 80, 18, 1, '2022-11-22 18:31:48'),
(116, 80, 7, 1, '2022-11-22 18:37:07'),
(117, 82, 1, 3, '2022-11-22 18:37:15'),
(118, 82, 18, 1, '2022-11-22 18:37:47'),
(119, 83, 1, 3, '2022-11-23 18:27:16'),
(120, 83, 13, 1, '2022-11-23 18:27:23'),
(121, 85, 1, 5, '2022-11-23 18:37:16'),
(122, 86, 1, 3, '2022-11-23 18:38:50'),
(123, 87, 1, 2, '2022-11-23 18:39:15'),
(124, 88, 1, 1, '2022-11-23 18:40:28'),
(125, 90, 1, 1, '2022-11-23 18:41:19'),
(126, 86, 7, 1, '2022-11-24 08:41:56'),
(127, 83, 7, 1, '2022-11-24 08:58:56'),
(128, 92, 1, 1, '2022-11-24 09:20:46'),
(129, 93, 1, 5, '2022-11-24 09:22:27'),
(130, 93, 17, 1, '2022-11-24 09:23:01'),
(131, 93, 13, 1, '2022-11-24 09:23:19'),
(132, 95, 1, 3, '2022-11-24 12:11:18'),
(133, 95, 9, 1, '2022-11-24 12:19:26'),
(134, 96, 1, 5, '2022-11-24 12:23:26'),
(135, 96, 7, 1, '2022-11-24 12:23:41'),
(136, 97, 1, 1, '2022-11-24 12:28:30'),
(137, 101, 1, 4, '2022-11-24 17:41:37'),
(138, 101, 7, 1, '2022-11-24 17:41:50'),
(139, 101, 19, 1, '2022-11-24 17:41:57'),
(140, 101, 14, 1, '2022-11-24 17:42:10'),
(141, 102, 1, 3, '2022-11-24 17:44:48'),
(142, 105, 1, 3, '2023-07-01 07:28:35'),
(143, 105, 19, 1, '2023-07-01 07:31:57'),
(144, 106, 1, 2, '2023-07-01 07:33:26'),
(145, 107, 1, 4, '2023-07-01 07:38:21'),
(146, 107, 13, 1, '2023-07-01 07:38:59'),
(147, 107, 8, 1, '2023-07-01 08:01:42'),
(148, 105, 7, 1, '2023-07-01 08:02:35'),
(149, 107, 7, 1, '2023-07-01 08:02:52'),
(150, 107, 12, 1, '2023-07-01 08:02:57'),
(151, 108, 1, 2, '2023-07-01 18:55:24'),
(152, 108, 13, 1, '2023-07-01 18:55:36'),
(153, 109, 1, 1, '2023-07-01 18:55:48'),
(154, 109, 7, 1, '2023-07-01 19:01:40'),
(155, 110, 1, 1, '2023-07-01 19:26:28'),
(156, 111, 1, 3, '2023-07-01 19:29:00'),
(157, 112, 1, 2, '2023-07-01 19:31:38'),
(158, 113, 1, 1, '2023-07-01 19:33:19'),
(159, 114, 1, 1, '2023-07-01 19:33:37'),
(160, 115, 1, 1, '2023-07-01 19:35:03'),
(161, 116, 1, 1, '2023-07-01 19:35:17'),
(162, 117, 1, 5, '2023-07-01 19:36:59'),
(163, 117, 13, 1, '2023-07-01 19:37:05'),
(164, 116, 19, 1, '2023-07-01 19:37:13'),
(165, 115, 7, 1, '2023-07-01 19:45:04'),
(166, 117, 7, 1, '2023-07-01 19:45:13'),
(167, 118, 1, 4, '2023-07-01 19:55:16'),
(168, 118, 13, 1, '2023-07-01 19:55:32'),
(169, 120, 1, 3, '2023-07-01 20:01:48'),
(170, 122, 1, 5, '2023-07-01 20:04:36'),
(171, 123, 1, 1, '2023-07-01 20:04:55'),
(172, 118, 19, 1, '2023-07-01 20:07:27'),
(173, 118, 7, 1, '2023-07-01 20:12:02'),
(174, 122, 8, 1, '2023-07-01 20:12:13'),
(175, 124, 1, 1, '2023-07-01 20:12:26'),
(176, 125, 1, 1, '2023-07-01 20:12:34'),
(177, 125, 7, 1, '2023-07-01 20:12:45'),
(178, 126, 1, 3, '2023-07-01 20:16:56'),
(179, 127, 1, 2, '2023-07-01 20:19:04'),
(180, 128, 1, 1, '2023-07-01 20:19:29'),
(181, 129, 1, 5, '2023-07-01 20:27:00'),
(182, 130, 1, 2, '2023-07-01 20:28:13'),
(183, 130, 13, 1, '2023-07-01 20:28:18'),
(184, 131, 1, 3, '2023-07-01 20:29:28'),
(185, 130, 7, 1, '2023-07-03 16:08:40'),
(186, 130, 12, 1, '2023-07-03 16:08:48'),
(187, 129, 8, 1, '2023-07-03 16:09:58'),
(188, 127, 8, 1, '2023-07-03 16:10:07'),
(189, 131, 8, 1, '2023-07-03 16:11:06'),
(190, 132, 7, 1, '2023-07-03 16:11:16'),
(191, 126, 7, 1, '2023-07-03 16:11:32'),
(192, 134, 1, 1, '2023-07-03 16:27:10'),
(193, 136, 1, 3, '2023-07-03 17:20:24'),
(194, 136, 7, 1, '2023-07-03 17:20:30'),
(195, 137, 1, 3, '2023-07-03 17:22:05'),
(196, 137, 17, 1, '2023-07-03 17:22:35'),
(197, 137, 14, 1, '2023-07-03 17:22:44'),
(198, 138, 1, 2, '2024-03-02 19:06:30'),
(199, 139, 1, 3, '2024-03-02 19:09:14'),
(200, 139, 13, 1, '2024-03-02 19:09:30'),
(201, 140, 1, 1, '2024-03-02 20:03:52'),
(202, 141, 1, 4, '2024-03-02 20:04:10'),
(203, 142, 1, 3, '2024-03-02 20:05:23'),
(204, 143, 1, 1, '2024-03-02 20:06:37'),
(205, 144, 1, 1, '2024-03-02 20:06:50'),
(206, 141, 2, 1, '2024-03-04 10:14:39'),
(207, 142, 7, 1, '2024-03-04 10:14:49'),
(208, 146, 1, 2, '2024-03-04 10:28:07'),
(209, 146, 13, 1, '2024-03-04 10:28:22'),
(210, 147, 1, 1, '2024-03-04 10:28:27'),
(211, 146, 7, 1, '2024-03-04 10:30:40'),
(212, 147, 7, 1, '2024-03-04 10:30:49');

-- --------------------------------------------------------

--
-- Table structure for table `spiritmedal`
--

CREATE TABLE `spiritmedal` (
  `medal_ID` int(11) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `PointValue` int(100) NOT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `spiritmedal`
--

INSERT INTO `spiritmedal` (`medal_ID`, `Active`, `Name`, `PointValue`, `DateAdded`) VALUES
(1, b'1', 'K.O.', 10, '2022-11-06 08:50:05'),
(2, b'1', 'Double K.O.', 20, '2022-11-06 08:50:05'),
(3, b'1', 'Tripple K.O.', 30, '2022-11-06 08:56:29'),
(4, b'1', 'Quad K.O.', 40, '2022-11-06 08:56:29'),
(5, b'1', 'Penta K.O.', 50, '2022-11-06 08:56:35'),
(6, b'1', 'First Blood', 25, '2022-11-06 08:56:35'),
(7, b'1', 'FS K.O.', 25, '2022-11-06 09:37:34'),
(8, b'1', '2FS K.O.', 100, '2022-11-06 09:37:34'),
(9, b'1', '3FS K.O.', 200, '2022-11-06 09:54:24'),
(10, b'1', '4FS K.O.', 300, '2022-11-06 09:54:24'),
(11, b'1', '5FS K.O.', 400, '2022-11-06 09:54:37'),
(12, b'1', 'FS Finish', 25, '2022-11-06 10:07:24'),
(13, b'1', 'Winner', 100, '2022-11-06 10:08:37'),
(14, b'1', 'Tourney Win', 200, '2022-11-06 10:08:37'),
(15, b'1', 'Champion', 500, '2022-11-06 10:08:50'),
(16, b'1', 'Stuck', 20, '2022-11-06 10:17:45'),
(17, b'1', 'Spike', 20, '2022-11-06 10:17:45'),
(18, b'1', 'SD', -20, '2022-11-06 10:34:03'),
(19, b'1', 'Most Damage', 10, '2022-11-06 10:34:03'),
(20, b'1', 'MVP', 15, '2022-11-21 16:16:57');

-- --------------------------------------------------------

--
-- Table structure for table `survey`
--

CREATE TABLE `survey` (
  `survey_ID` int(11) NOT NULL,
  `surveyParent_ID` int(11) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `surveyCat_ID` int(11) NOT NULL DEFAULT 1,
  `surveyType_ID` int(11) NOT NULL DEFAULT 1,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `Title` varchar(255) NOT NULL,
  `Question` varchar(255) NOT NULL,
  `trueAnswer` varchar(255) NOT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `survey`
--

INSERT INTO `survey` (`survey_ID`, `surveyParent_ID`, `active`, `surveyCat_ID`, `surveyType_ID`, `tierLevel`, `Title`, `Question`, `trueAnswer`, `featured`) VALUES
(1, 0, 1, 1, 1, 1, 'Nintendo characters 1', 'Name your favorite Nintendo character', '', 0),
(2, 0, 1, 1, 1, 1, 'Video Game Genres', 'What is your favorite genre of video games?', '', 0),
(3, 0, 1, 1, 1, 1, 'Sci-Fi Universe', 'Name a big Sci-Fi universe that is not Star Wars or Star Trek', '', 0),
(4, 0, 1, 1, 1, 1, 'Video Game Consoles 1', 'Which video game console did you play the most while growing up?', '', 0),
(5, 0, 1, 1, 1, 1, 'Video Game Soundtrack', 'Name a video game serie known for having a good soundtrack', '', 0),
(6, 1, 1, 1, 1, 2, 'Nintendo characters 2', 'Who is your main fighter in Super Smash Bros. Ultimate?', '', 0),
(7, 1, 1, 1, 1, 2, 'Nintendo franchise 1', 'What is your favorite long-running Nintendo franchise?', '', 0),
(8, 1, 1, 1, 1, 2, 'Nintendo console 1', 'What is your favorite Nintendo console?', '', 0),
(9, 0, 1, 2, 1, 2, 'Ressource request', 'Make a special request for ressources (ex: Credits, Tokens, Exp)', '', 0),
(10, 0, 1, 2, 1, 2, 'Item request', 'Request an item or piece of equipment.', '', 0),
(11, 0, 1, 2, 1, 2, 'Weapon Request', 'Request a weapon.', '', 0),
(12, 0, 1, 2, 1, 2, 'Open Request', 'Request anything! 😉', '', 0),
(13, 0, 1, 3, 1, 2, 'Fantasy Character Class', 'Best basic character class in fantasy RPGs (Warrior, Rogue, Mage)', '', 0),
(14, 0, 1, 3, 1, 2, 'Sci-Fi Character Class', 'Best basic character class in Sci-Fi (Soldier, Tech Expert, Psychic Warrior)', '', 0),
(15, 0, 1, 3, 1, 2, 'Character Skill', 'Best skill your character has.', '', 0),
(16, 0, 1, 3, 1, 2, 'Character Attribute', 'Best character attribute (Strenght, Dexterity, Constitution, Intelligence, Wisdom, Charisma)', '', 0),
(17, 0, 0, 3, 1, 2, 'Character Creator', 'Most important part of a video game character creator (Visuals, Customization, Stats and skills)', '', 0),
(18, 0, 1, 3, 1, 2, 'Character Emoji', 'What emoji represents best your character? (press Windows + .)', '', 0),
(19, 0, 1, 4, 1, 1, 'Best SNES Game', 'Best Super Nintendo Game', '', 0),
(20, 0, 1, 4, 1, 1, 'Best N64 Game', 'Best Super Nintendo 64 Game', '', 0),
(21, 0, 1, 4, 1, 1, 'Best GameCube Game', 'Best GameCube Game', '', 0),
(22, 0, 1, 4, 1, 1, 'Best PS1 Game', 'Best PlayStation Game', '', 0),
(23, 0, 1, 4, 1, 1, 'Best PS2 Game', 'Best PlayStation 2 Game', '', 0),
(24, 0, 1, 4, 1, 1, 'Best PS3 Game', 'Best PlayStation 3 Game', '', 0),
(25, 0, 1, 4, 1, 1, 'Best PS4 Game', 'Best PlayStation 4 Game', '', 0),
(26, 0, 1, 4, 1, 1, 'Best PS5 Game', 'Best PlayStation 5 Game', '', 0),
(27, 0, 1, 4, 1, 1, 'Best Xbox Game', 'Best Xbox Game', '', 0),
(28, 0, 1, 4, 1, 1, 'Best Xbox 360 Game', 'Best Xbox 360 Game', '', 0),
(29, 0, 1, 4, 1, 1, 'Best Xbox One Game', 'Best Xbox One Game', '', 0),
(30, 0, 1, 4, 1, 1, 'Best XSX Game', 'Best Xbox Series X Game', '', 0),
(31, 0, 1, 4, 1, 1, 'Best Switch Game', 'Best Switch Game', '', 0),
(32, 0, 1, 4, 1, 1, 'Best Switch 2 Game', 'Best Switch 2 Game', '', 0),
(33, 0, 1, 4, 1, 1, 'Best PC Game', 'Best PC Game', '', 0),
(34, 0, 1, 4, 1, 1, 'Best Platform', 'Best Platform', '', 0),
(35, 0, 1, 4, 1, 1, 'Best Video Game Soundtrack', 'Best Video Game Soundtrack', '', 0),
(36, 0, 1, 4, 1, 1, 'Best RPG Series', 'Best RPG Series', '', 0),
(37, 0, 1, 5, 1, 1, 'GOTY 2025', 'Best Game of the Year 2025', '', 0),
(38, 37, 1, 5, 1, 1, 'GOTY 2025 2', 'Best Game of the Year 2025 #2', '', 0),
(39, 37, 1, 5, 1, 1, 'GOTY 2025 3', 'Best Game of the Year 2025 #3', '', 0),
(40, 37, 1, 5, 1, 1, 'GOTY 2025 4', 'Best Game of the Year 2025 #4', '', 0),
(41, 37, 1, 5, 1, 1, 'GOTY 2025 5', 'Best Game of the Year 2025 #5', '', 0),
(42, 0, 1, 5, 1, 1, 'BOTY Movie 2025', 'Best Movie of the Year 2025', '', 0),
(43, 42, 1, 5, 1, 1, 'BOTY Movie 2025 2', 'Best Movie of the Year 2025 #2', '', 0),
(44, 0, 1, 5, 1, 1, 'BOTY Movie 2025 3', 'Best Movie of the Year 2025 #3', '', 0),
(45, 0, 1, 5, 1, 1, 'BOTY Movie 2025 4', 'Best Movie of the Year 2025 #4', '', 0),
(46, 0, 1, 5, 1, 1, 'BOTY Movie 2025 5', 'Best Game of the Year 2025 #5', '', 0),
(47, 0, 1, 5, 1, 1, 'BOTY TV 2025', 'Best TV Show of the Year 2025', '', 0),
(48, 0, 1, 5, 1, 1, 'BOTY TV 2025 2', 'Best TV Show of the Year 2025 #2', '', 0),
(49, 0, 1, 5, 1, 1, 'BOTY TV 2025 3', 'Best TV Show of the Year 2025 #3', '', 0),
(50, 0, 1, 5, 1, 1, 'BOTY TV 2025 4', 'Best TV Show of the Year 2025 #4', '', 0),
(51, 0, 1, 5, 1, 1, 'BOTY TV 2025 5', 'Best TV Show of the Year 2025 #5', '', 0),
(52, 0, 1, 2, 1, 2, 'Trade Request', 'Trade Request (Character Shards Exchange)', '', 0),
(53, 0, 1, 4, 1, 1, 'Best JRPG Series', 'Best JRPG Series', '', 0),
(54, 53, 1, 4, 2, 1, 'Best JRPG Series', 'Best JRPG Series', '', 0),
(55, 0, 1, 6, 1, 2, 'Metal Band', 'Best Metal Band', '', 0),
(56, 55, 1, 6, 2, 2, 'Metal Band', 'Best Metal Band', '', 0),
(57, 0, 1, 6, 2, 2, 'Classic Rock Band', 'Best Classic Rock Band', '', 0),
(58, 0, 1, 6, 2, 2, 'Synthwave Band', 'Best Synthwave Band', '', 0),
(59, 0, 1, 4, 2, 1, 'Best FPS', 'Best First Person Shooter', '', 0),
(60, 0, 0, 4, 2, 1, 'Best 3rd Person Shooter', 'Best Third Person Shooter', '', 0),
(61, 0, 0, 6, 2, 2, 'Best Thrash Metal', 'Best Thrash Metal Band', '', 0),
(62, 0, 1, 1, 2, 2, 'Best Sci-fi', 'Best Space Sci-fi', '', 0),
(63, 0, 1, 4, 2, 1, 'Best PS5 Game', 'Best PlayStation 5 Game', '', 0),
(64, 0, 1, 7, 2, 2, 'Best Smash Bros. Ultimate Character', 'Best Fighter in Super Smash Bros. Ultimate', '', 0),
(65, 0, 1, 1, 1, 2, 'Best Final Fantasy', 'Favorite Final Fantasy Game?', '', 0),
(66, 0, 1, 5, 2, 2, 'GOTY 2025 Ranking', 'Game of the Year 2025', '', 0),
(67, 0, 1, 4, 2, 1, 'Warhammer Factions', 'Ranking of Warhammer 40k Factions', '', 0),
(68, 0, 1, 4, 2, 1, 'Video Game Genres', 'Video Game Genres', '', 0),
(69, 0, 1, 8, 2, 1, 'Best JRPG Waifu', 'Best JRPG Waifu', '', 0),
(70, 0, 1, 8, 2, 1, 'Best Anime Waifu', 'Best Anime Waifu', '', 0),
(71, 0, 1, 8, 2, 1, 'Best H-Game', 'Best H-Game', '', 0),
(72, 0, 1, 6, 2, 1, 'Best Game OST', 'Best Video Game Soundtrack', '', 0),
(73, 0, 1, 8, 2, 2, 'Hunt AI Magazine - Best Cover Model', 'Hunt AI Mag - Best Model', '', 0),
(74, 0, 1, 7, 2, 2, 'Best Battle Station Alpha Character', 'Best Battle Station Alpha Character', '', 0),
(75, 0, 1, 5, 2, 2, 'Best Movie 2025', 'Best Movie of the Year 2025', '', 0),
(76, 0, 1, 2, 2, 1, 'Feature Request', 'Request Feature', '', 0),
(77, 0, 1, 2, 2, 1, 'Mini Game Requests', 'Mini Game Requests', '', 0),
(78, 0, 1, 9, 1, 1, 'Donkey Kong (1981)', 'In the 1981 arcade game Donkey Kong, the playable character was originally referred to as : ______', 'Jumpman', 0),
(79, 0, 1, 9, 1, 1, 'El Colacho', 'El Colacho is an old festival where people dress up like devils and jump over ______.', 'Babies', 0),
(80, 0, 1, 8, 2, 1, 'Ranking of Nymphs', 'Ranking of Nymphs', '', 0),
(81, 0, 1, 5, 2, 1, 'Game of the Year 2026', 'Game of the Year 2026', '', 1),
(82, 0, 1, 4, 1, 1, 'Best NES Game', 'Best Nintendo Game', '', 0),
(83, 0, 1, 12, 2, 1, 'Favorite Movie / TV Genre', 'Favorite Movie / TV Genre', '', 0),
(84, 0, 1, 6, 2, 1, 'Best Synthwave Song', 'Best Synthwave Song', '', 0),
(85, 0, 1, 10, 1, 1, 'Community pick: Best JRPG Series', 'In the Clan Feud ranking of the Best JRPG Series, which answer is number 1?', 'Final Fantasy', 0),
(86, 0, 1, 10, 1, 2, 'Community pick: Best FPS', 'In the Clan Feud ranking of the Best First Person Shooter, which answer is number 1?', 'Halo', 0),
(87, 0, 1, 10, 1, 3, 'Community pick: Metal Band', 'In the Clan Feud ranking of the Best Metal Band, which answer is number 1?', 'Metallica', 0),
(88, 0, 1, 10, 1, 1, 'Trivia: Red Planet', 'Which planet is known as the Red Planet?', 'Mars', 0),
(89, 0, 1, 10, 1, 2, 'Trivia: Largest ocean', 'What is the largest ocean on Earth?', 'Pacific Ocean', 0),
(90, 0, 1, 10, 1, 3, 'Trivia: Super Mario Bros.', 'In what year was the first Super Mario Bros. released in Japan?', '1985', 0),
(91, 0, 1, 10, 1, 4, 'Trivia: Capital of Australia', 'What is the capital city of Australia?', 'Canberra', 0),
(92, 0, 1, 10, 1, 4, 'Trivia: Symbol of gold', 'What is the chemical symbol for gold?', 'Au', 0),
(93, 0, 1, 10, 1, 5, 'Trivia: Berlin Wall', 'In what year did the Berlin Wall fall?', '1989', 0),
(94, 0, 1, 12, 2, 1, 'Best Sci-Fi Movie', 'Best Sci-Fi Movie', '', 0),
(95, 0, 1, 12, 2, 1, 'Best TV Series of All Time', 'Best TV Series of All Time', '', 0),
(96, 0, 1, 12, 2, 1, 'Best Animated Series', 'Best Animated Series', '', 0),
(97, 0, 1, 12, 2, 1, 'Best Anime', 'Best Anime', '', 0),
(98, 0, 1, 12, 2, 1, 'Best Movie Villain', 'Best Movie Villain', '', 0),
(99, 0, 1, 12, 2, 1, 'Best Horror Movie', 'Best Horror Movie', '', 0),
(100, 0, 1, 12, 2, 1, 'Best Movie Trilogy', 'Best Movie Trilogy', '', 0),
(101, 2, 1, 1, 1, 2, 'Best First Person Shooter', 'Best First Person Shooter', 'Halo', 0),
(102, 0, 1, 1, 1, 2, 'Best Xbox Character', 'Best Xbox Character', 'Master Chief', 0),
(103, 0, 1, 1, 1, 2, 'Best Playstation Character', 'Best Playstation Character', 'Cloud', 0),
(104, 0, 1, 1, 1, 2, 'Best Video Game Platform', 'Best Video Game Platform', '', 0),
(105, 0, 1, 5, 2, 1, 'Best TV Series 2026', 'Best TV Series of the Year 2026', '', 0),
(106, 0, 1, 5, 2, 1, 'Best Movie 2026', 'Best Movie of the Year 2026', '', 0),
(107, 0, 1, 5, 2, 1, 'Most Anticipated Game 2027', 'Most Anticipated Video Game 2027', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `surveyanswer`
--

CREATE TABLE `surveyanswer` (
  `surveyanswer_ID` int(11) NOT NULL,
  `survey_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `textAnswer` varchar(255) NOT NULL,
  `surveyChoice_ID` int(11) NOT NULL,
  `isFeud` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `surveyanswer`
--

INSERT INTO `surveyanswer` (`surveyanswer_ID`, `survey_ID`, `spiritmanager_ID`, `DateCreated`, `textAnswer`, `surveyChoice_ID`, `isFeud`) VALUES
(1, 1, 7, '2025-07-20 19:42:09', 'Samus', 0, 0),
(3, 2, 7, '2025-07-20 20:29:34', 'RPG', 0, 0),
(7, 3, 7, '2025-07-20 20:47:02', 'Warhammer 40,000', 0, 0),
(8, 4, 7, '2025-07-20 23:03:35', 'Gamecube', 0, 0),
(10, 6, 7, '2025-07-25 18:27:07', 'Samus', 0, 0),
(11, 7, 7, '2025-07-25 19:36:13', 'Metroid', 0, 0),
(12, 2, 2, '2025-07-25 21:41:15', 'rpg', 0, 0),
(13, 4, 2, '2025-07-25 21:41:25', 'playstation', 0, 0),
(14, 5, 2, '2025-07-25 21:41:35', 'final fantasy', 0, 0),
(18, 4, 4, '2025-07-26 22:10:47', 'Gamecube', 0, 0),
(19, 5, 4, '2025-07-26 22:11:02', 'Eternal Sonata', 0, 0),
(20, 1, 4, '2025-07-26 22:12:31', 'Link', 0, 0),
(21, 6, 4, '2025-07-26 22:13:57', 'Link', 0, 0),
(22, 13, 4, '2025-07-26 22:14:29', 'Mage', 0, 0),
(23, 14, 4, '2025-07-26 22:14:39', 'Tech Expert', 0, 0),
(24, 8, 4, '2025-07-26 22:15:23', 'Gamecube', 0, 0),
(25, 15, 4, '2025-07-26 22:16:16', 'Farming', 0, 0),
(26, 7, 4, '2025-07-26 22:16:44', 'Zelda', 0, 0),
(27, 18, 4, '2025-07-26 22:17:15', '😎', 0, 0),
(28, 5, 7, '2025-08-01 17:53:06', 'Final Fantasy', 0, 0),
(29, 8, 7, '2025-08-01 17:53:54', 'Gamecube', 0, 0),
(30, 1, 3, '2025-08-02 14:51:14', 'Sonic', 0, 0),
(31, 2, 3, '2025-08-02 17:51:45', 'Hacknslash', 0, 0),
(32, 3, 3, '2025-08-02 17:52:05', 'Devil may cry', 0, 0),
(33, 6, 3, '2025-08-02 17:53:09', 'No one', 0, 0),
(34, 7, 3, '2025-08-02 17:53:22', 'Banjo kazooie', 0, 0),
(35, 8, 3, '2025-08-02 17:53:43', 'N64', 0, 0),
(36, 9, 3, '2025-08-02 17:54:32', 'All of it', 0, 0),
(37, 2, 4, '2025-08-02 20:03:53', 'Survival', 0, 0),
(38, 3, 4, '2025-08-02 20:04:05', 'Dr.Who', 0, 0),
(39, 16, 4, '2025-08-02 20:04:46', 'Constitution', 0, 0),
(40, 19, 7, '2025-08-03 13:18:54', 'Super Metroid', 0, 0),
(41, 13, 7, '2025-08-03 13:53:53', 'Warrior', 0, 0),
(42, 14, 7, '2025-08-03 13:54:08', 'Tech Expert', 0, 0),
(43, 9, 7, '2025-08-03 14:02:10', 'Tokens', 0, 0),
(44, 21, 7, '2025-08-03 14:20:41', 'Super Smash Bros. Melee', 0, 0),
(45, 22, 7, '2025-08-09 21:13:23', 'Final Fantasy VII', 0, 0),
(46, 28, 7, '2025-08-29 16:06:35', 'Halo 3', 0, 0),
(47, 32, 7, '2025-09-28 17:28:30', 'Metroid Prime 4: Beyond', 0, 0),
(48, 37, 7, '2025-11-09 21:19:13', 'Metroid Prime 4: Beyond', 0, 0),
(50, 1, 1, '2025-11-10 01:14:26', 'Princess Peach', 0, 0),
(51, 2, 1, '2025-11-10 01:14:38', 'Action RPG', 0, 0),
(52, 3, 1, '2025-11-10 01:15:10', 'Nier', 0, 0),
(53, 10, 3, '2025-11-10 01:28:04', 'Exp', 0, 0),
(54, 11, 3, '2025-11-10 01:28:21', 'Boomerang', 0, 0),
(55, 12, 3, '2025-11-10 01:28:37', 'Anything', 0, 0),
(56, 52, 3, '2025-11-10 01:28:48', 'Ok', 0, 0),
(57, 13, 3, '2025-11-10 01:29:24', 'Necromancer', 0, 0),
(58, 14, 3, '2025-11-10 01:29:50', 'Tech ex', 0, 0),
(59, 15, 3, '2025-11-10 01:30:13', 'Crafting', 0, 0),
(60, 16, 3, '2025-11-10 01:30:25', 'Strenght', 0, 0),
(61, 18, 3, '2025-11-10 01:30:39', ';)', 0, 0),
(62, 19, 3, '2025-11-10 01:31:10', 'Zelda', 0, 0),
(63, 20, 3, '2025-11-10 01:31:24', 'Zelda', 0, 0),
(64, 21, 3, '2025-11-10 01:31:59', 'Resident evil', 0, 0),
(65, 22, 3, '2025-11-10 01:34:42', 'Tony hawks pro skaterrrr', 0, 0),
(66, 23, 3, '2025-11-10 01:35:36', 'Devil may cry', 0, 0),
(67, 24, 3, '2025-11-10 01:36:26', 'Uncharted', 0, 0),
(68, 25, 3, '2025-11-10 01:36:58', 'Ghost of tsushima', 0, 0),
(69, 26, 3, '2025-11-10 01:37:14', 'FF7 rebirth', 0, 0),
(70, 27, 3, '2025-11-10 01:37:26', 'Halo', 0, 0),
(71, 28, 3, '2025-11-10 01:37:34', 'Halo', 0, 0),
(72, 29, 3, '2025-11-10 01:37:47', 'Halo', 0, 0),
(73, 30, 3, '2025-11-10 01:37:56', 'Halo', 0, 0),
(74, 31, 3, '2025-11-10 01:38:21', 'Mario', 0, 0),
(75, 32, 3, '2025-11-10 01:38:30', 'Mario', 0, 0),
(76, 33, 3, '2025-11-10 01:38:37', 'Mods', 0, 0),
(77, 34, 3, '2025-11-10 01:38:55', 'Crash bandicoot', 0, 0),
(78, 35, 3, '2025-11-10 01:39:08', 'Devil may cry', 0, 0),
(79, 36, 3, '2025-11-10 01:39:19', 'Final fantasy', 0, 0),
(80, 53, 3, '2025-11-10 01:40:41', 'Shadow hearts', 0, 0),
(81, 1, 2, '2025-11-11 16:07:02', 'shy guy', 0, 0),
(82, 3, 2, '2025-11-11 16:07:18', 'marvel', 0, 0),
(83, 6, 2, '2025-11-11 16:07:30', 'samus', 0, 0),
(84, 7, 2, '2025-11-11 16:07:47', 'mario kart', 0, 0),
(85, 8, 2, '2025-11-11 16:08:01', 'super nintendo', 0, 0),
(86, 9, 2, '2025-11-11 16:08:25', 'large sum of EXP', 0, 0),
(87, 10, 2, '2025-11-11 16:08:37', 'excalibur sword', 0, 0),
(88, 11, 2, '2025-11-11 16:08:51', 'masamune', 0, 0),
(89, 12, 2, '2025-11-11 16:09:08', 'hentai magazine', 0, 0),
(90, 52, 2, '2025-11-11 16:09:19', 'tifa shard', 0, 0),
(91, 13, 2, '2025-11-11 16:09:40', 'cloud', 0, 0),
(92, 14, 2, '2025-11-11 16:10:03', 'iron man', 0, 0),
(93, 15, 2, '2025-11-11 16:10:17', 'omnislash', 0, 0),
(94, 16, 2, '2025-11-11 16:10:34', 'stamina', 0, 0),
(95, 18, 2, '2025-11-11 16:10:43', ';)', 0, 0),
(96, 56, 7, '2025-11-16 17:17:40', 'Metallica', 0, 1),
(98, 58, 7, '2025-11-16 17:56:11', 'Fury Weekend', 0, 0),
(99, 1, 12, '2025-11-22 21:42:06', 'Daisy', 0, 0),
(100, 2, 12, '2025-11-22 21:42:17', 'Survival-craft', 0, 0),
(101, 3, 12, '2025-11-22 21:42:22', 'Dune', 0, 0),
(102, 4, 12, '2025-11-22 21:42:29', 'Xbox', 0, 0),
(103, 5, 12, '2025-11-22 21:42:45', 'Final Fantasy', 0, 0),
(104, 6, 12, '2025-11-22 21:43:09', 'Mr. Game and Watch', 0, 0),
(105, 7, 12, '2025-11-22 21:43:23', 'Legend of Zelda', 0, 0),
(106, 8, 12, '2025-11-22 21:43:33', 'N64', 0, 0),
(107, 9, 12, '2025-11-22 21:43:50', 'Tokens', 0, 0),
(108, 11, 12, '2025-11-22 21:44:07', 'Portable Discombobulator', 0, 0),
(109, 10, 12, '2025-11-22 21:44:24', 'Nuclear Armor', 0, 0),
(110, 12, 12, '2025-11-22 21:44:36', 'Half an apple pie', 0, 0),
(111, 52, 12, '2025-11-22 21:44:45', 'Yes', 0, 0),
(112, 13, 12, '2025-11-22 21:45:07', 'Rogue', 0, 0),
(113, 14, 12, '2025-11-22 21:45:16', 'Tech Expert', 0, 0),
(114, 15, 12, '2025-11-22 21:45:21', 'breathing', 0, 0),
(115, 16, 12, '2025-11-22 21:45:34', 'Dexterity', 0, 0),
(116, 18, 12, '2025-11-22 21:46:42', '🤷‍♀️', 0, 0),
(117, 6, 1, '2025-12-03 00:13:19', 'Sonic', 0, 0),
(118, 37, 1, '2025-12-03 00:14:04', 'Clair Obscur: Expedition 33', 0, 0),
(119, 33, 1, '2025-12-03 00:14:22', 'Skyrim', 0, 0),
(120, 33, 5, '2025-12-03 00:16:48', 'Marvels Spider-Man', 0, 0),
(121, 19, 2, '2025-12-04 17:14:31', 'yoshi island', 0, 0),
(122, 20, 2, '2025-12-04 17:14:48', 'pokemon stadium', 0, 0),
(123, 21, 2, '2025-12-04 17:15:45', 'super mario sunshine', 0, 0),
(124, 22, 2, '2025-12-04 17:15:57', 'final fantasy VII', 0, 0),
(125, 23, 2, '2025-12-04 17:16:10', 'final fantasy X', 0, 0),
(126, 24, 2, '2025-12-04 17:17:15', 'tales of grace F', 0, 0),
(127, 25, 2, '2025-12-04 17:18:50', 'GTA V', 0, 0),
(128, 26, 2, '2025-12-04 17:19:14', 'final fantasy VII rebirth', 0, 0),
(129, 28, 2, '2025-12-04 17:19:45', 'tales of vesperia', 0, 0),
(130, 27, 2, '2025-12-04 17:19:51', 'halo', 0, 0),
(131, 29, 2, '2025-12-04 17:26:14', 'minecraft', 0, 0),
(132, 30, 2, '2025-12-04 17:26:27', 'minecraft', 0, 0),
(133, 38, 7, '2025-12-09 00:35:09', 'Donkey Kong Bananza', 0, 0),
(134, 25, 7, '2025-12-10 18:40:02', 'Final Fantasy VII REMAKE', 0, 0),
(135, 26, 7, '2025-12-17 01:48:20', 'Final Fantasy VII Rebirth', 0, 0),
(136, 42, 3, '2025-12-18 00:00:19', 'Frankenstein (2025)', 0, 0),
(137, 47, 3, '2025-12-18 00:03:40', 'The White Lotus S3', 0, 0),
(138, 48, 3, '2025-12-18 00:04:39', 'Dexter Resurrection', 0, 0),
(139, 31, 2, '2025-12-22 17:12:02', 'super mario maker', 0, 0),
(140, 32, 2, '2025-12-22 17:12:20', 'super mario kart world tour', 0, 0),
(141, 33, 2, '2025-12-22 17:12:33', 'maple story', 0, 0),
(142, 34, 2, '2025-12-22 17:12:46', 'pc', 0, 0),
(143, 35, 2, '2025-12-22 17:13:03', 'chrono cross ost', 0, 0),
(144, 36, 2, '2025-12-22 17:13:27', 'tales of', 0, 0),
(145, 53, 2, '2025-12-22 17:13:50', 'final fantasy', 0, 0),
(146, 37, 4, '2025-12-27 01:01:22', 'Mario Kart World', 0, 0),
(147, 1, 9, '2025-12-30 00:46:33', 'wario', 0, 0),
(148, 2, 9, '2025-12-30 00:46:51', 'first person', 0, 0),
(149, 3, 9, '2025-12-30 00:47:11', 'alien', 0, 0),
(150, 4, 9, '2025-12-30 00:47:29', 'atari', 0, 0),
(151, 5, 9, '2025-12-30 00:47:51', 'age of empire', 0, 0),
(152, 8, 9, '2025-12-30 00:48:05', '64', 0, 0),
(153, 20, 9, '2025-12-30 00:49:08', 'mario tennis', 0, 0),
(154, 1, 14, '2026-01-05 22:23:57', 'Yoshi', 0, 0),
(155, 2, 14, '2026-01-05 22:24:13', 'Shooter', 0, 0),
(156, 3, 14, '2026-01-05 22:24:23', 'The Bobiverse', 0, 0),
(157, 4, 14, '2026-01-05 22:25:31', 'NES', 0, 0),
(158, 5, 14, '2026-01-05 22:25:36', 'Halo', 0, 0),
(159, 50, 3, '2026-01-15 18:46:02', 'The White Lotus S3', 0, 0),
(160, 49, 3, '2026-01-15 18:46:18', 'Alien: Earth', 0, 0),
(161, 51, 3, '2026-01-15 18:46:35', 'Stranger Things S5', 0, 0),
(162, 65, 7, '2026-03-21 21:17:35', 'Final Fantasy VII', 0, 0),
(163, 63, 3, '2026-03-21 23:27:49', 'Final Fantasy VII Rebirth', 0, 0),
(164, 1, 5, '2026-03-24 17:02:26', 'Wario', 0, 0),
(165, 2, 5, '2026-03-24 17:03:09', 'Racing', 0, 0),
(166, 3, 5, '2026-03-24 17:08:08', 'MK', 0, 0),
(167, 59, 5, '2026-03-24 17:20:00', 'Counter Strike', 0, 0),
(168, 59, 7, '2026-03-24 18:49:17', 'Halo', 0, 1),
(169, 59, 3, '2026-03-24 18:52:14', 'Halo', 0, 1),
(170, 68, 7, '2026-03-25 18:34:53', 'Metroidvania', 0, 1),
(172, 63, 7, '2026-03-25 18:42:06', 'Final Fantasy VII Rebirth', 0, 1),
(173, 68, 7, '2026-03-26 22:18:19', 'CCG', 0, 0),
(183, 67, 7, '2026-03-26 23:12:40', 'Dark Angels', 0, 1),
(184, 54, 7, '2026-03-26 23:12:57', 'Final Fantasy', 0, 1),
(185, 78, 7, '2026-03-27 22:31:04', 'MarioMan', 0, 0),
(186, 67, 7, '2026-03-28 20:57:53', 'Orks', 0, 0),
(187, 67, 7, '2026-03-29 01:34:22', 'Blood Angels', 0, 0),
(188, 72, 7, '2026-03-29 01:39:11', 'Chrono Trigger', 0, 0),
(189, 64, 7, '2026-03-29 01:57:34', 'Marth', 0, 0),
(190, 64, 7, '2026-03-29 01:59:44', 'Ike', 0, 0),
(191, 64, 7, '2026-03-29 02:00:23', 'Kirby', 0, 0),
(192, 68, 3, '2026-03-29 02:04:36', 'CCG', 0, 0),
(193, 72, 3, '2026-03-29 02:06:18', 'Devil May Cry', 0, 0),
(194, 72, 7, '2026-03-29 17:14:08', 'Devil May Cry', 0, 0),
(195, 72, 7, '2026-03-29 17:18:13', 'Devil May Cry', 0, 0),
(197, 68, 4, '2026-04-19 19:58:16', 'RPG', 0, 1),
(198, 67, 4, '2026-04-19 19:58:23', 'Dark Angels', 0, 1),
(199, 54, 4, '2026-04-19 19:58:53', 'Paper Mario', 0, 1),
(200, 54, 7, '2026-11-30 21:49:48', 'test', 0, 0),
(201, 1, 11, '2026-12-05 01:29:18', 'Ike', 0, 0),
(202, 101, 7, '2026-12-17 03:04:07', 'Halo', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `surveycat`
--

CREATE TABLE `surveycat` (
  `surveyCat_ID` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `Title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `surveycat`
--

INSERT INTO `surveycat` (`surveyCat_ID`, `active`, `tierLevel`, `Title`) VALUES
(1, 1, 1, 'Survey Quest'),
(2, 1, 1, 'Request'),
(3, 1, 1, 'Character Creation'),
(4, 1, 1, 'Game Ranking'),
(5, 1, 1, 'Best of the Year'),
(6, 1, 1, 'Music Ranking'),
(7, 1, 1, 'Battle Spirits'),
(8, 1, 1, 'Classified'),
(9, 1, 1, 'Bibbage'),
(10, 1, 1, 'Trivia Master'),
(11, 1, 1, 'Lore Master'),
(12, 1, 1, 'Movie / TV Ranking');

-- --------------------------------------------------------

--
-- Table structure for table `surveychoice`
--

CREATE TABLE `surveychoice` (
  `surveyChoice_ID` int(11) NOT NULL,
  `survey_ID` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `nbPoint` int(11) NOT NULL DEFAULT 0,
  `rank` int(11) NOT NULL,
  `series_ID` int(10) NOT NULL DEFAULT 0,
  `galaxycard_ID` int(10) NOT NULL DEFAULT 0,
  `galaxylore_ID` int(10) NOT NULL DEFAULT 0,
  `npcImg_ID` int(11) NOT NULL DEFAULT 0,
  `externalImg` varchar(255) DEFAULT NULL,
  `externalLink` varchar(255) DEFAULT NULL,
  `youtubeId` varchar(32) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `surveychoice`
--

INSERT INTO `surveychoice` (`surveyChoice_ID`, `survey_ID`, `Title`, `nbPoint`, `rank`, `series_ID`, `galaxycard_ID`, `galaxylore_ID`, `npcImg_ID`, `externalImg`, `externalLink`, `youtubeId`) VALUES
(1, 54, 'Final Fantasy', 50, 0, 7, 0, 0, 0, '', '', NULL),
(2, 54, 'Persona', 40, 0, 27, 0, 0, 0, '', '', NULL),
(3, 54, 'Paper Mario', 30, 0, 0, 0, 0, 0, '', '', NULL),
(4, 54, 'Tales of...', 20, 0, 0, 0, 0, 0, '', '', NULL),
(5, 54, 'Dragon Quest', 10, 0, 0, 0, 0, 0, '', '', NULL),
(6, 56, 'Metallica', 50, 0, 0, 0, 0, 0, '', '', NULL),
(7, 56, 'Trivium', 40, 0, 0, 0, 0, 0, '', '', NULL),
(8, 56, 'Disturbed', 30, 0, 0, 0, 0, 0, '', '', NULL),
(9, 56, 'Avenged Sevenfold', 20, 0, 0, 0, 0, 0, '', '', NULL),
(10, 56, 'Atreyu', 10, 0, 0, 0, 0, 0, '', '', NULL),
(11, 58, 'Fury Weekend', 50, 0, 0, 0, 0, 0, '', '', NULL),
(12, 58, 'Dance With the Dead', 40, 0, 0, 0, 0, 0, '', '', NULL),
(13, 58, 'Gunship', 30, 0, 0, 0, 0, 0, '', '', NULL),
(14, 58, 'Scandroid', 20, 0, 0, 0, 0, 0, '', '', NULL),
(15, 58, 'Carpenter Brut', 10, 0, 0, 0, 0, 0, '', '', NULL),
(16, 58, 'Essenger', 5, 0, 0, 0, 0, 0, '', '', NULL),
(17, 57, 'Led Zepelin', 50, 0, 0, 0, 0, 0, '', '', NULL),
(18, 57, 'The Rolling Stones', 40, 0, 0, 0, 0, 0, '', '', NULL),
(19, 57, 'Queen', 30, 0, 0, 0, 0, 0, '', '', NULL),
(20, 57, 'Pink Floyd', 20, 0, 0, 0, 0, 0, '', '', NULL),
(21, 57, 'The Who', 10, 0, 0, 0, 0, 0, '', '', NULL),
(22, 57, 'Lynyrd Skynyrd', 5, 0, 0, 0, 0, 0, '', '', NULL),
(23, 59, 'Halo', 50, 0, 3, 0, 0, 0, '', '', NULL),
(24, 59, 'DOOM', 40, 0, 82, 0, 0, 0, '', '', NULL),
(25, 59, 'Titanfall', 30, 0, 40, 0, 0, 0, '', '', NULL),
(26, 59, 'Call of Duty', 20, 0, 33, 0, 0, 0, '', '', NULL),
(27, 59, 'Battlefield', 10, 0, 0, 0, 0, 0, '', '', NULL),
(28, 60, 'Gears of War', 50, 0, 12, 0, 0, 0, '', '', NULL),
(29, 60, 'Uncharted', 40, 0, 86, 0, 0, 0, '', '', NULL),
(30, 60, 'Fortnite', 30, 0, 0, 0, 0, 0, '', '', NULL),
(31, 60, 'Max Payne', 20, 0, 0, 0, 0, 0, '', '', NULL),
(32, 60, 'Tomb Raider', 10, 0, 0, 0, 0, 0, '', '', NULL),
(33, 60, 'Warhammer 40,000: Space Marine', 5, 0, 87, 0, 0, 0, '', '', NULL),
(34, 62, 'Warhammer 40,000', 50, 0, 0, 0, 0, 0, '', '', NULL),
(35, 62, 'Star Wars', 40, 0, 0, 0, 0, 0, '', '', NULL),
(36, 63, 'Final Fantasy VII Rebirth', 50, 1, 7, 0, 0, 0, '', '', NULL),
(37, 63, 'Marvels Spider-Man 2', 40, 2, 85, 0, 0, 0, '', '', NULL),
(38, 63, 'Astrobot', 30, 3, 0, 0, 0, 0, '', '', NULL),
(39, 63, 'God of War Ragnarok', 20, 4, 0, 0, 0, 0, '', '', NULL),
(40, 63, 'Ghost of Tsushima: Director Cut', 10, 5, 89, 0, 0, 0, '', '', NULL),
(41, 63, 'Ratchet & Clank: Rift Apart', 5, 6, 0, 0, 0, 0, '', '', NULL),
(42, 64, 'Samus', 50, 0, 0, 0, 0, 0, 'https://ssb.wiki.gallery/images/thumb/0/03/Samus_SSBU.png/250px-Samus_SSBU.png', '', NULL),
(43, 64, 'Link', 40, 0, 0, 0, 0, 0, '', '', NULL),
(44, 64, 'Princess Peach', 30, 0, 0, 0, 0, 0, '', '', NULL),
(45, 64, 'Sonic', 20, 0, 0, 0, 0, 0, '', '', NULL),
(46, 64, 'Mario', 10, 0, 0, 0, 0, 0, '', '', NULL),
(47, 64, 'Mr. Game & Watch', 5, 0, 0, 0, 0, 0, '', '', NULL),
(48, 66, 'Donkey Kong Bananza', 50, 0, 60, 0, 0, 0, '', '', NULL),
(49, 66, 'Clair Obscur: Expedition 33', 40, 0, 0, 0, 0, 0, '', '', NULL),
(50, 66, 'Metroid Prime 4: Beyond', 30, 0, 22, 0, 0, 0, '', '', NULL),
(51, 66, 'Hades II', 20, 0, 0, 0, 0, 0, '', '', NULL),
(52, 66, 'Blue Prince', 10, 0, 0, 0, 0, 0, '', '', NULL),
(53, 66, 'Hollow Knight: Silksong', 5, 0, 0, 0, 0, 0, '', '', NULL),
(54, 66, 'Dispatch', 5, 0, 0, 0, 0, 0, '', '', NULL),
(55, 66, 'BALL x PIT', 5, 0, 0, 0, 0, 0, '', '', NULL),
(56, 66, 'Avowed', 5, 0, 0, 0, 0, 0, '', '', NULL),
(57, 66, 'Mario Kart World', 5, 0, 66, 0, 0, 0, '', '', NULL),
(58, 67, 'Ultramarines', 50, 0, 0, 0, 0, 0, '', '', NULL),
(59, 67, 'Necrons', 40, 0, 0, 0, 0, 0, '', '', NULL),
(60, 67, 'Black Legion', 30, 0, 0, 0, 0, 0, '', '', NULL),
(61, 68, 'RPG', 50, 0, 0, 0, 0, 0, '', '', NULL),
(62, 68, 'Survival Craft', 40, 0, 0, 0, 0, 0, '', '', NULL),
(63, 68, 'Shooter', 30, 0, 0, 0, 0, 0, '', '', NULL),
(64, 68, 'Action RPG', 20, 0, 0, 0, 0, 0, '', '', NULL),
(65, 68, 'Hack n Slash / Character Action', 10, 0, 0, 0, 0, 0, '', '', NULL),
(66, 69, 'Tifa', 50, 0, 0, 0, 0, 0, '', '', NULL),
(67, 69, 'Aerith', 40, 0, 0, 0, 0, 0, '', '', NULL),
(68, 69, 'Rinoa', 30, 0, 0, 0, 0, 0, '', '', NULL),
(69, 69, '2B', 20, 0, 0, 0, 0, 0, '', '', NULL),
(70, 69, 'Ann (Persona 5)', 20, 0, 0, 0, 0, 0, '', '', NULL),
(71, 69, 'Sheena (Tales of Symphonia)', 10, 0, 0, 0, 0, 0, '', '', NULL),
(72, 69, 'Tharja (Fire Emblem)', 5, 0, 0, 0, 0, 0, '', '', NULL),
(73, 69, 'Lightning (FFXIII)', 5, 0, 0, 0, 0, 0, '', '', NULL),
(74, 70, 'Nezuko (Demon Slayer)', 50, 0, 0, 0, 0, 0, '', '', NULL),
(75, 70, 'Yoruichi (Bleach)', 40, 0, 0, 0, 0, 0, '', '', NULL),
(76, 70, 'Hinata (Naruto)', 30, 0, 0, 0, 0, 0, '', '', NULL),
(77, 70, 'Android 18 (Dragonball)', 20, 0, 0, 0, 0, 0, '', '', NULL),
(78, 70, 'Mikasa (Attack on Titan)', 10, 0, 0, 0, 0, 0, '', '', NULL),
(79, 70, 'Erza (Fairy Tail)', 5, 0, 0, 0, 0, 0, '', '', NULL),
(80, 70, 'Yor Forger (Spy x Family)', 5, 0, 0, 0, 0, 0, '', '', NULL),
(81, 72, 'Final Fantasy VII', 50, 0, 0, 0, 0, 0, '', '', NULL),
(82, 72, 'Final Fantasy VIII', 40, 0, 0, 0, 0, 0, '', '', NULL),
(83, 72, 'Super Mario RPG', 30, 0, 0, 0, 0, 0, '', '', NULL),
(84, 72, 'Persona 5', 20, 0, 0, 0, 0, 0, '', '', NULL),
(85, 72, 'Halo 3', 10, 0, 0, 0, 0, 0, '', '', NULL),
(86, 72, 'The Legend of Zelda: Ocarina of Time', 5, 0, 0, 0, 0, 0, '', '', NULL),
(87, 72, 'DOOM', 5, 0, 0, 0, 0, 0, '', '', NULL),
(88, 72, 'Super Metroid', 5, 0, 0, 0, 0, 0, '', '', NULL),
(89, 72, 'NieR: Automata', 5, 0, 0, 0, 0, 0, '', '', NULL),
(90, 72, 'Sonic Adventure 2', 5, 0, 0, 0, 0, 0, '', '', NULL),
(91, 72, 'Lost Odyssey', 5, 0, 0, 0, 0, 0, '', '', NULL),
(92, 72, 'The Witcher 3: Wild Hunt', 5, 0, 0, 0, 0, 0, '', '', NULL),
(93, 72, 'Mega Man 2', 1, 0, 0, 0, 0, 0, '', '', NULL),
(94, 72, 'Eternal Sonata', 5, 0, 0, 0, 0, 0, '', '', NULL),
(95, 72, 'Killer Instinct', 5, 0, 11, 0, 0, 0, '', '', NULL),
(96, 71, 'Unholy Maiden', 50, 0, 0, 0, 0, 0, '', '', NULL),
(97, 71, 'Klynns Prison', 40, 0, 0, 0, 0, 0, '', '', NULL),
(98, 71, 'Fake Lay', 30, 0, 0, 0, 0, 0, '', '', NULL),
(99, 71, 'Merge Nymphs', 20, 0, 0, 0, 0, 0, '', '', NULL),
(100, 71, 'Fap Titans', 20, 0, 0, 0, 0, 0, '', '', NULL),
(101, 73, 'Johanna', 50, 0, 0, 0, 0, 1, '', '', NULL),
(102, 73, 'Cylia', 40, 0, 0, 0, 0, 2, '', '', NULL),
(103, 73, 'Offelia', 30, 0, 0, 0, 0, 3, '', '', NULL),
(104, 74, 'Sera', 50, 0, 0, 12, 0, 0, 'http://localhost/ultragamestat/DATA/CARD/12.jpg', '', NULL),
(105, 74, 'Leon', 40, 0, 0, 4, 0, 0, '', '', NULL),
(106, 74, 'Neon', 30, 0, 0, 2, 0, 0, '', '', NULL),
(107, 74, 'Megarms', 20, 0, 0, 3, 0, 0, '', '', NULL),
(108, 74, 'Cyklops', 10, 0, 0, 8, 0, 0, '', '', NULL),
(109, 74, 'Scrappy', 5, 0, 0, 5, 0, 0, '', '', NULL),
(110, 74, 'Bayton', 5, 0, 0, 14, 0, 0, '', '', NULL),
(111, 74, 'Reyno', 5, 0, 0, 18, 0, 0, '', '', NULL),
(112, 75, 'Sinners', 50, 0, 0, 0, 0, 0, '', '', NULL),
(113, 75, 'Mickey 17', 40, 0, 0, 0, 0, 0, '', '', NULL),
(114, 75, 'One Battle After Another', 30, 0, 0, 0, 0, 0, '', '', NULL),
(115, 75, 'The Naked Gun', 20, 0, 0, 0, 0, 0, '', '', NULL),
(116, 75, 'Thunderbolts*', 10, 0, 0, 0, 0, 0, '', '', NULL),
(117, 75, 'Captain America: Brave New World', 5, 0, 0, 0, 0, 0, '', '', NULL),
(118, 75, 'Weapons', 5, 0, 0, 0, 0, 0, '', '', NULL),
(119, 75, 'Wake Up Dead Man: A Knives Out', 5, 0, 0, 0, 0, 0, '', '', NULL),
(120, 75, 'Predator: Badlands', 5, 0, 0, 0, 0, 0, '', '', NULL),
(121, 80, 'Lake', 50, 0, 0, 0, 0, 5, NULL, NULL, NULL),
(122, 80, 'Frost', 0, 0, 0, 0, 0, 6, NULL, NULL, NULL),
(123, 80, 'Forest', 0, 0, 0, 0, 0, 7, NULL, NULL, NULL),
(124, 80, 'Wood', 0, 0, 0, 0, 0, 8, NULL, NULL, NULL),
(125, 80, 'Earth', 0, 0, 0, 0, 0, 9, NULL, NULL, NULL),
(126, 80, 'Rock', 0, 0, 0, 0, 0, 10, NULL, NULL, NULL),
(127, 80, 'Blaze', 0, 0, 0, 0, 0, 11, NULL, NULL, NULL),
(128, 81, 'Fire Emblem: Fortunes Weave', 40, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(129, 81, 'Grand Theft Auto VI', 50, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(130, 81, 'The Legend of Zelda: Ocarina of Time (2026)', 30, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(131, 83, 'Sci-Fi', 30, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(132, 83, 'Fantasy', 20, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(133, 83, 'Drama', 10, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(134, 84, 'Battle Station Alpha', 20, 0, 0, 0, 0, 0, NULL, NULL, 'yIlyOpaPmCo'),
(135, 84, 'Time Maze', 10, 0, 0, 0, 0, 0, NULL, NULL, 's9iuv7YKFw8'),
(136, 85, 'Final Fantasy', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(137, 85, 'Persona', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(138, 85, 'Paper Mario', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(139, 85, 'Tales of...', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(140, 85, 'Dragon Quest', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(143, 86, 'Halo', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(144, 86, 'DOOM', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(145, 86, 'Titanfall', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(146, 86, 'Call of Duty', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(147, 86, 'Battlefield', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(150, 87, 'Metallica', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(151, 87, 'Trivium', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(152, 87, 'Disturbed', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(153, 87, 'Avenged Sevenfold', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(154, 87, 'Atreyu', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(157, 88, 'Venus', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(158, 88, 'Jupiter', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(159, 88, 'Mercury', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(160, 89, 'Atlantic Ocean', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(161, 89, 'Indian Ocean', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(162, 89, 'Arctic Ocean', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(163, 90, '1983', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(164, 90, '1987', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(165, 90, '1990', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(166, 91, 'Sydney', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(167, 91, 'Melbourne', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(168, 91, 'Perth', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(169, 92, 'Ag', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(170, 92, 'Gd', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(171, 92, 'Go', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(172, 93, '1985', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(173, 93, '1987', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(174, 93, '1991', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(175, 94, 'Blade Runner', 10, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(176, 94, 'The Matrix', 9, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(177, 94, 'Alien', 8, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(178, 94, 'Star Wars: A New Hope', 7, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(179, 94, 'Interstellar', 6, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(180, 94, 'Back to the Future', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(181, 94, 'Terminator 2', 4, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(182, 94, 'Arrival', 3, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(183, 94, '2001: A Space Odyssey', 2, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(184, 94, 'Dune: Part Two', 1, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(190, 95, 'Breaking Bad', 10, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(191, 95, 'The Wire', 9, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(192, 95, 'The Sopranos', 8, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(193, 95, 'Game of Thrones', 7, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(194, 95, 'Chernobyl', 6, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(195, 95, 'Better Call Saul', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(196, 95, 'Stranger Things', 4, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(197, 95, 'The Office', 3, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(198, 95, 'Succession', 2, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(199, 95, 'Dark', 1, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(205, 96, 'Avatar: The Last Airbender', 10, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(206, 96, 'Arcane', 9, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(207, 96, 'Rick and Morty', 8, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(208, 96, 'The Simpsons', 7, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(209, 96, 'BoJack Horseman', 6, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(210, 96, 'Futurama', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(211, 96, 'South Park', 4, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(212, 96, 'Gravity Falls', 3, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(213, 96, 'Adventure Time', 2, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(214, 96, 'Invincible', 1, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(220, 97, 'Cowboy Bebop', 10, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(221, 97, 'Fullmetal Alchemist: Brotherhood', 9, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(222, 97, 'Attack on Titan', 8, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(223, 97, 'Death Note', 7, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(224, 97, 'Neon Genesis Evangelion', 6, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(225, 97, 'Steins;Gate', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(226, 97, 'One Piece', 4, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(227, 97, 'Demon Slayer', 3, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(228, 97, 'Bleach', 2, 0, 0, 0, 0, 0, '', '', NULL),
(229, 97, 'Mob Psycho 100', 1, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(235, 98, 'Darth Vader', 10, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(236, 98, 'The Joker (Heath Ledger)', 9, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(237, 98, 'Hannibal Lecter', 8, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(238, 98, 'Hans Gruber', 7, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(239, 98, 'Anton Chigurh', 6, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(240, 98, 'Agent Smith', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(241, 98, 'Thanos', 4, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(242, 98, 'Roy Batty', 3, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(243, 98, 'Sauron', 2, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(244, 98, 'Gollum', 1, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(250, 99, 'The Shining', 10, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(251, 99, 'Alien', 9, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(252, 99, 'The Thing', 8, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(253, 99, 'Get Out', 7, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(254, 99, 'Hereditary', 6, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(255, 99, 'The Exorcist', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(256, 99, 'Halloween', 4, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(257, 99, 'Psycho', 3, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(258, 99, 'A Nightmare on Elm Street', 2, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(259, 99, 'Evil Dead II', 1, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(265, 100, 'The Lord of the Rings', 10, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(266, 100, 'The Dark Knight', 9, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(267, 100, 'Original Star Wars', 8, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(268, 100, 'Back to the Future', 7, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(269, 100, 'Toy Story', 6, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(270, 100, 'The Dollars Trilogy', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(271, 100, 'Mad Max', 4, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(272, 100, 'The Godfather', 3, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(273, 100, 'Matrix', 2, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(274, 100, 'How to Train Your Dragon', 1, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(280, 83, 'Comedy', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(281, 83, 'Horror', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(282, 83, 'Action', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(283, 83, 'Animation', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(284, 83, 'Documentary', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(285, 83, 'Mystery', 5, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(287, 105, 'One Piece - Season 2', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(288, 105, 'Fallout - Season 2', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(289, 105, 'The Boys - Season 5', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(290, 105, 'House of The Dragon - Season 3', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(291, 105, 'VisionQuest', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(292, 105, 'A Knight of the Seven Kingdoms - Season 1', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(293, 105, 'The Pitt - Season 2', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(294, 105, 'Dexter: Resurrection - Season 2', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(295, 105, 'Daredevil: Born Again - Season 2', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(296, 105, 'Spider-Noir - Season 1', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(302, 106, 'Spider-Man: Brand New Day', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(303, 106, 'Avengers: Doomsday', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(304, 106, 'The Odyssey', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(305, 106, 'Dune: Part Three', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(306, 106, 'Project Hail Mary', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(307, 106, 'Resident Evil (2026)', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(308, 106, 'Mortal Kombat II', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(309, 106, 'Toy Story 5', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(310, 106, 'Street Fighter (2026)', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(311, 106, 'The Super Mario Galaxy Movie', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(317, 107, 'Final Fantasy VII Revelation', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(318, 107, 'Fable', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(319, 107, 'God of War: Laufey', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(320, 107, 'The Witcher 4', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(321, 107, 'Exodus', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(322, 107, 'Stranger Than Heaven', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(323, 107, 'Intergalactic: The Heretic Prophet', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(324, 107, 'Divinity', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(325, 107, 'Kingdom Hearts IV', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(326, 107, 'Star Wars: Fate of the Old Republic', 0, 0, 0, 0, 0, 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tag`
--

CREATE TABLE `tag` (
  `TAG_ID` int(10) NOT NULL,
  `TAGCAT_ID` int(10) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tag`
--

INSERT INTO `tag` (`TAG_ID`, `TAGCAT_ID`, `Active`, `Name`) VALUES
(1, 2, b'1', 'Action-Adventure'),
(2, 2, b'1', 'Open World'),
(3, 2, b'1', 'Stealth'),
(4, 2, b'1', 'First Person Shooter'),
(5, 2, b'1', 'Third Person Shooter'),
(6, 2, b'1', 'Twin Stick Shooter'),
(7, 2, b'1', 'Rail Shooter'),
(8, 2, b'1', '2D Platformer'),
(9, 2, b'1', '3D Platformer'),
(10, 2, b'1', 'Roguelike'),
(11, 2, b'1', 'Card & Board'),
(12, 2, b'1', 'Role-Playing'),
(13, 2, b'1', 'Turn-Based RPG'),
(14, 2, b'1', 'Metroidvania'),
(15, 2, b'1', 'Level Editor'),
(16, 2, b'1', 'Fighting'),
(17, 2, b'1', 'Action RPG'),
(18, 2, b'1', 'Loot RPG'),
(19, 2, b'1', 'Action'),
(20, 4, b'1', 'Kinect'),
(21, 2, b'1', 'Game Collection'),
(22, 2, b'1', 'Vehicular Combat'),
(23, 2, b'1', 'Digging'),
(24, 2, b'1', 'Puzzle'),
(25, 2, b'1', 'Physics Puzzle'),
(26, 2, b'1', 'Tactical RPG'),
(27, 2, b'1', 'Matching Puzzle'),
(28, 2, b'1', 'Strategy'),
(29, 2, b'1', 'Real Time Strategy'),
(30, 2, b'1', 'Turn-Based Strategy'),
(31, 2, b'1', 'Dongeon Crawler'),
(32, 2, b'1', 'Tower Defense'),
(33, 2, b'1', 'Music & Rhythm'),
(34, 2, b'1', 'Mech Shooter'),
(35, 2, b'1', 'Hack & Slash'),
(36, 2, b'1', 'Run & Gun'),
(37, 2, b'1', 'Puzzle Platformer'),
(38, 4, b'1', 'VR'),
(39, 2, b'1', 'Simulation'),
(40, 2, b'1', 'Racing'),
(41, 2, b'1', 'Card Collecting'),
(42, 2, b'1', 'Survival Craft'),
(43, 2, b'1', 'Point & Click Adventure'),
(44, 2, b'1', 'MMORPG'),
(45, 2, b'1', 'Survival Horror'),
(46, 2, b'1', 'Brick Building'),
(47, 2, b'1', 'Puzzle Shooter'),
(48, 2, b'1', 'Urban Sandbox'),
(49, 2, b'1', 'Brawler'),
(50, 2, b'1', 'Class-Based Shooter'),
(51, 2, b'1', 'Idle Game'),
(52, 2, b'1', 'Platform Fighter'),
(53, 2, b'1', 'Battle Royale'),
(54, 2, b'1', 'Pinball'),
(55, 2, b'1', 'Souls-like'),
(56, 2, b'1', 'Naval'),
(57, 2, b'1', 'Sandbox');

-- --------------------------------------------------------

--
-- Table structure for table `tagcat`
--

CREATE TABLE `tagcat` (
  `TAGCAT_ID` int(10) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tagcat`
--

INSERT INTO `tagcat` (`TAGCAT_ID`, `Active`, `Name`) VALUES
(1, b'1', 'Genreral'),
(2, b'1', 'Genre'),
(3, b'1', 'Universe'),
(4, b'1', 'Accessory');

-- --------------------------------------------------------

--
-- Table structure for table `tagjctgame`
--

CREATE TABLE `tagjctgame` (
  `TAGJCTGAME_ID` int(10) NOT NULL,
  `TAG_ID` int(10) NOT NULL,
  `GAME_ID` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tagjctgame`
--

INSERT INTO `tagjctgame` (`TAGJCTGAME_ID`, `TAG_ID`, `GAME_ID`) VALUES
(1, 1, 66),
(2, 2, 66),
(3, 1, 28),
(4, 2, 28),
(5, 8, 109),
(6, 10, 109),
(7, 4, 3),
(8, 11, 75),
(9, 4, 33),
(10, 12, 118),
(11, 13, 118),
(12, 12, 61),
(13, 13, 61),
(14, 8, 81),
(15, 14, 81),
(16, 16, 18),
(17, 16, 127),
(18, 16, 124),
(19, 16, 111),
(20, 12, 45),
(21, 17, 45),
(23, 12, 125),
(24, 3, 125),
(25, 18, 3),
(26, 8, 120),
(27, 14, 120),
(28, 19, 114),
(29, 20, 114),
(30, 8, 79),
(31, 16, 136),
(32, 19, 54),
(33, 21, 54),
(34, 19, 137),
(35, 22, 137),
(36, 23, 79),
(37, 24, 138),
(38, 25, 138),
(39, 4, 67),
(40, 4, 14),
(41, 21, 14),
(42, 12, 70),
(43, 26, 70),
(44, 12, 49),
(45, 17, 49),
(46, 5, 139),
(47, 3, 139),
(48, 24, 140),
(49, 27, 140),
(50, 28, 50),
(51, 30, 50),
(52, 28, 129),
(53, 29, 129),
(54, 12, 116),
(55, 26, 116),
(56, 12, 128),
(57, 26, 128),
(58, 12, 62),
(59, 17, 62),
(60, 2, 62),
(61, 5, 142),
(62, 12, 32),
(63, 18, 32),
(64, 31, 32),
(65, 24, 141),
(66, 27, 141),
(67, 24, 98),
(68, 27, 98),
(69, 24, 101),
(70, 27, 101),
(71, 28, 143),
(72, 32, 143),
(73, 8, 52),
(74, 15, 52),
(75, 1, 123),
(76, 12, 64),
(77, 13, 64),
(78, 33, 110),
(79, 1, 119),
(80, 2, 119),
(81, 12, 57),
(82, 24, 57),
(83, 4, 149),
(84, 34, 149),
(85, 21, 150),
(86, 4, 15),
(87, 18, 15),
(88, 35, 72),
(89, 24, 151),
(90, 16, 154),
(91, 8, 82),
(92, 36, 82),
(93, 4, 86),
(94, 34, 86),
(95, 8, 153),
(96, 37, 153),
(97, 20, 153),
(98, 4, 156),
(99, 34, 156),
(100, 16, 157),
(102, 12, 158),
(103, 3, 158),
(104, 4, 161),
(105, 38, 161),
(106, 39, 155),
(107, 38, 155),
(108, 9, 162),
(109, 9, 126),
(110, 33, 24),
(111, 12, 85),
(112, 17, 85),
(113, 40, 164),
(114, 40, 69),
(115, 24, 165),
(116, 4, 103),
(117, 8, 166),
(118, 3, 166),
(119, 41, 68),
(120, 41, 159),
(121, 12, 91),
(122, 17, 91),
(123, 5, 169),
(124, 18, 169),
(125, 32, 71),
(126, 24, 170),
(127, 27, 170),
(128, 7, 163),
(129, 5, 100),
(130, 2, 152),
(131, 5, 88),
(132, 5, 74),
(133, 5, 172),
(134, 3, 172),
(135, 13, 167),
(136, 42, 84),
(137, 42, 36),
(138, 29, 40),
(139, 42, 87),
(140, 42, 175),
(141, 1, 1),
(142, 2, 1),
(143, 43, 176),
(144, 43, 29),
(145, 43, 106),
(146, 43, 39),
(147, 43, 76),
(148, 43, 43),
(149, 43, 177),
(150, 9, 178),
(151, 8, 179),
(152, 12, 55),
(153, 17, 55),
(154, 12, 167),
(155, 3, 181),
(156, 12, 132),
(157, 44, 132),
(158, 12, 182),
(159, 17, 182),
(160, 28, 37),
(161, 30, 37),
(162, 28, 180),
(163, 30, 180),
(164, 10, 183),
(165, 33, 183),
(166, 33, 93),
(167, 9, 184),
(168, 4, 185),
(169, 8, 186),
(170, 4, 187),
(171, 2, 187),
(172, 33, 104),
(173, 6, 44),
(174, 8, 47),
(175, 14, 47),
(176, 35, 27),
(177, 8, 108),
(178, 37, 108),
(179, 12, 90),
(180, 17, 90),
(181, 5, 35),
(182, 45, 35),
(183, 5, 121),
(184, 45, 121),
(185, 4, 77),
(186, 18, 77),
(187, 1, 188),
(188, 46, 188),
(189, 1, 53),
(190, 46, 53),
(191, 8, 189),
(192, 14, 189),
(193, 4, 190),
(194, 47, 190),
(195, 43, 171),
(196, 24, 191),
(197, 20, 104),
(198, 21, 60),
(199, 21, 192),
(200, 21, 65),
(201, 8, 193),
(202, 37, 193),
(203, 4, 194),
(204, 1, 58),
(205, 1, 195),
(206, 8, 97),
(207, 37, 97),
(208, 26, 51),
(209, 12, 51),
(210, 4, 144),
(211, 1, 196),
(212, 12, 198),
(213, 1, 198),
(214, 2, 199),
(215, 48, 199),
(216, 2, 16),
(217, 48, 16),
(218, 16, 200),
(219, 12, 201),
(220, 26, 201),
(221, 12, 202),
(222, 13, 202),
(223, 17, 158),
(224, 17, 125),
(225, 24, 205),
(226, 2, 203),
(227, 48, 203),
(228, 41, 206),
(229, 4, 207),
(230, 35, 208),
(231, 12, 204),
(232, 26, 204),
(233, 28, 209),
(234, 29, 209),
(235, 1, 210),
(236, 39, 211),
(237, 39, 168),
(238, 19, 212),
(239, 12, 213),
(240, 26, 213),
(241, 49, 214),
(242, 50, 103),
(243, 4, 216),
(244, 50, 216),
(245, 50, 74),
(246, 12, 217),
(247, 5, 217),
(248, 43, 218),
(249, 8, 219),
(251, 41, 215),
(252, 4, 42),
(253, 44, 220),
(254, 42, 220),
(255, 8, 221),
(256, 14, 221),
(257, 1, 222),
(258, 2, 222),
(259, 4, 223),
(260, 24, 224),
(261, 39, 225),
(262, 38, 225),
(263, 2, 195),
(264, 12, 226),
(265, 13, 226),
(266, 19, 228),
(267, 5, 228),
(268, 8, 21),
(269, 37, 21),
(270, 8, 230),
(271, 1, 229),
(272, 2, 231),
(273, 48, 231),
(274, 4, 232),
(275, 18, 232),
(276, 24, 234),
(277, 8, 235),
(278, 35, 237),
(279, 17, 239),
(280, 44, 239),
(281, 16, 238),
(282, 30, 243),
(283, 12, 242),
(284, 18, 242),
(285, 31, 242),
(286, 8, 244),
(287, 14, 244),
(288, 6, 245),
(289, 43, 247),
(290, 16, 241),
(291, 9, 249),
(292, 51, 248),
(293, 51, 147),
(294, 51, 146),
(295, 12, 250),
(296, 17, 250),
(297, 1, 251),
(298, 2, 251),
(299, 1, 254),
(300, 9, 254),
(301, 16, 255),
(302, 8, 256),
(303, 4, 260),
(304, 18, 260),
(305, 12, 22),
(306, 13, 22),
(307, 5, 174),
(308, 1, 174),
(309, 24, 258),
(310, 27, 258),
(311, 43, 261),
(312, 1, 252),
(313, 4, 263),
(314, 38, 263),
(315, 8, 265),
(316, 14, 265),
(317, 11, 264),
(318, 11, 259),
(319, 28, 268),
(320, 30, 268),
(321, 40, 269),
(322, 24, 270),
(323, 1, 272),
(324, 8, 273),
(325, 8, 276),
(326, 23, 276),
(327, 8, 275),
(328, 37, 275),
(329, 12, 271),
(330, 13, 271),
(331, 14, 276),
(332, 39, 135),
(333, 43, 277),
(334, 24, 279),
(335, 22, 280),
(336, 12, 282),
(337, 17, 282),
(338, 8, 283),
(339, 8, 284),
(340, 4, 286),
(341, 8, 287),
(342, 43, 288),
(343, 52, 241),
(344, 52, 289),
(345, 52, 19),
(346, 4, 290),
(347, 2, 290),
(348, 9, 197),
(349, 52, 292),
(350, 39, 278),
(351, 8, 293),
(352, 37, 293),
(353, 4, 294),
(354, 21, 300),
(355, 21, 99),
(356, 8, 301),
(357, 24, 302),
(358, 27, 302),
(359, 5, 305),
(360, 4, 306),
(361, 53, 306),
(362, 43, 307),
(363, 5, 308),
(364, 2, 308),
(365, 8, 295),
(366, 35, 309),
(367, 28, 310),
(368, 30, 310),
(369, 4, 313),
(370, 12, 314),
(371, 12, 315),
(372, 13, 315),
(373, 40, 303),
(374, 16, 311),
(375, 16, 312),
(376, 8, 316),
(377, 28, 317),
(378, 30, 317),
(379, 12, 318),
(380, 17, 318),
(381, 39, 319),
(382, 41, 320),
(383, 37, 322),
(384, 4, 323),
(385, 8, 324),
(386, 14, 324),
(387, 12, 325),
(388, 17, 325),
(389, 4, 327),
(390, 40, 240),
(391, 40, 329),
(392, 52, 328),
(393, 8, 331),
(394, 15, 331),
(395, 8, 332),
(396, 14, 332),
(397, 1, 333),
(398, 2, 333),
(399, 12, 334),
(400, 39, 334),
(401, 4, 335),
(402, 10, 335),
(403, 16, 336),
(404, 12, 337),
(405, 44, 337),
(406, 18, 337),
(407, 5, 339),
(408, 4, 340),
(409, 50, 340),
(410, 14, 341),
(411, 54, 341),
(412, 12, 342),
(413, 13, 342),
(414, 12, 343),
(415, 17, 343),
(416, 42, 343),
(417, 28, 344),
(418, 10, 326),
(419, 33, 326),
(420, 8, 345),
(421, 10, 345),
(422, 5, 346),
(423, 8, 347),
(424, 36, 347),
(425, 5, 348),
(426, 5, 351),
(427, 9, 352),
(428, 12, 353),
(429, 4, 353),
(430, 17, 353),
(431, 8, 437),
(432, 9, 435),
(433, 37, 435),
(434, 8, 438),
(435, 14, 438),
(436, 12, 439),
(437, 13, 439),
(438, 1, 440),
(439, 5, 440),
(440, 4, 441),
(441, 6, 442),
(442, 43, 443),
(443, 40, 444),
(444, 2, 444),
(445, 43, 445),
(446, 12, 369),
(447, 17, 369),
(448, 18, 369),
(449, 4, 446),
(450, 1, 389),
(451, 10, 447),
(452, 41, 447),
(453, 35, 409),
(454, 10, 409),
(455, 1, 450),
(456, 5, 453),
(457, 12, 454),
(458, 13, 454),
(459, 12, 455),
(460, 17, 455),
(461, 12, 456),
(462, 30, 456),
(463, 9, 457),
(464, 1, 458),
(465, 55, 458),
(466, 12, 459),
(467, 17, 459),
(468, 55, 459),
(469, 55, 455),
(470, 22, 460),
(471, 1, 462),
(472, 2, 462);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blockmaterial`
--
ALTER TABLE `blockmaterial`
  ADD PRIMARY KEY (`blockMaterial_ID`);

--
-- Indexes for table `damagetype`
--
ALTER TABLE `damagetype`
  ADD PRIMARY KEY (`damagetype_ID`);

--
-- Indexes for table `gactivityjctmanager`
--
ALTER TABLE `gactivityjctmanager`
  ADD PRIMARY KEY (`gactivityjctmanager_ID`);

--
-- Indexes for table `galaxyactivity`
--
ALTER TABLE `galaxyactivity`
  ADD PRIMARY KEY (`galaxyactivity_ID`);

--
-- Indexes for table `galaxyactivitystep`
--
ALTER TABLE `galaxyactivitystep`
  ADD PRIMARY KEY (`galaxyactivitystep_ID`);

--
-- Indexes for table `galaxycard`
--
ALTER TABLE `galaxycard`
  ADD PRIMARY KEY (`galaxycard_ID`);

--
-- Indexes for table `galaxycardbattle`
--
ALTER TABLE `galaxycardbattle`
  ADD PRIMARY KEY (`galaxycardbattle_ID`);

--
-- Indexes for table `galaxycardset`
--
ALTER TABLE `galaxycardset`
  ADD PRIMARY KEY (`galaxyCardSet_ID`);

--
-- Indexes for table `galaxyfaction`
--
ALTER TABLE `galaxyfaction`
  ADD PRIMARY KEY (`galaxyfaction_ID`);

--
-- Indexes for table `galaxyjob`
--
ALTER TABLE `galaxyjob`
  ADD PRIMARY KEY (`galaxyJob_ID`);

--
-- Indexes for table `galaxyjobsupport`
--
ALTER TABLE `galaxyjobsupport`
  ADD PRIMARY KEY (`galaxyJobSupport_ID`);

--
-- Indexes for table `galaxyloot`
--
ALTER TABLE `galaxyloot`
  ADD PRIMARY KEY (`galaxyloot_ID`);

--
-- Indexes for table `galaxylootbox`
--
ALTER TABLE `galaxylootbox`
  ADD PRIMARY KEY (`galaxylootbox_ID`);

--
-- Indexes for table `galaxylore`
--
ALTER TABLE `galaxylore`
  ADD PRIMARY KEY (`galaxylore_ID`);

--
-- Indexes for table `galaxylorecat`
--
ALTER TABLE `galaxylorecat`
  ADD PRIMARY KEY (`galaxylorecat_ID`);

--
-- Indexes for table `galaxymap`
--
ALTER TABLE `galaxymap`
  ADD PRIMARY KEY (`galaxymap_ID`);

--
-- Indexes for table `galaxynews`
--
ALTER TABLE `galaxynews`
  ADD PRIMARY KEY (`galaxynews_ID`);

--
-- Indexes for table `galaxynpc`
--
ALTER TABLE `galaxynpc`
  ADD PRIMARY KEY (`galaxynpc_ID`);

--
-- Indexes for table `galaxyorigin`
--
ALTER TABLE `galaxyorigin`
  ADD PRIMARY KEY (`galaxyOrigin_ID`);

--
-- Indexes for table `galaxyraid`
--
ALTER TABLE `galaxyraid`
  ADD PRIMARY KEY (`galaxyraid_ID`);

--
-- Indexes for table `galaxyresource`
--
ALTER TABLE `galaxyresource`
  ADD PRIMARY KEY (`galaxyResource_ID`);

--
-- Indexes for table `galaxyskill`
--
ALTER TABLE `galaxyskill`
  ADD PRIMARY KEY (`galaxyskill_ID`);

--
-- Indexes for table `galaxystory`
--
ALTER TABLE `galaxystory`
  ADD PRIMARY KEY (`galaxystory_ID`);

--
-- Indexes for table `galaxystorycat`
--
ALTER TABLE `galaxystorycat`
  ADD PRIMARY KEY (`galaxystoryCat_ID`);

--
-- Indexes for table `galaxystorychoice`
--
ALTER TABLE `galaxystorychoice`
  ADD PRIMARY KEY (`galaxystorychoice_ID`);

--
-- Indexes for table `galaxystruct`
--
ALTER TABLE `galaxystruct`
  ADD PRIMARY KEY (`galaxystruct_ID`);

--
-- Indexes for table `galaxysummontype`
--
ALTER TABLE `galaxysummontype`
  ADD PRIMARY KEY (`galaxySummonType_ID`);

--
-- Indexes for table `galaxysurveysupport`
--
ALTER TABLE `galaxysurveysupport`
  ADD PRIMARY KEY (`galaxySurveySupport_ID`);

--
-- Indexes for table `galaxytokentype`
--
ALTER TABLE `galaxytokentype`
  ADD PRIMARY KEY (`galaxytokentype_ID`);

--
-- Indexes for table `galaxytree`
--
ALTER TABLE `galaxytree`
  ADD PRIMARY KEY (`galaxytree_ID`);

--
-- Indexes for table `game`
--
ALTER TABLE `game`
  ADD PRIMARY KEY (`GAME_ID`);

--
-- Indexes for table `gamejctplatform`
--
ALTER TABLE `gamejctplatform`
  ADD PRIMARY KEY (`GAMEjctPLATFORM_ID`);

--
-- Indexes for table `gdronescan`
--
ALTER TABLE `gdronescan`
  ADD PRIMARY KEY (`gDroneScan_ID`),
  ADD UNIQUE KEY `scanner_target` (`SpiritManager_ID`,`target_ID`);

--
-- Indexes for table `gfeedback`
--
ALTER TABLE `gfeedback`
  ADD PRIMARY KEY (`gfeedback_ID`),
  ADD UNIQUE KEY `uq_feedback_player_version` (`spiritmanager_ID`,`version`);

--
-- Indexes for table `gfeudresult`
--
ALTER TABLE `gfeudresult`
  ADD PRIMARY KEY (`gfeudresult_ID`),
  ADD UNIQUE KEY `uq_feud_player_step` (`spiritmanager_ID`,`galaxyactivitystep_ID`);

--
-- Indexes for table `gfeudround`
--
ALTER TABLE `gfeudround`
  ADD PRIMARY KEY (`gfeudround_ID`),
  ADD KEY `manager_step` (`spiritmanager_ID`,`galaxyactivitystep_ID`);

--
-- Indexes for table `ghero`
--
ALTER TABLE `ghero`
  ADD PRIMARY KEY (`ghero_ID`);

--
-- Indexes for table `gherobattle`
--
ALTER TABLE `gherobattle`
  ADD PRIMARY KEY (`gherobattle_ID`),
  ADD KEY `idx_challenger_status` (`challenger_ID`,`battleStatus`);

--
-- Indexes for table `gherojctmanager`
--
ALTER TABLE `gherojctmanager`
  ADD PRIMARY KEY (`gherojctmanager_ID`);

--
-- Indexes for table `gloginfail`
--
ALTER TABLE `gloginfail`
  ADD PRIMARY KEY (`gloginfail_ID`),
  ADD KEY `idx_gloginfail_name` (`loginName`,`DateAdded`),
  ADD KEY `idx_gloginfail_ip` (`ip`,`DateAdded`);

--
-- Indexes for table `glootboxjctmanager`
--
ALTER TABLE `glootboxjctmanager`
  ADD PRIMARY KEY (`gLootboxJctManager_ID`);

--
-- Indexes for table `glorejctmanager`
--
ALTER TABLE `glorejctmanager`
  ADD PRIMARY KEY (`glorejctmanager_ID`);

--
-- Indexes for table `gmigration`
--
ALTER TABLE `gmigration`
  ADD PRIMARY KEY (`name`);

--
-- Indexes for table `gmission`
--
ALTER TABLE `gmission`
  ADD PRIMARY KEY (`gmission_ID`);

--
-- Indexes for table `gnpcjctmanager`
--
ALTER TABLE `gnpcjctmanager`
  ADD PRIMARY KEY (`gnpcjctmanager_ID`);

--
-- Indexes for table `gplayeranswer`
--
ALTER TABLE `gplayeranswer`
  ADD PRIMARY KEY (`gplayeranswer_ID`),
  ADD UNIQUE KEY `uq_round_manager` (`gplayergameround_ID`,`spiritmanager_ID`);

--
-- Indexes for table `gplayergame`
--
ALTER TABLE `gplayergame`
  ADD PRIMARY KEY (`gplayergame_ID`);

--
-- Indexes for table `gplayergameround`
--
ALTER TABLE `gplayergameround`
  ADD PRIMARY KEY (`gplayergameround_ID`);

--
-- Indexes for table `gplayerinvite`
--
ALTER TABLE `gplayerinvite`
  ADD PRIMARY KEY (`gplayerinvite_ID`),
  ADD UNIQUE KEY `uq_game_invited` (`gplayergame_ID`,`spiritmanager_ID`);

--
-- Indexes for table `gplayerjctmanager`
--
ALTER TABLE `gplayerjctmanager`
  ADD PRIMARY KEY (`gplayerjctmanager_ID`);

--
-- Indexes for table `gplayerpick`
--
ALTER TABLE `gplayerpick`
  ADD PRIMARY KEY (`gplayerpick_ID`),
  ADD UNIQUE KEY `uq_round_manager` (`gplayergameround_ID`,`spiritmanager_ID`);

--
-- Indexes for table `gplayerquestion`
--
ALTER TABLE `gplayerquestion`
  ADD PRIMARY KEY (`gplayerquestion_ID`),
  ADD UNIQUE KEY `uq_game_manager` (`gplayergame_ID`,`spiritmanager_ID`);

--
-- Indexes for table `gplayerresult`
--
ALTER TABLE `gplayerresult`
  ADD PRIMARY KEY (`gplayerresult_ID`),
  ADD UNIQUE KEY `uq_game_manager` (`gplayergame_ID`,`spiritmanager_ID`);

--
-- Indexes for table `gplayerstat`
--
ALTER TABLE `gplayerstat`
  ADD PRIMARY KEY (`spiritmanager_ID`);

--
-- Indexes for table `gprobeintelspent`
--
ALTER TABLE `gprobeintelspent`
  ADD PRIMARY KEY (`gprobeintelspent_ID`),
  ADD KEY `idx_manager` (`spiritmanager_ID`);

--
-- Indexes for table `gprobelaunch`
--
ALTER TABLE `gprobelaunch`
  ADD PRIMARY KEY (`gprobelaunch_ID`),
  ADD KEY `idx_manager_type` (`spiritmanager_ID`,`probeType`,`DateCreated`),
  ADD KEY `idx_manager_sponsor` (`spiritmanager_ID`,`sponsor_ID`,`DateCreated`);

--
-- Indexes for table `graidjctmanager`
--
ALTER TABLE `graidjctmanager`
  ADD PRIMARY KEY (`gRaidJctManager_ID`),
  ADD UNIQUE KEY `uq_raid_manager` (`galaxyraid_ID`,`spiritmanager_ID`);

--
-- Indexes for table `granklist`
--
ALTER TABLE `granklist`
  ADD PRIMARY KEY (`granklist_ID`),
  ADD KEY `spiritmanager_ID` (`spiritmanager_ID`),
  ADD KEY `guild_ID` (`guild_ID`,`DateShared`);

--
-- Indexes for table `granklistitem`
--
ALTER TABLE `granklistitem`
  ADD PRIMARY KEY (`granklistitem_ID`),
  ADD KEY `granklist_ID` (`granklist_ID`,`pos`);

--
-- Indexes for table `granklistvote`
--
ALTER TABLE `granklistvote`
  ADD PRIMARY KEY (`granklist_ID`,`spiritmanager_ID`);

--
-- Indexes for table `gresourcejctmanager`
--
ALTER TABLE `gresourcejctmanager`
  ADD PRIMARY KEY (`spiritmanager_ID`,`galaxyResource_ID`);

--
-- Indexes for table `gshardjctmanager`
--
ALTER TABLE `gshardjctmanager`
  ADD PRIMARY KEY (`gShardJctManager_ID`);

--
-- Indexes for table `gskilljctmanager`
--
ALTER TABLE `gskilljctmanager`
  ADD PRIMARY KEY (`gskilljctmanager_ID`);

--
-- Indexes for table `gstorychoicejctmanager`
--
ALTER TABLE `gstorychoicejctmanager`
  ADD PRIMARY KEY (`gStoryChoiceJctManager_ID`),
  ADD UNIQUE KEY `uq_player_scene` (`SpiritManager_ID`,`galaxystory_ID`);

--
-- Indexes for table `gstoryprogressjctmanager`
--
ALTER TABLE `gstoryprogressjctmanager`
  ADD PRIMARY KEY (`gStoryProgressJctManager_ID`),
  ADD UNIQUE KEY `uq_player_cat` (`SpiritManager_ID`,`galaxystoryCat_ID`);

--
-- Indexes for table `gsummon`
--
ALTER TABLE `gsummon`
  ADD PRIMARY KEY (`gsummon_ID`);

--
-- Indexes for table `gsurveybet`
--
ALTER TABLE `gsurveybet`
  ADD PRIMARY KEY (`gSurveyBet_ID`),
  ADD KEY `bet_manager` (`spiritmanager_ID`,`status`),
  ADD KEY `bet_choice` (`surveychoice_ID`,`status`);

--
-- Indexes for table `gtokenjctmanager`
--
ALTER TABLE `gtokenjctmanager`
  ADD PRIMARY KEY (`gtokenjctmanager_ID`);

--
-- Indexes for table `gtriviaround`
--
ALTER TABLE `gtriviaround`
  ADD PRIMARY KEY (`gtriviaround_ID`),
  ADD KEY `idx_run` (`gtriviarun_ID`),
  ADD KEY `idx_manager_survey` (`spiritmanager_ID`,`survey_ID`);

--
-- Indexes for table `gtriviarun`
--
ALTER TABLE `gtriviarun`
  ADD PRIMARY KEY (`gtriviarun_ID`),
  ADD KEY `idx_manager_step` (`spiritmanager_ID`,`galaxyactivitystep_ID`,`status`);

--
-- Indexes for table `gturnchoice`
--
ALTER TABLE `gturnchoice`
  ADD PRIMARY KEY (`gTurnChoice_ID`);

--
-- Indexes for table `guild`
--
ALTER TABLE `guild`
  ADD PRIMARY KEY (`guild_ID`);

--
-- Indexes for table `guildactivity`
--
ALTER TABLE `guildactivity`
  ADD PRIMARY KEY (`guildactivity_ID`);

--
-- Indexes for table `guildjctmanager`
--
ALTER TABLE `guildjctmanager`
  ADD PRIMARY KEY (`guildjctmanager_ID`);

--
-- Indexes for table `guildjctraid`
--
ALTER TABLE `guildjctraid`
  ADD PRIMARY KEY (`guildjctraid_ID`);

--
-- Indexes for table `guildnotice`
--
ALTER TABLE `guildnotice`
  ADD PRIMARY KEY (`guildnotice_ID`),
  ADD KEY `idx_manager_seen` (`spiritmanager_ID`,`seen`);

--
-- Indexes for table `guildraidreward`
--
ALTER TABLE `guildraidreward`
  ADD PRIMARY KEY (`guildraidreward_ID`),
  ADD KEY `idx_manager_seen` (`spiritmanager_ID`,`seen`);

--
-- Indexes for table `gunderprogress`
--
ALTER TABLE `gunderprogress`
  ADD PRIMARY KEY (`spiritmanager_ID`);

--
-- Indexes for table `gunderrun`
--
ALTER TABLE `gunderrun`
  ADD PRIMARY KEY (`gunderrun_ID`),
  ADD KEY `idx_manager_status` (`spiritmanager_ID`,`status`);

--
-- Indexes for table `gunderstory`
--
ALTER TABLE `gunderstory`
  ADD PRIMARY KEY (`spiritmanager_ID`);

--
-- Indexes for table `leveltype`
--
ALTER TABLE `leveltype`
  ADD PRIMARY KEY (`LEVELTYPE_ID`);

--
-- Indexes for table `platform`
--
ALTER TABLE `platform`
  ADD PRIMARY KEY (`PLATFORM_ID`);

--
-- Indexes for table `playermission`
--
ALTER TABLE `playermission`
  ADD PRIMARY KEY (`playermission_ID`),
  ADD UNIQUE KEY `uq_mission_manager` (`spiritmanager_ID`,`missionKey`);

--
-- Indexes for table `playernotice`
--
ALTER TABLE `playernotice`
  ADD PRIMARY KEY (`playernotice_ID`),
  ADD KEY `idx_playernotice_player` (`spiritmanager_ID`,`playernotice_ID`);

--
-- Indexes for table `series`
--
ALTER TABLE `series`
  ADD PRIMARY KEY (`SERIES_ID`);

--
-- Indexes for table `shardlog`
--
ALTER TABLE `shardlog`
  ADD PRIMARY KEY (`shardlog_ID`),
  ADD KEY `idx_shardlog_player` (`spiritmanager_ID`,`seen`);

--
-- Indexes for table `spiritchar`
--
ALTER TABLE `spiritchar`
  ADD PRIMARY KEY (`SPIRITCHAR_ID`);

--
-- Indexes for table `spiritmanager`
--
ALTER TABLE `spiritmanager`
  ADD PRIMARY KEY (`SpiritManager_ID`),
  ADD UNIQUE KEY `uq_spiritmanager_loginName` (`loginName`);

--
-- Indexes for table `spiritmatch`
--
ALTER TABLE `spiritmatch`
  ADD PRIMARY KEY (`Match_ID`);

--
-- Indexes for table `spiritmatchchar`
--
ALTER TABLE `spiritmatchchar`
  ADD PRIMARY KEY (`MatchChar_ID`);

--
-- Indexes for table `spiritmatchmedal`
--
ALTER TABLE `spiritmatchmedal`
  ADD PRIMARY KEY (`MatchMedal_ID`);

--
-- Indexes for table `spiritmedal`
--
ALTER TABLE `spiritmedal`
  ADD PRIMARY KEY (`medal_ID`);

--
-- Indexes for table `survey`
--
ALTER TABLE `survey`
  ADD PRIMARY KEY (`survey_ID`);

--
-- Indexes for table `surveyanswer`
--
ALTER TABLE `surveyanswer`
  ADD PRIMARY KEY (`surveyanswer_ID`);

--
-- Indexes for table `surveycat`
--
ALTER TABLE `surveycat`
  ADD PRIMARY KEY (`surveyCat_ID`);

--
-- Indexes for table `surveychoice`
--
ALTER TABLE `surveychoice`
  ADD PRIMARY KEY (`surveyChoice_ID`);

--
-- Indexes for table `tag`
--
ALTER TABLE `tag`
  ADD PRIMARY KEY (`TAG_ID`);

--
-- Indexes for table `tagcat`
--
ALTER TABLE `tagcat`
  ADD PRIMARY KEY (`TAGCAT_ID`);

--
-- Indexes for table `tagjctgame`
--
ALTER TABLE `tagjctgame`
  ADD PRIMARY KEY (`TAGJCTGAME_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blockmaterial`
--
ALTER TABLE `blockmaterial`
  MODIFY `blockMaterial_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `damagetype`
--
ALTER TABLE `damagetype`
  MODIFY `damagetype_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `gactivityjctmanager`
--
ALTER TABLE `gactivityjctmanager`
  MODIFY `gactivityjctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `galaxyactivity`
--
ALTER TABLE `galaxyactivity`
  MODIFY `galaxyactivity_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `galaxyactivitystep`
--
ALTER TABLE `galaxyactivitystep`
  MODIFY `galaxyactivitystep_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `galaxycard`
--
ALTER TABLE `galaxycard`
  MODIFY `galaxycard_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `galaxycardbattle`
--
ALTER TABLE `galaxycardbattle`
  MODIFY `galaxycardbattle_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `galaxycardset`
--
ALTER TABLE `galaxycardset`
  MODIFY `galaxyCardSet_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `galaxyfaction`
--
ALTER TABLE `galaxyfaction`
  MODIFY `galaxyfaction_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `galaxyjob`
--
ALTER TABLE `galaxyjob`
  MODIFY `galaxyJob_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `galaxyjobsupport`
--
ALTER TABLE `galaxyjobsupport`
  MODIFY `galaxyJobSupport_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `galaxyloot`
--
ALTER TABLE `galaxyloot`
  MODIFY `galaxyloot_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `galaxylootbox`
--
ALTER TABLE `galaxylootbox`
  MODIFY `galaxylootbox_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `galaxylore`
--
ALTER TABLE `galaxylore`
  MODIFY `galaxylore_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `galaxylorecat`
--
ALTER TABLE `galaxylorecat`
  MODIFY `galaxylorecat_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `galaxymap`
--
ALTER TABLE `galaxymap`
  MODIFY `galaxymap_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `galaxynews`
--
ALTER TABLE `galaxynews`
  MODIFY `galaxynews_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `galaxynpc`
--
ALTER TABLE `galaxynpc`
  MODIFY `galaxynpc_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `galaxyorigin`
--
ALTER TABLE `galaxyorigin`
  MODIFY `galaxyOrigin_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `galaxyraid`
--
ALTER TABLE `galaxyraid`
  MODIFY `galaxyraid_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `galaxyskill`
--
ALTER TABLE `galaxyskill`
  MODIFY `galaxyskill_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `galaxystory`
--
ALTER TABLE `galaxystory`
  MODIFY `galaxystory_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `galaxystorycat`
--
ALTER TABLE `galaxystorycat`
  MODIFY `galaxystoryCat_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `galaxystorychoice`
--
ALTER TABLE `galaxystorychoice`
  MODIFY `galaxystorychoice_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `galaxystruct`
--
ALTER TABLE `galaxystruct`
  MODIFY `galaxystruct_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `galaxysummontype`
--
ALTER TABLE `galaxysummontype`
  MODIFY `galaxySummonType_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `galaxysurveysupport`
--
ALTER TABLE `galaxysurveysupport`
  MODIFY `galaxySurveySupport_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=122;

--
-- AUTO_INCREMENT for table `galaxytokentype`
--
ALTER TABLE `galaxytokentype`
  MODIFY `galaxytokentype_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `galaxytree`
--
ALTER TABLE `galaxytree`
  MODIFY `galaxytree_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `game`
--
ALTER TABLE `game`
  MODIFY `GAME_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=468;

--
-- AUTO_INCREMENT for table `gamejctplatform`
--
ALTER TABLE `gamejctplatform`
  MODIFY `GAMEjctPLATFORM_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=493;

--
-- AUTO_INCREMENT for table `gdronescan`
--
ALTER TABLE `gdronescan`
  MODIFY `gDroneScan_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `gfeedback`
--
ALTER TABLE `gfeedback`
  MODIFY `gfeedback_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gfeudresult`
--
ALTER TABLE `gfeudresult`
  MODIFY `gfeudresult_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gfeudround`
--
ALTER TABLE `gfeudround`
  MODIFY `gfeudround_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ghero`
--
ALTER TABLE `ghero`
  MODIFY `ghero_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `gherobattle`
--
ALTER TABLE `gherobattle`
  MODIFY `gherobattle_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gherojctmanager`
--
ALTER TABLE `gherojctmanager`
  MODIFY `gherojctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `gloginfail`
--
ALTER TABLE `gloginfail`
  MODIFY `gloginfail_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `glootboxjctmanager`
--
ALTER TABLE `glootboxjctmanager`
  MODIFY `gLootboxJctManager_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `glorejctmanager`
--
ALTER TABLE `glorejctmanager`
  MODIFY `glorejctmanager_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `gmission`
--
ALTER TABLE `gmission`
  MODIFY `gmission_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gnpcjctmanager`
--
ALTER TABLE `gnpcjctmanager`
  MODIFY `gnpcjctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `gplayeranswer`
--
ALTER TABLE `gplayeranswer`
  MODIFY `gplayeranswer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gplayergame`
--
ALTER TABLE `gplayergame`
  MODIFY `gplayergame_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gplayergameround`
--
ALTER TABLE `gplayergameround`
  MODIFY `gplayergameround_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gplayerinvite`
--
ALTER TABLE `gplayerinvite`
  MODIFY `gplayerinvite_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gplayerjctmanager`
--
ALTER TABLE `gplayerjctmanager`
  MODIFY `gplayerjctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gplayerpick`
--
ALTER TABLE `gplayerpick`
  MODIFY `gplayerpick_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gplayerquestion`
--
ALTER TABLE `gplayerquestion`
  MODIFY `gplayerquestion_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gplayerresult`
--
ALTER TABLE `gplayerresult`
  MODIFY `gplayerresult_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gprobeintelspent`
--
ALTER TABLE `gprobeintelspent`
  MODIFY `gprobeintelspent_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `gprobelaunch`
--
ALTER TABLE `gprobelaunch`
  MODIFY `gprobelaunch_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `graidjctmanager`
--
ALTER TABLE `graidjctmanager`
  MODIFY `gRaidJctManager_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `granklist`
--
ALTER TABLE `granklist`
  MODIFY `granklist_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `granklistitem`
--
ALTER TABLE `granklistitem`
  MODIFY `granklistitem_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `gshardjctmanager`
--
ALTER TABLE `gshardjctmanager`
  MODIFY `gShardJctManager_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `gskilljctmanager`
--
ALTER TABLE `gskilljctmanager`
  MODIFY `gskilljctmanager_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `gstorychoicejctmanager`
--
ALTER TABLE `gstorychoicejctmanager`
  MODIFY `gStoryChoiceJctManager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `gstoryprogressjctmanager`
--
ALTER TABLE `gstoryprogressjctmanager`
  MODIFY `gStoryProgressJctManager_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gsummon`
--
ALTER TABLE `gsummon`
  MODIFY `gsummon_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `gsurveybet`
--
ALTER TABLE `gsurveybet`
  MODIFY `gSurveyBet_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `gtokenjctmanager`
--
ALTER TABLE `gtokenjctmanager`
  MODIFY `gtokenjctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `gtriviaround`
--
ALTER TABLE `gtriviaround`
  MODIFY `gtriviaround_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `gtriviarun`
--
ALTER TABLE `gtriviarun`
  MODIFY `gtriviarun_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `gturnchoice`
--
ALTER TABLE `gturnchoice`
  MODIFY `gTurnChoice_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `guild`
--
ALTER TABLE `guild`
  MODIFY `guild_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `guildactivity`
--
ALTER TABLE `guildactivity`
  MODIFY `guildactivity_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `guildjctmanager`
--
ALTER TABLE `guildjctmanager`
  MODIFY `guildjctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `guildjctraid`
--
ALTER TABLE `guildjctraid`
  MODIFY `guildjctraid_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `guildnotice`
--
ALTER TABLE `guildnotice`
  MODIFY `guildnotice_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `guildraidreward`
--
ALTER TABLE `guildraidreward`
  MODIFY `guildraidreward_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `gunderrun`
--
ALTER TABLE `gunderrun`
  MODIFY `gunderrun_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `leveltype`
--
ALTER TABLE `leveltype`
  MODIFY `LEVELTYPE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `platform`
--
ALTER TABLE `platform`
  MODIFY `PLATFORM_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `playermission`
--
ALTER TABLE `playermission`
  MODIFY `playermission_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `playernotice`
--
ALTER TABLE `playernotice`
  MODIFY `playernotice_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `series`
--
ALTER TABLE `series`
  MODIFY `SERIES_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `shardlog`
--
ALTER TABLE `shardlog`
  MODIFY `shardlog_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `spiritchar`
--
ALTER TABLE `spiritchar`
  MODIFY `SPIRITCHAR_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `spiritmanager`
--
ALTER TABLE `spiritmanager`
  MODIFY `SpiritManager_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `spiritmatch`
--
ALTER TABLE `spiritmatch`
  MODIFY `Match_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `spiritmatchchar`
--
ALTER TABLE `spiritmatchchar`
  MODIFY `MatchChar_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=148;

--
-- AUTO_INCREMENT for table `spiritmatchmedal`
--
ALTER TABLE `spiritmatchmedal`
  MODIFY `MatchMedal_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=213;

--
-- AUTO_INCREMENT for table `spiritmedal`
--
ALTER TABLE `spiritmedal`
  MODIFY `medal_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `survey`
--
ALTER TABLE `survey`
  MODIFY `survey_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `surveyanswer`
--
ALTER TABLE `surveyanswer`
  MODIFY `surveyanswer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=203;

--
-- AUTO_INCREMENT for table `surveycat`
--
ALTER TABLE `surveycat`
  MODIFY `surveyCat_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `surveychoice`
--
ALTER TABLE `surveychoice`
  MODIFY `surveyChoice_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=332;

--
-- AUTO_INCREMENT for table `tag`
--
ALTER TABLE `tag`
  MODIFY `TAG_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `tagcat`
--
ALTER TABLE `tagcat`
  MODIFY `TAGCAT_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tagjctgame`
--
ALTER TABLE `tagjctgame`
  MODIFY `TAGJCTGAME_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=473;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
