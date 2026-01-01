<?php
// Mulai session
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login12.php");
    exit();
}

// Koneksi ke database
include_once("koneksi.php");

// Ambil id_hadir dari URL
$id_hadir = $_GET['id'];

// Query untuk mengambil data status hadir berdasarkan id_hadir
$query = "SELECT * FROM sts_hadir WHERE id_hadir = '$id_hadir'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan, arahkan ke halaman daftar status
if (!$data) {
    header("Location: index.php");
    exit();
}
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
                    <input type="hidden" name="id_hadir" value="<?php echo $data['id_hadir']; ?>" />
                    <label for="sts_hadir">Status Kehadiran</label>
                    <select name="sts_hadir" id="sts_hadir">
                        <option value="Hadir" <?php echo ($data['sts_hadir'] == 'Hadir') ? 'selected' : ''; ?>>Hadir</option>
                        <option value="Telat" <?php echo ($data['sts_hadir'] == 'Telat') ? 'selected' : ''; ?>>Telat</option>
                        <option value="Izin" <?php echo ($data['sts_hadir'] == 'Izin') ? 'selected' : ''; ?>>Izin</option>
                        <option value="Cuti" <?php echo ($data['sts_hadir'] == 'Cuti') ? 'selected' : ''; ?>>Cuti</option>
                        <option value="Absen" <?php echo ($data['sts_hadir'] == 'Absen') ? 'selected' : ''; ?>>Absen</option>
                    </select><br><br>
                    <button type="submit" class="button kirim">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
