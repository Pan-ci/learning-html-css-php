<?php
include_once("koneksi.php");

// Ambil data dari form
$id_KRY = $_POST['id_KRY'];
$nama_admin = $_POST['nama_KRY'];
$password_admin = $_POST['pass_admin']; // Pastikan password di-hash sebelum disimpan

// Hash password sebelum disimpan di database (pastikan password tidak disimpan dalam bentuk teks biasa)
$hashed_password = password_hash($password_admin, PASSWORD_BCRYPT);

// Cek apakah ID Admin sudah ada di database
$query_check = "SELECT * FROM admin WHERE id_KRY = ?";
$stmt_check = mysqli_prepare($conn, $query_check);
mysqli_stmt_bind_param($stmt_check, "s", $id_admin);
mysqli_stmt_execute($stmt_check);
$result_check = mysqli_stmt_get_result($stmt_check);

if (mysqli_num_rows($result_check) > 0) {
    // Jika ID sudah ada, tampilkan pesan error dan arahkan ke halaman lain
    echo "ID Karyawan $id_KRY sudah terdaftar sebagai admin.";
    header("tambah.php");
    exit(); // Hentikan eksekusi lebih lanjut
} else {
    // Jika ID belum ada, lanjutkan dengan penyimpanan data
    $query = "INSERT INTO admin (id_KRY, nama_admin, pass_admin) 
              VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);

    // Bind parameter ke prepared statement (gunakan "s" untuk string, "s" untuk password yang di-hash)
    mysqli_stmt_bind_param($stmt, "sss", $id_KRY, $nama_admin, $hashed_password);

    // Menjalankan query
    mysqli_stmt_execute($stmt);

    // Periksa apakah baris berhasil ditambahkan
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        // Jika berhasil, tampilkan pesan sukses dan arahkan ke halaman utama
        echo "Data admin berhasil ditambahkan. Mengalihkan ke halaman utama...";
        header("refresh:2; url=../HRD1.php#DA");
        exit(); // Pastikan script PHP berhenti setelah header
    } else {
        echo "Gagal menambahkan data admin.";
        header("refresh:2; url=../HRD1.php#DA");
        exit(); // Pastikan script PHP berhenti setelah header
    }

    // Menutup statement
    mysqli_stmt_close($stmt);
}

// Menutup koneksi
mysqli_close($conn);
?>