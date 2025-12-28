<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "spk_genteng";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn){
    die("koneksi gagal: ".mysqli_connect_error());

}
?>