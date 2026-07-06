-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 31, 2023 at 03:47 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inet_vehicleparking`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `status_booking` varchar(20) CHARACTER SET utf8 NOT NULL DEFAULT 'new',
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_notify` tinyint(1) NOT NULL DEFAULT 0,
  `describe_reject` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `students_id` varchar(15) CHARACTER SET utf8 NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `slot_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `status_booking`, `start_time`, `end_time`, `is_notify`, `describe_reject`, `created_at`, `students_id`, `vehicle_id`, `slot_id`) VALUES
(2, 'reserved', '07:30:00', '00:00:00', 1, NULL, '2023-01-13 05:01:40', '4875489', 2, 3),
(3, 'completed', '14:09:13', '00:00:00', 5, NULL, '2023-01-16 04:09:39', '4875489', 2, 4),
(42, 'reject', '00:00:00', '00:00:00', 1, NULL, '2023-01-27 23:20:26', '234324wr32343', 31, 9),
(45, 'reserved', '00:12:00', '23:42:00', 1, NULL, '2023-01-28 15:38:25', '234324wr32343', 32, 9);

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `id` int(11) NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `nick_name` varchar(20) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `phone_number` varchar(13) DEFAULT '############',
  `role` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(30) NOT NULL,
  `gender` tinyint(1) NOT NULL,
  `photo` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`id`, `full_name`, `nick_name`, `username`, `phone_number`, `role`, `email`, `password`, `gender`, `photo`) VALUES
(7, 'Gamal', 'alkady dasdsa', 'admin', '564564564545', 'Admin', 'admin@gmail.com', '12345', 1, 'uploads\\emps/default-avatar.png'),
(28, 'ggg abdu lotf alkady', 'alkady', 'admin3', '', 'security', 'gamal3332re@gmail.com', '12345', 1, ''),
(38, 'gdf', 'gdfgdfg', 'admindfgdfg', '4523124554', 'SUPERVISOR', 'gamdfgfdgal333re@gmail.com', '12345', 1, 'uploads\\emps/default-avatar.png'),
(39, 'fdasd', 'asdas', 'asdasdasdasd', '', 'SUPERVISOR', 'asdasdas@gmail.com', '12345', 0, 'uploads\\emps/c2.png');

-- --------------------------------------------------------

--
-- Table structure for table `parking`
--

CREATE TABLE `parking` (
  `id` int(11) NOT NULL,
  `name` varchar(30) CHARACTER SET utf8 NOT NULL,
  `photo` text CHARACTER SET utf8 DEFAULT NULL,
  `employee_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `parking`
--

INSERT INTO `parking` (`id`, `name`, `photo`, `employee_id`) VALUES
(11, 'park1444', '', 7),
(20, 'parking2', 'uploads\\parkings/images.jfif', 7),
(21, 'parking3', 'uploads\\parkings/parking.jpg', 7),
(22, 'parkin4', 'uploads\\parkings/istockphoto-1083622428-612x612.jpg', 7),
(23, 'parking25', 'uploads\\parkings/510kgcswt7l._sl1000_.jpg', 7);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `amount_due` float NOT NULL,
  `amount_paid` float NOT NULL,
  `remarks` varchar(100) NOT NULL,
  `payment_status` int(1) NOT NULL,
  `paid_by` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `permission`
--

CREATE TABLE `permission` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `permission`
--

INSERT INTO `permission` (`id`, `name`, `role`) VALUES
(11, 'DeleteEmployee', 'SUPERVISOR'),
(12, 'ChangeRoleEmployee', 'SUPERVISOR'),
(13, 'AcceptRequests', 'SUPERVISOR'),
(14, 'BlockStudent', 'security'),
(15, 'AcceptRequests', 'security'),
(16, 'EditSlot', 'security');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `descripe` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `name`, `is_active`, `descripe`) VALUES
(2, 'SUPERVISOR', 1, NULL),
(13, 'ADMIN', 1, NULL),
(19, 'security', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `setting`
--

CREATE TABLE `setting` (
  `company_id` int(11) NOT NULL,
  `company_name` varchar(50) NOT NULL,
  `company_contact_person` varchar(30) NOT NULL,
  `company_email` varchar(30) NOT NULL,
  `company_contact_number` varchar(15) NOT NULL,
  `company_website` varchar(30) NOT NULL,
  `company_profile` varchar(250) NOT NULL,
  `vendor_username` varchar(30) NOT NULL,
  `vendor_password` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `slot`
--

CREATE TABLE `slot` (
  `id` int(11) NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `number_slot` int(10) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `img` text DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `parking_name` varchar(30) CHARACTER SET utf8 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `slot`
--

INSERT INTO `slot` (`id`, `name`, `number_slot`, `status`, `img`, `employee_id`, `parking_name`) VALUES
(3, 'slot', NULL, 1, 'uploads\\slots/blue_disc_parking_area_markings_blue_paint.jfif', 7, 'park1444'),
(4, 'slot1', NULL, 0, 'uploads\\slots/empty-parking-lot_1127-3298.jpg', 7, 'park1444'),
(9, 'slot2', NULL, 1, 'uploads\\slots/parking1.jfif', 7, 'park1444'),
(10, 'slot4', NULL, 0, 'uploads\\slots/images (1).jfif', 7, 'parkin4'),
(11, 'slot1', NULL, 0, 'uploads\\slots/empty-parking-lot_1127-3298.jpg', 7, 'parking25');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `IDUniversity` varchar(15) CHARACTER SET utf8 NOT NULL,
  `name` varchar(30) CHARACTER SET utf8 NOT NULL,
  `email` varchar(50) CHARACTER SET utf8 NOT NULL,
  `password` varchar(30) CHARACTER SET utf8 NOT NULL,
  `block` tinyint(1) NOT NULL DEFAULT 0,
  `phone_number` varchar(13) CHARACTER SET utf8 NOT NULL,
  `photo` text CHARACTER SET utf8 DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`IDUniversity`, `name`, `email`, `password`, `block`, `phone_number`, `photo`, `created_at`) VALUES
('234324wr', 'gamal', 'gamal333ge@gmail.com', 'gamal123', 1, '4523124554', 'uploads\\students/default-avatar.png', '2023-01-30 18:00:16'),
('234324wr32343', 'Mohammed ', 'gamal@gmail.com', 'gamal12345', 1, '88552244', 'uploads\\students/default-avatar.png', '2023-01-30 20:42:20'),
('234324wr32343as', 'عبده لطف عبده القوي', 'gamal3asad33ge@gmail.com', 'sasdsadsad', 1, '4523124554', NULL, '2023-01-30 20:42:21'),
('234324wrasd', 'test', 'test@gmail.com', 'test', 0, '88552244', 'uploads\\students/حوامل الرسومات واللوحاتت.png', '2023-01-23 23:19:35'),
('234324wrdsf', 'Test', 'gamal333gdfdfe@gmail.com', 'dfsdfdsfd', 0, '4523124554', 'uploads\\students/الوان خشبية.png', '2023-01-23 23:17:41'),
('4875489', 'Ahmed', 'gamal333@gmail.com', 'gamal12345', 0, '216545489794', NULL, '2023-01-28 02:02:39'),
('544564454564', 'gamal44', 'gamal44@gmail.com', '12345', 0, '54564564564', 'uploads\\students/default-avatar.png', '2023-01-28 18:40:52'),
('test2', 'test2', 'test2@gmail.com', '12345', 0, '6576574564', 'uploads\\students/default-avatar.png', '2023-01-30 20:22:44');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle`
--

CREATE TABLE `vehicle` (
  `id` int(11) NOT NULL,
  `model` varchar(100) CHARACTER SET utf8 NOT NULL,
  `name` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `img` text CHARACTER SET utf8 DEFAULT NULL,
  `students_id` varchar(15) CHARACTER SET utf8 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `vehicle`
--

INSERT INTO `vehicle` (`id`, `model`, `name`, `img`, `students_id`) VALUES
(1, 'bmw500', 'bmw', NULL, '4875489'),
(2, 'bmw60', 'bmw', NULL, '4875489'),
(9, 'Toyota345 ', 'Toyota', '', '234324wr32343'),
(31, 'BMW6', 'BMW', 'uploads\\vehicles/acura_png129.png', '234324wr32343'),
(32, 'bbbbb', 'bbbbbbbb', 'uploads\\vehicles/bmw_png99534.png', '234324wr32343');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicle_id` (`vehicle_id`),
  ADD KEY `slot_id` (`slot_id`),
  ADD KEY `user_id` (`students_id`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `parking`
--
ALTER TABLE `parking`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD KEY `user_id` (`employee_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `permission`
--
ALTER TABLE `permission`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_fk` (`role`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`) USING BTREE;

--
-- Indexes for table `slot`
--
ALTER TABLE `slot`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`employee_id`),
  ADD KEY `park_fk` (`parking_name`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`IDUniversity`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vehicle`
--
ALTER TABLE `vehicle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicle_owner_id` (`students_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `parking`
--
ALTER TABLE `parking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permission`
--
ALTER TABLE `permission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `slot`
--
ALTER TABLE `slot`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `vehicle`
--
ALTER TABLE `vehicle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_fk_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `booking_ibfk_4` FOREIGN KEY (`slot_id`) REFERENCES `slot` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `student_id_foregin` FOREIGN KEY (`students_id`) REFERENCES `students` (`IDUniversity`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `parking`
--
ALTER TABLE `parking`
  ADD CONSTRAINT `employee_id_foregin` FOREIGN KEY (`employee_id`) REFERENCES `employee` (`id`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_2` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `permission`
--
ALTER TABLE `permission`
  ADD CONSTRAINT `role_fk` FOREIGN KEY (`role`) REFERENCES `role` (`name`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `slot`
--
ALTER TABLE `slot`
  ADD CONSTRAINT `park_fk` FOREIGN KEY (`parking_name`) REFERENCES `parking` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `slot_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employee` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `vehicle`
--
ALTER TABLE `vehicle`
  ADD CONSTRAINT `studnt_fk` FOREIGN KEY (`students_id`) REFERENCES `students` (`IDUniversity`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
