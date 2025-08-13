<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_pengukuransuhu";

// Koneksi awal tanpa database
$koneksi = new mysqli($host, $user, $pass);
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Cek dan buat database jika belum ada
$koneksi->query("CREATE DATABASE IF NOT EXISTS $dbname");

// Pilih database
$koneksi->select_db($dbname);

// Cek dan buat tabel jika belum ada
$koneksi->query("CREATE TABLE IF NOT EXISTS data_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    id_user VARCHAR(100) NOT NULL UNIQUE,
    datetime DATETIME DEFAULT CURRENT_TIMESTAMP,
    suhu FLOAT
)");

$nama = "";
$id_user = "";
$msg = "";
$form_data = ['nama' => '', 'id_user' => ''];
$edit_mode = false;

// Simpan Data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $id_user = $_POST['id_user'];
    $id = $_POST['id'] ?? '';

    if (!empty($id)) {
        // Edit: Cek apakah id_user duplikat untuk selain id yang sedang diedit
        $check = $koneksi->prepare("SELECT id FROM data_log WHERE id_user=? AND id!=?");
        $check->bind_param("si", $id_user, $id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $msg = "ID User '$id_user' sudah digunakan.";
            $form_data = ['nama' => $nama, 'id_user' => $id_user];
            $edit_mode = true;
        } else {
            $stmt = $koneksi->prepare("UPDATE data_log SET nama=?, id_user=? WHERE id=?");
            $stmt->bind_param("ssi", $nama, $id_user, $id);
            $stmt->execute();
            header("Location: data_entry.php");
            exit;
        }
    } else {
        // Tambah data baru
        $check = $koneksi->prepare("SELECT id FROM data_log WHERE id_user=?");
        $check->bind_param("s", $id_user);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $msg = "ID User '$id_user' sudah digunakan.";
            $form_data = ['nama' => $nama, 'id_user' => $id_user];
            $edit_mode = true;
        } else {
            $stmt = $koneksi->prepare("INSERT INTO data_log (nama, id_user) VALUES (?, ?)");
            $stmt->bind_param("ss", $nama, $id_user);
            $stmt->execute();
            header("Location: data_entry.php");
            exit;
        }
    }
}

// Edit Data
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_mode = true;
    $result = $koneksi->query("SELECT * FROM data_log WHERE id=$id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $form_data = ['nama' => $row['nama'], 'id_user' => $row['id_user'], 'id' => $row['id']];
    }
}

// Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $koneksi->query("DELETE FROM data_log WHERE id=$id");
    header("Location: data_entry.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Form User</title>
    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: #f7f9fc;
            padding: 20px;
        }
        .container {
            max-width: 700px;
            margin: auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 24px;
        }
        form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        form input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .message {
            color: #d8000c;
            background-color: #ffd2d2;
            padding: 10px;
            border: 1px solid #d8000c;
            border-radius: 6px;
            margin-top: 10px;
        }
        .btn {
            margin-top: 20px;
            padding: 10px 16px;
            background-color: #007bff;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f1f1f1;
        }
        .actions a {
            margin-right: 10px;
            text-decoration: none;
            color: #007bff;
        }
        .actions a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2><?= isset($form_data['id']) ? "Edit Data User" : "Form Entry Data User" ?></h2>

    <?php if (!empty($msg)): ?>
        <div class="message"><?= $msg ?></div>
    <?php endif; ?>

    <?php if ($edit_mode || $_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($msg)): ?>
    <form method="post">
        <input type="hidden" name="id" value="<?= $form_data['id'] ?? '' ?>">

        <label>Nama:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($form_data['nama']) ?>" required>

        <label>ID User:</label>
        <input type="text" name="id_user" value="<?= htmlspecialchars($form_data['id_user']) ?>" required>

        <button class="btn" type="submit">Simpan</button>
    </form>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>ID User</th>
                <th>Edit/Hapus</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = $koneksi->query("SELECT * FROM data_log ORDER BY id DESC");
        $idx = 1;
        while ($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?= $idx ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['id_user']) ?></td>
                <td class="actions">
                    <a href="?edit=<?= $row['id'] ?>">Edit</a>
                    <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
        <?php
	    $idx++;
	    endwhile;
	?>
        </tbody>
    </table>
</div>

</body>
</html>
