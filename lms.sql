-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jun 21, 2025 at 02:56 PM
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
-- Database: `lms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(3) NOT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `name`, `password`) VALUES
(1, 'admin@shristi.com', 'admin', '21232f297a57a5a743894a0e4a801fc3');

-- --------------------------------------------------------

--
-- Table structure for table `digital_books`
--

CREATE TABLE `digital_books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL,
  `author` varchar(255) DEFAULT NULL,
  `pdf_file` varchar(255) DEFAULT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `digital_books`
--

INSERT INTO `digital_books` (`id`, `title`, `category`, `author`, `pdf_file`, `uploaded_at`) VALUES
(1, 'Computer Network Lab Report', 'BCA 5th', 'Shristi Sharma', '../uploads/CN.pdf', '2025-05-30 22:16:13'),
(2, 'Computer Graphics Note', 'BCA 5th', 'RK Thapa', '../uploads/CG-1.pdf', '2025-05-31 13:52:13'),
(3, 'MIS Report', 'BCA 5th', 'Shristi Sharma', '../uploads/Mis.pdf', '2025-05-31 13:56:26'),
(4, 'Distributed System', 'BCA 6th', 'Prashant Ghimire', '../uploads/chapter-2.pdf', '2025-05-31 14:13:56');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(19, 9, 'Your book reservation request is pending admin approval.', 0, '2025-06-08 10:07:08'),
(20, 9, 'Your book reservation has been approved by admin.', 0, '2025-06-08 10:07:58'),
(21, 9, 'Your reservation for \'English\' has expired.', 0, '2025-06-09 15:44:57');

-- --------------------------------------------------------

--
-- Table structure for table `reg_student`
--

CREATE TABLE `reg_student` (
  `id` int(3) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `roll` int(5) NOT NULL,
  `contact` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reg_student`
--

INSERT INTO `reg_student` (`id`, `fullname`, `roll`, `contact`, `email`, `user_name`, `password`) VALUES
(9, 'Shristee Thapa', 20, '161974861', 'shristisharma313@gmail.com', 'shristee', '92cb1394a5b815a8325804da10ef06a5'),
(10, 'Anu KC', 2, '9800000000', 'anu@gmail.com', 'anu', '89a4b5bd7d02ad1e342c960e6a98365c');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_book`
--

CREATE TABLE `tbl_book` (
  `id` int(11) NOT NULL,
  `book_name` varchar(250) NOT NULL,
  `isbnno` varchar(250) NOT NULL,
  `author` varchar(250) NOT NULL,
  `publisher` varchar(250) NOT NULL,
  `price` varchar(250) NOT NULL,
  `quantity` varchar(250) NOT NULL,
  `category` varchar(250) NOT NULL,
  `availability` tinyint(4) NOT NULL COMMENT '1=available, 0=not available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_book`
--

INSERT INTO `tbl_book` (`id`, `book_name`, `isbnno`, `author`, `publisher`, `price`, `quantity`, `category`, `availability`, `created_at`) VALUES
(1, 'Harry Potter', '212', 'JK Rowling', ' Hermione Granger', '400', '1', 'Novel', 1, '2025-06-07 10:03:42'),
(2, 'English', '12334', 'JK Rowling', 'Indra KC', '400', '17', 'BCA', 1, '2025-06-08 16:15:17'),
(4, 'Economics', '4532', 'SK Jha', 'Ramesh Kafle', '600', '9', 'BBA', 1, '2025-06-07 05:32:44'),
(5, 'Network Programming', '200', 'Resham Bahadur Pun', 'KEC Publication', '550', '10', 'BCA', 1, '2025-06-17 13:10:47'),
(6, 'Mobile Programming', '311', 'Resham Bahadur Pun', 'KEC Publication', '700', '10', 'BCA', 1, '2025-06-17 13:11:32');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `id` int(11) NOT NULL,
  `category_name` varchar(250) NOT NULL,
  `status` tinyint(4) NOT NULL COMMENT '1=active, 0=inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`id`, `category_name`, `status`, `created_at`) VALUES
(1, 'Novel', 1, '2025-04-10 04:33:00'),
(2, 'BCA ', 1, '2025-05-30 01:16:51'),
(3, 'Csit', 1, '2025-05-30 01:16:36'),
(4, 'BBA', 1, '2025-05-30 01:17:53');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_issue`
--

CREATE TABLE `tbl_issue` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(250) NOT NULL,
  `issue_date` varchar(250) NOT NULL,
  `due_date` varchar(250) NOT NULL,
  `status` varchar(250) NOT NULL DEFAULT '0' COMMENT '3=request sent, 1=accept, 2=reject',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `fine_status` enum('Pending','Paid') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_issue`
--

INSERT INTO `tbl_issue` (`id`, `book_id`, `user_id`, `user_name`, `issue_date`, `due_date`, `status`, `created_at`, `fine_status`) VALUES
(32, 2, 10, 'anu', '2025-06-08', '2025-06-23', '1', '2025-06-08 16:15:17', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_reserve`
--

CREATE TABLE `tbl_reserve` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `reserve_date` date DEFAULT NULL,
  `expire_date` date DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_reserve`
--

INSERT INTO `tbl_reserve` (`id`, `book_id`, `user_id`, `user_name`, `reserve_date`, `expire_date`, `status`, `created_at`) VALUES
(12, 1, 10, 'anu', '2025-06-07', '2025-06-14', 4, '2025-06-07 08:59:15'),
(13, 1, 9, 'shristee', '2025-06-07', '2025-06-14', 4, '2025-06-07 09:44:52'),
(14, 3, 10, 'anu', '2025-06-07', '2025-06-14', 4, '2025-06-07 10:43:54'),
(15, 3, 10, 'anu', '2025-06-07', '2025-06-14', 1, '2025-06-07 21:55:15'),
(16, 2, 9, 'shristee', '2025-06-01', '2025-06-08', 3, '2025-06-01 10:10:07');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_return`
--

CREATE TABLE `tbl_return` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(250) NOT NULL,
  `return_date` varchar(250) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_return`
--

INSERT INTO `tbl_return` (`id`, `book_id`, `user_id`, `user_name`, `return_date`, `created_at`) VALUES
(1, 1, 2, 'shristi', '2025-04-10', '2025-04-10 04:39:36'),
(2, 1, 3, 'shristi', '2025-05-16', '2025-05-16 04:51:03'),
(4, 1, 3, 'shristi', '2025-05-29', '2025-05-29 16:44:48'),
(5, 1, 1, 'rosy', '2025-05-30', '2025-05-30 01:36:03'),
(10, 3, 9, 'shristee', '2025-05-31', '2025-05-31 14:01:16'),
(14, 4, 9, 'shristee', '2025-06-07', '2025-06-07 05:32:44'),
(15, 1, 9, 'shristee', '2025-06-07', '2025-06-07 05:58:47'),
(16, 1, 10, 'anu', '2025-06-07', '2025-06-07 09:04:00'),
(17, 3, 10, 'anu', '2025-06-07', '2025-06-07 09:22:57'),
(18, 1, 10, 'anu', '2025-06-07', '2025-06-07 09:46:07'),
(19, 1, 9, 'shristee', '2025-06-07', '2025-06-07 09:47:23'),
(20, 1, 9, 'shristee', '2025-06-07', '2025-06-07 09:50:02'),
(21, 1, 10, 'anu', '2025-06-07', '2025-06-07 09:50:49'),
(22, 1, 10, 'anu', '2025-06-07', '2025-06-07 10:03:11'),
(23, 1, 9, 'shristee', '2025-06-07', '2025-06-07 10:03:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `digital_books`
--
ALTER TABLE `digital_books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reg_student`
--
ALTER TABLE `reg_student`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_book`
--
ALTER TABLE `tbl_book`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_issue`
--
ALTER TABLE `tbl_issue`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_reserve`
--
ALTER TABLE `tbl_reserve`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_return`
--
ALTER TABLE `tbl_return`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `digital_books`
--
ALTER TABLE `digital_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `reg_student`
--
ALTER TABLE `reg_student`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_book`
--
ALTER TABLE `tbl_book`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_issue`
--
ALTER TABLE `tbl_issue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tbl_reserve`
--
ALTER TABLE `tbl_reserve`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_return`
--
ALTER TABLE `tbl_return`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
