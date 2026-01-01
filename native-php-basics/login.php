<?php
if (empty($_POST['nama']) && empty($_POST['email'])) {
    header("Location:data_kosong.php");
} if (empty($_POST['nama'])) {
    header("Location:data_kosong.php");
} if (empty($_POST['email'])) {
    header("Location:data_kosong.php");
}  else {
    echo "<center>Nama: ".$_POST['nama']."</center><br>";
    echo "<center>Email: ".$_POST['email']."</center><br>";
    echo date("m-F-Y, g:i:s a");
}
?>