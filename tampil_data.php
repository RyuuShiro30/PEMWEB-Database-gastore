<?php
// Konfigurasi koneksi ke PostgreSQL
$host = "localhost";
$port = "5432";
$dbname = "gastore";  
$user = "postgres";
$password = "113005";     

// Membuat koneksi
$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

// Cek koneksi
if (!$conn) {
    die("Koneksi ke database gagal: " . pg_last_error());
}

// Query untuk mengambil data dari tabel game
$query = "SELECT * FROM game ORDER BY id ASC";
$result = pg_query($conn, $query);

// Cek hasil query
if (!$result) {
    die("Query gagal dijalankan: " . pg_last_error());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Game</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f2f2f2;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: white;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: yellow;
        }
    </style>
</head>
<body>

<h2>Daftar Game di Database</h2>

<table>
    <tr>
        <th>ID Game</th>
        <th>Nama Game</th>
        <th>Kategori Game</th>
        <th>Harga</th>
        <th>Link Top Up</th>
    </tr>

    <?php
    // Menampilkan data hasil query
    while ($row = pg_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nama_game']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kategori']) . "</td>";
        echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
        echo "<td>" . htmlspecialchars($row['link']) . "</td>";
        echo "</tr>";
    }

    // Menutup koneksi
    pg_close($conn);
    ?>
</table>

</body>
</html>
