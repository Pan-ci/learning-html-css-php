<?php
session_start();
// Sertakan FPDF
require_once('../fpdf186/fpdf.php');
$id_KRY = $_SESSION['id_KRY'];
// Koneksi ke database
include_once("koneksi.php");

// Query untuk mengambil data karyawan
$query = "SELECT kry.nama_KRY, c.* 
                          FROM kontrak c
                          JOIN kry kry ON c.id_KRY_kontrak = kry.id_KRY
                          WHERE c.id_KRY_kontrak = ?"; 
                $stmt_karyawan = $conn->prepare($query);
                $stmt_karyawan->bind_param("s", $id_KRY);
                $stmt_karyawan->execute();
                $result_karyawan = $stmt_karyawan->get_result();

// Membuat objek PDF dengan orientasi potret ('P')
$pdf = new FPDF('P', 'mm', 'A4');  // 'P' untuk Portrait (potret), 'mm' untuk millimeter, 'A4' ukuran kertas
$pdf->AddPage();

// Menambahkan Header
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetY(10);  // Posisi Y untuk header (sesuaikan sesuai kebutuhan)
$pdf->SetX(0);  // Mulai dari sisi kiri halaman
$pdf->Cell(210, 10, 'Data Kontrak', 0, 1, 'C');  // Lebar diubah jadi 210mm untuk ukuran A4 potret

$posisiX = (210 - 35) / 2;  // Posisi X di tengah halaman (210mm adalah lebar A4 potret)

// Menambahkan gambar di tengah halaman
$pdf->Image('Hakim.PNG', $posisiX, 20, 30);

// Menambahkan Garis Pembatas Header dan ketebalan garis
$pdf->SetLineWidth(2);
$pdf->Line(10, 42, 200, 42);  // Garis horizontal di bawah header pada halaman A4 potret
// $pdf->Line(x1, y1, x2, y2)
// Menambahkan Jarak Antar Header dan Tabel
$pdf->Ln(30);  // Menambah jarak 15mm setelah garis pemisah

//$totalWidth = $width * $numColumns;  // Total lebar tabel

// Menghitung posisi X untuk memusatkan tabel
$x = (210 - 170) / 2;  // 210mm adalah lebar halaman A4 potret

$pdf->SetX($x);  // Pindahkan posisi ke tengah halaman

$pdf->SetLineWidth(0.6);
// Menambahkan header tabel
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(25, 10, 'ID Kontrak', 1);
$pdf->Cell(25, 10, 'ID Karyawan', 1);
$pdf->Cell(40, 10, 'Nama Karyawan', 1);
$pdf->Cell(40, 10, 'Awal Kontrak', 1);
$pdf->Cell(40, 10, 'Akhir Kontrak', 1);
$pdf->Ln();

// Mengambil dan menampilkan data karyawan
$pdf->SetFont('Arial', '', 10);
if ($result_karyawan->num_rows > 0) {
    $row_karyawan = $result_karyawan->fetch_assoc();
while ($data = mysqli_fetch_assoc($result_karyawan)) {
    $pdf->SetX($x);
    $pdf->Cell(25, 10, $data['id_kontrak'], 1);
    $pdf->Cell(25, 10, $data['id_KRY_kontrak'], 1);
    $pdf->Cell(40, 10, $data['nama_KRY'], 1);
    $pdf->Cell(40, 10, $data['awal_kontrak'], 1);
    $pdf->Cell(40, 10, $data['akhir_kontrak'], 1);
    $pdf->Ln();
}
}
// Mendapatkan informasi ukuran gambar
$imageInfo = getimagesize('Hakim.PNG');

/*Menampilkan lebar gambar
$lebarGambar = $imageInfo[0];
$tinggiGambar = $imageInfo[1];
$pdf->Cell(210, 10, $lebarGambar, 0, 1, 'C');*/

// Menambahkan Footer dengan Garis Pembatas
$pdf->SetY(-31);  // Posisi Y untuk footer (sesuaikan sesuai kebutuhan)
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetX(0);
$pdf->Cell(210, 10, 'Halaman ' . $pdf->PageNo(), 0, 0, 'C');

// Menambahkan Garis Pembatas Footer
$pdf->Line(10, 280, 200, 280);  // Garis horizontal di atas footer

// Output PDF ke browser (menampilkan di halaman baru)
$pdf->Output('I', 'data_kontrak.pdf');  // 'I' berarti tampilkan di browser
?>