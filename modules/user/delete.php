<?php
include "../../config/database.php";

$id = $_GET['id'];
mysqli_query($skoneksi, "DELETE FROM users WHERE id='$id'");
header("Location: list.php");
?>