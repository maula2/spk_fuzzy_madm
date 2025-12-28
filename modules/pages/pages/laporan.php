<?php 
require_once "../../../config/database.php";
require_once "../../app/fuzzy_madm.php";
require_once "../../vendor/dompdf/autoload.inc.php";

use Dompdf\Dompdf;

// ambil data
$kriteria   = getKriteria($conn);
$alternatif = getAlternatif($conn);
$nilaiFuzzy = getNilaiFuzzy($conn);

// lakukan perhitungan
$matrix     = $nilaiFuzzy;
$normal     = normalisasiFuzzy($kriteria, $alternatif, $nilaiFuzzy);
$bobot      = pembobotan($normal, $kriteria);
$hasil      = defuzzifikasi($bobot);
$ranking    = ranking($hasil);

// dapatkan terbaik
$bestAltID  = array_keys($ranking)[0];
$bestValue  = array_values($ranking)[0];

$best = array_filter($alternatif, fn($a) => $a['id_alternatif'] == $bestAltID);
$best = array_shift($best);

// mulai buat HTML
ob_start();
?>

<h2 style="text-align:center;">LAPORAN HASIL SPK FUZZY MADM</h2>
<h3 style="text-align:center;">Peningkatan Penjualan Genteng</h3>
<hr><br>

<h3>Ranking Strategi</h3>
<table width="100%" border="1" cellspacing="0" cellpadding="8">
    <tr>
        <th>Peringkat</th>
        <th>Nama St</th>
        <th>Nilai Akhir</th>
    </tr>
    <?php
    $no = 1;
    foreach ($ranking as $idAlt => $nilai):
        $nama = "-";
        foreach ($alternatif as $a) {
            if ($a['id_alternatif'] == $idAlt) {
                $nama = $a['nama_alternatif'];
                break;
            }
        }
    ?>
    <tr>
        <td style="text-align:center;"><?php echo $no++; ?></td>
        <td><?php echo $nama; ?></td>
        <td style="text-align:right;"><?php echo number_format($nilai, 4); ?></td>
    </tr>
    <?php endforeach; ?>
</table>