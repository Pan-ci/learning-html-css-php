<?php
// Mulai sesi
session_start();

// Cek apakah user sudah login, jika belum, arahkan ke halaman login
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

// Termasuk file koneksi ke database
include_once("koneksi.php");

// Cek apakah form telah disubmit
if (isset($_POST['btnTambah'])) {
    // Ambil data dari form
    $id_jabatan = $_POST['id_jabatan'];
    $jabatan = $_POST['jabatan'];
    $id_dept = $_POST['id_dept'];
    $id_gaji = $_POST['id_gaji'];

    // Periksa apakah id_jabatan sudah ada dalam database
    $check_query = "SELECT * FROM jabatan WHERE id_jabatan = ?";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "s", $id_jabatan);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        // Jika id_jabatan sudah ada, beri pesan error
        echo "ID Jabatan sudah ada";
        header("refresh:2; url=tambah.php");
        exit();
    }

    // Periksa apakah nama jabatan sudah ada (case-insensitive)
    $check_name_query = "SELECT * FROM jabatan WHERE LOWER(jabatan) = LOWER(?)";
    $stmt_name = mysqli_prepare($conn, $check_name_query);
    mysqli_stmt_bind_param($stmt_name, "s", $jabatan);
    mysqli_stmt_execute($stmt_name);
    $result_name = mysqli_stmt_get_result($stmt_name);

    if (mysqli_num_rows($result_name) > 0) {
        // Jika id_jabatan sudah ada, beri pesan error
        echo "Nama jabatan sudah ada";
        header("refresh:2; url=tambah.php");
        exit();
    }

    // Jika id_jabatan dan nama jabatan belum ada, masukkan data ke database
    $insert_query = "INSERT INTO jabatan (id_jabatan, jabatan, id_dept, id_GJ) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert_query);
    mysqli_stmt_bind_param($stmt, "ssss", $id_jabatan, $jabatan, $id_dept, $id_gaji);
    $success = mysqli_stmt_execute($stmt);

    if ($success) {
        // Jika sukses, arahkan ke halaman daftar jabatan
        header("refresh:3; url=../HRD1.php#DJ");
    } else {
        // Jika gagal, beri pesan error
        header("Location: tambah.php?alert_class=error&alert_message=" . urlencode("Gagal menambahkan jabatan"));
    }

    // Tutup prepared statement
    mysqli_stmt_close($stmt);
    mysqli_stmt_close($stmt_name);
}
?>
