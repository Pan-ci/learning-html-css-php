<?php
require_once 'qr-code-reader-master/qr-code-reader-master/vendor/autoload.php';
use Zxing\QrReader;

// Ganti dengan path gambar QR Code yang valid
$imagePath = 'uploads/qrcode.png'; // Pastikan path gambar yang benar

// Memindai QR Code
try {
    $qrReader = new QrReader($imagePath);
    $qrCodeText = $qrReader->text(); // Mendapatkan teks dari QR Code

    if ($qrCodeText) {
        echo "QR Code berhasil dipindai: " . $qrCodeText;
    } else {
        echo "QR Code tidak terdeteksi dalam gambar.";
    }
} catch (Exception $e) {
    echo "Terjadi kesalahan saat memindai QR Code: " . $e->getMessage();
}
?>
