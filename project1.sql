-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2021 at 06:24 PM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 8.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project1`
--

-- --------------------------------------------------------

--
-- Table structure for table `grupe`
--

CREATE TABLE `grupe` (
  `id` int(10) UNSIGNED NOT NULL,
  `naziv_grupe` varchar(255) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `grupe`
--

INSERT INTO `grupe` (`id`, `naziv_grupe`) VALUES
(2, 'hirurgija'),
(3, 'pedijatrija'),
(4, 'ortopedija'),
(5, 'transfuzija');

-- --------------------------------------------------------

--
-- Table structure for table `komentari`
--

CREATE TABLE `komentari` (
  `id` int(10) UNSIGNED NOT NULL,
  `sadrzaj` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `korisnik_id` int(10) UNSIGNED DEFAULT NULL,
  `vreme` timestamp NOT NULL DEFAULT current_timestamp(),
  `zadatak_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `komentari`
--

INSERT INTO `komentari` (`id`, `sadrzaj`, `korisnik_id`, `vreme`, `zadatak_id`) VALUES
(1, 'Hvala svima koji su ucestvovali u ovoj dobrotvornoj akciji.', 1, '2021-11-02 13:04:47', 4),
(2, 'Strucnost i obrazovanje doktora daju najbolje rezultate', 2, '2021-11-02 13:16:30', 3),
(4, 'Vrlo prijatno osoblje na snimanju kolena\r\n', 3, '2021-11-02 13:40:39', 2);

-- --------------------------------------------------------

--
-- Table structure for table `korisnici`
--

CREATE TABLE `korisnici` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `ime_prezime` varchar(80) COLLATE utf8_unicode_ci NOT NULL,
  `telefon` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `datum_rodjenja` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `uloga_id` int(10) UNSIGNED DEFAULT NULL,
  `zadatak_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `korisnici`
--

INSERT INTO `korisnici` (`id`, `username`, `password`, `email`, `ime_prezime`, `telefon`, `datum_rodjenja`, `uloga_id`, `zadatak_id`) VALUES
(1, 'jovana', '86ee83c05bc2b454a08ba5c0d3e04c15c80c9306275ef538e4ca55c358b4f4abf8c273f742cf8a56d6ab5cda768e1d75643c2f0a25f59223eaa34b86e47c6f39', 'jovana.jovana@gmail.com', 'Jovana Vitic', '1234', '20.01.2000', 2, 4),
(2, 'administrator', 'c7ad44cbad762a5da0a452f9e854fdc1e0e7a52a38015f23f3eab1d80b931dd472634dfac71cd34ebc35d16ab7fb8a90c81f975113d6c7538dc69dd8de9077ec', 'admin.admin@gmail.com', 'Admin Admin', '35454', '1.03.1988', 1, 3),
(3, 'Aleksandra Izvrsilac', 'bb8a78f82f4d856bd0cac90d2e62feee0b375980c833cf29dfcb0cb49a52d6a51bdfa73fad101a5caff98ac974bf5b8c0fac43f78112558ed3ae029a345998b6', 'aleks.aleks@gmail.com', 'Aleksandra Vitic', '456789', '20.01.2000', 3, 2),
(5, 'luka', '35c5a8409e42386fd692d5ab1d1edc161939471b0aab88c8e47a6bbf3deffac813eb6a0c58531e7961556798de07cbb83becd3f168d90e35d9c313b5ff99898e', 'luka.luka@gmail.com', 'Luka Luka', '890764', '04.06.1994', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `uloge`
--

CREATE TABLE `uloge` (
  `id` int(10) UNSIGNED NOT NULL,
  `naziv` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `prioritet` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `uloge`
--

INSERT INTO `uloge` (`id`, `naziv`, `prioritet`) VALUES
(1, 'admin', 1),
(2, 'rukovodioc', 2),
(3, 'izvrsilac', 3),
(4, 'upravnik', 4),
(5, 'direktor bolnice', 5);

-- --------------------------------------------------------

--
-- Table structure for table `zadaci`
--

CREATE TABLE `zadaci` (
  `id` int(10) UNSIGNED NOT NULL,
  `naslov` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `opis` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `prioritet_z` int(11) NOT NULL,
  `grupa_zadataka_id` int(10) UNSIGNED DEFAULT NULL,
  `slika` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `zadaci`
--

INSERT INTO `zadaci` (`id`, `naslov`, `opis`, `prioritet_z`, `grupa_zadataka_id`, `slika`) VALUES
(2, 'Pregled', 'Rendgenski snimak kolena', 2, 4, 'slike/koleno.jpg'),
(3, 'Operacija', 'Operacija ramena', 1, 2, 'slike/rame.png'),
(4, 'Davaoc krvi', 'Dobrovoljno davanje krvi nulte krvne grupe', 1, 5, 'slike/davalac.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `grupe`
--
ALTER TABLE `grupe`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `komentari`
--
ALTER TABLE `komentari`
  ADD PRIMARY KEY (`id`),
  ADD KEY `korisnik_id` (`korisnik_id`),
  ADD KEY `zadatak_id` (`zadatak_id`);

--
-- Indexes for table `korisnici`
--
ALTER TABLE `korisnici`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `uloga_id` (`uloga_id`),
  ADD KEY `zadatak_id` (`zadatak_id`);

--
-- Indexes for table `uloge`
--
ALTER TABLE `uloge`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `zadaci`
--
ALTER TABLE `zadaci`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grupa_zadataka_id` (`grupa_zadataka_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `grupe`
--
ALTER TABLE `grupe`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `komentari`
--
ALTER TABLE `komentari`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `korisnici`
--
ALTER TABLE `korisnici`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `uloge`
--
ALTER TABLE `uloge`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `zadaci`
--
ALTER TABLE `zadaci`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `komentari`
--
ALTER TABLE `komentari`
  ADD CONSTRAINT `komentari_ibfk_1` FOREIGN KEY (`korisnik_id`) REFERENCES `korisnici` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `komentari_ibfk_2` FOREIGN KEY (`zadatak_id`) REFERENCES `zadaci` (`id`);

--
-- Constraints for table `korisnici`
--
ALTER TABLE `korisnici`
  ADD CONSTRAINT `korisnici_ibfk_1` FOREIGN KEY (`uloga_id`) REFERENCES `uloge` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `korisnici_ibfk_2` FOREIGN KEY (`zadatak_id`) REFERENCES `zadaci` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `zadaci`
--
ALTER TABLE `zadaci`
  ADD CONSTRAINT `zadaci_ibfk_1` FOREIGN KEY (`grupa_zadataka_id`) REFERENCES `grupe` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
