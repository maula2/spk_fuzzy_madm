<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../../login.php");
}

include "../../config/database.php";

if (isset($_POST['save'])) {
    $nama   = $_POST['nama_kriteria'];
    $tipe   = $_POST['tipe'];
    $bobot  = $_POST['bobot'];

    mysqli_query($conn, "INSERT INTO kriteria(nama_kriteria, tipe, bobot)
                            VALUES('$nama', '$tipe', '$bobot')");
    header("Location: list.php");
}
?>

<h2>Tambah Kriteria</h2>

<form method="POST">
    Nama Kriteria:<br>
    <input type="text" name="nama_kriteria" required><br><br>

    Tipe:<br>
    <select name="tipe">
        <option value="benefit">Benefit</option>
        <option value="cost">Cost</option>
    </select>
    <br><br>

    Bobot (0.1 - 1.0):<br>
    <input type="number" step="0.01" name="bobot" required><br><br>

    <button type="submit" name="save">Simpan</button>
</form>