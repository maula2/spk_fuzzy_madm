<?php
session_start();
$_SESSION['username'] = "admin";
$_SESSION['role'] = "admin";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title> SPK Fuzzy MADM</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f4f6f9;
        }

        /* HEADER */
        .header {
            background: #2f5597;
            color: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            margin: 0;
        }

        .logout {
            background: #ff4d4d;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        /* CONTENT */
        .container {
            padding: 30px;
        }

        .welcome-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        .welcome-box h3 {
            margin: 0 0 5px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
            text-align: center;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .card h4 {
            margin-bottom: 10px;
        }

        .card p {
            color: #666;
            font-size: 14px;
        }

        .card a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 18px;
            background: #2f5597;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .card a:hover {
            background: #1e3f75;
        }

        footer {
            margin-top: 40px;
            text-align: center;
            color: #888;
            font-size: 13px;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h2>Sistem Pendukung Keputusan Penentuan Penjualan</h2>
    <a href="logout.php" class="logout">Logout</a>

</div>

<!-- CONTENT -->
<div class="container">

    <div class="welcome-box">
        <h3>Selamat datang, <?= $_SESSION['username']; ?> 👋</h3>
        <p>Role Anda: <b><?= $_SESSION['role']; ?></b></p>
    </div>

    <div class="cards">
        <div class="card">
            <h4>👤 Manajemen User</h4>
            <p>Mengelola data pengguna dan hak akses sistem.</p>
            <a href="modules/user/list.php">Masuk</a>
        </div>

        <div class="card">
            <h4>📊 Manajemen Kriteria</h4>
            <p>Mengelola kriteria dan bobot fuzzy penilaian.</p>
            <a href="modules/kriteria/list.php">Masuk</a>
        </div>

        <div class="card">
            <h4>📦 Manajemen Alternatif</h4>
            <p>Mengelola strategi peningkatan penjualan.</p>
            <a href="modules/alternatif/list.php">Masuk</a>
        </div>
    </div>

    <footer>
        <p>© <?= date('Y'); ?> SPK Fuzzy MADM | Ilham Maulana</p>
    </footer>

</div>

</body>
</html>
