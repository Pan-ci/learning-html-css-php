<?php
//session_start();
//mulai sesi untuk simpan data
?>
<!DOCTYPE html> <!--deklarasi HTML5-->
<html lang="id"> <!--bahasa konten-->
<head>
    <meta charset="UTF-8"> <!--kode karakter-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!--lebar perangkat, skala tanpa zoom-->
    <title>Edit Buku</title>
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
<?php
        include_once("koneksi.php");
// Memastikan parameter 'id' ada di URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM tb_buku WHERE id_buku = $id";
    $hasil = mysqli_query($conn, $query);

    // Periksa apakah ada data yang ditemukan
    if ($hasil && mysqli_num_rows($hasil) > 0) {
        $data = mysqli_fetch_array($hasil);
    } else {
        echo "Buku dengan ID $id tidak ditemukan.";
    }
} else {
    echo "ID tidak ditemukan.";
}
?>
            <h2>Edit Buku</h2>
            <a href="index.php"><i></i>Data Buku</a><br>
            <br><a href="tambahBuku.php"><i></i>Tambah Buku</a><br>
            <br>
<!--            <?php
include_once ("koneksi.php");
$query = "SELECT * FROM tb_buku";                
$hasil = mysqli_query ($conn, $query);
            ?>
-->
<?php while ($data=mysqli_fetch_array($hasil)) { ?>
<form method="post"
action="proses_edit.php">
    <table width="400" style="text-align: center;" cellpadding="2" cellspacing="2">
            <tr>
                <td width="130"></td>
                <td><input type="hidden" name="id" value="<?php echo $data['id_buku']; ?>"/></td>
            </tr>
            <tr>
                <td width="130"> <label for="judul" class="col-sm-1 col-form-label">
                Judul Buku</label></td>
                <td><input type="text" name="judul" class="form-control" value="<?php echo $data['judul_buku']?>"></td>
            </tr>
            <tr>
                <td width="130"><label for="pengarang">Pengarang</label></td>
                <td><input type="text" name="pengarang" class="formcontrol" value="<?php echo $data['pengarang']?>"></td>
            </tr>
            <tr>
                <td width="130"><label for="tahun_terbit">Tahun Terbit</label></td>
                <td><input type="number" name="tahun_terbit" class="formcontrol" value="<?php echo $data['tahun_terbit'] ?>"></td>
            </tr>
            <tr>
                <td width="130"><label for="kategori">Kategori</label></td>
                <td><input type="text" name="kategori" class="form-control" value="<?php echo $data['kategori']?>"></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <input type="submit" name="btnLogin" value="Kirim" style="font-weight: 550; color: dodgerblue; margin-top: 20px;" class="button kirim">
                    <input type="reset" name="reset" value="Reset" style="font-weight: 550" class="button reset">
                </td>
            </tr>
        </table>
</form>
<?php }?>
 <!--<div>
 <label>Judul Buku</label>
 <div>
 <input type="text" name="judul" placeholder="Judul Buku">
 </div>
 </div>
 <div>
 <label for="pengarang">Pengarang</label>
 <div>
 <input type="text" name="pengarang" placeholder="Pengarang">
 </div>
 </div>
 <div>
 <label for="tahun_terbit">Tahun Terbit</label>
 <div>
 <input type="number" name="tahun_terbit" placeholder="Tahun Terbit">
 </div>
 </div>
 <div>
 <label for="kategori">Kategori</label>
 <div>
 <input type="text" name="kategori" placeholder="Kategori">
 </div>
 </div>
 <input type="submit" name="btnLogin" value="Kirim" style="font-weight: 550; color: dodgerblue;" class="button kirim">
</form>
        <form method="POST" id="EstimasiIPK" action="Hasil - Copy.php"> POST u/ data > GET, jalur kirim data
            <table id="tabel-estimasi-IPK">
                <thead>
                    <tr> table row
                        <th scope="col" class="teks">Id_Buku</th>
                        <th scope="col" class="teks">Judul Buku</th>
                        <th scope="col" class="teks">Pengarang</th>
                        <th scope="col" class="teks">Tahun Terbit</th>
                        <th scope="col" class="teks">Kategori</th>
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
                    </tr>
                <?php } ?>
                </tbody>
            </table>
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
-->            
        
        </div>
    </div>
</div>
<!--script-->
</body>
</html>
