<?php
// Koneksi ke database
include_once("koneksi.php");

// Validasi input
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_LHK = $_POST['id_LHK'];
    $id_KRY = $_POST['id_KRY'];
    $Wmasuk_LHK = $_POST['Wmasuk_LHK'];
    $Wkeluar_LHK = $_POST['Wkeluar_LHK'];
    $id_hadir = $_POST['id_hadir'];
    $catatan_LHK = $_POST['catatan_LHK'];

    /* Validasi apakah waktu masuk lebih kecil dari waktu keluar
    if ($Wmasuk_LHK >= $Wkeluar_LHK) {
        echo "Waktu masuk harus lebih kecil dari waktu keluar.";
        exit;
    }*/

    // Periksa apakah kedua waktu (Wmasuk_LHK dan Wkeluar_LHK) tidak kosong atau tidak dalam nilai default
    if ($Wmasuk_LHK !== "" && $Wmasuk_LHK !== "0000-00-00T00:00" && $Wkeluar_LHK !== "" && $Wkeluar_LHK !== "0000-00-00T00:00") {
        // Jika kedua waktu diisi, lakukan perhitungan jam kerja
        $wmasuk = new DateTime($Wmasuk_LHK);
        $wkeluar = new DateTime($Wkeluar_LHK);
        $interval = $wmasuk->diff($wkeluar);

        // Menghitung jam kerja dengan mempertimbangkan jumlah hari
        $jam_kerja = $interval->h + ($interval->i / 60) + ($interval->days * 24);
    } else {
        // Jika salah satu atau kedua waktu kosong, set jam_kerja menjadi 0
        $jam_kerja = 0;
    }

    // Query untuk memperbarui data laporan harian
    $query = "
        UPDATE lhk 
        SET 
            id_KRY = '$id_KRY', 
            Wmasuk_LHK = '$Wmasuk_LHK', 
            Wkeluar_LHK = '$Wkeluar_LHK', 
            id_hadir = '$id_hadir', 
            jam_kerja = '$jam_kerja', 
            catatan_LHK = '$catatan_LHK'
        WHERE id_LHK = '$id_LHK'
    ";

    // Eksekusi query
    if (mysqli_query($conn, $query)) {
        echo "Laporan harian berhasil diperbarui.";
        // Redirect atau tampilkan pesan sukses
        header("Location: index.php"); // Redirect kembali ke halaman laporan harian
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
