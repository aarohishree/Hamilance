-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2026 at 11:31 PM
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
-- Database: `25123774`
--

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `ClientID` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `PasswordHashed` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`ClientID`, `Username`, `Email`, `PasswordHashed`) VALUES
(1, 'aarohi', 'aarohi@gmail.com', '$2y$10$/VwxSDCUzxKgc2U9BG2bvePZuoivXG9zX5UHEDRyAjMdTBphhUgCK'),
(2, 'aarohan', 'aarohan@gmail.com', '$2y$10$xe8N3SGEg2RS4AcHFnnMyezHb7l7gjXxJzG.jYWv6.9LgpcQOgudy'),
(3, 'aarohishree', 'aarohisubedi@gmail.com', '$2y$10$jIw4Ckp5nsh5UjE.eyZ6mOurvPbPqPr0fL9vuaAzF99zx7ZcKbRvu'),
(4, 'rohan', 'rohan@gmail.com', '$2y$10$xLcQOFPECeu03qG6ELKNzO6Rdsp2YWiyS1p1evKRr6o/cG89XJl0u'),
(5, 'client', 'client@test.com', '$2y$10$yOgFo22byrnOyKoP5ma6L.SpVL9T0G4WxboqVh7JYGgvLowWGEkeW');

-- --------------------------------------------------------

--
-- Table structure for table `freelancer`
--

CREATE TABLE `freelancer` (
  `FreelancerID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Skills` text DEFAULT NULL,
  `Experience` text DEFAULT NULL,
  `HourlyRate` decimal(10,2) DEFAULT NULL,
  `PasswordHashed` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `freelancer`
--

INSERT INTO `freelancer` (`FreelancerID`, `Name`, `Email`, `Skills`, `Experience`, `HourlyRate`, `PasswordHashed`) VALUES
(1, 'Jack Harlow', 'jack@gmail.com', 'PHP', '4 years', 15.00, '$2y$10$uHDrfHxNU64ViI/WSGA4KOtfduiNKWHgcWVrx/JESW1.wXezrCI3a'),
(2, 'aarohi', 'aarohishreesubedi@gmail.com', 'react, html', '6 years in web development since grade 2', 13.00, '$2y$10$fTFSE2EDtPwM78LRiyqaZe6KHXOVmKhubDuZy0dkEoaNkT0IeEZ/i'),
(4, 'freelancer', 'freelancer@test.com', 'freelancing', '2 years', 25.00, '$2y$10$XNqlHrJv0y/P5URIV8XyPOEKHPG/bSj4JADO98xdGVGwHo7Gnze1y');

-- --------------------------------------------------------

--
-- Table structure for table `jobfreelancers`
--

CREATE TABLE `jobfreelancers` (
  `JobID` int(11) NOT NULL,
  `FreelancerID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobfreelancers`
--

INSERT INTO `jobfreelancers` (`JobID`, `FreelancerID`) VALUES
(1, 1),
(2, 1),
(3, 1),
(3, 2),
(4, 2);

-- --------------------------------------------------------

--
-- Table structure for table `jobrequest`
--

CREATE TABLE `jobrequest` (
  `JobID` int(11) NOT NULL,
  `Title` varchar(200) NOT NULL,
  `Description` text DEFAULT NULL,
  `Budget` decimal(10,2) DEFAULT NULL,
  `Deadline` date DEFAULT NULL,
  `ApplicationDetails` text DEFAULT NULL,
  `ClientID` int(11) DEFAULT NULL,
  `Status` enum('open','assigned','completed') DEFAULT 'open'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobrequest`
--

INSERT INTO `jobrequest` (`JobID`, `Title`, `Description`, `Budget`, `Deadline`, `ApplicationDetails`, `ClientID`, `Status`) VALUES
(1, 'Python Developer', 'backend development', 100.00, '2026-01-28', NULL, 1, 'completed'),
(2, 'Frontend', 'designing website', 15.00, '2026-01-31', NULL, 2, 'completed'),
(3, 'frontend developer', 'Design sleek website for ABC company.', 15.00, '2026-01-30', NULL, 2, 'completed'),
(4, 'joiifefsfjofje', 'osdjfo', 13.00, '2026-01-30', NULL, 2, 'completed'),
(5, 'website backend devloper', 'should know anddsofjdsofjs', 12.00, '2026-01-31', NULL, 4, 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `PaymentID` int(11) NOT NULL,
  `Amount` decimal(10,2) DEFAULT NULL,
  `PaymentDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `Status` enum('pending','paid') DEFAULT 'pending',
  `ClientID` int(11) DEFAULT NULL,
  `JobID` int(11) DEFAULT NULL,
  `FreelancerID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`PaymentID`, `Amount`, `PaymentDate`, `Status`, `ClientID`, `JobID`, `FreelancerID`) VALUES
(1, 15.00, '2026-01-28 16:37:12', 'paid', 1, 1, 1),
(2, 15.00, '2026-01-28 16:42:24', 'paid', 1, 1, 1),
(3, 15.00, '2026-01-28 16:59:44', 'paid', 2, 2, 1),
(4, 15.00, '2026-01-28 20:42:30', 'pending', 2, 2, NULL),
(5, 12.00, '2026-01-28 21:34:27', 'pending', 4, 5, NULL),
(6, 78.00, '2026-01-28 21:39:20', 'pending', 4, 5, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `ServiceID` int(11) NOT NULL,
  `Title` varchar(200) NOT NULL,
  `Description` text DEFAULT NULL,
  `BasePrice` decimal(10,2) DEFAULT NULL,
  `FreelancerID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`ServiceID`, `Title`, `Description`, `BasePrice`, `FreelancerID`) VALUES
(1, 'PHP', 'php development', 15.00, 1),
(2, 'wordpress ', 'DJFJLDJFLKFJS', 10.00, 1),
(3, 'jgjgkjbkbj', 'nknkk', 12.00, 2),
(4, 'jhhi', 'knk', 88.00, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`ClientID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `freelancer`
--
ALTER TABLE `freelancer`
  ADD PRIMARY KEY (`FreelancerID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `jobfreelancers`
--
ALTER TABLE `jobfreelancers`
  ADD PRIMARY KEY (`JobID`,`FreelancerID`),
  ADD KEY `FreelancerID` (`FreelancerID`);

--
-- Indexes for table `jobrequest`
--
ALTER TABLE `jobrequest`
  ADD PRIMARY KEY (`JobID`),
  ADD KEY `ClientID` (`ClientID`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`PaymentID`),
  ADD KEY `ClientID` (`ClientID`),
  ADD KEY `JobID` (`JobID`),
  ADD KEY `FreelancerID` (`FreelancerID`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`ServiceID`),
  ADD KEY `FreelancerID` (`FreelancerID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `ClientID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `freelancer`
--
ALTER TABLE `freelancer`
  MODIFY `FreelancerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobrequest`
--
ALTER TABLE `jobrequest`
  MODIFY `JobID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `ServiceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jobfreelancers`
--
ALTER TABLE `jobfreelancers`
  ADD CONSTRAINT `jobfreelancers_ibfk_1` FOREIGN KEY (`JobID`) REFERENCES `jobrequest` (`JobID`),
  ADD CONSTRAINT `jobfreelancers_ibfk_2` FOREIGN KEY (`FreelancerID`) REFERENCES `freelancer` (`FreelancerID`);

--
-- Constraints for table `jobrequest`
--
ALTER TABLE `jobrequest`
  ADD CONSTRAINT `jobrequest_ibfk_1` FOREIGN KEY (`ClientID`) REFERENCES `client` (`ClientID`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`ClientID`) REFERENCES `client` (`ClientID`),
  ADD CONSTRAINT `payment_ibfk_2` FOREIGN KEY (`JobID`) REFERENCES `jobrequest` (`JobID`),
  ADD CONSTRAINT `payment_ibfk_3` FOREIGN KEY (`FreelancerID`) REFERENCES `freelancer` (`FreelancerID`);

--
-- Constraints for table `service`
--
ALTER TABLE `service`
  ADD CONSTRAINT `service_ibfk_1` FOREIGN KEY (`FreelancerID`) REFERENCES `freelancer` (`FreelancerID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
