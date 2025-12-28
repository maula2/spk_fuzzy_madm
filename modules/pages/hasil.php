<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== INCLUDE AMAN =====
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../app/fuzzy_madm.php';

// ===== VALIDASI KONEKSI =====
if (!isset($conn)) {
    die("Koneksi database tidak tersedia. Cek database.php");
}

// ===== AMBIL DATA =====
$kriteria   = getKriteria($conn);
$alternatif = getAlternatif($conn);
$nilaiFuzzy = getNilaiFuzzy($conn);

if (empty($kriteria) || empty($alternatif) || empty($nilaiFuzzy)) {
    die("Data kriteria / alternatif / nilai fuzzy kosong.");
}

// index alternatif by id
$alternatifIndexed = array_column($alternatif, null, 'id_alternatif');

// ===== PROSES FUZZY MADM =====
$normal  = normalisasiFuzzy($kriteria, $alternatif, $nilaiFuzzy);
$bobot   = pembobotan($normal, $kriteria);
$hasil   = defuzzifikasi($bobot);
$ranking = ranking($hasil);

if (empty($ranking)) {
    die("Data ranking kosong. Cek proses fuzzy MADM.");
}

// ===== AMBIL TERBAIK =====
$bestAltID = array_key_first($ranking);
$bestValue = $ranking[$bestAltID];
$best      = $alternatifIndexed[$bestAltID] ?? null;

if (!$best) {
    die("Alternatif terbaik tidak ditemukan.");
}
?>
<h2>Hasil Perhitungan & Rekomendasi</h2>

<h3>Ranking Strategi Peningkatan Penjualan</h3>

<table border="1" cellpadding="10">
    <tr>
        <th>Peringkat</th>
        <th>Nama Strategi</th>
        <th>Nilai Akhir</th>
    </tr>

    <?php $no = 1; ?>
    <?php foreach ($ranking as $idAlt => $nilai): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $alternatifIndexed[$idAlt]['nama_alternatif'] ?? '-' ?></td>
            <td><?= number_format($nilai, 1); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<br>

<h3>Rekomendasi Strategi Terbaik</h3>

<p>
Berdasarkan hasil perhitungan menggunakan metode <b>Fuzzy MADM</b>,
strategi peningkatan penjualan yang direkomendasikan adalah:
</p>

<h4><?= $best['nama_alternatif']; ?></h4>
<p>Deskripsi: <?= $best['deskripsi']; ?></p>
<p>Nilai akhir: <b><?= number_format($bestValue, 4); ?></b></p>
