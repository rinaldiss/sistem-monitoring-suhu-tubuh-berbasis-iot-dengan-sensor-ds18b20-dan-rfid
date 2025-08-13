//<?php
//$koneksi = new mysqli("localhost", "root", "", "db_test");
//$id_user = $_GET['id_user'] ?? '';
//$stmt = $koneksi->prepare("SELECT id FROM user WHERE id_user = ?");
//$stmt->bind_param("s", $id_user);
//$stmt->execute();
//$stmt->store_result();
//echo json_encode(['exists' => $stmt->num_rows > 0]);

<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_pengukuransuhu";

header('Content-Type: application/json');

try {
    // Koneksi
    $mysqli = new mysqli($host, $user, $pass, $dbname);
    if ($mysqli->connect_error) {
        throw new Exception("Koneksi gagal: " . $mysqli->connect_error);
    }

    // Ambil dan filter input
    $id_user = isset($_GET['id_user']) ? trim($_GET['id_user']) : '';

    if ($id_user === '') {
        echo json_encode(['exists' => false]);
        exit;
    }

    // Gunakan prepared statement
    $stmt = $mysqli->prepare("SELECT id FROM data_log WHERE id_user = ?");
    $stmt->bind_param("s", $id_user);
    $stmt->execute();
    $stmt->store_result();

    echo json_encode(['exists' => $stmt->num_rows > 0]);
    $stmt->close();
    $mysqli->close();
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
