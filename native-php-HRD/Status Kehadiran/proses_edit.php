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

// Ambil data dari formulir
$id_hadir = $_POST['id_hadir'];
$sts_hadir = $_POST['sts_hadir'];

// Query untuk memperbarui status hadir
$query = "UPDATE sts_hadir SET sts_hadir = '$sts_hadir' WHERE id_hadir = '$id_hadir'";

if (mysqli_query($conn, $query)) {
    // Redirect ke halaman index setelah berhasil
    header("Location: index.php");
    exit();
} else {
    echo "Error updating record: " . mysqli_error($conn);
}
?>
