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
    $id_KRY_kontrak = $_POST['id_KRY'];
    $awal_kontrak = $_POST['awal_kontrak'];
    $akhir_kontrak = $_POST['akhir_kontrak'];

        // Jika id_jabatan belum ada, masukkan data ke database
        $insert_query = "INSERT INTO kontrak (id_KRY_Kontrak, awal_kontrak, akhir_kontrak) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "sss", $id_KRY_kontrak, $awal_kontrak, $akhir_kontrak);
        $success = mysqli_stmt_execute($stmt);

        if ($success) {
            // Jika sukses, arahkan ke halaman daftar jabatan
            header("Location: ../HRD.php#C?alert_class=success&alert_message=" . urlencode("Jabatan berhasil ditambahkan"));
            exit(); // Pastikan script berhenti setelah redirect
        } else {
            // Jika gagal, beri pesan error
            header("Location: tambah.php?alert_class=error&alert_message=" . urlencode("Gagal menambahkan jabatan"));
            exit(); // Pastikan script berhenti setelah redirect
        }
    }

    // Tutup prepared statement
    mysqli_stmt_close($stmt);
    
// Setelah form berhasil disubmit dan data ditambahkan, arahkan pengguna berdasarkan id_admin
//if (isset($_SESSION['id_admin'])) {
    //header("Location: index.php");
    exit(); // Pastikan script berhenti setelah redirect
//}
?>
