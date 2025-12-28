<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak. Hanya admin yang dapat mengakses halaman ini.");
}

include "../../config/database.php";
$query = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen User</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 16px;
            background: #2f5597;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .btn:hover {
            background: #1e3f75;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #2f5597;
            color: white;
            padding: 12px;
            text-align: left;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f5ff;
        }

        .aksi a {
            margin-right: 8px;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 13px;
            text-decoration: none;
            color: white;
        }

        .edit {
            background: #ffc107;
        }

        .hapus {
            background: #dc3545;
        }

        .edit:hover {
            background: #e0a800;
        }

        .hapus:hover {
            background: #c82333;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="top-bar">
        <h2>👤 Manajemen User</h2>
        <a href="add.php" class="btn">+ Tambah User</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php while ($data = mysqli_fetch_array($query)) { ?>
        <tr>
            <td><?= $data['id']; ?></td>
            <td><?= $data['username']; ?></td>
            <td><?= ucfirst($data['role']); ?></td>
            <td class="aksi">
                <a class="edit" href="edit.php?id=<?= $data['id']; ?>">Edit</a>
                <a class="hapus" href="delete.php?id=<?= $data['id']; ?>"
                   onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
