<?php
include_once("koneksi.php"); // Menghubungkan ke database

// Cek apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $id_gaji = $_POST['id_gaji'];
    $gaji = $_POST['gaji'];  // Gaji
    $tunjangan = $_POST['tunjangan']; // Tunjangan

    // Query untuk mengupdate data gaji
    $query = "UPDATE gaji SET gaji = ?, tunjangan = ? WHERE id_gaji = ?";

    // Persiapkan query dengan prepared statement
    $stmt = mysqli_prepare($conn, $query);

    // Bind parameter (s = string, i = integer, d = double)
    mysqli_stmt_bind_param($stmt, "dds", $gaji, $tunjangan, $id_gaji);

    // Jalankan query
    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, tampilkan pesan sukses
        echo "Data gaji berhasil diperbarui atau tidak ada perubahan data";
        //$alert_class = "success";
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Gagal memperbarui data gaji!";
        //$alert_class = "error";
    }

    // Menutup statement
    mysqli_stmt_close($stmt);

    // Menutup koneksi
    mysqli_close($conn);

    // Redirect ke halaman lain setelah beberapa detik (misalnya 2 detik)
    header("refresh:2; url=../HRD1.php#DG");
    exit(); // Pastikan script PHP berhenti setelah header
}
?>
