-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jan 05, 2016 at 01:05 AM
-- Server version: 5.1.54
-- PHP Version: 5.3.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `ultragamestat`
--

-- --------------------------------------------------------

--
-- Table structure for table `game`
--

CREATE TABLE IF NOT EXISTS `game` (
  `GAME_ID` int(10) NOT NULL AUTO_INCREMENT,
  `Active` bit(1) NOT NULL DEFAULT b'1',
  `Name` varchar(255) NOT NULL,
  `Type` int(11) NOT NULL DEFAULT '1',
  `ReleaseDate` date NOT NULL,
  PRIMARY KEY (`GAME_ID`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=47 ;

--
-- Dumping data for table `game`
--

INSERT INTO `game` (`GAME_ID`, `Active`, `Name`, `Type`, `ReleaseDate`) VALUES
(1, '1', 'Sunset Overdrive', 1, '2014-10-28'),
(2, '1', 'Halo Channel', 2, '2014-11-11'),
(3, '1', 'Destiny', 1, '0000-00-00'),
(15, '1', 'Borderlands 2', 1, '0000-00-00'),
(14, '1', 'Halo: The Master Chief Collection', 1, '2014-11-11'),
(11, '1', 'L.A. Noire', 1, '0000-00-00'),
(16, '1', 'Grand Theft Auto V', 1, '0000-00-00'),
(17, '1', 'Dishonored', 1, '0000-00-00'),
(18, '1', 'Killer Instinct', 1, '0000-00-00'),
(19, '1', 'Super Smash Bros. for Wii U', 1, '2014-11-21'),
(20, '1', 'Project Spark', 1, '0000-00-00'),
(21, '1', 'LIMBO', 1, '0000-00-00'),
(22, '1', 'Persona 4: Golden', 1, '0000-00-00'),
(23, '1', 'Bad Piggies', 1, '0000-00-00'),
(24, '1', 'Theatrhythm Final Fantasy: Curtain Call', 1, '0000-00-00'),
(25, '1', 'Dragon Age II', 1, '0000-00-00'),
(26, '1', 'Magic 2013', 1, '0000-00-00'),
(27, '1', 'Ryse: Son of Rome', 1, '0000-00-00'),
(28, '1', 'Middle-earth: Shadow of Mordor', 1, '0000-00-00'),
(29, '1', 'Game of Thrones - A Telltale Games Series', 1, '0000-00-00'),
(30, '1', 'Viva PiÃ±ata: TIP', 1, '0000-00-00'),
(31, '1', 'Catherine', 1, '0000-00-00'),
(32, '1', 'Diablo III: Reaper of Souls â€“ Ultimate Evil Edition', 1, '0000-00-00'),
(33, '1', 'Halo 5: Guardians', 1, '0000-00-00'),
(34, '1', 'Force Unleashed II', 1, '0000-00-00'),
(35, '1', 'RESIDENT EVIL 6', 1, '0000-00-00'),
(36, '1', 'Minecraft', 1, '0000-00-00'),
(37, '1', 'XCOM: Enemy Within', 1, '0000-00-00'),
(38, '1', 'Defiance', 1, '0000-00-00'),
(39, '1', 'D4: Dark Dreams Dont Die', 1, '0000-00-00'),
(40, '1', 'StarCraft II', 1, '0000-00-00'),
(41, '1', '', 1, '0000-00-00'),
(42, '1', 'BioShock Infinite', 1, '0000-00-00'),
(43, '1', 'Tales from the Borderlands', 1, '0000-00-00'),
(44, '1', 'Halo: Spartan Assault', 1, '0000-00-00'),
(45, '1', 'Dragon Age: Inquisition', 1, '0000-00-00'),
(46, '1', 'LEGO Marvel Super Heroes', 1, '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `gamejctplatform`
--

CREATE TABLE IF NOT EXISTS `gamejctplatform` (
  `GAMEjctPLATFORM_ID` int(10) NOT NULL AUTO_INCREMENT,
  `GAME_ID` int(10) NOT NULL,
  `PLATFORM_ID` int(10) NOT NULL,
  PRIMARY KEY (`GAMEjctPLATFORM_ID`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=45 ;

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
(44, 46, 1);

-- --------------------------------------------------------

--
-- Table structure for table `gamelevel`
--

CREATE TABLE IF NOT EXISTS `gamelevel` (
  `GAMELEVEL_ID` int(10) NOT NULL AUTO_INCREMENT,
  `GAME_ID` int(10) NOT NULL,
  `LEVELTYPE_ID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Text` text NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`GAMELEVEL_ID`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `gamelevel`
--

INSERT INTO `gamelevel` (`GAMELEVEL_ID`, `GAME_ID`, `LEVELTYPE_ID`, `Name`, `Text`, `DateAdded`) VALUES
(1, 3, 2, 'The Summoning Pits', '', '2014-11-18 21:25:28'),
(2, 17, 2, 'High Overseer Campbell', '', '2014-11-20 00:53:06'),
(3, 3, 2, 'The Dark Within', '', '2014-11-20 01:46:30'),
(4, 3, 2, 'A Stranger''s Call', '', '2014-11-23 15:43:33'),
(5, 14, 1, 'Halo 2: Cairo Station', '', '2014-11-23 17:10:42'),
(6, 14, 1, 'Halo 2: Outskirts', '', '2014-11-23 17:10:42'),
(7, 14, 1, 'Halo 2: Metropolis', '', '2014-11-23 17:11:55');

-- --------------------------------------------------------

--
-- Table structure for table `leveltype`
--

CREATE TABLE IF NOT EXISTS `leveltype` (
  `LEVELTYPE_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  PRIMARY KEY (`LEVELTYPE_ID`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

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

CREATE TABLE IF NOT EXISTS `platform` (
  `PLATFORM_ID` int(10) NOT NULL AUTO_INCREMENT,
  `FullName` varchar(255) NOT NULL,
  `ShortName` varchar(255) NOT NULL,
  `ReleaseDate` date NOT NULL,
  PRIMARY KEY (`PLATFORM_ID`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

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
(7, 'Windows Phone', 'WP', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE IF NOT EXISTS `user` (
  `USER_ID` int(100) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `adminlevel` int(10) NOT NULL,
  `playerLevel` int(10) NOT NULL,
  `playerExp` int(100) NOT NULL,
  PRIMARY KEY (`USER_ID`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`USER_ID`, `username`, `password`, `adminlevel`, `playerLevel`, `playerExp`) VALUES
(1, 'Burezaa', 'bla003', 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `useractivity`
--

CREATE TABLE IF NOT EXISTS `useractivity` (
  `USERACTIVITY_ID` int(10) NOT NULL AUTO_INCREMENT,
  `USER_ID` int(10) NOT NULL,
  `USERGAME_ID` int(10) NOT NULL,
  `TimeHour` int(10) NOT NULL,
  `TimeMin` int(10) NOT NULL,
  `Status` varchar(255) NOT NULL,
  `StartDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `EndDate` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `TotalTime` int(100) NOT NULL,
  `Live` bit(1) NOT NULL DEFAULT b'0',
  PRIMARY KEY (`USERACTIVITY_ID`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=112 ;

--
-- Dumping data for table `useractivity`
--

INSERT INTO `useractivity` (`USERACTIVITY_ID`, `USER_ID`, `USERGAME_ID`, `TimeHour`, `TimeMin`, `Status`, `StartDate`, `EndDate`, `TotalTime`, `Live`) VALUES
(1, 1, 1, 1, 0, '', '2014-11-10 20:56:55', '0000-00-00 00:00:00', 0, '0'),
(4, 1, 6, 0, 0, '', '2014-11-13 01:12:35', '2014-11-13 01:41:13', 0, '0'),
(5, 1, 6, 0, 0, '', '2014-11-13 23:02:00', '2014-11-13 23:11:00', 540, '0'),
(6, 1, 7, 0, 0, '', '2014-11-14 21:47:05', '2014-11-14 22:24:00', 3780, '0'),
(7, 1, 7, 0, 0, '', '2014-11-14 23:07:43', '2014-11-15 04:33:00', 19500, '0'),
(9, 1, 7, 0, 0, '', '2014-11-15 16:55:11', '2014-11-16 00:07:18', 25920, '0'),
(14, 1, 9, 2, 0, '', '2014-11-17 20:33:07', '2014-11-17 22:32:00', 7200, '0'),
(13, 1, 8, 0, 0, '', '2014-11-16 09:13:36', '2014-11-16 11:52:05', 9480, '0'),
(15, 1, 10, 0, 0, 'Elsewhere? High Chaos', '2014-11-18 23:06:53', '2014-11-19 00:32:07', 5114, '0'),
(16, 1, 10, 0, 0, 'At the Hound Pits Pub High Chaos', '2014-11-19 22:06:59', '2014-11-20 01:04:15', 10636, '0'),
(17, 1, 9, 0, 0, '', '2014-11-20 01:21:45', '2014-11-20 01:51:00', 1800, '0'),
(42, 1, 12, 2, 0, '', '2014-11-25 23:53:23', '2014-11-26 01:53:23', 7200, '0'),
(41, 1, 18, 0, 45, '', '2014-11-25 00:23:59', '2014-11-25 01:08:59', 2700, '0'),
(38, 1, 17, 3, 0, '', '2014-11-23 19:00:32', '2014-11-23 22:00:32', 10800, '0'),
(39, 1, 9, 1, 15, '', '2014-11-23 23:44:21', '2014-11-24 00:59:21', 4500, '0'),
(40, 1, 15, 1, 45, '', '2014-11-24 22:24:30', '2014-11-25 00:09:30', 6300, '0'),
(33, 1, 16, 2, 0, '', '2014-11-22 20:55:14', '0000-00-00 00:00:00', 7200, '0'),
(32, 1, 15, 9, 0, '', '2014-11-22 14:51:15', '0000-00-00 00:00:00', 32400, '0'),
(43, 1, 20, 0, 45, '', '2014-11-26 18:42:08', '2014-11-26 19:27:08', 2700, '0'),
(44, 1, 1, 2, 0, '', '2014-11-26 21:15:02', '2014-11-26 23:15:02', 7200, '0'),
(45, 1, 21, 3, 0, '', '2014-11-26 21:37:45', '2014-11-27 00:37:45', 10800, '0'),
(46, 1, 22, 0, 0, 'Level 8 Warrior\r\nKirkwall Lowtown', '2014-11-26 22:57:45', '2014-11-26 23:52:46', 3300, '0'),
(47, 1, 7, 0, 0, 'Level 15 Gunzerker\r\nPreparing for 1-41', '2014-11-28 19:24:01', '2014-11-28 21:02:50', 5929, '0'),
(48, 1, 23, 0, 0, 'Playing 2HG\r\nlocal at 15 life', '2014-11-29 00:37:55', '2014-11-29 02:26:29', 6514, '0'),
(49, 1, 15, 2, 30, '', '2014-11-29 14:43:50', '2014-11-29 17:13:50', 9000, '0'),
(50, 1, 19, 4, 0, '', '2014-11-30 11:22:40', '2014-11-30 15:22:40', 14400, '0'),
(51, 1, 9, 2, 0, '', '2014-11-30 23:45:52', '2014-12-01 01:45:52', 7200, '0'),
(52, 1, 24, 1, 30, '', '2014-12-01 22:42:46', '2014-12-02 00:12:46', 5400, '0'),
(53, 1, 15, 1, 15, '', '2014-12-02 01:07:10', '2014-12-02 02:22:10', 4500, '0'),
(54, 1, 25, 3, 0, '', '2014-12-03 00:58:35', '2014-12-03 03:58:35', 10800, '0'),
(55, 1, 26, 2, 30, '', '2014-12-04 20:29:51', '2014-12-04 22:59:51', 9000, '0'),
(56, 1, 16, 2, 0, '', '2014-12-04 23:41:38', '2014-12-05 01:41:38', 7200, '0'),
(57, 1, 25, 2, 0, '', '2014-12-06 00:57:42', '2014-12-06 02:57:42', 7200, '0'),
(58, 1, 9, 2, 0, '', '2014-12-06 09:56:46', '2014-12-06 11:56:46', 7200, '0'),
(59, 1, 15, 3, 45, '', '2014-12-06 14:55:22', '2014-12-06 18:40:22', 13500, '0'),
(60, 1, 25, 6, 0, '', '2014-12-07 15:01:48', '2014-12-07 21:01:48', 21600, '0'),
(61, 1, 15, 2, 15, '', '2014-12-07 15:02:07', '2014-12-07 17:17:07', 8100, '0'),
(62, 1, 27, 0, 0, 'Pottering in the main menu\r\nCurrently level 1', '2014-12-07 16:34:41', '2014-12-07 17:14:28', 2387, '0'),
(63, 1, 28, 0, 0, 'At the title screen', '2014-12-07 20:08:43', '2014-12-07 22:53:59', 9916, '0'),
(64, 1, 29, 1, 0, '', '2014-12-09 20:56:43', '2014-12-09 21:56:43', 3600, '0'),
(65, 1, 17, 1, 0, '', '2014-12-09 23:18:38', '2014-12-09 23:48:38', 3600, '0'),
(66, 1, 25, 5, 0, '', '2014-12-11 23:12:47', '2014-12-12 04:12:47', 18000, '0'),
(67, 1, 19, 10, 0, '', '2014-12-13 20:43:10', '2014-12-14 06:43:10', 36000, '0'),
(68, 1, 28, 0, 0, 'Enjoying the Golden Playhouse', '2014-12-14 06:01:04', '2014-12-14 10:01:58', 14454, '0'),
(69, 1, 21, 4, 0, '', '2014-12-14 13:58:40', '2014-12-14 17:58:40', 14400, '0'),
(70, 1, 16, 1, 0, '', '2014-12-14 13:58:59', '2014-12-14 14:58:59', 3600, '0'),
(71, 1, 9, 1, 0, '', '2014-12-14 16:00:48', '2014-12-14 17:00:48', 3600, '0'),
(72, 1, 20, 1, 0, '', '2014-12-16 20:10:44', '2014-12-16 21:10:44', 3600, '0'),
(73, 1, 22, 0, 0, 'Level 8 Warrior\r\nKirkwall Lowtown', '2014-12-16 22:34:31', '2014-12-17 01:08:55', 9264, '0'),
(74, 1, 12, 1, 0, '', '2014-12-20 12:55:29', '2014-12-20 13:55:29', 3600, '0'),
(75, 1, 28, 0, 0, 'Enjoying the Golden Playhouse', '2014-12-21 13:15:18', '2014-12-21 18:41:57', 19599, '0'),
(76, 1, 18, 2, 0, '', '2014-12-22 01:36:33', '2014-12-22 03:36:33', 7200, '0'),
(77, 1, 28, 0, 0, 'Enjoying the Golden Playhouse', '2014-12-24 19:33:37', '2014-12-25 00:59:18', 19541, '0'),
(78, 1, 25, 2, 0, '', '2014-12-24 19:33:55', '2014-12-24 21:33:55', 7200, '0'),
(79, 1, 9, 1, 0, '', '2014-12-29 19:57:10', '2014-12-29 20:57:10', 3600, '0'),
(80, 1, 19, 10, 0, '', '2014-12-31 12:24:25', '2014-12-31 22:24:25', 36000, '0'),
(81, 1, 25, 3, 0, '', '2014-12-31 12:24:59', '2014-12-31 15:24:59', 10800, '0'),
(82, 1, 30, 1, 0, '', '2014-12-31 12:28:34', '2014-12-31 13:28:34', 3600, '0'),
(83, 1, 22, 0, 0, 'Level 8 Warrior\r\nKirkwall Lowtown', '2015-01-01 13:01:28', '2015-01-01 17:26:54', 15926, '0'),
(84, 1, 31, 0, 0, 'Repelling all boarders.', '2015-01-02 16:34:13', '2015-01-02 20:19:06', 13493, '0'),
(85, 1, 25, 4, 0, '', '2015-01-02 20:20:01', '2015-01-03 00:20:01', 14400, '0'),
(86, 1, 32, 0, 0, 'Getting ready to play', '2015-01-02 21:44:09', '2015-01-03 04:12:19', 23290, '0'),
(87, 1, 33, 0, 0, 'In the menus', '2015-01-03 10:45:01', '2015-01-03 14:42:08', 14227, '0'),
(88, 1, 34, 0, 0, 'Single Player', '2015-01-03 17:21:38', '2015-01-04 00:41:10', 26372, '0'),
(89, 1, 32, 4, 0, '', '2015-01-04 18:19:49', '2015-01-04 22:19:49', 14400, '0'),
(90, 1, 35, 0, 0, 'In Menus', '2015-01-04 18:20:10', '2015-01-04 19:10:12', 3002, '0'),
(91, 1, 33, 2, 0, '', '2015-01-05 01:59:20', '2015-01-05 03:59:20', 7200, '0'),
(92, 1, 36, 2, 0, '', '2015-01-07 13:18:35', '2015-01-07 15:18:35', 7200, '0'),
(93, 1, 37, 3, 0, '', '2015-01-07 13:23:29', '2015-01-07 16:23:29', 10800, '0'),
(94, 1, 25, 3, 0, '', '2015-01-07 17:12:58', '2015-01-07 20:12:58', 10800, '0'),
(95, 1, 36, 2, 30, '', '2015-01-08 00:45:07', '2015-01-08 03:15:07', 9000, '0'),
(96, 1, 30, 1, 0, '', '2015-01-10 10:02:26', '2015-01-10 11:02:26', 3600, '0'),
(97, 1, 15, 5, 0, '', '2015-01-10 10:02:51', '2015-01-10 15:02:51', 18000, '0'),
(98, 1, 29, 3, 0, '', '2015-01-10 13:19:20', '2015-01-10 16:19:20', 10800, '0'),
(99, 1, 22, 0, 0, 'Level 9 Warrior\r\nDeep Roads', '2015-01-11 14:46:55', '2015-01-11 17:52:49', 11154, '0'),
(100, 1, 36, 2, 0, '', '2015-01-12 23:33:13', '2015-01-13 01:33:13', 7200, '0'),
(101, 1, 17, 2, 0, '', '2015-01-12 23:35:48', '2015-01-13 01:35:48', 7200, '0'),
(102, 1, 1, 2, 0, '', '2015-01-12 23:38:09', '2015-01-13 01:38:09', 7200, '0'),
(103, 1, 15, 3, 0, '', '2015-01-16 01:31:02', '2015-01-16 04:31:02', 10800, '0'),
(104, 1, 25, 3, 0, '', '2015-01-16 01:31:23', '2015-01-16 04:31:23', 10800, '0'),
(105, 1, 25, 2, 0, '', '2015-01-17 21:09:48', '2015-01-17 23:09:48', 7200, '0'),
(106, 1, 39, 0, 0, 'BioShock Infinite', '2015-01-18 02:34:52', '2015-01-18 02:35:44', 10800, '0'),
(107, 1, 41, 1, 0, '', '2015-01-19 04:05:32', '2015-01-19 05:05:32', 3600, '0'),
(108, 1, 40, 2, 0, '', '2015-01-19 04:05:45', '2015-01-19 06:05:45', 7200, '0'),
(109, 1, 15, 3, 0, '', '2015-01-24 21:05:17', '2015-01-25 00:05:17', 10800, '0'),
(110, 1, 34, 2, 0, '', '2015-01-24 21:05:29', '2015-01-24 23:05:29', 7200, '0'),
(111, 1, 42, 5, 0, '', '2015-02-07 13:16:39', '2015-02-07 18:16:39', 18000, '0');

-- --------------------------------------------------------

--
-- Table structure for table `usergame`
--

CREATE TABLE IF NOT EXISTS `usergame` (
  `USERGAME_ID` int(10) NOT NULL AUTO_INCREMENT,
  `USER_ID` int(10) NOT NULL,
  `GAME_ID` int(10) NOT NULL,
  `PLATFORM_ID` int(10) NOT NULL,
  `TimePlayed` int(100) NOT NULL DEFAULT '0',
  `DateAdded` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`USERGAME_ID`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=44 ;

--
-- Dumping data for table `usergame`
--

INSERT INTO `usergame` (`USERGAME_ID`, `USER_ID`, `GAME_ID`, `PLATFORM_ID`, `TimePlayed`, `DateAdded`) VALUES
(1, 1, 1, 1, 60, '0000-00-00 00:00:00'),
(9, 1, 3, 1, 0, '0000-00-00 00:00:00'),
(8, 1, 16, 2, 0, '0000-00-00 00:00:00'),
(7, 1, 15, 2, 0, '0000-00-00 00:00:00'),
(6, 1, 11, 2, 0, '0000-00-00 00:00:00'),
(10, 1, 17, 2, 0, '2014-11-18 23:06:52'),
(12, 1, 18, 1, 0, '2014-11-19 21:49:43'),
(16, 1, 20, 1, 0, '2014-11-22 20:53:28'),
(15, 1, 19, 3, 0, '2014-11-22 13:14:19'),
(17, 1, 14, 1, 0, '2014-11-23 15:54:01'),
(18, 1, 21, 1, 0, '2014-11-25 00:23:28'),
(19, 1, 22, 5, 0, '2014-11-26 18:40:10'),
(20, 1, 23, 7, 0, '2014-11-26 18:40:10'),
(21, 1, 24, 4, 0, '2014-11-26 21:36:56'),
(22, 1, 25, 2, 0, '2014-11-26 22:57:36'),
(23, 1, 26, 2, 0, '2014-11-29 00:37:52'),
(24, 1, 27, 1, 0, '2014-12-01 22:41:59'),
(25, 1, 28, 1, 0, '2014-12-03 00:58:06'),
(26, 1, 29, 1, 0, '2014-12-04 17:14:10'),
(27, 1, 30, 2, 0, '2014-12-07 16:34:30'),
(28, 1, 31, 2, 0, '2014-12-07 20:08:38'),
(29, 1, 32, 1, 0, '2014-12-09 20:55:38'),
(30, 1, 33, 1, 0, '2014-12-31 12:28:12'),
(31, 1, 34, 2, 0, '2015-01-02 16:34:08'),
(32, 1, 35, 2, 0, '2015-01-02 21:44:05'),
(33, 1, 36, 2, 0, '2015-01-03 10:44:58'),
(34, 1, 37, 2, 0, '2015-01-03 17:21:32'),
(35, 1, 38, 2, 0, '2015-01-04 18:19:52'),
(36, 1, 39, 1, 0, '2015-01-07 13:17:57'),
(37, 1, 40, 6, 0, '2015-01-07 13:22:45'),
(38, 1, 41, 2, 0, '2015-01-18 02:33:43'),
(39, 1, 42, 2, 0, '2015-01-18 02:34:48'),
(40, 1, 43, 1, 0, '2015-01-19 04:04:31'),
(41, 1, 44, 1, 0, '2015-01-19 04:05:18'),
(42, 1, 45, 1, 0, '2015-02-07 13:16:26'),
(43, 1, 46, 1, 0, '2015-04-21 20:48:02');

-- --------------------------------------------------------

--
-- Table structure for table `usergamelevel`
--

CREATE TABLE IF NOT EXISTS `usergamelevel` (
  `USERGAMELEVEL_ID` int(11) NOT NULL AUTO_INCREMENT,
  `USER_ID` int(11) NOT NULL,
  `GAMELEVEL_ID` int(11) NOT NULL,
  `USERACTIVITY_ID` int(11) NOT NULL,
  `NbKill` int(11) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`USERGAMELEVEL_ID`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

--
-- Dumping data for table `usergamelevel`
--

INSERT INTO `usergamelevel` (`USERGAMELEVEL_ID`, `USER_ID`, `GAMELEVEL_ID`, `USERACTIVITY_ID`, `NbKill`, `DateAdded`) VALUES
(1, 1, 1, 14, 24, '2014-11-18 21:34:30'),
(2, 1, 2, 16, 44, '2014-11-20 00:56:53'),
(3, 1, 3, 17, 34, '2014-11-20 01:49:06'),
(4, 1, 4, 17, 71, '2014-11-23 15:45:31'),
(8, 1, 7, 38, 115, '2014-11-23 19:08:54'),
(7, 1, 6, 38, 98, '2014-11-23 19:08:29');
