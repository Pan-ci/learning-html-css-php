<?php
session_start();
// Koneksi ke database
include_once('koneksi.php');

// Periksa apakah data ada di $_POST terlebih dahulu
if (isset($_POST['id_KRY']) && isset($_POST['bulan']) && isset($_POST['tahun'])) {
    // Ambil data dari POST jika tersedia
    $id_KRY = $_POST['id_KRY'];
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
} elseif (isset($_SESSION['id_KRY']) && isset($_SESSION['bulan']) && isset($_SESSION['tahun'])) {
    // Jika data tidak ada di POST, ambil dari session
    $id_KRY = $_SESSION['id_KRY'];
    $bulan = $_SESSION['bulan'];
    $tahun = $_SESSION['tahun'];
} else {
    // Jika data tidak ditemukan di POST atau session, tampilkan pesan debug
    echo "Error: Data tidak ditemukan dalam POST atau SESSION.<br>";
    echo "Cek apakah form diisi dengan benar atau sesi telah diset.<br>";
    die(); // Berhenti menjalankan script lebih lanjut
}

// Debugging: tampilkan data yang diterima
echo "ID Karyawan: " . $id_KRY . "<br>";
echo "Bulan: " . $bulan . "<br>";
echo "Tahun: " . $tahun . "<br>";

// Query untuk mengambil data karyawan berdasarkan ID
$queryKaryawan = "SELECT * FROM kry WHERE id_KRY = ?";
$stmtKaryawan = $conn->prepare($queryKaryawan);
$stmtKaryawan->bind_param("s", $id_KRY);
$stmtKaryawan->execute();
$resultKaryawan = $stmtKaryawan->get_result();
$karyawan = $resultKaryawan->fetch_assoc();

// Query untuk mengambil kategori gaji berdasarkan jabatan karyawan
$queryKategoriGaji = "
    SELECT gaji.*, jabatan.*
    FROM jabatan
    JOIN gaji ON jabatan.id_GJ = gaji.id_gaji
    WHERE jabatan.id_jabatan = ?";
$stmtKategoriGaji = $conn->prepare($queryKategoriGaji);
$stmtKategoriGaji->bind_param("i", $karyawan['id_JBT']);
$stmtKategoriGaji->execute();
$resultKategoriGaji = $stmtKategoriGaji->get_result();
$kategoriGaji = $resultKategoriGaji->fetch_assoc();
$tunjangan = $kategoriGaji['tunjangan'];  // Mengambil tunjangan
$jabatan = $kategoriGaji['jabatan'];

// Hitung total jam kerja dan lembur dari tabel lhk dan lembur
$queryLhk = "SELECT SUM(jam_Kerja) AS total_jam_kerja 
             FROM lhk 
             WHERE id_KRY = ? AND MONTH(Wmasuk_LHK) = ? AND YEAR(Wmasuk_LHK) = ?";
$stmtLhk = $conn->prepare($queryLhk);
$stmtLhk->bind_param("sii", $id_KRY, $bulan, $tahun);
$stmtLhk->execute();
$resultLhk = $stmtLhk->get_result();
$totalJamKerja = $resultLhk->fetch_assoc()['total_jam_kerja'] ?? 0;

$queryLembur = "SELECT SUM(total_jam_lembur) AS total_jam_lembur 
                FROM lembur 
                WHERE id_KRY = ? AND MONTH(tgl_lembur) = ? AND YEAR(tgl_lembur) = ?";
$stmtLembur = $conn->prepare($queryLembur);
$stmtLembur->bind_param("sii", $id_KRY, $bulan, $tahun);
$stmtLembur->execute();
$resultLembur = $stmtLembur->get_result();
// Ambil total_jam_lembur jika ada, jika tidak ada data, set ke 0
$totalJamLembur = $resultLembur->fetch_assoc()['total_jam_lembur'] ?? 0;

// Total hari kerja aktif pada bulan yang dipilih (Senin - Jumat)
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun); // Total hari dalam bulan tersebut
$workingDays = 0; // Total hari kerja aktif (Senin - Jumat)

// Looping untuk menghitung hari kerja
for ($day = 1; $day <= $daysInMonth; $day++) {
    $date = $tahun . '-' . $bulan . '-' . str_pad($day, 2, '0', STR_PAD_LEFT); // Format tanggal YYYY-MM-DD
    $dayOfWeek = date('N', strtotime($date)); // Mengambil hari dalam minggu (1 = Senin, 7 = Minggu)
    
    // Hitung hanya untuk hari Senin sampai Jumat (hari kerja)
    if ($dayOfWeek >= 1 && $dayOfWeek <= 5) {
        $workingDays++; // Tambah satu hari kerja
    }
}

// Hitung gaji
$gajiPokok = $kategoriGaji['gaji'];
$upahPerHari = $gajiPokok / $workingDays;
$upahPerJam = $upahPerHari / 8;  // Asumsi 8 jam kerja per hari
$gajiLembur = $totalJamLembur * $upahPerJam; // Perhitungan lembur

$TPerHari = $tunjangan / $workingDays;
$TPerJam = $TPerHari / 8;  // Asumsi 8 jam kerja per hari

// Query untuk menghitung jumlah kehadiran, telat, izin, dan alpha
$queryStatus = "
    SELECT 
        COUNT(CASE WHEN s.sts_hadir = 'Hadir' THEN 1 END) AS hari_hadir,
        COUNT(CASE WHEN s.sts_hadir = 'Telat' THEN 1 END) AS hari_telat,
        COUNT(CASE WHEN s.sts_hadir = 'Izin' THEN 1 END) AS hari_izin,
        COUNT(CASE WHEN s.sts_hadir = 'Cuti' THEN 1 END) AS hari_cuti,
        COUNT(CASE WHEN s.sts_hadir = 'Absen' THEN 1 END) AS hari_absen
    FROM lhk l
    JOIN sts_hadir s ON l.id_hadir = s.id_hadir
    WHERE l.id_KRY = ? AND MONTH(l.Wmasuk_LHK) = ? AND YEAR(l.Wmasuk_LHK) = ?";
$stmtStatus = $conn->prepare($queryStatus);
$stmtStatus->bind_param("sii", $id_KRY, $bulan, $tahun);
$stmtStatus->execute();
$resultStatus = $stmtStatus->get_result();
$dataStatus = $resultStatus->fetch_assoc();

// Query untuk mendapatkan total jam kerja dengan status "Telat" (id_hadir = 2)
$queryTelat = "
    SELECT SUM(jam_kerja) AS total_jam_telat
    FROM lhk 
    WHERE id_hadir = 2  -- Status Telat
    AND id_KRY = ?  -- Menambahkan filter berdasarkan id_KRY
    AND MONTH(Wmasuk_LHK) = ? 
    AND YEAR(Wmasuk_LHK) = ?
";

// Prepare dan execute query
$stmtTelat = $conn->prepare($queryTelat);
$stmtTelat->bind_param("sii", $id_KRY, $bulan, $tahun); // Bind parameter id_KRY, bulan, dan tahun
$stmtTelat->execute();
$resultTelat = $stmtTelat->get_result();

// Ambil hasil total jam kerja
$rowTelat = $resultTelat->fetch_assoc();
$totalJamTelat = $rowTelat['total_jam_telat'];

$hari_kerja = $dataStatus['hari_hadir'];
$hari_telat = $dataStatus['hari_telat'];
$hari_izin = $dataStatus['hari_izin'];
$hari_cuti = $dataStatus['hari_cuti'];
$hari_absen = $dataStatus['hari_absen'];
$TShari = $hari_kerja + $hari_izin + $hari_absen;
$TTShari = $hari_kerja + $hari_telat + $hari_izin + $hari_cuti;
$hari_aktif_berlalu = $hari_kerja + $hari_telat + $hari_izin + $hari_cuti + $hari_absen;
// Potongan untuk hari absen
$upahTelat = $totalJamTelat * $upahPerJam;
$potongan = $hari_absen * $upahPerHari;
$potonganIzin = ($hari_izin * $upahPerHari) / 2;
$tambahanCuti = $hari_cuti * $upahPerHari;
$tambahanCutii = $tambahanCuti * $hari_cuti;
$upahTotal = $upahPerHari * $TShari;
$TTotal = $TTShari * $TPerHari;
// Hitung total gaji
$totalGaji = $upahTotal + $upahTelat + $tambahanCutii - $potongan - $potonganIzin + $gajiLembur + $TTotal;
// Insert laporan gaji bulanan
$queryInsertGaji = "
    INSERT INTO laporan_gaji_bulanan (
        id_kry, id_jabatan, bulan, tahun, jam_kerja, lembur, gaji_pokok, tunjangan, 
        total_gaji, id_gaji, hari_kerja, hari_absen, hari_cuti, hari_izin, hari_telat, 
        tambahan, potongan, hari_aktif_berlalu
    ) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmtInsertGaji = $conn->prepare($queryInsertGaji);
$stmtInsertGaji->bind_param(
    "ssiiiddddsiiiiiddi", 
    $id_KRY, $karyawan['id_JBT'], $bulan, $tahun, $totalJamKerja, 
    $totalJamLembur, $gajiPokok, $tunjangan, $totalGaji, $kategoriGaji['id_gaji'], 
    $hari_kerja, $hari_absen, $hari_cuti, $hari_izin, $hari_telat, $gajiLembur, $potongan,
    $hari_aktif_berlalu
);
$stmtInsertGaji->execute();

// Setelah form berhasil disubmit dan data ditambahkan, arahkan pengguna berdasarkan id_admin
if (isset($_SESSION['id_admin'])) {
    header("Location: ../HRD.php#LGB");
}
exit(); // Pastikan script berhenti setelah redirect
?>