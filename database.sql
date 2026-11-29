-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 29 Nov 2026 pada 14.38
-- Versi server: 8.0.30
-- Versi PHP: 8.4.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `plantcare_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `diseases`
--

CREATE TABLE `diseases` (
  `id` int NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `treatment` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `diseases`
--

INSERT INTO `diseases` (`id`, `code`, `name`, `description`, `treatment`) VALUES
(1, 'P01', 'Busuk akar', 'Gangguan akar yang sering berkaitan dengan media terlalu lembap dan drainase buruk. Gejalanya dapat berupa daun menguning, batang melemah, dan akar membusuk.', 'Periksa akar dan buang bagian yang membusuk dengan alat bersih. Evaluasi drainase, gunakan media tanam porous, dan atur penyiraman sesuai kebutuhan tanaman.'),
(2, 'P02', 'Bercak daun', 'Gangguan pada jaringan daun yang ditandai dengan munculnya bercak cokelat atau kehitaman. Penyebabnya dapat beragam, termasuk jamur, bakteri, atau faktor lingkungan.', 'Pisahkan tanaman yang bergejala, hindari daun terlalu lama basah, tingkatkan sirkulasi udara, dan buang daun yang rusak berat.'),
(3, 'P03', 'Embun tepung', 'Gangguan tanaman yang ditandai dengan munculnya lapisan putih seperti tepung pada permukaan daun.', 'Pisahkan tanaman bila memungkinkan, buang bagian yang terdampak berat, perbaiki sirkulasi udara, dan hindari kelembapan berlebih pada daun.'),
(4, 'P04', 'Serangan hama pemakan daun', 'Kerusakan daun akibat organisme pemakan jaringan tanaman, misalnya ulat atau beberapa jenis serangga.', 'Periksa bagian bawah daun dan pucuk. Ambil hama yang terlihat secara manual dan gunakan pengendalian yang sesuai dengan jenis hamanya.'),
(5, 'P05', 'Stres kekurangan air', 'Kondisi ketika tanaman tidak memperoleh air yang cukup sehingga daun dapat layu, menggulung, atau mengering.', 'Periksa kelembapan media sebelum menyiram. Siram secara merata sesuai kebutuhan tanaman dan pastikan air dapat keluar melalui lubang drainase.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `knowledge_base`
--

CREATE TABLE `knowledge_base` (
  `id` int NOT NULL,
  `disease_id` int NOT NULL,
  `symptom_id` int NOT NULL,
  `mb` decimal(4,3) NOT NULL,
  `md` decimal(4,3) NOT NULL
) ;

--
-- Dumping data untuk tabel `knowledge_base`
--

INSERT INTO `knowledge_base` (`id`, `disease_id`, `symptom_id`, `mb`, `md`) VALUES
(1, 1, 1, 0.750, 0.100),
(2, 1, 2, 0.900, 0.020),
(3, 1, 3, 0.950, 0.010),
(4, 2, 4, 0.900, 0.020),
(5, 2, 5, 0.800, 0.050),
(6, 2, 6, 0.650, 0.100),
(7, 3, 7, 0.950, 0.010),
(8, 3, 8, 0.800, 0.100),
(9, 3, 9, 0.450, 0.100),
(10, 4, 10, 0.900, 0.020),
(11, 4, 11, 0.950, 0.010),
(12, 4, 12, 0.850, 0.030),
(13, 5, 13, 0.850, 0.050),
(14, 5, 14, 0.800, 0.050),
(15, 5, 15, 0.950, 0.010);

-- --------------------------------------------------------

--
-- Struktur dari tabel `symptoms`
--

CREATE TABLE `symptoms` (
  `id` int NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `symptoms`
--

INSERT INTO `symptoms` (`id`, `code`, `name`, `description`) VALUES
(1, 'G01', 'Daun menguning', 'Warna daun berubah menjadi kuning pada sebagian atau seluruh permukaan.'),
(2, 'G02', 'Batang atau pangkal tanaman terasa lunak', 'Bagian batang atau pangkal tanaman tampak melemah atau lunak.'),
(3, 'G03', 'Akar berwarna gelap dan bertekstur lembek', 'Akar tampak lebih gelap dan tidak kokoh saat diperiksa.'),
(4, 'G04', 'Bercak coklat atau kehitaman pada daun', 'Muncul bercak berwarna coklat atau gelap pada jaringan daun.'),
(5, 'G05', 'Bercak pada daun semakin meluas', 'Ukuran atau area bercak pada daun terlihat bertambah.'),
(6, 'G06', 'Daun mengalami kerusakan atau rontok', 'Ditemukan daun yang rusak atau gugur lebih banyak dari biasanya.'),
(7, 'G07', 'Lapisan putih seperti tepung pada daun', 'Terdapat lapisan putih menyerupai tepung pada permukaan daun.'),
(8, 'G08', 'Daun mengalami perubahan bentuk atau menggulung', 'Daun tampak melengkung, menggulung, atau mengalami perubahan bentuk.'),
(9, 'G09', 'Pertumbuhan tanaman melambat', 'Pertumbuhan daun atau tunas baru terlihat lebih lambat dari biasanya.'),
(10, 'G10', 'Daun berlubang', 'Terdapat lubang pada bagian jaringan daun.'),
(11, 'G11', 'Terlihat serangga atau ulat pada tanaman', 'Ditemukan organisme yang diduga menjadi hama pada daun atau batang.'),
(12, 'G12', 'Tepi daun terkoyak atau termakan', 'Bagian tepi daun terlihat terkoyak atau hilang akibat dimakan.'),
(13, 'G13', 'Daun layu atau menggulung', 'Daun tampak lemas, terkulai, atau menggulung.'),
(14, 'G14', 'Ujung atau tepi daun mengering', 'Bagian ujung atau tepi daun tampak kering.'),
(15, 'G15', 'Media tanam sangat kering', 'Media tanam terasa kering saat diperiksa.');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `diseases`
--
ALTER TABLE `diseases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indeks untuk tabel `knowledge_base`
--
ALTER TABLE `knowledge_base`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_rule` (`disease_id`,`symptom_id`),
  ADD KEY `fk_kb_symptom` (`symptom_id`);

--
-- Indeks untuk tabel `symptoms`
--
ALTER TABLE `symptoms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `diseases`
--
ALTER TABLE `diseases`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `knowledge_base`
--
ALTER TABLE `knowledge_base`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `symptoms`
--
ALTER TABLE `symptoms`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `knowledge_base`
--
ALTER TABLE `knowledge_base`
  ADD CONSTRAINT `fk_kb_disease` FOREIGN KEY (`disease_id`) REFERENCES `diseases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_kb_symptom` FOREIGN KEY (`symptom_id`) REFERENCES `symptoms` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
