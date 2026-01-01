<?php
session_start(); // Memulai session untuk memeriksa login user

// Cek apakah user sudah login
/*if (!isset($_SESSION['username'])) {
    header("Location: login12.php"); // Jika belum login, arahkan ke halaman login
    exit();
}*/

// Koneksi ke database
//include_once("koneksi.php");
require_once 'qr-code-reader-master/qr-code-reader-master/vendor/autoload.php';
use Zxing\QrReader;
use khanamiryan\QrCode\QrCode;
//use khanamiryan\QrCode\Reader\QrReader;
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("sql204.infinityfree.com", "if0_38129828", "vanxi58424", "if0_38129828_hrd_3_genap");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Ambil nilai id_KRY dari sesi
$idKRY = $_SESSION['id_KRY'];

// Query untuk mencari user berdasarkan id_KRY
$sql = "SELECT d.domisili, k.nama_KRY 
        FROM domisili d
        JOIN kry k ON d.id_KRY = k.id_KRY
        WHERE d.id_KRY = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $idKRY); // Menggunakan id_KRY dari sesi sebagai parameter
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Domisili</title>
    <link rel="stylesheet" href="templet.css">
</head>
<body>
    <header>
        <img src="rumput.jpg" alt="sentuh rumput dulu" class="header-image">
        <div class="overlay"></div>
        <h1>HR Management</h1>
    </header>
    <hr>
    <div class="containerBG">
        <div class="containerEstimasi">
            <div class="boxx">
                <br>
                <h2>Domisili</h2>
                <?php
                echo "<div style=\"background-color: rgba(0, 150, 255, 0.9);\">";
                echo "Selamat datang, " . $_SESSION['username'] . "!<br>";
                echo "</div>";
                ?><br>
                <?php
                    /*/ Cek format gambar yang di-upload dan konversi ke GIF jika perlu
                    $image = null;
                    $outputFilePath = $uploadDir . 'converted_image.gif'; // Menyimpan file sebagai GIF
            
                    switch ($imageInfo['mime']) {
                        case 'image/jpeg':
                            // Jika gambar JPEG, konversi ke GIF
                            $image = imagecreatefromjpeg($uploadFilePath);
                            if ($image) {
                                // Simpan sebagai GIF
                                imagegif($image, $outputFilePath);
                                echo "Gambar berhasil dikonversi menjadi GIF.<br>";
                            }
                            break;
                        case 'image/png':
                            // Jika gambar PNG, konversi ke GIF
                            $image = imagecreatefrompng($uploadFilePath);
                            if ($image) {
                                // Simpan sebagai GIF
                                imagegif($image, $outputFilePath);
                                echo "Gambar berhasil dikonversi menjadi GIF.<br>";
                            }
                            break;
                        case 'image/gif':
                            // Jika gambar sudah GIF, tidak perlu konversi
                            $image = imagecreatefromgif($uploadFilePath);
                            break;
                        default:
                            echo "Format gambar tidak didukung.";
                            exit;
                    }
            
                    // Cek apakah gambar berhasil dimuat
                    if (!$image) {
                        echo "Gagal memuat gambar.<br>";
                        exit;
                    }
            
                    // Bersihkan memori
                    imagedestroy($image);
                    
                    if (file_exists($uploadFilePath) && is_readable($uploadFilePath)) {
                        echo "File dapat dibaca oleh PHP.";
                    } else {
                        echo "File tidak dapat dibaca oleh PHP.";
                    }*/       
// Proses jika ada data yang dikirim via upload gambar QR code
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['qr_code_image'])) {
    // Tentukan lokasi tempat menyimpan file yang di-upload
    $uploadDir = 'uploads/';
    $uploadFile = $uploadDir . basename($_FILES['qr_code_image']['name']);
    $uploadFilePath = __DIR__ . '/' . $uploadFile;
    
    // Proses upload file QR Code
    if (move_uploaded_file($_FILES['qr_code_image']['tmp_name'], $uploadFilePath)) {
        try {
            // Membaca QR Code dari gambar yang di-upload
            $qrReader = new QrReader($uploadFilePath);
            $qrCodeText = $qrReader->text(); // Mengambil teks dari QR Code
            if ($qrCodeText !== null && $qrCodeText !== '') {
                // Validasi dan menampilkan data dari QR Code
                if (strpos($qrCodeText, 'saya dimana?') !== false) {
                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        $domisili = $row['domisili'];
                        $namaKRY = $row['nama_KRY'];
                        echo "Nama Karyawan: " . $namaKRY . "<br>";
                        echo "Domisili: " . $domisili . "<br>";
                    } else {
                        echo "Tidak ada data ditemukan.";
                    }
                } else {
                    echo "QR Code berhasil dibaca, namun isi teks QR Code tidak sesuai.";
                }
            } else {
                echo "QR Code gagal dibaca atau tidak mengandung teks.";
            }
        } catch (Exception $e) {
            echo "Terjadi kesalahan dalam pemrosesan QR Code: " . $e->getMessage();
        }
    } else {
        echo "Gagal meng-upload file QR Code.";
    }
} 

// Proses jika ada data hasil scan QR Code via URL (dari kamera)
if (isset($_GET['data'])) {
    $scannedData = $_GET['data'];
    // Validasi hasil scan QR Code
    if (strpos($scannedData, 'saya dimana?') !== false) {
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $domisili = $row['domisili'];
            $namaKRY = $row['nama_KRY'];
            echo "Nama Karyawan: " . $namaKRY . "<br>";
            echo "Domisili: " . $domisili . "<br>";
        } else {
            echo "Tidak ada data ditemukan.";
        }
    } else {
        echo "QR Code berhasil dibaca, namun isi teks QR Code tidak sesuai.";
    }
}
?>
            <br><br>
                <!-- Form untuk upload QR Code
                <form action="process_qrcode.php" method="POST" enctype="multipart/form-data">
                    <label for="qr_code_image">Pilih gambar QR Code:</label><br><br>
                    <input type="file" id="qr_code_image" name="qr_code_image" accept="image/*" required>
                    <br><br>
                    <input type="submit" value="Upload QR Code">
                </form> -->
                </div>
        </div>
    </div>
</body>
</html>
