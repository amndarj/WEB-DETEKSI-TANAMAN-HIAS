
CREATE DATABASE IF NOT EXISTS plantcare_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE plantcare_db;

-- Hapus tabel lama
DROP TABLE IF EXISTS knowledge_base;
DROP TABLE IF EXISTS symptoms;
DROP TABLE IF EXISTS diseases;

-- 1. Tabel masalah tanaman
CREATE TABLE diseases (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(10) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  treatment TEXT NOT NULL
);

-- 2. Tabel gejala
CREATE TABLE symptoms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(10) NOT NULL UNIQUE,
  name VARCHAR(180) NOT NULL,
  description VARCHAR(255) NOT NULL
);

-- 3. Tabel basis pengetahuan
CREATE TABLE knowledge_base (
  id INT AUTO_INCREMENT PRIMARY KEY,
  disease_id INT NOT NULL,
  symptom_id INT NOT NULL,
  mb DECIMAL(4,3) NOT NULL,
  md DECIMAL(4,3) NOT NULL,

  UNIQUE KEY uq_rule (disease_id, symptom_id),

  CONSTRAINT fk_kb_disease
    FOREIGN KEY (disease_id)
    REFERENCES diseases(id)
    ON DELETE CASCADE,

  CONSTRAINT fk_kb_symptom
    FOREIGN KEY (symptom_id)
    REFERENCES symptoms(id)
    ON DELETE CASCADE,

  CHECK (mb >= 0 AND mb <= 1),
  CHECK (md >= 0 AND md <= 1)
);

-- 4. Data masalah tanaman
INSERT INTO diseases (code, name, description, treatment) VALUES

('P01', 'Busuk akar',
'Gangguan akar yang sering berkaitan dengan media terlalu lembap dan drainase buruk. Gejalanya dapat berupa daun menguning, batang melemah, dan akar membusuk.',
'Periksa akar dan buang bagian yang membusuk dengan alat bersih. Evaluasi drainase, gunakan media tanam porous, dan atur penyiraman sesuai kebutuhan tanaman.'),

('P02', 'Bercak daun',
'Gangguan pada jaringan daun yang ditandai dengan munculnya bercak cokelat atau kehitaman. Penyebabnya dapat beragam, termasuk jamur, bakteri, atau faktor lingkungan.',
'Pisahkan tanaman yang bergejala, hindari daun terlalu lama basah, tingkatkan sirkulasi udara, dan buang daun yang rusak berat.'),

('P03', 'Embun tepung',
'Gangguan tanaman yang ditandai dengan munculnya lapisan putih seperti tepung pada permukaan daun.',
'Pisahkan tanaman bila memungkinkan, buang bagian yang terdampak berat, perbaiki sirkulasi udara, dan hindari kelembapan berlebih pada daun.'),

('P04', 'Serangan hama pemakan daun',
'Kerusakan daun akibat organisme pemakan jaringan tanaman, misalnya ulat atau beberapa jenis serangga.',
'Periksa bagian bawah daun dan pucuk. Ambil hama yang terlihat secara manual dan gunakan pengendalian yang sesuai dengan jenis hamanya.'),

('P05', 'Stres kekurangan air',
'Kondisi ketika tanaman tidak memperoleh air yang cukup sehingga daun dapat layu, menggulung, atau mengering.',
'Periksa kelembapan media sebelum menyiram. Siram secara merata sesuai kebutuhan tanaman dan pastikan air dapat keluar melalui lubang drainase.');

-- 5. Data gejala tanaman
INSERT INTO symptoms (code, name, description) VALUES

('G01', 'Daun menguning',
'Warna daun berubah menjadi kuning pada sebagian atau seluruh permukaan.'),

('G02', 'Batang atau pangkal tanaman terasa lunak',
'Bagian batang atau pangkal tanaman tampak melemah atau lunak.'),

('G03', 'Akar berwarna gelap dan bertekstur lembek',
'Akar tampak lebih gelap dan tidak kokoh saat diperiksa.'),

('G04', 'Bercak cokelat atau kehitaman pada daun',
'Muncul bercak berwarna cokelat atau gelap pada jaringan daun.'),

('G05', 'Bercak pada daun semakin meluas',
'Ukuran atau area bercak pada daun terlihat bertambah.'),

('G06', 'Daun mengalami kerusakan atau rontok',
'Ditemukan daun yang rusak atau gugur lebih banyak dari biasanya.'),

('G07', 'Lapisan putih seperti tepung pada daun',
'Terdapat lapisan putih menyerupai tepung pada permukaan daun.'),

('G08', 'Daun mengalami perubahan bentuk atau menggulung',
'Daun tampak melengkung, menggulung, atau mengalami perubahan bentuk.'),

('G09', 'Pertumbuhan tanaman melambat',
'Pertumbuhan daun atau tunas baru terlihat lebih lambat dari biasanya.'),

('G10', 'Daun berlubang',
'Terdapat lubang pada bagian jaringan daun.'),

('G11', 'Terlihat serangga atau ulat pada tanaman',
'Ditemukan organisme yang diduga menjadi hama pada daun atau batang.'),

('G12', 'Tepi daun terkoyak atau termakan',
'Bagian tepi daun terlihat terkoyak atau hilang akibat dimakan.'),

('G13', 'Daun layu atau menggulung',
'Daun tampak lemas, terkulai, atau menggulung.'),

('G14', 'Ujung atau tepi daun mengering',
'Bagian ujung atau tepi daun tampak kering.'),

('G15', 'Media tanam sangat kering',
'Media tanam terasa kering saat diperiksa.');

-- 6. Basis aturan MB dan MD
-- Nilai berikut masih berupa nilai simulasi awal,
-- bukan nilai yang sudah divalidasi oleh pakar.

INSERT INTO knowledge_base
(disease_id, symptom_id, mb, md) VALUES

-- P01: Busuk akar
(1, 1, 0.750, 0.100),
(1, 2, 0.900, 0.020),
(1, 3, 0.950, 0.010),

-- P02: Bercak daun
(2, 4, 0.900, 0.020),
(2, 5, 0.800, 0.050),
(2, 6, 0.650, 0.100),

-- P03: Embun tepung
(3, 7, 0.950, 0.010),
(3, 8, 0.900, 0.020),
(3, 9, 0.450, 0.100),

-- P04: Serangan hama pemakan daun
(4, 10, 0.900, 0.020),
(4, 11, 0.950, 0.010),
(4, 12, 0.850, 0.030),

-- P05: Stres kekurangan air
(5, 13, 0.850, 0.050),
(5, 14, 0.800, 0.050),
(5, 15, 0.950, 0.010);
