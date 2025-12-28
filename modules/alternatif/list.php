<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../../../login.php");
    exit;
}

include __DIR__ . "/../../config/database.php";


// Pastikan koneksi berhasil
if (!isset($conn)) {
    die("Variabel koneksi tidak ditemukan. Periksa file database.php.");
}

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Query untuk mengambil data alternatif
$data = mysqli_query($conn, "SELECT * FROM alternatif");

if (!$data) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Alternatif</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f9;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            color: #fff;
        }

        .btn-add {
            background-color: #28a745;
        }

        .btn-edit {
            background-color: #007bff;
        }

        .btn-delete {
            background-color: #dc3545;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #343a40;
            color: #ffffff;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e9ecef;
        }

        .aksi a {
            margin: 0 3px;
        }

        .top-bar {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h2>Data Alternatif (Strategi Penjualan)</h2>

<div class="top-bar">
    <a href="add.php" class="btn btn-add">+ Tambah Alternatif</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Alternatif</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nama_alternatif']; ?></td>
        <td><?php echo $row['deskripsi']; ?></td>
        <td class="aksi">
            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
            <a href="delete.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-delete"
               onclick="return confirm('Hapus alternatif?')">
               Hapus
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
