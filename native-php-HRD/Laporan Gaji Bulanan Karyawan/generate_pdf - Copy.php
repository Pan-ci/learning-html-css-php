<?php
session_start();
// Sertakan FPDF
require_once('../fpdf186/fpdf.php');

// Koneksi ke database
include_once("koneksi.php");
$id_KRY = $_SESSION['id_KRY'];
// Query untuk mengambil data laporan gaji dan kehadiran karyawan
$query = "
    SELECT 
        kry.nama_KRY, 
        jabatan.jabatan, 
        laporan_gaji_bulanan.*
    FROM laporan_gaji_bulanan
    JOIN kry ON laporan_gaji_bulanan.id_KRY = kry.id_KRY
    JOIN jabatan ON laporan_gaji_bulanan.id_jabatan = jabatan.id_jabatan
    WHERE laporan_gaji_bulanan.id_kry = ?
    ";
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
$pdf->Cell(297, 10, 'Laporan Gaji Karyawan', 0, 1, 'C');

// Menambahkan gambar di tengah halaman
$posisiX = (297 - 35) / 2;  // Posisi X di tengah halaman
$pdf->Image('Hakim.PNG', $posisiX, 20, 30);

// Menambahkan Garis Pembatas Header
$pdf->SetLineWidth(2);
$pdf->Line(10, 42, 287, 42);  // Garis horizontal di bawah header pada halaman A4 landscape

// Menambahkan Jarak Antar Header dan Tabel
$pdf->Ln(30);  // Menambah jarak setelah garis pemisah

// Menghitung posisi X untuk memusatkan tabel
$x = 25;  // Posisi X yang lebih sempit untuk landscape, dimulai dari kiri

$pdf->SetX($x);  // Pindahkan posisi ke kiri halaman

$pdf->SetLineWidth(0.6);
// Menambahkan header tabel untuk halaman pertama
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(40, 10, 'Nama Karyawan', 1, 0, 'C');
$pdf->Cell(30, 10, 'Jabatan', 1, 0, 'C');
$pdf->Cell(30, 10, 'Bulan', 1, 0, 'C');
$pdf->Cell(30, 10, 'Tahun', 1, 0, 'C');
$pdf->Cell(30, 10, 'Gaji Pokok', 1, 0, 'C');
$pdf->Cell(30, 10, 'Tunjangan', 1, 0, 'C');
$pdf->Cell(30, 10, 'Total Gaji', 1, 0, 'C');
$pdf->Cell(30, 10, 'Hari Aktif Berlalu', 1, 1, 'C');

// Mengambil dan menampilkan data laporan harian (Halaman 1)
$pdf->SetFont('Arial', '', 10);
if ($result_karyawan->num_rows > 0) {
    $row_karyawan = $result_karyawan->fetch_assoc();
while ($row = mysqli_fetch_assoc($result_karyawan)) {
    // Menampilkan baris data untuk halaman pertama
    $pdf->SetX($x);
    $pdf->Cell(40, 10, $row['nama_KRY'], 1, 0, 'C');
    $pdf->Cell(30, 10, $row['jabatan'], 1, 0, 'C');
    $pdf->Cell(30, 10, date("F", mktime(0, 0, 0, $row['bulan'], 10)), 1, 0, 'C');
    $pdf->Cell(30, 10, $row['tahun'], 1, 0, 'C');
    $pdf->Cell(30, 10, number_format($row['gaji_pokok'], 0, ',', '.'), 1, 0, 'C');
    $pdf->Cell(30, 10, number_format($row['tunjangan'], 0, ',', '.'), 1, 0, 'C');
    $pdf->Cell(30, 10, number_format($row['total_gaji'], 0, ',', '.'), 1, 0, 'C');
    $pdf->Cell(30, 10, $row['hari_aktif_berlalu'], 1, 1, 'C');
}

// Menambahkan Footer dengan Garis Pembatas
$pdf->SetY(-31);  // Posisi Y untuk footer (sesuaikan sesuai kebutuhan)
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetX(0);
$pdf->Cell(297, 10, 'Halaman ' . $pdf->PageNo(), 0, 0, 'C');

// Tambahkan halaman baru untuk kolom selanjutnya
$pdf->AddPage();  // Pindah ke halaman kedua

// Menambahkan Header
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetY(10);  // Posisi Y untuk header (sesuaikan sesuai kebutuhan)
$pdf->SetX(0);  // Mulai dari sisi kiri halaman
$pdf->Cell(297, 10, 'Laporan Gaji Karyawan', 0, 1, 'C');

// Menambahkan gambar di tengah halaman
$posisiX = (297 - 35) / 2;  // Posisi X di tengah halaman
$pdf->Image('Hakim.PNG', $posisiX, 20, 30);

// Menambahkan Garis Pembatas Header
$pdf->SetLineWidth(2);
$pdf->Line(10, 42, 287, 42);  // Garis horizontal di bawah header pada halaman A4 landscape

// Menambahkan Jarak Antar Header dan Tabel
$pdf->Ln(30);  // Menambah jarak setelah garis pemisah

/* Menghitung posisi X untuk memusatkan tabel
$x = 10;  // Posisi X yang lebih sempit untuk landscape, dimulai dari kiri

$pdf->SetX($x);  // Pindahkan posisi ke kiri halaman*/

$pdf->SetLineWidth(0.6);

// Header untuk halaman kedua
$pdf->SetX($x);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(40, 10, 'Nama Karyawan', 1, 0, 'C');
$pdf->Cell(30, 10, 'Hari Kerja', 1, 0, 'C');
$pdf->Cell(30, 10, 'Hari Absen', 1, 0, 'C');
$pdf->Cell(30, 10, 'Hari Cuti', 1, 0, 'C');
$pdf->Cell(30, 10, 'Hari Izin', 1, 0, 'C');
$pdf->Cell(30, 10, 'Hari Telat', 1, 0, 'C');
$pdf->Cell(30, 10, 'Tambahan Lembur', 1, 0, 'C');
$pdf->Cell(30, 10, 'Potongan', 1, 1, 'C');

// Menampilkan baris data untuk halaman kedua
$pdf->SetFont('Arial', '', 10);
mysqli_data_seek($result_karyawan, 0); // Reset pointer hasil query untuk membaca kembali data dari awal
while ($row = mysqli_fetch_assoc($result_karyawan)) {
    $pdf->SetX($x);
    $pdf->Cell(40, 10, $row['nama_KRY'], 1, 0, 'C');
    $pdf->Cell(30, 10, $row['hari_kerja'], 1, 0, 'C');
    $pdf->Cell(30, 10, $row['hari_absen'], 1, 0, 'C');
    $pdf->Cell(30, 10, $row['hari_cuti'], 1, 0, 'C');
    $pdf->Cell(30, 10, $row['hari_izin'], 1, 0, 'C');
    $pdf->Cell(30, 10, $row['hari_telat'], 1, 0, 'C');
    $pdf->Cell(30, 10, number_format($row['tambahan'], 0, ',', '.'), 1, 0, 'C');
    $pdf->Cell(30, 10, number_format($row['potongan'], 0, ',', '.'), 1, 1, 'C');
}
}
// Menambahkan Footer dengan Garis Pembatas
$pdf->SetY(-31);  // Posisi Y untuk footer (sesuaikan sesuai kebutuhan)
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetX(0);
$pdf->Cell(297, 10, 'Halaman ' . $pdf->PageNo(), 0, 0, 'C');

// Menambahkan Garis Pembatas Footer
$pdf->Line(10, 280, 287, 280);  // Garis horizontal di atas footer

// Output PDF ke browser untuk ditampilkan di tab baru
$pdf->Output('I', 'laporan_gaji_karyawan.pdf');
?>
