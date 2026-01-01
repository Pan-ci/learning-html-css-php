<?php
include_once("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_admin = $_POST['id_admin'];
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $new_username = $_POST['nama_admin'];

    // Ambil password lama dari database
    $query = "SELECT * FROM admin WHERE id_admin = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $id_admin);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_array($result);
    mysqli_stmt_close($stmt);

    // Cek apakah password lama benar
    if (password_verify($old_password, $data['pass_admin'])) {
        // Validasi password baru dan konfirmasi
        if ($new_password === $confirm_password) {
            // Pastikan password baru tidak sama dengan password lama
            if ($old_password !== $new_password) {
                // Hash password baru
                $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);

                // Update data nama admin dan password baru
                $update_query = "UPDATE admin SET pass_admin = ?, nama_admin = ? WHERE id_admin = ?";
                $update_stmt = mysqli_prepare($conn, $update_query);
                mysqli_stmt_bind_param($update_stmt, "sss", $hashed_new_password, $new_username, $id_admin);

                if (mysqli_stmt_execute($update_stmt)) {
                    // Menampilkan alert dan mengarahkan ke halaman edit dengan pesan sukses
                    $alert_class = 'success';
                    $alert_message = 'Data berhasil diperbarui!';
                    header("refresh:2; url=../HRD1.php#DA");
                    exit();
                } else {
                    // Menampilkan alert error
                    $alert_class = 'error';
                    $alert_message = 'Gagal memperbarui data.';
                    header("refresh:2; url=../HRD1.php#DA");
                    exit();
                }
                mysqli_stmt_close($update_stmt);
            } else {
                // Menampilkan alert error
                $alert_class = 'error';
                $alert_message = 'Password baru tidak boleh sama dengan password lama.';
                header("Location: edit.php?id=" . $id_admin . "&alert_class=" . $alert_class . "&alert_message=" . urlencode($alert_message));
                exit();
            }
        } else {
            // Menampilkan alert error
            $alert_class = 'error';
            $alert_message = 'Konfirmasi password baru tidak sesuai.';
            header("Location: edit.php?id=" . $id_admin . "&alert_class=" . $alert_class . "&alert_message=" . urlencode($alert_message));
            exit();
        }
    } else {
        // Menampilkan alert error
        $alert_class = 'error';
        $alert_message = 'Password lama salah.';
        header("Location: edit.php?id=" . $id_admin . "&alert_class=" . $alert_class . "&alert_message=" . urlencode($alert_message));
        exit();
    }
}

mysqli_close($conn);
?>