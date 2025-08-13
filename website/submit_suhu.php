<?php
// Konfigurasi database
$host = "localhost";
$user = "root"; // sesuaikan
$pass = "";     // sesuaikan
$dbname = "db_pengukuransuhu";

// Koneksi ke database
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Koneksi gagal: " . $conn->connect_error]));
}

// Validasi dan ambil data POST
$id_user = isset($_POST['id']) ? trim($_POST['id']) : '';
$suhu = isset($_POST['suhu']) && is_numeric($_POST['suhu']) ? floatval($_POST['suhu']) : null;

// Validasi input
if (empty($id_user) || is_null($suhu)) {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap atau suhu tidak valid."]);
    exit;
}

// Tanggal dan waktu saat ini
date_default_timezone_set('Asia/Jakarta');
$datetime = date("Y-m-d H:i:s");

// Query UPDATE
$stmt = $conn->prepare("UPDATE data_log SET datetime = ?, suhu = ? WHERE id_user = ?");
$stmt->bind_param("sds", $datetime, $suhu, $id_user);

// Eksekusi dan tangani respon
if ($stmt->execute()) {
    echo json_encode(["status" => "ok", "message" => "Data berhasil diupdate."]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal update: " . $stmt->error]);
}

// Tutup koneksi
$stmt->close();
$conn->close();
?>
