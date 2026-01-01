<?php
session_start();  // Memulai session untuk mengambil data sesi

include_once("koneksi.php");

$id_KRY = $_POST['id_KRY'];
$nama_KRY = $_POST['nama_KRY'];
$alamat_KRY = $_POST['alamat_KRY'];
$telp_KRY = $_POST['telp_KRY'];
$email_KRY = $_POST['email_KRY'];
$id_JBT = $_POST['id_JBT'];
$tglMasuk_KRY = $_POST['tglMasuk_KRY'];
$status_KRY = $_POST['status_KRY'];

// Cek apakah ID Karyawan sudah ada di database
$query_check = "SELECT * FROM kry WHERE id_KRY = ?";
$stmt_check = mysqli_prepare($conn, $query_check);
mysqli_stmt_bind_param($stmt_check, "s", $id_KRY);
mysqli_stmt_execute($stmt_check);
$result_check = mysqli_stmt_get_result($stmt_check);

if (mysqli_num_rows($result_check) > 0) {
    // Jika ID sudah ada, tampilkan pesan error
    header("refresh:2; url=no_action1 - Copy.html");
    exit(); // Hentikan eksekusi lebih lanjut
} else {
    // Jika ID belum ada, lanjutkan dengan penyimpanan data
    $query = "INSERT INTO kry (id_KRY, nama_KRY, alamat_KRY, telp_KRY, email_KRY, id_JBT, tglMasuk_KRY, status_KRY) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);

    // Bind parameter ke prepared statement (menggunakan "s" untuk string, "i" untuk integer)
    mysqli_stmt_bind_param($stmt, "sssissss", $id_KRY, $nama_KRY, $alamat_KRY, $telp_KRY, $email_KRY, $id_JBT, $tglMasuk_KRY, $status_KRY);

    // Menjalankan query
    mysqli_stmt_execute($stmt);

    // Periksa apakah baris berhasil ditambahkan
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        // Redirect ke halaman berdasarkan role pengguna
        if (isset($_SESSION['id_admin'])) {
            // Jika pengguna adalah Admin
            if ($_SESSION['id_admin'] == '1') {
                header("refresh:2; url=../HRD.php#KRY");
            }
        }
        exit(); // Pastikan script berhenti setelah redirect
    } else {
        echo "Gagal menambahkan data karyawan.";
        header("refresh:2; url=../HRD.php#KRY");
    }

    // Menutup statement
    mysqli_stmt_close($stmt);
}

// Menutup koneksi
mysqli_close($conn);
?>
