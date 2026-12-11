-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 12:57 PM
-- Server version: 8.0.46-37
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sa1793d8_kerala`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-11-03 14:01:51');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `phone` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `ticket` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `ticket_count` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `email`, `city`, `state`, `phone`, `ticket`, `ticket_count`, `amount`, `created_at`) VALUES
(1, 'Avasdf', 'akma@gmail.com', 'Luckno', 'AsTa', '8800388752', '4523453, KL590005, KL590058', '2', 100.00, '2026-05-19 18:33:22'),
(2, 'Avinash Maurya', 'akmaurya31@gmail.com', 'Musafirkhana', 'Uttar Pradesh', '08800388752', 'KL590082, KL590028, KL590045', '3', 150.00, '2026-10-31 11:38:23'),
(3, 'Avinash Maurya', 'akmaurya31@gmail.com', 'Musafirkhana', 'Uttar Pradesh', '08800388752', 'KL590039, KL590097, KL590000', '3', 150.00, '2026-10-31 11:38:39'),
(4, 'Rishu Kumar', 'thcrishukr@gmail.com', 'Delhi', 'UP', '324234234', 'KL590095, KL590049, KL590078', '3', 150.00, '2026-11-03 09:45:01'),
(5, 'Rishu Kumar dd', 'thcrishukr@gmail.com', 'Delhi', 'UP', '4444555', 'KL590068, KL590011, KL590034', '3', 150.00, '2026-11-03 09:54:01'),
(6, 'Rishu Kumar', 'thvrishuu@gmail.com', 'New Delhi', 'Delhi', '09038879314', 'KL590028, KL590064, KL590022', '3', 150.00, '2026-11-03 13:36:01'),
(7, 'Rishu Kumar', 'thvrishuu@gmail.com', 'New Delhi', 'Delhi', '09038879314', 'KL590097, KL590024, KL590035, KL590086', '4', 200.00, '2026-11-19 16:35:38'),
(8, 'Rishu Kumar', 'thvrishuu@gmail.com', 'New Delhi', 'Delhi', '09038879314', 'KL590025, KL590091', '2', 100.00, '2026-11-19 16:38:01'),
(9, 'Kumar KR', 'kumik4682@gmail.com', 'Bengaluru', 'Karnataka', '9663864298', 'KL590055', '1', 50.00, '2026-11-20 15:39:43'),
(10, 'Kumar KR', 'kumik4682@gmail.com', 'Bengaluru', 'Karnataka', '9663864298', 'KL590055', '1', 50.00, '2026-11-20 15:39:44'),
(11, 'Kumar KR', 'kumik4682@gmail.com', 'Bengaluru', 'Karnataka', '9663864298', 'KL590055, KL590016', '2', 100.00, '2026-11-20 15:40:07'),
(12, 'Rishu Kumar', 'thcrishukr@gmail.com', 'Delhi', 'UP', '444111155', 'KL590089, KL590060', '2', 100.00, '2026-11-21 21:07:43');

-- --------------------------------------------------------

--
-- Table structure for table `winners`
--

CREATE TABLE `winners` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `ticket_number` varchar(100) NOT NULL,
  `created_date` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `winners`
--

INSERT INTO `winners` (`id`, `name`, `phone`, `ticket_number`, `created_date`) VALUES
(1, 'Rohit', '892938232', 'KL234234234', '2026-11-03 14:18:28'),
(2, 'Roopa.n', '9080678370', 'KL94945', '2026-11-03 14:45:37'),
(3, 'Santosh Bidari', '9529252818', 'KL11558', '2026-11-04 15:18:10'),
(4, 'Adinarayana A', '9972131674', 'KL055406', '2026-11-04 15:18:41'),
(5, 'Mahesh Kumar', '7406657942', 'KL534444', '2026-11-04 15:19:08'),
(6, 'Guru benakanahalli', '9686998305', 'KL063445', '2026-11-06 15:00:23'),
(7, 'Shashank.p', '7204818913', 'KL14604', '2026-11-06 15:00:50'),
(8, 'Channappa', '9008413798', 'KL812546', '2026-11-06 15:01:22'),
(9, 'Mahesh', '7026816917', 'KL332233', '2026-11-06 15:01:42'),
(10, 'JA.venkatesha', '9035877449', 'KL812546', '2026-11-06 15:02:07'),
(11, 'Jayarama.mandya', '91088665497', 'KL812546', '2026-11-07 15:50:50'),
(12, 'ಮಂಜು... ಕೇರಿ ಮುತ್ತಳ್ಳಿ.', '9008341649', 'KL675249', '2026-11-07 15:51:16'),
(13, 'Gajendra', '9743252753', 'KL243723', '2026-11-09 15:42:47'),
(14, 'Vasantha K R', '9611944538', 'KL944274', '2026-11-09 15:43:14'),
(15, 'Bhaskar Pujari K', '9008822351', 'KL949345', '2026-11-09 15:43:59'),
(16, 'ANJINAPPA M', '8762445578', 'KL010410', '2026-11-09 17:57:53'),
(17, 'Padmavathi', '9740281720', 'KL267082', '2026-11-10 14:37:30'),
(18, 'Ravi', '8861875636', 'KL779849', '2026-11-10 14:38:01'),
(19, 'Amrutha', '7795519826', 'KL85572', '2026-11-10 14:38:50'),
(20, 'Rupa shashikumar', '7795450674', 'KL882991', '2026-11-10 14:58:17'),
(21, 'Veena', '9964212594', 'KL010414', '2026-11-13 17:06:27'),
(22, 'MADHU', '9481341189', 'KL20559', '2026-11-13 17:07:14'),
(23, 'ಮಂಜು... ಕೇರಿ ಮುತ್ತಳ್ಳಿ.', '9008341649', 'KL875684', '2026-11-13 17:07:42'),
(24, 'Basava raga', '7483007217', 'KL222211', '2026-11-13 17:09:18'),
(25, 'Chandrasekhar', '9945463466', 'KL441204', '2026-11-13 17:10:28'),
(26, 'Chandrasekhar', '9945463466', 'KL441204', '2026-11-13 17:11:12'),
(27, 'D SURESH', '9739365572', 'KL571342', '2026-11-13 17:11:39'),
(28, 'ERAPPA K', '7483001607', 'KL72592', '2026-11-13 17:12:38'),
(29, 'Parushuraama', '8884073538', 'KL074252', '2026-11-14 16:51:51'),
(30, 'Nanjundappa', '8970992752', 'KL78666', '2026-11-14 16:52:19'),
(31, 'Somashekar', '9686945421', 'KL454521', '2026-11-14 16:52:48'),
(32, 'Prakash d n', '8310277749', 'KL09779', '2026-11-14 16:53:40'),
(33, 'M Ravi', '8722275678', 'KL812546', '2026-11-14 16:54:18'),
(34, 'Rajeshwari', '9972877953', 'KL733394', '2026-11-14 16:54:45'),
(35, 'Rajeshwari', '9972877953', 'KL733394', '2026-11-14 16:55:56'),
(36, 'Jagadish udakeri', '7019627721', 'KL173379', '2026-11-14 16:56:54'),
(37, 'Manikanta', '9535690604', 'KL871020', '2026-11-14 16:57:29'),
(38, 'Mohan Kumar', '9902178193', 'KL694320', '2026-11-14 16:59:35'),
(39, 'Gowramma', '8971360981', 'KL24898', '2026-11-16 15:18:29'),
(40, 'KL72777', '8497054646', 'KL72777', '2026-11-16 15:19:16'),
(41, 'Yallappa', '8497054646', 'Yallappa KL72777', '2026-11-16 15:20:06'),
(42, 'R Jyothi', '9663517234', 'KL72777', '2026-11-16 15:20:36'),
(43, 'Hemavathi', '7795320535', 'KL60530', '2026-11-16 15:21:08'),
(44, 'Pramila', '7353373678', 'KL78666', '2026-11-16 15:21:49'),
(45, 'Mudduraja', '9591969074', 'KL94174', '2026-11-16 15:22:27'),
(46, 'Nuha Fatima', '9740270603', 'KL20062', '2026-11-16 15:22:47'),
(47, 'Shantaveerayya bhavi', '9980709070', 'BK503105', '2026-11-16 16:05:59'),
(48, 'Thim Raju B S', '7760170632', 'KL762521', '2026-11-16 16:06:26'),
(49, 'Jnaneshwara  n', '9945432309', 'KL949345', '2026-11-16 16:06:54'),
(50, 'Jnaneshwara  n', '9945432309', 'KL949345', '2026-11-16 16:24:11'),
(51, 'BHARATHI', '9538361477', 'KL357599', '2026-11-19 16:32:45'),
(52, 'Harshith', '9513789515', 'KL725272', '2026-11-19 16:33:35'),
(53, 'Nagarathn', '9945351983', 'KL949295', '2026-11-19 16:34:06'),
(54, 'Umesh Basappa Dollin', '8217242948', 'KL815314', '2026-11-19 16:59:49'),
(55, 'Chandra M', '8548914824', 'KL312326', '2026-11-20 15:20:48'),
(56, 'Kumar K R', '9663864298', 'KL324441', '2026-11-20 15:21:26'),
(57, 'Krishna murthy', '9008493106', 'KL055406', '2026-11-20 15:22:04'),
(58, 'PRAjWAL K R', '8123433219', 'KL201359', '2026-11-20 15:23:00'),
(59, 'Raghu s', '6361193055', 'KL816328', '2026-11-20 15:23:31'),
(60, 'ಗೀತಾ.', '9141632120', 'KL464444', '2026-11-20 15:24:22'),
(61, 'Mahalakshmi', '8147045938', 'KL504279', '2026-11-21 18:13:32'),
(62, 'ranganath motilal Rathod', '9686468977', 'KL246830', '2026-11-21 18:14:07'),
(63, 'M chittappa', '6361589968', 'KL584019', '2026-11-21 18:14:44'),
(64, 'Kallesha T', '9164091036', 'KL246830', '2026-11-25 13:09:01'),
(65, 'veerabhadra,D,H', '8310061374', 'KL465738', '2026-11-25 13:09:37'),
(66, 'Sharanu Totad', '7337837295', 'KL222211', '2026-11-25 13:09:59'),
(67, 'Punith ramanagara', '9731048695', 'KL949295', '2026-11-25 13:10:25'),
(68, 'Virabhadrayya', '8660415985', 'KL222211', '2026-11-25 13:10:55'),
(69, 'Manjunath C', '8618079076', 'KL981654', '2026-11-28 15:27:01'),
(70, 'Sanjay', '7975012805', 'KL893620', '2026-11-28 15:27:47'),
(71, 'G manjunath', '9740175607', 'KL590241', '2026-11-30 15:50:06'),
(72, 'Balappa.malli', '6366876150', 'KL340786', '2026-12-02 14:58:51'),
(73, 'Shivraj kolkar', '8746087096', 'KL332233', '2026-12-03 14:41:41'),
(74, 'Lakshamamma Hanumapura', '9071180257', 'KL863360', '2026-12-03 14:42:13'),
(75, 'Lakshamamma Hanumapura', '9071180257', 'KL863360', '2026-12-03 14:44:43'),
(76, 'Mahadev', '7676060143', 'KL465738', '2026-12-03 15:53:35'),
(77, 'Shivu', '9972572061', 'KL905361', '2026-12-03 15:54:15'),
(78, 'Shivu', '9972572061', 'KL905361', '2026-12-03 16:18:45'),
(79, 'Shivu', '9972572061', 'KL905361', '2026-12-03 16:20:14'),
(80, 'BHARATHI', '9538361477', 'KL429520', '2026-12-03 16:20:43'),
(81, 'Rukmini R', '7829275560', 'KL248918', '2026-12-04 16:59:39'),
(82, 'Lochana a', '9663433658', 'KL234837', '2026-12-04 17:00:20'),
(83, 'Sangamesh lonar', '9606757715', 'KL3147686', '2026-12-04 17:00:43'),
(84, 'ಶರಣ್ ಪ', '9902284679', 'KL534444', '2026-12-04 17:01:09'),
(85, 'Naveen G Chalamatti', '9741025956', 'KL700207', '2026-12-04 17:01:37'),
(86, 'Moula', '9945544357', 'KL340786', '2026-12-05 16:58:33'),
(87, 'Aruna chari', '9535418850', 'KL100100', '2026-12-05 16:59:23'),
(88, 'Vishkumar', '9900294981', 'KL111770', '2026-12-05 17:00:05'),
(89, 'Pandurangayya', '9902422138', 'KL534444', '2026-12-09 15:56:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `winners`
--
ALTER TABLE `winners`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `winners`
--
ALTER TABLE `winners`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
