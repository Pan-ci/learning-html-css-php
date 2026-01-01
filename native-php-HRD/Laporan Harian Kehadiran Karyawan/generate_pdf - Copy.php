<?php
session_start();
// Sertakan FPDF
require_once('../fpdf186/fpdf.php');
// Koneksi ke database
include_once('koneksi.php');
$id_KRY = $_SESSION['id_KRY'];

// Query untuk mengambil data laporan harian dari tabel lhk
$query = "SELECT l.id_LHK, k.nama_KRY, l.Wmasuk_LHK, l.Wkeluar_LHK, s.sts_hadir, l.jam_kerja, l.catatan_LHK
          FROM lhk l
          JOIN kry k ON l.id_KRY = k.id_KRY
          JOIN sts_hadir s ON l.id_hadir = s.id_hadir
          WHERE l.id_KRY = ?";
$stmt_karyawan = $conn->prepare($query);
$stmt_karyawan->bind_param("s", $id_KRY);
$stmt_karyawan->execute();
$result_karyawan = $stmt_karyawan->get_result();

// Membuat objek PDF dengan orientasi landscape ('L')
$pdf = new FPDF('L', 'mm', 'A4');  // 'L' untuk Landscape, 'mm' untuk millimeter, 'A4' ukuran kertas
$pdf->AddPage();

// Menambahkan Header
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetY(10);  // Posisi Y untuk header (sesuaikan sesuai kebutuhan)
$pdf->SetX(0);  // Mulai dari sisi kiri halaman
$pdf->Cell(297, 10, 'Laporan Harian Kehadiran Karyawan (LHK)', 0, 1, 'C');

// Menambahkan gambar di tengah halaman
$posisiX = (297 - 35) / 2;  // Posisi X di tengah halaman
$pdf->Image('Hakim.PNG', $posisiX, 20, 30);

// Menambahkan Garis Pembatas Header
$pdf->SetLineWidth(2);
$pdf->Line(10, 42, 287, 42);  // Garis horizontal di bawah header pada halaman A4 landscape

// Menambahkan Jarak Antar Header dan Tabel
$pdf->Ln(30);  // Menambah jarak setelah garis pemisah

// Menghitung posisi X untuk memusatkan tabel
$x = 10;  // Posisi X yang lebih sempit untuk landscape, dimulai dari kiri

$pdf->SetX($x);  // Pindahkan posisi ke kiri halaman

$pdf->SetLineWidth(0.6);
// Menambahkan header tabel
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(20, 10, 'ID LHK', 1, 0, 'C');
$pdf->Cell(40, 10, 'Nama Karyawan', 1, 0, 'C');
$pdf->Cell(40, 10, 'Waktu Masuk', 1, 0, 'C');
$pdf->Cell(40, 10, 'Waktu Keluar', 1, 0, 'C');
$pdf->Cell(30, 10, 'Status', 1, 0, 'C');
$pdf->Cell(30, 10, 'Jam Kerja', 1, 0, 'C');
$pdf->Cell(75, 10, 'Catatan', 1, 1, 'C');

// Mengambil dan menampilkan data laporan harian
$pdf->SetFont('Arial', '', 10);
if ($result_karyawan->num_rows > 0) {
    $row_karyawan = $result_karyawan->fetch_assoc();
$no = 1;
while ($data = mysqli_fetch_assoc($result_karyawan)) {
    // Cek jika Wmasuk_LHK atau Wkeluar_LHK adalah '0000-00-00 00:00:00'
    $wmasuk = ($data['Wmasuk_LHK'] == '0000-00-00 00:00:00') ? 'Tidak Ada Data' : new DateTime($data['Wmasuk_LHK']);
    $wkeluar = ($data['Wkeluar_LHK'] == '0000-00-00 00:00:00') ? 'Tidak Ada Data' : new DateTime($data['Wkeluar_LHK']);

    // Format waktu masuk dan keluar jika valid
    if ($wmasuk instanceof DateTime) {
        $wmasukFormatted = $wmasuk->format('d-m-Y H:i:s');
    } else {
        $wmasukFormatted = $wmasuk; // Tidak Ada Data
    }

    if ($wkeluar instanceof DateTime) {
        $wkeluarFormatted = $wkeluar->format('d-m-Y H:i:s');
    } else {
        $wkeluarFormatted = $wkeluar; // Tidak Ada Data
    }

    // Mengambil jam kerja langsung dari tabel (tanpa perhitungan ulang)
    $jam_kerja = $data['jam_kerja'];

    // Menampilkan baris data
    $pdf->SetX($x);
    $pdf->Cell(20, 10, $data['id_LHK'], 1, 0, 'C');
    $pdf->Cell(40, 10, $data['nama_KRY'], 1, 0, 'C');
    $pdf->Cell(40, 10, $wmasukFormatted, 1, 0, 'C');
    $pdf->Cell(40, 10, $wkeluarFormatted, 1, 0, 'C');
    $pdf->Cell(30, 10, $data['sts_hadir'], 1, 0, 'C');
    $pdf->Cell(30, 10, number_format($jam_kerja, 2), 1, 0, 'C');
    
    // Menampilkan Catatan (menggunakan MultiCell untuk membungkus teks)
    $pdf->SetX($x + 200); // Menyesuaikan posisi X agar tepat di bawah kolom Jam Kerja
    $pdf->MultiCell(75, 10, $data['catatan_LHK'], 1, 'L'); // Membungkus teks jika terlalu panjang
}   }

// Menambahkan Footer dengan Garis Pembatas
$pdf->SetY(-31);  // Posisi Y untuk footer (sesuaikan sesuai kebutuhan)
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetX(0);
$pdf->Cell(297, 10, 'Halaman ' . $pdf->PageNo(), 0, 0, 'C');

// Menambahkan Garis Pembatas Footer
$pdf->Line(10, 280, 287, 280);  // Garis horizontal di atas footer

// Output PDF ke browser untuk ditampilkan di tab baru
$pdf->Output('I', 'laporan_harian_kehadiran.pdf');  // 'I' berarti tampilkan di browser
?>
