
<?php

$host = "localhost";
$user = "root";
$pass = "";
$folder = __DIR__ . "/backup_sql/";

// Buat folder backup jika belum ada
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

// Koneksi MySQL
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil semua database
$result = $conn->query("SHOW DATABASES");

while ($row = $result->fetch_assoc()) {

    $database = $row['Database'];

    // Abaikan database sistem
    if (in_array($database, [
        'information_schema',
        'performance_schema',
        'mysql',
        'sys'
    ])) {
        continue;
    }

    $filename = $folder . $database . ".sql";

    // Jalankan mysqldump
    $command = "mysqldump"
        . " -h " . escapeshellarg($host)
        . " -u " . escapeshellarg($user)
        . " -p" . escapeshellarg($pass)
        . " " . escapeshellarg($database)
        . " > " . escapeshellarg($filename);

    exec($command, $output, $returnCode);

    if ($returnCode === 0) {
        echo "Berhasil backup: $database <br>";
    } else {
        echo "Gagal backup: $database <br>";
    }
}

$conn->close();

echo "<br>Proses backup selesai.";
