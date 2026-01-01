<?php
/*
dari materi seperti ini:
if (isset($variable_cookies))
namun setcookies gagal 
*/
if (isset($_COOKIE['variable_cookies'])){
    echo 'Ini variabel cookiesnya " ' . $_COOKIE['variable_cookies'] . ' " <br>nilainya:' . $_COOKIE['variable_cookies'];
} else {
    echo "Variabel cookies belum diterapkan";
}
?>