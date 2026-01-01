<?php
include_once('koneksi.php');

// Query untuk mengambil semua data dari tabel laporan_gaji_bulanan
$query = "SELECT 
                laporan_gaji_bulanan.*, 
                kry.nama_KRY, 
                jabatan.jabatan
          FROM laporan_gaji_bulanan
          JOIN kry ON laporan_gaji_bulanan.id_kry = kry.id_KRY
          JOIN jabatan ON laporan_gaji_bulanan.id_jabatan = jabatan.id_jabatan";

// Jalankan query
$result = mysqli_query($conn, $query);

// Periksa jika query gagal
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Ambil semua hasil query dalam bentuk array
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Urutkan data berdasarkan tahun dan bulan
usort($data, function($a, $b) {
    // Urutkan berdasarkan tahun, kemudian bulan
    if ($a['tahun'] == $b['tahun']) {
        return $b['bulan'] - $a['bulan']; // Urutkan bulan secara menurun
    }
    return $b['tahun'] - $a['tahun']; // Urutkan tahun secara menurun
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
                <a href="generate_pdf.php" target="_blank">
                    <button class="button kirim1">Cetak PDF</button>
                </a>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='tambah.php'">Tambah Laporan</button>
                <button class="button reset" style="width: 100px" onclick="window.location.href='../logout.php'">Logout</button><br><br>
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
                        <?php foreach ($data as $row) { ?>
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
                                <td>
                                    <!-- Tautan Hapus -->
                                    <a href="hapus.php?id=<?php echo $row['id_lgb']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>