-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 09 أكتوبر 2024 الساعة 23:42
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `excusesystem`
--

-- --------------------------------------------------------

--
-- بنية الجدول `contactus`
--

CREATE TABLE `contactus` (
  `ID_Message` int(11) NOT NULL,
  `NameContactUs` varchar(100) NOT NULL,
  `EmailContactUs` varchar(100) NOT NULL,
  `MessageContactUs` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `execusesstudent`
--

CREATE TABLE `execusesstudent` (
  `ID_ExecusesStudent` int(11) NOT NULL,
  `ID_Student` int(11) NOT NULL,
  `ID_FacultyMember` int(11) NOT NULL,
  `is_range` tinyint(1) NOT NULL DEFAULT 0,
  `DateFrom` date NOT NULL,
  `DateTo` date NOT NULL,
  `ExecuseState` enum('Pending','Approved','Rejected') NOT NULL,
  `URL_Execuse` varchar(255) DEFAULT NULL,
  `Note` text DEFAULT NULL,
  `NoteFacultyMember` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `facultymember`
--

CREATE TABLE `facultymember` (
  `ID_FacultyMember` int(11) NOT NULL,
  `NameFacultyMember` varchar(100) NOT NULL,
  `EmailFacultyMember` varchar(100) NOT NULL,
  `PasswordFacultyMember` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `student`
--

CREATE TABLE `student` (
  `ID_Student` int(11) NOT NULL,
  `SSN_Student` varchar(20) NOT NULL,
  `NameStudent` varchar(100) NOT NULL,
  `EmailStudent` varchar(100) NOT NULL,
  `PasswordStudent` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`ID_Message`);

--
-- Indexes for table `execusesstudent`
--
ALTER TABLE `execusesstudent`
  ADD PRIMARY KEY (`ID_ExecusesStudent`),
  ADD KEY `FK_Student` (`ID_Student`),
  ADD KEY `FK_FacultyMember` (`ID_FacultyMember`);

--
-- Indexes for table `facultymember`
--
ALTER TABLE `facultymember`
  ADD PRIMARY KEY (`ID_FacultyMember`),
  ADD UNIQUE KEY `EmailFacultyMember` (`EmailFacultyMember`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`ID_Student`),
  ADD UNIQUE KEY `SSN_Student` (`SSN_Student`),
  ADD UNIQUE KEY `EmailStudent` (`EmailStudent`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `ID_Message` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `execusesstudent`
--
ALTER TABLE `execusesstudent`
  MODIFY `ID_ExecusesStudent` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `facultymember`
--
ALTER TABLE `facultymember`
  MODIFY `ID_FacultyMember` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `ID_Student` int(11) NOT NULL AUTO_INCREMENT;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `execusesstudent`
--
ALTER TABLE `execusesstudent`
  ADD CONSTRAINT `FK_FacultyMember` FOREIGN KEY (`ID_FacultyMember`) REFERENCES `facultymember` (`ID_FacultyMember`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_Student` FOREIGN KEY (`ID_Student`) REFERENCES `student` (`ID_Student`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
