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
                <a href="generate_pdf.php" target="_blank">
                    <button class="button kirim1">Cetak PDF</button>
                </a> 
                <button class="button kirim" style="width: 150px" onclick="window.location.href='tambah.php'">Tambah Status</button>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='logout.php'">Logout</button><br><br>
                
                <table border="1" cellpadding="10" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Karyawan</th>
                            <th>Tanggal dan Waktu Masuk</th>
                            <th>Tanggal dan Waktu Keluar</th>
                            <th>Status Kehadiran</th>
                            <th>Alasan Ketidakhadiran</th>
                            <th>Jumlah Jam Kerja</th>
                            <th>Catatan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Menampilkan data laporan harian
                        $no = 1;
                        while($row = mysqli_fetch_assoc($result)) {
                            $wmasuk = new DateTime($row['Wmasuk_LHK']);
                            $wkeluar = new DateTime($row['Wkeluar_LHK']);
                            $interval = $wmasuk->diff($wkeluar);
                            $jam_kerja = $interval->h + ($interval->i / 60); // Menghitung jam kerja dalam format desimal
                            
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . $row['nama_KRY'] . "</td>";
                            echo "<td>" . $wmasuk->format('d-m-Y H:i:s') . "</td>";
                            echo "<td>" . $wkeluar->format('d-m-Y H:i:s') . "</td>";
                            echo "<td>" . $row['sts_hadir'] . "</td>";
                            echo "<td>" . ($row['sts_hadir'] == 'Absen' ? 'Tidak Hadir' : '-') . "</td>";
                            echo "<td>" . number_format($jam_kerja, 2) . " jam</td>";
                            echo "<td>" . $row['catatan_LHK'] . "</td>";
                            echo "<td>
                                    <button onclick=\"window.location.href='edit_status.php?id=" . $row['id_LHK'] . "'\">Edit</button>
                                    <button onclick=\"if(confirm('Anda yakin ingin menghapus data ini?')) window.location.href='hapus_status.php?id=" . $row['id_LHK'] . "'\">Hapus</button>
                                  </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
