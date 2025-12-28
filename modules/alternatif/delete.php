<?php
include "../../config/database.php";

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM alternatif WHERE id=$id");
header("Location: list.php");
?>
