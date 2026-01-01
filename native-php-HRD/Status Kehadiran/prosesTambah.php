<?php
// Mulai session
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login12.php");
    exit();
}

// Koneksi ke database
include_once("koneksi.php");

// Ambil data dari form
$sts_hadir = $_POST['sts_hadir'];

// Validasi: Cek apakah status hadir sudah ada (mengabaikan perbedaan besar kecil huruf)
$queryCheck = "SELECT COUNT(*) AS count FROM sts_hadir WHERE LOWER(sts_hadir) = LOWER(?)";
$stmtCheck = $conn->prepare($queryCheck);
$stmtCheck->bind_param("s", $sts_hadir); // Bind parameter
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();
$row = $resultCheck->fetch_assoc();

if ($row['count'] > 0) {
    // Jika status hadir sudah ada, tampilkan pesan error
    echo "Error: Status hadir '$sts_hadir' sudah ada.";
} else {
    // Query untuk menyimpan status hadir baru jika belum ada
    $query = "INSERT INTO sts_hadir (sts_hadir) VALUES (?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $sts_hadir); // Bind parameter
    if ($stmt->execute()) {
        // Setelah form berhasil disubmit dan data ditambahkan, arahkan pengguna berdasarkan id_admin
if (isset($_SESSION['id_admin'])) {
    header("Location: index.php");
    exit(); // Pastikan script berhenti setelah redirect
}
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
