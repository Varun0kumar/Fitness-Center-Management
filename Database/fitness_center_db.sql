-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 26, 2025 at 11:03 AM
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
-- Database: `fitness_center_db`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `CreateBooking` (IN `p_user_id` INT, IN `p_trainer_id` INT, IN `p_training_id` INT, IN `p_booking_time` TIMESTAMP)   BEGIN
    DECLARE skill_count INT DEFAULT 0;
    SELECT COUNT(*)
    INTO skill_count
    FROM trainer_skills
    WHERE trainer_id = p_trainer_id AND training_id = p_training_id;

    IF skill_count > 0 THEN
        INSERT INTO bookings (user_id, trainer_id, training_id, booking_time, status)
        VALUES (p_user_id, p_trainer_id, p_training_id, p_booking_time, 'SCHEDULED');
    ELSE
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Error: The selected trainer is not qualified for this program.';
    END IF;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `booking_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('SCHEDULED','CONFIRMED','COMPLETED','CANCELLED') NOT NULL DEFAULT 'SCHEDULED',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `trainer_id`, `training_id`, `booking_time`, `status`, `created_at`) VALUES
(11, 3, 5, 7, '2025-07-27 16:58:09', 'COMPLETED', '2025-07-27 16:55:25'),
(22, 10, 2, 10, '2025-08-03 11:35:22', 'CANCELLED', '2025-08-03 11:33:45'),
(23, 10, 2, 9, '2025-08-03 11:37:57', 'CANCELLED', '2025-08-03 11:37:34'),
(25, 14, 2, 10, '2025-08-04 09:04:19', 'COMPLETED', '2025-08-03 12:31:22'),
(26, 10, 5, 7, '2025-08-03 13:01:25', 'CANCELLED', '2025-08-03 12:34:21'),
(27, 10, 2, 9, '2025-08-03 13:01:08', 'CANCELLED', '2025-08-03 13:00:40'),
(28, 10, 2, 9, '2025-09-03 02:08:46', 'CANCELLED', '2025-08-03 13:01:53'),
(29, 14, 5, 7, '2025-08-05 18:03:06', 'COMPLETED', '2025-08-03 13:02:58'),
(30, 14, 2, 10, '2025-08-03 13:09:01', 'CONFIRMED', '2025-08-03 13:08:48'),
(32, 10, 2, 9, '2025-09-02 06:36:58', 'COMPLETED', '2025-08-04 09:28:15'),
(33, 20, 2, 9, '2025-09-02 06:27:02', 'CANCELLED', '2025-09-02 06:26:26'),
(34, 20, 5, 7, '2025-09-02 06:33:06', 'COMPLETED', '2025-09-02 06:30:38'),
(35, 10, 2, 10, '2025-09-03 02:14:05', 'COMPLETED', '2025-09-03 02:08:16');

--
-- Triggers `bookings`
--
DELIMITER $$
CREATE TRIGGER `after_booking_insert` AFTER INSERT ON `bookings` FOR EACH ROW BEGIN
    INSERT INTO booking_audit (booking_id, user_id, action_type)
    VALUES (NEW.booking_id, NEW.user_id, 'NEW_BOOKING_CREATED');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `booking_audit`
--

CREATE TABLE `booking_audit` (
  `audit_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action_type` varchar(50) NOT NULL,
  `action_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_audit`
--

INSERT INTO `booking_audit` (`audit_id`, `booking_id`, `user_id`, `action_type`, `action_timestamp`) VALUES
(1, 1, 5, 'NEW_BOOKING_CREATED', '2025-07-27 12:15:41'),
(2, 2, 5, 'NEW_BOOKING_CREATED', '2025-07-27 12:15:57'),
(3, 3, 6, 'NEW_BOOKING_CREATED', '2025-07-27 12:17:46'),
(4, 4, 5, 'NEW_BOOKING_CREATED', '2025-07-27 12:46:25'),
(5, 5, 5, 'NEW_BOOKING_CREATED', '2025-07-27 12:51:00'),
(6, 6, 6, 'NEW_BOOKING_CREATED', '2025-07-27 13:00:01'),
(7, 7, 10, 'NEW_BOOKING_CREATED', '2025-07-27 16:43:02'),
(8, 8, 10, 'NEW_BOOKING_CREATED', '2025-07-27 16:43:53'),
(9, 9, 10, 'NEW_BOOKING_CREATED', '2025-07-27 16:44:17'),
(10, 10, 3, 'NEW_BOOKING_CREATED', '2025-07-27 16:46:03'),
(11, 11, 3, 'NEW_BOOKING_CREATED', '2025-07-27 16:55:25'),
(12, 12, 3, 'NEW_BOOKING_CREATED', '2025-07-27 17:03:33'),
(13, 13, 3, 'NEW_BOOKING_CREATED', '2025-07-27 17:08:49'),
(14, 14, 9, 'NEW_BOOKING_CREATED', '2025-07-28 07:37:53'),
(15, 15, 10, 'NEW_BOOKING_CREATED', '2025-08-02 17:42:08'),
(16, 16, 10, 'NEW_BOOKING_CREATED', '2025-08-02 17:46:07'),
(17, 17, 10, 'NEW_BOOKING_CREATED', '2025-08-02 17:49:45'),
(18, 18, 10, 'NEW_BOOKING_CREATED', '2025-08-03 09:58:29'),
(19, 19, 10, 'NEW_BOOKING_CREATED', '2025-08-03 10:54:42'),
(20, 20, 10, 'NEW_BOOKING_CREATED', '2025-08-03 11:10:12'),
(21, 21, 10, 'NEW_BOOKING_CREATED', '2025-08-03 11:30:37'),
(22, 22, 10, 'NEW_BOOKING_CREATED', '2025-08-03 11:33:45'),
(23, 23, 10, 'NEW_BOOKING_CREATED', '2025-08-03 11:37:34'),
(24, 24, 10, 'NEW_BOOKING_CREATED', '2025-08-03 12:21:49'),
(25, 25, 14, 'NEW_BOOKING_CREATED', '2025-08-03 12:31:22'),
(26, 26, 10, 'NEW_BOOKING_CREATED', '2025-08-03 12:34:21'),
(27, 27, 10, 'NEW_BOOKING_CREATED', '2025-08-03 13:00:40'),
(28, 28, 10, 'NEW_BOOKING_CREATED', '2025-08-03 13:01:53'),
(29, 29, 14, 'NEW_BOOKING_CREATED', '2025-08-03 13:02:58'),
(30, 30, 14, 'NEW_BOOKING_CREATED', '2025-08-03 13:08:48'),
(31, 31, 10, 'NEW_BOOKING_CREATED', '2025-08-03 13:15:53'),
(32, 32, 10, 'NEW_BOOKING_CREATED', '2025-08-04 09:28:15'),
(33, 33, 20, 'NEW_BOOKING_CREATED', '2025-09-02 06:26:26'),
(34, 34, 20, 'NEW_BOOKING_CREATED', '2025-09-02 06:30:38'),
(35, 35, 10, 'NEW_BOOKING_CREATED', '2025-09-03 02:08:16');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('COMPLETED','PENDING','FAILED') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `user_id`, `booking_id`, `amount`, `payment_date`, `status`) VALUES
(3, 10, NULL, 25.00, '2025-07-27 16:43:22', 'COMPLETED'),
(4, 10, NULL, 25.00, '2025-07-27 16:44:36', 'COMPLETED'),
(5, 3, NULL, 25.00, '2025-07-27 16:46:17', 'COMPLETED'),
(6, 3, 11, 25.00, '2025-07-27 16:58:09', 'COMPLETED'),
(7, 3, NULL, 25.00, '2025-07-27 17:03:48', 'COMPLETED'),
(8, 3, NULL, 25.00, '2025-07-27 17:09:02', 'COMPLETED'),
(10, 10, NULL, 25.00, '2025-08-02 17:42:30', 'COMPLETED'),
(11, 10, NULL, 25.00, '2025-08-02 17:46:22', 'COMPLETED'),
(12, 10, NULL, 25.00, '2025-08-02 17:50:13', 'COMPLETED'),
(13, 10, NULL, 25.00, '2025-08-03 10:57:12', 'COMPLETED'),
(14, 10, NULL, 25.00, '2025-08-03 11:10:29', 'COMPLETED'),
(15, 10, NULL, 25.00, '2025-08-03 11:14:25', 'COMPLETED'),
(16, 10, NULL, 25.00, '2025-08-03 11:31:00', 'COMPLETED'),
(17, 10, 22, 25.00, '2025-08-03 11:34:02', 'COMPLETED'),
(18, 10, 23, 25.00, '2025-08-03 11:37:51', 'COMPLETED'),
(19, 10, NULL, 25.00, '2025-08-03 12:22:12', 'COMPLETED'),
(20, 14, 25, 25.00, '2025-08-03 12:31:38', 'COMPLETED'),
(21, 10, 26, 25.00, '2025-08-03 12:35:59', 'COMPLETED'),
(22, 10, 27, 25.00, '2025-08-03 13:00:54', 'COMPLETED'),
(23, 10, 28, 25.00, '2025-08-03 13:02:14', 'COMPLETED'),
(24, 14, 29, 25.00, '2025-08-03 13:03:16', 'COMPLETED'),
(25, 14, 30, 25.00, '2025-08-03 13:09:01', 'COMPLETED'),
(26, 10, NULL, 25.00, '2025-08-03 13:16:05', 'COMPLETED'),
(27, 10, 32, 25.00, '2025-08-04 09:28:39', 'COMPLETED'),
(28, 20, 33, 25.00, '2025-09-02 06:26:46', 'COMPLETED'),
(29, 20, 34, 25.00, '2025-09-02 06:30:53', 'COMPLETED'),
(30, 10, 35, 25.00, '2025-09-03 02:08:36', 'COMPLETED');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `review_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `booking_id`, `user_id`, `trainer_id`, `rating`, `comment`, `review_date`) VALUES
(4, 34, 20, 5, 4, 'exceptional Dancer.', '2025-09-02 06:34:33'),
(5, 35, 10, 2, 5, 'best trainer in the town.', '2025-09-03 02:14:40');

-- --------------------------------------------------------

--
-- Table structure for table `trainers`
--

CREATE TABLE `trainers` (
  `trainer_id` int(11) NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `profile_picture_url` varchar(255) DEFAULT NULL,
  `hire_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainers`
--

INSERT INTO `trainers` (`trainer_id`, `first_name`, `last_name`, `email`, `password_hash`, `profile_picture_url`, `hire_date`) VALUES
(2, 'vinay', 'c', 'vinay@gmail.com', 'vinay123', 'uploads/trainer_2_1754223052.webp', '2025-07-27 11:50:33'),
(5, 'varun', 'k', 'youthsoldiervarun5@gmail.com', 'varun', 'uploads/trainer_5_1754225768.jpg', '2025-07-27 12:24:00'),
(9, 'trainer', '1', 'trainer@gmail.com', 'trainer123', NULL, '2025-09-02 06:22:17');

-- --------------------------------------------------------

--
-- Table structure for table `trainer_achievements`
--

CREATE TABLE `trainer_achievements` (
  `achievement_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `achievement_description` text NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainer_achievements`
--

INSERT INTO `trainer_achievements` (`achievement_id`, `trainer_id`, `achievement_description`, `date_added`) VALUES
(2, 5, 'gold medal in national level boxing', '2025-08-03 10:23:32'),
(3, 2, 'best all rounder in the ipl 2015', '2025-08-03 11:24:38');

-- --------------------------------------------------------

--
-- Table structure for table `trainer_skills`
--

CREATE TABLE `trainer_skills` (
  `trainer_skill_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainer_skills`
--

INSERT INTO `trainer_skills` (`trainer_skill_id`, `trainer_id`, `training_id`) VALUES
(13, 2, 9),
(14, 2, 10),
(11, 5, 7),
(15, 5, 11);

-- --------------------------------------------------------

--
-- Table structure for table `trainings`
--

CREATE TABLE `trainings` (
  `training_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `duration_minutes` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainings`
--

INSERT INTO `trainings` (`training_id`, `name`, `description`, `duration_minutes`) VALUES
(7, 'dance', '	dancing is one of the finest way to stay fit.', 60),
(9, 'cricket', 'cricket', 60),
(10, 'MMA', 'Mixed Martial Arts', 100),
(11, 'Boxing', 'A high intensity full body workout.', 60),
(12, 'Football', 'football is the finest and aggressive sport. ', 60);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('USER','ADMIN') NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_picture_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `email`, `password_hash`, `role`, `registration_date`, `profile_picture_url`) VALUES
(1, 'Admin', 'User', 'admin@test.com', 'admin123', 'ADMIN', '2025-07-27 11:31:47', NULL),
(2, 'conor', 'mc', 'conor@gmail.com', '123456789', 'USER', '2025-07-27 12:00:39', NULL),
(3, 'mike', 'tyson', 'mike@gmail.com', '123456789', 'USER', '2025-07-27 12:01:01', NULL),
(4, 'rohit', 'sharma', 'rohith@gmail.com', '1234567899', 'USER', '2025-07-27 12:01:49', NULL),
(8, 'Second', 'Admin', 'admin2@test.com', 'adminpass', 'ADMIN', '2025-07-27 16:20:00', NULL),
(10, 'user', '1', 'user1@gmail.com', 'user1', 'USER', '2025-07-27 16:42:20', 'uploads/user_10_1754419740.webp'),
(14, 'user', '2', 'user2@gmail.com', 'user2', 'USER', '2025-08-03 12:30:54', NULL),
(20, 'trial', 'user', 'trialuser@gmail.com', 'trial123', 'USER', '2025-09-02 06:25:12', 'uploads/user_20_1756794595.webp'),
(21, 'user', '3', 'user3@gmail.com', 'user3', 'USER', '2025-09-03 02:10:16', NULL);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_all_bookings_details`
-- (See below for the actual view)
--
CREATE TABLE `v_all_bookings_details` (
`booking_id` int(11)
,`booking_time` timestamp
,`status` enum('SCHEDULED','CONFIRMED','COMPLETED','CANCELLED')
,`user_id` int(11)
,`user_name` varchar(511)
,`user_email` varchar(255)
,`trainer_id` int(11)
,`trainer_name` varchar(511)
,`training_id` int(11)
,`training_name` varchar(255)
,`duration_minutes` int(11)
);

-- --------------------------------------------------------

--
-- Structure for view `v_all_bookings_details`
--
DROP TABLE IF EXISTS `v_all_bookings_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_all_bookings_details`  AS SELECT `b`.`booking_id` AS `booking_id`, `b`.`booking_time` AS `booking_time`, `b`.`status` AS `status`, `u`.`user_id` AS `user_id`, concat(`u`.`first_name`,' ',`u`.`last_name`) AS `user_name`, `u`.`email` AS `user_email`, `tr`.`trainer_id` AS `trainer_id`, concat(`tr`.`first_name`,' ',`tr`.`last_name`) AS `trainer_name`, `t`.`training_id` AS `training_id`, `t`.`name` AS `training_name`, `t`.`duration_minutes` AS `duration_minutes` FROM (((`bookings` `b` join `users` `u` on(`b`.`user_id` = `u`.`user_id`)) join `trainers` `tr` on(`b`.`trainer_id` = `tr`.`trainer_id`)) join `trainings` `t` on(`b`.`training_id` = `t`.`training_id`)) ORDER BY `b`.`booking_time` DESC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `trainer_id` (`trainer_id`),
  ADD KEY `training_id` (`training_id`);

--
-- Indexes for table `booking_audit`
--
ALTER TABLE `booking_audit`
  ADD PRIMARY KEY (`audit_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `trainer_id` (`trainer_id`);

--
-- Indexes for table `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`trainer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `trainer_achievements`
--
ALTER TABLE `trainer_achievements`
  ADD PRIMARY KEY (`achievement_id`),
  ADD KEY `trainer_id` (`trainer_id`);

--
-- Indexes for table `trainer_skills`
--
ALTER TABLE `trainer_skills`
  ADD PRIMARY KEY (`trainer_skill_id`),
  ADD UNIQUE KEY `unique_skill` (`trainer_id`,`training_id`),
  ADD KEY `training_id` (`training_id`);

--
-- Indexes for table `trainings`
--
ALTER TABLE `trainings`
  ADD PRIMARY KEY (`training_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `booking_audit`
--
ALTER TABLE `booking_audit`
  MODIFY `audit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `trainer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `trainer_achievements`
--
ALTER TABLE `trainer_achievements`
  MODIFY `achievement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `trainer_skills`
--
ALTER TABLE `trainer_skills`
  MODIFY `trainer_skill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `trainings`
--
ALTER TABLE `trainings`
  MODIFY `training_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`trainer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`training_id`) REFERENCES `trainings` (`training_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`trainer_id`) ON DELETE CASCADE;

--
-- Constraints for table `trainer_achievements`
--
ALTER TABLE `trainer_achievements`
  ADD CONSTRAINT `trainer_achievements_ibfk_1` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`trainer_id`) ON DELETE CASCADE;

--
-- Constraints for table `trainer_skills`
--
ALTER TABLE `trainer_skills`
  ADD CONSTRAINT `trainer_skills_ibfk_1` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`trainer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trainer_skills_ibfk_2` FOREIGN KEY (`training_id`) REFERENCES `trainings` (`training_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
