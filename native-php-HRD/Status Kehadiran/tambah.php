<?php
// Mulai session
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login12.php");
    exit();
}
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
                    <label for="sts_hadir">Status Kehadiran</label>
                    <select name="sts_hadir" id="sts_hadir">
                        <option value="Hadir">Hadir</option>
                        <option value="Telat">Telat</option>
                        <option value="Izin">Izin</option>
                        <option value="Cuti">Cuti</option>
                        <option value="Absen">Absen</option>
                    </select><br><br>
                    <button type="submit" class="button kirim">Simpan Status</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
