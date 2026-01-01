<?php
session_start();
include_once("koneksi.php");

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

// Ambil data dari form
$id_jabatan = $_POST['id_jabatan'];
$jabatan = $_POST['jabatan'];
$id_dept = $_POST['id_dept'];
$id_gaji = $_POST['id_gaji'];
$tunjangan = $_POST['tunjangan'];

// Query untuk update jabatan
$query = "UPDATE jabatan SET jabatan = ?, id_dept = ?, id_GJ = ? WHERE id_jabatan = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ssss", $jabatan, $id_dept, $id_gaji, $id_jabatan);

if (mysqli_stmt_execute($stmt)) {
    // Redirect setelah berhasil update
    header("refresh:3; url=../HRD1.php#DJ");
} else {
    // Jika gagal
    header("Location: edit.php?id=$id_jabatan&alert_class=danger&alert_message=Terjadi kesalahan saat memperbarui data");
}
?>
