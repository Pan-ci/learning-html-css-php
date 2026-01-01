<!DOCTYPE html> <!-- deklarasi HTML5 -->
<html lang="id"> <!-- bahasa konten -->
<head>
    <meta charset="UTF-8"> <!-- kode karakter -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- lebar perangkat, skala tanpa zoom -->
    <title>Edit Karyawan</title>
    <link rel="stylesheet" href="templet.css"> <!-- lembar styling -->
    <script src="validasi_editKRY.js" defer></script> <!-- menambahkan skrip JS terpisah -->
</head>
<body>
    <header>
        <img src="rumput.jpg" alt="sentuh rumput dulu" class="header-image"> <!-- alternative text -->
        <div class="overlay"></div> <!-- elemen kontainer -->
        <h1>HR Management</h1>
    </header>
    <hr>
    <div class="containerBG">
        <div class="containerEstimasi">
            <div class="boxx"><br>
                <?php
                include_once("koneksi.php");

                // Memastikan parameter 'id' ada di URL
                if (isset($_GET['id']) && !empty($_GET['id'])) {
                    $id = $_GET['id']; // Menggunakan string secara langsung jika id_KRY adalah string

                    // Menggunakan prepared statement untuk query yang lebih aman
                    $query = "SELECT * FROM gaji WHERE id_gaji = ?";
                    $stmt = mysqli_prepare($conn, $query);

                    // Bind parameter ke prepared statement (menggunakan "s" untuk string)
                    mysqli_stmt_bind_param($stmt, "s", $id); // "s" berarti string

                    // Menjalankan query
                    mysqli_stmt_execute($stmt);
                    $hasil = mysqli_stmt_get_result($stmt);

                    // Periksa apakah ada data yang ditemukan
                    if ($hasil && mysqli_num_rows($hasil) > 0) {
                        $data = mysqli_fetch_array($hasil);
                    } else {
                        echo "Gaji dengan ID $id tidak ditemukan.";
                    }

                    // Menutup statement
                    mysqli_stmt_close($stmt);
                } else {
                    echo "ID tidak ditemukan.";
                }
                ?>
                <?php
if (isset($_GET['alert_class']) && isset($_GET['alert_message'])) {
    $alert_class = $_GET['alert_class'];
    $alert_message = urldecode($_GET['alert_message']);
    echo "<div class='alert $alert_class'>$alert_message</div>";
}
?>

                <h2>Edit Data Gaji</h2>
                <!--<button class="button kirim1" style="width: 150px" onclick="window.location.href='index.php'">Data Gaji</button>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='tambah.php'">Tambah<br>Jenis Gaji</button>
        <button class="button reset" onclick="window.location.href='logout.php'">Logout</button><br><br>-->
                <form method="post" action="proses_edit.php" name="editKaryawan" onsubmit="return validateForm()">
                    <table width="400" style="text-align: center;" cellpadding="2" cellspacing="2">
                            <td><input type="hidden" name="id_gaji" value="<?php echo $data['id_gaji'];?>"/>
                        <tr>
                            <td width="130"> <label for="gaji" class="col-sm-1 col-form-label">Gaji</label></td>
                            <td><input type="number" name="gaji" class="form-control" value="<?php echo $data['gaji']?>"></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="tunjangan">Tunjangan</label></td>
                            <td><input type="number" name="tunjangan" class="formcontrol" value="<?php echo $data['tunjangan']?>"></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: center;">
                                <input type="submit" name="btnLogin" value="Kirim" style="font-weight: 550; color: dodgerblue; margin-top: 20px;" class="button kirim">
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </div>
</body>
</html>