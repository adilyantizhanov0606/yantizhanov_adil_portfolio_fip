-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Dec 07, 2026 at 07:56 AM
-- Server version: 8.0.44
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portfolio`
--
CREATE DATABASE IF NOT EXISTS `portfolio` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `portfolio`;

-- --------------------------------------------------------

--
-- Table structure for table `contact_form`
--

DROP TABLE IF EXISTS `contact_form`;
CREATE TABLE `contact_form` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
CREATE TABLE `media` (
  `media_id` int NOT NULL,
  `media_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `media_type` enum('video','image') COLLATE utf8mb4_unicode_ci NOT NULL,
  `media_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `projects_id` int NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`media_id`, `media_name`, `media_type`, `media_url`, `projects_id`, `sort_order`) VALUES
(1, 'Zima 1', 'image', 'zima/zima-1.jpg', 1, 1),
(2, 'Zima 2', 'image', 'zima/zima-pr-1.jpg', 1, 2),
(3, 'Zima 3', 'image', 'zima/zima-pr-2.jpg', 1, 3),
(4, 'Zima 4', 'image', 'zima/zima-pr-3.jpg', 1, 4),
(5, 'Zima 5', 'image', 'zima/zima-b-1.jpg', 1, 5),
(6, 'Zima 6', 'image', 'zima/zima-b-2.jpg', 1, 6),
(7, 'Zima 7', 'image', 'zima/zima-b-3.jpg', 1, 7),
(8, 'Zima 8', 'image', 'zima/zima-wf-1.jpg', 1, 8),
(9, 'Zima 9', 'image', 'zima/zima-wf-2.jpg', 1, 9),
(10, 'Zima video', 'video', 'zima/zima-video.mp4', 1, 10),
(11, 'ind1', 'image', 'ind/ind1.jpg', 2, 1),
(12, 'ind2', 'image', 'ind/ind2.jpg', 2, 2),
(13, 'ind3', 'image', 'ind/ind3.jpg', 2, 3),
(14, 'ind4', 'image', 'ind/ind4.jpg', 2, 4),
(15, 'ind5', 'image', 'ind/ind5.jpg', 2, 5),
(16, 'ind6', 'image', 'ind/ind6.jpg', 2, 6),
(17, 'ind7', 'image', 'ind/ind7.jpg', 2, 7),
(18, 'ind8', 'image', 'ind/ind8.jpg', 2, 8),
(19, 'ind9', 'image', 'ind/ind9.jpg', 2, 9),
(20, 'ind-video', 'video', 'ind/ind-video.mp4', 2, 10),
(21, 'bt1', 'image', 'bt/bt1.jpg', 3, 1),
(22, 'bt2', 'image', 'bt/bt2.jpg', 3, 2),
(23, 'bt3', 'image', 'bt/bt3.jpg', 3, 3),
(24, 'bt4', 'image', 'bt/bt4.jpg', 3, 4),
(25, 'bt5', 'image', 'bt/bt5.jpg', 3, 5),
(26, 'bt6', 'image', 'bt/bt6.jpg', 3, 6),
(27, 'bt7', 'image', 'bt/bt7.jpg', 3, 7),
(28, 'bt8', 'image', 'bt/bt8.jpg', 3, 8),
(29, 'bt9', 'image', 'bt/bt9.jpg', 3, 9),
(30, 'bt_speaker', 'video', 'bt/bt_speaker.mp4', 3, 10);

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumb` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_1` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_2` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_3` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_4` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_5` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `description`, `thumb`, `description_1`, `description_2`, `description_3`, `description_4`, `description_5`) VALUES
(1, 'ZIMA REBRANDING', 'A rebranding concept for ZIMA alcoholic beverage brand. Combining bold typography, a black and gold colour palette, and 3D visuals to create a modern and premium brand identity.', 'zima/zima-preview.jpg', 'A conceptual rebrand of ZIMA with a focus on giving the beverage a more modern, premium look. Bold typography and a black and gold colour palette form the foundation of the new identity. The project also explores 3D product visualization, bringing the redesigned packaging to life through lighting, materials and composition.', 'Adobe Premier Pro, Adobe After Effects, Maxon Cinema4D, CapCut', 'The main challenge was to create a distinctive premium identity while keeping the design minimal. I wanted the brand to communicate a sense of coldness and refinement without relying on conventional winter imagery. Another challenge was maintaining visual consistency across three product variations, packaging, promotional materials and the website.', 'Once the branding was established, I moved on to Cinema 4D, where I worked on the bottle models, materials and lighting. I also experimented with different camera angles and compositions for the promotional renders. The website followed the same visual style as the packaging.', 'The final project includes a redesigned brand identity, three beverage variations, promotional renders and a website. I\'m particularly happy with how the packaging and 3D renders turned out.'),
(2, 'FANSHAWE INDUSTRY NIGHT', 'Our goal was to design and develop a website that introduces the Fanshawe Industry Night  and showcases student portfolios.', 'ind/ind-preview.jpg', 'Bringing students and industry professionals together through a digital platform, the Industry Night website highlights emerging creative talent from the Interactive Media Design program. It combines event information with graduating students\' portfolios, creating an accessible space for professionals to explore their work and connect with the next generation of designers.', 'UI/UX Design, Motion Design, Front-End Development', 'The task was to create a website for Fanshawe Industry Night that would stand out from previous editions while still keeping the overall feel of the event. We aimed to bring a slightly different perspective to the existing design and make the website feel fresh and relevant to this year\'s graduating students.', 'We started by looking at previous Industry Night websites to understand their structure and overall visual direction. From there, we explored different layout ideas, discussed how to present the event information, and worked on ways to make this year\'s version feel a little different. Once we settled on a direction, we moved into designing the pages and developing the website as a team.', 'The final website brings together everything visitors need to know about\r\nIndustry Night in one place. It provides a simple way to explore the event, discover graduating students and view their portfolios. The result is a website that feels familiar to the event while giving this year\'s edition its own visual identity.'),
(3, 'DR. SOUND SPEAKER', 'DR Sound is a concept website built around a portable speaker, designed to showcase it’s features, design, \r\nand functionality through an interactive digital experience.', 'bt/bt_sp_preview.jpg', 'DR Sound is a portable speaker concept designed around the idea of combining sound, functionality, and modern product design.', '3D-modelling, Motion Design\r\n', 'The main challenge was to develop a product design that balances appearance and functionality. The speaker needed to have its own visual character while keeping its form simple and practical for everyday use.', 'I explored the overall shape and proportions of the speaker, paying attention to its structure and individual components. Different visual elements, materials, and details were considered to create a consistent design direction.', 'The final concept brings together a clean exterior, carefully considered proportions, and distinctive design details. The speaker\'s components and internal structure were also considered as part of the overall design, helping communicate how the product is built and how its elements work together.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_form`
--
ALTER TABLE `contact_form`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`media_id`),
  ADD KEY `projects_id` (`projects_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_form`
--
ALTER TABLE `contact_form`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `media_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_ibfk_1` FOREIGN KEY (`projects_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
