<?php
require_once "../config/database.php";
require_once "../app/fuzzy_madm.php";

// ambil data
$kriteria   = getKriteria($conn);
$alternatif = getAlternatif($conn);
$nilaiFuzzy = getNilaiFuzzy($conn);

// proses fuzzy MADM
$normal  = normalisasiFuzzy($kriteria, $alternatif, $nilaiFuzzy);
$bobot   = pembobotan($normal, $kriteria);
$hasil   = defuzzifikasi($bobot);
$ranking = ranking($hasil);

// reset hasil lama
mysqli_query($conn, "TRUNCATE TABLE hasil");

// simpan ke database
$peringkat = 1;
foreach ($ranking as $idAlt => $nilai) {
    mysqli_query($conn, "
        INSERT INTO hasil (id_alternatif, nilai_akhir, peringkat)
        VALUES ('$idAlt', '$nilai', '$peringkat')
    ");
    $peringkat++;
}

// kembali ke dashboard
header("Location: ../dashboard.php?status=sukses");
exit;
