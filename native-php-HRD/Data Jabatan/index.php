<?php
session_start(); // Panggil session_start() sebelum HTML atau output apapun.

include_once("koneksi.php"); // Koneksi ke database

/*/ Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login12.php"); // Jika belum login, arahkan ke halaman login
    exit();
}*/
?>

<!DOCTYPE html> <!-- Deklarasi HTML5 -->
<html lang="id"> <!-- Bahasa konten -->
<head>
    <meta charset="UTF-8"> <!-- Kode karakter -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Lebar perangkat, skala tanpa zoom -->
    <title>Data Admin</title>
    <link rel="stylesheet" href="templet.css"> <!-- Lembar styling -->
</head>
<body>
    <header>
        <img src="rumput.jpg" alt="Sentuh rumput dulu" class="header-image"> <!-- Alternative text -->
        <div class="overlay"></div> <!-- Elemen kontainer -->
        <h1>HR Management</h1>
    </header>
    <hr>
    <div class="containerBG">
        <div class="containerEstimasi">
            <div class="boxx">
                <br>
                <h2>Data Jabatan</h2>
                <!-- Link untuk mencetak PDF -->
                <a href="generate_pdf.php" target="_blank">
                    <button class="button kirim1">Cetak PDF</button>
                </a>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='tambah.php'">Tambah Jabatan</button>
                <button class="button reset" style="width: 100px" onclick="window.location.href='../logout.php'">Logout</button><br><br>
                
                <?php
                // Menampilkan pesan selamat datang
                echo "<div style=\"background-color: rgba(0, 150, 255, 0.9);\">";
                echo "Selamat datang, " . $_SESSION['username'] . "!<br>";
                echo "</div>";
                
                // Query untuk mengambil data admin dan jabatan
                // karakter kecil yang diikuti titik dan kolom tabel adalah alias tabel
                $query = "SELECT j.id_jabatan, j.jabatan, d.nama_dept, g.gaji, g.tunjangan 
                          FROM jabatan j
                          JOIN departemen d ON j.id_dept = d.id_dept
                          JOIN gaji g ON j.id_GJ = g.id_gaji"; 
                $hasil = mysqli_query($conn, $query);
                ?>
                
                <br>
                <table id="tabel-estimasi-IPK">
                    <thead>
                        <tr> <!-- Table row -->
                            <th scope="col" rowspan="2" class="teks">ID Jabatan</th>
                            <th scope="col" rowspan="2" class="teks">Jabatan</th>
                            <th scope="col" rowspan="2" class="teks">Departemen</th>
                            <th scope="col" rowspan="2" class="teks">Gaji</th>
                            <th scope="col" rowspan="2" class="teks">Tunjangan</th>
                            <th scope="col" rowspan="2" class="teks">Edit</th>
                            <th scope="col" rowspan="2" class="teks">Hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($data = mysqli_fetch_array($hasil)) { ?>
                            <tr>
                                <td><?php echo $data['id_jabatan']; ?></td>
                                <td><?php echo $data['jabatan']; ?></td>
                                <td><?php echo $data['nama_dept']; ?></td>
                                <td><?php echo number_format($data['gaji'], 0, '.', ','); ?></td>
                                <td><?php echo number_format($data['tunjangan'], 0, '.', ','); ?></td>
                                <td><a href="edit.php?id=<?php echo $data['id_jabatan']; ?>">Edit</a></td>
                                <td><a href="hapus.php?id=<?php echo $data['id_jabatan']; ?>">Hapus</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>    
            </div>
        </div>
    </div>
</body>
</html>