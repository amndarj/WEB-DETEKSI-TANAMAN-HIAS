CREATE DATABASE IF NOT EXISTS plantcare_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE plantcare_db;

DROP TABLE IF EXISTS knowledge_base;
DROP TABLE IF EXISTS symptoms;
DROP TABLE IF EXISTS diseases;

CREATE TABLE diseases (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(10) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  treatment TEXT NOT NULL
);

CREATE TABLE symptoms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(10) NOT NULL UNIQUE,
  name VARCHAR(180) NOT NULL,
  description VARCHAR(255) NOT NULL
);

-- MB dan MD berikut adalah NILAI AWAL SIMULASI untuk demonstrasi aplikasi.
-- Ganti/validasi bersama pakar atau berdasarkan sumber ilmiah sebelum digunakan
-- sebagai hasil penelitian final.
CREATE TABLE knowledge_base (
  id INT AUTO_INCREMENT PRIMARY KEY,
  disease_id INT NOT NULL,
  symptom_id INT NOT NULL,
  mb DECIMAL(4,3) NOT NULL,
  md DECIMAL(4,3) NOT NULL,
  UNIQUE KEY uq_rule (disease_id, symptom_id),
  CONSTRAINT fk_kb_disease FOREIGN KEY (disease_id) REFERENCES diseases(id) ON DELETE CASCADE,
  CONSTRAINT fk_kb_symptom FOREIGN KEY (symptom_id) REFERENCES symptoms(id) ON DELETE CASCADE,
  CHECK (mb >= 0 AND mb <= 1),
  CHECK (md >= 0 AND md <= 1)
);

INSERT INTO diseases (code, name, description, treatment) VALUES
('P01','Busuk akar','Gangguan akar yang sering berkaitan dengan media terlalu lembap dan drainase yang buruk. Gejala dapat berupa daun menguning, layu, dan pangkal batang melemah.','Periksa akar dan buang bagian yang membusuk dengan alat bersih. Evaluasi drainase, gunakan media tanam porous, dan atur penyiraman berdasarkan kebutuhan tanaman.'),
('P02','Bercak daun','Gangguan pada jaringan daun yang tampak sebagai bercak cokelat atau kehitaman. Penyebabnya dapat beragam, termasuk jamur, bakteri, atau faktor lingkungan.','Pisahkan tanaman yang bergejala, hindari daun terlalu lama basah, tingkatkan sirkulasi udara, dan buang daun yang rusak berat. Identifikasi penyebab sebelum memakai pestisida.'),
('P03','Embun tepung','Gangguan yang dapat terlihat sebagai lapisan putih seperti tepung pada permukaan daun. Kondisi lembap dan sirkulasi udara buruk dapat mendukung perkembangannya.','Pisahkan tanaman bila memungkinkan, buang bagian yang terdampak berat, perbaiki sirkulasi udara, dan hindari kelembapan berlebih pada daun.'),
('P04','Serangan hama pemakan daun','Kerusakan daun akibat organisme pemakan jaringan tanaman, misalnya ulat atau beberapa jenis serangga.','Periksa bagian bawah daun dan pucuk. Ambil hama yang terlihat secara manual, bersihkan area tanaman, dan gunakan pengendalian yang sesuai dengan jenis hamanya.'),
('P05','Stres kekurangan air','Kondisi ketika tanaman tidak memperoleh air yang cukup sehingga daun dapat layu, menggulung, atau mengering.','Periksa kelembapan media sebelum menyiram. Siram secara merata sesuai kebutuhan jenis tanaman dan pastikan air dapat keluar dari lubang drainase.'),
('P06','Kekurangan unsur hara','Kondisi ketika ketersediaan unsur hara tidak mencukupi kebutuhan pertumbuhan tanaman. Salah satu gejala yang mungkin muncul adalah perubahan warna daun.','Evaluasi media tanam dan pola pemupukan. Gunakan pupuk sesuai dosis label dan kebutuhan tanaman; hindari pemupukan berlebihan.');

INSERT INTO symptoms (code, name, description) VALUES
('G01','Daun menguning','Warna daun berubah menjadi kuning pada sebagian atau seluruh permukaan.'),
('G02','Daun layu atau menggulung','Daun tampak lemas, terkulai, atau menggulung.'),
('G03','Bercak cokelat atau kehitaman pada daun','Muncul bercak berwarna cokelat atau gelap pada jaringan daun.'),
('G04','Batang atau pangkal tanaman terasa lunak','Bagian batang atau pangkal tanaman tampak melemah atau lunak.'),
('G05','Akar berwarna gelap dan bertekstur lembek','Akar tampak lebih gelap dan tidak kokoh saat diperiksa.'),
('G06','Lapisan putih seperti tepung pada daun','Terlihat lapisan putih pada permukaan daun.'),
('G07','Daun berlubang atau tepinya terkoyak','Terdapat lubang atau bagian daun yang hilang.'),
('G08','Terlihat serangga atau ulat pada tanaman','Ditemukan organisme yang diduga menjadi hama pada daun atau batang.'),
('G09','Ujung atau tepi daun mengering','Bagian ujung atau tepi daun tampak kering.'),
('G10','Media tanam sangat kering','Media tanam terasa kering saat diperiksa.'),
('G11','Media tanam terlalu lama basah','Media tanam tetap basah dalam waktu lama setelah penyiraman.'),
('G12','Pertumbuhan tanaman melambat','Pertumbuhan daun atau tunas baru terlihat lebih lambat dari biasanya.'),
('G13','Daun muda tampak pucat','Daun yang baru tumbuh terlihat lebih pucat dibanding biasanya.'),
('G14','Daun rontok lebih banyak dari biasanya','Daun terlepas atau gugur dalam jumlah yang tidak biasa.');

-- Basis aturan contoh. Nilai ini hanya data awal demonstrasi, bukan klaim hasil wawancara pakar.
INSERT INTO knowledge_base (disease_id, symptom_id, mb, md) VALUES
(1,1,0.75,0.10),(1,2,0.80,0.05),(1,4,0.90,0.02),(1,5,0.95,0.01),(1,11,0.75,0.08),(1,14,0.45,0.10),
(2,1,0.45,0.15),(2,3,0.90,0.02),(2,14,0.40,0.10),
(3,3,0.35,0.20),(3,6,0.95,0.01),(3,12,0.35,0.10),
(4,7,0.90,0.02),(4,8,0.95,0.01),(4,1,0.20,0.15),
(5,2,0.85,0.05),(5,9,0.80,0.05),(5,10,0.95,0.01),(5,1,0.40,0.15),
(6,1,0.55,0.15),(6,12,0.65,0.10),(6,13,0.75,0.05),(6,9,0.35,0.15);
