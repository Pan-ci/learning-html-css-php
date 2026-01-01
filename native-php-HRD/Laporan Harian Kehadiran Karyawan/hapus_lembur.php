<?php
// Koneksi ke database
include('koneksi.php');

// Cek jika id_Lembur tersedia di query string
if (isset($_GET['id_Lembur'])) {
    $id_Lembur = $_GET['id_Lembur'];

    // Query untuk menghapus data lembur berdasarkan id_Lembur
    $query = "DELETE FROM lembur WHERE id_Lembur = ?";
    
    // Persiapkan statement SQL
    $stmt = mysqli_prepare($conn, $query);
    
    // Bind parameter id_Lembur ke statement SQL
    mysqli_stmt_bind_param($stmt, "i", $id_Lembur);
    
    // Eksekusi query
    if (mysqli_stmt_execute($stmt)) {
        // Redirect ke halaman daftar lembur setelah berhasil menghapus
        header("Location: ../HRD.php#LLK");
        exit();
    } else {
        // Jika gagal menghapus
        echo "Terjadi kesalahan saat menghapus data lembur.";
    }

    // Menutup statement
    mysqli_stmt_close($stmt);
} else {
    // Jika tidak ada id_Lembur yang diberikan
    echo "ID Lembur tidak ditemukan.";
}

// Menutup koneksi
mysqli_close($conn);
?>
