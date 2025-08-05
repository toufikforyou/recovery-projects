-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 06, 2021 at 10:23 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `network`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `ID` int(11) NOT NULL,
  `VILLAGE_ID` int(11) NOT NULL,
  `DIVISION` varchar(255) NOT NULL,
  `ZILA` varchar(255) NOT NULL,
  `UPAZILA` varchar(255) NOT NULL,
  `UNION_NAME` varchar(255) NOT NULL,
  `VILLAGE` varchar(255) NOT NULL,
  `POST_CODE` int(11) NOT NULL,
  `CREATE_DATE` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `ID` int(11) NOT NULL,
  `ADMIN_ID` int(11) NOT NULL,
  `MOBAIL` int(11) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `ADMIN` int(11) NOT NULL,
  `NAME` varchar(255) NOT NULL,
  `FATHER` varchar(255) NOT NULL,
  `MOTHER` varchar(255) NOT NULL,
  `VILLAGE` int(11) NOT NULL,
  `DATE_BIRTH` date NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `ACCOUNT` int(11) NOT NULL DEFAULT 1,
  `PROFILE` varchar(255) NOT NULL DEFAULT 'avater.png',
  `ADDED_BY` int(11) NOT NULL,
  `CREATE_DATE` timestamp NOT NULL DEFAULT current_timestamp(),
  `UPDATE_DATE` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`ID`, `ADMIN_ID`, `MOBAIL`, `EMAIL`, `ADMIN`, `NAME`, `FATHER`, `MOTHER`, `VILLAGE`, `DATE_BIRTH`, `PASSWORD`, `ACCOUNT`, `PROFILE`, `ADDED_BY`, `CREATE_DATE`, `UPDATE_DATE`) VALUES
(1, 100000, 1799192526, 'toufik2787@gmail.com', 1, 'তৌফিক হাসান', '', '', 0, '2004-10-18', '$2y$10$sUO9pO.qvWvl/jAufm6zqe1KXu./ouczdk7CUYj1gDngCfW9Rly0O', 1, 'avater.png', 100000, '2021-07-27 23:22:09', '2021-08-11 09:26:32'),
(2, 100000, 1799192526, 'toufik2787@gmail.com', 1, 'তৌফিক হাসান', '', '', 0, '2004-10-18', '$2y$10$sUO9pO.qvWvl/jAufm6zqe1KXu./ouczdk7CUYj1gDngCfW9Rly0O', 1, 'avater.png', 100000, '2021-07-27 23:22:09', '2021-08-11 09:26:32');

-- --------------------------------------------------------

--
-- Table structure for table `biller`
--

CREATE TABLE `biller` (
  `ID` int(11) NOT NULL,
  `BILLER_ID` int(11) NOT NULL,
  `MOBAIL` int(11) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `BILLER` int(11) NOT NULL,
  `NAME` varchar(255) NOT NULL,
  `FATHER` varchar(255) NOT NULL,
  `MOTHER` varchar(255) NOT NULL,
  `VILLAGE` int(11) NOT NULL,
  `DATE_BIRTH` date NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `ACCOUNT` int(11) NOT NULL DEFAULT 1,
  `PROFILE` varchar(255) NOT NULL DEFAULT 'avater.png',
  `ADDED_BY` int(11) NOT NULL,
  `CREATE_DATE` timestamp NOT NULL DEFAULT current_timestamp(),
  `UPDATE_DATE` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `biller_access`
--

CREATE TABLE `biller_access` (
  `ID` int(11) NOT NULL,
  `VILLAGE_ID` int(11) NOT NULL,
  `VILLAGE` varchar(255) NOT NULL,
  `BILLER_ID` int(11) NOT NULL,
  `ADDED_BY` int(11) NOT NULL,
  `ADDED_NAME` varchar(255) NOT NULL,
  `DATE` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `ID` int(11) NOT NULL,
  `CUSTOMER_ID` int(11) NOT NULL,
  `BILL_%` int(11) NOT NULL DEFAULT 0,
  `MOBAIL` int(11) NOT NULL,
  `NID` int(11) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `LINE_STATUS` int(11) NOT NULL DEFAULT 1,
  `NAME` varchar(255) NOT NULL,
  `FATHER` varchar(255) NOT NULL,
  `MOTHER` varchar(255) NOT NULL,
  `VILLAGE` int(11) NOT NULL,
  `DATE_BIRTH` date NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `ACCOUNT` int(11) NOT NULL DEFAULT 1,
  `PROFILE` varchar(255) NOT NULL DEFAULT 'avater.png',
  `ADDED_BY` int(11) NOT NULL,
  `CREATE_DATE` timestamp NOT NULL DEFAULT current_timestamp(),
  `UPDATE_DATE` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`ID`, `CUSTOMER_ID`, `BILL_%`, `MOBAIL`, `NID`, `EMAIL`, `LINE_STATUS`, `NAME`, `FATHER`, `MOTHER`, `VILLAGE`, `DATE_BIRTH`, `PASSWORD`, `ACCOUNT`, `PROFILE`, `ADDED_BY`, `CREATE_DATE`, `UPDATE_DATE`) VALUES
(1, 100, 75, 1799192526, 0, '', 1, 'তৌফিক হাসান', 'Rafiqul Islam', 'Taslima Khatun', 1000, '0000-00-00', '', 1, 'avater.png', 100000, '2021-10-08 16:12:20', '2021-10-25 14:16:52');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_create`
--

CREATE TABLE `invoice_create` (
  `ID` int(11) NOT NULL,
  `CUSTOMER` int(11) NOT NULL,
  `NAME` varchar(255) NOT NULL,
  `PAYMONTH` int(11) NOT NULL,
  `PAYYEAR` int(11) NOT NULL,
  `BILL` int(11) NOT NULL,
  `DATE` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `register_customer`
--

CREATE TABLE `register_customer` (
  `ID` int(11) NOT NULL,
  `MOBAIL` int(11) NOT NULL,
  `NAME` varchar(255) NOT NULL,
  `FATHER` varchar(255) NOT NULL,
  `MOTHER` varchar(255) NOT NULL,
  `NID` varchar(255) NOT NULL,
  `VILLAGE` int(11) NOT NULL,
  `DATE` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `ID` int(11) NOT NULL,
  `REPORT_ID` int(11) NOT NULL,
  `STATUS` varchar(255) NOT NULL DEFAULT 'Pending',
  `REPORT` text NOT NULL,
  `ADDED_BY` int(11) NOT NULL,
  `OWNER` varchar(255) NOT NULL,
  `DATE` timestamp NOT NULL DEFAULT current_timestamp(),
  `UPDATE_DATE` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `success_report`
--

CREATE TABLE `success_report` (
  `ID` int(11) NOT NULL,
  `REPORT_ID` int(11) NOT NULL,
  `STATUS` varchar(255) NOT NULL,
  `REPORT` text NOT NULL,
  `ADDED_BY` int(11) NOT NULL,
  `OWNER` varchar(255) NOT NULL,
  `DATE` timestamp NOT NULL DEFAULT current_timestamp(),
  `UPDATE_DATE` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tootls`
--

CREATE TABLE `tootls` (
  `ID` int(11) NOT NULL,
  `PAYMENT` int(11) NOT NULL,
  `AGE` int(11) NOT NULL,
  `DATE` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `village`
--

CREATE TABLE `village` (
  `ID` int(11) NOT NULL,
  `VILLAGE_ID` int(11) NOT NULL,
  `VILLAGE` varchar(255) NOT NULL,
  `POST_CODE` varchar(255) NOT NULL,
  `UNION_NAME` varchar(255) NOT NULL,
  `UPAZILA` varchar(255) NOT NULL,
  `ZILA` varchar(255) NOT NULL,
  `DIVISION` varchar(255) NOT NULL,
  `ADDED_BY` int(11) NOT NULL,
  `DATE` timestamp NOT NULL DEFAULT current_timestamp(),
  `UPDATE_DATE` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `village`
--

INSERT INTO `village` (`ID`, `VILLAGE_ID`, `VILLAGE`, `POST_CODE`, `UNION_NAME`, `UPAZILA`, `ZILA`, `DIVISION`, `ADDED_BY`, `DATE`, `UPDATE_DATE`) VALUES
(1, 1000, 'পারুলকান্দি', '5850', 'Sonamokhi', 'Kazipur', 'Sirajgonj', 'Rajshahi', 100000, '2021-10-08 16:11:49', '2021-10-08 16:11:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `biller`
--
ALTER TABLE `biller`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `biller_access`
--
ALTER TABLE `biller_access`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `invoice_create`
--
ALTER TABLE `invoice_create`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `register_customer`
--
ALTER TABLE `register_customer`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `MOBAIL` (`MOBAIL`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `success_report`
--
ALTER TABLE `success_report`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tootls`
--
ALTER TABLE `tootls`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `village`
--
ALTER TABLE `village`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `biller`
--
ALTER TABLE `biller`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `biller_access`
--
ALTER TABLE `biller_access`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_create`
--
ALTER TABLE `invoice_create`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `register_customer`
--
ALTER TABLE `register_customer`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `success_report`
--
ALTER TABLE `success_report`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tootls`
--
ALTER TABLE `tootls`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `village`
--
ALTER TABLE `village`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
