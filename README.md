<div align="center">

# 🗄️ MySQL Database Backup for XAMPP

**Backup seluruh database MySQL di XAMPP Windows hanya dengan sekali akses.**

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)
![Windows](https://img.shields.io/badge/Windows%2010%20%7C%2011-0078D6?style=for-the-badge)

</div>

---

Script PHP sederhana untuk mem-backup seluruh database MySQL secara otomatis menggunakan `mysqldump`. Setiap database diekspor menjadi file `.sql` terpisah, sehingga mudah disimpan, dipindahkan, dan dipulihkan.

## 📑 Daftar Isi

- [Fitur](#-fitur)
- [Persyaratan](#-persyaratan)
- [Instalasi](#-instalasi)
- [Hasil Backup](#-hasil-backup)
- [Restore Database](#-restore-database)
- [Troubleshooting](#-troubleshooting)
- [Keamanan](#-keamanan)
- [Lisensi](#-lisensi)

## ✨ Fitur

| Fitur | Keterangan |
| --- | --- |
| 🔁 Backup otomatis | Seluruh database diproses satu per satu |
| 📄 File terpisah | Satu database menjadi satu file `.sql` |
| 🚫 Filter database sistem | Database bawaan MySQL diabaikan |
| 🧩 Objek lengkap | Mendukung Stored Procedures, Functions, Triggers, dan Events |
| 📁 Folder otomatis | Folder backup dibuat jika belum ada |
| ✅ Status proses | Menampilkan backup berhasil atau gagal |

**Teknologi:** PHP · MySQL / MariaDB · XAMPP · mysqldump

## 📋 Persyaratan

- Windows 10 atau Windows 11
- XAMPP sudah terinstal
- Apache dan MySQL dalam keadaan berjalan
- Fungsi PHP `exec()` aktif
- File `mysqldump.exe` tersedia, dengan lokasi default:

```text
C:\xampp\mysql\bin\mysqldump.exe
```

## 📥 Instalasi

### 1. Clone repository

```bash
cd C:\xampp\htdocs
git clone https://github.com/USERNAME/REPOSITORY.git backup-database
```

> [!NOTE]
> Ganti `USERNAME` dan `REPOSITORY` sesuai repository GitHub Anda.

Struktur folder:

```text
backup-database/
├── backup_database.php
├── README.md
└── backup_sql/          # dibuat otomatis saat backup dijalankan
```

### 2. Konfigurasi database

Buka `backup_database.php`, lalu sesuaikan bagian berikut:

```php
$host = "localhost";
$user = "root";
$pass = "";

$mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";
```

| Parameter | Keterangan |
| --- | --- |
| `$host` | Host MySQL |
| `$user` | Username MySQL |
| `$pass` | Password MySQL (kosongkan jika tidak ada) |
| `$mysqldump` | Lokasi `mysqldump.exe` |

### 3. Jalankan XAMPP

Buka **XAMPP Control Panel**, lalu aktifkan **Apache** dan **MySQL**.

### 4. Jalankan backup

Akses alamat berikut di browser:

```text
http://localhost/backup-database/backup_database.php
```

## 📂 Hasil Backup

File hasil backup tersimpan di folder `backup-database/backup_sql/`:

```text
backup_sql/
├── database_toko.sql
├── database_sekolah.sql
├── database_inventory.sql
├── database_keuangan.sql
└── database_website.sql
```

Setiap file berisi struktur tabel dan data dari masing-masing database.

Database sistem berikut **tidak ikut** di-backup:

`information_schema` · `performance_schema` · `mysql` · `sys`

## 🔄 Restore Database

1. Buka phpMyAdmin di `http://localhost/phpmyadmin`.
2. Buat database baru dengan nama yang sesuai.
3. Pilih database tersebut, lalu klik menu **Import**.
4. Pilih file `.sql` dari folder `backup_sql`.
5. Klik **Import** atau **Go**, lalu tunggu hingga selesai.

## 🚧 Troubleshooting

<details>
<summary><b>Error: <code>exec()</code> is disabled</b></summary>
<br>

1. Buka file `php.ini`.
2. Cari konfigurasi `disable_functions`.
3. Pastikan `exec` tidak ada dalam daftar tersebut.
4. Restart Apache melalui XAMPP Control Panel.

</details>

<details>
<summary><b>Error: <code>mysqldump.exe</code> not found</b></summary>
<br>

Pastikan nilai `$mysqldump` sudah benar. Lokasi default:

```text
C:\xampp\mysql\bin\mysqldump.exe
```

</details>

<details>
<summary><b>Backup gagal karena akses database</b></summary>
<br>

Pastikan username dan password MySQL benar, serta memiliki hak akses untuk membaca database dan objek terkait.

</details>

<details>
<summary><b>File SQL kosong</b></summary>
<br>

Pastikan MySQL sedang berjalan, lalu periksa pesan error yang ditampilkan script.

</details>

## 🔐 Keamanan

> [!WARNING]
> - Jangan mengunggah file backup berisi data pribadi atau rahasia ke repository publik.
> - Jangan menyimpan password database dalam repository publik.
> - Jangan menaruh script ini di server yang bisa diakses publik.

Tambahkan folder backup ke `.gitignore`:

```gitignore
/backup_sql/
```

## 📌 Catatan

Project ini ditujukan untuk penggunaan **lokal** dengan XAMPP di Windows. Lakukan uji restore secara berkala untuk memastikan file backup benar-benar bisa digunakan.

## 📄 Lisensi

Project ini bebas digunakan dan dimodifikasi untuk kebutuhan pribadi maupun pengembangan aplikasi.

---

<div align="center">

**Developed with ❤️ using PHP & MySQL**

</div>
