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
                    $query = "SELECT * FROM kry WHERE id_KRY = ?";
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
                        echo "Karyawan dengan ID $id tidak ditemukan.";
                    }

                    // Menutup statement
                    mysqli_stmt_close($stmt);
                } else {
                    echo "ID tidak ditemukan.";
                }

                // Query untuk mengambil data jabatan dari tabel jabatan
$query_jabatan = "SELECT id_jabatan, jabatan FROM jabatan";
$result_jabatan = mysqli_query($conn, $query_jabatan);

// Cek apakah ada data jabatan yang ditemukan
if (!$result_jabatan) {
    die("Error: " . mysqli_error($conn));
}
                ?>

                <h2>Edit Data Karyawan</h2>
                <!--<button class="button kirim1" style="width: 150px" onclick="window.location.href='index.php'">Daftar Karyawan</button>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='tambah.php'">Tambah Karyawan</button>
        <button class="button reset" onclick="window.location.href='logout.php'">Logout</button><br><br>-->

                <form method="post" action="proses_edit.php" name="editKaryawan" onsubmit="return validateForm()">
                    <table width="400" style="text-align: center;" cellpadding="2" cellspacing="2">
                        <tr>
                            <td width="130"></td>
                            <td><input type="hidden" name="id_KRY" value="<?php echo $data['id_KRY']; ?>"/></td>
                        </tr>
                        <tr>
                            <td width="130"> <label for="nama_KRY" class="col-sm-1 col-form-label">Nama</label></td>
                            <td><input type="text" name="nama_KRY" class="form-control" value="<?php echo $data['nama_KRY']?>"></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="alamat_KRY">Alamat</label></td>
                            <td><input type="text" name="alamat_KRY" class="formcontrol" value="<?php echo $data['alamat_KRY']?>"></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="telp_KRY">Telp.</label></td>
                            <td><input type="tel" name="telp_KRY" value="<?php echo $data['telp_KRY']?>"></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="email_KRY">Email</label></td>
                            <td><input type="text" name="email_KRY" value="<?php echo $data['email_KRY']?>"></td>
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
                            <td><input type="date" name="tglMasuk_KRY" value="<?php echo $data['tglMasuk_KRY']?>"></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="status_KRY">Status</label></td>
                            <td>
                                <select name="status_KRY">
                                    <option value="Aktif" <?php if ($data['status_KRY'] == 'Aktif') echo 'selected'; ?>>Aktif</option>
                                    <option value="Tidak Aktif" <?php if ($data['status_KRY'] == 'Tidak Aktif') echo 'selected'; ?>>Tidak Aktif</option>
                                </select>
                            </td>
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