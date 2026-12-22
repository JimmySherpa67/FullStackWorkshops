-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2026 at 01:20 PM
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
-- Database: `np03cs5a260001`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `courseID` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `imagePath` varchar(255) DEFAULT NULL,
  `imageAlt` varchar(255) DEFAULT NULL,
  `levelName` varchar(50) DEFAULT NULL,
  `lengthWeeks` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`courseID`, `title`, `description`, `imagePath`, `imageAlt`, `levelName`, `lengthWeeks`) VALUES
(1, 'UI/UX & Product Design', 'Design intuitive digital products using wireframing, typography, accessibility standards, and interactive prototypes in Figma.', 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=1200&q=80', 'Wireframes and interface components arranged on a design canvas', 'Beginner', 5),
(2, 'Python for Data Science', 'Clean, analyze, and visualize real-world datasets using Python, Pandas, NumPy, and Matplotlib to uncover actionable insights.', 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80', 'Laptop displaying Python data charts and heatmaps', 'Beginner', 6),
(3, 'Game Development with Unity', 'Create playable 2D and 3D games from scratch by learning C# scripting, physics engines, level design, and character controllers.', 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?auto=format&fit=crop&w=1200&q=80', '3D game environment open inside a game engine editor', 'Intermediate', 8),
(4, 'Operating Systems & Linux', 'Explore how operating systems manage processes, memory, and file systems while mastering the Linux command line and Bash scripting.', 'https://images.unsplash.com/photo-1629654297299-c8506221ca97?auto=format&fit=crop&w=1200&q=80', 'Dark terminal window running Linux shell commands', 'Intermediate', 7),
(5, 'Software Testing & QA', 'Ship reliable software by writing unit tests, automating end-to-end browser checks, tracking bugs, and integrating tests into CI pipelines.', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80', 'Automated test suite dashboard showing passing checks', 'Beginner', 4);

-- --------------------------------------------------------

--
-- Table structure for table `Media`
--

CREATE TABLE `Media` (
  `mediaID` int(11) NOT NULL,
  `courseID` int(11) DEFAULT NULL,
  `mediaType` varchar(20) DEFAULT NULL,
  `filePath` varchar(255) DEFAULT NULL,
  `posterPath` varchar(255) DEFAULT NULL,
  `altText` varchar(255) DEFAULT NULL,
  `caption` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Media`
--

INSERT INTO `Media` (`mediaID`, `courseID`, `mediaType`, `filePath`, `posterPath`, `altText`, `caption`) VALUES
(1, NULL, 'video', 'https://videos.pexels.com/video-files/7989672/7989672-sd_640_360_25fps.mp4', 'https://images.unsplash.com/photo-1556075798-4825dfaaf498?auto=format&fit=crop&w=1200&q=80', NULL, 'Quick demo: resolving Git merge conflicts cleanly in under 90 seconds.'),
(2, NULL, 'audio', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', NULL, NULL, 'DevTrack Audio, Episode 4: building consistency without burning out.'),
(3, 1, 'image', 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=1200&q=80', NULL, 'Whiteboard covered with user flow arrows and wireframe boxes', 'Sketching user flows on paper or a whiteboard saves hours of rewriting code later.');

-- --------------------------------------------------------

--
-- Table structure for table `Milestone`
--

CREATE TABLE `Milestone` (
  `milestoneID` int(11) NOT NULL,
  `courseID` int(11) DEFAULT NULL,
  `weekNumber` int(11) DEFAULT NULL,
  `title` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Milestone`
--

INSERT INTO `Milestone` (`milestoneID`, `courseID`, `weekNumber`, `title`) VALUES
(1, 1, 3, 'Figma wireframe review'),
(2, 2, 5, 'Pandas data report'),
(3, 4, 7, 'Linux shell script lab');

-- --------------------------------------------------------

--
-- Table structure for table `PracticeHabit`
--

CREATE TABLE `PracticeHabit` (
  `habitID` int(11) NOT NULL,
  `sortOrder` int(11) DEFAULT NULL,
  `habitText` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `PracticeHabit`
--

INSERT INTO `PracticeHabit` (`habitID`, `sortOrder`, `habitText`) VALUES
(1, 1, 'Build a small project after every new topic.'),
(2, 2, 'Read error messages line by line before searching.'),
(3, 3, 'Commit your progress to Git at the end of each session.');

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(1, 'Wireless Mouse', 850.00, NULL),
(2, 'USB-C Cable', 340.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL),
(18, 'OLED monitor', 85000.00, '924ee57887ceaee2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `QuickLink`
--

CREATE TABLE `QuickLink` (
  `linkID` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `QuickLink`
--

INSERT INTO `QuickLink` (`linkID`, `title`, `url`) VALUES
(1, 'GitHub Documentation', 'https://docs.github.com/'),
(2, 'freeCodeCamp Guides', 'https://www.freecodecamp.org/');

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `resourceID` int(11) NOT NULL,
  `courseID` int(11) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`resourceID`, `courseID`, `title`, `description`, `url`) VALUES
(1, 1, 'Figma Learn', 'Official tutorials covering auto-layout, component libraries, and interactive prototyping for modern interfaces.', 'https://help.figma.com/hc/en-us'),
(2, 2, 'Kaggle Learn', 'Hands-on micro-courses for Python, Pandas, and data visualization using live browser notebooks.', 'https://www.kaggle.com/learn'),
(3, 3, 'Unity Learn', 'Step-by-step pathways for C# game programming, lighting, animation, and scene optimization.', 'https://learn.unity.com/'),
(4, 4, 'Linux Journey', 'Clear, interactive lessons on shell commands, permissions, processes, and system administration.', 'https://linuxjourney.com/'),
(5, NULL, 'Playwright Docs', 'Guides and examples for writing fast, reliable end-to-end tests across modern web browsers.', 'https://playwright.dev/docs/intro');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`courseID`);

--
-- Indexes for table `Media`
--
ALTER TABLE `Media`
  ADD PRIMARY KEY (`mediaID`);

--
-- Indexes for table `Milestone`
--
ALTER TABLE `Milestone`
  ADD PRIMARY KEY (`milestoneID`);

--
-- Indexes for table `PracticeHabit`
--
ALTER TABLE `PracticeHabit`
  ADD PRIMARY KEY (`habitID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `QuickLink`
--
ALTER TABLE `QuickLink`
  ADD PRIMARY KEY (`linkID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`resourceID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `courseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Media`
--
ALTER TABLE `Media`
  MODIFY `mediaID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Milestone`
--
ALTER TABLE `Milestone`
  MODIFY `milestoneID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `PracticeHabit`
--
ALTER TABLE `PracticeHabit`
  MODIFY `habitID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `QuickLink`
--
ALTER TABLE `QuickLink`
  MODIFY `linkID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Resource`
--
ALTER TABLE `Resource`
  MODIFY `resourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
