-- phpMyAdmin SQL Dump
-- version 2.10.1
-- http://www.phpmyadmin.net
-- 
-- Host: localhost
-- Generation Time: Mar 27, 2014 at 10:42 PM
-- Server version: 5.0.45
-- PHP Version: 5.2.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

-- 
-- Database: `gisdb`
-- 

-- --------------------------------------------------------

-- 
-- Table structure for table `contact_master`
-- 

CREATE TABLE `contact_master` (
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(50) NOT NULL,
  `email` varchar(60) NOT NULL,
  `mobile` int(11) NOT NULL,
  `textarea` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

-- 
-- Dumping data for table `contact_master`
-- 

INSERT INTO `contact_master` (`id`, `name`, `email`, `mobile`, `textarea`) VALUES 
(5, 'kumar', 'ajaywebexpert1@gmail.com', 2147483647, 'sdfsdfsdf'),
(6, 'Ajay', 'ajaywebexpert1@gmail.com', 2147483647, 'This good site for online Marketing'),
(7, 'fgfdg', 'fgfd', 0, 'fdgdfgdfg'),
(8, 'gfgfd', 'kajal@gmail.com', 4343, 'dfsdfds'),
(9, '', 'admin@gmail.com', 0, ''),
(10, '', 'admin@gmail.com', 0, ''),
(11, '', 'admin@gmail.com', 0, ''),
(12, '', 'admin@gmail.com', 0, ''),
(13, '', 'admin@gmail.com', 0, '');

-- --------------------------------------------------------

-- 
-- Table structure for table `district_master`
-- 

CREATE TABLE `district_master` (
  `district_code` int(11) NOT NULL,
  `district_name` varchar(200) NOT NULL,
  `dec_date` varchar(50) NOT NULL,
  `no_of_mp` int(11) NOT NULL,
  `state_name` varchar(200) NOT NULL,
  PRIMARY KEY  (`district_code`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- 
-- Dumping data for table `district_master`
-- 

INSERT INTO `district_master` (`district_code`, `district_name`, `dec_date`, `no_of_mp`, `state_name`) VALUES 
(120, ' Noida', '14-03-27', 10, 'UP');

-- --------------------------------------------------------

-- 
-- Table structure for table `panchayat_master`
-- 

CREATE TABLE `panchayat_master` (
  `panchayat_code` int(11) NOT NULL,
  `panchayat_name` varchar(200) NOT NULL,
  `mukhiya_name` varchar(200) NOT NULL,
  `dec_name` varchar(200) NOT NULL,
  `state_name` varchar(200) NOT NULL,
  `district_name` varchar(200) NOT NULL,
  PRIMARY KEY  (`panchayat_code`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- 
-- Dumping data for table `panchayat_master`
-- 

INSERT INTO `panchayat_master` (`panchayat_code`, `panchayat_name`, `mukhiya_name`, `dec_name`, `state_name`, `district_name`) VALUES 
(37, 'xzy', 'Ram Kumar', '14-03-27', 'UP', ' Noida');

-- --------------------------------------------------------

-- 
-- Table structure for table `population_master`
-- 

CREATE TABLE `population_master` (
  `male_population` varchar(200) NOT NULL,
  `female_population` varchar(200) NOT NULL,
  `child_population` varchar(200) NOT NULL,
  `state_name` varchar(200) NOT NULL,
  `district_name` varchar(200) NOT NULL,
  `panchayat_name` varchar(200) NOT NULL,
  `village_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- 
-- Dumping data for table `population_master`
-- 

INSERT INTO `population_master` (`male_population`, `female_population`, `child_population`, `state_name`, `district_name`, `panchayat_name`, `village_name`) VALUES 
('500000', '450000', '400000', 'UP', ' Noida', 'xzy', 'Bhangel ');

-- --------------------------------------------------------

-- 
-- Table structure for table `state_master`
-- 

CREATE TABLE `state_master` (
  `state_code` int(11) NOT NULL,
  `state_name` varchar(200) NOT NULL,
  `capital_name` varchar(200) NOT NULL,
  `dec_date` varchar(100) NOT NULL,
  `cm_name` varchar(100) NOT NULL,
  PRIMARY KEY  (`state_code`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- 
-- Dumping data for table `state_master`
-- 

INSERT INTO `state_master` (`state_code`, `state_name`, `capital_name`, `dec_date`, `cm_name`) VALUES 
(120, 'UP', 'Lakhnou', '14-03-27', 'Akhilesh Yadav');

-- --------------------------------------------------------

-- 
-- Table structure for table `user_master`
-- 

CREATE TABLE `user_master` (
  `uid` int(11) NOT NULL auto_increment,
  `email` varchar(66) NOT NULL,
  `upass` varchar(77) NOT NULL,
  `fname` varchar(111) NOT NULL,
  `lname` varchar(77) NOT NULL,
  `udob` varchar(44) NOT NULL,
  `umobile` varchar(15) NOT NULL,
  `gender` varchar(11) NOT NULL,
  `states` varchar(66) NOT NULL,
  `uaddress` varchar(222) NOT NULL,
  `urole` varchar(22) NOT NULL,
  PRIMARY KEY  (`uid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=17 ;

-- 
-- Dumping data for table `user_master`
-- 

INSERT INTO `user_master` (`uid`, `email`, `upass`, `fname`, `lname`, `udob`, `umobile`, `gender`, `states`, `uaddress`, `urole`) VALUES 
(4, 'sujeet@test.in', '12345', 'Sujeet', 'Kumar', '3rd July 2011', '9716179227', 'male', 'delhi', 'I-820/14, HArinagar Extn', 'admin'),
(5, 'durgesh@gmail.com', '12345', 'Durgesh', 'Sengar', '4-7-98', '727867789', 'male', 'delhi', 'Harinagar, Badarpur', ''),
(6, 'sujeet@test.in', '12345', '', '', '', '', '', '', '', ''),
(7, 'raj@gmail.com', '321', 'raj', 'sengar', '2o/8/1994', '9654100266', 'male', 'haryana', 'hariyana', ''),
(8, 'sujeet@test.in', '12345', '', '', '', '', '', '', '', ''),
(9, 'thakurpriyanka625@gmail.com', '', '', '', '', '', '', '', '', ''),
(10, 'thakurpriyanka625@gmail.com', 'jiya1234', 'priyanka', 'thakur', '27/12/1993', '8130325394', 'female', 'delhi', 'i-754/b', ''),
(11, 'sujeet@cit.com', '12345', 'Creatives', 'singh', '5th JUly 1988', '9716179227', 'male', 'delhi', 'Badarpur Border', 'user'),
(12, 'sujeet@cit.com', '12345', '', '', '', '', '', '', '', ''),
(13, 'dncssinghsengar@gmail.com', '', 'Durgesh', 'singh', '', '8800433504', 'male', 'delhi', 'baderpur', ''),
(14, 'hariom@gmail.com', '2133', 'hariom', 'kumar', '12-6-1988', '8126032275', 'male', 'haryana', 'mitanpur', ''),
(15, '', '', '', '', '', '', '', '', '', ''),
(16, '', '', '', '', '', '', '', '', '', '');

-- --------------------------------------------------------

-- 
-- Table structure for table `village_master`
-- 

CREATE TABLE `village_master` (
  `village_code` int(11) NOT NULL,
  `village_name` varchar(200) NOT NULL,
  `no_of_hospital` varchar(200) NOT NULL,
  `dec_date` varchar(200) NOT NULL,
  `state_name` varchar(200) NOT NULL,
  `district_name` varchar(200) NOT NULL,
  `panchayat_name` varchar(200) NOT NULL,
  PRIMARY KEY  (`village_code`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- 
-- Dumping data for table `village_master`
-- 

INSERT INTO `village_master` (`village_code`, `village_name`, `no_of_hospital`, `dec_date`, `state_name`, `district_name`, `panchayat_name`) VALUES 
(121, 'Bhangel ', '10', '14-03-27', 'UP', ' Noida', 'xzy');
