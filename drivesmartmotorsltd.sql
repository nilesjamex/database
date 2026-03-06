-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 02:03 PM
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
-- Database: `drivesmartmotorsltd`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `CarID` int(11) NOT NULL,
  `Make` varchar(50) NOT NULL,
  `Model` varchar(50) NOT NULL,
  `Year` smallint(6) NOT NULL,
  `Colour` varchar(30) NOT NULL,
  `Mileage` int(11) NOT NULL,
  `FuelType` varchar(20) NOT NULL,
  `Transmission` varchar(20) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Status` enum('Available','Sold') NOT NULL,
  `PurchaseDate` date NOT NULL
) ;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`CarID`, `Make`, `Model`, `Year`, `Colour`, `Mileage`, `FuelType`, `Transmission`, `Price`, `Status`, `PurchaseDate`) VALUES
(1, 'Ford', 'Fiesta', 2012, 'Silver', 98000, 'Petrol', 'Manual', 2500.00, 'Sold', '2024-05-10'),
(2, 'BMW', '1 Series', 2025, 'Blue', 10, 'Petrol', 'Automatic', 26500.00, 'Available', '2025-10-01'),
(3, 'Vauxhall', 'Astra', 2015, 'Black', 85000, 'Diesel', 'Manual', 3800.00, 'Sold', '2024-06-15'),
(4, 'Audi', 'A4', 2025, 'Grey', 25, 'Diesel', 'Automatic', 34000.00, 'Available', '2025-10-15'),
(5, 'Nissan', 'Leaf', 2021, 'White', 28000, 'Electric', 'Automatic', 8900.00, 'Sold', '2024-09-01'),
(6, 'MG', '4 EV', 2025, 'Orange', 12, 'Electric', 'Automatic', 23500.00, 'Available', '2025-11-01'),
(7, 'Mini', 'Cooper', 2016, 'Red', 62000, 'Petrol', 'Manual', 6800.00, 'Sold', '2024-10-20'),
(8, 'Ford', 'Puma', 2024, 'Blue', 4500, 'Petrol', 'Manual', 18500.00, 'Available', '2025-09-20'),
(9, 'Tesla', 'Model 3', 2021, 'Black', 35000, 'Electric', 'Automatic', 17500.00, 'Sold', '2025-03-01'),
(10, 'Honda', 'Civic', 2011, 'Silver', 110000, 'Petrol', 'Manual', 1800.00, 'Available', '2025-01-10'),
(11, 'BMW', '3 Series', 2020, 'Blue', 45000, 'Diesel', 'Automatic', 15000.00, 'Sold', '2024-12-10'),
(12, 'Toyota', 'Corolla', 2023, 'White', 15000, 'Hybrid', 'Automatic', 15800.00, 'Sold', '2025-08-10'),
(13, 'Mercedes', 'A-Class', 2022, 'Black', 28000, 'Diesel', 'Automatic', 18200.00, 'Sold', '2025-07-12'),
(14, 'Kia', 'Sportage', 2023, 'Red', 12000, 'Hybrid', 'Automatic', 21500.00, 'Sold', '2025-04-05'),
(15, 'Volkswagen', 'Golf', 2017, 'Grey', 92000, 'Diesel', 'Manual', 7500.00, 'Available', '2025-02-15'),
(16, 'Volvo', 'XC40', 2021, 'Green', 38000, 'Hybrid', 'Automatic', 20500.00, 'Available', '2025-04-10'),
(17, 'Nissan', 'Juke', 2020, 'Red', 42000, 'Petrol', 'Manual', 10800.00, 'Available', '2025-06-30'),
(18, 'Mazda', '3', 2019, 'Grey', 55000, 'Petrol', 'Manual', 9200.00, 'Available', '2025-03-05'),
(19, 'Toyota', 'Prius', 2018, 'Silver', 70000, 'Hybrid', 'Automatic', 10500.00, 'Available', '2025-01-20'),
(20, 'Honda', 'CR-V', 2019, 'Red', 48000, 'Petrol', 'Manual', 13500.00, 'Available', '2025-05-15');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `CustomerID` int(11) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `Address` varchar(150) NOT NULL,
  `City` varchar(50) NOT NULL,
  `Postcode` varchar(15) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`CustomerID`, `FirstName`, `LastName`, `Address`, `City`, `Postcode`, `Phone`, `Email`) VALUES
(1, 'James', 'Harrison', '14 Victoria Rd', 'Manchester', 'M14 6AB', '07700900101', 'james.h@email.com'),
(2, 'Sarah', 'Jenkins', '22 Oak Avenue', 'Leeds', 'LS2 9CJ', '07700900102', 's.jenkins@email.com'),
(3, 'Michael', 'O\'Connor', '5 Elm Street', 'Liverpool', 'L3 5TQ', '07700900103', 'mike.oc@email.com'),
(4, 'Emma', 'Thompson', '88 High St', 'Birmingham', 'B4 7UD', '07700900104', 'emma.t@email.com'),
(5, 'David', 'Wright', '12 Garden Ln', 'Bristol', 'BS1 5XY', '07700900105', 'd.wright@email.com'),
(6, 'Jennifer', 'Scott', '45 River View', 'London', 'SE1 2HG', '07700900106', 'jen.scott@email.com'),
(7, 'Robert', 'Green', '9 Park Place', 'Newcastle', 'NE1 4RT', '07700900107', 'rob.green@email.com'),
(8, 'Lisa', 'King', '33 West Way', 'Glasgow', 'G2 8PL', '07700900108', 'lisa.k@email.com'),
(9, 'William', 'Baker', '7 North St', 'Edinburgh', 'EH3 9KM', '07700900109', 'will.baker@email.com'),
(10, 'Elizabeth', 'Young', '56 South Rd', 'Cardiff', 'CF11 3NB', '07700900110', 'liz.young@email.com'),
(11, 'Thomas', 'Hall', '101 East Blvd', 'Sheffield', 'S1 4QR', '07700900111', 'tom.hall@email.com'),
(12, 'Jessica', 'Allen', '67 Church St', 'Nottingham', 'NG2 5VW', '07700900112', 'jess.a@email.com'),
(13, 'Daniel', 'Hill', '23 Main Rd', 'Southampton', 'SO14 0AA', '07700900113', 'dan.hill@email.com'),
(14, 'Susan', 'Clark', '89 The Drive', 'Leicester', 'LE2 6TY', '07700900114', 'sue.clark@email.com'),
(15, 'Joseph', 'Lewis', '12 The Crescent', 'Brighton', 'BN1 7UZ', '07700900115', 'joe.lewis@email.com');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `SaleID` int(11) NOT NULL,
  `SaleDate` date NOT NULL,
  `SalePrice` decimal(10,2) NOT NULL,
  `PaymentMethod` varchar(20) NOT NULL,
  `CarID` int(11) NOT NULL,
  `CustomerID` int(11) NOT NULL,
  `StaffID` int(11) NOT NULL
) ;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`SaleID`, `SaleDate`, `SalePrice`, `PaymentMethod`, `CarID`, `CustomerID`, `StaffID`) VALUES
(1, '2024-06-01', 3495.00, 'Cash', 1, 1, 2),
(2, '2024-07-20', 4995.00, 'Card', 3, 2, 3),
(3, '2024-10-15', 10500.00, 'Finance', 5, 3, 4),
(4, '2024-11-05', 8250.00, 'Card', 7, 4, 2),
(5, '2025-04-10', 19950.00, 'Finance', 9, 5, 3),
(6, '2025-01-15', 17500.00, 'Transfer', 11, 6, 10),
(7, '2025-05-20', 24500.00, 'Finance', 14, 7, 5),
(8, '2025-09-15', 18200.00, 'Finance', 12, 1, 2),
(9, '2025-08-20', 21000.00, 'Transfer', 13, 3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `ServiceID` int(11) NOT NULL,
  `ServiceDate` date NOT NULL,
  `ServiceType` varchar(50) NOT NULL,
  `ServiceCost` decimal(10,2) NOT NULL,
  `Notes` text DEFAULT NULL,
  `CarID` int(11) NOT NULL,
  `StaffID` int(11) NOT NULL
) ;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`ServiceID`, `ServiceDate`, `ServiceType`, `ServiceCost`, `Notes`, `CarID`, `StaffID`) VALUES
(1, '2024-05-20', 'Clutch Replacement', 480.00, 'Clutch slipping', 1, 6),
(2, '2024-07-01', 'Full Service', 180.00, 'Oil and filters', 3, 7),
(3, '2024-09-10', 'Battery Health', 90.00, 'EV Range check', 5, 8),
(4, '2024-10-10', 'Brake Pads', 140.00, 'Front pads worn', 7, 9),
(5, '2025-01-20', 'Exhaust Repair', 280.00, 'Section replacement', 10, 11),
(6, '2025-02-28', 'Timing Belt', 380.00, 'Belt and water pump', 15, 6),
(7, '2025-03-15', 'Software Update', 85.00, 'Tesla OTA check', 9, 7),
(8, '2024-12-15', 'Full Service', 240.00, 'BMW Specialist Service', 11, 8),
(9, '2025-04-10', 'PDI', 60.00, 'Pre-sale check', 14, 9),
(10, '2025-08-25', 'Hybrid Health', 95.00, 'System OK', 12, 7),
(11, '2025-07-15', 'Full Service', 220.00, 'Merc Service A', 13, 8),
(12, '2025-10-02', 'PDI', 50.00, 'New Car Prep', 2, 8),
(13, '2025-10-16', 'PDI', 50.00, 'New Car Prep', 4, 9),
(14, '2025-11-02', 'PDI', 50.00, 'New EV Prep', 6, 11),
(15, '2025-09-22', 'Valet', 45.00, 'Interior detail', 8, 6),
(16, '2025-08-15', 'Hybrid Check', 95.00, 'System OK', 16, 7),
(17, '2025-07-20', 'Brake Fluid', 70.00, 'Fluid flush', 17, 8),
(18, '2025-04-15', 'Tyre Change', 190.00, 'Rear tyres', 18, 9),
(19, '2025-06-30', 'Oil Change', 99.00, 'Filter replaced', 19, 11),
(20, '2025-03-10', 'MOT', 54.85, 'Passed', 20, 6),
(21, '2025-12-15', 'Tyre Change', 180.00, 'Scheduled: Rear tyres', 18, 9),
(22, '2026-01-10', 'Oil Change', 110.00, 'Scheduled: Annual', 19, 11),
(23, '2026-02-20', 'MOT', 54.85, 'Customer Booking', 20, 6);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `StaffID` int(11) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `JobTitle` varchar(30) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`StaffID`, `FirstName`, `LastName`, `JobTitle`, `Phone`, `Email`) VALUES
(1, 'Alice', 'Morgan', 'Manager', '07800100201', 'alice.m@drivesmartmotorsltd.co.uk'),
(2, 'Ben', 'Cooper', 'Salesperson', '07800100202', 'ben.c@drivesmartmotorsltd.co.uk'),
(3, 'Charlie', 'Reid', 'Salesperson', '07800100203', 'charlie.r@drivesmartmotorsltd.co.uk'),
(4, 'Diane', 'Fisher', 'Salesperson', '07800100204', 'diane.f@drivesmartmotorsltd.co.uk'),
(5, 'Edward', 'Brooks', 'Salesperson', '07800100205', 'ed.b@drivesmartmotorsltd.co.uk'),
(6, 'Fiona', 'Gray', 'Mechanic', '07800100206', 'fiona.g@drivesmartmotorsltd.co.uk'),
(7, 'George', 'Kelly', 'Mechanic', '07800100207', 'george.k@drivesmartmotorsltd.co.uk'),
(8, 'Harry', 'Bennett', 'Mechanic', '07800100208', 'harry.b@drivesmartmotorsltd.co.uk'),
(9, 'Ian', 'Murphy', 'Mechanic', '07800100209', 'ian.m@drivesmartmotorsltd.co.uk'),
(10, 'Julia', 'Cook', 'Salesperson', '07800100210', 'julia.c@drivesmartmotorsltd.co.uk'),
(11, 'Kevin', 'Ward', 'Mechanic', '07800100211', 'kevin.w@drivesmartmotorsltd.co.uk'),
(12, 'Laura', 'Turner', 'Admin', '07800100212', 'laura.t@drivesmartmotorsltd.co.uk');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`CarID`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`CustomerID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`SaleID`),
  ADD KEY `CarID` (`CarID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `StaffID` (`StaffID`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`ServiceID`),
  ADD KEY `CarID` (`CarID`),
  ADD KEY `StaffID` (`StaffID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`StaffID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `CarID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `CustomerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `SaleID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `ServiceID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `StaffID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`CarID`) REFERENCES `cars` (`CarID`),
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`CustomerID`) REFERENCES `customers` (`CustomerID`),
  ADD CONSTRAINT `sales_ibfk_3` FOREIGN KEY (`StaffID`) REFERENCES `staff` (`StaffID`);

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`CarID`) REFERENCES `cars` (`CarID`),
  ADD CONSTRAINT `services_ibfk_2` FOREIGN KEY (`StaffID`) REFERENCES `staff` (`StaffID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
