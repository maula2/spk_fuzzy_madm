<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/config/database.php";
require_once "modules/pages/app/fuzzy_madm.php";
// Ambil data yang diperlukan
$kriteria   = getKriteria($conn);
$alternatif = getAlternatif($conn);
$nilaiFuzzy = getNilaiFuzzy($conn);

// index alternatif by id_alternatif for efficient lookup
$alternatifIndexed = array_column($alternatif, null, 'id_alternatif');

// Proses fuzzy MADM
$normal  = normalisasiFuzzy($kriteria, $alternatif, $nilaiFuzzy);
$bobot   = pembobotan($normal, $kriteria);
$hasil   = defuzzifikasi($bobot);
$ranking = ranking($hasil);

// Ambil alternatif terbaik
$bestAltID = array_keys($ranking)[0];
$bestValue = $ranking[$bestAltID];
$best = $alternatifIndexed[$bestAltID] ?? null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f6f8;
        }
        .container {
            width: 90%;
            margin: auto;
            padding: 20px;
        }
        nav {
            background-color: #007bff;
            color: white;
            padding: 10px;
            text-align: center;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        section {
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <nav>
        <a href="#laporan">Laporan</a>
        <a href="#hasil">Hasil</a>
        <a href="#perhitungan">Perhitungan</a>
    </nav>

    <div class="container">
        <!-- Section Laporan -->
        <section id="laporan">
            <h2>Laporan Hasil SPK Fuzzy MADM</h2>
            <h3>Ranking Strategi</h3>
            <table>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Strategi</th>
                    <th>Nilai Akhir</th>
                </tr>
                <?php
                $no = 1;
                foreach ($ranking as $idAlt => $nilai):
                    $nama = $alternatifIndexed[$idAlt]['nama_alternatif'] ?? '-';
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $nama ?></td>
                    <td><?= number_format($nilai, 4) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </section>

        <!-- Section Hasil -->
        <section id="hasil">
            <h2>Hasil Perhitungan & Rekomendasi</h2>
            <h3>Rekomendasi Strategi Terbaik</h3>
            <p>
                Berdasarkan hasil perhitungan menggunakan metode <b>Fuzzy MADM</b>,
                strategi peningkatan penjualan yang direkomendasikan adalah:
            </p>
            <h4><?= $best['nama_alternatif'] ?></h4>
            <p>Deskripsi: <?= $best['deskripsi'] ?></p>
            <p>Nilai akhir: <b><?= number_format($bestValue, 4) ?></b></p>
        </section>

        <!-- Section Perhitungan -->
        <section id="perhitungan">
            <h2>Perhitungan Fuzzy MADM</h2>
            <h3>Hasil Ranking</h3>
            <table>
                <tr>
                    <th>Peringkat</th>
                    <th>Alternatif</th>
                    <th>Nilai</th>
                </tr>
                <?php
                $no = 1;
                foreach ($ranking as $idAlt => $nilai):
                    $nama = $alternatifIndexed[$idAlt]['nama_alternatif'] ?? 'Tidak ditemukan';
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $nama ?></td>
                    <td><?= number_format($nilai, 4) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </section>
    </div>
</body>
</html>