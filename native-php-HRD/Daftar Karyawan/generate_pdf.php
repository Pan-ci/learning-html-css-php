<?php
// Sertakan FPDF
require_once('../fpdf186/fpdf.php');

// Koneksi ke database
include_once("koneksi.php");

// Query untuk mengambil data karyawan
$query = "SELECT kry.*, jabatan.jabatan FROM kry INNER JOIN jabatan ON kry.id_JBT = jabatan.id_jabatan";
$result = mysqli_query($conn, $query);

// Membuat objek PDF dengan orientasi landscape ('L')
$pdf = new FPDF('L', 'mm', 'A4');  // 'L' untuk Landscape, 'mm' untuk millimeter, 'A4' ukuran kertas
$pdf->AddPage();

// Menambahkan Header
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetY(10);  // Posisi Y untuk header (sesuaikan sesuai kebutuhan)
$pdf->SetX(0);  // Mulai dari sisi kiri halaman
$pdf->Cell(297, 10, 'Laporan Data Karyawan', 0, 1, 'C');

$posisiX = (297 - 35) / 2;  // Posisi X di tengah halaman

// Menambahkan gambar di tengah halaman
$pdf->Image('Hakim.PNG', $posisiX, 20, 30);

// Menambahkan Garis Pembatas Header dan ketebalan garis
$pdf->SetLineWidth(2);
$pdf->Line(10, 42, 287, 42);  // Garis horizontal di bawah header pada halaman A4 landscape
// $pdf->Line(x1, y1, x2, y2)
// Menambahkan Jarak Antar Header dan Tabel
$pdf->Ln(30);  // Menambah jarak 15mm setelah garis pemisah

//$totalWidth = $width * $numColumns;  // Total lebar tabel

// Menghitung posisi X untuk memusatkan tabel
$x = (297 - 248) / 2;  // 297mm adalah lebar halaman A4 lanskap

$pdf->SetX($x);  // Pindahkan posisi ke tengah halaman

$pdf->SetLineWidth(0.6);
// Menambahkan header tabel
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(13, 10, 'ID', 1);
$pdf->Cell(40, 10, 'Nama', 1);
$pdf->Cell(40, 10, 'Alamat', 1);
$pdf->Cell(30, 10, 'Telp', 1);
$pdf->Cell(50, 10, 'Email', 1);
$pdf->Cell(35, 10, 'Jabatan', 1);
$pdf->Cell(20, 10, 'Tgl Masuk', 1);
$pdf->Cell(20, 10, 'Status', 1);
$pdf->Ln();

// Mengambil dan menampilkan data karyawan
$pdf->SetFont('Arial', '', 10);
while ($data = mysqli_fetch_assoc($result)) {
    $pdf->SetX($x);
    $pdf->Cell(13, 10, $data['id_KRY'], 1);
    $pdf->Cell(40, 10, $data['nama_KRY'], 1);
    $pdf->Cell(40, 10, $data['alamat_KRY'], 1);
    $pdf->Cell(30, 10, $data['telp_KRY'], 1);
    $pdf->Cell(50, 10, $data['email_KRY'], 1);
    $pdf->Cell(35, 10, $data['jabatan'], 1);
    $pdf->Cell(20, 10, $data['tglMasuk_KRY'], 1);
    $pdf->Cell(20, 10, $data['status_KRY'], 1);
    $pdf->Ln();
}

// Mendapatkan informasi ukuran gambar
$imageInfo = getimagesize('Hakim.PNG');

/*Menampilkan lebar gambar
$lebarGambar = $imageInfo[0];
$tinggiGambar = $imageInfo[1];
$pdf->Cell(297, 10, $lebarGambar, 0, 1, 'C');*/

// Menambahkan Footer dengan Garis Pembatas
$pdf->SetY(-31);  // Posisi Y untuk header (sesuaikan sesuai kebutuhan)
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetX(0);
$pdf->Cell(297, 10, 'Halaman ' . $pdf->PageNo(), 0, 0, 'C');
/*$pdf->SetY(10);  // Posisi Y untuk header (sesuaikan sesuai kebutuhan)
$pdf->SetX(0);  // Mulai dari sisi kiri halaman
$pdf->Cell(297, 10, 'Laporan Data Karyawan', 0, 1, 'C');*/
// Menambahkan Garis Pembatas Footer
$pdf->Line(10, 280, 200, 280);  // Garis horizontal di atas footer

// Output PDF ke browser (menampilkan di halaman baru)
$pdf->Output('I', 'laporan_karyawan.pdf');  // 'I' berarti tampilkan di browser
?>
