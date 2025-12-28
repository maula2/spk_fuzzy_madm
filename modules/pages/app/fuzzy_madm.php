<?php
// ==================================================
// INCLUDE DATABASE (AMAN)
// ==================================================
require_once __DIR__ . '/../../../config/database.php';

if (!isset($conn)) {
    die("Koneksi database tidak tersedia.");
}

/*
==================================================
1. AMBIL DATA DARI DATABASE
==================================================
*/

function getKriteria($conn) {
    $data = [];
    $q = mysqli_query($conn, "SELECT * FROM kriteria");
    while ($r = mysqli_fetch_assoc($q)) {
        $data[$r['id']] = $r; // pakai id sebagai key
    }
    return $data;
}

function getAlternatif($conn) {
    $data = [];
    $q = mysqli_query($conn, "SELECT * FROM alternatif");
    while ($r = mysqli_fetch_assoc($q)) {
        $data[$r['id']] = $r;
    }
    return $data;
}

function getNilaiFuzzy($conn) {
    $data = [];
    $q = mysqli_query($conn, "SELECT * FROM penilaian");
    while ($r = mysqli_fetch_assoc($q)) {
        $data[$r['id_alternatif']][$r['id_kriteria']] = floatval($r['nilai']);
    }
    return $data;
}

/* =========================================
   NORMALISASI FUZZY (SAW)
========================================= */

function normalisasiFuzzy($kriteria, $alternatif, $nilaiFuzzy) {
    $normal = [];

    foreach ($kriteria as $idKri => $kri) {

        $nilaiKolom = [];
        foreach ($alternatif as $idAlt => $alt) {
            $nilaiKolom[] = $nilaiFuzzy[$idAlt][$idKri] ?? 0;
        }

        $max = max($nilaiKolom);
        $min = min($nilaiKolom);

        $atribut = $kri['atribut'] ?? 'benefit'; // AMAN

        foreach ($alternatif as $idAlt => $alt) {
            $nilai = $nilaiFuzzy[$idAlt][$idKri] ?? 0;

            if ($max == $min) {
                $normal[$idAlt][$idKri] = 1;
            } else {
                if ($atribut == 'benefit') {
                    // BENEFIT
                    $normal[$idAlt][$idKri] = ($nilai - $min) / ($max - $min);
                } else {
                    // COST
                    $normal[$idAlt][$idKri] = ($max - $nilai) / ($max - $min);
                }
            }
        }
    }

    return $normal;
}



/* =========================================
   PEMBOBOTAN
========================================= */

function pembobotan($normal, $kriteria) {
    $hasil = [];

    foreach ($normal as $idAlt => $nilaiKri) {
        foreach ($nilaiKri as $idKri => $nilai) {
            $bobot = floatval($kriteria[$idKri]['bobot']);
            $hasil[$idAlt][$idKri] = $nilai * $bobot;
        }
    }

    return $hasil;
}

/* =========================================
   DEFUZZIFIKASI (NILAI AKHIR)
========================================= */

function defuzzifikasi($bobot) {
    $hasil = [];

    foreach ($bobot as $idAlt => $nilaiKri) {
        $hasil[$idAlt] = array_sum($nilaiKri);
    }

    return $hasil;
}

/* =========================================
   RANKING
========================================= */

function ranking($hasil) {
    arsort($hasil); // nilai terbesar = peringkat 1
    return $hasil;
}
