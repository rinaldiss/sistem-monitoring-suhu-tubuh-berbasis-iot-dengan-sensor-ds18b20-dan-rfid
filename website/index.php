<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aplikasi Pengukuran Suhu Badan Pasien</title>
  <style>
    /* Umum */
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f4f7f6;
      margin: 0;
      padding: 0;
      color: #333;
    }
    h2, h3 {
      text-align: center;
      color: #005f6a;
    }
    h2 {
      margin-top: 20px;
    }

    /* Status Box */
    #status {
      background-color: #f9f9f9;
      border: 2px solid #ccc;
      border-radius: 8px;
      padding: 15px;
      margin: 20px auto;
      width: 80%;
      max-width: 600px;
      font-size: 1.2em;
      text-align: center;
      color: #333;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Tabel */
    table {
      width: 90%;
      margin: 20px auto;
      border-collapse: collapse;
      background-color: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    th, td {
      padding: 12px;
      text-align: center;
      font-size: 1em;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #005f6a;
      color: #fff;
    }
    tr:hover {
      background-color: #f2f2f2;
    }

    /* Responsif */
    @media (max-width: 768px) {
      table {
        width: 100%;
      }
      #status {
        width: 95%;
        font-size: 1.1em;
      }
    }
  </style>
</head>
<body>

  <h2>Aplikasi Pengukuran Suhu Tubuh Pasien</h2>
  <div id="status">Menunggu pengukuran...</div>

  <script>
    // Update status setiap detik
    setInterval(() => {
      fetch('status.json?nocache=' + Date.now())
        .then(response => response.json())
        .then(data => {
          if (data && 'id' in data && 'counter' in data && 'suhu' in data) {
            document.getElementById("status").innerHTML =
              `ID: ${data.id}<br>Nama: ${data.nama}<br>Countdown: ${data.counter} detik<br>Suhu: ${data.suhu} &deg;C`;
          } else {
            document.getElementById("status").innerHTML = "Menunggu pengukuran...";
          }
        })
        .catch(error => {
          console.error('Error fetching status:', error);
          document.getElementById("status").innerHTML = "Error memuat data";
        });
    }, 1000); // Polling setiap 1 detik

    // Polling tabel riwayat pengukuran
    setInterval(() => {
      fetch('tabel.php')
        .then(res => res.text())
        .then(html => {
          document.getElementById("tabel-isi").innerHTML = html;
        })
        .catch(error => console.error('Error fetching table:', error));
    }, 1000); // Polling setiap 1 detik
  </script>

  <h3>Riwayat Pengukuran</h3>
  <table>
    <thead>
      <tr><th>Waktu</th><th>Nama</th><th>ID RFID</th><th>Suhu (&deg;C)</th></tr>
    </thead>
    <tbody id="tabel-isi">
      <!-- Data akan otomatis diisi -->
    </tbody>
  </table>

</body>
</html>
