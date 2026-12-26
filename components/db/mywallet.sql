-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 26, 2026 at 09:39 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mywallet`
--
CREATE DATABASE IF NOT EXISTS `mywallet` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `mywallet`;

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

DROP TABLE IF EXISTS `account`;
CREATE TABLE IF NOT EXISTS `account` (
  `Id_account` int NOT NULL AUTO_INCREMENT,
  `Reserve` decimal(10,2) NOT NULL,
  `Mvola` decimal(10,2) NOT NULL,
  `Buses` decimal(10,2) NOT NULL,
  `Lunches` decimal(10,2) NOT NULL,
  `Snacks` decimal(10,2) NOT NULL,
  `Barber` decimal(10,2) NOT NULL,
  `Laundry` decimal(10,2) NOT NULL,
  `Cash` decimal(10,2) NOT NULL,
  PRIMARY KEY (`Id_account`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `record`
--

DROP TABLE IF EXISTS `record`;
CREATE TABLE IF NOT EXISTS `record` (
  `Id_record` int NOT NULL AUTO_INCREMENT,
  `Amount` decimal(10,0) NOT NULL,
  `Date_action` date NOT NULL,
  `Description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `Account_decreased` int DEFAULT NULL,
  `Account_benefical` int DEFAULT NULL,
  PRIMARY KEY (`Id_record`),
  KEY `Account_decreased` (`Account_decreased`),
  KEY `Account_benefical` (`Account_benefical`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
