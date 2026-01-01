<?php
session_start();
// Koneksi ke database
include('koneksi.php');
$id_KRY = $_SESSION['id_KRY'];
// Query untuk mengambil data laporan harian dari tabel lhk
$query = "SELECT l.id_LHK, k.nama_KRY, l.Wmasuk_LHK, l.Wkeluar_LHK, s.sts_hadir, l.jam_kerja, l.catatan_LHK
          FROM lhk l
          JOIN kry k ON l.id_KRY = k.id_KRY
          JOIN sts_hadir s ON l.id_hadir = s.id_hadir
          WHERE l.id_KRY = ?";
$stmt_karyawan = $conn->prepare($query);
$stmt_karyawan->bind_param("s", $id_KRY);
$stmt_karyawan->execute();
$result_karyawan = $stmt_karyawan->get_result();
// Jika user ditemukan di tabel karyawan
/*else {
    // Pengarahan berdasarkan id_KRY
    header("Location: ../logout.php"); // Ganti dengan halaman yang sesuai untuk karyawan
    $conn->close();
    exit();
}*/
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
                <a href="generate_pdf - Copy.php" target="_blank">
                    <button class="button kirim1">Cetak PDF</button>
                </a>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='../logout.php'">Logout</button><br><br>
                
                <table border="1" cellpadding="10" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID LHK</th>
                            <th>Nama Karyawan</th>
                            <th>Tanggal dan Waktu Masuk</th>
                            <th>Tanggal dan Waktu Keluar</th>
                            <th>Status Kehadiran</th>
                            <th>Jumlah Jam Kerja</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result_karyawan->num_rows > 0) {
                            $row_karyawan = $result_karyawan->fetch_assoc();

                            // Menampilkan data laporan harian
                        $no = 1;
                        while($row = mysqli_fetch_assoc($result_karyawan)) {
                            // Cek apakah Wmasuk_LHK dan Wkeluar_LHK adalah nilai yang tidak valid
    $wmasuk = ($row['Wmasuk_LHK'] == '0000-00-00 00:00:00') ? 'Tidak Ada Input' : (new DateTime($row['Wmasuk_LHK']))->format('d-m-Y H:i:s');
    $wkeluar = ($row['Wkeluar_LHK'] == '0000-00-00 00:00:00') ? 'Tidak Ada Input' : (new DateTime($row['Wkeluar_LHK']))->format('d-m-Y H:i:s');
                            
                            echo "<tr>";
                            echo "<td>" . $row['id_LHK'] . "</td>";
                            echo "<td>" . $row['nama_KRY'] . "</td>";
                            echo "<td>" . $wmasuk . "</td>"; // Mengubah format Wmasuk_LHK
                            echo "<td>" . $wkeluar . "</td>"; 
                            echo "<td>" . $row['sts_hadir'] . "</td>"; // Menampilkan status kehadiran langsung
                            echo "<td>" . number_format($row['jam_kerja'], 2) . " jam</td>"; // Menampilkan jumlah jam kerja
                            echo "<td>" . $row['catatan_LHK'] . "</td>"; // Menampilkan catatan
                            echo "</tr>";
                        }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
