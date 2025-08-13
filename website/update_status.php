<?php
$id = $_GET['id'] ?? '';
$counter = $_GET['counter'] ?? '';
$suhu = $_GET['suhu'] ?? '';
$nama = null;

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "db_pengukuransuhu");
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Koneksi gagal: " . $conn->connect_error]));
}

// Ambil nama dari tabel data_log
$sql = "SELECT nama FROM data_log WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $nama = $row['nama'];
}

$stmt->close();
$conn->close();

// Gabungkan data
$data = [
    'id' => $id,
    'nama' => $nama,
    'counter' => $counter,
    'suhu' => $suhu
];

// Simpan ke file status.json
file_put_contents('status.json', json_encode($data));
echo json_encode(["status" => "ok", "data" => $data]);
?>
