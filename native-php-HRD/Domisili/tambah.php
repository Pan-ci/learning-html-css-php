<?php
// Mulai session
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login12.php");
    exit();
}

// Termasuk file koneksi untuk database
include_once("koneksi.php");

// Query untuk mengambil data departemen dan gaji untuk ditampilkan dalam opsi select
$query_departemen = "SELECT id_KRY, nama_KRY FROM kry";
// Eksekusi query
$departemen_result = mysqli_query($conn, $query_departemen);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Status Kehadiran</title>
    <link rel="stylesheet" href="templet.css">
    <script src="validasi.js"></script> <!-- Menyertakan file validasi.js -->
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
                <br>
                <h2>Tambah Status Kehadiran</h2>
                <!-- Form untuk menambah status hadir -->
                <form method="POST" action="prosesTambah.php" onsubmit="return validateStatus();">
                    <table width="400" style="text-align: center;" cellpadding="2" cellspacing="2">
                    <tr>
                            <td width="130"><label for="id_KRY">ID dan Nama Karyawan</label></td>
                            <td>
                                <select name="id_KRY" required>
                                    <option value="">Pilih Karyawan</option>
                                    <?php while ($row = mysqli_fetch_assoc($departemen_result)) { ?>
                                        <option value="<?php echo $row['id_KRY']; ?>"><?php echo $row['id_KRY']; ?> - <?php echo $row['nama_KRY']; ?></option>
                                    <?php } ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="domisili">Domisili:</label></td>
                            <td><input type="text" id="domisili" name="domisili" required></td>
                        </tr>
                    </table><br><br>
                    <button type="submit" class="button kirim">Simpan Status</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
