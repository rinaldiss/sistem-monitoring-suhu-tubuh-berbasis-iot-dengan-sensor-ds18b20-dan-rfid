<?php
// Konfigurasi koneksi
$host = "localhost";
$user = "root"; // Ganti sesuai konfigurasi Anda
$pass = "";     // Ganti sesuai konfigurasi Anda
$dbname = "db_pengukuransuhu";

// Koneksi ke database
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data terakhir (misalnya 50 baris terakhir, terbaru di atas)
$sql = "SELECT datetime, nama, id_user, suhu FROM data_log ORDER BY datetime DESC LIMIT 50";
$result = $conn->query($sql);

// Tampilkan sebagai baris tabel
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        //$waktu = htmlspecialchars($row['datetime']);
	$waktu = htmlspecialchars($row['datetime'] ?? 'NULL');
	$nama = htmlspecialchars($row['nama']);
        $id = htmlspecialchars($row['id_user']);
        //$suhu = htmlspecialchars($row['suhu']);
	$suhu = htmlspecialchars($row['suhu'] ?? 'NULL');
        echo "<tr><td>$waktu</td><td>$nama</td><td>$id</td><td>$suhu</td></tr>";
    }
} else {
    echo "<tr><td colspan='3'>Belum ada data.</td></tr>";
}

$conn->close();
?>
