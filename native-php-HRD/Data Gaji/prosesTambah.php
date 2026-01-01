<?php
session_start(); // Pastikan sesi dimulai
include_once("koneksi.php"); // Menghubungkan ke database

// Cek apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $id_gaji = $_POST['id_gaji']; // ID Gaji
    $gaji = $_POST['gaji'];  // Gaji
    $tunjangan = $_POST['tunjangan']; // Tunjangan

    // Query untuk menambah jenis gaji baru
    $query = "INSERT INTO gaji (id_gaji, gaji, tunjangan) VALUES (?, ?, ?)";

    // Persiapkan query dengan prepared statement
    $stmt = mysqli_prepare($conn, $query);

    // Bind parameter (s = string untuk id_gaji, d = double untuk gaji dan tunjangan)
    mysqli_stmt_bind_param($stmt, "ssd", $id_gaji, $gaji, $tunjangan);

    // Jalankan query
    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, tampilkan pesan sukses
        echo "Jenis gaji berhasil ditambahkan!";
        //$alert_class = "success";
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Gagal menambahkan jenis gaji!";
        //$alert_class = "error";
    }

    // Menutup statement
    mysqli_stmt_close($stmt);

    // Menutup koneksi
    mysqli_close($conn);

    // Setelah form berhasil disubmit dan data ditambahkan, arahkan pengguna berdasarkan id_admin
if (isset($_SESSION['id_admin'])) {
    // Redirect ke halaman yang sesuai dengan pesan alert
    header("Location: ../HRD1.php#DG");
}
}
exit(); // Pastikan script berhenti setelah redirect
?>
