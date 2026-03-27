-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 24, 2026 at 12:48 PM
-- Server version: 9.6.0
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `student_course_hub`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `AdminID` int NOT NULL,
  `Username` varchar(50) NOT NULL,
  `PasswordHash` varchar(255) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Role` enum('super_admin','admin','editor') DEFAULT 'editor',
  `CreatedAt` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`AdminID`, `Username`, `PasswordHash`, `FullName`, `Email`, `Role`, `CreatedAt`) VALUES
(1, 'admin', 'admin123', '', '', 'super_admin', '2026-03-23 21:50:44');

-- --------------------------------------------------------

--
-- Table structure for table `collegeprogrammes`
--

CREATE TABLE `collegeprogrammes` (
  `cp` int NOT NULL,
  `ProgrammeImage` varchar(255) DEFAULT NULL,
  `ProgrammeName` varchar(255) DEFAULT NULL,
  `ProgrammeDescription` text,
  `StaffImage` varchar(255) DEFAULT NULL,
  `StaffName` varchar(255) DEFAULT NULL,
  `StaffDescription` text,
  `Apply Link` varchar(500) DEFAULT NULL,
  `More Detail` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `collegeprogrammes`
--

INSERT INTO `collegeprogrammes` (`cp`, `ProgrammeImage`, `ProgrammeName`, `ProgrammeDescription`, `StaffImage`, `StaffName`, `StaffDescription`, `Apply Link`, `More Detail`) VALUES
(1, NULL, 'BSc Computer Science', 'A broad computer science degree covering programming, AI, cybersecurity, and software engineering.', 'Screenshot 2026-03-18 081824.png', 'Dr. Alice Joh', '', 'Apply', 'More Details'),
(2, NULL, 'BSc Software Engineering', 'A specialized degree focusing on the development and lifecycle of software applications.', NULL, 'Dr. Brian Lee', NULL, NULL, NULL),
(3, NULL, 'BSc Artificial Intelligence', 'Focuses on machine learning, deep learning, and AI applications.', NULL, 'Dr. Carol White', NULL, NULL, NULL),
(4, NULL, 'BSc Cyber Security', 'Explores network security, ethical hacking, and digital forensics.', NULL, 'Dr. David Green', NULL, NULL, NULL),
(5, NULL, 'BSc Data Science', 'Covers big data, machine learning, and statistical computing.', NULL, 'Dr. Emma Scott', NULL, NULL, NULL),
(6, NULL, 'MSc Machine Learning', 'A postgraduate degree focusing on deep learning, AI ethics, and neural networks.', NULL, 'Dr. Sophia Miller', NULL, NULL, NULL),
(7, NULL, 'MSc Cyber Security', 'A specialized programme covering digital forensics, cyber threat intelligence, and security policy.', NULL, 'Dr. Benjamin Carter', NULL, NULL, NULL),
(8, NULL, 'MSc Data Science', 'Focuses on big data analytics, cloud computing, and AI-driven insights.', NULL, 'Dr. Chloe Thompson', NULL, NULL, NULL),
(9, NULL, 'MSc Artificial Intelligence', 'Explores autonomous systems, AI ethics, and deep learning technologies.', NULL, 'Dr. Daniel Robinson', NULL, NULL, NULL),
(10, NULL, 'MSc Software Engineering', 'Emphasizes software design, blockchain applications, and cutting-edge methodologies.', NULL, 'Dr. Emily Davis', NULL, NULL, NULL),
(11, '1773881880_footerimage.png', 'mohan Science', 'We love coding', NULL, 'Dr. Sophia Miller', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `interestedstudents`
--

CREATE TABLE `interestedstudents` (
  `InterestID` int NOT NULL,
  `ProgrammeID` int NOT NULL,
  `StudentName` varchar(100) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `RegisteredAt` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `interestedstudents`
--

INSERT INTO `interestedstudents` (`InterestID`, `ProgrammeID`, `StudentName`, `Email`, `RegisteredAt`) VALUES
(2, 4, 'Jane Smith', 'jane.smith@example.com', '2026-03-18 23:23:38'),
(5, 7, 'Moha Kewat108', 'Mohankewat108@gmail.com', '2026-03-19 09:27:14');

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `LevelID` int NOT NULL,
  `LevelName` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`LevelID`, `LevelName`) VALUES
(1, 'Undergraduate'),
(2, 'Postgraduate');

-- --------------------------------------------------------

--
-- Table structure for table `moduledetails`
--

CREATE TABLE `moduledetails` (
  `ModuleDetailID` int NOT NULL,
  `ProgrammeID` int DEFAULT NULL,
  `ModuleYear` int DEFAULT NULL,
  `ModuleImage` text,
  `Module` varchar(255) DEFAULT NULL,
  `ModuleDescription` text,
  `StaffImage` varchar(255) DEFAULT NULL,
  `StaffName` varchar(255) DEFAULT NULL,
  `StaffDescription` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `moduledetails`
--

INSERT INTO `moduledetails` (`ModuleDetailID`, `ProgrammeID`, `ModuleYear`, `ModuleImage`, `Module`, `ModuleDescription`, `StaffImage`, `StaffName`, `StaffDescription`) VALUES
(5, NULL, 2, NULL, 'Algorithms & Data Structures', 'Examines sorting, searching, graphs, and complexity analysis.', '1774351894_69c27616d8535.png', 'Dr. Frank Moore', 'Mohan is checking descript'),
(11, NULL, 3, NULL, 'Embedded Systems', 'Examines microcontrollers, real-time OS, and IoT applications.', NULL, 'Dr. Carol White', NULL),
(12, NULL, 3, NULL, 'Final Year Project', 'A major independent project where students develop a software solution.', NULL, 'Dr. Henry Clark', NULL),
(13, NULL, 1, NULL, 'Computer Systems & Architecture', 'Explores CPU design, memory management, and assembly language.', NULL, 'Dr. Carol White', NULL),
(14, NULL, 1, NULL, 'Databases', 'Covers SQL, relational database design, and NoSQL systems.', NULL, 'Dr. David Green', NULL),
(15, NULL, 1, NULL, 'Introduction to Programming', 'Covers the fundamentals of programming using Python and Java.', 'Screenshot 2026-03-18 081824.png', 'Dr. Alice Jo', 'Hello Mohan this is The staff Description \r\n\r\naunvtjeoiaudnmt[cq;oalirjgn3aq'),
(16, NULL, 1, NULL, 'Mathematics for Computer Science', 'Teaches discrete mathematics, linear algebra, and probability theory.', NULL, 'Dr. Brian Lee', NULL),
(17, NULL, 2, NULL, 'Algorithms & Data Structures', 'Examines sorting, searching, graphs, and complexity analysis.', NULL, 'Dr. Frank Moore', NULL),
(18, NULL, 2, NULL, 'Human-Computer Interaction', 'Studies UI/UX design, usability testing, and accessibility.', NULL, 'Dr. David Green', NULL),
(19, NULL, 2, '1774090784_69be7a20a0325.png', 'Software Engineering', 'Focuse', NULL, 'Dr. Emma Scott', NULL),
(20, NULL, 2, NULL, 'Software Testing & Quality Assurance', 'Focuses on automated testing, debugging, and code reliability.', NULL, 'Dr. Brian Lee', NULL),
(21, NULL, 3, NULL, 'Blockchain Technologies', 'Covers distributed ledgers, consensus mechanisms, and smart contracts.', NULL, 'Dr. Emma Scott', NULL),
(22, NULL, 3, NULL, 'Cloud Computing', 'Introduces cloud services, virtualization, and distributed systems.', NULL, 'Dr. Frank Moore', NULL),
(23, NULL, 3, NULL, 'Embedded Systems', 'Examines microcontrollers, real-time OS, and IoT applications.', NULL, 'Dr. Carol White', NULL),
(24, NULL, 3, NULL, 'Final Year Project', 'A major independent project where students develop a software solution.', NULL, 'Dr. Henry Clark', NULL),
(25, 3, 1, NULL, 'Computer Systems & Architecture', 'Explores CPU design, memory management, and assembly language.', NULL, 'Dr. Carol White', NULL),
(26, 3, 1, NULL, 'Databases', 'Covers SQL, relational database design, and NoSQL systems.', NULL, 'Dr. David Green', NULL),
(27, 3, 1, NULL, 'Introduction to Programming', 'Covers the fundamentals of programming using Python and Java.', 'Screenshot 2026-03-18 081824.png', 'Dr. Alice Jo', 'Hello Mohan this is The staff Description \r\n\r\naunvtjeoiaudnmt[cq;oalirjgn3aq'),
(28, 3, 1, NULL, 'Mathematics for Computer Science', 'Teaches discrete mathematics, linear algebra, and probability theory.', NULL, 'Dr. Brian Lee', NULL),
(29, 3, 2, NULL, 'Artificial Intelligence', 'Introduces AI concepts such as neural networks, expert systems, and robotics.', NULL, 'Dr. Henry Clark', NULL),
(30, 3, 2, NULL, 'Ethical Hacking', 'Covers penetration testing, security assessments, and cybersecurity laws.', NULL, 'Dr. James Wright', NULL),
(31, 3, 2, NULL, 'Machine Learning', 'Explores supervised and unsupervised learning, including decision trees and clustering.', NULL, 'Dr. Irene Hall', NULL),
(32, 3, 2, NULL, 'Software Engineering', 'Focuses on agile development, design patterns, and project management.', NULL, 'Dr. Emma Scott', NULL),
(33, 3, 3, NULL, 'Blockchain Technologies', 'Covers distributed ledgers, consensus mechanisms, and smart contracts.', NULL, 'Dr. Emma Scott', NULL),
(34, 3, 3, NULL, 'Cloud Computing', 'Introduces cloud services, virtualization, and distributed systems.', NULL, 'Dr. Frank Moore', NULL),
(35, 3, 3, NULL, 'Embedded Systems', 'Examines microcontrollers, real-time OS, and IoT applications.', NULL, 'Dr. Carol White', NULL),
(36, 3, 3, NULL, 'Final Year Project', 'A major independent project where students develop a software solution.', NULL, 'Dr. Henry Clark', NULL),
(37, 4, 1, NULL, 'Computer Systems & Architecture', 'Explores CPU design, memory management, and assembly language.', NULL, 'Dr. Carol White', NULL),
(38, 4, 1, NULL, 'Databases', 'Covers SQL, relational database design, and NoSQL systems.', NULL, 'Dr. David Green', NULL),
(40, 4, 1, NULL, 'Mathematics for Computer Science', 'Teaches discrete mathematics, linear algebra, and probability theory.', NULL, 'Dr. Brian Lee', NULL),
(41, 4, 2, NULL, 'Computer Networks', 'Teaches TCP/IP, network layers, and wireless communication.', 'Screenshot 2026-03-18 081824.png', 'Dr. Alice Jo', 'Hello Mohan this is The staff Description \r\n\r\naunvtjeoiaudnmt[cq;oalirjgn3aq'),
(42, 4, 2, NULL, 'Cyber Security Fundamentals', 'Provides an introduction to network security, cryptography, and vulnerabilities.', NULL, 'Dr. Grace Adams', NULL),
(43, 4, 2, NULL, 'Digital Forensics', 'Teaches forensic investigation techniques for cybercrime.', NULL, 'Dr. Grace Adams', NULL),
(44, 4, 2, NULL, 'Ethical Hacking', 'Covers penetration testing, security assessments, and cybersecurity laws.', NULL, 'Dr. James Wright', NULL),
(45, 4, 3, NULL, 'Blockchain Technologies', 'Covers distributed ledgers, consensus mechanisms, and smart contracts.', NULL, 'Dr. Emma Scott', NULL),
(46, 4, 3, NULL, 'Cloud Computing', 'Introduces cloud services, virtualization, and distributed systems.', NULL, 'Dr. Frank Moore', NULL),
(47, 4, 3, NULL, 'Digital Forensics', 'Teaches forensic investigation techniques for cybercrime.', NULL, 'Dr. Grace Adams', NULL),
(48, 4, 3, NULL, 'Final Year Project', 'A major independent project where students develop a software solution.', NULL, 'Dr. Henry Clark', NULL),
(49, 5, 1, NULL, 'Computer Systems & Architecture', 'Explores CPU design, memory management, and assembly language.', NULL, 'Dr. Carol White', NULL),
(50, 5, 1, NULL, 'Databases', 'Covers SQL, relational database design, and NoSQL systems.', NULL, 'Dr. David Green', NULL),
(51, 5, 1, NULL, 'Introduction to Programming', 'Covers the fundamentals of programming using Python and Java.', 'Screenshot 2026-03-18 081824.png', 'Dr. Alice Jo', 'Hello Mohan this is The staff Description \r\n\r\naunvtjeoiaudnmt[cq;oalirjgn3aq'),
(52, 5, 1, NULL, 'Mathematics for Computer Science', 'Teaches discrete mathematics, linear algebra, and probability theory.', NULL, 'Dr. Brian Lee', NULL),
(53, 5, 2, NULL, 'Algorithms & Data Structures', 'Examines sorting, searching, graphs, and complexity analysis.', NULL, 'Dr. Frank Moore', NULL),
(54, 5, 2, NULL, 'Cloud Computing', 'Introduces cloud services, virtualization, and distributed systems.', NULL, 'Dr. Frank Moore', NULL),
(55, 5, 2, NULL, 'Machine Learning', 'Explores supervised and unsupervised learning, including decision trees and clustering.', NULL, 'Dr. Irene Hall', NULL),
(56, 5, 2, NULL, 'Software Engineering', 'Focuses on agile development, design patterns, and project management.', NULL, 'Dr. Emma Scott', NULL),
(57, 5, 3, NULL, 'Cloud Computing', 'Introduces cloud services, virtualization, and distributed systems.', NULL, 'Dr. Frank Moore', NULL),
(58, 5, 3, NULL, 'Final Year Project', 'A major independent project where students develop a software solution.', NULL, 'Dr. Henry Clark', NULL),
(59, 5, 3, NULL, 'Human-Computer Interaction', 'Studies UI/UX design, usability testing, and accessibility.', NULL, 'Dr. David Green', NULL),
(60, 5, 3, NULL, 'Machine Learning', 'Explores supervised and unsupervised learning, including decision trees and clustering.', NULL, 'Dr. Irene Hall', NULL),
(64, NULL, 1, NULL, 'Neural Networks & Deep Learning', 'Delves into convolutional networks, GANs, and AI advancements.', NULL, 'Dr. Victoria Hall', NULL),
(65, NULL, 1, '1774094742_69be8996ee5fb.png', 'Postgraduate Dissertation', 'A major research project where students explore advanced topics of my self', NULL, 'Dr. Chloe Thompson', NULL),
(66, 7, 1, NULL, 'Blockchain & Cryptography', 'Covers decentralized applications, consensus algorithms, and security measures.', NULL, 'Dr. Emily Davis', NULL),
(67, 7, 1, NULL, 'Cyber Threat Intelligence', 'Focuses on cybersecurity risk analysis, malware detection, and threat mitigation.', NULL, 'Dr. Benjamin Carter', NULL),
(68, 7, 1, NULL, 'Cybersecurity Law & Policy', 'Explores digital privacy, GDPR, and international cyber law.', NULL, 'Dr. Samuel Anderson', NULL),
(69, 7, 1, NULL, 'Digital Forensics & Incident Response', 'Teaches forensic analysis, evidence gathering, and threat mitigation.', NULL, 'Dr. Benjamin Carter', NULL),
(70, 7, 1, NULL, 'Postgraduate Dissertation', 'A major research project where students explore advanced topics in computing.', NULL, 'Dr. Chloe Thompson', NULL),
(71, 8, 1, NULL, 'Big Data Analytics', 'Explores data mining, distributed computing, and AI-driven insights.', NULL, 'Dr. Chloe Thompson', NULL),
(72, 8, 1, NULL, 'Cloud & Edge Computing', 'Examines scalable cloud platforms, serverless computing, and edge networks.', NULL, 'Dr. Daniel Robinson', NULL),
(73, 8, 1, NULL, 'Human-AI Interaction', 'Studies AI usability, NLP systems, and social robotics.', NULL, 'Dr. William Scott', NULL),
(74, 8, 1, NULL, 'Neural Networks & Deep Learning', 'Delves into convolutional networks, GANs, and AI advancements.', NULL, 'Dr. Victoria Hall', NULL),
(75, 8, 1, NULL, 'Postgraduate Dissertation', 'A major research project where students explore advanced topics in computing.', NULL, 'Dr. Chloe Thompson', NULL),
(76, NULL, 1, NULL, 'Advanced Machine Learning', 'Covers deep learning, reinforcement learning, and cutting-edge AI techniques.', NULL, 'Dr. Sophia Miller', NULL),
(77, NULL, 1, NULL, 'AI Ethics & Society', 'Analyzes ethical dilemmas in AI, fairness, bias, and regulatory considerations.', NULL, 'Dr. Nathan Hughes', NULL),
(78, NULL, 1, NULL, 'Autonomous Systems', 'Focuses on self-driving technology, robotics, and intelligent agents.', NULL, 'Dr. Sophia Miller', NULL),
(79, NULL, 1, NULL, 'Human-AI Interaction', 'Studies AI usability, NLP systems, and social robotics.', NULL, 'Dr. William Scott', NULL),
(80, NULL, 1, NULL, 'Postgraduate Dissertation', 'A major research project where students explore advanced topics in computing.', NULL, 'Dr. Chloe Thompson', NULL),
(81, NULL, 1, NULL, 'Blockchain & Cryptography', 'Covers decentralized applications, consensus algorithms, and security measures.', NULL, 'Dr. Emily Davis', NULL),
(82, NULL, 1, NULL, 'Cloud & Edge Computing', 'Examines scalable cloud platforms, serverless computing, and edge networks.', NULL, 'Dr. Daniel Robinson', NULL),
(83, NULL, 1, NULL, 'Cybersecurity Law & Policy', 'Explores digital privacy, GDPR, and international cyber law.', NULL, 'Dr. Samuel Anderson', NULL),
(84, NULL, 1, NULL, 'Postgraduate Dissertation', 'A major research project where students explore advanced topics in computing.', NULL, 'Dr. Chloe Thompson', NULL),
(85, NULL, 1, NULL, 'Quantum Computing', 'Introduces quantum algorithms, qubits, and cryptographic applications.', NULL, 'Dr. Olivia Martin', NULL),
(131, NULL, 1, '69bd79e68302c_1774025190.jpg', '0', 'Year 1 Module 4 Descriptions 4', NULL, 'Dr. Brian Lee', NULL),
(141, NULL, 1, '69bd82962df35_1774027414.png', '0', 'djgk', NULL, 'Dr. Henry Clark', NULL),
(142, NULL, 1, '69bd82962ff3b_1774027414.png', '0', ';ohrg\\c', NULL, 'Dr. Grace Adams', NULL),
(143, NULL, 1, '69bd829630f02_1774027414.png', '0', 'o8u6e', NULL, 'Dr. William Scott', NULL),
(145, NULL, 1, '69bd8459d77ab_1774027865.png', '0', 'djgk', NULL, 'Dr. Henry Clark', NULL),
(146, NULL, 1, '69bd8459d90f0_1774027865.png', '0', ';ohrg\\c', NULL, 'Dr. Grace Adams', NULL),
(147, NULL, 1, '69bd8459da438_1774027865.png', '0', 'o8u6e', NULL, 'Dr. William Scott', NULL),
(149, NULL, 1, '69bd851af232c_1774028058.png', '0', 'djgk', NULL, 'Dr. Henry Clark', NULL),
(150, NULL, 1, '69bd851af3d77_1774028058.png', '0', ';ohrg\\c', NULL, 'Dr. Grace Adams', NULL),
(151, NULL, 1, '69bd851b0143d_1774028059.png', '0', 'o8u6e', NULL, 'Dr. William Scott', NULL),
(153, NULL, 1, '69bd8546e7fe0_1774028102.png', '0', 'djgk', NULL, 'Dr. Henry Clark', NULL),
(154, NULL, 1, '69bd8546eaf24_1774028102.png', '0', ';ohrg\\c', NULL, 'Dr. Grace Adams', NULL),
(155, NULL, 1, '69bd8546ec824_1774028102.png', '0', 'o8u6e', NULL, 'Dr. William Scott', NULL),
(157, NULL, 1, '69bd8696c314d_1774028438.png', '0', 'djgk', NULL, 'Dr. Henry Clark', NULL),
(158, NULL, 1, '69bd8696c4772_1774028438.png', '0', ';ohrg\\c', NULL, 'Dr. Grace Adams', NULL),
(159, NULL, 1, '69bd8696c5462_1774028438.png', '0', 'o8u6e', NULL, 'Dr. William Scott', NULL),
(161, NULL, 1, '69bd871e46173_1774028574.png', '0', 'djgk', NULL, 'Dr. Henry Clark', NULL),
(162, NULL, 1, '69bd871e471a4_1774028574.png', '0', ';ohrg\\c', NULL, 'Dr. Grace Adams', NULL),
(163, NULL, 1, '69bd871e48364_1774028574.png', '0', 'o8u6e', NULL, 'Dr. William Scott', NULL),
(165, NULL, 1, '69bd87a1c2c1b_1774028705.png', '0', 'djgk', NULL, 'Dr. Henry Clark', NULL),
(166, NULL, 1, '69bd87a1c3faa_1774028705.png', '0', ';ohrg\\c', NULL, 'Dr. Grace Adams', NULL),
(167, NULL, 1, '69bd87a1c4ea7_1774028705.png', '0', 'o8u6e', NULL, 'Dr. William Scott', NULL),
(169, NULL, 1, '69bd8a7227eeb_1774029426.png', '0', 'djgk', NULL, 'Dr. Henry Clark', NULL),
(170, NULL, 1, '69bd8a7229cf4_1774029426.png', '0', ';ohrg\\c', NULL, 'Dr. Grace Adams', NULL),
(171, NULL, 1, '69bd8a722adc1_1774029426.png', '0', 'o8u6e', NULL, 'Dr. William Scott', NULL),
(173, NULL, 1, '69bd8d2b914ec_1774030123.png', '0', 'djgk', NULL, 'Dr. Henry Clark', NULL),
(174, NULL, 1, '69bd8d2b92651_1774030123.png', '0', ';ohrg\\c', NULL, 'Dr. Grace Adams', NULL),
(175, NULL, 1, '69bd8d2b93bf2_1774030123.png', '0', 'o8u6e', NULL, 'Dr. William Scott', NULL),
(530, NULL, 1, NULL, 'Mohan Module  1', '', '1774089457_69be74f1af261.png', 'Dr. Sophia Miller', 'Mohan'),
(531, NULL, 1, NULL, 'Mohan Module 2', '', '1774108741_69bec045e834d.png', 'Dr. William Scott', 'CHECK DESCRIPTION'),
(532, NULL, 1, NULL, 'Mohan Module 3', '', '', '', ''),
(533, NULL, 1, NULL, 'Mohan Module 4', '', '', '', ''),
(534, NULL, 2, NULL, 'year 2 Mohan Module 1', '', '', '', ''),
(535, NULL, 2, NULL, 'year 2 Mohan Module 2', '', '', '', ''),
(536, NULL, 2, NULL, 'year 2 Mohan Module 3', '', '', '', ''),
(537, NULL, 2, NULL, 'year 2 Mohan Module 4', '', '', '', ''),
(538, NULL, 3, '1774122735_69bef6ef2d8a2.jpg', 'year 3 Module name 1', '', '1774083690_69be5e6a0c151.jpg', 'Dr. Carol White', 'Checking Image changing'),
(539, NULL, 3, '1774122735_69bef6ef2f59c.jpg', 'year 3 Module name 2', '', '1774089457_69be74f1af261.png', 'Dr. Sophia Miller', 'Mohan'),
(540, NULL, 3, '1774122735_69bef6ef3128b.jpg', 'year 3 Module name 3', '', '1774028771_69bd87e361021.png', 'Dr. Brian Lee', 'Moh'),
(541, NULL, 3, '1774122735_69bef6ef32339.jpg', 'year 3 Module name 4', '', '1774028771_69bd87e361021.png', 'Dr. Brian Lee', 'Moh');

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `ModuleID` int NOT NULL,
  `ModuleName` text NOT NULL,
  `ModuleLeaderID` int DEFAULT NULL,
  `Description` text,
  `Image` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`ModuleID`, `ModuleName`, `ModuleLeaderID`, `Description`, `Image`) VALUES
(14, 'Human-Computer action', 4, 'Studies UI/UX design, usability testing, and accessibility.', '1774051696_ChatGPT_Image_Jan_6__2026__08_55_18_AM.png'),
(15, 'Blockchain Technologies', 5, 'Covers distributed ledgers, consensus mechanisms, and smart contracts.', '1774034302_Screenshot_2026_03_19_211304.png'),
(16, 'Cloud Computing', 6, 'Introduces cloud services, virtualization, and distributed systems.', '1773979581_youtube_thumbnail_under_2mb_under2mb.jpg'),
(17, 'Digital Forensics', 7, 'Teaches forensic investigation techniques for cybercrime.', '1773979603_Untitled_design.png'),
(18, 'Final Year Project', 8, 'A major independent project where students develop a software solution.', NULL),
(19, 'Advanced Machine Learning', 11, 'Covers deep learning, reinforcement learning, and cutting-edge AI', NULL),
(20, 'Cyber Threat Intelligence', 12, 'Focuses on cybersecurity risk analysis, malware detection, and threat mitigation.', NULL),
(21, 'Big Data Analytics', 13, 'Explores data mining, distributed computing, and AI-driven insights.', NULL),
(22, 'Cloud & Edge Computing', 14, 'Examines scalable cloud platforms, serverless computing, and edge networks.', NULL),
(23, 'Blockchain & Cryptography', 15, 'Covers decentralized applications, consensus algorithms, and security measures.', NULL),
(24, 'AI Ethics & Society', 16, 'Analyzes ethical dilemmas in AI, fairness, bias, and regulatory considerations.', NULL),
(25, 'Quantum Computing', 17, 'Introduces quantum algorithms, qubits, and cryptographic applications.', NULL),
(26, 'Cybersecurity Law & Policy', 18, 'Explores digital privacy, GDPR, and international cyber law.', NULL),
(27, 'Neural Networks & Deep Learning', 19, 'Delves into convolutional networks, GANs, and AI advancements.', NULL),
(28, 'Human-AI Interaction', 20, 'Studies AI usability, NLP systems, and social robotics.', NULL),
(29, 'Autonomous Systems', 11, 'Focuses on self-driving technology, robotics, and intelligent agents.', NULL),
(31, 'Postgraduate Dissertation', 13, 'A major research project where students explore advanced topics in computing.\r\n\r\n\r\n\r\ncheck', NULL),
(33, 'Introduction to Programming', 22, 'Checking introduction to programming', '1774051906_Zenz_International_University_in_midday_glow.png'),
(37, 'Computer Systems & Architecture', 1, 'This is the description of my Assignment', '1774049863_ChatGPT_Image_Dec_28__2025__07_50_42_PM.png'),
(38, 'mmmmmmmmmm', 8, 'v gaw grfvvvvvvvvvvvvvvvvvvv', '1773939909_image.jpg'),
(39, 'Mohan Science', 10, 'mmmmmmmmmmmmmmmmmmmmmmmmttttttttttttttttttttsssssssssssssssssssssss', NULL),
(40, 'bbbb', 20, 'feaf', '1773939932_1773938047_image.jpg'),
(41, 'Databases', 4, 'Mohan i am checking this code', '1774050974_ChatGPT_Image_Dec_28__2025__08_04_15_PM__1_.png'),
(42, 'Mohan', 24, 'Moahn', '1773954431_69bc657fe87a5.png'),
(43, 'Computer Systems & Architecture', 20, 'Mohan', '1774050796_array_thumbnail_under_2mb.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `programmemodules`
--

CREATE TABLE `programmemodules` (
  `ProgrammeModuleID` int NOT NULL,
  `ProgrammeID` int DEFAULT NULL,
  `ModuleID` int DEFAULT NULL,
  `Year` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `programmemodules`
--

INSERT INTO `programmemodules` (`ProgrammeModuleID`, `ProgrammeID`, `ModuleID`, `Year`) VALUES
(50, 3, 15, 3),
(51, 3, 16, 3),
(52, 3, 18, 3),
(53, 4, 15, 3),
(54, 4, 16, 3),
(55, 4, 17, 3),
(56, 4, 18, 3),
(58, 5, 14, 3),
(59, 5, 16, 3),
(60, 5, 18, 3),
(66, 7, 20, 1),
(67, 7, 26, 1),
(69, 7, 23, 1),
(70, 7, 31, 1),
(71, 8, 21, 1),
(72, 8, 22, 1),
(73, 8, 27, 1),
(74, 8, 28, 1),
(75, 8, 31, 1),
(91, 78, 19, 1),
(92, 78, 24, 1),
(93, 78, 29, 1),
(94, 78, 40, 1),
(95, 78, 20, 1);

-- --------------------------------------------------------

--
-- Table structure for table `programmes`
--

CREATE TABLE `programmes` (
  `ProgrammeID` int NOT NULL,
  `ProgrammeName` text NOT NULL,
  `LevelID` int DEFAULT NULL,
  `ProgrammeLeaderID` int DEFAULT NULL,
  `Description` text,
  `Image` text,
  `IsPublished` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `programmes`
--

INSERT INTO `programmes` (`ProgrammeID`, `ProgrammeName`, `LevelID`, `ProgrammeLeaderID`, `Description`, `Image`, `IsPublished`) VALUES
(3, 'BSc Artificial Intelligence', 1, 36, 'Focuses on machine learning, deep learning, and AI applications.', '1774083177_69be5c69b2c91.png', 1),
(4, 'BSc Cyber Security', 1, 36, 'Explores network security, ethical hacking, and digital forensics.', '1774051417_69bde059f2bf9.png', 1),
(5, 'BSc Data Science', 1, 35, 'Covers big data, machine learning, and statistical computing.', '1774051465_69bde0898737e.jpg', 1),
(7, 'MSc Cyber Security', 2, 12, 'A specialized programme covering digital forensics, cyber threat intelligence, and security policy.', NULL, 1),
(8, 'MSc Data Science', 2, 13, 'Focuses on big data analytics, cloud computing, and AI-driven insights.', NULL, 1),
(29, 'Mohan Programme', NULL, 28, 'I Am checking Mohan Programmes', '69bd74c512ff5.jpg', 1),
(42, 'Mohan Programme for master degree', 2, 33, 'My degree description', '1774036828_69bda75c6a393.png', 1),
(43, 'Mohan Programme for master degree', 2, 33, 'My degree description', '1774037054_69bda83ec4a25.png', 1),
(45, 'Mohan Programme for master degree', 2, 33, 'My degree description', '1774038543_69bdae0f6e030.png', 1),
(46, 'Mohan Programme for master degree', 2, 33, 'My degree description', '1774038620_69bdae5c199e1.png', 1),
(47, 'Mohan Programme for master degree', 2, 33, 'My degree description', '1774038797_69bdaf0d054f5.png', 1),
(74, 'Bsc (Hons) Cyber Security {Mohan}', 1, 35, 'Mohan BSC ENGINEER Description', '1774048819_69bdd63376908.jpg', 1),
(78, 'Dash Board Programme Checking', 2, 12, 'Mohan is checking programmes of dahsboard', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `StaffID` int NOT NULL,
  `Name` text NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`StaffID`, `Name`, `description`, `image`) VALUES
(2, 'Dr. Brian Lee', 'Moh', '1774028771_69bd87e361021.png'),
(3, 'Dr. Carol White', 'Checking Image changing', '1774083690_69be5e6a0c151.jpg'),
(5, 'Dr. Emma Scott', NULL, NULL),
(6, 'Dr. Frank Moore', NULL, NULL),
(7, 'Dr. Grace Adams', NULL, NULL),
(8, 'Dr. Henry Clark', NULL, NULL),
(9, 'Dr. Irene Hall', NULL, NULL),
(10, 'Dr. James Wright', NULL, NULL),
(11, 'Dr. Sophia Miller', 'Mohan', '1774089457_69be74f1af261.png'),
(12, 'Dr. Benjamin Carter', NULL, NULL),
(13, 'Dr. Chloe Thompson', NULL, NULL),
(14, 'Dr. Daniel Robinson', NULL, NULL),
(15, 'Dr. Emily Davis', NULL, NULL),
(16, 'Dr. Nathan Hughes', NULL, NULL),
(17, 'Dr. Olivia Martin', NULL, NULL),
(18, 'Dr. Samuel Anderson', NULL, NULL),
(19, 'Dr. Victoria Hall', NULL, NULL),
(20, 'Dr. William Scott', 'CHECK DESCRIPTION', '1774108741_69bec045e834d.png'),
(23, 'Dr. Alice Jo', 'Hello Mohan this is The staff Description \r\n\r\naunvtjeoiaudnmt[cq;oalirjgn3aq', NULL),
(38, 'Dr.James Masrangi', 'he is the best professor in the world.', '1774350639_69c2712f897de.png'),
(39, 'Dr.James Masrangi', 'kfjmv[o;rwajd', '1774350743_69c2719760697.jpg'),
(40, 'Mohan', 'mohan', '1774351505_69c274918df78.png'),
(41, 'Mohan', 'fkjfas', '1774351629_69c2750d60cc7.jpg'),
(42, 'CHEKING MY NAME', 'HELLO MOHAN', '1774352075_69c276cb3ee40.png'),
(43, 'DSAVT W', 'VAGDVYDBT', '1774352152_69c277184187e.png'),
(44, 'NR LI4', 'HU KCWHRL', '1774352796_69c2799cab694.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`AdminID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `collegeprogrammes`
--
ALTER TABLE `collegeprogrammes`
  ADD PRIMARY KEY (`cp`);

--
-- Indexes for table `interestedstudents`
--
ALTER TABLE `interestedstudents`
  ADD PRIMARY KEY (`InterestID`),
  ADD KEY `ProgrammeID` (`ProgrammeID`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`LevelID`);

--
-- Indexes for table `moduledetails`
--
ALTER TABLE `moduledetails`
  ADD PRIMARY KEY (`ModuleDetailID`),
  ADD KEY `ProgrammeID` (`ProgrammeID`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`ModuleID`),
  ADD KEY `ModuleLeaderID` (`ModuleLeaderID`);

--
-- Indexes for table `programmemodules`
--
ALTER TABLE `programmemodules`
  ADD PRIMARY KEY (`ProgrammeModuleID`),
  ADD KEY `ProgrammeID` (`ProgrammeID`),
  ADD KEY `programmemodules_ibfk_2` (`ModuleID`);

--
-- Indexes for table `programmes`
--
ALTER TABLE `programmes`
  ADD PRIMARY KEY (`ProgrammeID`),
  ADD KEY `LevelID` (`LevelID`),
  ADD KEY `ProgrammeLeaderID` (`ProgrammeLeaderID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`StaffID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `AdminID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `collegeprogrammes`
--
ALTER TABLE `collegeprogrammes`
  MODIFY `cp` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `interestedstudents`
--
ALTER TABLE `interestedstudents`
  MODIFY `InterestID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `moduledetails`
--
ALTER TABLE `moduledetails`
  MODIFY `ModuleDetailID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=542;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `ModuleID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `programmemodules`
--
ALTER TABLE `programmemodules`
  MODIFY `ProgrammeModuleID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `programmes`
--
ALTER TABLE `programmes`
  MODIFY `ProgrammeID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `StaffID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `interestedstudents`
--
ALTER TABLE `interestedstudents`
  ADD CONSTRAINT `interestedstudents_ibfk_1` FOREIGN KEY (`ProgrammeID`) REFERENCES `programmes` (`ProgrammeID`) ON DELETE CASCADE;

--
-- Constraints for table `moduledetails`
--
ALTER TABLE `moduledetails`
  ADD CONSTRAINT `moduledetails_ibfk_1` FOREIGN KEY (`ProgrammeID`) REFERENCES `programmes` (`ProgrammeID`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `programmemodules`
--
ALTER TABLE `programmemodules`
  ADD CONSTRAINT `programmemodules_ibfk_1` FOREIGN KEY (`ProgrammeID`) REFERENCES `programmes` (`ProgrammeID`),
  ADD CONSTRAINT `programmemodules_ibfk_2` FOREIGN KEY (`ModuleID`) REFERENCES `modules` (`ModuleID`);

--
-- Constraints for table `programmes`
--
ALTER TABLE `programmes`
  ADD CONSTRAINT `programmes_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `levels` (`LevelID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
