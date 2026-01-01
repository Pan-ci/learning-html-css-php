<?php
session_start();
include_once("koneksi.php");

// Query untuk mengambil data departemen dan gaji untuk ditampilkan dalam opsi select
$query_departemen = "SELECT id_KRY, nama_KRY FROM kry";
// Eksekusi query
$departemen_result = mysqli_query($conn, $query_departemen);
?>
<!DOCTYPE html> <!--deklarasi HTML5-->
<html lang="id"> <!--bahasa konten-->
<head>
    <meta charset="UTF-8"> <!--kode karakter-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!--lebar perangkat, skala tanpa zoom-->
    <title>Tambah Admin</title>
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
                <h2>Tambah Admin</h2>
                <!--<button class="button kirim" style="width: 150px" onclick="window.location.href='index.php'">Daftar Admin</button>
                <button class="button reset" onclick="window.location.href='logout.php'">Logout</button><br><br>-->

                <!-- Form dengan validasi -->
                <form name="tambahAdmin" method="post" action="prosesTambah.php" onsubmit="return validateForm()">
                    <table width="400" style="text-align: center;" cellpadding="2" cellspacing="2">
                        <tr>
                            <td width="130"><label for="id_KRY">ID dan<br>Nama Karyawan</label></td>
                            <td>
                                <select name="id_KRY" id="id_KRY" required>
                                    <option value="">Pilih Karyawan</option>
                                    <?php while ($row = mysqli_fetch_assoc($departemen_result)) { ?>
                                        <option value="<?php echo $row['id_KRY']; ?>" data-nama_KRY="<?php echo $row['nama_KRY']; ?>">
                                            <?php echo $row['id_KRY']; ?> - <?php echo $row['nama_KRY']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <input type="hidden" name="nama_KRY" id="nama_KRY" />
                            </td>
                        </tr>
                        <tr>
                            <td width="130"><label for="pass_admin">Password</label></td>
                            <td><input type="password" name="pass_admin" placeholder="Password.."></td>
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
    <!-- JavaScript untuk menangani perubahan pada select -->
    <script>
        // Menangani perubahan pada select dan mengupdate input tersembunyi
        document.querySelector('#id_KRY').addEventListener('change', function() {
            var selectedOption = this.options[this.selectedIndex];
            var id_KRY = selectedOption.value;
            var nama_KRY = selectedOption.getAttribute('data-nama_KRY');

            // Update nilai input tersembunyi
            document.getElementById('nama_KRY').value = nama_KRY;
        });
    </script>
</body>
</html>