<?php
// Koneksi ke database
include('koneksi.php');

// Query untuk mengambil data lembur dari tabel lembur
$query = "SELECT l.id_Lembur, k.nama_KRY, l.tgl_lembur, l.jam_lembur, l.tambahan_lembur
          FROM lembur l
          JOIN kry k ON l.id_KRY = k.id_KRY
          ORDER BY l.id_Lembur ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Lembur Karyawan</title>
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
                <h2>Laporan Lembur Karyawan</h2>
                <a href="generate_pdf_lembur.php" target="_blank">
                    <button class="button kirim1">Cetak PDF</button>
                </a> 
                <button class="button kirim" style="width: 150px" onclick="window.location.href='index.php'">Laporan Harian Kehadiran</button>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='tambah_lembur.php'">Tambah Lembur</button>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='logout.php'">Logout</button><br><br>
                
                <table border="1" cellpadding="10" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID Lembur</th>
                            <th>Nama Karyawan</th>
                            <th>Tanggal Lembur</th>
                            <th>Jumlah Jam Lembur</th>
                            <th>Tambahan Lembur (jam)</th>
                            <th>Total Jam Lembur</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Menampilkan data lembur
                        $no = 1;
                        while($row = mysqli_fetch_assoc($result)) {
                            // Menghitung total jam lembur
                            $total_jam_lembur = $row['jam_lembur'] + $row['tambahan_lembur'];

                            // Format Tanggal Lembur
                            $tgl_lembur = (new DateTime($row['tgl_lembur']))->format('d-m-Y');

                            echo "<tr>";
                            echo "<td>" . $row['id_Lembur'] . "</td>";
                            echo "<td>" . $row['nama_KRY'] . "</td>";
                            echo "<td>" . $tgl_lembur . "</td>";
                            echo "<td>" . number_format($row['jam_lembur'], 2) . " jam</td>";
                            echo "<td>" . number_format($row['tambahan_lembur'], 2) . " jam</td>";
                            echo "<td>" . number_format($total_jam_lembur, 2) . " jam</td>";
                            echo "<td>
                                    <button onclick=\"if(confirm('Anda yakin ingin menghapus data ini?')) window.location.href='konfirmasi_hapus_lembur.php?id_Lembur=" . $row['id_Lembur'] . "'\">Hapus</button>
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
