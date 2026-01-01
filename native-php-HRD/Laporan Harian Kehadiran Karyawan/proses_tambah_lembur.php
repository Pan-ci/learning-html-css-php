<?php
// Koneksi ke database
include_once("koneksi.php");

// Validasi input
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $id_KRY = $_POST['id_KRY'];
    $tgl_lembur = $_POST['tgl_lembur'];
    $tambahan_lembur = $_POST['tambahan_lembur'];

    // Menyimpan tambahan lembur ke tabel lembur
    // Cek apakah sudah ada data lembur pada tanggal tersebut
    $cek_lembur_query = "SELECT * FROM lembur WHERE id_KRY = ? AND tgl_lembur = ?";
    $stmt_cek = $conn->prepare($cek_lembur_query);
    $stmt_cek->bind_param("ss", $id_KRY, $tgl_lembur);
    $stmt_cek->execute();
    $result = $stmt_cek->get_result();

    if ($result->num_rows > 0) {
        // Jika data lembur sudah ada, update tambahan_lembur
        $update_lembur_query = "UPDATE lembur SET tambahan_lembur = tambahan_lembur + ? WHERE id_KRY = ? AND tgl_lembur = ?";
        $stmt_update = $conn->prepare($update_lembur_query);
        $stmt_update->bind_param("dss", $tambahan_lembur, $id_KRY, $tgl_lembur);
        if ($stmt_update->execute()) {
            echo "Data tambahan lembur berhasil diperbarui.";
        } else {
            echo "Error saat memperbarui data lembur: " . $stmt_update->error;
        }
    } else {
        // Jika belum ada data lembur pada tanggal tersebut, insert baru
        $insert_lembur_query = "INSERT INTO lembur (id_KRY, tgl_lembur, tambahan_lembur) VALUES (?, ?, ?)";
        $stmt_insert = $conn->prepare($insert_lembur_query);
        $stmt_insert->bind_param("ssd", $id_KRY, $tgl_lembur, $tambahan_lembur);
        if ($stmt_insert->execute()) {
            echo "Data tambahan lembur berhasil disimpan.";
        } else {
            echo "Error saat menyimpan data lembur: " . $stmt_insert->error;
        }
    }

    // Tutup prepared statement
    $stmt_cek->close();
    /*$stmt_update->close();
    $stmt_insert->close();*/

    // Redirect kembali ke halaman laporan
    header("Location: ../HRD.php#LLK");
    exit();
}
?>
