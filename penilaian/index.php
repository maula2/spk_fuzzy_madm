<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/database.php";

// ambil data alternatif & kriteria
$alternatif = mysqli_query($conn, "SELECT * FROM alternatif");
$kriteria   = mysqli_query($conn, "SELECT * FROM kriteria");

// skala fuzzy
$skala = [
    "Sangat Baik" => 1.00,
    "Baik"        => 0.80,
    "Cukup"       => 0.60,
    "Kurang"      => 0.40,
    "Sangat Kurang"=> 0.20
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Penilaian Fuzzy</title>
</head>
<body>

<h2>Input Penilaian Fuzzy</h2>

<form action="simpan.php" method="post">
    <label>Alternatif</label><br>
    <select name="id_alternatif" required>
        <option value="">-- Pilih Alternatif --</option>
        <?php while ($a = mysqli_fetch_assoc($alternatif)) { ?>
            <option value="<?= $a['id']; ?>">
                <?= $a['nama_alternatif']; ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>Kriteria</th>
            <th>Nilai Linguistik</th>
        </tr>

        <?php while ($k = mysqli_fetch_assoc($kriteria)) { ?>
        <tr>
            <td><?= $k['nama_kriteria']; ?></td>
            <td>
                <select name="nilai[<?= $k['id']; ?>]" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach ($skala as $label => $nilai) { ?>
                        <option value="<?= $label; ?>">
                            <?= $label; ?>
                        </option>
                    <?php } ?>
                </select>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <button type="submit" name="simpan">Simpan Penilaian</button>
</form>

</body>
</html>
