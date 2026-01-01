<?php
// Sertakan FPDF
require_once('../fpdf186/fpdf.php');

// Koneksi ke database
include_once("koneksi.php");

// Query untuk mengambil data karyawan
$query = "SELECT k.nama_KRY, d.* 
            FROM domisili d
            JOIN kry k ON d.id_KRY = k.id_KRY"; 
$hasil = mysqli_query($conn, $query);

// Membuat objek PDF dengan orientasi landscape ('L')
$pdf = new FPDF('L', 'mm', 'A4');  // 'L' untuk Landscape, 'mm' untuk millimeter, 'A4' ukuran kertas
$pdf->AddPage();

// Menambahkan Header
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetY(10);  // Posisi Y untuk header (sesuaikan sesuai kebutuhan)
$pdf->SetX(0);  // Mulai dari sisi kiri halaman
$pdf->Cell(297, 10, 'Data Domisili', 0, 1, 'C');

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
$x = (297 - 110) / 2;  // 297mm adalah lebar halaman A4 lanskap

$pdf->SetX($x);  // Pindahkan posisi ke tengah halaman

$pdf->SetLineWidth(0.6);
// Menambahkan header tabel
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(15, 10, 'ID Domisili', 1);
$pdf->Cell(15, 10, 'ID Karyawan', 1);
$pdf->Cell(40, 10, 'Nama Karyawan', 1);
$pdf->Cell(40, 10, 'Domisili', 1);
$pdf->Ln();

// Mengambil dan menampilkan data karyawan
$pdf->SetFont('Arial', '', 10);
while ($data = mysqli_fetch_assoc($hasil)) {
    $pdf->SetX($x);
    $pdf->Cell(15, 10, $data['id_domisili'], 1);
    $pdf->Cell(15, 10, $data['id_KRY'], 1);
    $pdf->Cell(40, 10, $data['nama_KRY'], 1);
    $pdf->Cell(40, 10, $data['domisili'], 1);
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
$pdf->Output('I', 'data_domisili.pdf');  // 'I' berarti tampilkan di browser
?>
