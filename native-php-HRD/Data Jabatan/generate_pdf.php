<?php
// Sertakan FPDF
require_once('../fpdf186/fpdf.php');

// Koneksi ke database
include_once("koneksi.php");

// Query untuk mengambil data jabatan, departemen, dan gaji
$query = "
    SELECT 
        j.id_jabatan, 
        j.jabatan, 
        d.nama_dept, 
        g.gaji, 
        g.tunjangan 
    FROM jabatan j
    INNER JOIN departemen d ON j.id_dept = d.id_dept
    INNER JOIN gaji g ON j.id_GJ = g.id_gaji
";
$result = mysqli_query($conn, $query);

// Membuat objek PDF dengan orientasi landscape ('L')
$pdf = new FPDF('L', 'mm', 'A4');  // 'L' untuk Landscape, 'mm' untuk millimeter, 'A4' ukuran kertas
$pdf->AddPage();

// Menambahkan Header
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetY(10);  // Posisi Y untuk header (sesuaikan sesuai kebutuhan)
$pdf->SetX(0);  // Mulai dari sisi kiri halaman
$pdf->Cell(297, 10, 'Laporan Data Jabatan', 0, 1, 'C');

// Menambahkan gambar di tengah halaman
$posisiX = (297 - 35) / 2;  // Posisi X di tengah halaman
$pdf->Image('Hakim.PNG', $posisiX, 20, 30);

// Menambahkan Garis Pembatas Header
$pdf->SetLineWidth(2);
$pdf->Line(10, 42, 287, 42);  // Garis horizontal di bawah header pada halaman A4 landscape

// Menambahkan Jarak Antar Header dan Tabel
$pdf->Ln(30);  // Menambah jarak 15mm setelah garis pemisah

// Menghitung posisi X untuk memusatkan tabel
$x = (297 - 220) / 2;  // Posisi tengah untuk tabel dengan lebar kolom yang lebih banyak

$pdf->SetX($x);  // Pindahkan posisi ke tengah halaman

$pdf->SetLineWidth(0.6);
// Menambahkan header tabel
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(30, 10, 'ID Jabatan', 1, 0, 'C');
$pdf->Cell(50, 10, 'Jabatan', 1, 0, 'C');
$pdf->Cell(60, 10, 'Nama Departemen', 1, 0, 'C');
$pdf->Cell(40, 10, 'Gaji', 1, 0, 'C');
$pdf->Cell(40, 10, 'Tunjangan', 1, 1, 'C');

// Mengambil dan menampilkan data jabatan, departemen, dan gaji
$pdf->SetFont('Arial', '', 10);
while ($data = mysqli_fetch_assoc($result)) {
    $pdf->SetX($x);
    $pdf->Cell(30, 10, $data['id_jabatan'], 1, 0, 'C');
    $pdf->Cell(50, 10, $data['jabatan'], 1, 0, 'C');
    $pdf->Cell(60, 10, $data['nama_dept'], 1, 0, 'C');
    $pdf->Cell(40, 10, number_format($data['gaji'], 0, ',', '.'), 1, 0, 'C');
    $pdf->Cell(40, 10, number_format($data['tunjangan'], 0, ',', '.'), 1, 1, 'C');
}

// Menambahkan Footer dengan Garis Pembatas
$pdf->SetY(-31);  // Posisi Y untuk footer (sesuaikan sesuai kebutuhan)
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetX(0);
$pdf->Cell(297, 10, 'Halaman ' . $pdf->PageNo(), 0, 0, 'C');

// Menambahkan Garis Pembatas Footer
$pdf->Line(10, 280, 287, 280);  // Garis horizontal di atas footer

// Output PDF ke browser untuk ditampilkan
$pdf->Output('I', 'laporan_data_jabatan.pdf');  // 'I' berarti tampilkan di browser
?>
