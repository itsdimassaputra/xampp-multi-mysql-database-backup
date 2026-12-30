🗄️ MySQL Database Backup - XAMPP

<p align="center">
<b>Automatic MySQL Database Backup for XAMPP on Windows</b>
<br>
Script PHP sederhana untuk melakukan backup seluruh database MySQL secara otomatis menggunakan <code>mysqldump</code>.
</p>

<p align="center">
<img src="https://img.shields.io/badge/PHP-7%2B-777BB4?style=for-the-badge&logo=php&logoColor=white">
<img src="https://img.shields.io/badge/MySQL-Compatible-4479A1?style=for-the-badge&logo=mysql&logoColor=white">
<img src="https://img.shields.io/badge/XAMPP-Windows-FB7A24?style=for-the-badge&logo=xampp&logoColor=white">
<img src="https://img.shields.io/badge/Platform-Windows-0078D6?style=for-the-badge&logo=windows&logoColor=white">
</p>

📖 Tentang Project

MySQL Database Backup - XAMPP merupakan script PHP yang dirancang untuk mempermudah proses backup seluruh database MySQL atau MariaDB pada lingkungan XAMPP Windows.

Script ini menggunakan mysqldump bawaan XAMPP untuk mengekspor setiap database ke dalam file .sql secara terpisah.

Dengan begitu, proses penyimpanan, pemindahan, dan pemulihan database menjadi lebih praktis tanpa harus melakukan export satu per satu melalui phpMyAdmin.

📑 Daftar Isi
✨ Fitur Utama
🛠️ Teknologi
📋 Persyaratan
📥 Instalasi dan Konfigurasi
📂 Hasil Backup
♻️ Restore Database
⚠️ Troubleshooting
🔐 Keamanan
📌 Catatan
📄 License
✨ Fitur Utama
🔄 Automatic Backup — Backup seluruh database MySQL secara otomatis.
📁 Separate SQL Files — Setiap database disimpan dalam file .sql terpisah.
🚫 System Database Exclusion — Mengabaikan database sistem MySQL.
⚙️ Stored Procedures & Functions — Mendukung backup prosedur dan fungsi.
🔔 Triggers Support — Mendukung backup triggers.
📅 Events Support — Mendukung backup events.
🛠️ Built-in mysqldump — Menggunakan mysqldump bawaan XAMPP.
📊 Backup Status — Menampilkan informasi backup berhasil atau gagal.
📂 Automatic Directory — Membuat folder penyimpanan backup secara otomatis.
🛠️ Teknologi
Teknologi	Keterangan
PHP	Bahasa pemrograman utama
MySQL / MariaDB	Database management system
XAMPP	Local development environment
mysqldump	Database backup utility
📋 Persyaratan

Sebelum menggunakan project ini, pastikan perangkat Anda sudah memiliki:

Windows 10 atau Windows 11.
XAMPP sudah terinstal.
Apache dan MySQL berjalan melalui XAMPP Control Panel.
PHP dengan fungsi exec() aktif.
File mysqldump.exe tersedia di direktori MySQL XAMPP.

Lokasi default mysqldump:

text
C:\xampp\mysql\bin\mysqldump.exe

📥 Instalasi dan Konfigurasi
1. Clone Repository

Buka terminal atau Command Prompt, kemudian jalankan:

bash
git clone https://github.com/USERNAME/REPOSITORY.git

Ganti USERNAME dan REPOSITORY sesuai dengan repository GitHub Anda.
2. Pindahkan ke Folder XAMPP

Letakkan project di dalam direktori htdocs:

text
C:\xampp\htdocs\backup-database\

3. Struktur Folder Project

Berikut struktur folder project:

text
backup-database/
│
├── backup_database.php
├── README.md
│
└── backup_sql/


Keterangan:

File / Folder	Fungsi
backup_database.php	Script utama untuk menjalankan proses backup database.
README.md	Dokumentasi penggunaan project.
backup_sql/	Folder penyimpanan seluruh hasil backup database.
Catatan: Folder backup_sql/ akan dibuat secara otomatis ketika script dijalankan jika folder tersebut belum tersedia.
4. Konfigurasi Database

Buka file backup_database.php, kemudian sesuaikan konfigurasi koneksi database berikut:

php
$host = "localhost";
$user = "root";
$pass = "";

$mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";


Keterangan konfigurasi:

Parameter	Keterangan
$host	Host server MySQL
$user	Username database MySQL
$pass	Password database MySQL
$mysqldump	Lokasi file mysqldump.exe
Jika MySQL Anda menggunakan password, isi variabel $pass sesuai konfigurasi database.
5. Jalankan XAMPP

Buka XAMPP Control Panel, kemudian aktifkan:

Apache
MySQL

Pastikan kedua service berjalan dengan normal.

6. Jalankan Proses Backup

Buka browser dan akses alamat berikut:

text
http://localhost/backup-database/backup_database.php


Script akan secara otomatis:

Membaca seluruh database yang tersedia.
Mengabaikan database sistem MySQL.
Melakukan backup setiap database.
Menyimpan hasil backup dalam file .sql terpisah.
Menampilkan status proses backup.
📂 Hasil Backup

Seluruh file hasil backup akan disimpan di direktori:

text
backup-database/backup_sql/


Contoh struktur hasil backup:

text
backup_sql/
│
├── database_toko.sql
├── database_sekolah.sql
├── database_inventory.sql
├── database_keuangan.sql
└── database_website.sql


Setiap file SQL berisi struktur tabel dan data dari database masing-masing.

Database sistem yang tidak ikut dibackup:

information_schema
performance_schema
mysql
sys
♻️ Restore Database

Untuk mengembalikan database dari file backup, ikuti langkah berikut:

1. Buat Database Baru

Buka phpMyAdmin melalui browser:

text
http://localhost/phpmyadmin


Kemudian buat database baru dengan nama yang sesuai.

2. Import File SQL
Pilih database tujuan.
Klik menu Import.
Pilih file .sql dari folder backup_sql.
Klik tombol Import atau Go.
Tunggu hingga proses import selesai.

Database akan dipulihkan sesuai dengan isi file backup yang dipilih.

⚠️ Troubleshooting

Berikut beberapa kendala yang mungkin terjadi saat menjalankan script.

1. Error: exec() is disabled

Jika muncul error terkait fungsi exec():

Buka file php.ini.
Cari konfigurasi disable_functions.
Pastikan exec tidak tercantum dalam daftar fungsi yang dinonaktifkan.
Restart Apache melalui XAMPP Control Panel.
2. Error: mysqldump.exe not found

Pastikan lokasi file mysqldump.exe sudah benar.

Lokasi default:

text
C:\xampp\mysql\bin\mysqldump.exe


Jika lokasi instalasi XAMPP berbeda, sesuaikan variabel $mysqldump.

3. Backup Gagal karena Akses Database

Pastikan:

Username dan password MySQL sudah benar.
MySQL sedang berjalan.
User database memiliki hak akses yang diperlukan untuk membaca database dan objek terkait.
4. File SQL Kosong

Beberapa hal yang perlu diperiksa:

Pastikan service MySQL sedang berjalan.
Pastikan database memiliki data.
Periksa pesan error yang ditampilkan oleh script.
Pastikan proses mysqldump berhasil dijalankan.
🔐 Keamanan

Beberapa hal penting yang perlu diperhatikan:

Jangan mengunggah file backup database yang berisi data pribadi atau informasi rahasia ke repository publik.
Hindari menyimpan password database secara langsung di repository publik.
Batasi akses ke folder backup agar tidak dapat diakses oleh pihak yang tidak berwenang.
Sebaiknya tambahkan folder backup ke .gitignore.

Contoh konfigurasi .gitignore:

gitignore
# Ignore database backup files
/backup_sql/

Penting: Pastikan file backup tersimpan di lokasi yang aman dan lakukan pengujian restore secara berkala untuk memastikan backup dapat digunakan.
📌 Catatan
Project ini ditujukan untuk penggunaan lokal menggunakan XAMPP pada Windows.
Proses backup menggunakan utility mysqldump.
Tidak perlu melakukan export database satu per satu melalui phpMyAdmin.
Setiap database akan menghasilkan file SQL tersendiri.
Pastikan konfigurasi MySQL dan lokasi mysqldump.exe sudah sesuai sebelum menjalankan script.
📄 License

Project ini bebas digunakan dan dimodifikasi untuk kebutuhan pribadi maupun pengembangan aplikasi.

<p align="center">
<b>Developed with ❤️ using PHP & MySQL</b>
<br>
<sub>Simple • Practical • Automatic Database Backup</sub>
</p>
