<?php
include_once("koneksi.php");

$id_KRY = $_POST['id_KRY'];
$nama_KRY = $_POST['nama_KRY'];
$alamat_KRY = $_POST['alamat_KRY'];
$telp_KRY = $_POST['telp_KRY'];
$email_KRY = $_POST['email_KRY'];
$id_JBT = $_POST['id_JBT'];
$tglMasuk_KRY = $_POST['tglMasuk_KRY'];
$status_KRY = $_POST['status_KRY'];

// Query UPDATE untuk memperbarui data
$query = "UPDATE kry SET
    nama_KRY = ?,
    alamat_KRY = ?,
    telp_KRY = ?,
    email_KRY = ?,
    id_JBT = ?,
    tglMasuk_KRY = ?,
    status_KRY = ?
    WHERE id_KRY = ?";

// Debug: Tampilkan query yang sedang dijalankan
//echo "Query yang dijalankan: " . $query . "<br>";

// Siapkan query
$stmt = mysqli_prepare($conn, $query);

if ($stmt === false) {
    // Jika query gagal disiapkan, tampilkan pesan kesalahan
    echo "Error preparing statement: " . mysqli_error($conn);
    exit();
}

// Bind parameter ke prepared statement (menggunakan "s" untuk string, "i" untuk integer)
mysqli_stmt_bind_param($stmt, "ssssssss", $nama_KRY, $alamat_KRY, $telp_KRY, $email_KRY, $id_JBT, $tglMasuk_KRY, $status_KRY, $id_KRY);

/*/ Debug: Cek apakah parameter berhasil di-bind
echo "Parameter berhasil di-bind: nama_KRY = $nama_KRY, alamat_KRY = $alamat_KRY, telp_KRY = $telp_KRY, email_KRY = $email_KRY, id_JBT = $id_JBT, tglMasuk_KRY = $tglMasuk_KRY, status_KRY = $status_KRY, id_KRY = $id_KRY<br>";*/

// Menjalankan query
$execute_result = mysqli_stmt_execute($stmt);

/*/ Debug: Cek apakah query berhasil dijalankan
if (!$execute_result) {
    // Jika query gagal dijalankan, tampilkan kesalahan
    echo "Error executing query: " . mysqli_stmt_error($stmt);
    exit();
} else {
    // Debug: Menampilkan pesan berhasil
    echo "Query berhasil dieksekusi!<br>";
}*/

// Periksa apakah baris berhasil diperbarui
if (mysqli_stmt_affected_rows($stmt) > 0) {
    // Debug: Jika data berhasil diperbarui
    echo "Data karyawan berhasil diperbarui.<br>";

    // Redirect ke halaman lain setelah beberapa detik (misalnya 2 detik)
    header("refresh:2; url=../HRD.php#KRY");
    exit(); // Pastikan script PHP berhenti setelah header
} else {
    // Jika tidak ada data yang terpengaruh
    echo "Tidak ada data yang diperbarui atau data sudah sama.<br>";
    // Redirect ke halaman lain setelah beberapa detik (misalnya 2 detik)
    header("refresh:2; url=../HRD.php#KRY");
    exit(); // Pastikan script PHP berhenti setelah header
}

// Menutup statement
mysqli_stmt_close($stmt);
?>
