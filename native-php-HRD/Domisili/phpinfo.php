<?php
phpinfo();

if (extension_loaded('gd')) {
    echo "Ekstensi GD terinstal.<br>";
    // Informasi lebih detail tentang GD
    print_r(gd_info());
} else {
    echo "Ekstensi GD tidak terinstal.<br>";
}

if (extension_loaded('imagick')) {
    echo "Ekstensi Imagick terinstal.<br>";
    // Informasi lebih detail tentang Imagick
    $imagick = new Imagick();
    print_r($imagick->getVersion());
} else {
    echo "Ekstensi Imagick tidak terinstal.<br>";
}
?>
