-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Apr 16, 2024 at 10:47 PM
-- Server version: 5.1.36
-- PHP Version: 5.3.0

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `2024_gym`
--

-- --------------------------------------------------------

--
-- Table structure for table `acc_member`
--

CREATE TABLE IF NOT EXISTS `acc_member` (
  `memail` varchar(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `ph_no` varchar(250) NOT NULL,
  `gender` varchar(250) NOT NULL,
  `dob` varchar(250) NOT NULL,
  `address` text NOT NULL,
  `photo` text NOT NULL,
  `aadhaar_no` bigint(20) NOT NULL,
  `aadhaar_doc` text NOT NULL,
  `status` varchar(250) NOT NULL,
  PRIMARY KEY (`memail`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `acc_member`
--

INSERT INTO `acc_member` (`memail`, `name`, `ph_no`, `gender`, `dob`, `address`, `photo`, `aadhaar_no`, `aadhaar_doc`, `status`) VALUES
('goku@gmail.com', 'Gokul Jayakumar', '8547349691', 'Male', '1999-04-12', 'Kerala, India', 'profilepic/goku@gmail.com.jpg', 2147483647, 'ddocuments/_aadhaar_of_goku@gmail.com.pdf', 'Approved'),
('neraj@gmail.com', 'Neraj Lal', '7788994455', 'Male', '2012-01-12', 'Kollam Kerala', '', 2147483647, 'ddocuments/_aadhaar_of_neraj@gmail.com.pdf', 'Approved'),
('Damon@gmail.com', 'Damon Salvador', '8547349000', 'Male', '2002-04-12', 'Kerala, India', 'profilepic/Damon@gmail.com.jpeg', 2147483647, 'ddocuments/_aadhaar_of_Damon@gmail.com.pdf', 'Approved'),
('Montu@gmail.com', 'Montu Sharma', '7777889949', 'Male', '2012-04-13', 'Kerala, India', 'profilepic/Montu@gmail.com.jpg', 2147483647, 'ddocuments/_aadhaar_of_Montu@gmail.com.pdf', 'New'),
('Navin@gmail.com', 'Navin Kumar', '7777889989', 'Male', '2012-04-12', 'Kerala, India', 'profilepic/Navin@gmail.com.jpg', 2147483647, 'ddocuments/_aadhaar_of_Navin@gmail.com.pdf', 'Rejected'),
('Megha@gmail.com', 'Megha S', '7777889948', 'Female', '2012-04-01', 'Kerala, India', 'profilepic/Megha@gmail.com.jpeg', 444477771111, 'ddocuments/_aadhaar_of_Megha@gmail.com.pdf', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `acc_trainer`
--

CREATE TABLE IF NOT EXISTS `acc_trainer` (
  `temail` varchar(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `ph_no` varchar(250) NOT NULL,
  `gender` varchar(250) NOT NULL,
  `dob` varchar(250) NOT NULL,
  `address` text NOT NULL,
  `photo` text NOT NULL,
  `aadhaar_no` bigint(20) NOT NULL,
  `aadhaar_doc` text NOT NULL,
  `status` varchar(250) NOT NULL,
  PRIMARY KEY (`temail`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `acc_trainer`
--

INSERT INTO `acc_trainer` (`temail`, `name`, `ph_no`, `gender`, `dob`, `address`, `photo`, `aadhaar_no`, `aadhaar_doc`, `status`) VALUES
('Nishad@gmail.com', 'Nishad', '8547349693', 'Male', '1996-04-12', 'Mulamkadakom, Kollam, Kerala, India', 'profilepic/Nishad@gmail.com.jpeg', 4444111122223333, 'ddocuments/_aadhaar_of_Nishad@gmail.com.pdf', 'Approved'),
('rock@gmail.com', 'The Rock', '7777889944', 'Male', '1999-04-02', 'Kerala, India', '', 4444111122223334, 'ddocuments/_aadhaar_of_rock@gmail.com.pdf', 'New'),
('tessa@gmail.com', 'Tessa H', '8547349698', 'Female', '2006-04-02', 'Kerala, India', 'profilepic/tessa@gmail.com.jpg', 4444111122223335, 'ddocuments/_aadhaar_of_tessa@gmail.com.pdf', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `bug_reports`
--

CREATE TABLE IF NOT EXISTS `bug_reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reporter_name` varchar(255) DEFAULT NULL,
  `reporter_email` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `steps_to_reproduce` text NOT NULL,
  `expected_behavior` text NOT NULL,
  `actual_behavior` text NOT NULL,
  `browser` varchar(255) NOT NULL,
  `device` varchar(255) NOT NULL,
  `operating_system` varchar(255) NOT NULL,
  `severity` enum('Critical','Major','Minor') DEFAULT NULL,
  `reported_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `bug_reports`
--

INSERT INTO `bug_reports` (`id`, `reporter_name`, `reporter_email`, `description`, `steps_to_reproduce`, `expected_behavior`, `actual_behavior`, `browser`, `device`, `operating_system`, `severity`, `reported_at`) VALUES
(1, 'Gokul Jayakumar', 'goku@gmail.com', 'aaaaaaaa', 'aaa', 'a', 'a', 'a', 'aaa', 'aa', 'Major', '2024-04-14 20:12:17'),
(2, 'Gokul Jayakumar', 'goku@gmail.com', 'aaaaaaaa', 'aaa', 'a', 'a', 'a', 'aaa', 'aa', 'Major', '2024-04-14 20:14:37');

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE IF NOT EXISTS `feedbacks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `feedback` text NOT NULL,
  `submitted_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `name`, `email`, `feedback`, `submitted_at`) VALUES
(1, 'Gokul Jayakumar', 'goku@gmail.com', 'asUHFU8HFHF', '2024-04-14 20:30:57');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE IF NOT EXISTS `login` (
  `username` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(50) NOT NULL,
  `account_status` varchar(50) NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`username`, `password`, `name`, `type`, `account_status`) VALUES
('admin', 'admin', 'Administrator', 'Admin', 'Approved'),
('goku@gmail.com', 'Gokul@123', 'Gokul Jayakumar', 'Member', 'Approved'),
('Nishad@gmail.com', 'Nishad@123', 'Nishad', 'Trainer', 'Approved'),
('neraj@gmail.com', 'Neraj@123', 'Neraj Lal', 'Member', 'Approved'),
('Damon@gmail.com', 'Damon@123', 'Damon Salvador', 'Member', 'Approved'),
('rock@gmail.com', 'Rock@12345', 'The Rock', 'Trainer', 'New'),
('Montu@gmail.com', 'Montu@123', 'Montu Sharma', 'Member', 'New'),
('Navin@gmail.com', 'Navin@123', 'Navin Kumar', 'Member', 'Rejected'),
('Megha@gmail.com', 'Megha@123', 'Megha S', 'Member', 'Approved'),
('tessa@gmail.com', 'Tessa@123', 'Tessa H', 'Trainer', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `members_fitnessgoals`
--

CREATE TABLE IF NOT EXISTS `members_fitnessgoals` (
  `memail` varchar(255) NOT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `desired_goal` text,
  `fitness_objective` text,
  `preferred_workout_time` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  PRIMARY KEY (`memail`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `members_fitnessgoals`
--

INSERT INTO `members_fitnessgoals` (`memail`, `duration`, `desired_goal`, `fitness_objective`, `preferred_workout_time`, `status`) VALUES
('goku@gmail.com', '3', 'Lean body', 'to be fit', 'morning', 'Updated'),
('neraj@gmail.com', NULL, NULL, NULL, NULL, 'New'),
('Damon@gmail.com', NULL, NULL, NULL, NULL, 'New'),
('Montu@gmail.com', NULL, NULL, NULL, NULL, 'New'),
('Navin@gmail.com', NULL, NULL, NULL, NULL, 'New'),
('Megha@gmail.com', NULL, NULL, NULL, NULL, 'New');

-- --------------------------------------------------------

--
-- Table structure for table `members_healthdata`
--

CREATE TABLE IF NOT EXISTS `members_healthdata` (
  `memail` varchar(255) NOT NULL,
  `height` decimal(5,2) DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `BMI` decimal(5,2) DEFAULT NULL,
  `medical_issue` text,
  `medication` text,
  `allergies` text,
  `injuries` text,
  `status` varchar(255) NOT NULL,
  PRIMARY KEY (`memail`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `members_healthdata`
--

INSERT INTO `members_healthdata` (`memail`, `height`, `weight`, `BMI`, `medical_issue`, `medication`, `allergies`, `injuries`, `status`) VALUES
('goku@gmail.com', '168.00', '68.00', '24.09', 'NO', 'No', 'No', 'No', 'Updated'),
('neraj@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New'),
('Damon@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New'),
('Montu@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New'),
('Navin@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New'),
('Megha@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'New');

-- --------------------------------------------------------

--
-- Table structure for table `members_info`
--

CREATE TABLE IF NOT EXISTS `members_info` (
  `id` int(250) NOT NULL AUTO_INCREMENT,
  `memail` varchar(250) NOT NULL,
  `occupation` varchar(250) NOT NULL,
  `membership` varchar(250) NOT NULL,
  `status` varchar(250) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `members_info`
--

INSERT INTO `members_info` (`id`, `memail`, `occupation`, `membership`, `status`) VALUES
(2, 'goku@gmail.com', '', '', 'New'),
(3, 'neraj@gmail.com', '', '', 'New'),
(4, 'Damon@gmail.com', '', '', 'New'),
(5, 'Montu@gmail.com', '', '', 'New'),
(6, 'Navin@gmail.com', '', '', 'New'),
(7, 'Megha@gmail.com', '', '', 'New');

-- --------------------------------------------------------

--
-- Table structure for table `members_trainer`
--

CREATE TABLE IF NOT EXISTS `members_trainer` (
  `mt_id` int(11) NOT NULL AUTO_INCREMENT,
  `memail` varchar(255) NOT NULL,
  `temail` varchar(255) NOT NULL,
  `workout_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(255) NOT NULL,
  PRIMARY KEY (`mt_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `members_trainer`
--

INSERT INTO `members_trainer` (`mt_id`, `memail`, `temail`, `workout_name`, `description`, `status`) VALUES
(1, 'goku@gmail.com', 'Nishad@gmail.com', 'Push Pull Leg ', 'mon/Thu - chest, triceps then  tue/Thu - wings, biceps then wed/sat - shoulder/leg', 'Assigned'),
(2, 'neraj@gmail.com', 'tessa@gmail.com', '', '', 'Assigned'),
(3, 'Damon@gmail.com', 'Nishad@gmail.com', '', '', 'Assigned'),
(4, 'Montu@gmail.com', '', '', '', 'New'),
(5, 'Navin@gmail.com', '', '', '', 'New'),
(6, 'Megha@gmail.com', '', '', '', 'New');

-- --------------------------------------------------------

--
-- Table structure for table `trainer_info`
--

CREATE TABLE IF NOT EXISTS `trainer_info` (
  `tid` int(5) NOT NULL AUTO_INCREMENT,
  `temail` varchar(250) NOT NULL,
  `certification` varchar(250) NOT NULL,
  `cert_upload` text NOT NULL,
  `experience` decimal(10,2) NOT NULL,
  `resume_upload` text NOT NULL,
  `status` varchar(250) NOT NULL,
  PRIMARY KEY (`tid`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `trainer_info`
--

INSERT INTO `trainer_info` (`tid`, `temail`, `certification`, `cert_upload`, `experience`, `resume_upload`, `status`) VALUES
(1, 'Nishad@gmail.com', 'Certified Gym trainer with (certificate name)', 'ddocuments/_certificate_of_Nishad@gmail.com.pdf', '2.00', 'ddocuments/_resume_of_Nishad@gmail.com.pdf', 'Updated'),
(2, 'rock@gmail.com', '', '', '0.00', '', 'New'),
(3, 'tessa@gmail.com', '', '', '0.00', '', 'New');

-- --------------------------------------------------------

--
-- Table structure for table `trainer_performance`
--

CREATE TABLE IF NOT EXISTS `trainer_performance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `temail` varchar(250) NOT NULL,
  `manager_rating` int(11) DEFAULT NULL,
  `client_rating` int(11) DEFAULT NULL,
  `number_of_clients_managed` int(11) DEFAULT NULL,
  `client_success` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL COMMENT 'status',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `trainer_performance`
--

INSERT INTO `trainer_performance` (`id`, `temail`, `manager_rating`, `client_rating`, `number_of_clients_managed`, `client_success`, `status`) VALUES
(1, 'Nishad@gmail.com', NULL, NULL, NULL, NULL, 'New'),
(2, 'rock@gmail.com', NULL, NULL, NULL, NULL, 'New'),
(3, 'tessa@gmail.com', NULL, NULL, NULL, NULL, 'New');

-- --------------------------------------------------------

--
-- Table structure for table `workoutlogs`
--

CREATE TABLE IF NOT EXISTS `workoutlogs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `memail` varchar(255) DEFAULT NULL,
  `temail` varchar(255) DEFAULT NULL,
  `workout_date` varchar(255) NOT NULL,
  `exercise_name` varchar(255) NOT NULL,
  `sets` bigint(11) NOT NULL,
  `reps` bigint(11) NOT NULL,
  `weight` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`log_id`),
  KEY `mid` (`memail`),
  KEY `tid` (`temail`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `workoutlogs`
--

INSERT INTO `workoutlogs` (`log_id`, `memail`, `temail`, `workout_date`, `exercise_name`, `sets`, `reps`, `weight`) VALUES
(1, 'goku@gmail.com', 'Nishad@gmail.com', '2024-04-16', 'Biceps Curl', 3, 12, '10.00'),
(2, 'goku@gmail.com', 'Nishad@gmail.com', '2024-04-16', 'Concentration curls', 3, 12, '10.00'),
(3, 'goku@gmail.com', 'Nishad@gmail.com', '2024-04-16', 'Tate Curl', 3, 12, '7.50');

-- --------------------------------------------------------

--
-- Table structure for table `workout_achievements`
--

CREATE TABLE IF NOT EXISTS `workout_achievements` (
  `achievement_id` int(11) NOT NULL AUTO_INCREMENT,
  `memail` varchar(255) DEFAULT NULL,
  `description` text,
  `achievement_date` date NOT NULL,
  PRIMARY KEY (`achievement_id`),
  KEY `mid` (`memail`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `workout_achievements`
--

INSERT INTO `workout_achievements` (`achievement_id`, `memail`, `description`, `achievement_date`) VALUES
(1, 'goku@gmail.com', 'I am happy to announce that I was able to lose 5Kg weight. Thanks to my trainer.', '2024-04-16');

-- --------------------------------------------------------

--
-- Table structure for table `workout_predefined`
--

CREATE TABLE IF NOT EXISTS `workout_predefined` (
  `wotype_id` int(11) NOT NULL AUTO_INCREMENT,
  `wo_name` varchar(255) NOT NULL,
  `creator` varchar(255) NOT NULL,
  PRIMARY KEY (`wotype_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `workout_predefined`
--

INSERT INTO `workout_predefined` (`wotype_id`, `wo_name`, `creator`) VALUES
(1, 'Push Pull Leg ', ''),
(2, 'Single Exercise Mode', '');
