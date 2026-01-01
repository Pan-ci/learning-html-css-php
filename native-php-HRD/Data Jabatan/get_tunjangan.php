<?php
include_once("koneksi.php");

if (isset($_GET['id_gaji'])) {
    $id_gaji = $_GET['id_gaji'];
    
    $query = "SELECT tunjangan FROM gaji WHERE id_gaji = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $id_gaji);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        echo json_encode(['tunjangan' => $data['tunjangan']]);
    } else {
        echo json_encode(['tunjangan' => '0']);
    }
} else {
    echo json_encode(['tunjangan' => '0']);
}
?>
