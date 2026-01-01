<?php
// Koneksi ke database
include('koneksi.php');

// Query untuk mengambil data laporan harian
$query = "SELECT l.id_LHK, k.nama_KRY, l.Wmasuk_LHK, l.Wkeluar_LHK, s.sts_hadir, l.jam_kerja, l.catatan_LHK
          FROM lhk l
          JOIN kry k ON l.id_KRY = k.id_KRY
          JOIN sts_hadir s ON l.id_hadir = s.id_hadir
          ORDER BY l.Wmasuk_LHK DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Status Kehadiran</title>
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
                <h2>Laporan Kehadiran Harian</h2>
                <?php
// Koneksi ke database
include_once("koneksi.php");

if (isset($_GET['id_LHK'])) {
    $id_LHK = $_GET['id_LHK'];

    // Query untuk mengambil data laporan harian dan nama karyawan
    $query = "SELECT lhk.*, kry.nama_KRY, sts_hadir.sts_hadir
          FROM lhk
          JOIN kry ON lhk.id_KRY = kry.id_KRY
          JOIN sts_hadir ON lhk.id_hadir = sts_hadir.id_hadir
          WHERE lhk.id_LHK = '$id_LHK'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        // Menampilkan informasi laporan harian beserta nama karyawan
        echo "<h3>Apakah Anda yakin ingin menghapus laporan harian ini?</h3>";
        echo "<p><b>ID Karyawan:</b> " . $data['id_KRY'] . "<br>";
        echo "<b>Nama Karyawan:</b> " . $data['nama_KRY'] . "<br>";
        echo "<b>Waktu Masuk:</b> " . $data['Wmasuk_LHK'] . "<br>";
        echo "<b>Waktu Keluar:</b> " . $data['Wkeluar_LHK'] . "<br>";
        echo "<b>Status Kehadiran:</b> " . $data['sts_hadir'] . "<br></p>";
        echo "<a href='hapus.php?id_LHK=$id_LHK'>Ya, Hapus</a> | ";
        echo "<a href='laporan_harian.php'>Batal</a>";
    } else {
        echo "Data tidak ditemukan.";
    }
} else {
    echo "ID laporan tidak ditemukan.";
}

?>
            </div>
        </div>
    </div>
</body>
</html>