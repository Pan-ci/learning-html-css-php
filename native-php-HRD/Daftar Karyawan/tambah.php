<?php
// Koneksi ke database
include_once("koneksi.php");

// Query untuk mengambil data jabatan dari tabel jabatan
$query_jabatan = "SELECT id_jabatan, jabatan FROM jabatan";
$result_jabatan = mysqli_query($conn, $query_jabatan);

// Cek apakah ada data jabatan yang ditemukan
if (!$result_jabatan) {
    die("Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html> <!--deklarasi HTML5-->
<html lang="id"> <!--bahasa konten-->
<head>
    <meta charset="UTF-8"> <!--kode karakter-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!--lebar perangkat, skala tanpa zoom-->
    <title>Tambah Karyawan</title>
    <link rel="stylesheet" href="templet.css"> <!--lembar styling-->
    <script src="validasi_tambahKRY.js" defer></script> <!--menghubungkan file validasi.js-->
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
                <h2>Tambah Karyawan</h2>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='index.php'">Daftar Karyawan</button>
        <button class="button reset" onclick="window.location.href='logout.php'">Logout</button><br><br>

                <!-- Form dengan validasi -->
                <form name="tambahKaryawan" method="post" action="prosesTambah.php" onsubmit="return validateForm()">
                    <table width="400" style="text-align: center;" cellpadding="2" cellspacing="2">
                        <tr>
                            <td width="130"><label for="id_KRY">ID</label></td>
                            <td><input type="text" name="id_KRY" placeholder="KRY"></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="nama_KRY">Nama</label></td>
                            <td><input type="text" name="nama_KRY" placeholder="Nama.."></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="alamat_KRY">Alamat</label></td>
                            <td><input type="text" name="alamat_KRY" placeholder="Alamat.."></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="telp_KRY">Telp.</label></td>
                            <td><input type="tel" name="telp_KRY" placeholder="Telp.."></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="email_KRY">Email</label></td>
                            <td><input type="text" name="email_KRY" placeholder="Email.."></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="id_JBT">Jabatan</label></td>
                            <td>
                                <select name="id_JBT" style="height: 25px">
                                    <option value="">Pilih Jabatan</option>
                                    <?php
                                    // Menampilkan opsi jabatan dari database
                                    while ($row_jabatan = mysqli_fetch_assoc($result_jabatan)) {
                                        echo "<option value='" . $row_jabatan['id_jabatan'] . "'>" . $row_jabatan['jabatan'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td width="130"><label for="tglMasuk_KRY">Tanggal Masuk</label></td>
                            <td><input type="date" name="tglMasuk_KRY"></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="status_KRY">Status</label></td>
                            <td>
                                <select name="status_KRY" style="height: 25px">
                                    <option value="">Pilih Status</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: center;">
                                <input type="submit" name="btnLogin" value="Kirim" style="font-weight: 550; color: dodgerblue; margin-top: 20px;" class="button kirim">
                                <input type="reset" name="reset" value="Reset" style="font-weight: 550" class="button reset">
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<?php
// Menutup koneksi
mysqli_close($conn);
?>
