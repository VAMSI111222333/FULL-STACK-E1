-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 18, 2026 at 02:48 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `task6`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `account_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `balance` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`account_id`, `name`, `balance`) VALUES
(1, 'Karthik', 7500.00),
(2, 'keshava', 5000.00);

--
-- Triggers `accounts`
--
DELIMITER $$
CREATE TRIGGER `after_account_insert` AFTER INSERT ON `accounts` FOR EACH ROW BEGIN
INSERT INTO account_logs(account_id,action_type,new_balance)
VALUES (NEW.account_id,'INSERT',NEW.balance);
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_account_update` AFTER UPDATE ON `accounts` FOR EACH ROW BEGIN
INSERT INTO account_logs(account_id,action_type,old_balance,new_balance)
VALUES (NEW.account_id,'UPDATE',OLD.balance,NEW.balance);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `account_logs`
--

CREATE TABLE `account_logs` (
  `log_id` int(11) NOT NULL,
  `account_id` int(11) DEFAULT NULL,
  `action_type` varchar(50) DEFAULT NULL,
  `old_balance` decimal(10,2) DEFAULT NULL,
  `new_balance` decimal(10,2) DEFAULT NULL,
  `log_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account_logs`
--

INSERT INTO `account_logs` (`log_id`, `account_id`, `action_type`, `old_balance`, `new_balance`, `log_time`) VALUES
(1, 1, 'INSERT', NULL, 10000.00, '2026-03-18 13:36:11'),
(2, 1, 'UPDATE', 10000.00, 8000.00, '2026-03-18 13:36:19'),
(3, 1, 'UPDATE', 8000.00, 7500.00, '2026-03-18 13:40:55'),
(4, 1, 'UPDATE', 7500.00, 7000.00, '2026-03-18 13:44:47'),
(5, 1, 'UPDATE', 7000.00, 7500.00, '2026-03-18 13:45:44'),
(6, 2, 'INSERT', NULL, 5000.00, '2026-03-18 13:47:08');

-- --------------------------------------------------------

--
-- Stand-in structure for view `daily_activity`
-- (See below for the actual view)
--
CREATE TABLE `daily_activity` (
`date` date
,`total_transactions` bigint(21)
,`net_change` decimal(33,2)
);

-- --------------------------------------------------------

--
-- Structure for view `daily_activity`
--
DROP TABLE IF EXISTS `daily_activity`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `daily_activity`  AS SELECT cast(`account_logs`.`log_time` as date) AS `date`, count(0) AS `total_transactions`, sum(`account_logs`.`new_balance` - ifnull(`account_logs`.`old_balance`,0)) AS `net_change` FROM `account_logs` GROUP BY cast(`account_logs`.`log_time` as date) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`account_id`);

--
-- Indexes for table `account_logs`
--
ALTER TABLE `account_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `account_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `account_logs`
--
ALTER TABLE `account_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
