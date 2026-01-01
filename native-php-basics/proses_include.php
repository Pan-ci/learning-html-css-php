<?php
include "include.php";
/*
include = require
require:
Jika file yang disertakan tidak ditemukan 
atau tidak dapat diakses, 
PHP akan menghasilkan kesalahan fatal. 
Skrip akan berhenti eksekusi.
*/
/*
include:
Jika file yang disertakan tidak ditemukan, 
PHP akan menghasilkan peringatan (warning) dan 
melanjutkan eksekusi skrip. Jadi, skrip tidak akan berhenti.
*/
echo $anka;
echo "<br>";

if ($anka == 100) {
    echo "sangat memuaskan";
} elseif ($anka < 100 && $anka >= 85) {
    echo "memuaskan";
} elseif ($anka < 85 && $anka >= 75) {
    echo "cukup memuaskan";
} elseif ($anka < 75 && $anka >= 50) {
    echo "memuaskan";
} elseif ($anka < 50 && $anka >= 0) {
    echo "mari perbaiki bersama";
}
?>