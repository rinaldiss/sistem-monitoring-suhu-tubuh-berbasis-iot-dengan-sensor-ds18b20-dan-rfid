<?php
header('Content-Type: application/json');

$id = $_GET['id'] ?? '';
$conn = new mysqli("localhost", "root", "", "db_pengukuransuhu");

$response = ['valid' => false, 'id' => $id, 'nama' => null];
if ($conn->connect_error) {
    die("Koneksi gagal");
}

$sql = "SELECT nama FROM data_log WHERE id_user = '$id' LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $response['valid'] = true;
    $response['nama'] = $row['nama'];
} else {
    // Jika ID tidak ditemukan, berikan pesan error
    $response['message'] = 'ID tidak dikenali';
}

$data = [
    'id' => $id,
    'nama' => "...",
    'counter' => 0,
    'suhu' => 0
];

file_put_contents('status.json', json_encode($data));
//echo json_encode(["status" => "ok"]);
// Simpan ke file status.json
//file_put_contents("status.json", json_encode($response));

// Mengembalikan data dalam format JSON untuk diproses di index.php
echo json_encode($response);
?>
