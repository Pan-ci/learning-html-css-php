<?php
session_start(); // Memulai session untuk memeriksa login user

/*/ Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login12.php"); // Jika belum login, arahkan ke halaman login
    exit();
}*/

// Koneksi ke database
include_once("koneksi.php");

// Query untuk mengambil data status kehadiran
$query = "SELECT id_hadir, sts_hadir FROM sts_hadir"; 
$hasil = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Status Kehadiran</title>
    <link rel="stylesheet" href="templet.css">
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
                <h2>Daftar Status Kehadiran</h2>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='tambah.php'">Tambah Status</button>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='../logout.php'">Logout</button><br><br>

                <?php
                echo "<div style=\"background-color: rgba(0, 150, 255, 0.9);\">";
                echo "Selamat datang, " . $_SESSION['username'] . "!<br>";
                echo "</div>";
                ?>

                <!-- Tabel Status Kehadiran -->
                <table id="tabel-status-hadir" style="width: 100%; text-align: center;" cellpadding="5" cellspacing="2">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Status Kehadiran</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($data = mysqli_fetch_array($hasil)) { ?>
                        <tr>
                            <th scope="row"><?php echo $data['id_hadir']; ?></th>
                            <td><?php echo $data['sts_hadir']; ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $data['id_hadir']; ?>">Edit</a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
