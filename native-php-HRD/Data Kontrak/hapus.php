<?php
include_once ("koneksi.php");

// Memastikan parameter 'id' ada di URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id']; // Menggunakan string secara langsung jika id_KRY adalah string
    
    // Menggunakan prepared statement untuk query yang lebih aman
    $query = "DELETE FROM kontrak WHERE id_kontrak = ?";
    $stmt = mysqli_prepare($conn, $query);
    
    // Bind parameter ke prepared statement (menggunakan "s" untuk string)
    mysqli_stmt_bind_param($stmt, "i", $id); // "s" berarti string
    
    // Menjalankan query
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    
    // Periksa apakah baris berhasil diperbarui
if (mysqli_stmt_affected_rows($stmt) > 0) {
    // Redirect ke halaman berdasarkan role pengguna
        if (isset($_SESSION['id_admin'])) {
            // Jika pengguna adalah Admin
            if ($_SESSION['id_admin'] == '1') {
                header("Location: index.php");
            }
            // Jika pengguna adalah Manager
            else {
                header("Location: index - Copy.php");
            }
        }
        exit(); // Pastikan script berhenti setelah redirect
} else {
    echo "Jabatan dengan ID $id_admin tidak ditemukan atau tidak ada perubahan data.";
}
    // Menutup statement
    mysqli_stmt_close($stmt);
} else {
    echo "ID tidak ditemukan.";
}
?>