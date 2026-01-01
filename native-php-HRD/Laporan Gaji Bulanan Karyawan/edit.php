<?php
// Koneksi ke database
include_once("koneksi.php");

// Mengecek jika parameter 'id_LHK' ada di URL
if (isset($_GET['id_LHK'])) {
    $id_LHK = $_GET['id_LHK']; // Ambil ID LHK dari URL
    $query = "SELECT * FROM lhk WHERE id_LHK = '$id_LHK'";
    $result = mysqli_query($conn, $query);

    // Ambil data karyawan dan status kehadiran untuk dropdown
    $karyawan_query = "SELECT id_KRY, nama_KRY FROM kry";
    $karyawan_result = mysqli_query($conn, $karyawan_query);

    $status_query = "SELECT id_hadir, sts_hadir FROM sts_hadir";
    $status_result = mysqli_query($conn, $status_query);

    // Jika data ditemukan
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    } else {
        echo "Data tidak ditemukan!";
        exit;
    }
} else {
    echo "ID LHK tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laporan Harian</title>
    <script src="validasi_editKRY.js"></script> <!-- Link ke file validasi.js -->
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
                <h2>Edit Laporan Harian Kehadiran Karyawan</h2>
                <form action="proses_edit.php" method="POST" onsubmit="return validateForm()">
                    <input type="hidden" name="id_LHK" value="<?= $data['id_LHK'] ?>">

                    <label for="id_KRY">Nama Karyawan:</label>
                    <select name="id_KRY" id="id_KRY" required>
                        <?php while ($row = mysqli_fetch_assoc($karyawan_result)) { ?>
                            <option value="<?= $row['id_KRY'] ?>" <?= ($data['id_KRY'] == $row['id_KRY']) ? 'selected' : '' ?>><?= $row['nama_KRY'] ?></option>
                        <?php } ?>
                    </select><br><br>

                    <label for="Wmasuk_LHK">Waktu Masuk:</label>
                    <input type="datetime-local" id="Wmasuk_LHK" name="Wmasuk_LHK" value="<?= date('Y-m-d\TH:i', strtotime($data['Wmasuk_LHK'])) ?>" required><br><br>

                    <label for="Wkeluar_LHK">Waktu Keluar:</label>
                    <input type="datetime-local" id="Wkeluar_LHK" name="Wkeluar_LHK" value="<?= date('Y-m-d\TH:i', strtotime($data['Wkeluar_LHK'])) ?>" required><br><br>

                    <label for="id_hadir">Status Kehadiran:</label>
                    <select name="id_hadir" id="id_hadir" required>
                        <?php while ($row = mysqli_fetch_assoc($status_result)) { ?>
                            <option value="<?= $row['id_hadir'] ?>" <?= ($data['id_hadir'] == $row['id_hadir']) ? 'selected' : '' ?>><?= $row['sts_hadir'] ?></option>
                        <?php } ?>
                    </select><br><br>

                    <label for="catatan_LHK">Catatan:</label>
                    <textarea name="catatan_LHK" id="catatan_LHK" required><?= $data['catatan_LHK'] ?></textarea><br><br>

                    <button type="submit" class="button kirim">Simpan Perubahan</button>
                </form>
                <br>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='laporan_harian.php'">Kembali ke Laporan</button>
            </div>
        </div>
    </div>
</body>
</html>
