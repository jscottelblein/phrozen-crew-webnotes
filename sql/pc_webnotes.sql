-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mariadb:3306
-- Generation Time: May 22, 2026 at 01:09 AM
-- Server version: 12.2.2-MariaDB-ubu2404-log
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pc_webnotes`
--

-- --------------------------------------------------------

--
-- Table structure for table `maillists`
--

CREATE TABLE `maillists` (
  `groupname` char(64) NOT NULL DEFAULT '',
  `uflag` char(1) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Dumping data for table `maillists`
--

INSERT INTO `maillists` (`groupname`, `uflag`) VALUES
('All Members', '1'),
('AWOL/MiA', 'X'),
('Coding Division', 'C'),
('Council Members', 'A'),
('Cracking Division', 'B'),
('Distro Division', 'D'),
('IRC Division', 'E'),
('temp group', 'T'),
('Testing Division', 'F');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `MSGTO` varchar(254) NOT NULL DEFAULT '',
  `MSGFROM` varchar(24) NOT NULL DEFAULT '',
  `DATE` varchar(40) NOT NULL DEFAULT '',
  `message` text NOT NULL,
  `FLAGS` varchar(10) NOT NULL DEFAULT '',
  `msgid` varchar(40) NOT NULL DEFAULT '0',
  `ldate` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`MSGTO`, `MSGFROM`, `DATE`, `message`, `FLAGS`, `msgid`, `ldate`) VALUES
('admin', 'admin', 'May. 22nd, 2026 00:30', 'Remember, the original Weazel/Antileon code was *extremely* insecure, basic, and frankly n00bish; I\'ve gone through and made it much more secure than it originally was, however, it\'s still in a very unfinished state as you will quickly see, so use it as your launching pad to build upon (if interested), though I suspect there are much more advanced apps already out there that do the same thing.\r\n\r\nHistory:\r\n\r\nThis little messaging app was just starting to be built and used when I left in early 2001. At the time it wasn\'t used that much as we had several other methods of communication. I personally hated it because everyone just sent mass messages to everyone else which is basically the same as just talking in IRC or even the bulletin board we were using, but we played along for the fuck of it.\r\n\r\nAnyway,\r\nHave fun with it!\r\n\r\nThE STaRDoGG CHaMPioN 5/22/2026', '1', '5dd02343815198b0d4e6b98f70b39389', 1779427815);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` char(24) NOT NULL DEFAULT '',
  `password` varchar(255) NOT NULL,
  `flags` char(40) NOT NULL DEFAULT '1',
  `email` char(60) NOT NULL DEFAULT '',
  `icq` char(30) NOT NULL DEFAULT '',
  `loginnr` int(11) NOT NULL DEFAULT 0,
  `awaymsg` char(255) NOT NULL DEFAULT '',
  `logindate` int(11) NOT NULL DEFAULT 0,
  `name` char(40) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `password`, `flags`, `email`, `icq`, `loginnr`, `awaymsg`, `logindate`, `name`) VALUES
('admin', '$2y$12$/ftC/6/QSUBkKc5U2mncGeGrZP.syrpVHhKL.ZgyGcsvc8R71a/SW', '01XCABDETF', 'none@phrozencrew.com', '', 49, 'Don\'t forget to change ur user credentials', 982053452, 'Admin');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `owner` varchar(30) NOT NULL DEFAULT '',
  `question` varchar(255) NOT NULL DEFAULT '',
  `options` text NOT NULL,
  `results` text NOT NULL,
  `flags` varchar(10) NOT NULL DEFAULT '',
  `id` varchar(40) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `maillists`
--
ALTER TABLE `maillists`
  ADD UNIQUE KEY `groupname_2` (`groupname`),
  ADD KEY `username` (`groupname`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`msgid`),
  ADD UNIQUE KEY `MSGID_2` (`msgid`),
  ADD KEY `MSGID` (`msgid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD UNIQUE KEY `username_2` (`username`),
  ADD KEY `username` (`username`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
