-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 09, 2025 at 09:12 PM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `id19921174_biddingsystemdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `adloginfo`
--

CREATE TABLE `adloginfo` (
  `ip` varchar(30) NOT NULL,
  `browser` varchar(70) NOT NULL,
  `date` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `adloginfo`
--

INSERT INTO `adloginfo` (`ip`, `browser`, `date`) VALUES
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-25 22:55:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-30 08:42:20'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-30 13:36:32'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-30 19:59:33'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-30 21:27:45'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:36:46'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:38:55'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:39:12'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:57:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:57:18'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:58:04'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 16:10:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 10:23:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 20:46:16'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 23:15:10'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-02 18:09:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-03 18:06:55'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-04 12:43:38'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-04 15:49:09'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-05 12:10:29'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-05 13:30:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 13:01:05'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 15:15:26'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 23:24:51'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-09 14:04:43'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-11 19:17:57'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-13 10:48:27'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-14 13:57:53'),
('127.0.0.1', 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.9.1.5) Gecko/2009', '2011-09-15 10:37:43'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-15 15:32:48'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 08:35:57'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 16:14:15'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 19:29:28'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 10:14:21'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 12:55:08'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 15:58:06'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.1 (KHTML, like Gecko) Chr', '2011-09-17 16:52:28'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:16:53'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:42:05'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:45:51'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 01:57:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 14:14:30'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 14:54:20'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 00:46:14'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 05:46:58'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 09:39:49'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 19:01:15'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-21 11:37:50'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-21 20:52:07'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-02 02:31:31'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-16 22:01:26'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 14:35:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 18:27:32'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 21:38:22'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-21 02:00:54'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; WOW64; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-23 14:04:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-12-02 08:54:19'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:00:34'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:11:17'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:47:08'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:51:06'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-25 22:55:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-30 08:42:20'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-30 13:36:32'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-30 19:59:33'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-30 21:27:45'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:36:46'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:38:55'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:39:12'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:57:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:57:18'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:58:04'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 16:10:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 10:23:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 20:46:16'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 23:15:10'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-02 18:09:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-03 18:06:55'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-04 12:43:38'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-04 15:49:09'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-05 12:10:29'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-05 13:30:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 13:01:05'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 15:15:26'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 23:24:51'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-09 14:04:43'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-11 19:17:57'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-13 10:48:27'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-14 13:57:53'),
('127.0.0.1', 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.9.1.5) Gecko/2009', '2011-09-15 10:37:43'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-15 15:32:48'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 08:35:57'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 16:14:15'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 19:29:28'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 10:14:21'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 12:55:08'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 15:58:06'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.1 (KHTML, like Gecko) Chr', '2011-09-17 16:52:28'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:16:53'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:42:05'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:45:51'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 01:57:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 14:14:30'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 14:54:20'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 00:46:14'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 05:46:58'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 09:39:49'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 19:01:15'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-21 11:37:50'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-21 20:52:07'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-02 02:31:31'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-16 22:01:26'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 14:35:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 18:27:32'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 21:38:22'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-21 02:00:54'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; WOW64; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-23 14:04:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-12-02 08:54:19'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:00:34'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:11:17'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:47:08'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 23:02:05'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 23:07:29'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, l', '2022-11-08 10:42:06'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-25 22:55:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-30 08:42:20'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-30 13:36:32'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-30 19:59:33'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-30 21:27:45'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:36:46'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:38:55'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:39:12'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:57:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:57:18'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:58:04'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 16:10:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 10:23:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 20:46:16'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 23:15:10'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-02 18:09:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-03 18:06:55'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-04 12:43:38'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-04 15:49:09'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-05 12:10:29'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-05 13:30:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 13:01:05'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 15:15:26'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 23:24:51'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-09 14:04:43'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-11 19:17:57'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-13 10:48:27'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-14 13:57:53'),
('127.0.0.1', 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.9.1.5) Gecko/2009', '2011-09-15 10:37:43'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-15 15:32:48'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 08:35:57'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 16:14:15'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 19:29:28'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 10:14:21'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 12:55:08'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 15:58:06'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.1 (KHTML, like Gecko) Chr', '2011-09-17 16:52:28'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:16:53'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:42:05'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:45:51'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 01:57:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 14:14:30'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 14:54:20'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 00:46:14'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 05:46:58'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 09:39:49'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 19:01:15'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-21 11:37:50'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-21 20:52:07'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-02 02:31:31'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-16 22:01:26'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 14:35:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 18:27:32'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 21:38:22'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-21 02:00:54'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; WOW64; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-23 14:04:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-12-02 08:54:19'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:00:34'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:11:17'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:47:08'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:51:06'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-25 22:55:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-30 08:42:20'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; r', '2011-08-30 13:36:32'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-30 19:59:33'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-30 21:27:45'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:36:46'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:38:55'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 12:39:12'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:57:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:57:18'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 15:58:04'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-08-31 16:10:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 10:23:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 20:46:16'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-01 23:15:10'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-02 18:09:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-03 18:06:55'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-04 12:43:38'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-04 15:49:09'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-05 12:10:29'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-05 13:30:02'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 13:01:05'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 15:15:26'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-07 23:24:51'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-09 14:04:43'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-11 19:17:57'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-13 10:48:27'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-14 13:57:53'),
('127.0.0.1', 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.9.1.5) Gecko/2009', '2011-09-15 10:37:43'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-15 15:32:48'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 08:35:57'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 16:14:15'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-16 19:29:28'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 10:14:21'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 12:55:08'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:7.0) Gecko/20100101 Firefox/7.0', '2011-09-17 15:58:06'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/535.1 (KHTML, like Gecko) Chr', '2011-09-17 16:52:28'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:16:53'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:42:05'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-18 19:45:51'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 01:57:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 14:14:30'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-19 14:54:20'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 00:46:14'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 05:46:58'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 09:39:49'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-09-20 19:01:15'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-21 11:37:50'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-09-21 20:52:07'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-02 02:31:31'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-16 22:01:26'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 14:35:23'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 18:27:32'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-20 21:38:22'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-21 02:00:54'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; WOW64; rv:6.0) Gecko/20100101 Firefox/6.0', '2011-10-23 14:04:03'),
('127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefox/6.0.2', '2011-12-02 08:54:19'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:00:34'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:11:17'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 22:47:08'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 23:02:05'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Fire', '2018-10-11 23:07:29'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, l', '2022-11-08 10:42:06');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `password`) VALUES
('admin', 'admin'),
('admin', 'admin'),
('admin', 'admin'),
('admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `bidreport`
--

CREATE TABLE `bidreport` (
  `bidid` int(11) NOT NULL,
  `productid` int(11) NOT NULL,
  `bidder` varchar(60) NOT NULL,
  `biddatetime` varchar(60) NOT NULL,
  `bidamount` int(11) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bidreport`
--

INSERT INTO `bidreport` (`bidid`, `productid`, `bidder`, `biddatetime`, `bidamount`, `status`) VALUES
(49, 31, '27', '2022-11-14 09:51:25', 200, 0),
(50, 31, '27', '2022-11-14 09:53:48', 5000000, 0),
(51, 47, '27', '2023-01-05 08:41:54', 11222346, 0),
(52, 48, '37', '2023-09-18 04:10:58', 123123123, 0),
(53, 47, '37', '2024-03-21 06:37:51', 112223464, 0),
(54, 50, '43', '2024-04-05 04:49:34', 234234234, 0),
(55, 35, '44', '2024-04-05 05:09:47', 100000000, 0),
(56, 54, '45', '2024-04-12 13:45:55', 100, 0);

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `file_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `uploaded_on` datetime NOT NULL,
  `status` enum('1','0') COLLATE utf8_unicode_ci NOT NULL DEFAULT '1',
  `pro_id` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `file_name`, `uploaded_on`, `status`, `pro_id`) VALUES
(12, 'provirar3.jpg', '2022-11-11 17:01:04', '1', 44),
(13, 'provirar2.jpg', '2022-11-11 17:01:04', '1', 44),
(14, 'provirar.jpg', '2022-11-11 17:01:04', '1', 44),
(15, 'phone.png', '2022-11-12 21:34:15', '1', 45),
(16, 'v2_14.png', '2022-11-12 21:34:15', '1', 45),
(17, 'v2_34.png', '2022-11-12 21:34:15', '1', 45),
(18, 'view.png', '2022-11-12 21:34:15', '1', 45),
(19, 'hjh.jpg', '2023-01-05 08:00:04', '1', 46),
(20, 'hjh.jpg', '2023-01-05 08:07:32', '1', 47),
(21, 'Screenshot 2023-09-14 112833.png', '2023-09-18 04:09:31', '1', 48),
(22, 'istockphoto-1319269543-612x612.jpg', '2023-10-17 07:21:11', '1', 49),
(23, 'Screenshot 2023-04-28 153342.png', '2024-03-22 09:21:12', '1', 50),
(24, 'RobloxScreenShot20231231_163605156.png', '2024-04-12 13:39:00', '1', 52),
(25, 'property2.jpg', '2024-04-12 13:42:01', '1', 53),
(26, '3bhk2.jpg', '2024-04-12 13:45:07', '1', 54);

-- --------------------------------------------------------

--
-- Table structure for table `login_info`
--

CREATE TABLE `login_info` (
  `memberid` int(11) NOT NULL,
  `ip` varchar(30) NOT NULL,
  `browser` varchar(60) NOT NULL,
  `date` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login_info`
--

INSERT INTO `login_info` (`memberid`, `ip`, `browser`, `date`) VALUES
(1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefo', '2011-09-20 19:29:42'),
(1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 6.1; rv:6.0.2) Gecko/20100101 Firefo', '2011-09-20 19:29:42');

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `memberid` int(11) NOT NULL,
  `firstname` varchar(30) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `userid` varchar(20) DEFAULT NULL,
  `password` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `contactno` int(11) NOT NULL,
  `birthdate` varchar(30) NOT NULL,
  `address` varchar(160) NOT NULL,
  `verification` varchar(5) DEFAULT 'no',
  `memberimg` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`memberid`, `firstname`, `gender`, `userid`, `password`, `email`, `contactno`, `birthdate`, `address`, `verification`, `memberimg`) VALUES
(45, 'Harsh Yeram', 'male', NULL, '1234567890', 'harsh@gmail.com', 987654321, '2024-04-12', 'at post parule tal vengurla', 'no', 'default.jpg'),
(46, 'YASH MHADDALKAR', 'male', NULL, '1234', 'yash@gmail.com', 2147483647, '2024-04-14', 'Mulund (West), mumbai', 'no', 'default.jpg'),
(47, 'NEERAJ BHARAMBE', 'male', NULL, '5678', 'neeraj@gmail.com', 1234567890, '2024-04-14', 'Kalyan, Thane', 'no', 'default.jpg'),
(48, 'SHIVAM SHINGADE', 'male', NULL, '4321', 'shivam@gmail.com', 2147483647, '2024-04-14', 'Badalapur, Thane', 'no', 'default.jpg'),
(49, 'k b', 'm', NULL, '123', 'abc@abc.in', 25, '2024-04-28', 'Badalapur, Thane', 'no', 'default.jpg'),
(50, 'Harsh Yeram', 'male', NULL, '123456', 'harsh@gmail.com', 876543210, '2025-06-10', 'at post parule tal vengurla', 'no', 'default.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `msgnotifs`
--

CREATE TABLE `msgnotifs` (
  `msgnotifsid` int(11) NOT NULL,
  `toid` varchar(11) NOT NULL,
  `fromid` varchar(11) NOT NULL,
  `msgnotif` varchar(300) NOT NULL,
  `datecreated` varchar(60) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `msgnotifs`
--

INSERT INTO `msgnotifs` (`msgnotifsid`, `toid`, `fromid`, `msgnotif`, `datecreated`, `status`) VALUES
(1, 'admin', '1', 'bwahahahahaha', 'ddfdfdfdfdf', 1),
(2, 'admin', '1', 'dsfsdfdsfdsfdsfds', '', 1),
(3, 'admin', '1', 'tinarso. . indi na ko kabalo sang hilimuon', '09-9977=098', 1);

-- --------------------------------------------------------

--
-- Table structure for table `needtopay`
--

CREATE TABLE `needtopay` (
  `needtopayid` int(11) NOT NULL,
  `memberid` int(11) NOT NULL,
  `productid` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `payment` int(11) NOT NULL,
  `declined` int(11) NOT NULL,
  `dateadded` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `needtopay`
--

INSERT INTO `needtopay` (`needtopayid`, `memberid`, `productid`, `status`, `payment`, `declined`, `dateadded`) VALUES
(267, 16, 2, 0, 1000, 0, '2011-10-20 20:21:52'),
(268, 2, 2, 0, 55555555, 0, '2011-10-20 20:21:54');

-- --------------------------------------------------------

--
-- Table structure for table `pcategories`
--

CREATE TABLE `pcategories` (
  `categoryid` int(11) NOT NULL,
  `categoryname` varchar(50) NOT NULL,
  `catimage` varchar(100) NOT NULL,
  `categorydes` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pcategories`
--

INSERT INTO `pcategories` (`categoryid`, `categoryname`, `catimage`, `categorydes`) VALUES
(9, 'Laptop Computers', 'p2.gif', ''),
(10, 'Cellphones', 'phone4.jpg', ''),
(11, 'Computer Accessories', 'index1111.jpg', ''),
(12, 'Desktop Computers', 'index.jpg', ''),
(13, 'Jewelries', 'jewelries.jpg', ''),
(14, 'Camera', 'http _cdn.cnn.com_cnnnext_dam_assets_170224172523-mojito.jpg', '');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `productid` int(11) NOT NULL,
  `prodname` varchar(30) NOT NULL,
  `categoryid` varchar(11) NOT NULL,
  `prodescription` varchar(300) NOT NULL,
  `startingbid` int(11) NOT NULL,
  `prodimage` varchar(100) NOT NULL,
  `regularprice` int(11) NOT NULL,
  `dateposted` date NOT NULL,
  `duedate` date NOT NULL,
  `status` varchar(155) NOT NULL,
  `sellername` varchar(30) NOT NULL,
  `sellerpayaccount` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`productid`, `prodname`, `categoryid`, `prodescription`, `startingbid`, `prodimage`, `regularprice`, `dateposted`, `duedate`, `status`, `sellername`, `sellerpayaccount`) VALUES
(32, 'Banglow 5 BHK', '2', 'Premium Location, Luxury Lifestyle, Extra spacious Residency', 15000000, 'property2.jpg', 30000000, '2022-10-31', '2024-07-11', 'Hot Offer', 'Veena Developers', 'Credit Card, Debit Card, UPI'),
(33, '3 BHK JUHU Beach ', '3', 'Sea facing apartment, Lavish Rooftop, Mesmerizing view.', 7500000, 'property3.jpg', 150000000, '2022-10-31', '2024-08-24', 'Sold', 'Omkar Realtors and Developers', 'Credit Card, Debit Card, UPI'),
(34, 'Deluxe Bangalow', '4', '3000 Sq Ft of Bungalow area, Comes with massive pool', 2750000, 'property4.jpeg', 70000000, '2022-10-31', '2024-07-04', 'Active, Hot Offer', 'Vaibhav Property Consultancy', 'Credit Card, Debit Card, UPI'),
(35, 'Land for Sale', '5', 'Close proximity to highway,', 1230000, 'property5.jpeg', 12000000, '2022-10-31', '2024-10-31', 'New Offer', 'Mahindra Landspaces', 'Credit Card, Debit Card, UPI'),
(36, 'land bidding', '6', 'Agriculture Land\r\nGujarat,Wheat Land', 500000, 'property6.jpg', 2000000, '2022-10-31', '2024-10-31', 'Active, New Offer', 'Godrej Properties', 'Credit Card, Debit Card, UPI'),
(44, ' 2 BHK Apartment in Kanjurmarg', '0', 'Very Pleasing Site', 175000, 'property.jpg', 0, '2022-11-11', '2024-01-25', '0', 'NeerajDEvelopers', ''),
(47, 'Rahul Heights', ' 2BHK', 'Greenery with garden,playground', 1245565, 'hjh.jpg', 123456, '2023-01-05', '2024-02-05', '0', 'Rahul', 'cash,bank,Cheque');

-- --------------------------------------------------------

--
-- Table structure for table `secretquestions`
--

CREATE TABLE `secretquestions` (
  `memberid` int(11) NOT NULL,
  `question` varchar(60) NOT NULL,
  `answer` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `secretquestions`
--

INSERT INTO `secretquestions` (`memberid`, `question`, `answer`) VALUES
(2, 'Am I Gorgeous?', 'Am I Gorgeous?'),
(3, 'Am I Gorgeous?', ''),
(4, 'Am I Gorgeous?', 'Your Secret Answer:'),
(5, 'Pick a Security Question', 'Your Secret Answer:'),
(6, '', ''),
(7, 'Pick a Security Question', 'Your Secret Answer:'),
(8, 'Pick a Security Question', 'Your Secret Answer:'),
(9, 'Pick a Security Question', 'Your Secret Answer:'),
(10, 'Am I Gorgeous?', 'dfdghfghtht'),
(11, 'Pick a Security Question', 'Your Secret Answer:'),
(13, 'Am I Gorgeous?', 'te4'),
(14, 'Am I Gorgeous?', 'te4'),
(0, 'Am I Gorgeous?', 'vfv'),
(0, 'Pick a Security Question', 'Your Secret Answer:'),
(15, 'Am I Gorgeous?', 'yes'),
(16, 'Am I Gorgeous?', 'yezzz'),
(6, 'Pick a Security Question', 'Your Secret Answer:'),
(18, 'Am I Gorgeous?', 'yezzz'),
(17, 'Am I Gorgeous?', 'yezzz'),
(19, 'Am I Gorgeous?', '12121'),
(20, 'Am I Gorgeous?', '234234234'),
(21, 'Name of my Pet?', 'Tony'),
(22, 'Name of my Pet?', 'Tony'),
(22, 'Name of my Pet?', 'Tony'),
(22, 'Name of my Pet?', 'tony'),
(2, 'Am I Gorgeous?', 'Am I Gorgeous?'),
(3, 'Am I Gorgeous?', ''),
(4, 'Am I Gorgeous?', 'Your Secret Answer:'),
(5, 'Pick a Security Question', 'Your Secret Answer:'),
(6, '', ''),
(7, 'Pick a Security Question', 'Your Secret Answer:'),
(8, 'Pick a Security Question', 'Your Secret Answer:'),
(9, 'Pick a Security Question', 'Your Secret Answer:'),
(10, 'Am I Gorgeous?', 'dfdghfghtht'),
(11, 'Pick a Security Question', 'Your Secret Answer:'),
(13, 'Am I Gorgeous?', 'te4'),
(14, 'Am I Gorgeous?', 'te4'),
(0, 'Am I Gorgeous?', 'vfv'),
(0, 'Pick a Security Question', 'Your Secret Answer:'),
(15, 'Am I Gorgeous?', 'yes'),
(16, 'Am I Gorgeous?', 'yezzz'),
(6, 'Pick a Security Question', 'Your Secret Answer:'),
(18, 'Am I Gorgeous?', 'yezzz'),
(17, 'Am I Gorgeous?', 'yezzz'),
(19, 'Am I Gorgeous?', '12121'),
(20, 'Am I Gorgeous?', '234234234'),
(21, 'Name of my Pet?', 'Tony'),
(22, 'Name of my Pet?', 'Tony'),
(22, 'Name of my Pet?', 'Tony'),
(22, 'Name of my Pet?', 'tony');

-- --------------------------------------------------------

--
-- Table structure for table `usermsg`
--

CREATE TABLE `usermsg` (
  `ID` int(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `usermsg`
--

INSERT INTO `usermsg` (`ID`, `name`, `email`, `message`) VALUES
(1, '', '', ''),
(2, 'anurag', 'anuragma807@gmail.com', 'helu helu '),
(3, 'anurag', 'anuragma807@gmail.com', 'helu helu '),
(4, 'anurag', 'anuragma807@gmail.com', 'helu helu '),
(5, 'anurag', 'anuragma807@gmail.com', 'Helo i am anurag'),
(6, 'anurag', 'anuragma807@gmail.com', 'Helo i am anurag'),
(7, 'Harsh Yeram', 'harsh@gmail.com', 'test');

-- --------------------------------------------------------

--
-- Table structure for table `watchlist`
--

CREATE TABLE `watchlist` (
  `memberid` int(11) NOT NULL,
  `productid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `watchlist`
--

INSERT INTO `watchlist` (`memberid`, `productid`) VALUES
(1, 2),
(1, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bidreport`
--
ALTER TABLE `bidreport`
  ADD PRIMARY KEY (`bidid`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`memberid`);

--
-- Indexes for table `msgnotifs`
--
ALTER TABLE `msgnotifs`
  ADD PRIMARY KEY (`msgnotifsid`);

--
-- Indexes for table `needtopay`
--
ALTER TABLE `needtopay`
  ADD PRIMARY KEY (`needtopayid`);

--
-- Indexes for table `pcategories`
--
ALTER TABLE `pcategories`
  ADD PRIMARY KEY (`categoryid`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`productid`);

--
-- Indexes for table `usermsg`
--
ALTER TABLE `usermsg`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bidreport`
--
ALTER TABLE `bidreport`
  MODIFY `bidid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `memberid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `msgnotifs`
--
ALTER TABLE `msgnotifs`
  MODIFY `msgnotifsid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `needtopay`
--
ALTER TABLE `needtopay`
  MODIFY `needtopayid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=269;

--
-- AUTO_INCREMENT for table `pcategories`
--
ALTER TABLE `pcategories`
  MODIFY `categoryid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `productid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `usermsg`
--
ALTER TABLE `usermsg`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
