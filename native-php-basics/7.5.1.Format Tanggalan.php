<html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>7.5.1.Format Tanggalan</title>
</head>
<body>
    <?php
    echo date("d-F-Y, g:i:s a");
    echo "<br>";
    echo date("y-M-D, H:i:s a");
    echo "<br>";
    echo "Y - Tahun penuh (contoh: 2023)<br>";
    echo "y - Dua digit tahun (contoh: 23)<br>";
    echo "<br><br>";
    echo "m - Bulan numerik dengan leading zero (contoh: 01 hingga 12)<br>";
    echo "n - Bulan numerik tanpa leading zero (contoh: 1 hingga 12)<br>";
    echo "F - Nama bulan lengkap (contoh: Januari)<br>";
    echo "M - Nama bulan pendek (contoh: Jan)<br>";
    echo "<br><br>";
    echo "d - Hari dengan leading zero (contoh: 01 hingga 31)<br>";
    echo "j - Hari tanpa leading zero (contoh: 1 hingga 31)<br>";
    echo "D - Nama hari pendek (contoh: Sen)<br>";
    echo "l (huruf L) - Nama hari lengkap (contoh: Senin)<br>";
    echo "<br><br>";
    echo "H - Jam dalam format 24 jam dengan leading zero (contoh: 00 hingga 23)<br>";
    echo "h - Jam dalam format 12 jam dengan leading zero (contoh: 01 hingga 12)<br>";
    echo "i - Menit dengan leading zero (contoh: 00 hingga 59)<br>";
    echo "s - Detik dengan leading zero (contoh: 00 hingga 59)<br>";
    echo "a - AM atau PM dalam huruf kecil<br>";
    echo "A - AM atau PM dalam huruf besar<br>"; ?>
</body>
</html>