<?php
session_start();
include "../../config/database.php";

// Validasi koneksi
if (!isset($conn)) {
    die("Variabel koneksi tidak ditemukan. Periksa database.php");
}

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Ambil data kriteria
$query = "SELECT * FROM kriteria";
$kriteria = mysqli_query($conn, $query);

if (!$kriteria) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kriteria</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 4px;
            color: white;
            font-size: 14px;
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
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #343a40;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e9ecef;
        }

        .aksi a {
            margin: 0 4px;
        }
    </style>
</head>
<body>

<h2>Data Kriteria</h2>

<a href="add.php" class="btn btn-add">+ Tambah Kriteria</a>
<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Kriteria</th>
        <th>Tipe</th>
        <th>Bobot</th>
        <th>Aksi</th>
    </tr>

    <?php if (mysqli_num_rows($kriteria) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($kriteria)) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= htmlspecialchars($row['nama_kriteria']); ?></td>
            <td><?= ucfirst($row['tipe']); ?></td>
            <td><?= $row['bobot']; ?></td>
            <td class="aksi">
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                <a href="delete.php?id=<?= $row['id']; ?>" 
                   class="btn btn-delete"
                   onclick="return confirm('Yakin ingin menghapus kriteria ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="5">Data kriteria belum tersedia</td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
