TANAMI — SISTEM PAKAR DETEKSI MASALAH TANAMAN HIAS
Metode: Certainty Factor (CF)
Teknologi: PHP + MySQL + HTML/CSS
Target: Laragon / localhost

CARA MENJALANKAN
1. Ekstrak folder WEB DETEKSI TANAMAN ke:
   C:\laragon\www\WEB DETEKSI TANAMAN
2. Buka Laragon, lalu klik Start All.
3. Buka http://localhost/phpmyadmin
4. Pilih tab Import, unggah database.sql, lalu jalankan.
   File SQL membuat database plantcare_db dan tabel-tabelnya.
5. Jika akun MySQL kamu memakai password, ubah $pass pada config.php.
   Default Laragon sering menggunakan user root tanpa password.
6. Buka:
   http://localhost/WEB DETEKSI TANAMAN/

ALUR SISTEM
1. Pengguna mengisi tingkat keyakinan untuk setiap gejala.
2. Sistem mengambil MB dan MD dari knowledge_base.
3. CF pakar = MB - MD.
4. CF evidence = CF pakar x CF pengguna.
5. Beberapa evidence positif untuk satu hipotesis digabung berurutan:
   CFcombine = CF1 + CF2 x (1 - CF1)
6. Nilai akhir ditampilkan sebagai persentase dan diurutkan dari tertinggi.

PENTING UNTUK TUGAS AKHIR
Nilai MB dan MD pada database.sql merupakan NILAI AWAL SIMULASI agar aplikasi dapat diuji.
Nilai tersebut bukan hasil wawancara pakar dan belum boleh diklaim sebagai basis pengetahuan tervalidasi.
Sebelum laporan/presentasi final:
- Tentukan pakar tanaman hias atau sumber ilmiah yang menjadi dasar pengetahuan.
- Validasi daftar gejala, penyakit/gangguan, aturan hubungan gejala-masalah, serta nilai MB dan MD.
- Dokumentasikan sumber setiap nilai/aturan.
- Uji beberapa kasus perhitungan manual dan cocokkan dengan hasil aplikasi.

CAKUPAN DATA AWAL
6 masalah: busuk akar, bercak daun, embun tepung, serangan hama pemakan daun,
stres kekurangan air, dan kekurangan unsur hara.
14 gejala awal.
Tidak ada halaman admin sesuai pilihan pengguna. Pengelolaan basis pengetahuan
dilakukan melalui database phpMyAdmin.

STRUKTUR
WEB DETEKSI TANAMAN/
  config.php
  database.sql
  index.php
  README.txt
  assets/
    style.css
