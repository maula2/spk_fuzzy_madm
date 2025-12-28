<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/database.php";

// skala fuzzy
$skala = [
    "Sangat Baik" => 1.00,
    "Baik"        => 0.80,
    "Cukup"       => 0.60,
    "Kurang"      => 0.40,
    "Sangat Kurang"=> 0.20
];

if (isset($_POST['simpan'])) {
    $id_alternatif = $_POST['id_alternatif'];
    $nilai = $_POST['nilai'];

    foreach ($nilai as $id_kriteria => $nilai_linguistik) {
        $nilai_fuzzy = $skala[$nilai_linguistik];

        $stmt = mysqli_prepare($conn, "
            INSERT INTO penilaian
            (id_alternatif, id_kriteria, nilai_linguistik, nilai_fuzzy)
            VALUES (?, ?, ?, ?)
        ");
        mysqli_stmt_bind_param($stmt, "iiss", $id_alternatif, $id_kriteria, $nilai_linguistik, $nilai_fuzzy);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: index.php?status=sukses");
}
