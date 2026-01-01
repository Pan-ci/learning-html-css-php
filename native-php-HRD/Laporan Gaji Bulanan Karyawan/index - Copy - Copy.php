<?php
session_start();
include_once('koneksi.php');
$id_KRY = $_SESSION['id_KRY'];

// Query untuk mengambil semua data dari tabel laporan_gaji_bulanan
$query = "SELECT 
                laporan_gaji_bulanan.*, 
                kry.nama_KRY, 
                jabatan.jabatan
          FROM laporan_gaji_bulanan
          JOIN kry ON laporan_gaji_bulanan.id_kry = kry.id_KRY
          JOIN jabatan ON laporan_gaji_bulanan.id_jabatan = jabatan.id_jabatan
          WHERE laporan_gaji_bulanan.id_kry = ?";

$stmt_karyawan = $conn->prepare($query);
$stmt_karyawan->bind_param("s", $id_KRY);
$stmt_karyawan->execute();
$result_karyawan = $stmt_karyawan->get_result();

// Ambil semua hasil query dalam bentuk array
$data = mysqli_fetch_all($result_karyawan, MYSQLI_ASSOC);

// Urutkan data berdasarkan tahun dan bulan
usort($data, function($a, $b) {
    // Urutkan berdasarkan tahun, jika tahun sama urutkan bulan secara menurun
    if ($a['tahun'] == $b['tahun']) {
        return $b['bulan'] - $a['bulan'];
    }
    return $b['tahun'] - $a['tahun'];
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Laporan Gaji Bulanan</title>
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
            <div class="boxx"><br>
                <h2>Daftar Laporan Gaji Bulanan</h2><br>
                <a href="generate_pdf - Copy.php" target="_blank">
                    <button class="button kirim1">Cetak PDF</button>
                </a>
                <button class="button reset" style="width: 100px" onclick="window.location.href='../logout.php'">Logout</button>
                <br><br>
                <table border="1">
                    <thead>
                        <tr>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Bulan</th>
                            <th>Tahun</th>
                            <th>Gaji Pokok</th>
                            <th>Tunjangan</th>
                            <th>Total Gaji</th>
                            <th>Hari Aktif Berlalu</th>
                            <th>Hari Kerja</th>
                            <th>Hari Absen</th>
                            <th>Hari Cuti</th>
                            <th>Hari Izin</th>
                            <th>Hari Telat</th>
                            <th>Tambahan Lembur</th>
                            <th>Potongan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Tampilkan data yang sudah diurutkan
                        foreach ($data as $row) { ?>
                            <tr>
                                <td><?php echo $row['nama_KRY']; ?></td>
                                <td><?php echo $row['jabatan']; ?></td>
                                <td><?php echo date("F", mktime(0, 0, 0, $row['bulan'], 10)); ?></td>
                                <td><?php echo $row['tahun']; ?></td>
                                <td><?php echo number_format($row['gaji_pokok'], 0, ',', '.'); ?></td>
                                <td><?php echo number_format($row['tunjangan'], 0, ',', '.'); ?></td>
                                <td><?php echo number_format($row['total_gaji'], 0, ',', '.'); ?></td>
                                <td><?php echo $row['hari_aktif_berlalu']; ?></td>
                                <td><?php echo $row['hari_kerja']; ?></td>
                                <td><?php echo $row['hari_absen']; ?></td>
                                <td><?php echo $row['hari_cuti']; ?></td>
                                <td><?php echo $row['hari_izin']; ?></td>
                                <td><?php echo $row['hari_telat']; ?></td>
                                <td><?php echo number_format($row['tambahan'], 0, ',', '.'); ?></td>
                                <td><?php echo number_format($row['potongan'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>