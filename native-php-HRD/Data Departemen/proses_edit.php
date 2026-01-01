<?php
// Sertakan koneksi database
include_once("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data yang dikirim dari form
    $id_dept = $_POST['id_dept'];
    $nama_dept = $_POST['nama_dept'];

    // Validasi input, pastikan tidak kosong
    if (empty($nama_dept)) {
        // Menampilkan pesan error jika nama departemen kosong
        $alert_class = 'error';
        $alert_message = 'Nama Departemen tidak boleh kosong.';
        header("Location: edit.php?id=" . $id_dept . "&alert_class=" . $alert_class . "&alert_message=" . urlencode($alert_message));
        exit();
    }

    // Query untuk update data departemen
    $update_query = "UPDATE departemen SET nama_dept = ? WHERE id_dept = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "ss", $nama_dept, $id_dept);

    // Menjalankan query dan memeriksa apakah update berhasil
    if (mysqli_stmt_execute($update_stmt)) {
        // Menampilkan alert sukses jika data berhasil diperbarui
        // Redirect ke halaman lain setelah beberapa detik (misalnya 2 detik)
        echo "Data berhasil diperbarui atau tidak ada perubahan data";
    header("refresh:2; url=../HRD1.php#DD");
    exit(); // Pastikan script PHP berhenti setelah header
    } else {
        // Menampilkan alert error jika update gagal
        $alert_class = 'error';
        $alert_message = 'Gagal memperbarui data departemen.';
        header("Location: edit.php?id=" . $id_dept . "&alert_class=" . $alert_class . "&alert_message=" . urlencode($alert_message));
    }

    // Menutup statement
    mysqli_stmt_close($update_stmt);
} else {
    // Jika bukan metode POST
    echo "Data tidak dapat diproses.";
    // Redirect ke halaman lain setelah beberapa detik (misalnya 2 detik)
    header("refresh:2; url=../HRD1.php#DD");
    exit(); // Pastikan script PHP berhenti setelah header
}

// Menutup koneksi
mysqli_close($conn);
?>
