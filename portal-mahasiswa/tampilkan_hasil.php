<?php
session_start();

// Mengecek apakah data hasil perhitungan ada di session
if (isset($_SESSION['jumlah_SKS']) && isset($_SESSION['jumlah_nilai'])) {
    // Mengambil data dari session
    $jumlahSKS = $_SESSION['jumlah_SKS'];
    $jumlahNilai = $_SESSION['jumlah_nilai'];
    $IPKFormat100 = $_SESSION['IPK_format_100'];
    $IPKFormat4 = $_SESSION['IPK_format_4'];
    $IPKFinal = $_SESSION['IPK_Final'];
} else {
    // Jika tidak ada data di session, redirect kembali ke halaman form
    header("Location: EstimasiIPK.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Estimasi IPK</title>
    <link rel="stylesheet">
</head>
<body>
    <header>
        <h1>Hasil Estimasi IPK</h1>
    </header>
    <div class="containerBG">
        <div class="containerEstimasi">
            <div class="boxx">
                <table border="1" cellpadding="10" cellspacing="0">
                    <tr>
                        <th>No</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Nilai Angka</th>
                    </tr>
                    <?php
                    // Mengambil data mata kuliah, SKS, dan nilai angka dari session
                    $mataKuliah = $_SESSION['mata_kuliah'] ?? [];
                    $SKSs = $_SESSION['SKS'] ?? [];
                    $nilaiAngka = $_SESSION['nilai_angka'] ?? [];

                    // Menampilkan data dalam tabel
                    for ($i = 0; $i < count($mataKuliah); $i++) {
                        echo "<tr>";
                        echo "<td>" . ($i + 1) . "</td>";
                        echo "<td>" . htmlspecialchars($mataKuliah[$i]) . "</td>";
                        echo "<td>" . htmlspecialchars($SKSs[$i]) . "</td>";
                        echo "<td>" . htmlspecialchars($nilaiAngka[$i]) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </table>

                <h3>Detail Hasil Perhitungan:</h3>
                <table border="1" cellpadding="10" cellspacing="0">
                    <tr>
                        <th>Total SKS</th>
                        <td><?php echo $jumlahSKS; ?></td>
                    </tr>
                    <tr>
                        <th>Total Nilai</th>
                        <td><?php echo $jumlahNilai; ?></td>
                    </tr>
                    <tr>
                        <th>IPK (Format 100)</th>
                        <td><?php echo number_format($IPKFormat100, 2); ?></td>
                    </tr>
                    <tr>
                        <th>IPK (Format 4)</th>
                        <td><?php echo $IPKFinal; ?></td>
                    </tr>
                </table>
                <br>
                <a href="EstimasiIPK.php">Kembali ke Formulir</a>
            </div>
        </div>
    </div>
</body>
</html>
