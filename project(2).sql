-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 16, 2025 at 06:38 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password`) VALUES
(1, 'AAA', 'AAA');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('Present','Absent','Leave') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `student_id`, `subject_id`, `faculty_id`, `attendance_date`, `status`) VALUES
(36, 49, 1, 2, '2025-10-03', 'Present'),
(37, 50, 1, 2, '2025-10-03', 'Leave'),
(38, 51, 1, 2, '2025-10-03', 'Present'),
(39, 52, 1, 2, '2025-10-03', 'Present'),
(40, 53, 1, 2, '2025-10-03', 'Present'),
(41, 54, 1, 2, '2025-10-03', 'Present'),
(42, 1, 1, 2, '2025-10-03', 'Absent'),
(43, 2, 1, 2, '2025-10-03', 'Present'),
(44, 8, 1, 2, '2025-10-03', 'Present'),
(45, 9, 1, 2, '2025-10-03', 'Present'),
(46, 12, 1, 2, '2025-10-03', 'Present'),
(47, 1, 1, 2, '2025-10-07', 'Absent'),
(48, 2, 1, 2, '2025-10-07', 'Present'),
(49, 8, 1, 2, '2025-10-07', 'Present'),
(50, 9, 1, 2, '2025-10-07', 'Present'),
(51, 12, 1, 2, '2025-10-07', 'Present'),
(52, 1, 1, 2, '2025-10-09', 'Present'),
(53, 2, 1, 2, '2025-10-09', 'Leave'),
(54, 8, 1, 2, '2025-10-09', 'Present'),
(55, 9, 1, 2, '2025-10-09', 'Present'),
(56, 12, 1, 2, '2025-10-09', 'Present'),
(57, 1, 1, 2, '2025-10-11', 'Present'),
(58, 2, 1, 2, '2025-10-11', 'Present'),
(59, 8, 1, 2, '2025-10-11', 'Present'),
(60, 9, 1, 2, '2025-10-11', 'Present'),
(61, 12, 1, 2, '2025-10-11', 'Present'),
(62, 1, 1, 2, '2025-10-10', 'Absent'),
(63, 2, 1, 2, '2025-10-10', 'Present'),
(64, 8, 1, 2, '2025-10-10', 'Present'),
(65, 9, 1, 2, '2025-10-10', 'Present'),
(66, 12, 1, 2, '2025-10-10', 'Present'),
(67, 4, 1, 2, '2025-10-10', 'Absent'),
(68, 13, 1, 2, '2025-10-10', 'Present'),
(69, 14, 1, 2, '2025-10-10', 'Present'),
(70, 15, 1, 2, '2025-10-10', 'Present'),
(71, 1, 1, 2, '2025-11-14', 'Present'),
(72, 2, 1, 2, '2025-11-14', 'Present'),
(73, 8, 1, 2, '2025-11-14', 'Absent'),
(74, 9, 1, 2, '2025-11-14', 'Present'),
(75, 12, 1, 2, '2025-11-14', 'Present'),
(76, 76, 5, 2, '2025-11-15', 'Present'),
(77, 77, 5, 2, '2025-11-15', 'Absent'),
(78, 78, 5, 2, '2025-11-15', 'Present'),
(79, 79, 5, 2, '2025-11-15', 'Present'),
(80, 80, 5, 2, '2025-11-15', 'Present'),
(81, 101, 5, 2, '2025-11-15', 'Present'),
(82, 76, 1, 2, '2025-12-11', 'Present'),
(83, 77, 1, 2, '2025-12-11', 'Present'),
(84, 78, 1, 2, '2025-12-11', 'Present'),
(85, 79, 1, 2, '2025-12-11', 'Present'),
(86, 80, 1, 2, '2025-12-11', 'Present'),
(87, 101, 1, 2, '2025-12-11', 'Leave'),
(88, 25, 2, 2, '2025-11-13', 'Present'),
(89, 26, 2, 2, '2025-11-13', 'Absent'),
(90, 27, 2, 2, '2025-11-13', 'Present'),
(91, 28, 2, 2, '2025-11-13', 'Present'),
(92, 29, 2, 2, '2025-11-13', 'Present'),
(93, 104, 2, 2, '2025-11-13', 'Present'),
(94, 141, 2, 2, '2025-11-13', 'Present');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `course_id` int(11) NOT NULL,
  `course_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`course_id`, `course_name`) VALUES
(1, 'bca'),
(2, 'bba');

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `faculty_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `course_name` varchar(50) NOT NULL,
  `sem_name` varchar(20) NOT NULL,
  `address` varchar(100) DEFAULT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`faculty_id`, `name`, `email`, `subject`, `course_name`, `sem_name`, `address`, `password`) VALUES
(2, 'abc', 'abc@gmail.com', 'python', 'bca', '5', 'jamnagar', 'abc');

-- --------------------------------------------------------

--
-- Table structure for table `leave`
--

CREATE TABLE `leave` (
  `Leave_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `Leave_from` date NOT NULL,
  `Leave_to` date NOT NULL,
  `reason` text NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave`
--

INSERT INTO `leave` (`Leave_id`, `student_id`, `name`, `email`, `Leave_from`, `Leave_to`, `reason`, `status`) VALUES
(1, 0, 'siya pabari', 'pabarisiya@gmail.com', '2025-08-21', '2025-08-30', 'i am not available', 'Approved'),
(2, 0, 'bhoomi', 'bhoomizolai@gmail.co', '2025-08-14', '2025-08-16', 'i am not available', 'Approved'),
(3, 0, 'vaishnavi chandarana', 'vaishnavi@gmail.com', '2025-08-14', '2025-08-16', 'i am ill', 'Rejected'),
(4, 0, 'abc', 'abc@gmail.com', '2025-08-15', '2025-08-23', 'i am ill', 'Pending'),
(5, 0, 'hetansh pabari', 'hetanshpabari@gmail.', '2025-08-15', '2025-08-18', 'i am not available', 'Pending'),
(6, 0, 'bhoomi zolai', 'bhoomizolai@gmail.co', '2025-08-08', '2025-08-18', 'go to janmastmi vacation', 'Pending'),
(7, 0, 'khushi thobhani', 'khushithobhani11@gma', '2025-08-23', '2025-08-23', 'i am not available', 'Pending'),
(8, 0, 'khushi thobhani', 'khushithobhani11@gma', '2025-09-03', '2025-09-11', 'i am not available', 'Pending'),
(9, 0, 'abc', 'abc@gmail.com', '2025-09-03', '2025-09-04', 'i am not available', 'Pending'),
(10, 0, 'bhoomi', 'bhoomizolai@gmail.co', '2025-10-03', '2025-10-04', 'i am not available', 'Pending'),
(11, 0, 'siya', 'pabarisiya@gmail.com', '2025-10-10', '2025-10-11', 'i am illl.', 'Pending'),
(12, 0, 'xyz', 'xyz@gmail.com', '2025-10-02', '2025-10-03', 'i am ill', 'Pending'),
(13, 0, 'urvashi', 'urvashi@gmail.com', '2025-10-02', '2025-10-04', 'i am ill', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `student profile`
--

CREATE TABLE `student profile` (
  `name` varchar(20) NOT NULL,
  `roll_no` int(11) NOT NULL,
  `email` varchar(30) NOT NULL,
  `phone` int(11) NOT NULL,
  `course_name` varchar(10) NOT NULL,
  `sem_name` varchar(10) NOT NULL,
  `div_name` varchar(10) NOT NULL,
  `address` text NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `rollno` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(100) DEFAULT NULL,
  `course_name` varchar(50) NOT NULL,
  `sem_name` varchar(20) NOT NULL,
  `div_name` varchar(5) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `rollno`, `name`, `email`, `address`, `course_name`, `sem_name`, `div_name`, `password`) VALUES
(1, 49, 'siya', 'pabarisiya@gmail.com', 'jamnagar', 'bca', '5', 'b', 'siya'),
(2, 2, 'bhoomi zolai', 'bhoomizolai@gmail.com', 'dwarka', 'bca', '5', 'b', 'bhoomi'),
(4, 3, 'khushi Thobhani', 'khushi@gmail.com', 'okha', 'bca', '5', 'A', 'khushi'),
(6, 5, 'nidhi', 'nidhi@gmail.com', 'jamnagar', 'bca', '5', 'C', 'nidhi'),
(7, 6, 'bhavati kotecha', 'bhavati@gmail.com', 'raval', 'bca', '5', 'C', 'bhavati'),
(8, 29, 'hemanshi', 'hemanshi@gmail.com', 'jamnagar', 'bca', '5', 'b', 'hemanshi'),
(9, 45, 'manali', 'manali@gmail.com', 'porbandar', 'bca', '5', 'b', 'manali'),
(12, 7, 'apeksha', 'apeksha@gmail.com', 'rajkot', 'bca', '5', 'b', 'apeksha'),
(13, 9, 'dhruvi', 'dhruvi@gmail.com', 'ahemdabad', 'bca', '5', 'A', 'dhruvi'),
(14, 10, 'Ridhhi', 'Ridhhi@gmail.com', 'rajkot', 'bca', '5', 'A', 'ridhhi'),
(15, 11, 'payal', 'payal@gmail.com', 'jamnagar', 'bca', '5', 'A', 'payal'),
(16, 12, 'nikita', 'nikita@gmail.com', 'baroda', 'bca', '5', 'C', 'nikita'),
(17, 13, 'dipali', 'dipali@gmail.com', 'porbandar', 'bca', '5', 'C', 'dipali'),
(18, 14, 'mudra', 'mudra@gmail.com', 'rajkot', 'bca', '5', 'C', 'mudra'),
(19, 15, 'hetal', 'hetal@gmail.com', 'surat', 'bca', '1', 'A', 'hetal'),
(21, 16, 'sneha', 'sneha@gmail.com', 'okha', 'bca', '1', 'A', 'sneha'),
(22, 17, 'tisha', 'tisha@gmail.com', 'baroda', 'bca', '1', 'A', 'tisha'),
(23, 18, 'Ankita', 'ankita@gmail.com', 'baroda', 'bca', '1', 'A', 'ankita'),
(24, 19, 'Anjali', 'anjali@gmail.com', 'porbandar', 'bca', '1', 'A', 'anjali'),
(25, 20, 'Diya', 'diya@gmail.com', 'jamnagar', 'bca', '1', 'b', 'diya'),
(26, 21, 'juhi', 'juhi@gmail.com', 'porbandar', 'bca', '1', 'b', 'juhi'),
(27, 22, 'kiran', 'kiran@gmail.com', 'ahemdabad', 'bca', '1', 'b', 'kiran'),
(28, 23, 'Ruchi', 'ruchi@gmail.com', 'dwarka', 'bca', '1', 'b', 'ruchi'),
(29, 24, 'khushbu', 'khushbu@gmail.com', 'veraval', 'bca', '1', 'b', 'khushbu'),
(30, 25, 'vrunda', 'vruda@gmail.com', 'ahemdabad', 'bca', '1', 'C', 'vrunda'),
(34, 27, 'pinal', 'pinal@gmail.com', 'ahemdabad', 'bca', '1', 'c', 'pinal'),
(35, 26, 'mital', 'mital@gmail.com', 'rajkot', 'bca', '1', 'C', 'mital'),
(36, 28, 'mishri', 'mishri@gmail.com', 'dwarka', 'bca', '1', 'C', 'mishri'),
(37, 30, 'shreya', 'shreya@gmail.com', 'vapi', 'bca', '1', 'C', 'shreya'),
(38, 31, 'meera', 'meera@gmail.com', 'okha', 'bca', '4', 'A', 'meera'),
(39, 32, 'kashish', 'kashish@gmail.com', 'dwarka', 'bca', '2', 'A', 'kashish'),
(40, 33, 'janvi', 'janvi@gmail.com', 'bhanvad', 'bca', '2', 'A', 'janvi'),
(41, 34, 'Raksha', 'raksha@gmail.com', 'dwarka', 'bca', '2', 'A', 'raksha'),
(42, 35, 'shruti', 'shruti@gmail.com', 'porbandar', 'bca', '2', 'A', 'shruti'),
(43, 36, 'bansi', 'bansi@gmail.com', 'raval', 'bca', '2', 'b', 'bansi'),
(45, 37, 'shreeya', 'shreeya@gmail.com', 'raval', 'bca', '2', 'B', 'shreeya'),
(46, 38, 'niyati', 'niyati@gmail.com', 'jamnagar', 'bca', '2', 'b', 'niyati'),
(47, 39, 'sangeeta', 'sangeeta@gmail.com', 'raval', 'bca', '2', 'b', 'sangeeta'),
(48, 40, 'mahek', 'mahek@gmail.com', 'mithapur', 'bca', '2', 'b', 'mahek'),
(49, 41, 'hetvi', 'hetvi@gmail.com', 'jamnagar', 'bca', '2', 'C', 'hetvi'),
(50, 42, 'hetansh', 'hetansh@gmail.com', 'raval', 'bca', '2', 'C', 'hetansh'),
(51, 43, 'ansh', 'ansh@gmail.com', 'raval', 'bca', '2', 'C', 'ansh'),
(52, 44, 'trupti', 'trupti@gmail.com', 'raval', 'bca', '2', 'C', 'trupti'),
(53, 46, 'nirali', 'nirali@gmail.com', 'baroda', 'bca', '2', 'C', 'nirali'),
(54, 47, 'darshna', 'darshna@gmail.com', 'jamnagar', 'bca', '2', 'C', 'darshna'),
(55, 48, 'kajal', 'kajal@gmail.com', 'raval', 'bca', '3', 'A', 'kajal'),
(56, 50, 'priti', 'priti@gmail.com', 'dwarka', 'bca', '3', 'A', 'priti'),
(57, 51, 'meena', 'meena@gmail.com', 'raval', 'bca', '3', 'A', 'meena'),
(58, 52, 'purva', 'purva@gmail.com', 'khambhalia', 'bca', '3', 'A', 'purva'),
(59, 53, 'dwisha', 'dwisha@gmail.com', 'khambhalia', 'bca', '3', 'A', 'dwisha'),
(60, 54, 'shweta', 'shweta@gmail.com', 'porbandar', 'bca', '3', 'b', 'shweta'),
(61, 55, 'priyanka', 'priyanka@gmail.com', 'porbandar', 'bca', '3', 'b', 'priyanka'),
(62, 56, 'priya', 'priya@gmail.com', 'mithapur', 'bca', '3', 'b', 'priya'),
(63, 57, 'sakshi', 'sakshi@gmail.com', 'dwarka', 'bca', '3', 'b', 'sakshi'),
(64, 58, 'muskan', 'muskan@gmail.com', 'dwarka', 'bca', '3', 'b', 'muskan'),
(65, 59, 'hasti', 'hasti@gmail.com', 'porbandar', 'bca', '3', 'C', 'hasti'),
(66, 60, 'vaishnavi', 'vaishnavi@gmail.com', 'raval', 'bca', '3', 'C', 'vaishnavi'),
(67, 61, 'hiloni', 'hiloni@gmail.com', 'ahemdabad', 'bca', '3', 'C', 'hiloni'),
(68, 62, 'manshi', 'mansi@gmail.com', 'porbandar', 'bca', '3', 'C', 'mansi'),
(69, 63, 'sidhhi', 'sidhhi@gmail.com', 'rajkot', 'bca', '3', 'C', 'sidhhi'),
(70, 64, 'sejal', 'sejal@gmail.com', 'rajkot', 'bca', '4', 'A', 'sejal'),
(71, 65, 'mitanshi', 'mitanshi@gmail.com', 'porbandar', 'bca', '4', 'A', 'mitanshi'),
(72, 66, 'riya', 'riya@gmail.com', 'rajkot', 'bca', '4', 'A', 'riya'),
(73, 67, 'bharti', 'bharti@gmail.com', 'dwarka', 'bca', '4', 'a', 'bharti'),
(74, 68, 'bhavna', 'bhavana@gmail.com', 'jamnagar', 'bca', '4', 'A', 'bhavna'),
(75, 69, 'anandi', 'anandi@gmail.com', 'dwarka', 'bca', '4', 'A', 'anandi'),
(76, 70, 'bhavanshi', 'bhavanshi@gmail.com', 'jamnagar', 'bca', '4', 'b', 'bhavanshi'),
(77, 71, 'vishwa', 'vishwa@gmail.com', 'jamnagar', 'bca', '4', 'B', 'vishwa'),
(78, 72, 'maanya', 'maanya@gmail.com', 'banglore', 'bca', '4', 'b', 'maanya'),
(79, 73, 'mishti', 'mishti@gmail.com', 'banglore', 'bca', '4', 'b', 'mishti'),
(80, 74, 'nita', 'nita@gmail.com', 'banglore', 'bca', '4', 'B', 'nita'),
(81, 75, 'priyanshi', 'priyanshi@gmail.com', 'jamnagar', 'bca', '4', 'C', 'priyanshi'),
(82, 76, 'chetna', 'chetna@gmail.com', 'dwarka', 'bca', '4', 'C', 'chetna'),
(83, 77, 'kunj', 'kunj@gmail.com', 'jamnagar', 'bca', '4', 'C', 'kunj'),
(84, 78, 'visakha', 'visakha@gmail.com', 'porbandar', 'bca', '4', 'C', 'visakha'),
(85, 79, 'bhumika', 'bhumika@gmail.com', 'jamnagar', 'bca', '4', 'C', 'bhumika'),
(86, 80, 'drashti', 'drashti@gmail.com', 'rajkot', 'bca', '6', 'A', 'drashti'),
(87, 81, 'krupa', 'krupa@gmail.com', 'jamnagar', 'bca', '6', 'A', 'krupa'),
(88, 82, 'brinda', 'brinda@gmail.com', 'porbandar', 'bca', '6', 'A', 'brinda'),
(89, 83, 'vaishali', 'vaishali@gmail.com', 'rajkot', 'bca', '6', 'A', 'vaishali'),
(90, 84, 'daksha', 'daksha@gmail.com', 'raval', 'bca', '6', 'A', 'daksha'),
(91, 85, 'dhruvika', 'dhruvika@gmail.com', 'raval', 'bca', '6', 'b', 'dhruvika'),
(92, 86, 'dhara', 'dhara@gmail.com', 'raval', 'bca', '6', 'b', 'dhara'),
(93, 87, 'dipti', 'dipti@gmail.com', 'ahemdabad', 'bca', '6', 'b', 'dipti'),
(94, 88, 'disha', 'disha@gmail.com', 'raval', 'bca', '6', 'b', 'disha'),
(95, 89, 'hemali', 'hemali@gmail.com', 'dwarka', 'bca', '6', 'b', 'hemali'),
(96, 90, 'ridhisha', 'ridhisha@gmail.com', 'khambhalia', 'bca', '6', 'C', 'ridhisha'),
(97, 91, 'gopi', 'gopi@gmail.com', 'ahemdabad', 'bca', '6', 'C', 'gopi'),
(98, 92, 'harsha', 'harsha@gmail.com', 'jamnagar', 'bca', '6', 'C', 'harsha'),
(99, 93, 'hira', 'hira@gmail.com', 'porbandar', 'bca', '6', 'C', 'hira'),
(100, 95, 'hiral', 'hiral@gmail.com', 'raval', 'bca', '6', 'C', 'hiral'),
(101, 96, 'bhumi simariya', 'bhumi@gmail.com', 'jamnagar', 'bca', '4', 'b', 'bhumi'),
(102, 97, 'mahi', 'mahi@gmail.com', 'jamnagar', 'bca', '1', 'A', 'mahi'),
(103, 98, 'satvi', 'satvi@gmail.com', 'ahmedabad', 'bca', '1', 'a', 'satvi'),
(104, 99, 'mansvi', 'manshvi@gmail.com', 'rajkot', 'bca', '1', 'b', 'manashvi'),
(107, 100, 'pari', 'pari@gmail.com', 'surat', 'bca', '1', 'c', 'pari'),
(108, 101, 'dhyan', 'dhyan@gmail.com', 'porbanadar', 'bca', '2', 'A', 'dhyan'),
(109, 102, 'krupali', 'krupali@gmail.com', 'junagadh', 'bca', '2', 'A', 'krupali'),
(111, 103, 'prachi', 'prachi@gmail.com', 'dwarka', 'bca', '2', 'A', 'prachi'),
(112, 104, 'yashvi', 'yashvi@gmail.com', 'okha', 'bca', '2', 'B', 'yashvi'),
(113, 105, 'zalak', 'zalak@gmail.com', 'mumbai', 'bca', '5', 'b', 'zalak'),
(114, 106, 'durva', 'durva@gmail.com', 'jamnagar', 'bca', '5', 'b', 'durva'),
(115, 107, 'Aayushi', 'aayushi@gmail.com', 'mumbai', 'bca', '5', 'c', 'aayushi'),
(116, 108, 'kripa', 'kripa@gmail.com', 'porbandar', 'bca', '5', 'c', 'kripa'),
(118, 110, 'himani', 'himani@gmail.com', 'jamnagar', 'bca', '5', 'a', 'himani'),
(119, 111, 'nisha', 'nisha@gmail.com', 'jamnagar', 'bca', '5', 'a', 'nisha'),
(120, 112, 'jyoti', 'jyoti@gmail.com', 'mumbai', 'bca', '5', 'a', 'jyoti'),
(121, 113, 'hasmita', 'hasmita@gmail.com', 'rajkot', 'bca', '4', 'b', 'hasmita'),
(122, 114, 'kumkum', 'kumkum@gmail.com', 'rajkot', 'bca', '4', 'c', 'kumkum'),
(123, 115, 'sanjana', 'sanjana@gmail.com', 'jamnagar', 'bca', '4', 'c', 'sanjana'),
(126, 116, 'sagun', 'sagun@gmail.com', 'junagadh', 'bca', '3', 'c', 'sagun'),
(128, 118, 'avani', 'avani@gmail.com', 'rajkot', 'bca', '3', 'c', 'avani'),
(129, 119, 'nensi', 'nensi@gmail.com', 'jamnagar', 'bca', '3', 'b', 'nensi'),
(131, 121, 'dhruvisha', 'dhruvisha@gmail.com', 'jamnagar', 'bca', '3', 'b', 'dhruvisha'),
(132, 122, 'jay', 'jay@gmail.com', 'jamnagar', 'bca', '3', 'a', 'jay'),
(135, 123, 'dilip', 'dilip@gmail.com', 'gandhinagar', 'bca', '3', 'a', 'dilip'),
(136, 124, 'mihir', 'mihir@gmail.com', 'junagadh', 'bca', '2', 'b', 'mihir'),
(139, 126, 'rutva', 'rutva@gmail.com', 'raval', 'bca', '2', 'c', 'rutva'),
(140, 127, 'Asha', 'asha@gmail.com', 'jamnagar', 'bca', '1', 'c', 'asha'),
(141, 128, 'nishita', 'nishita@gmail.com', 'khambhaliya', 'bca', '1', 'b', 'nishita');

-- --------------------------------------------------------

--
-- Table structure for table `student_leave`
--

CREATE TABLE `student_leave` (
  `Leave_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `Leave_from` date NOT NULL,
  `Leave_to` date NOT NULL,
  `reason` text NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_leave`
--

INSERT INTO `student_leave` (`Leave_id`, `student_id`, `name`, `email`, `Leave_from`, `Leave_to`, `reason`, `status`) VALUES
(4, 50, 'hetansh', 'hetansh@gmail.com', '2025-10-03', '2025-10-04', 'i am not available.', 'Approved'),
(5, 50, 'hetansh', 'hetansh@gmail.com', '2025-10-04', '2025-10-04', 'i am not available', 'Approved'),
(6, 1, 'siya', 'pabarisiya@gmail.com', '2025-10-10', '2025-10-12', 'family function', 'Rejected'),
(7, 4, 'khushi Thobhani', 'khushi@gmail.com', '2025-10-11', '2025-10-11', 'i am not available.', 'Approved'),
(8, 2, 'bhoomi zolai', 'bhoomizolai@gmail.com', '2025-10-09', '2025-10-09', 'i am not well', 'Approved'),
(9, 8, 'hemanshi', 'hemanshi@gmail.com', '2025-11-12', '2025-11-14', 'i am not well', 'Approved'),
(10, 101, 'bhumi simariya', 'bhumi@gmail.com', '2025-11-16', '2025-11-17', 'i am not available', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `course_name` varchar(50) NOT NULL,
  `sem_name` varchar(20) NOT NULL,
  `div_name` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`subject_id`, `subject_name`, `course_name`, `sem_name`, `div_name`) VALUES
(1, 'python', 'bca', '5', 'b'),
(2, 'HTML', 'bca', '1', 'b'),
(3, 'PHP', 'bca', '2', 'b'),
(4, 'oracle', 'bca', '3', 'b'),
(5, 'ASP.NET', 'bca', '4', 'b'),
(6, 'java', 'bca', '6', 'b');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD UNIQUE KEY `unique_attendance` (`student_id`,`subject_id`,`faculty_id`,`attendance_date`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`faculty_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `leave`
--
ALTER TABLE `leave`
  ADD PRIMARY KEY (`Leave_id`),
  ADD KEY `fk_student` (`student_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `rollno` (`rollno`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `student_leave`
--
ALTER TABLE `student_leave`
  ADD PRIMARY KEY (`Leave_id`),
  ADD UNIQUE KEY `unique_leave` (`student_id`,`Leave_from`,`Leave_to`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`subject_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `faculty_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leave`
--
ALTER TABLE `leave`
  MODIFY `Leave_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- AUTO_INCREMENT for table `student_leave`
--
ALTER TABLE `student_leave`
  MODIFY `Leave_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_3` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_leave`
--
ALTER TABLE `student_leave`
  ADD CONSTRAINT `student_leave_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
