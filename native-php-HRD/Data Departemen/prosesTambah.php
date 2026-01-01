<?php
session_start();
include_once("koneksi.php");

// Ambil data dari form
$id_dept = $_POST['id_dept'];
$nama_dept = $_POST['nama_dept']; 

// Cek apakah ID Departemen sudah ada di database
$query_check_id = "SELECT * FROM departemen WHERE id_dept = ?";
$stmt_check_id = mysqli_prepare($conn, $query_check_id);
mysqli_stmt_bind_param($stmt_check_id, "s", $id_dept);
mysqli_stmt_execute($stmt_check_id);
$result_check_id = mysqli_stmt_get_result($stmt_check_id);

if (mysqli_num_rows($result_check_id) > 0) {
    // Jika ID Departemen sudah ada, tampilkan pesan error dan arahkan kembali ke halaman tambah
    echo "ID Departemen sudah terdaftar. Redirecting...";
    header("refresh:2; url=tambah.php");
    exit(); // Hentikan eksekusi lebih lanjut
} else {
    // Cek apakah nama departemen sudah ada di database
    $query_check_nama = "SELECT * FROM departemen WHERE nama_dept = ?";
    $stmt_check_nama = mysqli_prepare($conn, $query_check_nama);
    mysqli_stmt_bind_param($stmt_check_nama, "s", $nama_dept);
    mysqli_stmt_execute($stmt_check_nama);
    $result_check_nama = mysqli_stmt_get_result($stmt_check_nama);

    if (mysqli_num_rows($result_check_nama) > 0) {
        // Jika nama departemen sudah ada, tampilkan pesan error dan arahkan kembali ke halaman tambah
        echo "Nama Departemen sudah terdaftar. Redirecting...";
        header("refresh:2; url=tambah.php");
        exit(); // Hentikan eksekusi lebih lanjut
    } else {
        // Jika ID dan Nama Departemen belum ada, lanjutkan dengan penyimpanan data
        $query = "INSERT INTO departemen (id_dept, nama_dept) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $query);

        // Bind parameter ke prepared statement
        mysqli_stmt_bind_param($stmt, "ss", $id_dept, $nama_dept);

        // Menjalankan query
        mysqli_stmt_execute($stmt);

        // Periksa apakah baris berhasil ditambahkan
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        // Redirect ke halaman berdasarkan role pengguna
        if (isset($_SESSION['id_admin'])) {
            // Redirect ke halaman lain setelah beberapa detik (misalnya 2 detik)
            echo "Berhasil menambahkan data departemen.";
    header("refresh:2; url=../HRD1.php#DD");
    exit(); // Pastikan script PHP berhenti setelah header
        }
    } else {
        echo "Gagal menambahkan data departemen.";
    header("refresh:2; url=../HRD1.php#DD");
        exit(); // Pastikan script berhenti setelah redirect
    }

        // Menutup statement
        mysqli_stmt_close($stmt);
    }
}

// Menutup koneksi
mysqli_close($conn);
?>
