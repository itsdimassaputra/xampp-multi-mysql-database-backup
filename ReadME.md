MySQL Database Backup

<p align="center">
<strong>Aplikasi Backup Database MySQL Otomatis Menggunakan PHP dan XAMPP</strong>
</p>

<p align="center">
Script PHP sederhana untuk membackup seluruh database MySQL secara otomatis menjadi file SQL terpisah menggunakan mysqldump.
</p>

<p align="center">
<img src="https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
<img src="https://img.shields.io/badge/MySQL-Compatible-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
<img src="https://img.shields.io/badge/Platform-Windows-0078D6?style=for-the-badge&logo=windows&logoColor=white" alt="Windows">
<img src="https://img.shields.io/badge/Server-XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white" alt="XAMPP">
</p>

📖 Tentang Project

MySQL Database Backup adalah script berbasis PHP yang dibuat untuk mempermudah proses backup seluruh database MySQL pada server lokal menggunakan XAMPP.

Dengan aplikasi ini, Anda tidak perlu melakukan export database satu per satu melalui phpMyAdmin.

Script akan secara otomatis mendeteksi seluruh database yang tersedia di server MySQL, kemudian melakukan backup setiap database menjadi file .sql secara terpisah.

Proses backup menggunakan utilitas mysqldump.exe yang sudah tersedia pada instalasi XAMPP.

🎯 Tujuan
Mempermudah proses backup banyak database sekaligus.
Menghemat waktu dibandingkan export manual melalui phpMyAdmin.
Menyimpan setiap database dalam file SQL terpisah.
Memudahkan proses pemindahan dan pemulihan database.
Membuat pengelolaan backup database lebih terstruktur.
✨ Fitur Utama
Backup Otomatis — Mendeteksi dan membackup seluruh database MySQL secara otomatis.
Multiple Database Backup — Membackup banyak database dalam satu kali proses.
File SQL Terpisah — Setiap database disimpan dalam satu file .sql.
Pengecualian Database Sistem — Mengabaikan database bawaan MySQL.
Backup Stored Procedures & Functions — Mendukung backup prosedur dan fungsi database.
Backup Triggers — Menyertakan trigger database.
Backup Events — Menyertakan event database.
Dukungan UTF-8 — Menggunakan karakter encoding UTF-8 MB4.
Konsistensi Transaksi — Menggunakan opsi --single-transaction untuk tabel transaksional.
Informasi Status Backup — Menampilkan informasi backup berhasil maupun gagal.
Pembuatan Folder Otomatis — Membuat folder penyimpanan backup jika belum tersedia.
🛠️ Teknologi yang Digunakan
PHP
MySQL / MariaDB
XAMPP
mysqldump
📋 Persyaratan Sistem

Sebelum menggunakan aplikasi ini, pastikan perangkat Anda sudah memiliki:

Windows 10 atau Windows 11.
XAMPP sudah terinstal.
Apache dan MySQL dalam kondisi berjalan.
PHP dengan fungsi exec() aktif.
File mysqldump.exe tersedia pada folder instalasi XAMPP.
Lokasi mysqldump

Lokasi default pada XAMPP:

text
C:\xampp\mysql\bin\mysqldump.exe

📥 Instalasi
1. Clone Repository

Buka Command Prompt atau Git Bash, kemudian jalankan perintah berikut:

bash
git clone https://github.com/USERNAME/mysql-database-backup.git


Ganti USERNAME dengan username GitHub Anda.

2. Pindahkan ke Folder XAMPP

Letakkan folder project ke dalam direktori htdocs:

text
C:\xampp\htdocs\mysql-database-backup\

3. Struktur Folder

Struktur folder project:

text
mysql-database-backup/
│
├── backup_database.php
├── README.md
├── .gitignore
│
└── backup_sql/
    └── (File hasil backup akan tersimpan di sini)


Folder backup_sql akan dibuat secara otomatis ketika proses backup dijalankan.

⚙️ Konfigurasi

Buka file backup_database.php, kemudian sesuaikan konfigurasi koneksi MySQL berikut:

php
// Konfigurasi Database MySQL
$host = "localhost";
$user = "root";
$pass = "";

// Lokasi mysqldump XAMPP
$mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";


Keterangan konfigurasi:

Parameter	Keterangan
$host	Alamat server MySQL
$user	Username MySQL
$pass	Password MySQL
$mysqldump	Lokasi file mysqldump.exe

Catatan: Jika MySQL Anda menggunakan password, silakan isi variabel $pass sesuai konfigurasi database.

🚀 Cara Menggunakan
1. Jalankan XAMPP

Buka XAMPP Control Panel, kemudian aktifkan:

Apache
MySQL
2. Buka Aplikasi

Buka browser dan akses alamat berikut:

text
http://localhost/mysql-database-backup/backup_database.php

3. Jalankan Proses Backup

Script akan menjalankan proses berikut secara otomatis:

Menghubungkan aplikasi ke server MySQL.
Mengambil daftar seluruh database yang tersedia.
Mengabaikan database sistem MySQL.
Melakukan export setiap database menggunakan mysqldump.
Menyimpan setiap database menjadi file SQL terpisah.
Menampilkan status backup berhasil atau gagal.
4. Periksa Hasil Backup

Seluruh file backup akan tersimpan di folder:

text
C:\xampp\htdocs\mysql-database-backup\backup_sql\

📂 Contoh Hasil Backup

Misalnya terdapat beberapa database pada server MySQL:

text
database_toko
database_sekolah
database_inventory
database_keuangan
database_website


Maka hasil backup akan menjadi:

text
backup_sql/
│
├── database_toko.sql
├── database_sekolah.sql
├── database_inventory.sql
├── database_keuangan.sql
└── database_website.sql


Setiap file SQL berisi struktur tabel dan data dari database masing-masing.

Database yang Tidak Dibackup

Secara default, script akan melewati database sistem berikut:

information_schema
performance_schema
mysql
sys
♻️ Cara Restore Database

Untuk mengembalikan database dari file hasil backup, Anda dapat menggunakan phpMyAdmin.

1. Buka phpMyAdmin

Akses alamat berikut melalui browser:

text
http://localhost/phpmyadmin

2. Buat Database Baru

Buat database baru dengan nama sesuai file backup.

Contoh:

text
database_toko

3. Import File SQL

Ikuti langkah berikut:

Pilih database tujuan.
Klik menu Import.
Pilih file .sql dari folder backup_sql.
Klik tombol Import atau Go.
Tunggu hingga proses import selesai.

Database akan dipulihkan sesuai isi file backup.

🔧 Troubleshooting
1. Error: exec() is disabled

Jika muncul pesan bahwa fungsi exec() dinonaktifkan:

Buka file konfigurasi php.ini.
Cari konfigurasi disable_functions.
Pastikan fungsi exec tidak tercantum dalam daftar fungsi yang dinonaktifkan.
Simpan perubahan.
Restart Apache melalui XAMPP Control Panel.
2. Error: mysqldump.exe not found

Pastikan lokasi file mysqldump.exe sudah benar.

Lokasi default:

text
C:\xampp\mysql\bin\mysqldump.exe


Jika XAMPP diinstal pada direktori lain, sesuaikan konfigurasi $mysqldump.

3. Koneksi Database Gagal

Periksa beberapa hal berikut:

Service MySQL sudah berjalan.
Host database sudah benar.
Username dan password sudah sesuai.
User MySQL memiliki hak akses yang diperlukan.
4. File Backup Kosong atau Gagal Dibuat

Pastikan:

Folder backup memiliki izin untuk menulis file.
Database dapat diakses.
mysqldump.exe dapat dijalankan.
User MySQL memiliki hak akses yang diperlukan.
Periksa pesan error yang ditampilkan oleh aplikasi.
🔐 Keamanan

File backup database dapat berisi informasi penting dan data sensitif.

Untuk menjaga keamanan data, perhatikan beberapa hal berikut:

Jangan mengunggah file backup database asli ke repository GitHub publik.
Jangan menyimpan password database di repository publik.
Batasi akses terhadap file backup.
Simpan salinan backup di lokasi yang aman.
Lakukan pengujian restore secara berkala.
Sebaiknya simpan file backup di luar direktori web yang dapat diakses publik.
Konfigurasi .gitignore

Tambahkan konfigurasi berikut ke file .gitignore agar file backup tidak ikut terunggah ke GitHub:

gitignore
# File Backup Database
/backup_sql/
*.sql
*.sql.gz

# File Konfigurasi Sensitif
.env
config.local.php

# File Sementara
*.log
*.tmp

🗺️ Rencana Pengembangan

Beberapa fitur yang dapat dikembangkan pada versi berikutnya:

Kompresi hasil backup menjadi ZIP.
Penamaan file backup berdasarkan tanggal dan waktu.
Riwayat proses backup.
Informasi ukuran file backup.
Tampilan web dengan tombol Backup Sekarang.
Backup otomatis berdasarkan jadwal.
Penghapusan backup lama secara otomatis.
Pemilihan database sebelum proses backup.
Indikator progres backup.
🤝 Kontribusi

Kontribusi, saran, dan laporan bug sangat terbuka untuk pengembangan project ini.

Jika Anda memiliki ide untuk meningkatkan fitur atau menemukan masalah, silakan:

Buat Issue baru.
Jelaskan masalah atau ide pengembangan.
Jika ingin berkontribusi, silakan ajukan Pull Request.
📄 Lisensi

Project ini dapat digunakan, dimodifikasi, dan dikembangkan untuk kebutuhan pribadi maupun pengembangan aplikasi.

<p align="center">
<strong>MySQL Database Backup</strong>
<br>
Dibuat dengan ❤️ menggunakan PHP dan MySQL.
<br><br>
⭐ Jika project ini bermanfaat, jangan lupa berikan Star pada repository ini!
</p>
