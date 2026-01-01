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
                <h2>Tambah Jenis Gaji</h2>
                <!--<button class="button kirim" style="width: 150px" onclick="window.location.href='index.php'">Data Gaji</button>
                <button class="button reset" onclick="window.location.href='logout.php'">Logout</button><br><br>-->

                <!-- Form dengan validasi -->
                <form name="tambahAdmin" method="post" action="prosesTambah.php" onsubmit="return validateForm()">
                    <table width="400" style="text-align: center;" cellpadding="2" cellspacing="2">
                        <tr>
                            <td width="130"><label for="id_gaji">ID</label></td>
                            <td><input type="text" name="id_gaji" placeholder="ID Gaji.."></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="gaji">Jumlah Gaji</label></td>
                            <td><input type="number" name="gaji" placeholder="Jumlah Gaji.."></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="tunjangan">Tunjangan</label></td>
                            <td><input type="number" name="tunjangan" placeholder="Jumlah Tunjangan.."></td>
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