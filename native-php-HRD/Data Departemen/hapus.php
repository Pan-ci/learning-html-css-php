<?php
include_once ("koneksi.php");

// Memastikan parameter 'id' ada di URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id']; // Menggunakan string secara langsung jika id_KRY adalah string
    
    // Menggunakan prepared statement untuk query yang lebih aman
    $query = "DELETE FROM departemen WHERE id_dept = ?";
    $stmt = mysqli_prepare($conn, $query);
    
    // Bind parameter ke prepared statement (menggunakan "s" untuk string)
    mysqli_stmt_bind_param($stmt, "s", $id); // "s" berarti string
    
    // Menjalankan query
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    
    // Periksa apakah baris berhasil diperbarui
if (mysqli_stmt_affected_rows($stmt) > 0) {
    // Redirect ke halaman lain setelah beberapa detik (misalnya 2 detik)
    header("refresh:2; url=../HRD1.php#DD");
    exit(); // Pastikan script PHP berhenti setelah header
} else {
    echo "Departemen dengan ID $id_dept tidak ditemukan atau tidak ada perubahan data.";
    // Redirect ke halaman lain setelah beberapa detik (misalnya 2 detik)
    header("refresh:2; url=../HRD1.php#DD");
    exit(); // Pastikan script PHP berhenti setelah header
}
    // Menutup statement
    mysqli_stmt_close($stmt);
} else {
    echo "ID tidak ditemukan.";
    // Redirect ke halaman lain setelah beberapa detik (misalnya 2 detik)
    header("refresh:2; url=../HRD1.php#DD");
    exit(); // Pastikan script PHP berhenti setelah header
}
?>