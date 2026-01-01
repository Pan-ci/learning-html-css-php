<?php
// Mulai session
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

// Koneksi ke database
include_once("koneksi.php");

// Ambil id_hadir dari URL
$id_hadir = $_GET['id'];

// Query untuk mengambil data status hadir berdasarkan id_hadir
$query = "SELECT k.nama_KRY, d.* 
            FROM domisili d
            JOIN kry k ON d.id_KRY = k.id_KRY
            WHERE d.id_domisili = '$id_hadir'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Status Kehadiran</title>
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
                <h2>Edit Status Kehadiran</h2>
                <!-- Form untuk mengedit status hadir -->
                <form method="POST" action="proses_edit.php" onsubmit="return validateStatus();">
                    <table>
                        <tr>
                            <td width="130"><label for="id_domisili">ID Domisili</label></td>
                            <td><input name="id_domisili" value="<?php echo $data['id_domisili']; ?>" readonly/></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="id_KRY">ID Karyawan</label></td>
                            <td><input name="id_KRY" value="<?php echo $data['id_KRY']; ?>" readonly/></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="nama_KRY">Nama Karyawan</label></td>
                            <td><input name="nama_KRY" value="<?php echo $data['nama_KRY']; ?>" readonly/></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="domisili">Domisili</label></td>
                            <td><input name="domisili" value="<?php echo $data['domisili']; ?>"/></td>
                        </tr>
                    </table> <br><br>
                    <button type="submit" class="button kirim">Edit</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
