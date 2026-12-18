-- phpMyAdmin SQL Dump
-- version 4.9.11
-- https://www.phpmyadmin.net/
--
-- Host: db5018219768.hosting-data.io
-- Generation Time: Dec 18, 2026 at 06:21 PM
-- Server version: 11.8.10-MariaDB-log
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbs14433334`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Table structure for table `gactivityjctmanager`
--

CREATE TABLE `gactivityjctmanager` (
  `gactivityjctmanager_ID` int(11) NOT NULL,
  `galaxyactivity_ID` int(11) NOT NULL,
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `progressLvl` int(11) NOT NULL DEFAULT 1,
  `intelLvl` int(11) NOT NULL DEFAULT 0,
  `complete` bit(1) NOT NULL DEFAULT b'0',
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateEdit` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateCompleted` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gactivityjctmanager`
--

INSERT INTO `gactivityjctmanager` (`gactivityjctmanager_ID`, `galaxyactivity_ID`, `galaxyactivitystep_ID`, `spiritmanager_ID`, `tierLevel`, `progressLvl`, `intelLvl`, `complete`, `DateAdded`, `DateEdit`, `DateCompleted`) VALUES
(1, 9, 1, 7, 1, 5, 0, b'1', '2026-05-01 00:52:08', '2026-11-20 20:26:22', '2026-11-20 20:26:22'),
(2, 11, 3, 7, 1, 1, 0, b'0', '2026-05-01 00:58:35', '2026-05-01 00:58:35', NULL),
(3, 9, 1, 5, 1, 5, 0, b'1', '2026-05-01 01:44:21', '2026-05-01 01:45:59', '2026-05-01 01:45:59'),
(4, 12, 4, 5, 1, 1, 0, b'0', '2026-05-01 01:46:24', '2026-05-01 01:46:24', NULL),
(5, 12, 4, 7, 1, 1, 0, b'0', '2026-05-01 01:49:47', '2026-05-01 01:49:47', NULL),
(6, 11, 3, 17, 1, 1, 0, b'0', '2026-05-13 22:12:39', '2026-05-13 22:12:39', NULL),
(7, 9, 1, 17, 1, 5, 0, b'1', '2026-05-25 21:37:11', '2026-05-25 21:40:56', '2026-05-25 21:40:56'),
(8, 9, 1, 3, 1, 1, 0, b'0', '2026-05-30 23:51:38', '2026-05-30 23:51:38', NULL),
(9, 9, 1, 14, 1, 5, 0, b'1', '2026-06-15 14:43:54', '2026-06-15 14:43:58', '2026-06-15 14:43:58'),
(10, 9, 1, 16, 1, 1, 0, b'0', '2026-07-30 17:30:04', '2026-07-30 17:30:04', NULL),
(11, 11, 3, 16, 1, 1, 0, b'1', '2026-07-30 17:30:49', '2026-07-30 17:31:48', '2026-07-30 17:31:48'),
(12, 12, 4, 16, 1, 1, 0, b'1', '2026-07-30 17:32:25', '2026-07-30 17:32:50', '2026-07-30 17:32:50'),
(13, 9, 1, 4, 1, 1, 0, b'0', '2026-09-14 19:23:59', '2026-09-14 19:23:59', NULL),
(14, 11, 3, 4, 1, 1, 0, b'0', '2026-09-14 19:33:10', '2026-09-14 19:33:10', NULL),
(15, 12, 4, 4, 1, 1, 0, b'0', '2026-09-14 19:33:50', '2026-09-14 19:33:50', NULL),
(16, 9, 1, 2, 1, 1, 0, b'0', '2026-09-14 20:00:39', '2026-09-14 20:00:39', NULL),
(17, 9, 1, 15, 1, 1, 0, b'0', '2026-11-04 20:46:24', '2026-11-04 20:46:24', NULL),
(18, 11, 3, 15, 1, 1, 0, b'0', '2026-11-04 20:46:47', '2026-11-04 20:46:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `galaxyactivity`
--

CREATE TABLE `galaxyactivity` (
  `galaxyactivity_ID` int(11) NOT NULL,
  `parent_ID` int(11) NOT NULL DEFAULT 0,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `lstOrder` int(11) NOT NULL DEFAULT 999,
  `title` varchar(255) NOT NULL,
  `descr` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
(13, 5, b'0', 999, 'Sketcher', 'A drawing game where players try to guess what the others had to draw.'),
(14, 4, b'1', 999, 'Battle Cards', 'Play random cards from your deck in order to defeat your opponent\'s cards.'),
(15, 4, b'0', 999, 'Strike Team', 'Make a 3 character Strike Team to fight other teams'),
(16, 4, b'1', 999, 'Guild Raid', 'Fight against raid bosses and defeat them along with your guildmates.');

-- --------------------------------------------------------

--
-- Table structure for table `galaxyactivitystep`
--

CREATE TABLE `galaxyactivitystep` (
  `galaxyactivitystep_ID` int(11) NOT NULL,
  `galaxyactivity_ID` int(11) NOT NULL DEFAULT 0,
  `surveyCat_ID` int(11) NOT NULL DEFAULT 0,
  `surveyType_ID` int(11) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `listOrder` int(11) DEFAULT NULL,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `minProgress` int(11) NOT NULL DEFAULT 0,
  `maxProgress` int(11) NOT NULL DEFAULT 1,
  `title` varchar(255) NOT NULL,
  `descr` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxyactivitystep`
--

INSERT INTO `galaxyactivitystep` (`galaxyactivitystep_ID`, `galaxyactivity_ID`, `surveyCat_ID`, `surveyType_ID`, `Active`, `listOrder`, `tierLevel`, `minProgress`, `maxProgress`, `title`, `descr`) VALUES
(1, 9, 1, 1, b'1', NULL, 1, 3, 5, 'Survey Quest - Tier 1', 'Answer 3 of 5 surveys to unlock the next tier.'),
(2, 9, 1, 1, b'1', NULL, 2, 4, 8, 'Survey Quest - Tier 2', 'Answer 5 of 8 surveys to unlock the next tier.'),
(3, 11, 4, 2, b'1', NULL, 1, 0, 1, 'Clan Feud - Game 1 (Practice)', 'Choose one of the 3 questions below<br>\r\nTry to guess the most popular survey answer to get the most points.<br>\r\nThe game ends after 3 misses.'),
(4, 12, 9, 1, b'1', NULL, 1, 0, 1, 'Bibbage - Game 1 (Practice)', 'Write a believable fake answers to fill in the blanks in the question:'),
(5, 13, 0, 1, b'1', NULL, 1, 0, 1, 'Sketcher - Game 1', 'Draw this: Someone surfing a volcano');

-- --------------------------------------------------------

--
-- Table structure for table `galaxycard`
--

CREATE TABLE `galaxycard` (
  `galaxycard_ID` int(11) NOT NULL,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `cardName` varchar(255) NOT NULL,
  `className` varchar(255) NOT NULL,
  `perkActivation` varchar(255) NOT NULL,
  `perk` varchar(255) NOT NULL,
  `galaxyFaction_ID` int(11) NOT NULL,
  `Cost` int(11) NOT NULL,
  `Dmg` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxycard`
--

INSERT INTO `galaxycard` (`galaxycard_ID`, `active`, `tierLevel`, `cardName`, `className`, `perkActivation`, `perk`, `galaxyFaction_ID`, `Cost`, `Dmg`) VALUES
(1, b'1', 4, 'Arkturus', 'TechCrusader', '', 'Freeze target for 1 turn', 48, 2, 2),
(2, b'1', 1, 'Neon', 'CyBorg', '', 'Speed Strike', 0, 1, 1),
(3, b'1', 1, 'Megarms', 'CyBrawler', '', 'Armor +1', 0, 2, 1),
(4, b'1', 2, 'Leon', 'BeastKnight', 'First Turn', 'Power +2', 0, 3, 2),
(5, b'1', 2, 'Scrappy', 'Scav Grunt', 'Before Turn', 'Shield adjacent ally +1', 0, 2, 1),
(6, b'1', 3, 'Zeros', 'BountyHunter', '', 'Disable target\'s Shields', 0, 2, 1),
(7, b'1', 3, 'Asha', 'Pyro', '', '2x Damage Vs Armor', 0, 2, 1),
(8, b'1', 1, 'Cyklops', 'CyWarrior', '', 'Range +1', 0, 2, 1),
(9, b'1', 4, 'Zara', 'TechRogue', '', 'Shield Boost +2 for 1 turn', 0, 3, 2),
(10, b'1', 3, 'Thoroulde', 'HellGuard', '', 'Critical chance 50%, Slow Strike', 31, 3, 2),
(11, b'1', 5, 'Dismas', 'VoidRider', '', 'Speed +3', 31, 2, 2),
(12, b'1', 1, 'Sera', 'CyberMaiden', '', 'Create a HoloDecoy', 0, 1, 1),
(13, b'1', 3, 'Brain', 'Exomancer', '', 'Front Row Shield +1', 0, 3, 2),
(14, b'1', 1, 'Bayton', 'HeavyTrooper', '', '', 0, 2, 3),
(15, b'1', 3, 'Dex', 'TechCrusader', '', 'Piercing Rounds', 0, 2, 1),
(16, b'1', 3, 'Villon', 'BattleMaiden', '', 'Light Shields', 31, 1, 1),
(17, b'1', 4, 'Falaiz', 'CurseKnight', '', 'Armor Boost', 31, 2, 1),
(18, b'1', 2, 'Reyno', 'VoidCrusader', '', '25% Critical hit', 31, 2, 2),
(19, b'1', 2, 'Brolar', 'Heliomancer', '', '', 0, 2, 1),
(20, b'1', 5, 'Sune', 'Heliomancer', '', '', 0, 3, 3);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galaxycardbattle`
--

INSERT INTO `galaxycardbattle` (`galaxycardbattle_ID`, `active`, `battleStatus`, `challenger_ID`, `spiritmanager_ID`, `galaxycard_ID`, `winningManager_ID`, `DateCreated`, `DateEdit`) VALUES
(1, 1, 3, 7, 5, 4, 4, '2025-12-02 19:44:29', '2026-03-10 14:29:12'),
(2, 1, 3, 7, 1, 4, 0, '2025-12-02 19:44:48', '2026-03-10 15:36:21'),
(3, 1, 3, 7, 2, 8, 7, '2025-12-02 19:48:34', '2026-03-10 15:42:56'),
(4, 1, 1, 2, 1, 0, 0, '2025-12-04 12:13:32', '2026-01-29 15:56:52'),
(5, 1, 1, 2, 5, 0, 0, '2025-12-21 12:59:09', '2026-01-29 15:56:52'),
(6, 1, 1, 4, 1, 0, 0, '2025-12-21 14:33:04', '2026-01-29 15:56:52'),
(7, 1, 1, 4, 1, 0, 0, '2025-12-21 14:33:24', '2026-01-29 15:56:52'),
(8, 1, 3, 3, 5, 5, 5, '2025-12-21 18:52:20', '2026-03-15 08:58:37'),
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
(20, 1, 3, 14, 1, 4, 0, '2026-01-05 17:25:49', '2026-06-15 10:43:13'),
(21, 1, 1, 14, 1, 0, 0, '2026-01-05 17:26:08', '2026-01-29 15:56:52'),
(22, 1, 1, 14, 1, 0, 0, '2026-01-05 17:26:12', '2026-01-29 15:56:52'),
(23, 1, 3, 14, 1, 4, 0, '2026-01-05 17:26:16', '2026-06-15 10:43:31'),
(24, 1, 1, 14, 12, 0, 0, '2026-01-05 17:26:20', '2026-01-29 15:56:52'),
(25, 1, 1, 14, 5, 0, 0, '2026-01-05 17:26:23', '2026-01-29 15:56:52'),
(26, 1, 3, 14, 12, 12, 14, '2026-01-05 17:26:27', '2026-06-15 10:43:40'),
(27, 1, 1, 14, 10, 0, 0, '2026-01-05 17:26:30', '2026-01-29 15:56:52'),
(28, 1, 3, 7, 3, 2, 5, '2026-01-20 15:45:43', '2026-03-10 14:21:48'),
(29, 1, 3, 7, 1, 5, 14, '2026-01-22 20:57:57', '2026-03-10 14:25:38'),
(30, 1, 3, 7, 2, 18, 7, '2026-03-10 17:42:18', '2026-03-10 17:42:53'),
(31, 1, 3, 3, 2, 2, 0, '2026-03-15 08:58:56', '2026-03-15 08:59:13'),
(32, 1, 3, 3, 14, 3, 3, '2026-03-15 08:59:22', '2026-03-15 08:59:42'),
(33, 1, 3, 15, 5, 5, 5, '2026-03-16 13:26:32', '2026-03-16 13:27:39'),
(34, 1, 3, 15, 14, 5, 15, '2026-03-16 13:27:43', '2026-03-16 13:27:52'),
(35, 1, 3, 15, 1, 5, 1, '2026-03-16 13:28:03', '2026-03-16 13:28:26'),
(36, 1, 3, 7, 15, 4, 7, '2026-03-18 17:06:51', '2026-03-18 17:07:48'),
(37, 1, 3, 7, 10, 12, 0, '2026-03-18 17:09:32', '2026-03-19 14:43:17'),
(38, 1, 3, 9, 4, 14, 0, '2026-03-22 21:54:37', '2026-03-22 21:55:01'),
(39, 1, 3, 3, 2, 12, 0, '2026-03-28 15:37:32', '2026-03-28 15:37:46'),
(40, 1, 1, 17, 5, 0, 0, '2026-05-25 17:36:01', '2026-05-25 17:36:01'),
(41, 1, 3, 3, 5, 4, 0, '2026-05-30 19:52:09', '2026-05-30 19:52:26'),
(42, 1, 3, 3, 5, 14, 0, '2026-05-30 19:52:31', '2026-05-30 19:52:39'),
(43, 1, 3, 3, 5, 5, 5, '2026-05-30 19:52:46', '2026-05-30 19:52:56'),
(44, 1, 3, 3, 5, 12, 5, '2026-05-30 19:52:59', '2026-05-30 19:53:07'),
(45, 1, 3, 3, 7, 5, 0, '2026-05-30 19:53:13', '2026-05-30 19:53:23'),
(46, 1, 3, 3, 4, 3, 4, '2026-05-30 19:53:27', '2026-05-30 19:53:34'),
(47, 1, 3, 16, 14, 8, 14, '2026-11-04 16:15:04', '2026-11-04 16:15:20'),
(48, 1, 3, 16, 14, 4, 0, '2026-11-04 16:15:29', '2026-11-04 16:15:43'),
(49, 1, 3, 16, 5, 4, 0, '2026-11-04 16:15:55', '2026-11-04 16:16:14'),
(50, 1, 2, 15, 1, 5, 0, '2026-11-05 16:06:32', '2026-11-05 16:08:53');

-- --------------------------------------------------------

--
-- Table structure for table `galaxyfaction`
--

CREATE TABLE `galaxyfaction` (
  `galaxyfaction_ID` int(11) NOT NULL,
  `Parent_ID` int(11) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `tierRank` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
(47, 42, b'1', 'The Divine Code', 'TDC', 1, 'AA'),
(48, 30, b'1', 'BSA Arena', 'BSA', 1, 'C');

-- --------------------------------------------------------

--
-- Table structure for table `galaxyjob`
--

CREATE TABLE `galaxyjob` (
  `galaxyJob_ID` int(11) NOT NULL,
  `galaxyworld_ID` int(11) NOT NULL DEFAULT 0,
  `Parent_ID` int(11) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `descr` text NOT NULL,
  `bonus` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxyjob`
--

INSERT INTO `galaxyjob` (`galaxyJob_ID`, `galaxyworld_ID`, `Parent_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `descr`, `bonus`) VALUES
(1, 0, 0, b'1', 'VoidSalvage', 'VS', 1, 'Salvage parts of destroyed Starships floating in the void or explore wrecks to bring back precious cargo', 'OuterRim Intel +10%'),
(2, 0, 1, b'1', 'TombWorld Salvage', 'TWS', 2, 'Technomancers are looking to train new recruits for a dangerous expedition on a remote frozen TombWorld planet.', ''),
(3, 0, 1, b'1', 'TombWorld Dig', 'TWD', 1, 'Digging contracts on the frozen TombWorld Aurelia', ''),
(4, 1, 1, b'1', 'Golra Mining', 'GBC', 1, 'MinePeon is opening new mining contracts in their Golra harvesting zone and is looking for drone operators.', ''),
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
  `galaxyJobSupport_ID` int(11) NOT NULL,
  `galaxyJob_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `tokenNb` int(11) NOT NULL,
  `supportNb` int(11) NOT NULL,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxyjobsupport`
--

INSERT INTO `galaxyjobsupport` (`galaxyJobSupport_ID`, `galaxyJob_ID`, `spiritmanager_ID`, `tokenNb`, `supportNb`, `DateAdded`, `DateEdit`) VALUES
(1, 12, 7, 1, 1, '2025-01-02 15:05:54', '2025-01-02 15:05:54'),
(2, 1, 7, 3, 3, '2025-01-02 15:05:54', '2025-02-08 14:29:05'),
(3, 3, 7, 2, 2, '2025-01-02 15:05:54', '2025-01-02 15:05:54'),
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
  `galaxyloot_ID` int(11) NOT NULL,
  `galaxylootcat_ID` int(11) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
  `galaxytokentype_ID` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxylootbox`
--

INSERT INTO `galaxylootbox` (`galaxylootbox_ID`, `galaxylootboxCat_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `nbHour`, `lootAmount`, `minCredit`, `maxCredit`, `galaxytokentype_ID`) VALUES
(1, 1, b'1', 'T1 Card Shard Box', 'T1-CSBX', 1, 24, 2, 0, 0, 0),
(2, 1, b'1', 'T2 Card Shard Box', '', 2, 24, 2, 0, 0, 0),
(3, 2, b'1', 'Token Box', '', 1, 6, 3, 0, 0, 0),
(4, 3, b'1', 'Credit Box', '', 1, 24, 0, 50, 100, 0),
(5, 4, b'1', 'Card Summon Token', '', 1, 24, 1, 0, 0, 5),
(6, 4, b'0', 'Survey Tokens (+3)', '', 1, 6, 3, 0, 0, 3),
(7, 4, b'1', 'Arena Tokens (+3)', '', 1, 12, 3, 0, 0, 2),
(8, 4, b'0', 'BattleSpirit Tokens (+5)', '', 1, 5, 5, 0, 0, 6);

-- --------------------------------------------------------

--
-- Table structure for table `galaxylore`
--

CREATE TABLE `galaxylore` (
  `galaxylore_ID` int(11) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `galaxylorecat_ID` int(11) NOT NULL,
  `Tier` int(11) NOT NULL DEFAULT 0,
  `Title` varchar(255) NOT NULL,
  `Descr` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxylore`
--

INSERT INTO `galaxylore` (`galaxylore_ID`, `Active`, `galaxylorecat_ID`, `Tier`, `Title`, `Descr`) VALUES
(1, b'1', 3, 1, 'Epheria Station', 'An old deep space mining outpost on the very edge of the galaxy, Epheria Station has recently become the largest trading center in the Zephir system. Thanks to a new influx of space miners seeking newly discovered rich minerals and the new management under the NovaKor megacorp.'),
(2, b'1', 3, 1, 'Battle Station Alpha', 'The first nomad space station to openly operate a death battle arena on the very edge of the outer rim, just beyond reach of galactic law.'),
(3, b'1', 3, 1, '(O)mega Station', 'The furthest station still under the protection of galactic law on the edge of the 3rd Quadrant\'s Outer Rim. It is the last stop for all authorized space travel in the system.'),
(4, b'1', 3, 1, 'Planet Thazuruta', 'A small mining colony on a dust world planet in the third quadrant\'s exo-space.'),
(5, b'1', 2, 1, 'Zeros', 'A young but very skilled female bounty hunter with long blond hair wearing a dark blue CyberSuit.'),
(6, b'1', 2, 1, 'Malikwa', 'A Tier 1 recruiter for the Saviours PMC on Battle Station A. Also a firm believer in his mission, he will tell the tale of the Mythical Savior to anyone who’ll listen.'),
(7, b'1', 2, 2, 'Malikwa\'s location', 'He usually hangs out in the plaza or in Waja’s Den, a bar used as a meeting place for the local Saviors.'),
(8, b'1', 2, 1, 'Farwa', 'A new PeaceKeeper recruit working bounties for the local voiders on the side, she is trying to recruit a team on the behalf of a renowned bounty hunter currently hiding on a distant DustWorld.'),
(9, b'1', 2, 1, 'Sheila', 'A missionary for the ShieldBearers, she finds herself far from home in the reaches of dark space, always looking to expand her energy shields arsenal and send home useful tech to help in the war effort.'),
(10, b'1', 1, 1, 'Rogue Planet', 'A mysterious Rogue Planet containing new Top Tier rare metal is rumored to have been discovered far north of (O)mega Station in a dark void outside the Galaxy. '),
(11, b'1', 1, 1, 'Derelict Ship', 'Scanvenger activity detected around an old derelict ship around 30 space NW of the Battle Station'),
(12, b'1', 1, 1, 'Tier 3 Asteroid', 'Large Tier 3 Asteroid spotted around 25 space NW heading towards the Battle Station'),
(13, b'1', 1, 1, 'The Clown', 'Rumors that a bounty hunter named Akmi is performing clown shows under a bridge in the lower levels of the Battle Station are spreading fast from multiple sources.');

-- --------------------------------------------------------

--
-- Table structure for table `galaxylorecat`
--

CREATE TABLE `galaxylorecat` (
  `galaxylorecat_ID` int(11) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxylorecat`
--

INSERT INTO `galaxylorecat` (`galaxylorecat_ID`, `Active`, `Title`) VALUES
(1, b'1', 'Intel'),
(2, b'1', 'Characters'),
(3, b'1', 'Locations'),
(4, b'1', 'Books'),
(5, b'1', 'Factions');

-- --------------------------------------------------------

--
-- Table structure for table `galaxymap`
--

CREATE TABLE `galaxymap` (
  `galaxymap_ID` int(11) NOT NULL,
  `galaxyworld_ID` int(11) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `PosX` int(11) NOT NULL,
  `PosY` int(11) NOT NULL,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `galaxyStruct_ID` int(11) NOT NULL,
  `galaxyLoot_ID` int(11) NOT NULL,
  `SpiritManager_ID` int(11) NOT NULL,
  `blockMaterial_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxymap`
--

INSERT INTO `galaxymap` (`galaxymap_ID`, `galaxyworld_ID`, `Active`, `PosX`, `PosY`, `tierLevel`, `galaxyStruct_ID`, `galaxyLoot_ID`, `SpiritManager_ID`, `blockMaterial_ID`) VALUES
(1, 0, b'1', 0, 0, 1, 1, 0, 0, 0),
(2, 0, b'1', 1, 0, 1, 0, 1, 9, 0),
(3, 0, b'1', 0, 1, 1, 0, 0, 7, 0),
(4, 0, b'1', -1, 0, 1, 0, 0, 8, 0),
(5, 0, b'1', 0, -1, 1, 2, 0, 0, 0),
(6, 0, b'1', 0, 2, 1, 0, 0, 1, 0),
(7, 0, b'1', 1, 1, 1, 0, 0, 3, 0),
(8, 0, b'1', -1, 1, 1, 0, 0, 4, 0),
(9, 0, b'1', 2, 0, 1, 0, 0, 3, 0),
(10, 0, b'1', -1, 2, 1, 0, 0, 4, 0),
(11, 0, b'1', 2, 1, 1, 0, 0, 3, 0),
(12, 0, b'1', -2, 0, 1, 0, 1, 2, 0),
(13, 0, b'1', 3, 0, 1, 0, 0, 3, 0),
(14, 0, b'1', 0, 3, 1, 0, 0, 1, 0),
(15, 0, b'1', -3, 0, 1, 0, 0, 2, 0),
(16, 0, b'1', -2, 2, 1, 0, 0, 4, 0),
(17, 0, b'1', -3, 2, 1, 0, 1, 4, 0),
(18, 0, b'1', -3, -1, 1, 0, 0, 2, 0),
(19, 0, b'1', -1, 3, 1, 0, 0, 1, 0),
(20, 1, b'1', 0, 0, 1, 0, 0, 0, 3),
(21, 1, b'1', 1, 0, 1, 0, 0, 0, 1),
(22, 1, b'1', 0, 1, 1, 0, 0, 0, 1),
(23, 1, b'1', -1, 0, 1, 0, 0, 0, 1),
(24, 1, b'1', 0, -1, 1, 0, 0, 0, 4),
(25, 1, b'1', -1, 1, 1, 0, 0, 0, 1),
(26, 1, b'1', 1, 1, 1, 0, 0, 0, 1),
(27, 1, b'1', -1, -1, 1, 0, 0, 0, 1),
(28, 1, b'1', 1, -1, 1, 0, 0, 0, 1),
(29, 1, b'1', 2, 0, 1, 0, 0, 0, 1),
(30, 1, b'1', 2, -1, 1, 0, 0, 0, 1),
(31, 1, b'1', 2, -2, 1, 0, 0, 0, 1),
(32, 1, b'1', 1, -2, 1, 0, 0, 0, 1),
(33, 1, b'1', 0, -2, 1, 0, 0, 0, 1),
(34, 1, b'1', -1, -2, 1, 0, 0, 0, 1),
(35, 1, b'1', -2, -2, 1, 0, 0, 0, 1),
(36, 1, b'1', -2, -1, 1, 0, 0, 0, 1),
(37, 1, b'1', -2, 0, 1, 0, 0, 0, 1),
(38, 1, b'1', -2, 1, 1, 0, 0, 0, 1),
(39, 1, b'1', -2, 2, 1, 0, 0, 0, 1),
(40, 1, b'1', -1, 2, 1, 0, 0, 0, 1),
(41, 1, b'1', 0, 2, 1, 0, 0, 0, 1),
(42, 1, b'1', 1, 2, 1, 0, 0, 0, 1),
(43, 1, b'1', 2, 2, 1, 0, 0, 0, 1),
(44, 1, b'1', 2, 1, 1, 0, 0, 0, 1);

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxynews`
--

INSERT INTO `galaxynews` (`galaxynews_ID`, `galaxynewsCat_ID`, `active`, `Title`, `Descr`, `DateCreated`, `DatePublished`) VALUES
(1, 1, 1, 'Update Ver. 0.1.1', '<h3>New Stuff</h3> <ul>   <li>Story - Activities     <ul>       <li>Survey Quests and other survey mini games have been regrouped in Activities in the Story section.</li>       <li>New Activities: Clan Feud, Bibbage</li>     </ul>   </li>   <li>New Section: Guild     <ul>       <li>A new Guild section is now in early access for selected players.</li>       <li>Guild Members: A list of all guild members with progress stats, guild role and last active date.</li>       <li>Guild Raid: Fight against bosses along with your guildmates, send a bomb with a cooldown, attack the boss with your units (coming soon).</li>       <li>Guild Stats: Track your guild\'s most popular survey categories and choices with a top players leaderboard for each choice.</li>     </ul>   </li> </ul>', '2026-04-30 19:13:05', '2026-04-30 19:13:05'),
(2, 1, 1, 'Update Ver. 0.1.2', '<ul>\r\n      <li>UI Update: Alert message for all loot boxes</li>\r\n      <li>Rankings: Added a token counter on the page.<br>Added detail window for Tier 2 choices (images coming soon)<br>Added the Tier 3 upgrade<br>Upgrading a choice now gives Ranking skill XP</li>\r\n      <li>Home: Added a list of player skills with Exp points</li>\r\n    </ul>', '2026-11-04 23:13:56', '2026-11-04 23:13:56');

-- --------------------------------------------------------

--
-- Table structure for table `galaxynpc`
--

CREATE TABLE `galaxynpc` (
  `galaxynpc_ID` int(11) NOT NULL,
  `galaxynpcCat_ID` int(11) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `npcName` varchar(255) NOT NULL,
  `className` varchar(255) NOT NULL,
  `typeName` varchar(255) NOT NULL,
  `typeSymbol` text NOT NULL,
  `Cost` int(11) NOT NULL,
  `Dmg` int(11) NOT NULL DEFAULT 1,
  `Stamina` int(11) NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
  `galaxyOrigin_ID` int(11) NOT NULL,
  `Parent_ID` int(11) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `descr` text NOT NULL,
  `bonus` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
  `galaxyraid_ID` int(11) NOT NULL,
  `galaxyraidCat_ID` int(11) NOT NULL DEFAULT 0,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `maxHP` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxyraid`
--

INSERT INTO `galaxyraid` (`galaxyraid_ID`, `galaxyraidCat_ID`, `Active`, `Name`, `Abrv`, `tierLevel`, `maxHP`) VALUES
(1, 0, b'1', 'Rogue Crusher', '', 1, 100);

-- --------------------------------------------------------

--
-- Table structure for table `galaxyskill`
--

CREATE TABLE `galaxyskill` (
  `galaxyskill_ID` int(11) NOT NULL,
  `galaxyskillParent_ID` int(11) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Abrv` varchar(255) NOT NULL,
  `tierLevel` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
(14, 3, b'1', 'Ranking', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `galaxystory`
--

CREATE TABLE `galaxystory` (
  `galaxystory_ID` int(11) NOT NULL,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `galaxystoryCat_ID` int(11) NOT NULL DEFAULT 0,
  `Tier` int(11) NOT NULL DEFAULT 0,
  `Title` varchar(255) NOT NULL,
  `Descr` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxystory`
--

INSERT INTO `galaxystory` (`galaxystory_ID`, `Active`, `galaxystoryCat_ID`, `Tier`, `Title`, `Descr`) VALUES
(14, b'1', 1, 0, 'Intro Galaxy', 'In the 54th millennium, at the center of the massive  Burarria galaxy, the union of worlds known as The Galactic Order has been prospering in the longest era of peace in history for more than 3000 years.\n\n'),
(15, b'1', 1, 0, 'Intro Galaxy 2', 'On the very edge of the galaxy, where the Order’s influence still can’t reach, near an old mining station, a new powerful rare mineral and something far more valuable has been discovered in the 3rd Quadrant’s Exo-Space. This discovery could change the balance of power for many factions in the surrounding sectors.'),
(16, b'1', 1, 0, 'Intro Galaxy 3', 'You find yourself on the independant Battle Station Alpha on the border of the galaxy for the first time. After waiting in line for a while it is now your turn to register. What is your background?'),
(17, b'1', 1, 1, 'Intro Galaxy End', 'You boarded the Battle Station Alpha on the border of the galaxy for the first time and registered at the entrance.');

-- --------------------------------------------------------

--
-- Table structure for table `galaxystorycat`
--

CREATE TABLE `galaxystorycat` (
  `galaxystoryCat_ID` int(11) NOT NULL,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `Title` varchar(255) NOT NULL,
  `Descr` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxystorycat`
--

INSERT INTO `galaxystorycat` (`galaxystoryCat_ID`, `active`, `Title`, `Descr`) VALUES
(1, b'1', 'Prologue', '');

-- --------------------------------------------------------

--
-- Table structure for table `galaxystruct`
--

CREATE TABLE `galaxystruct` (
  `galaxystruct_ID` int(11) NOT NULL,
  `galaxystructType_ID` int(11) NOT NULL DEFAULT 1,
  `galaxySector_ID` int(11) NOT NULL DEFAULT 1,
  `Active` int(11) NOT NULL DEFAULT 1,
  `structName` varchar(255) NOT NULL,
  `structAbrv` varchar(10) NOT NULL,
  `PosX` int(11) NOT NULL,
  `PosY` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxystruct`
--

INSERT INTO `galaxystruct` (`galaxystruct_ID`, `galaxystructType_ID`, `galaxySector_ID`, `Active`, `structName`, `structAbrv`, `PosX`, `PosY`) VALUES
(1, 1, 1, 1, 'Battle Station', 'BS', 0, 0),
(2, 1, 1, 1, '(O)mega Station', 'M', 0, 0),
(3, 1, 1, 1, 'Epheria Station', 'E', 0, 0),
(4, 1, 2, 1, 'Old Junkyard', 'JY', -5, -4);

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
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `alertMsg` int(11) NOT NULL DEFAULT 0,
  `DateAdded` datetime NOT NULL DEFAULT current_timestamp(),
  `DateEdit` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galaxysurveysupport`
--

INSERT INTO `galaxysurveysupport` (`galaxySurveySupport_ID`, `surveyanswer_ID`, `surveychoice_ID`, `spiritmanager_ID`, `tokenNb`, `supportNb`, `influenceNb`, `tierLevel`, `alertMsg`, `DateAdded`, `DateEdit`) VALUES
(1, 89, 0, 7, 2, 2, 0, 1, 0, '2025-11-27 16:32:54', '2025-11-27 17:30:24'),
(2, 88, 0, 7, 1, 1, 0, 1, 0, '2025-11-27 16:56:09', '2025-11-27 16:56:09'),
(4, 12, 0, 7, 1, 1, 0, 1, 0, '2025-12-02 19:10:33', '2025-12-02 19:10:33'),
(5, 90, 0, 7, 1, 1, 0, 1, 0, '2025-12-03 21:57:13', '2025-12-03 21:57:13'),
(6, 111, 0, 2, 2, 2, 0, 1, 0, '2025-12-04 12:26:41', '2026-03-12 09:50:53'),
(7, 108, 0, 2, 1, 1, 0, 1, 0, '2025-12-04 12:26:43', '2025-12-04 12:26:43'),
(8, 110, 0, 2, 2, 2, 0, 1, 0, '2025-12-04 12:26:46', '2025-12-22 12:14:02'),
(9, 43, 0, 2, 1, 1, 0, 1, 0, '2025-12-04 12:26:48', '2025-12-04 12:26:48'),
(10, 54, 0, 7, 1, 1, 0, 1, 0, '2025-12-13 19:14:55', '2025-12-13 19:14:55'),
(11, 0, 42, 7, 5, 5, 0, 2, 0, '2025-12-16 19:50:30', '2026-04-28 18:34:26'),
(12, 0, 36, 7, 3, 3, 0, 2, 0, '2025-12-16 20:48:06', '2026-03-18 18:16:43'),
(13, 0, 1, 7, 3, 3, 0, 1, 0, '2025-12-19 17:23:30', '2025-12-19 19:15:30'),
(14, 0, 23, 7, 2, 2, 0, 1, 0, '2025-12-19 19:14:27', '2025-12-19 19:14:40'),
(15, 0, 43, 7, 1, 1, 0, 1, 0, '2025-12-19 19:16:49', '2025-12-19 19:16:49'),
(16, 0, 44, 7, 1, 1, 0, 1, 0, '2025-12-19 19:17:02', '2025-12-19 19:17:02'),
(17, 0, 45, 7, 1, 1, 0, 1, 0, '2025-12-19 19:17:16', '2025-12-19 19:17:16'),
(18, 0, 37, 7, 1, 1, 0, 1, 0, '2025-12-19 19:17:41', '2025-12-19 19:17:41'),
(19, 0, 46, 7, 1, 1, 0, 1, 0, '2025-12-19 19:18:06', '2025-12-19 19:18:06'),
(20, 0, 47, 7, 1, 1, 0, 1, 0, '2025-12-19 19:18:16', '2025-12-19 19:18:16'),
(21, 0, 23, 3, 1, 1, 0, 1, 0, '2025-12-19 19:21:33', '2025-12-19 19:21:33'),
(22, 0, 47, 4, 2, 2, 0, 1, 0, '2025-12-21 14:34:54', '2026-03-07 16:56:05'),
(23, 0, 45, 10, 1, 1, 0, 1, 0, '2025-12-21 14:39:07', '2025-12-21 14:39:07'),
(24, 0, 46, 9, 2, 2, 0, 1, 0, '2025-12-29 19:49:50', '2026-01-27 18:47:32'),
(25, 0, 27, 9, 1, 1, 0, 1, 0, '2025-12-29 19:50:06', '2025-12-29 19:50:06'),
(26, 0, 2, 7, 1, 1, 0, 1, 0, '2026-01-12 16:06:35', '2026-01-12 16:06:35'),
(27, 0, 48, 7, 3, 3, 0, 2, 0, '2026-01-12 17:39:29', '2026-03-18 18:44:16'),
(28, 0, 58, 7, 1, 1, 0, 1, 0, '2026-01-24 15:49:27', '2026-01-24 15:49:27'),
(29, 0, 61, 7, 5, 5, 0, 2, 0, '2026-01-27 18:21:48', '2026-10-02 17:25:59'),
(30, 0, 61, 2, 7, 7, 0, 1, 0, '2026-01-27 18:36:50', '2026-02-21 21:12:41'),
(31, 0, 65, 3, 2, 2, 0, 1, 0, '2026-01-27 18:38:29', '2026-01-27 18:38:36'),
(32, 0, 62, 4, 4, 4, 0, 1, 0, '2026-01-27 18:41:04', '2026-03-26 17:41:23'),
(33, 0, 63, 14, 3, 3, 0, 2, 0, '2026-01-27 18:43:41', '2026-11-07 15:50:36'),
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
(49, 0, 20, 10, 2, 2, 0, 1, 0, '2026-01-31 20:55:34', '2026-04-14 20:40:16'),
(50, 0, 50, 7, 2, 2, 0, 1, 0, '2026-02-05 18:28:55', '2026-02-22 20:54:41'),
(51, 0, 67, 7, 3, 3, 0, 2, 0, '2026-02-05 20:33:54', '2026-11-04 18:07:30'),
(52, 0, 6, 7, 1, 1, 0, 1, 0, '2026-02-05 22:20:10', '2026-02-05 22:20:10'),
(53, 0, 81, 7, 4, 4, 0, 2, 0, '2026-02-05 22:51:14', '2026-03-18 18:18:20'),
(54, 0, 82, 7, 1, 1, 0, 1, 0, '2026-02-05 22:51:19', '2026-02-05 22:51:19'),
(55, 0, 83, 7, 3, 3, 0, 1, 0, '2026-02-05 22:51:22', '2026-03-24 15:02:25'),
(56, 0, 95, 7, 1, 1, 0, 1, 0, '2026-02-05 23:12:08', '2026-02-05 23:12:08'),
(57, 0, 90, 7, 1, 1, 0, 1, 0, '2026-02-05 23:12:38', '2026-02-05 23:12:38'),
(58, 0, 85, 7, 3, 3, 0, 2, 0, '2026-02-05 23:12:42', '2026-03-24 15:11:51'),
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
(80, 0, 104, 7, 1, 1, 0, 1, 0, '2026-02-22 21:05:15', '2026-02-22 21:05:15'),
(81, 0, 123, 7, 1, 1, 0, 1, 0, '2026-03-07 15:23:00', '2026-03-07 15:23:00'),
(82, 0, 36, 2, 1, 1, 0, 1, 0, '2026-03-07 16:22:13', '2026-03-07 16:22:13'),
(83, 0, 1, 2, 1, 1, 0, 1, 0, '2026-03-07 16:22:57', '2026-03-07 16:22:57'),
(84, 0, 122, 2, 1, 1, 0, 1, 0, '2026-03-07 16:23:34', '2026-03-07 16:23:34'),
(85, 0, 112, 3, 1, 1, 0, 1, 0, '2026-03-07 16:39:23', '2026-03-07 16:39:23'),
(86, 0, 121, 3, 1, 1, 0, 1, 0, '2026-03-07 16:41:57', '2026-03-07 16:41:57'),
(87, 0, 36, 3, 1, 1, 0, 1, 0, '2026-03-07 16:43:35', '2026-03-07 16:43:35'),
(88, 0, 94, 4, 1, 1, 0, 1, 0, '2026-03-07 16:53:29', '2026-03-07 16:53:29'),
(89, 0, 11, 7, 1, 1, 0, 1, 0, '2026-03-07 19:05:38', '2026-03-07 19:05:38'),
(90, 0, 13, 7, 1, 1, 0, 1, 0, '2026-03-07 19:07:29', '2026-03-07 19:07:29'),
(91, 0, 17, 7, 1, 1, 0, 1, 0, '2026-03-07 19:07:53', '2026-03-07 19:07:53'),
(92, 0, 88, 7, 1, 1, 0, 1, 0, '2026-03-07 19:10:11', '2026-03-07 19:10:11'),
(93, 0, 86, 7, 1, 1, 0, 1, 0, '2026-03-07 19:24:33', '2026-03-07 19:24:33'),
(94, 0, 63, 7, 1, 1, 0, 1, 0, '2026-03-07 20:12:00', '2026-03-07 20:12:00'),
(95, 0, 40, 7, 1, 1, 0, 1, 0, '2026-03-09 21:08:25', '2026-03-09 21:08:25'),
(96, 0, 16, 7, 1, 1, 0, 1, 0, '2026-03-10 01:13:30', '2026-03-10 01:13:30'),
(97, 0, 129, 7, 2, 2, 0, 1, 0, '2026-03-12 00:26:46', '2026-07-30 12:11:44'),
(98, 0, 130, 7, 1, 1, 0, 1, 0, '2026-03-12 00:26:58', '2026-03-12 00:26:58'),
(99, 0, 131, 7, 1, 1, 0, 1, 0, '2026-03-12 00:27:03', '2026-03-12 00:27:03'),
(100, 56, 0, 2, 1, 1, 0, 1, 0, '2026-03-12 09:50:56', '2026-03-12 09:50:56'),
(101, 36, 0, 2, 1, 1, 0, 1, 0, '2026-03-12 09:50:59', '2026-03-12 09:50:59'),
(102, 87, 0, 7, 1, 1, 0, 1, 0, '2026-03-12 16:39:14', '2026-03-12 16:39:14'),
(103, 0, 155, 7, 1, 1, 0, 1, 0, '2026-03-14 23:47:48', '2026-03-14 23:47:48'),
(104, 0, 156, 7, 1, 1, 0, 1, 0, '2026-03-15 21:20:32', '2026-03-15 21:20:32'),
(105, 0, 157, 7, 1, 1, 0, 1, 0, '2026-03-16 12:45:24', '2026-03-16 12:45:24'),
(106, 0, 105, 15, 1, 1, 0, 1, 0, '2026-03-16 13:30:08', '2026-03-16 13:30:08'),
(107, 0, 42, 15, 1, 1, 0, 1, 0, '2026-03-16 13:30:26', '2026-03-16 13:30:26'),
(108, 0, 158, 7, 1, 1, 0, 1, 0, '2026-03-19 18:44:48', '2026-03-19 18:44:48'),
(109, 0, 159, 7, 1, 1, 0, 1, 0, '2026-03-19 18:44:53', '2026-03-19 18:44:53'),
(110, 0, 114, 9, 2, 2, 0, 1, 0, '2026-03-22 21:51:18', '2026-03-22 21:51:38'),
(111, 0, 17, 9, 2, 2, 0, 1, 0, '2026-03-22 21:52:04', '2026-03-22 21:52:23'),
(112, 0, 112, 7, 1, 1, 0, 1, 0, '2026-03-24 11:58:31', '2026-03-24 11:58:31'),
(113, 0, 116, 7, 1, 1, 0, 1, 0, '2026-03-24 15:01:12', '2026-03-24 15:01:12'),
(114, 0, 126, 4, 1, 1, 0, 1, 0, '2026-03-26 17:40:57', '2026-03-26 17:40:57'),
(115, 0, 125, 4, 1, 1, 0, 1, 0, '2026-03-26 17:41:06', '2026-03-26 17:41:06'),
(116, 0, 148, 3, 1, 1, 0, 1, 0, '2026-03-28 15:36:21', '2026-03-28 15:36:21'),
(117, 0, 149, 3, 1, 1, 0, 1, 0, '2026-03-28 15:36:24', '2026-03-28 15:36:24'),
(118, 0, 150, 3, 1, 1, 0, 1, 0, '2026-03-28 15:36:27', '2026-03-28 15:36:27'),
(119, 0, 151, 3, 1, 1, 0, 1, 0, '2026-03-28 15:36:32', '2026-03-28 15:36:32'),
(120, 0, 152, 3, 1, 1, 0, 1, 0, '2026-03-28 15:36:45', '2026-03-28 15:36:45'),
(121, 0, 153, 3, 1, 1, 0, 1, 0, '2026-03-28 15:36:48', '2026-03-28 15:36:48'),
(122, 0, 154, 3, 1, 1, 0, 1, 0, '2026-03-28 15:36:50', '2026-03-28 15:36:50'),
(123, 0, 13, 3, 1, 1, 0, 1, 0, '2026-03-28 15:37:01', '2026-03-28 15:37:01'),
(124, 0, 15, 3, 1, 1, 0, 1, 0, '2026-03-28 15:37:08', '2026-03-28 15:37:08'),
(125, 0, 148, 7, 1, 1, 0, 1, 0, '2026-03-28 15:46:40', '2026-03-28 15:46:40'),
(126, 0, 25, 7, 1, 1, 0, 1, 0, '2026-03-28 15:47:43', '2026-03-28 15:47:43'),
(127, 0, 24, 7, 1, 1, 0, 1, 0, '2026-03-28 15:47:54', '2026-03-28 15:47:54'),
(128, 0, 141, 7, 1, 1, 0, 1, 0, '2026-04-12 17:56:08', '2026-04-12 17:56:08'),
(129, 0, 89, 10, 1, 1, 0, 1, 0, '2026-04-14 20:39:39', '2026-04-14 20:39:39'),
(130, 0, 131, 10, 1, 1, 0, 1, 0, '2026-04-14 20:40:11', '2026-04-14 20:40:11'),
(131, 0, 142, 7, 1, 1, 0, 1, 0, '2026-04-30 21:15:36', '2026-04-30 21:15:36'),
(132, 0, 160, 7, 1, 1, 0, 1, 0, '2026-05-13 18:31:27', '2026-05-13 18:31:27'),
(133, 0, 157, 2, 1, 1, 0, 1, 0, '2026-05-14 16:41:14', '2026-05-14 16:41:14'),
(134, 0, 161, 7, 1, 1, 0, 1, 0, '2026-05-29 19:08:57', '2026-05-29 19:08:57'),
(135, 0, 163, 7, 1, 1, 0, 1, 0, '2026-06-14 15:19:03', '2026-06-14 15:19:03'),
(136, 0, 62, 14, 1, 1, 0, 1, 0, '2026-06-16 13:35:25', '2026-06-16 13:35:25'),
(137, 0, 51, 7, 2, 2, 0, 1, 0, '2026-07-30 11:51:24', '2026-07-30 11:51:51'),
(138, 0, 166, 7, 1, 1, 0, 1, 0, '2026-07-30 12:11:23', '2026-07-30 12:11:23'),
(139, 0, 59, 7, 1, 1, 0, 1, 0, '2026-07-30 12:41:31', '2026-07-30 12:41:31'),
(140, 0, 145, 3, 2, 2, 0, 1, 0, '2026-09-09 18:49:22', '2026-09-09 18:50:37'),
(141, 0, 146, 3, 1, 1, 0, 1, 0, '2026-09-09 18:49:37', '2026-09-09 18:49:37'),
(142, 0, 141, 3, 1, 1, 0, 1, 0, '2026-09-09 18:49:39', '2026-09-09 18:49:39'),
(143, 0, 105, 3, 1, 1, 0, 1, 0, '2026-09-09 18:51:40', '2026-09-09 18:51:40'),
(144, 0, 107, 3, 1, 1, 0, 1, 0, '2026-09-09 18:51:54', '2026-09-09 18:51:54'),
(145, 0, 108, 3, 1, 1, 0, 1, 0, '2026-09-09 18:52:33', '2026-09-09 18:52:33'),
(146, 0, 111, 3, 1, 1, 0, 1, 0, '2026-09-09 18:52:37', '2026-09-09 18:52:37'),
(147, 0, 109, 7, 1, 1, 0, 1, 0, '2026-09-10 20:44:37', '2026-09-10 20:44:37'),
(148, 0, 61, 16, 1, 1, 0, 1, 0, '2026-11-04 16:14:38', '2026-11-04 16:14:38'),
(149, 0, 1, 16, 1, 1, 0, 1, 0, '2026-11-04 16:17:39', '2026-11-04 16:17:39'),
(150, 0, 42, 16, 1, 1, 0, 1, 0, '2026-11-04 16:19:52', '2026-11-04 16:19:52'),
(151, 0, 83, 16, 1, 1, 0, 1, 0, '2026-11-04 16:22:16', '2026-11-04 16:22:16'),
(152, 0, 156, 14, 1, 1, 0, 1, 0, '2026-11-07 15:48:42', '2026-11-07 15:48:42'),
(153, 0, 61, 14, 1, 1, 0, 1, 0, '2026-11-07 15:48:46', '2026-11-07 15:48:46'),
(154, 0, 168, 7, 1, 1, 0, 1, 0, '2026-11-24 22:37:22', '2026-11-24 22:37:22'),
(155, 0, 172, 14, 15, 15, 0, 3, 0, '2026-11-27 00:47:45', '2026-11-27 07:51:30'),
(156, 0, 168, 14, 1, 1, 0, 1, 0, '2026-11-27 00:49:21', '2026-11-27 00:49:21'),
(157, 0, 172, 7, 6, 6, 0, 1, 0, '2026-11-27 07:52:56', '2026-11-27 07:53:06'),
(158, 0, 186, 2, 3, 3, 0, 1, 0, '2026-11-30 18:57:20', '2026-11-30 18:57:34');

-- --------------------------------------------------------

--
-- Table structure for table `galaxytokentype`
--

CREATE TABLE `galaxytokentype` (
  `galaxytokentype_ID` int(11) NOT NULL,
  `active` bit(10) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(7, b'0000000001', 'C-Token');

-- --------------------------------------------------------

--
-- Table structure for table `ghero`
--

CREATE TABLE `ghero` (
  `ghero_ID` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `name` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `galaxycard_ID` int(11) NOT NULL DEFAULT 0,
  `galaxyfaction_ID` int(11) NOT NULL DEFAULT 0,
  `basePower` int(11) NOT NULL DEFAULT 150,
  `health` int(11) NOT NULL,
  `armor` int(11) NOT NULL,
  `damage` int(11) NOT NULL,
  `movement` int(11) NOT NULL DEFAULT 3,
  `m_hits` int(11) NOT NULL DEFAULT 3,
  `m_damagetype_ID` int(11) NOT NULL DEFAULT 0,
  `r_hits` int(11) NOT NULL DEFAULT 1,
  `r_damagetype_ID` int(11) NOT NULL DEFAULT 0,
  `note` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ghero`
--

INSERT INTO `ghero` (`ghero_ID`, `active`, `tierLevel`, `name`, `title`, `galaxycard_ID`, `galaxyfaction_ID`, `basePower`, `health`, `armor`, `damage`, `movement`, `m_hits`, `m_damagetype_ID`, `r_hits`, `r_damagetype_ID`, `note`) VALUES
(1, 1, 1, 'Asha', 'ArexClan First Lieutenant', 7, 36, 160, 171, 43, 43, 3, 2, 0, 3, 0, 'Morvenn Vahl'),
(2, 1, 1, 'Villon', 'Battle Medic', 16, 31, 100, 126, 29, 35, 3, 3, 0, 0, 0, 'Baldr'),
(3, 1, 1, 'Reyno', 'Void Crusader', 18, 31, 100, 133, 26, 21, 4, 3, 0, 0, 0, 'Hascule'),
(4, 1, 5, '', '', 0, 0, 150, 180, 45, 19, 3, 3, 0, 0, 0, 'Trajann'),
(5, 1, 5, '', '', 0, 0, 157, 171, 39, 27, 3, 6, 0, 3, 0, 'Helbrecht'),
(6, 1, 1, 'Cyklops', 'B-Sec Officer', 8, 0, 100, 60, 18, 55, 2, 1, 0, 1, 0, 'Certus'),
(7, 1, 1, 'Bayton', '', 14, 0, 120, 95, 24, 60, 3, 1, 0, 0, 0, 'Godswyl'),
(8, 1, 1, 'Megarms', '', 3, 0, 125, 120, 22, 18, 2, 3, 0, 3, 0, 'Burchard'),
(9, 1, 1, 'Neon', '', 2, 0, 115, 70, 18, 45, 3, 1, 0, 3, 0, 'Calandis'),
(10, 1, 1, 'Sera', '', 12, 0, 105, 55, 11, 15, 3, 2, 0, 2, 0, 'Xybia'),
(11, 1, 2, 'Leon', '', 4, 0, 130, 108, 30, 36, 3, 4, 0, 3, 0, 'Lucien'),
(12, 1, 1, 'Scrappy', '', 5, 0, 125, 96, 20, 36, 4, 2, 0, 0, 0, 'Exitor-Rho');

-- --------------------------------------------------------

--
-- Table structure for table `gherojctmanager`
--

CREATE TABLE `gherojctmanager` (
  `gherojctmanager_ID` int(11) NOT NULL,
  `ghero_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL DEFAULT 0,
  `exp` int(11) NOT NULL DEFAULT 0,
  `galaxycard_ID` int(11) NOT NULL DEFAULT 0,
  `heroLevel` int(11) NOT NULL DEFAULT 1,
  `starLevel` int(11) NOT NULL DEFAULT 1,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `basePower` int(11) NOT NULL DEFAULT 150,
  `health` int(11) NOT NULL,
  `armor` int(11) NOT NULL,
  `damage` int(11) NOT NULL,
  `alertMsg` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gherojctmanager`
--

INSERT INTO `gherojctmanager` (`gherojctmanager_ID`, `ghero_ID`, `spiritmanager_ID`, `exp`, `galaxycard_ID`, `heroLevel`, `starLevel`, `tierLevel`, `basePower`, `health`, `armor`, `damage`, `alertMsg`) VALUES
(1, 10, 7, 10, 12, 1, 1, 1, 105, 55, 11, 15, 0),
(4, 9, 7, 15, 2, 1, 1, 1, 115, 70, 18, 45, 0),
(5, 7, 7, 0, 14, 1, 1, 1, 120, 95, 24, 60, 0),
(8, 7, 7, 0, 14, 1, 1, 1, 120, 95, 24, 60, 0),
(9, 8, 7, 0, 3, 1, 1, 1, 125, 120, 22, 18, 0),
(10, 6, 7, 0, 8, 1, 1, 1, 100, 60, 18, 55, 0);

-- --------------------------------------------------------

--
-- Table structure for table `glootboxjctmanager`
--

CREATE TABLE `glootboxjctmanager` (
  `gLootboxJctManager_ID` int(11) NOT NULL,
  `galaxylootbox_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `Qty` int(11) NOT NULL,
  `totalClaim` int(11) NOT NULL,
  `totalOpen` int(11) NOT NULL,
  `DateLastClaim` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateNextClaim` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateLastOpen` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `glootboxjctmanager`
--

INSERT INTO `glootboxjctmanager` (`gLootboxJctManager_ID`, `galaxylootbox_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`, `totalOpen`, `DateLastClaim`, `DateNextClaim`, `DateLastOpen`) VALUES
(1, 1, 7, 10, 63, 9, '2026-12-17 04:32:24', '2026-12-18 04:32:24', '2026-11-04 21:59:05'),
(5, 2, 7, 2, 48, 3, '2026-11-04 22:14:22', '2026-11-06 22:14:22', '2026-11-04 22:14:29'),
(6, 1, 4, 0, 9, 1, '2026-03-26 21:35:06', '2026-03-27 21:35:06', '2026-03-26 21:35:26'),
(7, 2, 4, 0, 9, 1, '2026-03-26 21:35:07', '2026-03-28 21:35:07', '2026-03-26 21:35:30'),
(8, 1, 9, 0, 5, 1, '2026-03-22 23:16:55', '2026-03-23 23:16:55', '2026-03-23 01:56:26'),
(9, 2, 9, 0, 5, 1, '2026-03-22 23:16:56', '2026-03-24 23:16:56', '2026-03-23 01:56:45'),
(10, 1, 5, 0, 3, 1, '2025-12-03 00:14:50', '2025-12-04 00:14:50', '2025-12-03 00:15:01'),
(11, 2, 5, 0, 1, 1, '2025-08-01 18:54:54', '2025-08-03 18:54:54', '2025-08-01 19:05:55'),
(12, 1, 2, 0, 14, 1, '2026-10-01 16:17:25', '2026-10-02 16:17:25', '2026-10-01 16:17:39'),
(13, 2, 2, 0, 12, 1, '2026-10-01 16:17:27', '2026-10-03 16:17:27', '2026-10-01 16:20:25'),
(14, 1, 3, 0, 10, 1, '2026-05-30 23:50:21', '2026-05-31 23:50:21', '2026-05-30 23:50:25'),
(15, 2, 3, 0, 9, 1, '2026-05-30 23:50:30', '2026-06-01 23:50:30', '2026-05-30 23:50:34'),
(16, 1, 1, 2, 4, 1, '2026-02-19 19:26:48', '2026-02-20 19:26:48', '2025-12-03 00:12:11'),
(17, 2, 1, 2, 3, 3, '2026-02-19 19:26:49', '2026-02-21 19:26:49', '2026-02-19 19:27:13'),
(19, 3, 7, 34, 34, 0, '2026-12-04 01:41:35', '2026-12-04 07:41:35', NULL),
(20, 1, 12, 1, 2, 1, '2026-01-27 23:45:26', '2026-01-28 23:45:26', '2025-11-22 21:39:59'),
(21, 2, 12, 1, 2, 1, '2026-01-27 23:45:27', '2026-01-29 23:45:27', '2025-11-22 21:40:17'),
(22, 3, 12, 2, 2, 0, '2026-01-27 23:45:30', '2026-01-28 05:45:30', NULL),
(23, 3, 2, 12, 12, 0, '2026-10-01 16:17:30', '2026-10-01 22:17:30', NULL),
(24, 4, 7, 10, 10, 0, '2026-09-26 18:33:30', '2026-09-27 18:33:30', NULL),
(25, 4, 2, 9, 9, 0, '2026-10-01 16:17:32', '2026-10-02 16:17:32', NULL),
(26, 3, 4, 7, 7, 0, '2026-03-26 21:35:15', '2026-03-27 03:35:15', NULL),
(27, 4, 4, 6, 6, 0, '2026-03-26 21:35:16', '2026-03-27 21:35:16', NULL),
(28, 3, 10, 4, 4, 0, '2026-03-26 21:34:44', '2026-03-27 03:34:44', NULL),
(29, 4, 10, 3, 3, 0, '2026-03-26 21:34:45', '2026-03-27 21:34:45', NULL),
(30, 1, 10, 1, 5, 1, '2026-04-15 00:38:35', '2026-04-16 00:38:35', '2026-03-26 21:34:38'),
(31, 2, 10, 0, 4, 1, '2026-03-26 21:34:40', '2026-03-28 21:34:40', '2026-03-26 21:34:42'),
(32, 3, 3, 8, 8, 0, '2026-09-09 22:41:40', '2026-09-10 04:41:40', NULL),
(33, 4, 3, 7, 7, 0, '2026-05-30 23:50:40', '2026-05-31 23:50:40', NULL),
(34, 3, 9, 3, 3, 0, '2026-03-22 23:16:57', '2026-03-23 05:16:57', NULL),
(35, 4, 9, 3, 3, 0, '2026-03-22 23:16:58', '2026-03-23 23:16:58', NULL),
(36, 4, 14, 8, 8, 0, '2026-11-05 18:44:25', '2026-11-06 18:44:25', NULL),
(37, 3, 14, 11, 11, 0, '2026-12-01 00:09:49', '2026-12-01 06:09:49', NULL),
(38, 1, 14, 0, 8, 1, '2026-11-04 21:08:27', '2026-11-05 21:08:27', '2026-11-05 18:44:16'),
(39, 2, 14, 0, 8, 1, '2026-11-04 21:08:28', '2026-11-06 21:08:28', '2026-11-05 18:44:19'),
(42, 3, 11, 2, 2, 0, '2026-07-30 15:38:56', '2026-07-30 21:38:56', NULL),
(43, 4, 12, 1, 1, 0, '2026-01-27 23:45:31', '2026-01-28 23:45:31', NULL),
(44, 3, 1, 2, 2, 0, '2026-02-19 19:26:50', '2026-02-20 01:26:50', NULL),
(45, 4, 1, 2, 2, 0, '2026-02-19 19:26:55', '2026-02-20 19:26:55', NULL),
(46, 5, 7, 12, 12, 0, '2026-09-08 20:24:38', '2026-09-09 20:24:38', NULL),
(47, 5, 2, 5, 5, 0, '2026-10-01 16:20:28', '2026-10-02 16:20:28', NULL),
(48, 5, 4, 2, 2, 0, '2026-03-26 21:35:34', '2026-03-27 21:35:34', NULL),
(49, 6, 7, 5, 5, 0, '2026-03-22 21:02:17', '2026-03-23 03:02:17', NULL),
(50, 8, 7, 1, 1, 0, '2026-02-12 19:57:16', '2026-02-13 00:57:16', NULL),
(51, 7, 7, 2, 2, 0, '2026-03-10 20:00:53', '2026-03-11 08:00:53', NULL),
(52, 5, 3, 6, 6, 0, '2026-09-09 22:41:47', '2026-09-10 22:41:47', NULL),
(53, 5, 1, 1, 1, 0, '2026-02-12 21:25:51', '2026-02-13 21:25:51', NULL),
(54, 6, 2, 2, 2, 0, '2026-03-12 13:50:29', '2026-03-12 19:50:29', NULL),
(55, 7, 2, 4, 4, 0, '2026-10-01 16:20:30', '2026-10-02 04:20:30', NULL),
(56, 8, 2, 2, 2, 0, '2026-03-12 13:50:30', '2026-03-12 18:50:30', NULL),
(57, 6, 3, 2, 2, 0, '2026-03-15 12:57:25', '2026-03-15 18:57:25', NULL),
(58, 7, 3, 3, 3, 0, '2026-05-30 23:50:59', '2026-05-31 11:50:59', NULL),
(59, 8, 3, 2, 2, 0, '2026-03-15 12:57:27', '2026-03-15 17:57:27', NULL),
(60, 8, 4, 2, 2, 0, '2026-03-26 21:35:41', '2026-03-27 02:35:41', NULL),
(61, 8, 15, 2, 2, 0, '2026-03-16 17:33:19', '2026-03-16 22:33:19', NULL),
(62, 7, 1, 1, 1, 0, '2026-03-10 22:08:43', '2026-03-11 10:08:43', NULL),
(63, 1, 15, 2, 4, 1, '2026-11-21 19:43:07', '2026-11-22 19:43:07', '2026-11-05 21:07:31'),
(64, 2, 15, 2, 3, 1, '2026-11-21 19:43:10', '2026-11-23 19:43:10', '2026-03-16 17:23:17'),
(65, 3, 15, 4, 4, 0, '2026-11-21 19:43:12', '2026-11-22 01:43:12', NULL),
(66, 4, 15, 4, 4, 0, '2026-11-21 19:43:15', '2026-11-22 19:43:15', NULL),
(67, 5, 15, 4, 4, 0, '2026-11-21 19:43:16', '2026-11-22 19:43:16', NULL),
(68, 7, 15, 4, 4, 0, '2026-11-21 19:43:18', '2026-11-22 07:43:18', NULL),
(69, 6, 15, 1, 1, 0, '2026-03-16 17:33:15', '2026-03-16 23:33:15', NULL),
(70, 7, 14, 4, 4, 0, '2026-11-05 18:44:28', '2026-11-06 06:44:28', NULL),
(71, 5, 14, 5, 5, 0, '2026-11-04 21:08:17', '2026-11-05 21:08:17', NULL),
(72, 5, 9, 1, 1, 0, '2026-03-22 23:16:59', '2026-03-23 23:16:59', NULL),
(73, 6, 9, 1, 1, 0, '2026-03-22 23:17:00', '2026-03-23 05:17:00', NULL),
(74, 7, 9, 1, 1, 0, '2026-03-22 23:17:01', '2026-03-23 11:17:01', NULL),
(75, 8, 9, 1, 1, 0, '2026-03-22 23:17:02', '2026-03-23 04:17:02', NULL),
(76, 5, 10, 2, 2, 0, '2026-04-15 00:38:44', '2026-04-16 00:38:44', NULL),
(77, 6, 10, 1, 1, 0, '2026-03-26 21:34:49', '2026-03-27 03:34:49', NULL),
(78, 7, 10, 1, 1, 0, '2026-03-26 21:34:50', '2026-03-27 09:34:50', NULL),
(79, 8, 10, 1, 1, 0, '2026-03-26 21:34:53', '2026-03-27 02:34:53', NULL),
(80, 6, 4, 1, 1, 0, '2026-03-26 21:35:36', '2026-03-27 03:35:36', NULL),
(81, 7, 4, 1, 1, 0, '2026-03-26 21:35:39', '2026-03-27 09:35:39', NULL),
(82, 3, 17, 1, 1, 0, '2026-05-20 22:57:11', '2026-05-21 04:57:11', NULL),
(83, 4, 17, 1, 1, 0, '2026-05-20 22:57:13', '2026-05-21 22:57:13', NULL),
(84, 5, 17, 2, 2, 0, '2026-05-25 21:35:54', '2026-05-26 21:35:54', NULL),
(85, 7, 17, 1, 1, 0, '2026-05-20 22:57:20', '2026-05-21 10:57:20', NULL),
(86, 1, 17, 0, 1, 1, '2026-05-20 22:57:24', '2026-05-21 22:57:24', '2026-05-20 22:57:41'),
(87, 2, 17, 0, 1, 1, '2026-05-20 22:57:54', '2026-05-22 22:57:54', '2026-05-20 22:57:56'),
(88, 7, 11, 1, 1, 0, '2026-07-30 15:38:45', '2026-07-31 03:38:45', NULL),
(89, 5, 11, 1, 1, 0, '2026-07-30 15:38:48', '2026-07-31 15:38:48', NULL),
(90, 4, 11, 1, 1, 0, '2026-07-30 15:38:52', '2026-07-31 15:38:52', NULL),
(91, 1, 11, 1, 1, 0, '2026-07-30 15:39:17', '2026-07-31 15:39:17', NULL),
(92, 2, 11, 1, 1, 0, '2026-07-30 15:39:18', '2026-08-01 15:39:18', NULL),
(93, 1, 16, 0, 1, 1, '2026-11-04 21:10:07', '2026-11-05 21:10:07', '2026-11-04 21:11:40'),
(94, 2, 16, 0, 1, 1, '2026-11-04 21:10:09', '2026-11-06 21:10:09', '2026-11-04 21:11:42'),
(95, 3, 16, 1, 1, 0, '2026-11-04 21:10:11', '2026-11-05 03:10:11', NULL),
(96, 4, 16, 1, 1, 0, '2026-11-04 21:10:13', '2026-11-05 21:10:13', NULL),
(97, 5, 16, 1, 1, 0, '2026-11-04 21:10:15', '2026-11-05 21:10:15', NULL),
(98, 7, 16, 1, 1, 0, '2026-11-04 21:10:18', '2026-11-05 09:10:18', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `glorejctmanager`
--

CREATE TABLE `glorejctmanager` (
  `glorejctmanager_ID` int(11) NOT NULL,
  `galaxylore_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `NbShard` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
(13, 5, 7, 1),
(14, 6, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `gnpcjctmanager`
--

CREATE TABLE `gnpcjctmanager` (
  `gnpcjctmanager_ID` int(11) NOT NULL,
  `galaxynpc_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL DEFAULT 0,
  `exp` int(11) NOT NULL DEFAULT 0,
  `heroLevel` int(11) NOT NULL DEFAULT 1,
  `shardQty` int(11) NOT NULL DEFAULT 0,
  `starLevel` int(11) NOT NULL DEFAULT 0,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `basePower` int(11) NOT NULL DEFAULT 1,
  `health` int(11) NOT NULL DEFAULT 1,
  `armor` int(11) NOT NULL DEFAULT 0,
  `damage` int(11) NOT NULL DEFAULT 1,
  `alertMsg` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gnpcjctmanager`
--

INSERT INTO `gnpcjctmanager` (`gnpcjctmanager_ID`, `galaxynpc_ID`, `spiritmanager_ID`, `exp`, `heroLevel`, `shardQty`, `starLevel`, `tierLevel`, `basePower`, `health`, `armor`, `damage`, `alertMsg`) VALUES
(10, 5, 7, 0, 1, 1, 1, 1, 1, 2, 0, 1, 1),
(11, 6, 7, 0, 1, 1, 0, 1, 1, 2, 0, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `gplayergame`
--

CREATE TABLE `gplayergame` (
  `gplayergame_ID` int(11) NOT NULL,
  `galaxyactivity_ID` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL,
  `title` varchar(255) NOT NULL,
  `gameStatus_ID` int(11) NOT NULL DEFAULT 1,
  `gameItem_ID` int(11) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateEdit` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `graidjctmanager`
--

CREATE TABLE `graidjctmanager` (
  `gRaidJctManager_ID` int(11) NOT NULL,
  `galaxyraid_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `guild_ID` int(11) NOT NULL DEFAULT 0,
  `Qty` int(11) NOT NULL,
  `totalClaim` int(11) NOT NULL,
  `totalDamage` int(11) NOT NULL,
  `DateLastClaim` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateNextClaim` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateLastOpen` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `graidjctmanager`
--

INSERT INTO `graidjctmanager` (`gRaidJctManager_ID`, `galaxyraid_ID`, `spiritmanager_ID`, `guild_ID`, `Qty`, `totalClaim`, `totalDamage`, `DateLastClaim`, `DateNextClaim`, `DateLastOpen`) VALUES
(1, 1, 7, 5, 0, 3, 11, '2026-06-01 16:59:16', '2026-06-02 04:59:16', NULL),
(2, 1, 3, 5, 0, 2, 7, '2026-09-09 22:53:06', '2026-09-10 10:53:06', NULL),
(3, 1, 16, 7, 0, 1, 5, '2026-11-04 21:12:37', '2026-11-05 09:12:37', NULL),
(4, 1, 22, 7, 0, 1, 4, '2026-11-05 18:41:56', '2026-11-06 06:41:56', NULL),
(5, 1, 14, 7, 0, 1, 5, '2026-11-05 18:45:38', '2026-11-06 06:45:38', NULL),
(6, 1, 15, 7, 0, 1, 3, '2026-11-05 21:09:24', '2026-11-06 09:09:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gshardjctmanager`
--

CREATE TABLE `gshardjctmanager` (
  `gShardJctManager_ID` int(11) NOT NULL,
  `galaxyShardType_ID` int(11) NOT NULL,
  `galaxyshard_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `rarityLevel` int(11) NOT NULL DEFAULT 1,
  `starLevel` int(11) NOT NULL DEFAULT 0,
  `Qty` int(11) NOT NULL,
  `totalClaim` int(11) NOT NULL,
  `DateLastClaim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gshardjctmanager`
--

INSERT INTO `gshardjctmanager` (`gShardJctManager_ID`, `galaxyShardType_ID`, `galaxyshard_ID`, `spiritmanager_ID`, `rarityLevel`, `starLevel`, `Qty`, `totalClaim`, `DateLastClaim`) VALUES
(1, 0, 2, 7, 1, 0, 19, 18, '2026-11-04 21:59:05'),
(2, 0, 3, 7, 1, 0, 5, 14, '2026-01-22 02:48:01'),
(3, 0, 14, 7, 1, 0, 6, 15, '2026-02-10 21:06:07'),
(4, 0, 8, 7, 1, 0, 4, 13, '2026-02-07 22:38:46'),
(5, 0, 12, 7, 1, 0, 18, 16, '2026-02-07 22:38:49'),
(6, 0, 8, 4, 1, 0, 2, 2, '2025-07-18 18:53:48'),
(7, 0, 5, 7, 1, 0, 29, 21, '2026-03-07 20:23:31'),
(8, 0, 4, 7, 1, 0, 29, 23, '2026-02-14 21:26:13'),
(9, 0, 2, 9, 1, 0, 1, 1, '2025-07-12 16:01:24'),
(10, 0, 2, 5, 1, 0, 2, 2, '2025-12-03 00:15:01'),
(11, 0, 8, 5, 1, 0, 1, 1, '2025-08-01 18:26:05'),
(12, 0, 4, 5, 1, 0, 1, 1, '2025-08-01 19:05:55'),
(13, 0, 2, 2, 1, 0, 5, 3, '2026-10-01 16:17:34'),
(14, 0, 4, 2, 1, 0, 9, 6, '2026-10-01 16:17:51'),
(15, 0, 3, 4, 1, 0, 2, 2, '2025-12-21 19:32:09'),
(16, 0, 4, 4, 1, 0, 5, 4, '2026-01-31 21:27:10'),
(17, 0, 5, 4, 1, 0, 4, 3, '2026-01-31 21:27:04'),
(18, 0, 8, 3, 1, 0, 3, 2, '2026-02-22 02:11:26'),
(19, 0, 4, 3, 1, 0, 12, 7, '2026-05-30 23:50:34'),
(20, 0, 14, 3, 1, 0, 3, 2, '2026-03-15 12:57:19'),
(21, 0, 14, 2, 1, 0, 4, 3, '2026-02-22 02:09:13'),
(22, 0, 12, 2, 1, 0, 10, 6, '2026-10-01 16:17:39'),
(23, 0, 14, 12, 1, 0, 1, 1, '2025-11-22 21:39:59'),
(24, 0, 5, 12, 1, 0, 1, 1, '2025-11-22 21:40:17'),
(25, 0, 12, 1, 1, 0, 1, 1, '2025-12-03 00:11:49'),
(26, 0, 14, 1, 1, 0, 1, 1, '2025-12-03 00:12:11'),
(27, 0, 3, 2, 1, 0, 1, 1, '2025-12-04 17:12:35'),
(28, 0, 5, 2, 1, 0, 5, 3, '2026-03-12 13:50:21'),
(29, 0, 2, 4, 1, 0, 7, 4, '2026-03-26 21:35:26'),
(30, 0, 12, 10, 1, 0, 3, 2, '2026-03-26 21:34:38'),
(31, 0, 5, 10, 1, 0, 5, 3, '2026-03-26 21:34:41'),
(32, 0, 3, 3, 1, 0, 1, 1, '2025-12-21 23:50:45'),
(33, 0, 2, 3, 1, 0, 1, 1, '2025-12-21 23:50:52'),
(34, 0, 5, 3, 1, 0, 3, 2, '2026-02-22 02:11:27'),
(35, 0, 14, 9, 1, 0, 4, 3, '2026-03-23 01:56:23'),
(36, 0, 12, 14, 1, 0, 7, 4, '2026-11-05 18:44:11'),
(37, 0, 4, 14, 1, 0, 8, 5, '2026-11-05 18:44:19'),
(38, 0, 14, 14, 1, 0, 1, 1, '2026-01-16 20:13:13'),
(39, 0, 12, 4, 1, 0, 1, 1, '2026-01-31 21:27:08'),
(40, 0, 14, 10, 1, 0, 1, 1, '2026-02-01 01:52:33'),
(41, 0, 18, 7, 1, 0, 5, 3, '2026-03-07 20:23:34'),
(42, 0, 4, 1, 1, 0, 2, 1, '2026-02-19 19:27:13'),
(43, 0, 8, 2, 1, 0, 2, 1, '2026-02-22 02:09:10'),
(44, 0, 18, 2, 1, 0, 2, 1, '2026-02-22 02:09:15'),
(45, 0, 12, 3, 1, 0, 8, 4, '2026-05-30 23:50:25'),
(46, 0, 8, 15, 1, 0, 2, 1, '2026-03-16 17:23:05'),
(47, 0, 5, 15, 1, 0, 2, 1, '2026-03-16 17:23:17'),
(48, 0, 12, 9, 1, 0, 2, 1, '2026-03-23 01:56:26'),
(49, 0, 5, 9, 1, 0, 4, 2, '2026-03-23 01:56:31'),
(50, 0, 4, 9, 1, 0, 6, 3, '2026-03-23 01:56:45'),
(51, 0, 2, 10, 1, 0, 2, 1, '2026-03-26 21:34:34'),
(52, 0, 18, 10, 1, 0, 2, 1, '2026-03-26 21:34:42'),
(53, 0, 18, 4, 1, 0, 4, 2, '2026-03-26 21:35:30'),
(54, 0, 3, 17, 1, 0, 2, 1, '2026-05-20 22:57:41'),
(55, 0, 4, 17, 1, 0, 2, 1, '2026-05-20 22:57:56'),
(56, 0, 3, 14, 1, 0, 4, 2, '2026-08-25 17:30:47'),
(57, 0, 19, 14, 1, 0, 4, 2, '2026-08-25 17:30:49'),
(58, 0, 18, 14, 1, 0, 2, 1, '2026-06-15 14:42:38'),
(59, 0, 19, 2, 1, 0, 4, 2, '2026-10-01 16:20:25'),
(60, 0, 8, 16, 1, 0, 2, 1, '2026-11-04 21:11:40'),
(61, 0, 4, 16, 1, 0, 2, 1, '2026-11-04 21:11:42'),
(62, 0, 19, 7, 1, 0, 2, 1, '2026-11-04 22:14:29'),
(63, 0, 2, 14, 1, 0, 2, 1, '2026-11-05 18:44:16'),
(64, 0, 3, 15, 1, 0, 2, 1, '2026-11-05 21:07:31');

-- --------------------------------------------------------

--
-- Table structure for table `gskilljctmanager`
--

CREATE TABLE `gskilljctmanager` (
  `gskilljctmanager_ID` int(11) NOT NULL,
  `galaxyskill_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `NbExp` int(11) NOT NULL,
  `tierLevel` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gskilljctmanager`
--

INSERT INTO `gskilljctmanager` (`gskilljctmanager_ID`, `galaxyskill_ID`, `spiritmanager_ID`, `NbExp`, `tierLevel`) VALUES
(14, 9, 4, 2, 1),
(15, 12, 3, 1, 1),
(16, 12, 2, 1, 1),
(17, 8, 2, 1, 1),
(18, 12, 4, 1, 1),
(19, 8, 7, 1, 1),
(20, 8, 1, 1, 1),
(21, 13, 7, 3, 1),
(22, 13, 3, 2, 1),
(23, 13, 16, 1, 1),
(24, 14, 7, 1, 1),
(25, 13, 22, 1, 1),
(26, 13, 14, 1, 1),
(27, 13, 15, 1, 1),
(28, 14, 14, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `gsummon`
--

CREATE TABLE `gsummon` (
  `gsummon_ID` int(11) NOT NULL,
  `galaxySummonType_ID` int(11) NOT NULL,
  `galaxycard_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `Qty` int(11) NOT NULL,
  `totalClaim` int(11) NOT NULL,
  `pending` int(11) NOT NULL DEFAULT 1,
  `nbSummoned` int(11) NOT NULL DEFAULT 0,
  `DateLastClaim` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateFirstClaim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gsummon`
--

INSERT INTO `gsummon` (`gsummon_ID`, `galaxySummonType_ID`, `galaxycard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`, `pending`, `nbSummoned`, `DateLastClaim`, `DateFirstClaim`) VALUES
(1, 0, 18, 7, 1, 1, 0, 1, '2026-03-18 21:34:01', '2026-03-18 21:33:50'),
(2, 0, 7, 7, 1, 1, 0, 1, '2026-03-18 21:37:01', '2026-03-18 21:34:04'),
(3, 0, 14, 7, 1, 1, 0, 1, '2026-03-18 21:41:57', '2026-03-18 21:37:06'),
(4, 0, 2, 7, 1, 1, 0, 1, '2026-03-18 21:42:04', '2026-03-18 21:42:00'),
(5, 0, 8, 9, 1, 1, 0, 1, '2026-03-23 01:50:55', '2026-03-23 01:50:45'),
(6, 0, 5, 10, 1, 1, 0, 1, '2026-04-15 00:38:55', '2026-04-15 00:38:49'),
(7, 0, 2, 10, 1, 1, 0, 2, '2026-04-15 00:39:02', '2026-04-15 00:38:57'),
(8, 0, 10, 3, 1, 1, 0, 1, '2026-05-30 23:50:50', '2026-05-30 23:50:48'),
(9, 0, 12, 3, 1, 1, 0, 1, '2026-05-30 23:50:55', '2026-05-30 23:50:54'),
(10, 0, 8, 3, 2, 2, 0, 2, '2026-05-30 23:51:10', '2026-05-30 23:51:04'),
(11, 0, 17, 14, 1, 1, 0, 1, '2026-06-15 14:41:53', '2026-06-15 14:41:51'),
(12, 0, 8, 14, 1, 1, 0, 4, '2026-06-15 14:42:44', '2026-06-15 14:42:42'),
(13, 0, 3, 14, 1, 1, 0, 1, '2026-08-25 17:30:43', '2026-08-25 17:30:40'),
(14, 0, 8, 2, 1, 1, 0, 5, '2026-10-01 16:17:11', '2026-10-01 16:16:59'),
(15, 0, 2, 2, 1, 1, 0, 3, '2026-10-01 16:17:16', '2026-10-01 16:17:14'),
(16, 0, 3, 2, 2, 2, 0, 2, '2026-10-01 16:20:41', '2026-10-01 16:17:18'),
(17, 0, 14, 2, 1, 1, 0, 2, '2026-10-01 16:17:22', '2026-10-01 16:17:21'),
(18, 0, 12, 16, 1, 1, 0, 2, '2026-11-04 21:11:49', '2026-11-04 21:11:47'),
(19, 0, 5, 14, 1, 1, 0, 2, '2026-11-05 18:43:59', '2026-11-05 18:43:54'),
(20, 0, 19, 14, 1, 1, 0, 1, '2026-11-05 18:44:04', '2026-11-05 18:44:01'),
(21, 0, 12, 15, 1, 1, 0, 3, '2026-11-05 21:07:09', '2026-11-05 21:07:06'),
(22, 0, 5, 15, 1, 1, 0, 3, '2026-11-05 21:07:15', '2026-11-05 21:07:12'),
(23, 0, 8, 15, 2, 2, 0, 6, '2026-11-21 19:43:42', '2026-11-05 21:08:35'),
(24, 0, 19, 7, 1, 1, 0, 2, '2026-12-17 04:32:46', '2026-12-17 04:32:43');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gtokenjctmanager`
--

INSERT INTO `gtokenjctmanager` (`gtokenjctmanager_ID`, `galaxytokentype_ID`, `spiritmanager_ID`, `Qty`, `qtyMax`, `totalNb`, `DateLastClaim`, `DateLastOpen`) VALUES
(5, 5, 7, 7, 10, 11, '2026-09-08 20:24:38', NULL),
(6, 5, 2, 0, 10, 5, '2026-10-01 16:20:28', NULL),
(7, 5, 4, 2, 10, 2, '2026-03-26 21:35:34', NULL),
(8, 3, 7, 3, 10, 15, '2026-03-22 21:02:17', NULL),
(9, 6, 7, 5, 10, 5, '2026-02-12 19:57:16', NULL),
(10, 2, 7, 3, 10, 6, '2026-03-10 20:00:53', NULL),
(11, 5, 3, 2, 10, 6, '2026-09-09 22:41:47', NULL),
(12, 5, 1, 1, 10, 1, '2026-02-12 21:25:51', NULL),
(13, 3, 2, 6, 10, 6, '2026-03-12 13:50:29', NULL),
(14, 2, 2, 10, 10, 12, '2026-10-01 16:20:30', NULL),
(15, 6, 2, 10, 10, 10, '2026-03-12 13:50:30', NULL),
(16, 3, 3, 6, 10, 6, '2026-03-15 12:57:25', NULL),
(17, 2, 3, 0, 10, 9, '2026-05-30 23:50:59', NULL),
(18, 6, 3, 10, 10, 10, '2026-03-15 12:57:27', NULL),
(19, 6, 4, 10, 10, 10, '2026-03-26 21:35:41', NULL),
(20, 6, 15, 10, 10, 10, '2026-03-16 17:33:19', NULL),
(21, 2, 1, 3, 10, 3, '2026-03-10 22:08:43', NULL),
(22, 5, 15, 0, 10, 4, '2026-11-21 19:43:16', NULL),
(23, 2, 15, 8, 10, 12, '2026-11-21 19:43:18', NULL),
(24, 3, 15, 3, 10, 3, '2026-03-16 17:33:15', NULL),
(25, 2, 14, 10, 10, 12, '2026-11-05 18:44:28', NULL),
(26, 5, 14, 0, 10, 5, '2026-11-04 21:08:17', NULL),
(27, 5, 9, 0, 10, 1, '2026-03-22 23:16:59', NULL),
(28, 3, 9, 3, 10, 3, '2026-03-22 23:17:00', NULL),
(29, 2, 9, 2, 10, 3, '2026-03-22 23:17:01', NULL),
(30, 6, 9, 5, 10, 5, '2026-03-22 23:17:02', NULL),
(31, 5, 10, 0, 10, 2, '2026-04-15 00:38:44', NULL),
(32, 3, 10, 3, 10, 3, '2026-03-26 21:34:49', NULL),
(33, 2, 10, 3, 10, 3, '2026-03-26 21:34:50', NULL),
(34, 6, 10, 5, 10, 5, '2026-03-26 21:34:53', NULL),
(35, 3, 4, 3, 10, 3, '2026-03-26 21:35:36', NULL),
(36, 2, 4, 3, 10, 3, '2026-03-26 21:35:39', NULL),
(37, 5, 17, 2, 10, 2, '2026-05-25 21:35:54', NULL),
(38, 2, 17, 2, 10, 3, '2026-05-20 22:57:20', NULL),
(39, 2, 11, 3, 10, 3, '2026-07-30 15:38:45', NULL),
(40, 5, 11, 1, 10, 1, '2026-07-30 15:38:48', NULL),
(41, 5, 16, 0, 10, 1, '2026-11-04 21:10:15', NULL),
(42, 2, 16, 0, 10, 3, '2026-11-04 21:10:18', NULL),
(43, 7, 7, 30, 10, 15, '0000-00-00 00:00:00', NULL),
(44, 7, 2, 30, 10, 0, '0000-00-00 00:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gturnchoice`
--

CREATE TABLE `gturnchoice` (
  `gTurnChoice_ID` int(11) NOT NULL,
  `turn_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `droneDir` int(11) NOT NULL DEFAULT 0,
  `dPosX` int(11) NOT NULL DEFAULT 0,
  `dPosY` int(11) NOT NULL DEFAULT 0,
  `fightSkill_ID` int(11) NOT NULL DEFAULT 0,
  `loreSkill_ID` int(11) NOT NULL DEFAULT 0,
  `dateLogin` timestamp NOT NULL DEFAULT current_timestamp(),
  `loginStreak` int(11) NOT NULL,
  `rewardCredit` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
(31, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:23:25', 0, 50),
(32, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:27:39', 0, 50),
(33, 4, 2, 0, 0, 0, 0, 0, '2025-12-04 21:28:50', 0, 50),
(34, 4, 5, 0, 0, 0, 0, 0, '2025-12-04 21:29:07', 0, 50),
(35, 4, 12, 0, 0, 0, 0, 0, '2025-12-04 21:29:21', 0, 50),
(36, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:29:29', 0, 50),
(37, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:29:41', 0, 50),
(38, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:29:42', 0, 50),
(39, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:29:44', 0, 50),
(40, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:29:52', 0, 50),
(41, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:29:54', 0, 50),
(42, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:29:55', 0, 50),
(43, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:29:57', 0, 50),
(44, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:29:59', 0, 50),
(45, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:29:59', 0, 50),
(46, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:30:01', 0, 50),
(47, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:30:02', 0, 50),
(48, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:30:03', 0, 50),
(49, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:30:04', 0, 50),
(50, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:30:05', 0, 50),
(51, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:30:07', 0, 50),
(52, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:30:10', 0, 50),
(53, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:30:12', 0, 50),
(54, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:30:15', 0, 50),
(55, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:30:22', 0, 50),
(56, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:30:26', 0, 50),
(57, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:30:28', 0, 50),
(58, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:30:29', 0, 50),
(59, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:30:30', 0, 50),
(60, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:30:31', 0, 50),
(61, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:31:52', 0, 50),
(62, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:31:56', 0, 50),
(63, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:31:58', 0, 50),
(64, 4, 7, 0, 0, 0, 0, 0, '2025-12-04 21:31:59', 0, 50),
(65, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:32:02', 0, 50),
(66, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:32:04', 0, 50),
(67, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:32:14', 0, 50),
(68, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:32:36', 0, 50),
(69, 4, 4, 0, 0, 0, 0, 0, '2025-12-04 21:32:39', 0, 50);

-- --------------------------------------------------------

--
-- Table structure for table `guild`
--

CREATE TABLE `guild` (
  `guild_ID` int(11) NOT NULL,
  `active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Descr` text NOT NULL,
  `guildLvl` int(11) NOT NULL DEFAULT 1,
  `guildExp` int(11) NOT NULL DEFAULT 0,
  `guildLeader_ID` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `guild`
--

INSERT INTO `guild` (`guild_ID`, `active`, `Name`, `Descr`, `guildLvl`, `guildExp`, `guildLeader_ID`) VALUES
(1, b'1', 'Tech', '', 1, 0, 0),
(2, b'1', 'Warrior', '', 1, 0, 0),
(3, b'1', 'Psychic', '', 1, 0, 0),
(4, b'1', 'Bistou Guild', '', 1, 0, 0),
(5, b'1', 'Saiger Revengence', '', 1, 0, 0),
(6, b'1', 'Bleu Chalet', '', 1, 0, 0),
(7, b'1', 'Eggs Guild', '', 1, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `guildactivity`
--

CREATE TABLE `guildactivity` (
  `guildactivity_ID` int(11) NOT NULL,
  `guild_ID` int(11) NOT NULL,
  `galaxyactivity_ID` int(11) NOT NULL,
  `activityItem_ID` int(11) NOT NULL DEFAULT 0,
  `spiritmanager_ID` int(11) NOT NULL,
  `totalDamage` int(11) NOT NULL DEFAULT 0,
  `DateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `guildactivity`
--

INSERT INTO `guildactivity` (`guildactivity_ID`, `guild_ID`, `galaxyactivity_ID`, `activityItem_ID`, `spiritmanager_ID`, `totalDamage`, `DateCreated`) VALUES
(1, 5, 16, 1, 7, 4, '2026-05-01 00:39:32'),
(2, 5, 16, 1, 7, 3, '2026-05-20 22:44:10'),
(3, 5, 16, 1, 3, 3, '2026-05-30 23:53:55'),
(4, 5, 16, 1, 7, 4, '2026-06-01 16:59:16'),
(5, 5, 16, 1, 3, 4, '2026-09-09 22:53:06'),
(6, 7, 16, 1, 16, 5, '2026-11-04 21:12:37'),
(7, 7, 16, 1, 22, 4, '2026-11-05 18:41:56'),
(8, 7, 16, 1, 14, 5, '2026-11-05 18:45:38'),
(9, 7, 16, 1, 15, 3, '2026-11-05 21:09:24');

-- --------------------------------------------------------

--
-- Table structure for table `guildjctmanager`
--

CREATE TABLE `guildjctmanager` (
  `guildjctmanager_ID` int(11) NOT NULL,
  `guild_ID` int(11) NOT NULL,
  `spiritmanager_ID` int(11) NOT NULL,
  `guildrole` int(11) NOT NULL DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `guildjctmanager`
--

INSERT INTO `guildjctmanager` (`guildjctmanager_ID`, `guild_ID`, `spiritmanager_ID`, `guildrole`) VALUES
(1, 4, 4, 1),
(2, 4, 10, 3),
(3, 4, 9, 3),
(4, 5, 7, 3),
(5, 5, 2, 1),
(6, 5, 3, 2),
(7, 5, 1, 3),
(8, 5, 5, 3),
(9, 6, 11, 1),
(10, 6, 12, 3),
(11, 6, 13, 3),
(12, 6, 21, 3),
(13, 6, 3, 3),
(14, 7, 14, 3),
(15, 7, 15, 3),
(16, 7, 16, 3),
(17, 7, 22, 3);

-- --------------------------------------------------------

--
-- Table structure for table `guildjctraid`
--

CREATE TABLE `guildjctraid` (
  `guildjctraid_ID` int(11) NOT NULL,
  `guild_ID` int(11) NOT NULL,
  `galaxyraid_ID` int(11) NOT NULL,
  `currentHP` int(11) NOT NULL,
  `DateEdit` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `guildjctraid`
--

INSERT INTO `guildjctraid` (`guildjctraid_ID`, `guild_ID`, `galaxyraid_ID`, `currentHP`, `DateEdit`) VALUES
(1, 4, 1, 100, '2026-05-01 00:11:56'),
(2, 5, 1, 82, '2026-09-09 22:53:06'),
(3, 6, 1, 100, '2026-07-30 15:47:36'),
(4, 7, 1, 83, '2026-11-05 21:09:24');

-- --------------------------------------------------------

--
-- Table structure for table `spiritmanager`
--

CREATE TABLE `spiritmanager` (
  `SpiritManager_ID` int(11) NOT NULL,
  `Active` tinyint(1) NOT NULL DEFAULT 1,
  `ManagerName` varchar(255) NOT NULL,
  `mapColor` varchar(255) NOT NULL,
  `nbCredit` int(11) NOT NULL DEFAULT 0,
  `nbEnergy` int(11) NOT NULL DEFAULT 100,
  `nbToken` int(11) NOT NULL DEFAULT 3,
  `nbExp` int(11) NOT NULL DEFAULT 0,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateUpdated` timestamp NOT NULL DEFAULT current_timestamp(),
  `DateLogin` timestamp NOT NULL DEFAULT current_timestamp(),
  `PosX` int(11) NOT NULL,
  `PosY` int(11) NOT NULL,
  `DposX` int(11) NOT NULL,
  `DposY` int(11) NOT NULL,
  `droneDir` int(11) NOT NULL,
  `galaxycard_ID` int(11) NOT NULL DEFAULT 0,
  `galaxyOrigin_ID` int(11) DEFAULT NULL,
  `storyProgress` int(11) NOT NULL DEFAULT 0,
  `uuid` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `spiritmanager`
--

INSERT INTO `spiritmanager` (`SpiritManager_ID`, `Active`, `ManagerName`, `mapColor`, `nbCredit`, `nbEnergy`, `nbToken`, `nbExp`, `DateAdded`, `DateUpdated`, `DateLogin`, `PosX`, `PosY`, `DposX`, `DposY`, `droneDir`, `galaxycard_ID`, `galaxyOrigin_ID`, `storyProgress`, `uuid`) VALUES
(1, 1, 'Sam T.', 'AA0000', 253, 100, 5, 25, '2022-11-20 13:46:58', '2026-02-19 19:31:20', '2026-03-10 22:08:43', 0, 0, -1, 3, 1, 14, NULL, 0, '02b2c63d-6847-46f8-a416-e288eae5cda8'),
(2, 1, 'Phill le Chill', '7f6000', 754, 100, 5, 130, '2022-11-20 13:47:58', '2026-11-30 23:57:34', '2026-11-30 23:50:14', 0, 0, -3, -1, 4, 12, 4, 1, '22d2ff60-07fd-4e64-9fca-062eca97e686'),
(3, 1, 'Karl', '4285f4', 607, 100, 0, 110, '2022-11-20 13:49:56', '2026-09-09 22:52:37', '2026-10-01 02:00:36', 0, 0, 3, 0, 6, 5, 7, 1, '110fb023-0b76-4e04-ae12-e790a09d9538'),
(4, 1, 'Bistou', '6fb063', 1683, 100, 4, 54, '2022-11-20 13:50:03', '2026-03-26 21:41:23', '2026-09-14 19:22:07', 0, 0, -3, 2, 4, 4, 3, 1, 'e49fac69-67d0-4cd8-8348-7c92188273d0'),
(5, 1, 'Akmi', 'ff9900', 200, 100, 0, 9, '2023-01-08 19:58:58', '2026-05-01 01:45:51', '2026-05-01 01:43:48', 0, 0, 3, 0, 2, 4, NULL, 0, 'e5c7e2d3-57d0-453c-b0c0-5c32625a6258'),
(7, 1, 'Zeros', '', 1058, 100, 3, 232, '2024-05-26 13:17:46', '2026-12-04 01:41:35', '2026-12-17 04:32:46', 0, 0, 0, 1, 0, 6, 2, 1, '24a1b514-6114-422f-8d3d-48d0d418fe0c'),
(8, 0, 'Pat', 'ebe53b', 100, 100, 3, 0, '2024-07-19 16:02:22', '2024-07-19 16:02:22', '2024-07-19 16:09:15', 0, 0, -1, 0, 0, 0, NULL, 0, 'e6c7e2d3-57d0-453c-b0c0-5c32625a6258'),
(9, 1, 'Billexy', '660000', 288, 100, 0, 30, '2024-12-30 01:03:57', '2026-03-23 01:57:02', '2026-03-23 01:50:55', 0, 0, 1, 0, 0, 14, 4, 1, '8e7afb5d2488b07a'),
(10, 1, 'Ayla', '', 210, 100, 3, 25, '2025-08-01 17:46:11', '2026-04-15 00:41:37', '2026-04-15 00:35:57', 0, 0, 0, 0, 0, 12, 7, 1, 'e1b8ae3a-e23f-4cc7-a74b-7329ee24285a'),
(11, 1, 'Reno', '', 155, 100, 9, 3, '2025-11-21 22:42:51', '2026-07-30 15:38:56', '2026-07-30 17:33:42', 0, 0, 0, 0, 0, 0, NULL, 0, '5192ccec-fc1c-4c0a-9b1a-051e6809d2f8'),
(12, 1, 'Alex D', '', 135, 100, 4, 24, '2025-11-21 23:28:40', '2026-01-27 23:46:05', '2026-01-27 23:45:58', 0, 0, 0, 0, 0, 0, NULL, 0, '0dde35655905890c'),
(13, 1, 'Emery', '', 0, 100, 3, 0, '2025-11-22 03:59:15', '2025-11-22 03:59:15', '2025-11-24 18:26:05', 0, 0, 0, 0, 0, 0, NULL, 0, '7e6afb5d2477b01a'),
(14, 1, 'Klapadoux', '', 452, 100, 3, 68, '2026-01-05 22:08:56', '2026-12-01 00:09:49', '2026-12-01 00:09:49', 0, 0, 0, 0, 0, 4, 11, 1, '0560d7e5e4abc9bc'),
(15, 1, 'Rivalt', '', 281, 100, 13, 18, '2026-03-07 01:47:11', '2026-11-21 19:43:15', '2026-11-21 19:40:43', 0, 0, 0, 0, 0, 5, 8, 1, 'a196f6c2845a5568'),
(16, 1, 'Burezaa', '', 77, 100, 0, 13, '2026-05-13 22:11:42', '2026-11-04 21:22:16', '2026-11-04 21:09:21', 0, 0, 0, 0, 0, 8, 6, 1, '7926f5b9f5173648'),
(17, 1, 'M', '', 55, 100, 1, 10, '2026-05-13 22:11:55', '2026-05-25 21:40:36', '2026-12-04 01:05:08', 0, 0, 0, 0, 0, 0, NULL, 0, 'b416277149bf0103'),
(18, 1, 'Gab', '', 0, 100, 3, 0, '2026-07-11 03:19:13', '2026-07-11 03:19:13', '2026-07-11 03:21:30', 0, 0, 0, 0, 0, 0, NULL, 0, 'd771b29269979e00'),
(21, 1, 'SizzleBirds', '', 0, 100, 3, 0, '2026-07-18 23:32:40', '2026-07-18 23:32:40', '2026-11-05 18:19:59', 0, 0, 0, 0, 0, 0, NULL, 0, 'f499b80d336ffc2c'),
(22, 1, 'Simon', '', 0, 100, 3, 0, '2026-11-04 21:06:04', '2026-11-04 21:06:04', '2026-11-06 03:01:13', 0, 0, 0, 0, 0, 0, NULL, 0, '7c336f58765e4b32');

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
  `trueAnswer` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `survey`
--

INSERT INTO `survey` (`survey_ID`, `surveyParent_ID`, `active`, `surveyCat_ID`, `surveyType_ID`, `tierLevel`, `Title`, `Question`, `trueAnswer`) VALUES
(1, 0, 1, 1, 1, 1, 'Nintendo characters 1', 'Name your favorite Nintendo character', ''),
(2, 0, 1, 1, 1, 1, 'Video Game Genres 1', 'What is your favorite genre of video games?', ''),
(3, 0, 1, 1, 1, 1, 'Sci-Fi Universe', 'Name a big Sci-Fi universe that is not Star Wars or Star Trek', ''),
(4, 0, 1, 1, 1, 1, 'Video Game Consoles 1', 'Which video game console did you play the most while growing up?', ''),
(5, 0, 1, 1, 1, 1, 'Video Game Soundtrack', 'Name a video game serie known for having a good soundtrack', ''),
(6, 1, 1, 1, 1, 2, 'Nintendo characters 2', 'Who is your main fighter in Super Smash Bros. Ultimate?', ''),
(7, 1, 1, 1, 1, 2, 'Nintendo franchise 1', 'What is your favorite long-running Nintendo franchise?', ''),
(8, 1, 1, 1, 1, 2, 'Nintendo console 1', 'What is your favorite Nintendo console?', ''),
(9, 0, 1, 2, 1, 2, 'Ressource request', 'Make a special request for ressources (ex: Credits, Tokens, Exp)', ''),
(10, 0, 1, 2, 1, 2, 'Item request', 'Request an item or piece of equipment.', ''),
(11, 0, 1, 2, 1, 2, 'Weapon Request', 'Request a weapon.', ''),
(12, 0, 1, 2, 1, 2, 'Open Request', 'Request anything! 😉', ''),
(13, 0, 1, 3, 1, 2, 'Fantasy Character Class', 'Best basic character class in fantasy RPGs (Warrior, Rogue, Mage)', ''),
(14, 0, 1, 3, 1, 2, 'Sci-Fi Character Class', 'Best basic character class in Sci-Fi (Soldier, Tech Expert, Psychic Warrior)', ''),
(15, 0, 1, 3, 1, 2, 'Character Skill', 'Best skill your character has.', ''),
(16, 0, 1, 3, 1, 2, 'Character Attribute', 'Best character attribute (Strenght, Dexterity, Constitution, Intelligence, Wisdom, Charisma)', ''),
(17, 0, 0, 3, 1, 2, 'Character Creator', 'Most important part of a video game character creator (Visuals, Customization, Stats and skills)', ''),
(18, 0, 1, 3, 1, 2, 'Character Emoji', 'What emoji represents best your character? (press Windows + .)', ''),
(19, 0, 1, 4, 1, 1, 'Best SNES Game', 'Best Super Nintendo Game', ''),
(20, 0, 1, 4, 1, 1, 'Best N64 Game', 'Best Super Nintendo 64 Game', ''),
(21, 0, 1, 4, 1, 1, 'Best GameCube Game', 'Best GameCube Game', ''),
(22, 0, 1, 4, 1, 1, 'Best PS1 Game', 'Best PlayStation Game', ''),
(23, 0, 1, 4, 1, 1, 'Best PS2 Game', 'Best PlayStation 2 Game', ''),
(24, 0, 1, 4, 1, 1, 'Best PS3 Game', 'Best PlayStation 3 Game', ''),
(25, 0, 1, 4, 1, 1, 'Best PS4 Game', 'Best PlayStation 4 Game', ''),
(26, 0, 1, 4, 1, 1, 'Best PS5 Game', 'Best PlayStation 5 Game', ''),
(27, 0, 1, 4, 1, 1, 'Best Xbox Game', 'Best Xbox Game', ''),
(28, 0, 1, 4, 1, 1, 'Best Xbox 360 Game', 'Best Xbox 360 Game', ''),
(29, 0, 1, 4, 1, 1, 'Best Xbox One Game', 'Best Xbox One Game', ''),
(30, 0, 1, 4, 1, 1, 'Best XSX Game', 'Best Xbox Series X Game', ''),
(31, 0, 1, 4, 1, 1, 'Best Switch Game', 'Best Switch Game', ''),
(32, 0, 1, 4, 1, 1, 'Best Switch 2 Game', 'Best Switch 2 Game', ''),
(33, 0, 1, 4, 1, 1, 'Best PC Game', 'Best PC Game', ''),
(34, 0, 1, 4, 1, 1, 'Best Platform', 'Best Platform', ''),
(35, 0, 1, 4, 1, 1, 'Best Video Game Soundtrack', 'Best Video Game Soundtrack', ''),
(36, 0, 1, 4, 1, 1, 'Best RPG Series', 'Best RPG Series', ''),
(37, 0, 1, 5, 1, 1, 'GOTY 2025', 'Best Game of the Year 2025', ''),
(38, 37, 1, 5, 1, 1, 'GOTY 2025 2', 'Best Game of the Year 2025 #2', ''),
(39, 37, 1, 5, 1, 1, 'GOTY 2025 3', 'Best Game of the Year 2025 #3', ''),
(40, 37, 1, 5, 1, 1, 'GOTY 2025 4', 'Best Game of the Year 2025 #4', ''),
(41, 37, 1, 5, 1, 1, 'GOTY 2025 5', 'Best Game of the Year 2025 #5', ''),
(42, 0, 1, 5, 1, 1, 'BOTY Movie 2025', 'Best Movie of the Year 2025', ''),
(43, 42, 1, 5, 1, 1, 'BOTY Movie 2025 2', 'Best Movie of the Year 2025 #2', ''),
(44, 0, 1, 5, 1, 1, 'BOTY Movie 2025 3', 'Best Movie of the Year 2025 #3', ''),
(45, 0, 1, 5, 1, 1, 'BOTY Movie 2025 4', 'Best Movie of the Year 2025 #4', ''),
(46, 0, 1, 5, 1, 1, 'BOTY Movie 2025 5', 'Best Game of the Year 2025 #5', ''),
(47, 0, 1, 5, 1, 1, 'BOTY TV 2025', 'Best TV Show of the Year 2025', ''),
(48, 0, 1, 5, 1, 1, 'BOTY TV 2025 2', 'Best TV Show of the Year 2025 #2', ''),
(49, 0, 1, 5, 1, 1, 'BOTY TV 2025 3', 'Best TV Show of the Year 2025 #3', ''),
(50, 0, 1, 5, 1, 1, 'BOTY TV 2025 4', 'Best TV Show of the Year 2025 #4', ''),
(51, 0, 1, 5, 1, 1, 'BOTY TV 2025 5', 'Best TV Show of the Year 2025 #5', ''),
(52, 0, 1, 2, 1, 2, 'Trade Request', 'Trade Request (Character Shards Exchange)', ''),
(53, 0, 1, 4, 1, 1, 'Best JRPG Series', 'Best JRPG Series', ''),
(54, 53, 1, 4, 2, 1, 'Best JRPG Series', 'Best JRPG Series', ''),
(55, 0, 1, 6, 1, 2, 'Metal Band', 'Best Metal Band', ''),
(56, 55, 1, 6, 2, 2, 'Metal Band', 'Best Metal Band', ''),
(57, 0, 1, 6, 2, 2, 'Classic Rock Band', 'Best Classic Rock Band', ''),
(58, 0, 1, 6, 2, 2, 'Synthwave Band', 'Best Synthwave Band', ''),
(59, 0, 1, 4, 2, 1, 'Best FPS', 'Best First Person Shooter', ''),
(60, 0, 0, 4, 2, 1, 'Best 3rd Person Shooter', 'Best Third Person Shooter', ''),
(61, 0, 0, 6, 2, 2, 'Best Thrash Metal', 'Best Thrash Metal Band', ''),
(62, 0, 1, 1, 2, 2, 'Best Sci-fi', 'Best Space Sci-fi', ''),
(63, 0, 1, 4, 2, 2, 'Best PS5 Game', 'Best PlayStation 5 Game', ''),
(64, 0, 1, 7, 2, 2, 'Best Smash Bros. Ultimate Character', 'Best Fighter in Super Smash Bros. Ultimate', ''),
(65, 0, 1, 1, 1, 2, 'Best Final Fantasy', 'Favorite Final Fantasy Game?', ''),
(66, 0, 1, 5, 2, 2, 'GOTY 2025 Ranking', 'Game of the Year 2025', ''),
(67, 0, 1, 4, 2, 2, 'Warhammer Factions', 'Ranking of Warhammer 40k Factions', ''),
(68, 0, 1, 4, 2, 2, 'Video Game Genres', 'Video Game Genres', ''),
(69, 0, 1, 8, 2, 1, 'Best JRPG Waifu', 'Best JRPG Waifu', ''),
(70, 0, 1, 8, 2, 1, 'Best Anime Waifu', 'Best Anime Waifu', ''),
(71, 0, 1, 8, 2, 1, 'Best H-Game', 'Best H-Game', ''),
(72, 0, 1, 6, 2, 1, 'Best Game OST', 'Best Video Game Soundtrack', ''),
(73, 0, 1, 8, 2, 2, 'Hunt AI Magazine - Best Cover Model', 'Hunt AI Mag - Best Model', ''),
(74, 0, 1, 7, 2, 2, 'Best Battle Station Alpha Character', 'Best Battle Station Alpha Character', ''),
(75, 0, 1, 5, 2, 2, 'Best Movie 2025', 'Best Movie of the Year 2025', ''),
(76, 0, 1, 4, 2, 1, 'Xbox Characters', 'Ranking of Xbox Characters', ''),
(77, 0, 1, 6, 2, 1, 'Final Fantasy Songs Ranking', 'Ranking of Final Fantasy Songs', ''),
(78, 0, 1, 2, 2, 1, 'Feature Requests', 'Feature Requests', ''),
(79, 0, 1, 2, 2, 1, 'Mini Game Requests', 'Mini Game Requests', ''),
(80, 0, 1, 2, 2, 1, 'New Survey Requests', 'New Survey Requests', ''),
(81, 0, 1, 4, 2, 1, 'Best MTG Card', 'Ranking of MTG Cards', ''),
(82, 0, 1, 5, 2, 1, 'Best TV Series 2026', 'Best TV Series 2026', ''),
(83, 0, 1, 9, 1, 1, 'Donkey Kong (1981)', 'In the 1981 arcade game Donkey Kong, the playable character was originally referred to as : ______', ''),
(84, 0, 1, 4, 2, 1, 'Sci-Fi Universe', 'Sci-Fi Universes', ''),
(85, 0, 1, 5, 2, 2, 'GOTY 2026 Ranking', 'Game of the Year 2026', ''),
(86, 0, 1, 4, 1, 1, 'Best NES Game', 'Best NES Game', ''),
(87, 0, 1, 8, 2, 1, 'Ranking of Nymphs', 'Ranking of Nymphs', '');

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
  `isFeud` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(96, 56, 7, '2025-11-16 17:17:40', 'Metallica', 0, 0),
(97, 54, 7, '2025-11-16 17:55:37', 'Final Fantasy', 0, 0),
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
(162, 4, 15, '2026-03-16 17:30:55', 'Sega Genesis', 0, 0),
(163, 29, 0, '2026-03-23 01:30:07', 'diablo', 0, 0),
(164, 11, 10, '2026-04-15 00:41:03', 'Swords', 0, 0),
(165, 65, 10, '2026-04-15 00:41:21', 'IV', 0, 0),
(166, 16, 10, '2026-04-15 00:41:37', 'Intelligence', 0, 0),
(167, 54, 7, '2026-05-01 00:58:58', 'Final Fantasy', 0, 1),
(168, 63, 7, '2026-05-01 01:07:33', 'Final Fantasy', 0, 1),
(169, 68, 7, '2026-05-01 01:07:56', 'test', 0, 1),
(170, 1, 5, '2026-05-01 01:45:28', 'Samus', 0, 0),
(171, 2, 5, '2026-05-01 01:45:34', 'test', 0, 0),
(172, 3, 5, '2026-05-01 01:45:37', 'test', 0, 0),
(173, 4, 5, '2026-05-01 01:45:46', 'test', 0, 0),
(174, 5, 5, '2026-05-01 01:45:51', 'test', 0, 0),
(175, 1, 17, '2026-05-25 21:38:16', 'Mario ', 0, 0),
(176, 2, 17, '2026-05-25 21:38:51', 'Frostbit ', 0, 0),
(177, 3, 17, '2026-05-25 21:40:02', 'Sais pas', 0, 0),
(178, 4, 17, '2026-05-25 21:40:21', 'Nintendo', 0, 0),
(179, 5, 17, '2026-05-25 21:40:36', 'Sais pas ', 0, 0),
(180, 76, 16, '2026-07-30 17:31:33', 'Master Chief', 0, 1),
(181, 83, 16, '2026-07-30 17:32:45', 'Mario', 0, 0),
(184, 72, 7, '2026-11-30 21:51:46', 'ttt', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `surveycat`
--

CREATE TABLE `surveycat` (
  `surveyCat_ID` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `tierLevel` int(11) NOT NULL DEFAULT 1,
  `Title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surveycat`
--

INSERT INTO `surveycat` (`surveyCat_ID`, `active`, `tierLevel`, `Title`) VALUES
(1, 1, 1, 'Survey Quest'),
(2, 1, 1, 'Request'),
(3, 1, 1, 'Character Creation'),
(4, 1, 1, 'Ultimate Game Ranking'),
(5, 1, 1, 'Best of the Year'),
(6, 1, 1, 'Music Ranking'),
(7, 1, 1, 'Battle Spirits'),
(8, 1, 1, 'Classified'),
(9, 1, 1, 'Bibbage'),
(10, 1, 1, 'Trivia Master'),
(11, 1, 1, 'Lore Master');

-- --------------------------------------------------------

--
-- Table structure for table `surveychoice`
--

CREATE TABLE `surveychoice` (
  `surveyChoice_ID` int(11) NOT NULL,
  `survey_ID` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `nbPoint` int(11) NOT NULL,
  `rank` int(11) NOT NULL,
  `series_ID` int(11) NOT NULL DEFAULT 0,
  `galaxycard_ID` int(11) NOT NULL DEFAULT 0,
  `npcImg_ID` int(11) NOT NULL DEFAULT 0,
  `externalImg` varchar(255) DEFAULT NULL,
  `externalLink` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surveychoice`
--

INSERT INTO `surveychoice` (`surveyChoice_ID`, `survey_ID`, `Title`, `nbPoint`, `rank`, `series_ID`, `galaxycard_ID`, `npcImg_ID`, `externalImg`, `externalLink`) VALUES
(1, 54, 'Final Fantasy', 50, 0, 0, 0, 0, NULL, NULL),
(2, 54, 'Persona', 40, 0, 0, 0, 0, NULL, NULL),
(3, 54, 'Paper Mario', 30, 0, 0, 0, 0, NULL, NULL),
(4, 54, 'Tales of...', 20, 0, 0, 0, 0, NULL, NULL),
(5, 54, 'Dragon Quest', 10, 0, 0, 0, 0, NULL, NULL),
(6, 56, 'Metallica', 50, 0, 0, 0, 0, NULL, NULL),
(7, 56, 'Trivium', 40, 0, 0, 0, 0, NULL, NULL),
(8, 56, 'Disturbed', 30, 0, 0, 0, 0, NULL, NULL),
(9, 56, 'Avenged Sevenfold', 20, 0, 0, 0, 0, NULL, NULL),
(10, 56, 'Atreyu', 10, 0, 0, 0, 0, NULL, NULL),
(11, 58, 'Fury Weekend', 50, 0, 0, 0, 0, NULL, NULL),
(12, 58, 'Dance With the Dead', 40, 0, 0, 0, 0, NULL, NULL),
(13, 58, 'Gunship', 30, 0, 0, 0, 0, NULL, NULL),
(14, 58, 'Scandroid', 20, 0, 0, 0, 0, NULL, NULL),
(15, 58, 'Carpenter Brut', 10, 0, 0, 0, 0, NULL, NULL),
(16, 58, 'Essenger', 5, 0, 0, 0, 0, NULL, NULL),
(17, 57, 'Led Zepelin', 50, 0, 0, 0, 0, NULL, NULL),
(18, 57, 'The Rolling Stones', 40, 0, 0, 0, 0, NULL, NULL),
(19, 57, 'Queen', 30, 0, 0, 0, 0, NULL, NULL),
(20, 57, 'Pink Floyd', 20, 0, 0, 0, 0, NULL, NULL),
(21, 57, 'The Who', 10, 0, 0, 0, 0, NULL, NULL),
(22, 57, 'Lynyrd Skynyrd', 5, 0, 0, 0, 0, NULL, NULL),
(23, 59, 'Halo', 50, 0, 0, 0, 0, NULL, NULL),
(24, 59, 'DOOM', 40, 0, 0, 0, 0, NULL, NULL),
(25, 59, 'Titanfall', 30, 0, 0, 0, 0, NULL, NULL),
(26, 59, 'Call of Duty', 20, 0, 0, 0, 0, NULL, NULL),
(27, 59, 'Battlefield', 10, 0, 0, 0, 0, NULL, NULL),
(28, 60, 'Gears of War', 50, 0, 0, 0, 0, NULL, NULL),
(29, 60, 'Uncharted', 40, 0, 0, 0, 0, NULL, NULL),
(30, 60, 'Fortnite', 30, 0, 0, 0, 0, NULL, NULL),
(31, 60, 'Max Payne', 20, 0, 0, 0, 0, NULL, NULL),
(32, 60, 'Tomb Raider', 10, 0, 0, 0, 0, NULL, NULL),
(33, 60, 'Warhammer 40,000: Space Marine', 5, 0, 0, 0, 0, NULL, NULL),
(34, 62, 'Warhammer 40,000', 50, 0, 0, 0, 0, NULL, NULL),
(35, 62, 'Star Wars', 40, 0, 0, 0, 0, NULL, NULL),
(36, 63, 'Final Fantasy VII Rebirth', 50, 1, 0, 0, 0, NULL, NULL),
(37, 63, 'Marvels Spider-Man 2', 40, 2, 0, 0, 0, NULL, NULL),
(38, 63, 'Astrobot', 30, 3, 0, 0, 0, NULL, NULL),
(39, 63, 'God of War Ragnarok', 20, 4, 0, 0, 0, NULL, NULL),
(40, 63, 'Ghost of Tsushima: Director Cut', 10, 5, 0, 0, 0, NULL, NULL),
(41, 63, 'Ratchet & Clank: Rift Apart', 5, 6, 0, 0, 0, NULL, NULL),
(42, 64, 'Samus', 50, 0, 0, 0, 0, NULL, NULL),
(43, 64, 'Link', 40, 0, 0, 0, 0, NULL, NULL),
(44, 64, 'Princess Peach', 30, 0, 0, 0, 0, NULL, NULL),
(45, 64, 'Sonic', 20, 0, 0, 0, 0, NULL, NULL),
(46, 64, 'Mario', 10, 0, 0, 0, 0, NULL, NULL),
(47, 64, 'Mr. Game & Watch', 5, 0, 0, 0, 0, NULL, NULL),
(48, 66, 'Donkey Kong Bananza', 50, 0, 0, 0, 0, NULL, NULL),
(49, 66, 'Clair Obscur: Expedition 33', 40, 0, 0, 0, 0, NULL, NULL),
(50, 66, 'Metroid Prime 4: Beyond', 30, 0, 0, 0, 0, NULL, NULL),
(51, 66, 'Hades II', 20, 0, 0, 0, 0, NULL, NULL),
(52, 66, 'Blue Prince', 10, 0, 0, 0, 0, NULL, NULL),
(53, 66, 'Hollow Knight: Silksong', 5, 0, 0, 0, 0, NULL, NULL),
(54, 66, 'Dispatch', 5, 0, 0, 0, 0, NULL, NULL),
(55, 66, 'BALL x PIT', 5, 0, 0, 0, 0, NULL, NULL),
(56, 66, 'Avowed', 5, 0, 0, 0, 0, NULL, NULL),
(57, 66, 'Mario Kart World', 5, 0, 0, 0, 0, NULL, NULL),
(58, 67, 'Ultramarines', 50, 0, 0, 0, 0, NULL, NULL),
(59, 67, 'Necrons', 40, 0, 0, 0, 0, NULL, NULL),
(60, 67, 'Black Legion', 30, 0, 0, 0, 0, NULL, NULL),
(61, 68, 'RPG', 50, 0, 0, 0, 0, NULL, NULL),
(62, 68, 'Survival Craft', 40, 0, 0, 0, 0, NULL, NULL),
(63, 68, 'Shooter', 30, 0, 0, 0, 0, NULL, NULL),
(64, 68, 'Action RPG', 20, 0, 0, 0, 0, NULL, NULL),
(65, 68, 'Hack n Slash / Character Action', 10, 0, 0, 0, 0, NULL, NULL),
(66, 69, 'Tifa', 50, 0, 0, 0, 0, NULL, NULL),
(67, 69, 'Aerith', 40, 0, 0, 0, 0, NULL, NULL),
(68, 69, 'Rinoa', 30, 0, 0, 0, 0, NULL, NULL),
(69, 69, '2B', 20, 0, 0, 0, 0, NULL, NULL),
(70, 69, 'Ann (Persona 5)', 20, 0, 0, 0, 0, NULL, NULL),
(71, 69, 'Sheena (Tales of Symphonia)', 10, 0, 0, 0, 0, NULL, NULL),
(72, 69, 'Tharja (Fire Emblem)', 5, 0, 0, 0, 0, NULL, NULL),
(73, 69, 'Lightning (FFXIII)', 5, 0, 0, 0, 0, NULL, NULL),
(74, 70, 'Nezuko (Demon Slayer)', 50, 0, 0, 0, 0, NULL, NULL),
(75, 70, 'Yoruichi (Bleach)', 40, 0, 0, 0, 0, NULL, NULL),
(76, 70, 'Hinata (Naruto)', 30, 0, 0, 0, 0, NULL, NULL),
(77, 70, 'Android 18 (Dragonball)', 20, 0, 0, 0, 0, NULL, NULL),
(78, 70, 'Mikasa (Attack on Titan)', 10, 0, 0, 0, 0, NULL, NULL),
(79, 70, 'Erza (Fairy Tail)', 5, 0, 0, 0, 0, NULL, NULL),
(80, 70, 'Yor Forger (Spy x Family)', 5, 0, 0, 0, 0, NULL, NULL),
(81, 72, 'Final Fantasy VII', 50, 0, 0, 0, 0, NULL, NULL),
(82, 72, 'Final Fantasy VIII', 40, 0, 0, 0, 0, NULL, NULL),
(83, 72, 'Super Mario RPG', 30, 0, 0, 0, 0, NULL, NULL),
(84, 72, 'Persona 5', 20, 0, 0, 0, 0, NULL, NULL),
(85, 72, 'Halo 3', 10, 0, 0, 0, 0, NULL, NULL),
(86, 72, 'The Legend of Zelda: Ocarina of Time', 5, 0, 0, 0, 0, NULL, NULL),
(87, 72, 'DOOM', 5, 0, 0, 0, 0, NULL, NULL),
(88, 72, 'Super Metroid', 5, 0, 0, 0, 0, NULL, NULL),
(89, 72, 'NieR: Automata', 5, 0, 0, 0, 0, NULL, NULL),
(90, 72, 'Sonic Adventure 2', 5, 0, 0, 0, 0, NULL, NULL),
(91, 72, 'Lost Odyssey', 5, 0, 0, 0, 0, NULL, NULL),
(92, 72, 'The Witcher 3: Wild Hunt', 5, 0, 0, 0, 0, NULL, NULL),
(93, 72, 'Mega Man 2', 1, 0, 0, 0, 0, NULL, NULL),
(94, 72, 'Eternal Sonata', 5, 0, 0, 0, 0, NULL, NULL),
(95, 72, 'Killer Instinct', 5, 0, 0, 0, 0, NULL, NULL),
(96, 71, 'Unholy Maiden', 50, 0, 0, 0, 0, NULL, NULL),
(97, 71, 'Klynns Prison', 40, 0, 0, 0, 0, NULL, NULL),
(98, 71, 'Fake Lay', 30, 0, 0, 0, 0, NULL, NULL),
(99, 71, 'Merge Nymphs', 20, 0, 0, 0, 0, NULL, NULL),
(100, 71, 'Fap Titans', 20, 0, 0, 0, 0, NULL, NULL),
(101, 73, 'Johanna', 50, 0, 0, 0, 1, NULL, NULL),
(102, 73, 'Cylia', 40, 0, 0, 0, 2, NULL, NULL),
(103, 73, 'Offelia', 30, 0, 0, 0, 3, NULL, NULL),
(104, 74, 'Sera', 50, 0, 0, 12, 0, NULL, NULL),
(105, 74, 'Leon', 40, 0, 0, 4, 0, NULL, NULL),
(106, 74, 'Neon', 30, 0, 0, 2, 0, NULL, NULL),
(107, 74, 'Megarms', 20, 0, 0, 3, 0, NULL, NULL),
(108, 74, 'Cyklops', 10, 0, 0, 8, 0, NULL, NULL),
(109, 74, 'Scrappy', 5, 0, 0, 5, 0, NULL, NULL),
(110, 74, 'Bayton', 5, 0, 0, 14, 0, NULL, NULL),
(111, 74, 'Reyno', 5, 0, 0, 18, 0, NULL, NULL),
(112, 75, 'Sinners', 50, 0, 0, 0, 0, NULL, NULL),
(113, 75, 'Mickey 17', 40, 0, 0, 0, 0, NULL, NULL),
(114, 75, 'One Battle After Another', 30, 0, 0, 0, 0, NULL, NULL),
(115, 75, 'The Naked Gun', 20, 0, 0, 0, 0, NULL, NULL),
(116, 75, 'Thunderbolts*', 10, 0, 0, 0, 0, NULL, NULL),
(117, 75, 'Captain America: Brave New World', 5, 0, 0, 0, 0, NULL, NULL),
(118, 75, 'Weapons', 5, 0, 0, 0, 0, NULL, NULL),
(119, 75, 'Wake Up Dead Man: A Knives Out', 5, 0, 0, 0, 0, NULL, NULL),
(120, 75, 'Predator: Badlands', 5, 0, 0, 0, 0, NULL, NULL),
(121, 72, 'Final Fantasy X', 3, 0, 0, 0, 0, NULL, NULL),
(122, 72, 'Final Fantasy IX', 5, 0, 0, 0, 0, NULL, NULL),
(123, 76, 'Master Chief', 50, 0, 0, 0, 0, NULL, NULL),
(124, 76, 'Marcus Fenix (Gears of War)', 40, 0, 0, 0, 0, NULL, NULL),
(125, 76, 'Commander Shepard (Mass Effect)', 30, 0, 0, 0, 0, NULL, NULL),
(126, 76, 'Chicken Chaser (Fable)', 20, 0, 0, 0, 0, NULL, NULL),
(127, 76, 'Steve (Minecraft)', 20, 0, 0, 0, 0, NULL, NULL),
(128, 76, 'Frank West (Dead Rising)', 5, 0, 0, 0, 0, NULL, NULL),
(129, 77, 'Fight On! (FFVII)', 50, 0, 0, 0, 0, NULL, NULL),
(130, 77, 'The Man With The Machine Gun (FFVIII)', 40, 0, 0, 0, 0, NULL, NULL),
(131, 77, 'Battle 2 (FFIV)', 30, 0, 0, 0, 0, NULL, NULL),
(132, 78, 'Trading System', 50, 0, 0, 0, 0, NULL, NULL),
(133, 78, 'Guild System (Raid boss, Sharing Ressources)', 40, 0, 0, 0, 0, NULL, NULL),
(134, 78, 'Full Galaxy Map', 30, 0, 0, 0, 0, NULL, NULL),
(135, 78, 'Lore Codex', 20, 0, 0, 0, 0, NULL, NULL),
(136, 79, 'Rock Digging', 50, 0, 0, 0, 0, NULL, NULL),
(137, 79, 'Fishing', 40, 0, 0, 0, 0, NULL, NULL),
(138, 79, 'Farming', 30, 0, 0, 0, 0, NULL, NULL),
(139, 79, 'Card Collecting', 20, 0, 0, 0, 0, NULL, NULL),
(140, 79, 'Space Exploration Management', 10, 0, 0, 0, 0, NULL, NULL),
(141, 80, 'Ranking of Shonen Anime', 50, 0, 0, 0, 0, NULL, NULL),
(142, 80, 'Ranking of Video Game Movies', 40, 0, 0, 0, 0, NULL, NULL),
(143, 80, 'Ranking of Comic Book Movies', 30, 0, 0, 0, 0, NULL, NULL),
(144, 78, 'Custom Character Avatar', 10, 0, 0, 0, 0, NULL, NULL),
(145, 80, 'Ranking of Studio Ghibli Movies', 20, 0, 0, 0, 0, NULL, NULL),
(146, 80, 'Best Board Games', 10, 0, 0, 0, 0, NULL, NULL),
(147, 80, 'Best Manga', 10, 0, 0, 0, 0, NULL, NULL),
(148, 81, 'Cloud, Midgar Mercenary', 50, 0, 0, 0, 0, NULL, NULL),
(149, 81, 'Sephiroth, Fabled SOLDIER', 40, 0, 0, 0, 0, NULL, NULL),
(150, 81, 'Vivi Ornitier', 30, 0, 0, 0, 0, NULL, NULL),
(151, 81, 'Terra, Magical Adept', 20, 0, 0, 0, 0, NULL, NULL),
(152, 81, 'Noctis, Prince of Lucis', 10, 0, 0, 0, 0, NULL, NULL),
(153, 81, 'Celes, Rune Knight', 5, 0, 0, 0, 0, NULL, NULL),
(154, 81, 'Kefka, Court Mage', 5, 0, 0, 0, 0, NULL, NULL),
(155, 77, 'The Decisive Battle (FFVI)', 20, 0, 0, 0, 0, NULL, NULL),
(156, 68, 'Trading Card Games', 5, 0, 0, 0, 0, NULL, NULL),
(157, 82, 'One Piece - Season 2', 50, 0, 0, 0, 0, NULL, NULL),
(158, 82, 'Fallout - Season 2', 40, 0, 0, 0, 0, NULL, NULL),
(159, 82, 'A Knight of the Seven Kingdoms', 30, 0, 0, 0, 0, NULL, NULL),
(160, 82, 'Daredevil: Born Again - Season 2', 30, 0, 0, 0, 0, NULL, NULL),
(161, 82, 'The Boys - Season 5', 35, 0, 0, 0, 0, NULL, NULL),
(162, 56, 'Ghost', 10, 0, 0, 0, 0, NULL, NULL),
(163, 82, 'Spider-Noir', 20, 0, 0, 0, 0, NULL, NULL),
(164, 82, 'House of the Dragon - Season 3', 40, 0, 0, 0, 0, NULL, NULL),
(165, 77, 'To Zanarkand (FFX)', 20, 0, 0, 0, 0, NULL, NULL),
(166, 77, 'One-Winged Angel (FFVII)', 50, 0, 0, 0, 0, NULL, NULL),
(167, 84, 'Star Wars', 50, 0, 0, 0, 0, NULL, NULL),
(168, 84, 'Warhammer 40,000', 40, 0, 0, 0, 0, NULL, NULL),
(169, 84, 'Star Trek', 50, 0, 0, 0, 0, NULL, NULL),
(170, 84, 'Mass Effect', 40, 0, 0, 0, 0, NULL, NULL),
(171, 84, 'Doctor Who', 30, 0, 0, 0, 0, NULL, NULL),
(172, 84, 'Halo', 30, 0, 0, 0, 0, NULL, NULL),
(173, 84, 'Alien', 30, 0, 0, 0, 0, NULL, NULL),
(174, 84, 'Dune', 30, 0, 0, 0, 0, NULL, NULL),
(175, 84, 'Foundation', 20, 0, 0, 0, 0, NULL, NULL),
(176, 84, 'Guardians of the Galaxy', 20, 0, 0, 0, 0, NULL, NULL),
(177, 84, 'The Expanse', 20, 0, 0, 0, 0, NULL, NULL),
(178, 84, 'Cyberpunk', 20, 0, 0, 0, 0, NULL, NULL),
(179, 84, 'Devil May Cry', 10, 0, 0, 0, 0, NULL, NULL),
(180, 84, 'Mortal Kombat', 10, 0, 0, 0, 0, NULL, NULL),
(181, 85, 'Fire Emblem: Fortune\'s Weave', 40, 0, 0, 0, 0, NULL, NULL),
(182, 85, 'The Legend of Zelda: Ocarina of Time (2026)', 30, 0, 0, 0, 0, NULL, NULL),
(183, 85, 'Grand Theft Auto VI', 50, 0, 0, 0, 0, NULL, NULL),
(184, 85, '007 First Light', 20, 0, 0, 0, 0, NULL, NULL),
(185, 85, 'Control Resonant', 10, 0, 0, 0, 0, NULL, NULL),
(186, 87, 'Lake', 0, 0, 0, 0, 5, NULL, NULL),
(187, 87, 'Frost', 0, 0, 0, 0, 6, NULL, NULL),
(188, 87, 'Forest', 0, 0, 0, 0, 7, NULL, NULL),
(189, 87, 'Wood', 0, 0, 0, 0, 8, NULL, NULL),
(190, 87, 'Earth', 0, 0, 0, 0, 9, NULL, NULL),
(191, 87, 'Rock', 0, 0, 0, 0, 10, NULL, NULL),
(192, 87, 'Blaze', 0, 0, 0, 0, 11, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blockmaterial`
--
ALTER TABLE `blockmaterial`
  ADD PRIMARY KEY (`blockMaterial_ID`);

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
-- Indexes for table `galaxystruct`
--
ALTER TABLE `galaxystruct`
  ADD PRIMARY KEY (`galaxystruct_ID`);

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
-- Indexes for table `ghero`
--
ALTER TABLE `ghero`
  ADD PRIMARY KEY (`ghero_ID`);

--
-- Indexes for table `gherojctmanager`
--
ALTER TABLE `gherojctmanager`
  ADD PRIMARY KEY (`gherojctmanager_ID`);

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
-- Indexes for table `gnpcjctmanager`
--
ALTER TABLE `gnpcjctmanager`
  ADD PRIMARY KEY (`gnpcjctmanager_ID`);

--
-- Indexes for table `gplayergame`
--
ALTER TABLE `gplayergame`
  ADD PRIMARY KEY (`gplayergame_ID`);

--
-- Indexes for table `graidjctmanager`
--
ALTER TABLE `graidjctmanager`
  ADD PRIMARY KEY (`gRaidJctManager_ID`);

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
-- Indexes for table `gsummon`
--
ALTER TABLE `gsummon`
  ADD PRIMARY KEY (`gsummon_ID`);

--
-- Indexes for table `gtokenjctmanager`
--
ALTER TABLE `gtokenjctmanager`
  ADD PRIMARY KEY (`gtokenjctmanager_ID`);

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
-- Indexes for table `spiritmanager`
--
ALTER TABLE `spiritmanager`
  ADD PRIMARY KEY (`SpiritManager_ID`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blockmaterial`
--
ALTER TABLE `blockmaterial`
  MODIFY `blockMaterial_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `gactivityjctmanager`
--
ALTER TABLE `gactivityjctmanager`
  MODIFY `gactivityjctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `galaxyactivity`
--
ALTER TABLE `galaxyactivity`
  MODIFY `galaxyactivity_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `galaxyactivitystep`
--
ALTER TABLE `galaxyactivitystep`
  MODIFY `galaxyactivitystep_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `galaxycard`
--
ALTER TABLE `galaxycard`
  MODIFY `galaxycard_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `galaxycardbattle`
--
ALTER TABLE `galaxycardbattle`
  MODIFY `galaxycardbattle_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `galaxyfaction`
--
ALTER TABLE `galaxyfaction`
  MODIFY `galaxyfaction_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `galaxyjob`
--
ALTER TABLE `galaxyjob`
  MODIFY `galaxyJob_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `galaxyjobsupport`
--
ALTER TABLE `galaxyjobsupport`
  MODIFY `galaxyJobSupport_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `galaxyloot`
--
ALTER TABLE `galaxyloot`
  MODIFY `galaxyloot_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `galaxylootbox`
--
ALTER TABLE `galaxylootbox`
  MODIFY `galaxylootbox_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `galaxylore`
--
ALTER TABLE `galaxylore`
  MODIFY `galaxylore_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `galaxylorecat`
--
ALTER TABLE `galaxylorecat`
  MODIFY `galaxylorecat_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `galaxymap`
--
ALTER TABLE `galaxymap`
  MODIFY `galaxymap_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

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
  MODIFY `galaxyOrigin_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `galaxyraid`
--
ALTER TABLE `galaxyraid`
  MODIFY `galaxyraid_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `galaxystory`
--
ALTER TABLE `galaxystory`
  MODIFY `galaxystory_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `galaxystorycat`
--
ALTER TABLE `galaxystorycat`
  MODIFY `galaxystoryCat_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `galaxystruct`
--
ALTER TABLE `galaxystruct`
  MODIFY `galaxystruct_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `galaxysurveysupport`
--
ALTER TABLE `galaxysurveysupport`
  MODIFY `galaxySurveySupport_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=159;

--
-- AUTO_INCREMENT for table `galaxytokentype`
--
ALTER TABLE `galaxytokentype`
  MODIFY `galaxytokentype_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `ghero`
--
ALTER TABLE `ghero`
  MODIFY `ghero_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `gherojctmanager`
--
ALTER TABLE `gherojctmanager`
  MODIFY `gherojctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `glootboxjctmanager`
--
ALTER TABLE `glootboxjctmanager`
  MODIFY `gLootboxJctManager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `glorejctmanager`
--
ALTER TABLE `glorejctmanager`
  MODIFY `glorejctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `gnpcjctmanager`
--
ALTER TABLE `gnpcjctmanager`
  MODIFY `gnpcjctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `gplayergame`
--
ALTER TABLE `gplayergame`
  MODIFY `gplayergame_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `graidjctmanager`
--
ALTER TABLE `graidjctmanager`
  MODIFY `gRaidJctManager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `gshardjctmanager`
--
ALTER TABLE `gshardjctmanager`
  MODIFY `gShardJctManager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `gskilljctmanager`
--
ALTER TABLE `gskilljctmanager`
  MODIFY `gskilljctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `gsummon`
--
ALTER TABLE `gsummon`
  MODIFY `gsummon_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `gtokenjctmanager`
--
ALTER TABLE `gtokenjctmanager`
  MODIFY `gtokenjctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `gturnchoice`
--
ALTER TABLE `gturnchoice`
  MODIFY `gTurnChoice_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `guild`
--
ALTER TABLE `guild`
  MODIFY `guild_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `guildactivity`
--
ALTER TABLE `guildactivity`
  MODIFY `guildactivity_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `guildjctmanager`
--
ALTER TABLE `guildjctmanager`
  MODIFY `guildjctmanager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `guildjctraid`
--
ALTER TABLE `guildjctraid`
  MODIFY `guildjctraid_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `spiritmanager`
--
ALTER TABLE `spiritmanager`
  MODIFY `SpiritManager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `survey`
--
ALTER TABLE `survey`
  MODIFY `survey_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `surveyanswer`
--
ALTER TABLE `surveyanswer`
  MODIFY `surveyanswer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=185;

--
-- AUTO_INCREMENT for table `surveycat`
--
ALTER TABLE `surveycat`
  MODIFY `surveyCat_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `surveychoice`
--
ALTER TABLE `surveychoice`
  MODIFY `surveyChoice_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=193;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
