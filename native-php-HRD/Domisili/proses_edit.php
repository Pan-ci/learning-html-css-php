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

// Ambil data dari formulir
$id_domisili = $_POST['id_domisili'];
$domisili = $_POST['domisili'];

// Query untuk memperbarui status hadir
$query = "UPDATE domisili SET domisili = '$domisili' WHERE id_domisili = '$id_domisili'";

if (mysqli_query($conn, $query)) {
    // Redirect ke halaman index setelah berhasil
    header("Location: ../HRD.php#DML");
    exit();
} else {
    echo "Error updating record: " . mysqli_error($conn);
}
?>
