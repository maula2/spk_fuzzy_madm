<?php
session_start();

// Batasi akses hanya untuk admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Unauthorized access.");
}

// Include file koneksi database
include "../../config/database.php";

// Pastikan $conn tersedia
if (!isset($conn)) {
    die("Koneksi database tidak ditemukan. Periksa file database.php.");
}

// Proses tambah user jika form disubmit
if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // Hash password secara aman
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Gunakan prepared statement agar aman
    $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $username, $hashedPassword, $role);

    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, redirect ke list.php
        header("Location: list.php");
        exit;
    } else {
        echo "Gagal menambahkan user: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User Baru</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        input, select, button { padding: 5px; margin: 5px 0; width: 200px; }
        button { width: 100px; }
    </style>
</head>
<body>
    <h2>Tambah User Baru</h2>
    <form method="POST">
        <label>Username :</label><br>
        <input type="text" name="username" required><br>   

        <label>Password :</label><br>
        <input type="password" name="password" required><br>

        <label>Role :</label><br>
        <select name="role" required>
            <option value="admin">Admin</option>
            <option value="manager">Manager</option>
        </select><br><br>

        <button type="submit" name="submit">Simpan</button>
    </form>
</body>
</html>
