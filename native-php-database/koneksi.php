<?php
    $conn = mysqli_connect("localhost", "root", "", "perpustakaan");

    if(!$conn){
        echo "Koneksi Gagal\n";
        die();
    } else {
        # code...
        echo "<br>Koneksi Berhasil<br>";
    }
?>