-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 31, 2024 at 08:12 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sharespace`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(100) NOT NULL,
  `postid` int(100) NOT NULL,
  `userid` int(100) NOT NULL,
  `comment` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `postid`, `userid`, `comment`) VALUES
(2, 2, 3, 'That day was amazing! 🥳'),
(3, 3, 2, 'Cool bro 🔥 '),
(4, 3, 1, 'Nice bike!'),
(5, 4, 1, 'Mine too ❤️'),
(7, 2, 5, 'Hell yeah!'),
(8, 4, 3, 'Love the composition '),
(9, 3, 3, 'Like the color');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(100) NOT NULL,
  `userid` int(100) NOT NULL,
  `postid` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `userid`, `postid`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 2, 2),
(4, 3, 2),
(5, 3, 1),
(6, 4, 3),
(8, 4, 1),
(10, 2, 3),
(11, 1, 4),
(12, 1, 3),
(13, 5, 4),
(14, 5, 1),
(15, 3, 4),
(17, 3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `msgs`
--

CREATE TABLE `msgs` (
  `id` int(100) NOT NULL,
  `msg` varchar(500) NOT NULL,
  `sender` varchar(100) NOT NULL,
  `receiver` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `msgs`
--

INSERT INTO `msgs` (`id`, `msg`, `sender`, `receiver`) VALUES
(1, 'Hey!', '2', '1'),
(2, 'Bro let\'s go for a ride!', '2', '4'),
(3, 'Hey, how you doing?', '1', '2'),
(4, 'Absolutely fine', '2', '1'),
(5, 'Let\'s hang out some day', '2', '1'),
(6, 'Yeah sure!', '1', '2'),
(7, 'Sure, come at Alex\'s house at 7 PM.', '4', '2'),
(8, 'Why did you ran after the drinks?', '3', '5'),
(9, 'My wife called me so i had to go', '5', '3'),
(10, 'Understandable', '3', '5'),
(11, 'Okay!', '2', '4');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(100) NOT NULL,
  `profile_pic` varchar(500) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `bio` varchar(500) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `profile_pic`, `fname`, `lname`, `bio`, `email`, `username`, `password`) VALUES
(1, '715918.jpg', 'Alex', 'Martin', 'Ethical Hacker', 'alex@mail.com', 'alex', 'alex'),
(2, 'Screenshot (1).png', 'Devendra', 'Chauhan', 'Enjoying every moment', 'devendra@mail.com', 'devendra', 'devendra'),
(3, 'f51f9f58241107d014f5f6134bb6feea.jpg', 'Mark', 'Trevor', 'Spider-man fan! 🕷️', 'mark@mail.com', 'mark', 'mark'),
(4, 'Ghost_Infobox_2023_MWIII.jpeg', 'Simon', 'Riley', 'Blend in with the shadows.', 'ghost@mail.com', 'ghost141', '141'),
(5, 'peter_2008_v2F_hires1-56a00f083df78cafda9fdcb6.jpeg', 'Peter', 'Griffin', 'i am peter... hehehe.', 'mrgriffin@mail.com', 'iampeter', 'peter');

-- --------------------------------------------------------

--
-- Table structure for table `user_post`
--

CREATE TABLE `user_post` (
  `id` int(100) NOT NULL,
  `post_img` varchar(500) NOT NULL,
  `post_disc` varchar(500) NOT NULL,
  `userid` varchar(100) NOT NULL,
  `likes` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_post`
--

INSERT INTO `user_post` (`id`, `post_img`, `post_disc`, `userid`, `likes`) VALUES
(1, '710802.jpg', 'Meet up with an old friend', '1', 5),
(2, '841675.jpg', 'Hanging out with friends 🔥😎', '2', 2),
(3, 'close-up-photography-of-parked-motorcycle-1413412.jpg', 'My new ride 😎', '4', 4),
(4, 'De8wMYoSSBc_Full.jpg', 'Love 😍 ', '2', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `msgs`
--
ALTER TABLE `msgs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_post`
--
ALTER TABLE `user_post`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `msgs`
--
ALTER TABLE `msgs`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_post`
--
ALTER TABLE `user_post`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
