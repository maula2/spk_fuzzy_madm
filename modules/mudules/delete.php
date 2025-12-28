<?php
include "../../config/database.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM kriteria WHERE id=$id");    

header("Location: list.php");
?>
