MySQL Database Backup - XAMPP

Script PHP sederhana untuk melakukan backup seluruh database MySQL pada XAMPP Windows secara otomatis menggunakan mysqldump.

Setiap database akan diekspor menjadi file SQL terpisah sehingga memudahkan proses penyimpanan, pemindahan, dan pemulihan database.

✨ Fitur
Backup seluruh database MySQL secara otomatis.
Setiap database disimpan dalam file .sql terpisah.
Mengabaikan database sistem MySQL.
Mendukung backup Stored Procedures dan Functions.
Mendukung backup Triggers.
Mendukung backup Events.
Menggunakan mysqldump bawaan XAMPP.
Menampilkan status backup berhasil atau gagal.
Otomatis membuat folder penyimpanan backup.
🛠️ Teknologi
PHP
MySQL / MariaDB
XAMPP
mysqldump
📋 Persyaratan

Pastikan perangkat Anda sudah memiliki:

Windows 10 atau Windows 11.
XAMPP sudah terinstal.
Apache dan MySQL berjalan.
PHP dengan fungsi exec() aktif.
File mysqldump.exe tersedia di folder MySQL XAMPP.

Lokasi default mysqldump:

text
C:\xampp\mysql\bin\mysqldump.exe

📥 Instalasi
1. Clone Repository
bash
git clone https://github.com/USERNAME/REPOSITORY.git


Ganti USERNAME dan REPOSITORY sesuai repository GitHub Anda.

2. Pindahkan ke Folder XAMPP

Letakkan file project di dalam:

text
C:\xampp\htdocs\backup-database\


Struktur folder:

text
backup-database/
├── backup_database.php
├── README.md
└── backup_sql/


Folder backup_sql akan dibuat otomatis ketika proses backup dijalankan.

3. Konfigurasi Database

Buka file backup_database.php, kemudian sesuaikan konfigurasi berikut:

php
$host = "localhost";
$user = "root";
$pass = "";

$mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";


Keterangan:

Parameter	Keterangan
$host	Host MySQL
$user	Username MySQL
$pass	Password MySQL
$mysqldump	Lokasi mysqldump.exe

Jika MySQL menggunakan password, isi variabel $pass sesuai konfigurasi database Anda.

4. Jalankan XAMPP

Buka XAMPP Control Panel dan aktifkan:

Apache
MySQL
5. Jalankan Backup

Buka browser dan akses:

text
http://localhost/backup-database/backup_database.php


Script akan otomatis membaca seluruh database yang tersedia dan melakukan backup satu per satu.

📂 Hasil Backup

File hasil backup akan disimpan di folder:

text
backup-database/backup_sql/


Contoh hasil:

text
backup_sql/
├── database_toko.sql
├── database_sekolah.sql
├── database_inventory.sql
├── database_keuangan.sql
└── database_website.sql


Setiap file SQL berisi struktur tabel dan data dari database masing-masing.

Database sistem berikut tidak ikut dibackup:

information_schema
performance_schema
mysql
sys
♻️ Restore Database

Untuk mengembalikan database dari file backup:

1. Buat Database Baru

Buka phpMyAdmin:

text
http://localhost/phpmyadmin


Buat database dengan nama yang sesuai.

2. Import File SQL
Pilih database tujuan.
Klik menu Import.
Pilih file .sql dari folder backup_sql.
Klik Import atau Go.
Tunggu hingga proses selesai.
⚠️ Troubleshooting
1. Error: exec() is disabled

Jika muncul error terkait fungsi exec():

Buka file php.ini.
Cari konfigurasi disable_functions.
Pastikan exec tidak tercantum dalam daftar fungsi yang dinonaktifkan.
Restart Apache melalui XAMPP Control Panel.
2. Error: mysqldump.exe not found

Pastikan lokasi mysqldump.exe sudah benar.

Lokasi default:

text
C:\xampp\mysql\bin\mysqldump.exe

3. Backup gagal karena akses database

Pastikan username dan password MySQL sudah benar serta memiliki hak akses untuk membaca database dan objek terkait.

4. File SQL kosong

Pastikan MySQL sedang berjalan dan periksa pesan error yang ditampilkan oleh script.

🔐 Keamanan
Jangan mengunggah file backup database yang berisi data pribadi atau informasi rahasia ke repository publik.
Jangan menyimpan password database dalam repository publik.
Sebaiknya tambahkan folder backup ke .gitignore.

Contoh .gitignore:

gitignore
/backup_sql/

📌 Catatan

Project ini ditujukan untuk penggunaan lokal menggunakan XAMPP pada Windows.

Backup dilakukan menggunakan mysqldump sehingga tidak memerlukan proses export database satu per satu melalui phpMyAdmin.

Pastikan hasil backup tersimpan dengan baik dan lakukan pengujian restore secara berkala.

📄 License

Project ini bebas digunakan dan dimodifikasi untuk kebutuhan pribadi maupun pengembangan aplikasi.

Developed with PHP & MySQL
