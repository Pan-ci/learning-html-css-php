<?php
//session_start();
//mulai sesi untuk simpan data
?>
<!DOCTYPE html> <!--deklarasi HTML5-->
<html lang="id"> <!--bahasa konten-->
<head>
    <meta charset="UTF-8"> <!--kode karakter-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!--lebar perangkat, skala tanpa zoom-->
    <title>Hello World Katanya</title>
    <link rel="stylesheet" href="templet.css"> <!--lembar styling-->
<!--    <script src="tambah-hapus-baris.js" defer></script>
    <script src="IPK - revisi 1.js" defer></script> JAVASCRIPT VALIDASI, versi head, dimuat setelah halaman
-->
</head>
<body>
    <header>
        <img src="rumput.jpg" 
        alt="sentuh rumput dulu" class="header-image"> <!--alternative text-->
        <div class="overlay"></div> <!--elemen kontainer-->
        <h1>
            Pinjam Buku
        </h1>
    </header>
    <hr>
    <div class="containerBG">
    <div class="containerEstimasi">
        <div class="boxx">
        <div>Data Buku</div>
<!--        <?php
/*session_start();

 Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: ../New folder/login1.html"); // Jika belum login, arahkan ke halaman login
    exit();
}

echo "Selamat datang, " . $_SESSION['username'] . "!";
echo "<br><a href='logout.php'>Logout</a>";
*/?>-->

            <br><a href="../New folder/login1.html"><i></i>Login</a><br>
            <br><a href="tambahBuku.php"><i></i>Tambah Buku</a><br>
            <?php
include_once ("koneksi.php");
$query = "SELECT * FROM tb_buku";                
$hasil = mysqli_query ($conn, $query);
            ?>
<!--        <form method="POST" id="EstimasiIPK" action="Hasil - Copy.php"> POST u/ data > GET, jalur kirim data-->
            <table id="tabel-estimasi-IPK">
                <thead>
                    <tr> <!--table row-->
                        <th scope="col" class="teks">Id Buku</th>
                        <th scope="col" class="teks">Judul Buku</th>
                        <th scope="col" class="teks">Pengarang</th>
                        <th scope="col" class="teks">Tahun Terbit</th>
                        <th scope="col" class="teks">Kategori</th>
                        <th scope="col" class="teks">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($data=mysqli_fetch_array ($hasil)){ ?>
                    <tr>
                        <th scope="row"> <?php echo $data['id_buku']; ?>
                            </th>
                            <td> <?php echo $data['judul_buku']; ?> </td>
                            <td> <?php echo $data['pengarang']; ?> </td>
                            <td> <?php echo $data['tahun_terbit']; ?> </td>
                            <td> <?php echo $data['kategori']; ?> </td>
                            <td><a href="editBuku.php?id=<?php echo $data['id_buku']; ?>">Edit</a>
                            <a href="hapus_buku.php?id=<?php echo $data['id_buku']?>">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
<!--            </table>
            <div style="padding-top: 20px;">
                <button type="button" id="tambahBaris" class="button" style="background-color: lawngreen; border: 2px ridge aqua; color: darkgreen; font-weight: 550;">
                    Tambah Baris</button>
                <input type="submit" name="btnLogin" value="Kirim" style="font-weight: 550; color: dodgerblue;" class="button kirim"> 2 kelas
                <input type="reset" name="reset" value="Reset" style="font-weight: 550" class="button reset">
            </div>
            <div style="background-color: rgba(0, 150, 255, 0.9);">
                <p id="pesan" style="color: wheat; text-shadow: 2px 2px 4px rgba(0, 0, 0, 1);"></p>
            </div>
            <div style="background-color: rgba(0, 150, 255, 0.9);">
                <p id="peringatan" style="color: wheat; text-shadow: 2px 2px 4px rgba(0, 0, 0, 1);"></p>
            </div>            
        </form>
-->
        </div>
    </div>
</div>
<!--script-->
</body>
</html>
