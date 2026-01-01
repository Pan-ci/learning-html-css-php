<?php
session_start(); // Memulai session untuk memeriksa login user

/*/ Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login12.php"); // Jika belum login, arahkan ke halaman login
    exit();
}*/

// Koneksi ke database
include_once("koneksi.php");
require_once 'qr-code-reader-master/qr-code-reader-master/vendor/autoload.php';
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Zxing\QrReader;
// Query untuk mengambil data status kehadiran
$query = "SELECT k.nama_KRY, d.* 
            FROM domisili d
            JOIN kry k ON d.id_KRY = k.id_KRY"; 
$hasil = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Domisili</title>
    <link rel="stylesheet" href="templet.css">
    <!-- Memuat pustaka jsQR dari CDN -->
    <script src="https://cdn.jsdelivr.net/npm/jsqr/dist/jsQR.js"></script>
    <style>
        #scanner-container {
            width: 100%;
            height: 300px;
            background: #f1f1f1;
        }
        #error-message {
            color: red;
            font-weight: bold;
        }
    </style>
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
                <h2>Daftar Domisili</h2>
                <a href="generate_pdf.php" target="_blank">
                    <button class="button kirim1">Cetak PDF</button>
                </a>             
                <button class="button kirim" style="width: 150px" onclick="window.location.href='tambah.php'">Tambah Domisili</button>
                <button class="button kirim" style="width: 150px" onclick="window.location.href='../logout.php'">Logout</button><br><br>
                <?php
                echo "<div style=\"background-color: rgba(0, 150, 255, 0.9);\">";
                echo "Selamat datang, " . $_SESSION['username'] . "!<br>";
                echo "</div>";
                ?>
                <!-- Tabel Status Kehadiran --><br>
                <table id="tabel-status-hadir" style="width: 100%; text-align: center;" cellpadding="5" cellspacing="2">
                    <thead>
                        <tr>
                            <th scope="col">ID Domisili</th>
                            <th scope="col">ID Karyawan</th>
                            <th scope="col">Nama Karyawan</th>
                            <th scope="col">Domisili</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($data = mysqli_fetch_array($hasil)) { ?>
                        <tr>
                            <th scope="row"><?php echo $data['id_domisili']; ?></th>
                            <td><?php echo $data['id_KRY']; ?></td>
                            <td><?php echo $data['nama_KRY']; ?></td>
                            <td><?php echo $data['domisili']; ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $data['id_domisili']; ?>">Edit</a>
                    </td><td><a href="hapus.php?id=<?php echo $data['id_domisili']; ?>">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
                <br><br>
                <?php
                // Data yang ingin Anda encode dalam QR Code
$data = 'saya dimana?';
// Membuat objek QR Code
$qrCode = new QrCode($data);

// Menentukan ukuran QR Code agar lebih besar dan jelas
$qrCode->getSize(400); // Ukuran QR Code dalam piksel (misalnya 400px)

// Menentukan tingkat koreksi kesalahan QR Code
$qrCode->getErrorCorrectionLevel(2); // 0 (Low) hingga 3 (High), semakin tinggi semakin besar QR Code-nya

// Tentukan folder untuk menyimpan file QR Code
$uploadDir = 'uploads/';
$filePath = $uploadDir . 'qrcode.png';

// Membuat objek PngWriter untuk menulis QR Code ke file
$writer = new PngWriter();
$options = [PngWriter::WRITER_OPTION_COMPRESSION_LEVEL => -1]; // Opsional: Menentukan level kompresi
$result = $writer->write($qrCode, null, null, $options);

// Simpan hasil QR Code dalam file
file_put_contents($filePath, $result->getImage()); // Menyimpan hasil ke dalam file

// Menyimpan gambar QR Code ke file PNG
$image = $result->getImage(); // Mendapatkan objek gambar
imagepng($image, $filePath); // Menyimpan gambar ke file PNG

// Pastikan untuk membersihkan sumber daya gambar setelah digunakan
imagedestroy($image);
                ?> 
                <?php //echo "<p>QR Code berhasil dibuat dan disimpan di: " . $filePath . "</p>";?>
                <?php //echo '<img src="' . $filePath . '" alt="QR Code" width="200px" height="200px"/>';?><br><br>
                <br><br>
                <!-- Form untuk upload QR Code
                <form action="process_qrcode.php" method="POST" enctype="multipart/form-data">
                    <label for="qr_code_image">Pilih gambar QR Code:</label><br><br>
                    <input type="file" id="qr_code_image" name="qr_code_image" accept="image/*" required>
                    <br><br>
                    <input type="submit" value="Upload QR Code">
                </form><br><br>-->
                <!-- Tempatkan video stream kamera -->
                <div id="scanner-container"></div>
                <!-- Pesan error jika akses kamera gagal -->
                <div id="error-message" style="display: none;">
                    Gagal mengakses webcam. Pastikan webcam tersedia dan izin diaktifkan.
                </div>
                <p id="qr-result">QR Code Hasil: </p>
            </div>
        </div>
    </div>
    <script>
        // Buat elemen video untuk menampilkan stream kamera
        const videoElem = document.createElement('video');
        const resultElem = document.getElementById('qr-result');
        const errorMessageElem = document.getElementById('error-message'); // Elemen untuk menampilkan pesan error

        // Fungsi untuk menangani akses kamera
        function startScanner() {
            // Coba akses webcam
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(function(stream) {
                    // Webcam berhasil diakses, mulai pemindaian QR code
                    videoElem.srcObject = stream;
                    videoElem.setAttribute('playsinline', true); // Agar berjalan di perangkat iOS
                    videoElem.play();

                    // Menampilkan video stream dari kamera di halaman
                    document.getElementById('scanner-container').appendChild(videoElem);

                    // Mulai pemindaian QR Code
                    requestAnimationFrame(scanQRCode);

                    // Sembunyikan pesan error jika akses kamera berhasil
                    errorMessageElem.style.display = 'none';
                })
                .catch(function(error) {
                    // Jika gagal mengakses webcam, tampilkan pesan error
                    console.error('Error accessing webcam: ', error);
                    errorMessageElem.style.display = 'block'; // Menampilkan pesan error
                });
        }

        function scanQRCode() {
            // Pastikan video berjalan dengan baik
            if (videoElem.readyState === videoElem.HAVE_ENOUGH_DATA) {
                const canvas = document.createElement('canvas');
                canvas.width = videoElem.videoWidth;
                canvas.height = videoElem.videoHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(videoElem, 0, 0, canvas.width, canvas.height);
                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);

                // Menggunakan jsQR untuk memindai gambar dari webcam
                const code = jsQR(imageData.data, canvas.width, canvas.height);

                if (code) {
                    // QR Code berhasil ditemukan
                    resultElem.textContent = "QR Code Hasil: " + code.data;

                    // Redirect ke halaman proses
                    const scannedData = code.data;
                    window.location.href = `process_qrcode.php?data=${encodeURIComponent(scannedData)}`;
                } else {
                    resultElem.textContent = 'Scanning for QR code...';
                }
            }

            // Terus melakukan pemindaian setiap frame
            requestAnimationFrame(scanQRCode);
        }

        // Mulai pemindaian QR Code saat halaman dimuat
        startScanner();
    </script>
</body>
</html>
