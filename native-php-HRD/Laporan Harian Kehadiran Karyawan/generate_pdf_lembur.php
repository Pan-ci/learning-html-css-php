<?php
// Sertakan FPDF
require_once('../fpdf186/fpdf.php');

// Koneksi ke database
include_once("koneksi.php");

// Query untuk mengambil data laporan lembur
$query = "
    SELECT 
        l.id_Lembur, 
        k.nama_KRY, 
        l.tgl_lembur, 
        l.jam_lembur, 
        l.tambahan_lembur, 
        l.total_jam_lembur
    FROM lembur l
    JOIN kry k ON l.id_KRY = k.id_KRY
";
$result = mysqli_query($conn, $query);

// Membuat objek PDF dengan orientasi landscape ('L')
$pdf = new FPDF('L', 'mm', 'A4');  // 'L' untuk Landscape, 'mm' untuk millimeter, 'A4' ukuran kertas
$pdf->AddPage();

// Menambahkan Header
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetY(10);  // Posisi Y untuk header (sesuaikan sesuai kebutuhan)
$pdf->SetX(0);  // Mulai dari sisi kiri halaman
$pdf->Cell(297, 10, 'Laporan Lembur Karyawan', 0, 1, 'C');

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
$pdf->Cell(20, 10, 'ID Lembur', 1, 0, 'C');
$pdf->Cell(40, 10, 'Nama Karyawan', 1, 0, 'C');
$pdf->Cell(40, 10, 'Tanggal Lembur', 1, 0, 'C');
$pdf->Cell(30, 10, 'Jam Lembur', 1, 0, 'C');
$pdf->Cell(30, 10, 'Tambahan Lembur', 1, 0, 'C');
$pdf->Cell(30, 10, 'Total Jam', 1, 1, 'C');

// Mengambil dan menampilkan data laporan lembur
$pdf->SetFont('Arial', '', 10);
$no = 1;
while ($data = mysqli_fetch_assoc($result)) {
    // Format tanggal lembur
    $tgl_lembur = (new DateTime($data['tgl_lembur']))->format('d-m-Y');
    
    // Mengambil jam lembur dan tambahan lembur langsung dari tabel
    $jam_lembur = number_format($data['jam_lembur'], 2);
    $tambahan_lembur = number_format($data['tambahan_lembur'], 2);
    $total_jam_lembur = number_format($data['total_jam_lembur'], 2);

    // Menampilkan baris data
    $pdf->SetX($x);
    $pdf->Cell(20, 10, $data['id_Lembur'], 1, 0, 'C');
    $pdf->Cell(40, 10, $data['nama_KRY'], 1, 0, 'C');
    $pdf->Cell(40, 10, $tgl_lembur, 1, 0, 'C');
    $pdf->Cell(30, 10, $jam_lembur, 1, 0, 'C');
    $pdf->Cell(30, 10, $tambahan_lembur, 1, 0, 'C');
    $pdf->Cell(30, 10, $total_jam_lembur, 1, 1, 'C');
}

// Menambahkan Footer dengan Garis Pembatas
$pdf->SetY(-31);  // Posisi Y untuk footer (sesuaikan sesuai kebutuhan)
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetX(0);
$pdf->Cell(297, 10, 'Halaman ' . $pdf->PageNo(), 0, 0, 'C');

// Menambahkan Garis Pembatas Footer
$pdf->Line(10, 280, 287, 280);  // Garis horizontal di atas footer

// Output PDF langsung di browser (menampilkan PDF di tab baru)
$pdf->Output('I', 'laporan_lembur.pdf');  // 'I' berarti tampilkan di browser sebagai file PDF
?>
