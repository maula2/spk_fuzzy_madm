<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../../login.php");
}

include "../../config/database.php";

if (isset($_POST['save'])) {
    $nama = $_POST['nama_alternatif'];
    $desk = $_POST['deskripsi'];

    mysqli_query($koneksi, "INSERT INTO alternatif(nama_alternatif, deskripsi)
                            VALUES('$nama', '$desk')");

    header("Location: list.php");
}
?>

<h2>Tambah Alternatif</h2>

<form method="POST">
    Nama Alternatif:<br>
    <input type="text" name="nama_alternatif" required><br><br>

    Deskripsi:<br>
    <textarea name="deskripsi" rows="4"></textarea><br><br>

    <button type="submit" name="save">Simpan</button>
</form>