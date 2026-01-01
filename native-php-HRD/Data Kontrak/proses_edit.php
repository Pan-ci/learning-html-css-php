<?php
session_start();
include_once("koneksi.php");

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

// Ambil data dari form
$id_kontrak = $_POST['id_kontrak'];
//$id_KRY = $_POST['id_KRY'];
$awal_kontrak = $_POST['awal_kontrak'];
$akhir_kontrak = $_POST['akhir_kontrak'];

// Query untuk update jabatan
$query = "UPDATE kontrak SET awal_kontrak = ?, akhir_kontrak = ? WHERE id_kontrak = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ssi", $awal_kontrak, $akhir_kontrak, $id_kontrak);

if (mysqli_stmt_execute($stmt)) {
    // Redirect setelah berhasil update
    header("Location: ../HRD.php#C?alert_class=success&alert_message=Data berhasil diubah");
} else {
    // Jika gagal
    header("Location: edit.php?id=$id_kontrak&alert_class=danger&alert_message=Terjadi kesalahan saat memperbarui data");
}
?>
