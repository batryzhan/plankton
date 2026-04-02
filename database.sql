-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 02, 2026 at 02:56 PM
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
-- Database: `plankton`
--

-- --------------------------------------------------------

--
-- Table structure for table `ai_analysis`
--

CREATE TABLE `ai_analysis` (
  `id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `trajectory_score` int(11) DEFAULT NULL,
  `authenticity_score` int(11) DEFAULT NULL,
  `social_impact` varchar(50) DEFAULT NULL,
  `ai_logs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`ai_logs`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `candidate_name` varchar(255) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `essay` text DEFAULT NULL,
  `cv_filename` varchar(255) DEFAULT NULL,
  `score` decimal(3,1) DEFAULT NULL,
  `status` enum('PENDING','SHORTLISTED','REJECTED') DEFAULT 'PENDING',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `tag` varchar(100) DEFAULT NULL,
  `cv_file_path` varchar(255) DEFAULT NULL,
  `essay_text` text DEFAULT NULL,
  `status` enum('processing','pending','shortlisted','rejected','error') DEFAULT 'pending',
  `overall_score` decimal(3,1) DEFAULT 0.0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL,
  `essay` text DEFAULT NULL,
  `trajectory` varchar(255) DEFAULT NULL,
  `authenticity` varchar(50) DEFAULT NULL,
  `social_impact` text DEFAULT NULL,
  `score` decimal(3,1) DEFAULT NULL,
  `xai` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`xai`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `name`, `email`, `city`, `video_url`, `age`, `tag`, `cv_file_path`, `essay_text`, `status`, `overall_score`, `created_at`, `user_id`, `essay`, `trajectory`, `authenticity`, `social_impact`, `score`, `xai`) VALUES
(15, 'Felipe Fernandez', NULL, 'Chicago', 'uploads/videos/v_69ce183744bd1_1775114295.mp4', NULL, 'High Potential', NULL, NULL, 'rejected', 0.0, '2026-04-02 07:23:36', NULL, 'y journey as a maker is defined by the belief that engineering is not about the final product, but the relentless cycle of refinement. From my early experiments with wood and cardboard to designing competitive robotics for a world-stage platform, I have learned that \"failure\" is simply the most valuable data point in the design process.\n\nWhile leading the intake sub-team for FRC Team 1678, I faced a significant hurdle: our pneumatic systems were failing under stress. Instead of settling for a subpar fix, I dove into the mechanics of 4-bar linkages and motor-driven gearboxes. This required deep CAD modeling in Onshape to ensure our geometry was robust and modular. The result was a system that not only functioned but excelled, contributing to our top-five world ranking.\n\nBeyond competition, I am driven by the potential for engineering to solve global challenges. My \"Med-gami\" project allowed me to merge the art of origami with medical necessity, creating a splint that could be manufactured anywhere in the world with minimal resources. Whether I am wiring an ESP32-CAM to improve vehicle safety or soldering a complex circuit for an autonomous robot, my goal remains the same: to create functional, field-tested solutions that bridge the gap between theory and reality. I don\'t just want to build things; I want to build things that matter.', 'Aggressive Upward', '95', 'This candidate actively designs engineering solutions for global challenges, from accessible medical splints to vehicle safety systems, demonstrating a clear focus on collective good.', 9.2, '{\"logs\":[\"log: Forensic text analysis reveals varied sentence complexity and a natural cadence, marked by a critical initial typo (\'y journey\').\",\"log: High friction identified through detailed personal adversity (\'pneumatic systems failing\') and an external system error message (`[VIDEO: Upload failed...]`), strongly indicating human origin.\",\"log: Thesaurus scan confirms absence of common AI descriptors, with specific, domain-relevant terminology employed throughout the essay.\",\"log: Trajectory calculation evidences a steep growth from basic material exploration to world-stage competitive robotics and innovative medical device creation.\",\"log: Perplexity and burstiness appear high, with specific \'pling-points\' overriding minor grammatical polish that could otherwise suggest AI generation.\"],\"report\":\"Forensic analysis of the writing signature reveals high perplexity and burstiness, underpinned by specific, technical details and clear indicators of human imperfection, such as a prominent initial typo and a recorded video upload error. The score reflects exceptional authenticity, combined with a dramatically steep growth trajectory and a compelling commitment to solving collective problems through engineering innovation.\",\"authenticity\":95}'),
(16, 'Batyrzhan Amanbek', NULL, 'Қызылорда', 'uploads/videos/v_69ce1b3feb653_1775115071.mp4', NULL, 'Processing', NULL, NULL, 'processing', 0.0, '2026-04-02 07:31:11', NULL, 'My journey as a maker is defined by the belief that engineering is not about the final product, but the relentless cycle of refinement. From my early experiments with wood and cardboard to designing competitive robotics for a world-stage platform, I have learned that \"failure\" is simply the most valuable data point in the design process.\r\n\r\nWhile leading the intake sub-team for FRC Team 1678, I faced a significant hurdle: our pneumatic systems were failing under stress. Instead of settling for a subpar fix, I dove into the mechanics of 4-bar linkages and motor-driven gearboxes. This required deep CAD modeling in Onshape to ensure our geometry was robust and modular. The result was a system that not only functioned but excelled, contributing to our top-five world ranking.\r\n\r\nBeyond competition, I am driven by the potential for engineering to solve global challenges. My \"Med-gami\" project allowed me to merge the art of origami with medical necessity, creating a splint that could be manufactured anywhere in the world with minimal resources. Whether I am wiring an ESP32-CAM to improve vehicle safety or soldering a complex circuit for an autonomous robot, my goal remains the same: to create functional, field-tested solutions that bridge the gap between theory and reality. I don\'t just want to build things; I want to build things that matter.', 'Pending', '0', '', 0.0, '{}'),
(17, 'Батыржан Аманбек', NULL, 'Қызылорда', '', NULL, 'Processing', NULL, NULL, 'processing', 0.0, '2026-04-02 07:54:12', NULL, 'Engineering the Future: A Journey from Circuits to Intelligence\r\n\r\nThe bridge between a theoretical algorithm and a physical machine is where true innovation happens. As a 10th-grade student at the Bilim-Innovation Lyceum, I have dedicated my academic and personal life to mastering this intersection of hardware and software engineering. My journey is defined by a \"maker\" philosophy: I believe that technology reaches its highest potential when it is field-tested, autonomous, and capable of solving real-world challenges in rugged environments.\r\n\r\nMy technical foundation is built on the synergy of low-level programming and high-level artificial intelligence. While many developers focus solely on software, I have pursued a deeper understanding of the \"physical layer,\" mastering PCB design and long-range wireless protocols alongside frameworks like TensorFlow and OpenCV. This dual expertise allowed me to architect Zhailau AI, an AgriTech ecosystem where I engineered custom telemetry systems capable of stable 15km data transmission without any existing cellular infrastructure. By optimizing Computer Vision modules for animal identification on low-power hardware, I learned that true engineering efficiency comes from the delicate balance of hardware-software optimization.\r\n\r\nBeyond individual projects, I am committed to building the foundational data that will power the next generation of AI in Kazakhstan. I architected and published the Bitly9 Qazba-dataset, a repository of over 32,000 images on Kaggle, which serves as a cornerstone for AI-driven archaeological research. My work in these areas has been recognized at the highest levels, including winning 1st Place at the KazAtomProm Atomic Heart Hackathon, where I applied these skills to optimize uranium mining logistics.\r\n\r\nWhether I am conducting research and development at Korkyt Ata University or optimizing industrial ML pipelines at HubTech KZ, my goal remains constant: to push the boundaries of what autonomous systems can achieve. I am driven by the challenge of making machines more intelligent, more efficient, and more capable of operating in the most demanding conditions. For me, engineering is not just a career path—it is the lens through which I view and solve the problems of the future', 'Pending', '0', '', 0.0, '{}'),
(18, 'ehy', NULL, 'etb', 'uploads/videos/video_69ce22333ae8b_1775116851.mp4', 19, 'High Potential', NULL, NULL, 'pending', 0.0, '2026-04-02 08:01:01', NULL, 'My journey as a maker is defined by the belief that engineering is not about the final product, but the relentless cycle of refinement. From my early experiments with wood and cardboard to designing competitive robotics for a world-stage platform, I have learned that \"failure\" is simply the most valuable data point in the design process.\r\n\r\nWhile leading the intake sub-team for FRC Team 1678, I faced a significant hurdle: our pneumatic systems were failing under stress. Instead of settling for a subpar fix, I dove into the mechanics of 4-bar linkages and motor-driven gearboxes. This required deep CAD modeling in Onshape to ensure our geometry was robust and modular. The result was a system that not only functioned but excelled, contributing to our top-five world ranking.\r\n\r\nBeyond competition, I am driven by the potential for engineering to solve global challenges. My \"Med-gami\" project allowed me to merge the art of origami with medical necessity, creating a splint that could be manufactured anywhere in the world with minimal resources. Whether I am wiring an ESP32-CAM to improve vehicle safety or soldering a complex circuit for an autonomous robot, my goal remains the same: to create functional, field-tested solutions that bridge the gap between theory and reality. I don\'t just want to build things; I want to build things that matter.', 'Rapid & High Magnitude', '90', 'The candidate consistently seeks to apply engineering skills to real-world problems, from global health (Med-gami) to safety and competitive team success, indicating significant community ROI.', 9.2, '{\"logs\":[\"Specific mentions of \'FRC Team 1678\', \'Onshape\', \'top-five world ranking\', \'Med-gami\', and \'ESP32-CAM\' provide strong, granular evidence of human friction and lived experience, significantly boosting authenticity.\",\"The candidate demonstrates advanced technical aptitude, leadership in complex projects, and a clear, consistent drive to solve impactful challenges, indicating a steep growth slope and a high potential for contribution beyond self-interest.\"],\"report\":\"The essay exhibits strong human friction through specific project details and technical components, indicating genuine experience over AI-smoothness. This candidate possesses significant technical acumen, leadership skills, and a clear vision for high-impact engineering, marking them as exceptionally high potential.\"}'),
(19, 'erg', NULL, 'ere', '', NULL, '[Admitted]', NULL, NULL, 'pending', 0.0, '2026-04-02 08:05:29', NULL, 'My journey as a maker is defined by the belief that engineering is not about the final product, but the relentless cycle of refinement. From my early experiments with wood and cardboard to designing competitive robotics for a world-stage platform, I have learned that \"failure\" is simply the most valuable data point in the design process.\r\n\r\nWhile leading the intake sub-team for FRC Team 1678, I faced a significant hurdle: our pneumatic systems were failing under stress. Instead of settling for a subpar fix, I dove into the mechanics of 4-bar linkages and motor-driven gearboxes. This required deep CAD modeling in Onshape to ensure our geometry was robust and modular. The result was a system that not only functioned but excelled, contributing to our top-five world ranking.\r\n\r\nBeyond competition, I am driven by the potential for engineering to solve global challenges. My \"Med-gami\" project allowed me to merge the art of origami with medical necessity, creating a splint that could be manufactured anywhere in the world with minimal resources. Whether I am wiring an ESP32-CAM to improve vehicle safety or soldering a complex circuit for an autonomous robot, my goal remains the same: to create functional, field-tested solutions that bridge the gap between theory and reality. I don\'t just want to build things; I want to build things that matter.', 'High growth potential, poised for significant innovation and leadership.', '80', 'Demonstrates a strong commitment to leveraging engineering for global good, exemplified by the \'Med-gami\' project designed for resource-limited environments.', 9.3, '{\"logs\":[\"No identity contradictions found between provided NAME\\/CITY and essay narrative.\",\"Logic flow depicting technical progression from early experiments to competitive robotics and global challenge-solving projects is coherent and plausible.\"],\"report\":\"The candidate presents a compelling narrative of hands-on engineering, driven by a philosophy of continuous refinement and learning from \'failure\'. Strong technical skills are evident through detailed descriptions of competitive robotics (FRC Team 1678, CAD modeling, pneumatic systems) and innovative personal projects like \'Med-gami\' for global health. The essay effectively bridges theoretical knowledge with practical, field-tested solutions, highlighting a clear drive to create impactful technologies.\",\"mismatch_detected\":false}'),
(20, 'erg', NULL, 'erg', '', NULL, 'FRAUD', NULL, NULL, 'rejected', 0.0, '2026-04-02 08:13:54', NULL, 'My journey as a maker is defined by the belief that engineering is not about the final product, but the relentless cycle of refinement. From my early experiments with wood and cardboard to designing competitive robotics for a world-stage platform, I have learned that \"failure\" is simply the most valuable data point in the design process.\r\n\r\nWhile leading the intake sub-team for FRC Team 1678, I faced a significant hurdle: our pneumatic systems were failing under stress. Instead of settling for a subpar fix, I dove into the mechanics of 4-bar linkages and motor-driven gearboxes. This required deep CAD modeling in Onshape to ensure our geometry was robust and modular. The result was a system that not only functioned but excelled, contributing to our top-five world ranking.\r\n\r\nBeyond competition, I am driven by the potential for engineering to solve global challenges. My \"Med-gami\" project allowed me to merge the art of origami with medical necessity, creating a splint that could be manufactured anywhere in the world with minimal resources. Whether I am wiring an ESP32-CAM to improve vehicle safety or soldering a complex circuit for an autonomous robot, my goal remains the same: to create functional, field-tested solutions that bridge the gap between theory and reality. I don\'t just want to build things; I want to build things that matter.', 'The essay content describes an impressive growth t', '1', 'The essay content outlines a strong commitment to social impact through projects like \'Med-gami\' (creating accessible medical splints) and improving vehicle safety. This potential cannot be genuinely evaluated due to the overarching fraud detection.', 0.0, '{\"logs\":[\"Identity Audit: NAME \'erg\' identified as gibberish.\",\"Identity Audit: CITY \'erg\' identified as gibberish.\",\"Consistency Check: Essay content is highly professional and detailed, describing advanced engineering projects, competitive robotics experience (FRC Team 1678), CAD modeling, and innovative solutions (Med-gami).\",\"Fraud Detection: A profound mismatch exists between the gibberish identity metadata and the sophisticated, high-quality essay content. This discrepancy is a primary indicator of a FRAUD attempt or critical submission error.\"],\"report\":\"SYSTEM ALERT: Identity Mismatch. The name\\/city provided (\'erg\'\\/\'erg\') appears to be gibberish or does not match the essay narrative. Applicant data (NAME: \'erg\', CITY: \'erg\') appears to be gibberish or placeholder text and is entirely inconsistent with the professional and detailed essay content. This indicates a severe authenticity issue or potential fraud attempt.\"}'),
(21, 'erg', NULL, 'er', '', NULL, 'FRAUD', NULL, NULL, 'rejected', 0.0, '2026-04-02 08:18:09', NULL, 'My journey as a maker is defined by the belief that engineering is not about the final product, but the relentless cycle of refinement. From my early experiments with wood and cardboard to designing competitive robotics for a world-stage platform, I have learned that \"failure\" is simply the most valuable data point in the design process.\r\n\r\nWhile leading the intake sub-team for FRC Team 1678, I faced a significant hurdle: our pneumatic systems were failing under stress. Instead of settling for a subpar fix, I dove into the mechanics of 4-bar linkages and motor-driven gearboxes. This required deep CAD modeling in Onshape to ensure our geometry was robust and modular. The result was a system that not only functioned but excelled, contributing to our top-five world ranking.\r\n\r\nBeyond competition, I am driven by the potential for engineering to solve global challenges. My \"Med-gami\" project allowed me to merge the art of origami with medical necessity, creating a splint that could be manufactured anywhere in the world with minimal resources. Whether I am wiring an ESP32-CAM to improve vehicle safety or soldering a complex circuit for an autonomous robot, my goal remains the same: to create functional, field-tested solutions that bridge the gap between theory and reality. I don\'t just want to build things; I want to build things that matter', 'Exceptional. The essay demonstrates a clear and im', '0', 'High. The \'Med-gami\' project specifically highlights a commitment to solving global challenges with minimal resources, and the applicant expresses a clear desire to \'build things that matter\' for societal benefit.', 0.0, '{\"logs\":[\"Logic Step 1: Detected gibberish in NAME (\'erg\') and CITY (\'er\').\",\"Logic Step 2: Identified a profound discrepancy between the fraudulent-looking personal metadata and the professional, detailed, and technically proficient essay content.\",\"Logic Step 3: Concluded that the application represents a FRAUD ATTEMPT due to this critical inconsistency, leading to immediate rejection.\",\"Logic Step 4: Assigned \'consistency_pass\' as FALSE and \'authenticity\' as 0 due to the fraudulent identity.\"],\"report\":\"SYSTEM ALERT: Identity Mismatch. The name\\/city provided (\'erg\'\\/\'er\') appears to be gibberish or does not match the essay narrative. Applicant\'s name (\'erg\') and city (\'er\') are clearly gibberish, indicating a severe identity inconsistency. This blatant mismatch with the highly professional and detailed essay content is a strong indicator of a fraudulent attempt.\"}'),
(22, 'Batyrzhan Amanbek', NULL, 'Kyzylorda', '', NULL, 'High Potential', NULL, NULL, 'pending', 0.0, '2026-04-02 12:29:27', NULL, 'In second grade, I saw a robot move for the first time. I could not stop thinking about only one thing: how can a simple motor become something so amazing? That is the only thing I thought about, and it changed my life.\r\nSo, from that day, I learned everything I could about programming, electronics, and artificial intelligence. I did not want only to know how things work. I wanted to create things that can really help people. One day, my father told me something that I will remember forever. He said, \"We can lose 1 million tenge. Why? Because of one lost horse. One animal. One mistake.\" That really hit me. I looked around, and I saw that it is not only about us. There are thousands of farmers who face the same fear every day. They work really hard, and one lost animal can destroy everything. That is how Zhailau AI was born. I thought, \"What if I can fix it?\" I made a smart system for tracking animals, and it does not need internet or mobile signal. Why? Because, honestly, sometimes there is neither internet nor mobile signal out on the steppe. It was not easy, though. I had to spend hundreds of hours learning, testing, and failing. But I did not give up, because I know that the problem is real. Recently, there was a semifinal of the startup battle \"Digital Qazaqstan.\" My project, Zhailau AI, took part. But I could not attend. I had been really sick with painful ulcers all over my body. Anyway, without me, my project took 3rd place. We lost only by 4 points to the first place. It hurt, though. But it also told me that my idea is real, and it is strong.\r\nAnd I didn’t stop there. After the contest, I continued to push myself even harder. I developed my project, Zhailau AI, in pilot mode—and now I have 2 real clients. I know it’s not a lot. But it’s enormous to me. It means that a real farmer is using something that I created with my own two hands. It means that the problem my father described is really being solved. There’s no way to describe this feeling—just know it’s better than any award.\r\nNow I want to do more. I want to make sure that Zhailau AI is not stuck at 2 clients. I want it to become a real startup that changes thousands of farmers in Central Asia. But to do that, I need to become a better researcher and a better engineer.\r\nThis is exactly why I want to join the ISSAI Summer Research Program. I want to learn from people who have turned their ideas into real impact. I am ready to work hard, to ask difficult questions, and to take my project to the next level.\r\nI began with one simple question in second grade. Now I have 2 clients, hundreds of hours of work, and many more questions to come—and I am excited to learn the answers.', 'Exceptional. Starting from a childhood curiosity i', '92', 'Very high. Zhailau AI directly addresses a critical economic vulnerability for thousands of farmers in Central Asia by preventing significant financial losses due to lost livestock. The project is tailored to the specific infrastructure limitations of the', 9.5, '{\"logs\":[\"Identity and location (Batyrzhan Amanbek, Kyzylorda) are valid and align perfectly with essay content, including specific cultural and regional references (tenge, steppe, Digital Qazaqstan).\",\"Essay demonstrates high authenticity through personal anecdotes (second grade robot, father\'s quote, personal illness during competition), specific cultural context, and a genuine, slightly imperfect but impactful narrative voice, indicating human authorship.\",\"Applicant\'s journey from early curiosity to self-taught expertise, problem identification, solution development (Zhailau AI), competitive validation (startup battle 3rd place), and commercialization (2 real clients) showcases an exceptional growth slope.\",\"The project directly addresses a significant social and economic problem for local farmers, providing tangible solutions to prevent economic losses, thus demonstrating high social impact.\"],\"report\":\"This application from Batyrzhan Amanbek presents a compelling and highly authentic narrative. The \'consistency_pass\' is confirmed as both the name and city are valid and align seamlessly with the essay\'s rich cultural and regional context, including mentions of \'tenge\', \'steppe\', and the \'Digital Qazaqstan\' startup battle. The authenticity score is exceptionally high (92\\/100), primarily due to deeply personal and \'friction-rich\' details such as the specific illness that prevented attendance at the startup battle, the father\'s poignant quote about losing a horse, and the humble yet profound satisfaction of having \'2 real clients.\' These elements strongly indicate a human author rather than an AI. The growth slope is outstanding. Batyrzhan demonstrates a remarkable journey from a childhood fascination with robotics to independently developing a technically sound solution (Zhailau AI) for a critical real-world problem. The progression from self-learning to competitive success (3rd place, 4 points shy of 1st) and, crucially, to securing actual clients, showcases rare initiative, perseverance, and execution capabilities. The social impact is profound, directly addressing economic instability for thousands of farmers by preventing livestock loss, particularly noteworthy given the solution\'s adaptation to challenging conditions (no internet on the steppe). Batyrzhan\'s clear articulation of future goals\\u2014scaling Zhailau AI and seeking further knowledge at ISSAI\\u2014further solidifies the \'High Potential\' tag. This applicant exhibits a rare blend of technical aptitude, entrepreneurial drive, and genuine commitment to social good.\"}');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'recruiter',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(11, 'admin', 'admin@plankton.com', '$2y$10$AKdCPmmGG.17bBlVaPq.QOLWKu/2VSYUo2JaSm9tuex.y2dljRTxC', 'ADMIN', '2026-03-28 14:18:51'),
(21, 'Batyrzhan Amanbek', 'batryzhan@plankton.com', '$2y$10$M991R/F7g584oWrulN5VmOYNEnMl2FVxdT3.Hrhe00mGHkesDumoy', 'recruiter', '2026-04-02 07:02:59'),
(22, 'Felipe Fernandez', 'felipe@plankton.com', '$2y$10$wI3htTbWarWl5QaHvyCvPuBVWB9IsfPhTkHpctFKHV8m.Heh5Jkzu', 'recruiter', '2026-04-02 07:15:20'),
(23, 'Батыржан Аманбек', 'batyrpc@gmail.com', '$2y$10$GUE9iuTwkwMcv6lwgjaN9u0dBzGFStOIKtDgx5PYhA4yBo8PYj6zm', 'recruiter', '2026-04-02 07:51:58'),
(24, 'ehy', 'ehy@gmail.com', '$2y$10$fPe.KcKwIQBFuPam3JHF3.aBJV10Esf6fagMMokHIgo8h4xHpfxaS', 'recruiter', '2026-04-02 08:00:12'),
(25, 'erg', 'evtrt@gmail.com', '$2y$10$nriiv4m8ntuaYXqLhOVK6OByk.q7jNuvev1b4tQPl2VHtdrNZ9Z6e', 'recruiter', '2026-04-02 08:04:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ai_analysis`
--
ALTER TABLE `ai_analysis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `candidate_id` (`candidate_id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ai_analysis`
--
ALTER TABLE `ai_analysis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ai_analysis`
--
ALTER TABLE `ai_analysis`
  ADD CONSTRAINT `ai_analysis_ibfk_1` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
