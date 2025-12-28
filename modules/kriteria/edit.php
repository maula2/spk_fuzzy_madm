<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../../login.php");
}

include "../../config/database.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM kriteria WHERE id=$id");
$k = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama   = $_POST['nama_kriteria'];
    $tipe   = $_POST['tipe'];
    $bobot  = $_POST['bobot'];

    $stmt = mysqli_prepare($conn, "UPDATE kriteria SET nama_kriteria=?, tipe=?, bobot=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssdi", $nama, $tipe, $bobot, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: list.php");
}
?>

<h2>Edit Kriteria</h2>

<form method="POST">
    Nama Kriteria:<br>
    <input type="text" name="nama_kriteria" value="<?php echo $k['nama_kriteria']; ?>" required><br><br>

    Tipe:<br>
    <select name="tipe">
        <option value="benefit" <?php if($k['tipe']=='benefit') echo 'selected'; ?>>Benefit</option>
        <option value="cost" <?php if($k['tipe']=='cost') echo 'selected'; ?>>Cost</option>
    </select>
    <br><br>

    Bobot (0.1 - 1.0):<br>
    <input type="number" step="0.01" name="bobot" value="<?php echo $k['bobot']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>
