<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "kantin";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$result = $conn->query("SELECT nama, email, created_at FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengguna Kantin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            padding-top: 40px;
            text-align: center;
        }
        table {
            margin: 30px auto;
            border-collapse: collapse;
            width: 80%;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }
        th {
            background-color: purple;
            color: white;
        }
        tr:nth-child(even) { background-color: #f9f9f9; }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background-color: purple;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
        }
        a:hover {
            background-color: purple;
        }
    </style>
</head>
<body>
    <h2>Daftar Pengguna Terdaftar</h2>

    <a href="registrasi.php">+ Tambah Pengguna Baru</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Tanggal Registrasi</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            $no = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['nama']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['created_at']}</td>
                      </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='4'>Belum ada pengguna terdaftar.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
