<?php
// Mulai session
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

// Koneksi ke database
include_once("koneksi.php");

// Ambil data dari form
$domisili = $_POST['domisili'];
$sts_hadir = $_POST['id_KRY'];

// Validasi: Cek apakah status hadir sudah ada (mengabaikan perbedaan besar kecil huruf)
$queryCheck = "SELECT COUNT(*) AS count FROM domisili WHERE LOWER(id_KRY) = LOWER(?)";
$stmtCheck = $conn->prepare($queryCheck);
$stmtCheck->bind_param("s", $sts_hadir); // Bind parameter
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();
$row = $resultCheck->fetch_assoc();

if ($row['count'] > 0) {
    // Jika status hadir sudah ada, tampilkan pesan error
    echo "Error: Domisili karyawan '$sts_hadir' sudah ada.";
} else {
    // Query untuk menyimpan status hadir baru jika belum ada
    $query = "INSERT INTO domisili (id_KRY, domisili) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $sts_hadir, $domisili); // Bind parameter
    if ($stmt->execute()) {
        // Setelah form berhasil disubmit dan data ditambahkan, arahkan pengguna berdasarkan id_admin
if (isset($_SESSION['id_admin'])) {
    header("Location: ../HRD.php#DML");
    exit(); // Pastikan script berhenti setelah redirect
}
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
