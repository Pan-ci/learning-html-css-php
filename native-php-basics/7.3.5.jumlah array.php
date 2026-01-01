<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>jumlah array</title>
</head>
<body>
    <?php
    // ini komentar
    $nama[] = "Fulan-0";
    $nama[] = "Fulan-1";
    $nama[] = "Fulan-2";
    $jumlah_array = count($nama); 
    echo $nama[0] . $nama[1] . $nama[2];
    echo "<br>";
    echo "jumlah elemen array: " . $jumlah_array;
    ?>
</body>
</html>