<?php
include('koneksi.php');

if (isset($_GET['id_KRY'])) {
    $id_KRY = $_GET['id_KRY'];
    
    // Query untuk mengambil tanggal lembur yang tersedia dan mengurutkannya
    $query = "SELECT DISTINCT tgl_lembur FROM lembur WHERE id_KRY = ? ORDER BY tgl_lembur DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $id_KRY);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Menghasilkan opsi dropdown dengan urutan tanggal
    $options = '<option value="">Pilih Tanggal Lembur</option>';
    while ($row = $result->fetch_assoc()) {
        $options .= '<option value="' . $row['tgl_lembur'] . '">' . $row['tgl_lembur'] . '</option>';
    }
    
    echo $options;
}
?>
