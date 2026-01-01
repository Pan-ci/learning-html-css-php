<?php
session_start(); // Panggil session_start() sebelum HTML atau output apapun.
?>
<!DOCTYPE html> <!--deklarasi HTML5-->
<html lang="id"> <!--bahasa konten-->
<head>
    <meta charset="UTF-8"> <!--kode karakter-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!--lebar perangkat, skala tanpa zoom-->
    <title>Hello World Katanya</title>
    <link rel="stylesheet" href="templet.css"> <!--lembar styling-->
</head>
<body>
    <header>
        <img src="rumput.jpg" alt="sentuh rumput dulu" class="header-image"> <!--alternative text-->
        <div class="overlay"></div> <!--elemen kontainer-->
        <h1>HR Management</h1>
    </header>
    <hr>
    <div class="containerBG">
    <div class="containerEstimasi">
        <div class="boxx">
            <br>
        <h2>Daftar Karyawan</h2>
        <!-- Link untuk mencetak PDF -->
<a href="generate_pdf.php" target="_blank">
    <button class="button kirim1">Cetak PDF</button>
</a>
        <button class="button kirim" style="width: 150px" onclick="window.location.href='tambah.php'">Tambah Karyawan</button>
        <button class="button reset" style="width: 100px" onclick="window.location.href='../logout.php'">Logout</button><br><br>
<?php        
// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login12.php"); // Jika belum login, arahkan ke halaman login
    exit();
}
echo "<div style=\"background-color: rgba(0, 150, 255, 0.9);\">";
echo "Selamat datang, " . $_SESSION['username'] . "!<br>";
echo "</div>";
?>
    <?php
include_once ("koneksi.php");
$query = "SELECT kry.*, jabatan.jabatan
          FROM kry
          INNER JOIN jabatan ON kry.id_JBT = jabatan.id_jabatan";  // Menggabungkan tabel kry dan jbt
$hasil = mysqli_query($conn, $query);
?>
<!--        <form method="POST" id="EstimasiIPK" action="Hasil - Copy.php"> POST u/ data > GET, jalur kirim data-->
    <br>
            <table id="tabel-estimasi-IPK">
                <thead>
                    <tr> <!--table row-->
                        <th scope="col" rowspan="2" class="teks">ID</th>
                        <th scope="col" rowspan="2" class="teks">Nama</th>
                        <th scope="col" rowspan="2" class="teks">Alamat</th>
                        <th scope="col" rowspan="2" class="teks">Telp</th>
                        <th scope="col" rowspan="2" class="teks">Email</th>
                        <th scope="col" rowspan="2" class="teks">Nama Jabatan</th>
                        <th scope="col" rowspan="2" class="teks">Tanggal Masuk</th>
                        <th scope="col" rowspan="2" class="teks">Status</th>
                        <th scope="col" rowspan="2" class="teks"></th>
                        <th scope="col" rowspan="2" class="teks"></th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($data=mysqli_fetch_array ($hasil)){ ?>
                    <tr>
                        <th scope="row"><?php echo $data['id_KRY']; ?></th>
                            <td><?php echo $data['nama_KRY']; ?> </td>
                            <td><?php echo $data['alamat_KRY']; ?> </td>
                            <td><?php echo $data['telp_KRY']; ?></td>
                            <td><?php echo $data['email_KRY']; ?></td>
                            <td><?php echo $data['jabatan']; ?> </td>
                            <td><?php echo $data['tglMasuk_KRY']; ?> </td>
                            <td><?php echo $data['status_KRY']; ?> </td>
                            <td><a href="edit.php?id=<?php echo $data['id_KRY']; ?>">Edit</a></td>
                            <td><a href="hapus.php?id=<?php echo $data['id_KRY']?>">Hapus</a></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>    
    </div>
</div>
</div>
<!--script-->
</body>
</html>