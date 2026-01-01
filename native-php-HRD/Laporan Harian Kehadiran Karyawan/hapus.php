<?php
// Koneksi ke database
include_once("koneksi.php");

if (isset($_GET['id_LHK'])) {
    // Ambil id_LHK yang akan dihapus dari URL
    $id_LHK = $_GET['id_LHK'];

    // Pertama, ambil data id_KRY dan Wmasuk_LHK yang terkait dengan id_LHK
    $query = "SELECT id_KRY, Wmasuk_LHK FROM lhk WHERE id_LHK = '$id_LHK'";

    // Eksekusi query untuk mendapatkan id_KRY dan Wmasuk_LHK
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        // Ambil id_KRY dan Wmasuk_LHK
        $row = mysqli_fetch_assoc($result);
        $id_KRY = $row['id_KRY'];
        $Wmasuk_LHK = $row['Wmasuk_LHK'];

        // Menghapus data lembur yang memiliki id_KRY dan tgl_lembur yang sama dengan Wmasuk_LHK
        $query_delete_lembur = "DELETE FROM lembur WHERE id_KRY = '$id_KRY' AND tgl_lembur = DATE('$Wmasuk_LHK')";

        // Eksekusi query untuk menghapus data lembur
        if (mysqli_query($conn, $query_delete_lembur)) {
            // Menghapus data dari tabel lhk
            $query_delete_lhk = "DELETE FROM lhk WHERE id_LHK = '$id_LHK'";

            // Eksekusi query untuk menghapus data lhk
            if (mysqli_query($conn, $query_delete_lhk)) {
                // Redirect dengan pesan sukses
                echo "Berhasil menghapus data laporan harian dan lembur.";
                header("refresh:2; url=../HRD.php#LHK.php?message=success");
            } else {
                // Jika gagal menghapus data lhk
                echo "Error Query saat menghapus data LHK: " . mysqli_error($conn);
                header("refresh:2; url=../HRD.php#LHK");
            }
        } else {
            // Jika gagal menghapus data lembur
            echo "Error Query saat menghapus data lembur: " . mysqli_error($conn);
            header("refresh:2; url=../HRD.php#LHK");
        }
    } else {
        // Jika id_LHK tidak ditemukan
        echo "ID laporan tidak ditemukan.";
        header("refresh:2; url=../HRD.php#LHK");
    }
} else {
    // Redirect jika id_LHK tidak ditemukan dalam query string
    echo "ID laporan tidak ditemukan.";
    header("refresh:2; url=../HRD.php#LHK");
}

// Menutup koneksi
mysqli_close($conn);
?>
