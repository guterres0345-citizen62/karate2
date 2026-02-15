-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Feb 2026 pada 00.20
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `karate`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','dashboard') DEFAULT 'dashboard',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `atleta`
--

CREATE TABLE `atleta` (
  `id_atleta` int(11) NOT NULL,
  `naran_atleta` varchar(100) NOT NULL,
  `sexu` enum('Mane','Feto') NOT NULL,
  `loron_moris` varchar(50) DEFAULT NULL,
  `kg_kilo` decimal(5,2) DEFAULT NULL,
  `no_telefone` varchar(20) DEFAULT NULL,
  `munisipiu` varchar(50) NOT NULL,
  `id_dojo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `atleta`
--

INSERT INTO `atleta` (`id_atleta`, `naran_atleta`, `sexu`, `loron_moris`, `kg_kilo`, `no_telefone`, `munisipiu`, `id_dojo`) VALUES
(1, 'Joao da Costa', 'Mane', '1998-05-15', 68.50, '77234567', 'Dili', 1),
(2, 'Maria de Jesus', 'Feto', '2000-08-22', 55.20, '77234568', 'Dili', 1),
(3, 'Antonio Freitas', 'Mane', '1999-03-10', 72.30, '77234569', 'Dili', 2),
(4, 'Ana Martins', 'Feto', '2001-11-05', 58.70, '77234570', 'Dili', 2),
(5, 'Carlos Soares', 'Mane', '1997-12-18', 75.80, '77234571', 'Dili', 3),
(6, 'Sofia Mendes', 'Feto', '2002-06-30', 53.40, '77234572', 'Dili', 3),
(7, 'Paulo Oliveira', 'Mane', '1998-09-14', 70.10, '77234573', 'Dili', 4),
(8, 'Teresa Fernandes', 'Feto', '2000-02-25', 56.90, '77234574', 'Dili', 4),
(9, 'Luis Goncalves', 'Mane', '1999-07-08', 73.60, '77234575', 'Dili', 5),
(10, 'Cristina Santos', 'Feto', '2001-04-12', 54.20, '77234576', 'Dili', 5),
(11, 'Rui Carvalho', 'Mane', '1996-10-03', 76.40, '77234577', 'Baucau', 11),
(12, 'Helena Rodrigues', 'Feto', '2003-01-20', 52.80, '77234578', 'Baucau', 11),
(13, 'Fernando Alves', 'Mane', '1998-08-17', 69.70, '77234579', 'Viqueque', 13),
(14, 'Patricia Sousa', 'Feto', '2000-12-09', 57.30, '77234580', 'Viqueque', 13),
(15, 'Jorge Ferreira', 'Mane', '1997-05-24', 74.20, '77234581', 'Ainaro', 16),
(16, 'Sandra Pinto', 'Feto', '2002-03-15', 55.60, '77234582', 'Bobonaro', 18),
(17, 'Miguel Ribeiro', 'Mane', '1999-11-28', 71.90, '77234583', 'Cova Lima', 19),
(18, 'Diana Monteiro', 'Feto', '2001-07-04', 53.10, '77234584', 'Cova Lima', 19),
(19, 'Ricardo Teixeira', 'Mane', '1998-02-11', 67.80, '77234585', 'Aileu', 21),
(20, 'Catarina Neves', 'Feto', '2000-09-06', 58.40, '77234586', 'Liquica', 22),
(21, 'Eduardo Coelho', 'Mane', '1997-04-19', 72.70, '77234587', 'Liquica', 23),
(22, 'Lucia Machado', 'Feto', '2002-10-23', 56.20, '77234588', 'Ermera', 24),
(23, 'Vitor Barbosa', 'Mane', '1999-01-16', 75.50, '77234589', 'Ermera', 25),
(24, 'Ines Tavares', 'Feto', '2001-06-08', 54.90, '77234590', 'Manatuto', 26),
(25, 'Hugo Rocha', 'Mane', '1998-03-29', 70.30, '77234591', 'Manatuto', 27),
(26, 'Marta Pires', 'Feto', '2000-12-14', 57.60, '77234592', 'Lautem', 28),
(27, 'Samuel Nunes', 'Mane', '1997-07-21', 73.80, '77234593', 'Lautem', 29),
(28, 'Raquel Lima', 'Feto', '2002-02-03', 55.10, '77234594', 'Bobonaro', 30),
(29, 'Bruno Martins', 'Mane', '1999-08-26', 68.90, '77234595', 'Bobonaro', 31),
(30, 'Tania Silva', 'Feto', '2001-05-17', 56.70, '77234596', 'Oecusse', 32),
(31, 'Nuno Costa', 'Mane', '1998-11-09', 74.60, '77234597', 'Oecusse', 33),
(32, 'Vera Sousa', 'Feto', '2000-04-02', 53.80, '77234598', 'Oecusse', 34),
(33, 'Gilberto Fernandes', 'Mane', '1997-09-25', 71.20, '77234599', 'Ermera', 35),
(34, 'Rosa Oliveira', 'Feto', '2002-01-18', 57.40, '77234600', 'Ermera', 36),
(35, 'Armando Santos', 'Mane', '1999-06-11', 69.80, '77234601', 'Ermera', 37),
(36, 'Claudia Pereira', 'Feto', '2001-03-04', 55.30, '77234602', 'Ermera', 38),
(37, 'Wilson Almeida', 'Mane', '1998-10-27', 72.10, '77234603', 'Dili', 39),
(38, 'Adriana Correia', 'Feto', '2000-07-20', 54.50, '77234604', 'Liquica', 40),
(39, 'Filipe Lopes', 'Mane', '1997-02-13', 76.30, '77234605', 'Dili', 41),
(40, 'Sonia Mendes', 'Feto', '2002-08-06', 56.80, '77234606', 'Dili', 42),
(41, 'Rafael Silva', 'Mane', '1999-12-29', 70.70, '77234607', 'Manufahi', 43),
(42, 'Daniela Costa', 'Feto', '2001-09-22', 53.90, '77234608', 'Manufahi', 44),
(43, 'Gabriel Sousa', 'Mane', '1998-04-15', 73.40, '77234609', 'Manufahi', 45),
(44, 'Leonor Fernandes', 'Feto', '2000-11-08', 57.10, '77234610', 'Manufahi', 46),
(45, 'Humberto Oliveira', 'Mane', '1997-06-01', 75.20, '77234611', 'Manufahi', 47),
(46, 'Carla Santos', 'Feto', '2002-01-24', 54.70, '77234612', 'Manatuto', 48),
(47, 'Alexandre Pereira', 'Mane', '1999-10-17', 68.40, '77234613', 'Manatuto', 49),
(48, 'Tatiana Alves', 'Feto', '2001-05-10', 58.20, '77234614', 'Manatuto', 50),
(49, 'Pedro Mendonca', 'Mane', '1998-12-03', 71.60, '77234615', 'Dili', 1),
(50, 'Liliana Castro', 'Feto', '2000-07-26', 55.90, '77234616', 'Dili', 2),
(51, 'Antoni', 'Mane', '2005-02-09', 70.00, '77234567', 'BAucau', 11),
(58, 'koko', 'Mane', '17-09-2009', 75.00, '77234569', 'Aileu', 23);

-- --------------------------------------------------------

--
-- Struktur dari tabel `competisaun`
--

CREATE TABLE `competisaun` (
  `id_competisaun` int(11) NOT NULL,
  `naran_competisaun` varchar(100) NOT NULL,
  `loron_competisaun` varchar(50) DEFAULT NULL,
  `fatin_competisaun` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `competisaun`
--

INSERT INTO `competisaun` (`id_competisaun`, `naran_competisaun`, `loron_competisaun`, `fatin_competisaun`) VALUES
(1, 'Campeonato Nacional Karate 2023', '2023-03-25', 'Pavilhao Municipal, Dili'),
(2, 'Torneio de Abertura Dili', '2023-04-08', 'Dojo Central Dili'),
(3, 'Competicao Baucau Open', '2023-04-22', 'Ginasio Municipal Baucau'),
(4, 'Copa Viqueque', '2023-05-06', 'Centro Desportivo Viqueque'),
(5, 'Torneio Juvenil Manufahi', '2023-05-20', 'Pavilhao Same'),
(6, 'Ainaro Championship', '2023-06-03', 'Dojo Ainaro'),
(7, 'Maliana Karate Cup', '2023-06-17', 'Ginasio Maliana'),
(8, 'Suai Open Tournament', '2023-07-01', 'Centro Suai'),
(9, 'Aileu Martial Arts Fest', '2023-07-15', 'Pavilhao Aileu'),
(10, 'Liquica Championship', '2023-07-29', 'Dojo Liquica'),
(11, 'Ermera Karate Open', '2023-08-12', 'Ginasio Gleno'),
(12, 'Manatuto Tournament', '2023-08-26', 'Centro Manatuto'),
(13, 'Lospalos Cup', '2023-09-09', 'Dojo Lospalos'),
(14, 'Bobonaro Championship', '2023-09-23', 'Pavilhao Bobonaro'),
(15, 'Oecusse Open', '2023-10-07', 'Ginasio Pante Macassar'),
(16, 'Torneio Feminino Nacional', '2023-10-21', 'Pavilhao Municipal, Dili'),
(17, 'Campeonato Juvenil', '2023-11-04', 'Dojo Central Dili'),
(18, 'Copa Natalicia', '2023-11-18', 'Ginasio Municipal Baucau'),
(19, 'Torneio Fim de Ano', '2023-12-02', 'Centro Desportivo Viqueque'),
(20, 'Abertura Temporada 2024', '2024-01-13', 'Pavilhao Same'),
(21, 'Dili International Open', '2024-01-27', 'Pavilhao Municipal, Dili'),
(22, 'Baucau Championship', '2024-02-10', 'Ginasio Municipal Baucau'),
(23, 'Viqueque Cup', '2024-02-24', 'Centro Desportivo Viqueque'),
(24, 'Manufahi Open', '2024-03-09', 'Pavilhao Same'),
(25, 'Ainaro Tournament', '2024-03-23', 'Dojo Ainaro'),
(26, 'Cova Lima Championship', '2024-04-06', 'Centro Suai'),
(27, 'Aileu Cup', '2024-04-20', 'Pavilhao Aileu'),
(28, 'Liquica Open', '2024-05-04', 'Dojo Liquica'),
(29, 'Ermera Championship', '2024-05-18', 'Ginasio Gleno'),
(30, 'Manatuto Cup', '2024-06-01', 'Centro Manatuto'),
(31, 'Lautem Open', '2024-06-15', 'Dojo Lospalos'),
(32, 'Bobonaro Tournament', '2024-06-29', 'Pavilhao Bobonaro'),
(33, 'Oecusse Championship', '2024-07-13', 'Ginasio Pante Macassar'),
(34, 'Torneio Nacional Kata', '2024-07-27', 'Pavilhao Municipal, Dili'),
(35, 'Campeonato Kumite', '2024-08-10', 'Dojo Central Dili'),
(36, 'Competicao Juvenil', '2024-08-24', 'Ginasio Municipal Baucau'),
(37, 'Torneio Outubro', '2024-09-07', 'Centro Desportivo Viqueque'),
(38, 'Copa Independencia', '2024-09-21', 'Pavilhao Same'),
(39, 'Dili Open Championship', '2024-10-05', 'Pavilhao Municipal, Dili'),
(40, 'Baucau Cup', '2024-10-19', 'Ginasio Municipal Baucau'),
(41, 'Viqueque Championship', '2024-11-02', 'Centro Desportivo Viqueque'),
(42, 'Manufahi Tournament', '2024-11-16', 'Pavilhao Same'),
(43, 'Ainaro Open', '2024-11-30', 'Dojo Ainaro'),
(44, 'Cova Lima Cup', '2024-12-14', 'Centro Suai'),
(45, 'Aileu Championship', '2024-12-28', 'Pavilhao Aileu'),
(46, 'Liquica Tournament', '2025-01-11', 'Dojo Liquica'),
(47, 'Ermera Open', '2025-01-25', 'Ginasio Gleno'),
(48, 'Manatuto Championship', '2025-02-08', 'Centro Manatuto'),
(49, 'Lautem Tournament', '2025-02-22', 'Dojo Lospalos'),
(50, 'Campeonato Nacional Karate 2025', '2025-03-08', 'Pavilhao Municipal, Dili');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dojo`
--

CREATE TABLE `dojo` (
  `id_dojo` int(11) NOT NULL,
  `naran_dojo` varchar(100) NOT NULL,
  `fatin_dojo` varchar(150) DEFAULT NULL,
  `naran_treinador` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dojo`
--

INSERT INTO `dojo` (`id_dojo`, `naran_dojo`, `fatin_dojo`, `naran_treinador`) VALUES
(1, 'Dojo Central Dili', 'Rua Jacinto Candido, Dili', 'Mario Silva'),
(2, 'Dojo Bairopite', 'Bairopite, Dili', 'Ana Martins'),
(3, 'Dojo Becora', 'Becora, Dili', 'Carlos Soares'),
(4, 'Dojo Taibesi', 'Taibesi, Dili', 'Maria Freitas'),
(5, 'Dojo Comoro', 'Comoro, Dili', 'Joao Pereira'),
(6, 'Dojo Balide', 'Balide, Dili', 'Sofia Mendes'),
(7, 'Dojo Vila Verde', 'Vila Verde, Dili', 'Antonio Lopes'),
(8, 'Dojo Bidau', 'Bidau, Dili', 'Teresa Fernandes'),
(9, 'Dojo Cristo Rei', 'Cristo Rei, Dili', 'Paulo Oliveira'),
(10, 'Dojo Metiaut', 'Metiaut, Dili', 'Cristina Santos'),
(11, 'Dojo Baucau Central', 'Rua Municipal, Baucau', 'Luis Goncalves'),
(12, 'Dojo Venilale', 'Venilale, Baucau', 'Isabel Costa'),
(13, 'Dojo Viqueque', 'Centro Vila, Viqueque', 'Rui Carvalho'),
(14, 'Dojo Uatolari', 'Uatolari, Viqueque', 'Helena Rodrigues'),
(15, 'Dojo Same', 'Same, Manufahi', 'Fernando Alves'),
(16, 'Dojo Ainaro', 'Ainaro Vila', 'Patricia Sousa'),
(17, 'Dojo Maubisse', 'Maubisse, Ainaro', 'Jorge Ferreira'),
(18, 'Dojo Maliana', 'Maliana Centro', 'Sandra Pinto'),
(19, 'Dojo Suai', 'Suai, Cova Lima', 'Miguel Ribeiro'),
(20, 'Dojo Tilomar', 'Tilomar, Cova Lima', 'Diana Monteiro'),
(21, 'Dojo Aileu', 'Aileu Vila', 'Ricardo Teixeira'),
(22, 'Dojo Liquica', 'Liquica Centro', 'Catarina Neves'),
(23, 'Dojo Bazartete', 'Bazartete, Liquica', 'Eduardo Coelho'),
(24, 'Dojo Ermera', 'Ermera Vila', 'Lucia Machado'),
(25, 'Dojo Gleno', 'Gleno, Ermera', 'Vitor Barbosa'),
(26, 'Dojo Manatuto', 'Manatuto Centro', 'Ines Tavares'),
(27, 'Dojo Laclubar', 'Laclubar, Manatuto', 'Hugo Rocha'),
(28, 'Dojo Lospalos', 'Lospalos, Lautem', 'Marta Pires'),
(29, 'Dojo Tutuala', 'Tutuala, Lautem', 'Samuel Nunes'),
(30, 'Dojo Bobonaro', 'Bobonaro Vila', 'Raquel Lima'),
(31, 'Dojo Cailaco', 'Cailaco, Bobonaro', 'Bruno Martins'),
(32, 'Dojo Oecusse', 'Oecusse Vila', 'Tania Silva'),
(33, 'Dojo Pante Macassar', 'Pante Macassar, Oecusse', 'Nuno Costa'),
(34, 'Dojo Nitibe', 'Nitibe, Oecusse', 'Vera Sousa'),
(35, 'Dojo Atsabe', 'Atsabe, Ermera', 'Gilberto Fernandes'),
(36, 'Dojo Hatulia', 'Hatulia, Ermera', 'Rosa Oliveira'),
(37, 'Dojo Letefoho', 'Letefoho, Ermera', 'Armando Santos'),
(38, 'Dojo Railaco', 'Railaco, Ermera', 'Claudia Pereira'),
(39, 'Dojo Hera', 'Hera, Dili', 'Wilson Almeida'),
(40, 'Dojo Tibar', 'Tibar, Liquica', 'Adriana Correia'),
(41, 'Dojo Dare', 'Dare, Dili', 'Filipe Lopes'),
(42, 'Dojo Metinaro', 'Metinaro, Dili', 'Sonia Mendes'),
(43, 'Dojo Manufahi', 'Manufahi Centro', 'Rafael Silva'),
(44, 'Dojo Alas', 'Alas, Manufahi', 'Daniela Costa'),
(45, 'Dojo Fatuberliu', 'Fatuberliu, Manufahi', 'Gabriel Sousa'),
(46, 'Dojo Turiscai', 'Turiscai, Manufahi', 'Leonor Fernandes'),
(47, 'Dojo Natarbora', 'Natarbora, Manufahi', 'Humberto Oliveira'),
(48, 'Dojo Laleia', 'Laleia, Manatuto', 'Carla Santos'),
(49, 'Dojo Laclo', 'Laclo, Manatuto', 'Alexandre Pereira'),
(50, 'Dojo Soibada', 'Soibada, Manatuto', 'Tatiana Alves');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ezame_kyu`
--

CREATE TABLE `ezame_kyu` (
  `id_ezame` int(11) NOT NULL,
  `id_atleta` int(11) NOT NULL,
  `nivel_kyu` enum('I','II','III','IV','V','VI','VII') NOT NULL,
  `loron_troka` varchar(50) DEFAULT NULL,
  `id_treinador` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ezame_kyu`
--

INSERT INTO `ezame_kyu` (`id_ezame`, `id_atleta`, `nivel_kyu`, `loron_troka`, `id_treinador`) VALUES
(1, 1, 'I', '2023-01-15', 1),
(2, 2, 'II', '2023-01-20', 2),
(3, 3, 'III', '2023-02-05', 3),
(4, 4, 'I', '2023-02-10', 4),
(5, 5, 'IV', '2023-02-25', 5),
(6, 6, 'II', '2023-03-03', 6),
(7, 7, 'V', '2023-03-18', 7),
(8, 8, 'III', '2023-03-22', 8),
(9, 9, 'I', '2023-04-07', 9),
(10, 10, 'VI', '2023-04-12', 10),
(11, 11, 'II', '2023-04-28', 11),
(12, 12, 'IV', '2023-05-05', 12),
(13, 13, 'III', '2023-05-19', 13),
(14, 14, 'I', '2023-05-24', 14),
(15, 15, 'V', '2023-06-08', 15),
(16, 16, 'II', '2023-06-15', 16),
(17, 17, 'VII', '2023-06-29', 17),
(18, 18, 'III', '2023-07-06', 18),
(19, 19, 'I', '2023-07-20', 19),
(20, 20, 'IV', '2023-07-27', 20),
(21, 21, 'II', '2023-08-10', 21),
(22, 22, 'V', '2023-08-17', 22),
(23, 23, 'III', '2023-08-31', 23),
(24, 24, 'I', '2023-09-07', 24),
(25, 25, 'VI', '2023-09-21', 25),
(26, 26, 'II', '2023-09-28', 26),
(27, 27, 'IV', '2023-10-12', 27),
(28, 28, 'III', '2023-10-19', 28),
(29, 29, 'I', '2023-11-02', 29),
(30, 30, 'V', '2023-11-09', 30),
(31, 31, 'II', '2023-11-23', 31),
(32, 32, 'VII', '2023-11-30', 32),
(33, 33, 'III', '2023-12-14', 33),
(34, 34, 'I', '2023-12-21', 34),
(35, 35, 'IV', '2024-01-04', 35),
(36, 36, 'II', '2024-01-11', 36),
(37, 37, 'V', '2024-01-25', 37),
(38, 38, 'III', '2024-02-01', 38),
(39, 39, 'I', '2024-02-15', 39),
(40, 40, 'VI', '2024-02-22', 40),
(41, 41, 'II', '2024-03-07', 41),
(42, 42, 'IV', '2024-03-14', 42),
(43, 43, 'III', '2024-03-28', 43),
(44, 44, 'I', '2024-04-04', 44),
(45, 45, 'V', '2024-04-18', 45),
(46, 46, 'II', '2024-04-25', 46),
(47, 47, 'VII', '2024-05-09', 47),
(48, 48, 'III', '2024-05-16', 48),
(49, 49, 'I', '2024-05-30', 49),
(50, 50, 'IV', '2024-06-06', 50),
(51, 3, 'II', '2005-02-09', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `participacao`
--

CREATE TABLE `participacao` (
  `id_partisipasaun` int(11) NOT NULL,
  `id_atleta` int(11) NOT NULL,
  `id_competisaun` int(11) NOT NULL,
  `id_treinador` int(11) NOT NULL,
  `posisaun` enum('Kumite','Kata','Treinador') DEFAULT NULL,
  `resultado` enum('OsanMean','OsanMutin','OsanMetan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `participacao`
--

INSERT INTO `participacao` (`id_partisipasaun`, `id_atleta`, `id_competisaun`, `id_treinador`, `posisaun`, `resultado`) VALUES
(1, 1, 1, 1, 'Kumite', 'OsanMean'),
(2, 2, 2, 2, 'Kata', 'OsanMutin'),
(3, 3, 3, 3, 'Treinador', 'OsanMetan'),
(4, 4, 1, 4, 'Kata', 'OsanMean'),
(5, 5, 1, 5, 'Kumite', 'OsanMutin'),
(6, 6, 2, 6, 'Kata', 'OsanMetan'),
(7, 7, 2, 7, 'Kumite', 'OsanMean'),
(8, 8, 2, 8, 'Kata', 'OsanMutin'),
(9, 9, 2, 9, 'Kumite', 'OsanMetan'),
(10, 10, 2, 10, 'Kata', 'OsanMean'),
(11, 11, 3, 11, 'Kumite', 'OsanMutin'),
(12, 12, 3, 12, 'Kata', 'OsanMetan'),
(13, 13, 3, 13, 'Kumite', 'OsanMean'),
(14, 14, 3, 14, 'Kata', 'OsanMutin'),
(15, 15, 3, 15, 'Kumite', 'OsanMetan'),
(16, 16, 4, 16, 'Kata', 'OsanMean'),
(17, 17, 4, 17, 'Kumite', 'OsanMutin'),
(18, 18, 4, 18, 'Kata', 'OsanMetan'),
(19, 19, 4, 19, 'Kumite', 'OsanMean'),
(20, 20, 4, 20, 'Kata', 'OsanMutin'),
(21, 21, 5, 21, 'Kumite', 'OsanMetan'),
(22, 22, 5, 22, 'Kata', 'OsanMean'),
(23, 23, 5, 23, 'Kumite', 'OsanMutin'),
(24, 24, 5, 24, 'Kata', 'OsanMetan'),
(25, 25, 5, 25, 'Kumite', 'OsanMean'),
(26, 26, 6, 26, 'Kata', 'OsanMutin'),
(27, 27, 6, 27, 'Kumite', 'OsanMetan'),
(28, 28, 6, 28, 'Kata', 'OsanMean'),
(29, 29, 6, 29, 'Kumite', 'OsanMutin'),
(30, 30, 6, 30, 'Kata', 'OsanMetan'),
(31, 31, 7, 31, 'Kumite', 'OsanMean'),
(32, 32, 7, 32, 'Kata', 'OsanMutin'),
(33, 33, 7, 33, 'Kumite', 'OsanMetan'),
(34, 34, 7, 34, 'Kata', 'OsanMean'),
(35, 35, 7, 35, 'Kumite', 'OsanMutin'),
(36, 36, 8, 36, 'Kata', 'OsanMetan'),
(37, 37, 8, 37, 'Kumite', 'OsanMean'),
(38, 38, 8, 38, 'Kata', 'OsanMutin'),
(39, 39, 8, 39, 'Kumite', 'OsanMetan'),
(40, 40, 8, 40, 'Kata', 'OsanMean'),
(41, 41, 9, 41, 'Kumite', 'OsanMutin'),
(42, 42, 9, 42, 'Kata', 'OsanMetan'),
(43, 43, 9, 43, 'Kumite', 'OsanMean'),
(44, 44, 9, 44, 'Kata', 'OsanMutin'),
(45, 45, 9, 45, 'Kumite', 'OsanMetan'),
(46, 46, 10, 46, 'Kata', 'OsanMean'),
(47, 47, 10, 47, 'Kumite', 'OsanMutin'),
(48, 48, 10, 48, 'Kata', 'OsanMetan'),
(49, 49, 10, 49, 'Kumite', 'OsanMean'),
(50, 50, 26, 30, 'Treinador', 'OsanMean'),
(51, 3, 2, 1, 'Kumite', 'OsanMean');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_atleta`
--

CREATE TABLE `tbl_atleta` (
  `id_atleta` int(11) NOT NULL,
  `naran_atleta` varchar(100) NOT NULL,
  `sexu` enum('M','F') NOT NULL,
  `loron_moris` date DEFAULT NULL,
  `fatin_moris` varchar(100) DEFAULT NULL,
  `tinan_hahu` year(4) DEFAULT NULL,
  `munisipiu` varchar(100) DEFAULT NULL,
  `kyu` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_atleta`
--

INSERT INTO `tbl_atleta` (`id_atleta`, `naran_atleta`, `sexu`, `loron_moris`, `fatin_moris`, `tinan_hahu`, `munisipiu`, `kyu`, `foto`) VALUES
(1, 'Deonildo Ximenes Gama', 'M', '2004-07-09', 'Ainaro', '2014', 'Ainaro', 'I', '1770799888_6990755ff03f8dceb341.jpg'),
(2, 'Oko Ximenes', 'M', '2007-11-04', 'Suai', '2018', 'Dili', 'I', '1770799928_804917e95b4306296f06.jpg'),
(4, 'Bartolomeu Da Costa', 'M', '2003-01-02', 'Ainaro', '2015', 'Ainaro', 'I', '1770799985_1ef93edcfcd5b5125094.jpg'),
(5, 'Jacob Rodrigues', 'M', '2000-01-02', 'Dili', '2010', 'Suai', 'Dan I', '1770800158_abf1a7a2f0d8cde66a2b.jpg'),
(6, 'Dino da Cruz', 'M', '2000-01-09', 'Suai', '2010', 'Suai', 'Dan I', '1770800295_2c9799b075887404f9c2.jpg'),
(7, 'Ouvido Martins', 'M', '2004-10-31', 'Dili', '2012', 'Dili', 'Dan I', '1770800413_94cf448fae2a27cdbc45.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `treinador`
--

CREATE TABLE `treinador` (
  `id_treinador` int(11) NOT NULL,
  `naran_treinador` varchar(50) NOT NULL,
  `sexu` enum('Feto','Mane') DEFAULT NULL,
  `loron_moris` varchar(50) DEFAULT NULL,
  `kg_kilo` decimal(5,2) DEFAULT NULL,
  `no_telefone` varchar(25) DEFAULT NULL,
  `munisipiu` varchar(50) NOT NULL,
  `id_dojo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `treinador`
--

INSERT INTO `treinador` (`id_treinador`, `naran_treinador`, `sexu`, `loron_moris`, `kg_kilo`, `no_telefone`, `munisipiu`, `id_dojo`) VALUES
(1, 'Mario Silva', 'Mane', '1980-03-15', 75.50, '77231111', 'Dili', 1),
(2, 'Ana Martins', 'Feto', '1982-07-22', 62.30, '77231112', 'Dili', 2),
(3, 'Carlos Soares', 'Mane', '1978-11-10', 80.20, '77231113', 'Dili', 3),
(4, 'Maria Freitas', 'Feto', '1985-05-18', 58.70, '77231114', 'Dili', 4),
(5, 'Joao Pereira', 'Mane', '1976-09-30', 78.90, '77231115', 'Dili', 5),
(6, 'Sofia Mendes', 'Feto', '1983-12-05', 60.10, '77231116', 'Dili', 6),
(7, 'Antonio Lopes', 'Mane', '1979-04-25', 76.40, '77231117', 'Dili', 7),
(8, 'Teresa Fernandes', 'Feto', '1981-08-14', 59.80, '77231118', 'Dili', 8),
(9, 'Paulo Oliveira', 'Mane', '1977-01-20', 79.20, '77231119', 'Dili', 9),
(10, 'Cristina Santos', 'Feto', '1984-06-08', 61.50, '77231120', 'Dili', 10),
(11, 'Luis Goncalves', 'Mane', '1975-10-12', 77.80, '77231121', 'Baucau', 11),
(12, 'Isabel Costa', 'Feto', '1986-02-28', 57.90, '77231122', 'Baucau', 12),
(13, 'Rui Carvalho', 'Mane', '1978-07-17', 81.10, '77231123', 'Viqueque', 13),
(14, 'Helena Rodrigues', 'Feto', '1982-03-03', 63.20, '77231124', 'Viqueque', 14),
(15, 'Fernando Alves', 'Mane', '1979-11-24', 75.70, '77231125', 'Manufahi', 15),
(16, 'Patricia Sousa', 'Feto', '1980-09-09', 58.40, '77231126', 'Ainaro', 16),
(17, 'Jorge Ferreira', 'Mane', '1976-12-15', 78.30, '77231127', 'Ainaro', 17),
(18, 'Sandra Pinto', 'Feto', '1983-04-07', 62.80, '77231128', 'Bobonaro', 18),
(19, 'Miguel Ribeiro', 'Mane', '1977-08-29', 76.90, '77231129', 'Cova Lima', 19),
(20, 'Diana Monteiro', 'Feto', '1985-01-13', 59.20, '77231130', 'Cova Lima', 20),
(21, 'Ricardo Teixeira', 'Mane', '1978-05-06', 80.50, '77231131', 'Aileu', 21),
(22, 'Catarina Neves', 'Feto', '1981-10-31', 60.70, '77231132', 'Liquica', 22),
(23, 'Eduardo Coelho', 'Mane', '1979-02-14', 77.20, '77231133', 'Liquica', 23),
(24, 'Lucia Machado', 'Feto', '1984-07-27', 61.90, '77231134', 'Ermera', 24),
(25, 'Vitor Barbosa', 'Mane', '1976-12-18', 79.80, '77231135', 'Ermera', 25),
(26, 'Ines Tavares', 'Feto', '1982-04-11', 58.10, '77231136', 'Manatuto', 26),
(27, 'Hugo Rocha', 'Mane', '1977-09-04', 76.60, '77231137', 'Manatuto', 27),
(28, 'Marta Pires', 'Feto', '1980-01-26', 63.50, '77231138', 'Lautem', 28),
(29, 'Samuel Nunes', 'Mane', '1978-06-19', 78.10, '77231139', 'Lautem', 29),
(30, 'Raquel Lima', 'Feto', '1983-11-12', 59.60, '77231140', 'Bobonaro', 30),
(31, 'Bruno Martins', 'Mane', '1979-03-05', 75.90, '77231141', 'Bobonaro', 31),
(32, 'Tania Silva', 'Feto', '1981-08-28', 62.40, '77231142', 'Oecusse', 32),
(33, 'Nuno Costa', 'Mane', '1975-05-21', 81.30, '77231143', 'Oecusse', 33),
(34, 'Vera Sousa', 'Feto', '1986-10-14', 57.70, '77231144', 'Oecusse', 34),
(35, 'Gilberto Fernandes', 'Mane', '1977-07-07', 77.50, '77231145', 'Ermera', 35),
(36, 'Rosa Oliveira', 'Feto', '1982-12-30', 60.90, '77231146', 'Ermera', 36),
(37, 'Armando Santos', 'Mane', '1978-04-23', 79.10, '77231147', 'Ermera', 37),
(38, 'Claudia Pereira', 'Feto', '1984-09-16', 61.20, '77231148', 'Ermera', 38),
(39, 'Wilson Almeida', 'Mane', '1976-02-08', 76.80, '77231149', 'Dili', 39),
(40, 'Adriana Correia', 'Feto', '1980-07-01', 58.30, '77231150', 'Liquica', 40),
(41, 'Filipe Lopes', 'Mane', '1979-11-24', 78.70, '77231151', 'Dili', 41),
(42, 'Sonia Mendes', 'Feto', '1983-06-17', 62.60, '77231152', 'Dili', 42),
(43, 'Rafael Silva', 'Mane', '1977-01-10', 80.00, '77231153', 'Manufahi', 43),
(44, 'Daniela Costa', 'Feto', '1981-05-03', 59.40, '77231154', 'Manufahi', 44),
(45, 'Gabriel Sousa', 'Mane', '1978-10-26', 77.90, '77231155', 'Manufahi', 45),
(46, 'Leonor Fernandes', 'Feto', '1985-03-19', 63.10, '77231156', 'Manufahi', 46),
(47, 'Humberto Oliveira', 'Mane', '1976-08-12', 79.50, '77231157', 'Manufahi', 47),
(48, 'Carla Santos', 'Feto', '1982-12-05', 60.40, '77231158', 'Manatuto', 48),
(49, 'Alexandre Pereira', 'Mane', '1979-07-28', 76.20, '77231159', 'Manatuto', 49),
(50, 'Tatiana Alves', 'Feto', '1984-02-20', 58.80, '77231160', 'Manatuto', 50);

-- --------------------------------------------------------

--
-- Struktur dari tabel `treinamentu`
--

CREATE TABLE `treinamentu` (
  `id_treinu` int(11) NOT NULL,
  `id_dojo` int(11) DEFAULT NULL,
  `loron_treinu` varchar(50) DEFAULT NULL,
  `id_treinador` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `treinamentu`
--

INSERT INTO `treinamentu` (`id_treinu`, `id_dojo`, `loron_treinu`, `id_treinador`) VALUES
(1, 1, '2023-01-10', 1),
(2, 2, '2023-01-11', 2),
(3, 3, '2023-01-12', 3),
(4, 4, '2023-01-13', 4),
(5, 5, '2023-01-14', 5),
(6, 6, '2023-01-17', 6),
(7, 7, '2023-01-18', 7),
(8, 8, '2023-01-19', 8),
(9, 9, '2023-01-20', 9),
(10, 10, '2023-01-21', 10),
(11, 11, '2023-01-24', 11),
(12, 12, '2023-01-25', 12),
(13, 13, '2023-01-26', 13),
(14, 14, '2023-01-27', 14),
(15, 15, '2023-01-28', 15),
(16, 16, '2023-01-31', 16),
(17, 17, '2023-02-01', 17),
(18, 18, '2023-02-02', 18),
(19, 19, '2023-02-03', 19),
(20, 20, '2023-02-04', 20),
(21, 21, '2023-02-07', 21),
(22, 22, '2023-02-08', 22),
(23, 23, '2023-02-09', 23),
(24, 24, '2023-02-10', 24),
(25, 25, '2023-02-11', 25),
(26, 26, '2023-02-14', 26),
(27, 27, '2023-02-15', 27),
(28, 28, '2023-02-16', 28),
(29, 29, '2023-02-17', 29),
(30, 30, '2023-02-18', 30),
(31, 31, '2023-02-21', 31),
(32, 32, '2023-02-22', 32),
(33, 33, '2023-02-23', 33),
(34, 34, '2023-02-24', 34),
(35, 35, '2023-02-25', 35),
(36, 36, '2023-02-28', 36),
(37, 37, '2023-03-01', 37),
(38, 38, '2023-03-02', 38),
(39, 39, '2023-03-03', 39),
(40, 40, '2023-03-04', 40),
(41, 41, '2023-03-07', 41),
(42, 42, '2023-03-08', 42),
(43, 43, '2023-03-09', 43),
(44, 44, '2023-03-10', 44),
(45, 45, '2023-03-11', 45),
(46, 46, '2023-03-14', 46),
(47, 47, '2023-03-15', 47),
(48, 48, '2023-03-16', 48),
(49, 49, '2023-03-17', 49),
(50, 50, '2023-03-18', 50);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `atleta`
--
ALTER TABLE `atleta`
  ADD PRIMARY KEY (`id_atleta`),
  ADD KEY `id_dojo` (`id_dojo`),
  ADD KEY `id_dojo_2` (`id_dojo`);

--
-- Indeks untuk tabel `competisaun`
--
ALTER TABLE `competisaun`
  ADD PRIMARY KEY (`id_competisaun`);

--
-- Indeks untuk tabel `dojo`
--
ALTER TABLE `dojo`
  ADD PRIMARY KEY (`id_dojo`),
  ADD KEY `id_treinador` (`naran_treinador`),
  ADD KEY `id_treinador_2` (`naran_treinador`);

--
-- Indeks untuk tabel `ezame_kyu`
--
ALTER TABLE `ezame_kyu`
  ADD PRIMARY KEY (`id_ezame`),
  ADD KEY `id_atleta` (`id_atleta`),
  ADD KEY `id_atleta_2` (`id_atleta`),
  ADD KEY `id_treinador` (`id_treinador`),
  ADD KEY `id_treinador_2` (`id_treinador`);

--
-- Indeks untuk tabel `participacao`
--
ALTER TABLE `participacao`
  ADD PRIMARY KEY (`id_partisipasaun`),
  ADD KEY `id_atleta` (`id_atleta`),
  ADD KEY `id_competisaun` (`id_competisaun`),
  ADD KEY `id_treinamentu` (`id_treinador`),
  ADD KEY `id_atleta_2` (`id_atleta`,`id_competisaun`,`id_treinador`),
  ADD KEY `id_atleta_3` (`id_atleta`,`id_competisaun`,`id_treinador`),
  ADD KEY `id_treinador` (`id_treinador`);

--
-- Indeks untuk tabel `tbl_atleta`
--
ALTER TABLE `tbl_atleta`
  ADD PRIMARY KEY (`id_atleta`);

--
-- Indeks untuk tabel `treinador`
--
ALTER TABLE `treinador`
  ADD PRIMARY KEY (`id_treinador`),
  ADD KEY `id_dojo` (`id_dojo`);

--
-- Indeks untuk tabel `treinamentu`
--
ALTER TABLE `treinamentu`
  ADD PRIMARY KEY (`id_treinu`),
  ADD KEY `id_dojo` (`id_dojo`),
  ADD KEY `id_dojo_2` (`id_dojo`),
  ADD KEY `id_treinador` (`id_treinador`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `atleta`
--
ALTER TABLE `atleta`
  MODIFY `id_atleta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT untuk tabel `competisaun`
--
ALTER TABLE `competisaun`
  MODIFY `id_competisaun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `dojo`
--
ALTER TABLE `dojo`
  MODIFY `id_dojo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `ezame_kyu`
--
ALTER TABLE `ezame_kyu`
  MODIFY `id_ezame` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT untuk tabel `participacao`
--
ALTER TABLE `participacao`
  MODIFY `id_partisipasaun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT untuk tabel `tbl_atleta`
--
ALTER TABLE `tbl_atleta`
  MODIFY `id_atleta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `treinador`
--
ALTER TABLE `treinador`
  MODIFY `id_treinador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `treinamentu`
--
ALTER TABLE `treinamentu`
  MODIFY `id_treinu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `atleta`
--
ALTER TABLE `atleta`
  ADD CONSTRAINT `atleta_ibfk_1` FOREIGN KEY (`id_dojo`) REFERENCES `dojo` (`id_dojo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `ezame_kyu`
--
ALTER TABLE `ezame_kyu`
  ADD CONSTRAINT `ezame_kyu_ibfk_1` FOREIGN KEY (`id_atleta`) REFERENCES `atleta` (`id_atleta`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `ezame_kyu_ibfk_2` FOREIGN KEY (`id_treinador`) REFERENCES `treinador` (`id_treinador`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `participacao`
--
ALTER TABLE `participacao`
  ADD CONSTRAINT `participacao_ibfk_1` FOREIGN KEY (`id_atleta`) REFERENCES `atleta` (`id_atleta`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `participacao_ibfk_3` FOREIGN KEY (`id_competisaun`) REFERENCES `competisaun` (`id_competisaun`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `participacao_ibfk_4` FOREIGN KEY (`id_treinador`) REFERENCES `treinador` (`id_treinador`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `treinador`
--
ALTER TABLE `treinador`
  ADD CONSTRAINT `treinador_ibfk_1` FOREIGN KEY (`id_dojo`) REFERENCES `dojo` (`id_dojo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `treinamentu`
--
ALTER TABLE `treinamentu`
  ADD CONSTRAINT `treinamentu_ibfk_1` FOREIGN KEY (`id_dojo`) REFERENCES `dojo` (`id_dojo`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `treinamentu_ibfk_2` FOREIGN KEY (`id_treinador`) REFERENCES `treinador` (`id_treinador`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
