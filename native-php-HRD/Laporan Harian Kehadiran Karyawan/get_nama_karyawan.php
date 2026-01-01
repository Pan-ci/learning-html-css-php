<?php
include('koneksi.php');

if (isset($_GET['id_KRY'])) {
    $id_KRY = $_GET['id_KRY'];
    
    $query = "SELECT nama_KRY FROM kry WHERE id_KRY = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $id_KRY);
    $stmt->execute();
    $stmt->bind_result($nama_KRY);
    $stmt->fetch();
    
    echo $nama_KRY;
}
?>
