-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 06:10 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250082`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcement`
--

CREATE TABLE `announcement` (
  `AnnouncementID` int(10) UNSIGNED NOT NULL,
  `CourseID` int(10) UNSIGNED DEFAULT NULL,
  `Message` varchar(255) NOT NULL,
  `PostedDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `announcement`
--

INSERT INTO `announcement` (`AnnouncementID`, `CourseID`, `Message`, `PostedDate`) VALUES
(1, NULL, 'New learning materials are available this week.', '2026-12-05'),
(2, NULL, 'Remember to complete your weekly practice tasks.', '2026-12-08'),
(3, 1, 'CSS Practice Exercises have been added to Web Development.', '2026-12-09');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `CategoryID` int(10) UNSIGNED NOT NULL,
  `CategoryName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`CategoryID`, `CategoryName`) VALUES
(3, 'Academic'),
(2, 'Programming'),
(1, 'Technology');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `CourseID` int(10) UNSIGNED NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `ImageURL` varchar(255) DEFAULT NULL,
  `ImageAlt` varchar(150) DEFAULT NULL,
  `DurationWeeks` tinyint(3) UNSIGNED NOT NULL,
  `LevelID` int(10) UNSIGNED NOT NULL,
  `CategoryID` int(10) UNSIGNED NOT NULL,
  `InstructorID` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`CourseID`, `Title`, `Description`, `ImageURL`, `ImageAlt`, `DurationWeeks`, `LevelID`, `CategoryID`, `InstructorID`) VALUES
(1, 'Web Development', 'Learn HTML, CSS and create beautiful websites.', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=600&q=80', 'Laptop used for web development', 6, 1, 1, 1),
(2, 'Computer Science', 'Understand programming concepts and logic.', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=600&q=80', 'Computer programming on a laptop', 8, 2, 2, 2),
(3, 'Study Skills', 'Develop better learning and exam preparation habits.', 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=600&q=80', 'Books and notebooks for studying', 3, 1, 3, 3),
(4, 'Database Systems', 'Learn database concepts and SQL fundamentals.', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=600&q=80', 'Computer screen displaying technical work', 5, 3, 1, 2);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`CourseID` int(10) unsigned
,`CourseName` varchar(100)
,`LevelName` varchar(30)
,`ResourceType` varchar(50)
,`ResourceTitle` varchar(120)
,`ResourceURL` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `enrollment`
--

CREATE TABLE `enrollment` (
  `StudentID` int(10) UNSIGNED NOT NULL,
  `CourseID` int(10) UNSIGNED NOT NULL,
  `EnrolledDate` date NOT NULL,
  `Status` enum('active','completed','dropped') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `enrollment`
--

INSERT INTO `enrollment` (`StudentID`, `CourseID`, `EnrolledDate`, `Status`) VALUES
(1, 1, '2026-09-05', 'active'),
(1, 2, '2026-09-06', 'active'),
(2, 1, '2026-09-07', 'completed'),
(2, 3, '2026-09-08', 'active'),
(3, 2, '2026-09-15', 'active'),
(3, 4, '2026-09-16', 'dropped'),
(4, 1, '2026-10-06', 'active'),
(4, 3, '2026-10-05', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `instructor`
--

CREATE TABLE `instructor` (
  `InstructorID` int(10) UNSIGNED NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Email` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `instructor`
--

INSERT INTO `instructor` (`InstructorID`, `FullName`, `Email`) VALUES
(1, 'Anita Sharma', 'anita.sharma@learnify.example'),
(2, 'Rajesh Thapa', 'rajesh.thapa@learnify.example'),
(3, 'Sunita Gurung', 'sunita.gurung@learnify.example');

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `LevelID` int(10) UNSIGNED NOT NULL,
  `LevelName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`LevelID`, `LevelName`) VALUES
(3, 'Advanced'),
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `module`
--

CREATE TABLE `module` (
  `ModuleID` int(10) UNSIGNED NOT NULL,
  `CourseID` int(10) UNSIGNED NOT NULL,
  `ModuleNumber` tinyint(3) UNSIGNED NOT NULL,
  `Title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `module`
--

INSERT INTO `module` (`ModuleID`, `CourseID`, `ModuleNumber`, `Title`) VALUES
(1, 1, 1, 'HTML Introduction'),
(2, 1, 2, 'CSS Basics'),
(3, 2, 1, 'Programming Logic'),
(4, 3, 1, 'Effective Note Taking');

-- --------------------------------------------------------

--
-- Table structure for table `resource`
--

CREATE TABLE `resource` (
  `ResourceID` int(10) UNSIGNED NOT NULL,
  `CourseID` int(10) UNSIGNED NOT NULL,
  `ResourceTypeID` int(10) UNSIGNED NOT NULL,
  `Title` varchar(120) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `ResourceURL` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `resource`
--

INSERT INTO `resource` (`ResourceID`, `CourseID`, `ResourceTypeID`, `Title`, `Description`, `ResourceURL`) VALUES
(1, 1, 1, 'HTML Lecture Notes', 'Organized notes for HTML and page structure.', 'https://www.khanacademy.org/'),
(2, 1, 2, 'HTML Video Series', 'Learn HTML concepts through educational videos.', 'https://www.youtube.com/education'),
(3, 1, 3, 'CSS Practice Exercises', 'Test your understanding of CSS with exercises.', 'https://www.w3schools.com/css/'),
(4, 2, 1, 'Programming Logic Notes', 'Notes on variables, loops and conditions.', 'https://www.khanacademy.org/computing'),
(5, 2, 3, 'Coding Practice Set', 'Beginner coding problems to solve.', 'https://www.w3schools.com/'),
(6, 3, 1, 'Exam Preparation Guide', 'Study planning and revision techniques.', 'https://www.khanacademy.org/college-careers-more'),
(7, 3, 4, 'Focus and Memory Talk', 'Audio talk on staying focused while studying.', 'https://www.w3schools.com/html/horse.mp3');

-- --------------------------------------------------------

--
-- Table structure for table `resource_type`
--

CREATE TABLE `resource_type` (
  `ResourceTypeID` int(10) UNSIGNED NOT NULL,
  `TypeName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `resource_type`
--

INSERT INTO `resource_type` (`ResourceTypeID`, `TypeName`) VALUES
(4, 'Audio'),
(1, 'Lecture Notes'),
(3, 'Practice Exercises'),
(2, 'Video Tutorial');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `StudentID` int(10) UNSIGNED NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Email` varchar(120) NOT NULL,
  `JoinedOn` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`StudentID`, `FullName`, `Email`, `JoinedOn`) VALUES
(1, 'Aarav Karki', 'aarav.karki@student.example', '2026-09-01'),
(2, 'Sita Rai', 'sita.rai@student.example', '2026-09-03'),
(3, 'Bikash Lama', 'bikash.lama@student.example', '2026-09-10'),
(4, 'Maya Shrestha', 'maya.shrestha@student.example', '2026-10-02'),
(5, 'Nabin Adhikari', 'nabin.adhikari@student.example', '2026-11-15');

-- --------------------------------------------------------

--
-- Table structure for table `tutorial`
--

CREATE TABLE `tutorial` (
  `TutorialID` int(10) UNSIGNED NOT NULL,
  `ModuleID` int(10) UNSIGNED NOT NULL,
  `Title` varchar(120) NOT NULL,
  `MediaType` enum('video','audio') NOT NULL,
  `MediaURL` varchar(255) NOT NULL,
  `PosterURL` varchar(255) DEFAULT NULL,
  `Description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `tutorial`
--

INSERT INTO `tutorial` (`TutorialID`, `ModuleID`, `Title`, `MediaType`, `MediaURL`, `PosterURL`, `Description`) VALUES
(1, 1, 'HTML Introduction', 'video', 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80', 'Video demonstration using an HTML5 video player.'),
(2, 4, 'Audio Learning', 'audio', 'https://www.w3schools.com/html/horse.mp3', NULL, 'Listen to an audio sample using HTML5 audio controls.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcement`
--
ALTER TABLE `announcement`
  ADD PRIMARY KEY (`AnnouncementID`),
  ADD KEY `idx_announcement_course` (`CourseID`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`CategoryID`),
  ADD UNIQUE KEY `uq_category_name` (`CategoryName`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`CourseID`),
  ADD UNIQUE KEY `uq_course_title` (`Title`),
  ADD KEY `fk_course_level` (`LevelID`),
  ADD KEY `fk_course_category` (`CategoryID`),
  ADD KEY `fk_course_instructor` (`InstructorID`);

--
-- Indexes for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD PRIMARY KEY (`StudentID`,`CourseID`),
  ADD KEY `idx_enrollment_course` (`CourseID`);

--
-- Indexes for table `instructor`
--
ALTER TABLE `instructor`
  ADD PRIMARY KEY (`InstructorID`),
  ADD UNIQUE KEY `uq_instructor_email` (`Email`);

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`LevelID`),
  ADD UNIQUE KEY `uq_level_name` (`LevelName`);

--
-- Indexes for table `module`
--
ALTER TABLE `module`
  ADD PRIMARY KEY (`ModuleID`),
  ADD UNIQUE KEY `uq_module_course_number` (`CourseID`,`ModuleNumber`);

--
-- Indexes for table `resource`
--
ALTER TABLE `resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `idx_resource_course` (`CourseID`),
  ADD KEY `idx_resource_type` (`ResourceTypeID`);

--
-- Indexes for table `resource_type`
--
ALTER TABLE `resource_type`
  ADD PRIMARY KEY (`ResourceTypeID`),
  ADD UNIQUE KEY `uq_resource_type_name` (`TypeName`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`StudentID`),
  ADD UNIQUE KEY `uq_student_email` (`Email`);

--
-- Indexes for table `tutorial`
--
ALTER TABLE `tutorial`
  ADD PRIMARY KEY (`TutorialID`),
  ADD KEY `idx_tutorial_module` (`ModuleID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcement`
--
ALTER TABLE `announcement`
  MODIFY `AnnouncementID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `CategoryID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `CourseID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `instructor`
--
ALTER TABLE `instructor`
  MODIFY `InstructorID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `level`
--
ALTER TABLE `level`
  MODIFY `LevelID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `module`
--
ALTER TABLE `module`
  MODIFY `ModuleID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `resource`
--
ALTER TABLE `resource`
  MODIFY `ResourceID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `resource_type`
--
ALTER TABLE `resource_type`
  MODIFY `ResourceTypeID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `StudentID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tutorial`
--
ALTER TABLE `tutorial`
  MODIFY `TutorialID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250082`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `c`.`CourseID` AS `CourseID`, `c`.`Title` AS `CourseName`, `l`.`LevelName` AS `LevelName`, `rt`.`TypeName` AS `ResourceType`, `r`.`Title` AS `ResourceTitle`, `r`.`ResourceURL` AS `ResourceURL` FROM (((`resource` `r` join `course` `c` on(`r`.`CourseID` = `c`.`CourseID`)) join `level` `l` on(`c`.`LevelID` = `l`.`LevelID`)) join `resource_type` `rt` on(`r`.`ResourceTypeID` = `rt`.`ResourceTypeID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcement`
--
ALTER TABLE `announcement`
  ADD CONSTRAINT `fk_announcement_course` FOREIGN KEY (`CourseID`) REFERENCES `course` (`CourseID`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `fk_course_category` FOREIGN KEY (`CategoryID`) REFERENCES `category` (`CategoryID`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_course_instructor` FOREIGN KEY (`InstructorID`) REFERENCES `instructor` (`InstructorID`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_course_level` FOREIGN KEY (`LevelID`) REFERENCES `level` (`LevelID`) ON UPDATE CASCADE;

--
-- Constraints for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD CONSTRAINT `fk_enrollment_course` FOREIGN KEY (`CourseID`) REFERENCES `course` (`CourseID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_enrollment_student` FOREIGN KEY (`StudentID`) REFERENCES `student` (`StudentID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `module`
--
ALTER TABLE `module`
  ADD CONSTRAINT `fk_module_course` FOREIGN KEY (`CourseID`) REFERENCES `course` (`CourseID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `resource`
--
ALTER TABLE `resource`
  ADD CONSTRAINT `fk_resource_course` FOREIGN KEY (`CourseID`) REFERENCES `course` (`CourseID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_resource_type` FOREIGN KEY (`ResourceTypeID`) REFERENCES `resource_type` (`ResourceTypeID`) ON UPDATE CASCADE;

--
-- Constraints for table `tutorial`
--
ALTER TABLE `tutorial`
  ADD CONSTRAINT `fk_tutorial_module` FOREIGN KEY (`ModuleID`) REFERENCES `module` (`ModuleID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
