<?php
// Mulai sesi
session_start();

// Cek apakah user sudah login, jika belum, arahkan ke halaman login
if (!isset($_SESSION['username'])) {
    header("Location: login12.php");
    exit();
}

// Termasuk file koneksi untuk database
include_once("koneksi.php");

// Query untuk mengambil data departemen dan gaji untuk ditampilkan dalam opsi select
$query_departemen = "SELECT id_dept, nama_dept FROM departemen";
$query_gaji = "SELECT id_gaji, gaji, tunjangan FROM gaji";

// Eksekusi query
$departemen_result = mysqli_query($conn, $query_departemen);
$gaji_result = mysqli_query($conn, $query_gaji);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jabatan</title>
    <link rel="stylesheet" href="templet.css">
    <script src="validasi_tambahJabatan.js" defer></script> <!-- Skrip validasi JS -->
    <script>
        // Fungsi untuk memperbarui tunjangan berdasarkan gaji yang dipilih
        function updateTunjangan() {
            var id_gaji = document.getElementById("id_gaji").value;
            
            // Periksa apakah id_gaji dipilih
            if (id_gaji !== "") {
                // Buat request untuk mendapatkan tunjangan berdasarkan id_gaji yang dipilih
                var xhr = new XMLHttpRequest();
                xhr.open("GET", "get_tunjangan.php?id_gaji=" + id_gaji, true);
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        // Update field tunjangan dengan response dari server
                        var response = JSON.parse(xhr.responseText);
                        document.getElementById("tunjangan").value = response.tunjangan;
                    }
                };
                xhr.send();
            } else {
                // Kosongkan field tunjangan jika id_gaji tidak dipilih
                document.getElementById("tunjangan").value = "";
            }
        }
    </script>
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
                <h2>Tambah Data Jabatan</h2>
                <!--<button class="button kirim1" onclick="window.location.href='index.php'">Daftar Jabatan</button>
                <button class="button kirim" onclick="window.location.href='logout.php'">Logout</button><br><br>-->
                
                <!-- Form untuk menambah jabatan -->
                <form method="POST" action="prosesTambah.php" name="tambahJabatan" onsubmit="return validateForm()">
                    <table width="400" style="text-align: center;" cellpadding="2" cellspacing="2">
                        <tr>
                            <td width="130"><label for="id_jabatan">ID Jabatan</label></td>
                            <td><input type="text" id="id_jabatan" name="id_jabatan" class="form-control" required></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="jabatan">Nama Jabatan</label></td>
                            <td><input type="text" name="jabatan" class="form-control" required></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="id_dept">Departemen</label></td>
                            <td>
                                <select name="id_dept" required>
                                    <option value="">Pilih Departemen</option>
                                    <?php while ($row = mysqli_fetch_assoc($departemen_result)) { ?>
                                        <option value="<?php echo $row['id_dept']; ?>"><?php echo $row['nama_dept']; ?></option>
                                    <?php } ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td width="130"><label for="id_gaji">Gaji</label></td>
                            <td>
                                <select name="id_gaji" id="id_gaji" onchange="updateTunjangan()" required>
                                    <option value="">Pilih Gaji</option>
                                    <?php while ($row = mysqli_fetch_assoc($gaji_result)) { ?>
                                        <option value="<?php echo $row['id_gaji']; ?>"><?php echo $row['gaji']; ?><!-- - Tunjangan: <?php echo $row['tunjangan']; ?>--></option>
                                    <?php } ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td width="130"><label for="tunjangan">Tunjangan</label></td>
                            <td><input type="text" id="tunjangan" name="tunjangan" class="form-control" readonly></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: center;">
                                <input type="submit" name="btnTambah" value="Tambah Jabatan" style="font-weight: 550; color: dodgerblue; margin-top: 20px;" class="button kirim">
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
