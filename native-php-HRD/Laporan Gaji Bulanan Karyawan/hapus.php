<?php
include_once('koneksi.php');

// Pastikan id yang dikirimkan melalui GET ada dan valid
if (isset($_GET['id'])) {
    $id_lgb = $_GET['id'];  // Ambil id dari URL (misalnya, hapus.php?id=5)

    // Query untuk menghapus data laporan berdasarkan id
    $queryDelete = "DELETE FROM laporan_gaji_bulanan WHERE id_lgb = ?";
    
    // Persiapkan statement
    if ($stmt = mysqli_prepare($conn, $queryDelete)) {
        // Bind parameter
        mysqli_stmt_bind_param($stmt, "i", $id_lgb);
        
        // Eksekusi query
        if (mysqli_stmt_execute($stmt)) {
            // Jika berhasil, alihkan ke halaman index.php atau tampilkan pesan sukses
            header("Location: ../HRD.php#LGB");
            exit();
        } else {
            // Jika terjadi error, tampilkan pesan error
            echo "Error: " . mysqli_error($conn);
        }

        // Tutup statement
        mysqli_stmt_close($stmt);
    } else {
        // Jika persiapan query gagal
        echo "Query preparation failed: " . mysqli_error($conn);
    }
} else {
    // Jika id tidak ditemukan di URL
    echo "ID laporan tidak ditemukan.";
}

mysqli_close($conn);
?>
