<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: ../../login.php");
    exit;
}

// Include koneksi database
include "../../config/database.php";

// Pastikan variabel koneksi benar
if (!isset($koneksi)) {
    die("Koneksi database tidak ditemukan. Periksa file database.php.");
}

// Ambil id dari GET dan pastikan angka
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data alternatif
$q = mysqli_query($koneksi, "SELECT * FROM alternatif WHERE id = $id");
if (!$q) {
    die("Query error: " . mysqli_error($koneksi));
}
$a = mysqli_fetch_assoc($q);

// Proses update
if (isset($_POST['update'])) {
    $id        = intval($_POST['id']);
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama_alternatif']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $update = mysqli_query($koneksi,
        "UPDATE alternatif SET
            nama_alternatif='$nama',
            deskripsi='$deskripsi'
         WHERE id=$id"
    );

    if ($update) {
        header("Location: list.php");
        exit;
    } else {
        echo "Update gagal: " . mysqli_error($koneksi);
    }
}
?>

<h2>Edit Alternatif</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <label>Nama Alternatif:</label><br>
    <input type="text" name="nama_alternatif" value="<?php echo htmlspecialchars($a['nama_alternatif']); ?>" required><br><br>

    <label>Deskripsi:</label><br>
    <textarea name="deskripsi" rows="4"><?php echo htmlspecialchars($a['deskripsi']); ?></textarea><br><br>

    <button type="submit" name="update">Update</button>
</form>
