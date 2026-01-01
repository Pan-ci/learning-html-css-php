<?php
// Koneksi ke database
include_once('koneksi.php');

// Query untuk mengambil data karyawan
$queryKaryawan = "SELECT id_KRY, nama_KRY FROM kry";
$resultKaryawan = mysqli_query($conn, $queryKaryawan);

// Query untuk mengambil bulan dan tahun
$currentYear = date('Y');
$currentMonth = date('m');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Laporan Gaji Bulanan</title>
    <link rel="stylesheet" href="templet.css">
</head>
<body>
    <header>
        <img src="rumput.jpg" alt="sentuh rumput dulu" class="header-image">
        <div class="overlay"></div>
        <h1>HR Management</h1>
    </header>
    <hr>
    <div class="containerBG">
        <div class="containerEstimasi">
            <div class="boxx">
                <br>
                <h2>Input Laporan Gaji Bulanan</h2>

                <!-- Form untuk Input ID Karyawan, Bulan, dan Tahun -->
                <form action="prosesTambah.php" method="POST">
                    <label for="id_KRY">Pilih Karyawan:</label>
                    <select name="id_KRY" id="id_KRY" required>
                        <option value="">-- Pilih Karyawan --</option>
                        <?php while($row = mysqli_fetch_assoc($resultKaryawan)): ?>
                            <option value="<?= $row['id_KRY'] ?>"><?= $row['nama_KRY'] ?></option>
                        <?php endwhile; ?>
                    </select><br><br>

                    <label for="bulan">Pilih Bulan:</label>
                    <select name="bulan" id="bulan" required>
                        <option value="">-- Pilih Bulan --</option>
                        <option value="01" <?= ($currentMonth == '01') ? 'selected' : '' ?>>Januari</option>
                        <option value="02" <?= ($currentMonth == '02') ? 'selected' : '' ?>>Februari</option>
                        <option value="03" <?= ($currentMonth == '03') ? 'selected' : '' ?>>Maret</option>
                        <option value="04" <?= ($currentMonth == '04') ? 'selected' : '' ?>>April</option>
                        <option value="05" <?= ($currentMonth == '05') ? 'selected' : '' ?>>Mei</option>
                        <option value="06" <?= ($currentMonth == '06') ? 'selected' : '' ?>>Juni</option>
                        <option value="07" <?= ($currentMonth == '07') ? 'selected' : '' ?>>Juli</option>
                        <option value="08" <?= ($currentMonth == '08') ? 'selected' : '' ?>>Agustus</option>
                        <option value="09" <?= ($currentMonth == '09') ? 'selected' : '' ?>>September</option>
                        <option value="10" <?= ($currentMonth == '10') ? 'selected' : '' ?>>Oktober</option>
                        <option value="11" <?= ($currentMonth == '11') ? 'selected' : '' ?>>November</option>
                        <option value="12" <?= ($currentMonth == '12') ? 'selected' : '' ?>>Desember</option>
                    </select><br><br>

                    <label for="tahun">Pilih Tahun:</label>
                    <select name="tahun" id="tahun" required>
                        <option value="">-- Pilih Tahun --</option>
                        <option value="<?= $currentYear ?>" selected><?= $currentYear ?></option>
                        <option value="<?= $currentYear - 1 ?>"><?= $currentYear - 1 ?></option>
                        <option value="<?= $currentYear + 1 ?>"><?= $currentYear + 1 ?></option>
                    </select><br><br>

                    <button class="button kirim1" type="submit">Proses Laporan Gaji</button>
                </form>
                <br><br>
                <button class="button kirim" onclick="window.location.href='index1.php'">Kembali</button>
            </div>
        </div>
    </div>
</body>
</html>
