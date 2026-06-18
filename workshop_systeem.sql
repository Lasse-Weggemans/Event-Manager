-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 18 jun 2026 om 12:17
-- Serverversie: 10.4.32-MariaDB
-- PHP-versie: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `workshop_systeem`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `workshop_id` int(11) NOT NULL,
  `student_number` varchar(20) NOT NULL,
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Gegevens worden geëxporteerd voor tabel `enrollments`
--

INSERT INTO `enrollments` (`id`, `workshop_id`, `student_number`, `enrolled_at`) VALUES
(22, 13, '95369', '2026-02-24 13:21:48'),
(24, 14, '95369', '2026-02-25 10:55:37'),
(25, 16, '95369', '2026-02-25 11:18:08');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `studentNumber` varchar(20) NOT NULL,
  `fullName` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `education` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Gegevens worden geëxporteerd voor tabel `students`
--

INSERT INTO `students` (`id`, `studentNumber`, `fullName`, `email`, `education`, `password`, `created_at`) VALUES
(1, '12345', 'Test Leerling', '12345@ter-aa.nl', 'Mediavormgeving', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-02-09 17:40:31'),
(2, '95369', 'Jens van den Heuvel', '95369@ter-aa.nl', 'software developer', '$2y$10$JD4vqI2d0MRoVJw3H4KDj.16jQks9ok09pjbOnufg1qWnrouEMB96', '2026-02-09 17:49:13');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `workshops`
--

CREATE TABLE `workshops` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `teacher` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `time` varchar(50) NOT NULL,
  `end_time` time DEFAULT NULL,
  `location` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `capacity` int(11) NOT NULL DEFAULT 20,
  `category` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `round` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Gegevens worden geëxporteerd voor tabel `workshops`
--

INSERT INTO `workshops` (`id`, `title`, `teacher`, `date`, `time`, `end_time`, `location`, `description`, `capacity`, `category`, `created_at`, `round`) VALUES
(13, 'Ict les', 'Jens', '2026-02-27', '10:00 - 12:00', NULL, '1.32', 'e', 17, 'Algemeen', '2026-02-24 13:21:34', 1),
(14, 'Geschiedenis van jens', 'Jens van den Heuvel', '2026-02-27', '12:00 - 14:00', NULL, '1.32', 'dit is de beschrijving', 17, 'Algemeen', '2026-02-25 10:07:38', 1),
(15, 'breien', 'dick', '2026-02-27', '10:00 - 12:00', NULL, '1.33', 'de tekst', 17, 'Algemeen', '2026-02-25 10:18:01', 1),
(16, 'qe', 'eqe', '1997-01-01', '12:00 - 14:00', NULL, '1.32', 'e', 17, 'Algemeen', '2026-02-25 10:47:49', 1),
(23, 'qe (Kopie)', 'eqe', '1997-01-01', '12:00', '14:00:00', '1.32', 'e', 17, 'Algemeen', '2026-02-25 13:00:10', 1),
(24, 'qe (Kopie)', 'eqe', '1997-01-01', '16:00', '18:00:00', '1.32', 'e', 17, 'Algemeen', '2026-02-25 13:03:41', 1),
(25, 'qe (Kopie)', 'eqe', '1997-01-01', '18:00', '20:00:00', '1.32', 'e', 17, 'Algemeen', '2026-02-25 13:06:46', 1),
(26, 'qe (Kopie)', 'eqe', '1997-01-01', '07:00', '09:00:00', '1.32', 'e', 17, 'Algemeen', '2026-02-25 13:07:46', 1),
(27, 'qe (Kopie) (Kopie)', 'eqe', '2027-01-01', '14:00', '16:00:00', '1.32', 'e', 17, 'Algemeen', '2026-02-25 13:17:01', 1);

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_enrollment` (`workshop_id`,`student_number`),
  ADD KEY `idx_workshop` (`workshop_id`),
  ADD KEY `idx_student` (`student_number`);

--
-- Indexen voor tabel `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `studentNumber` (`studentNumber`),
  ADD KEY `idx_student_number` (`studentNumber`);

--
-- Indexen voor tabel `workshops`
--
ALTER TABLE `workshops`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_date` (`date`),
  ADD KEY `idx_category` (`category`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT voor een tabel `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT voor een tabel `workshops`
--
ALTER TABLE `workshops`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Beperkingen voor geëxporteerde tabellen
--

--
-- Beperkingen voor tabel `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`workshop_id`) REFERENCES `workshops` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`student_number`) REFERENCES `students` (`studentNumber`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
