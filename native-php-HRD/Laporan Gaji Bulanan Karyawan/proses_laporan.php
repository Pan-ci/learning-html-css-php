<?php
// Ambil data bulan, tahun, dan id_KRY dari form input
$bulan = isset($_POST['bulan']) ? $_POST['bulan'] : date('n');  // Default bulan saat ini
$tahun = isset($_POST['tahun']) ? $_POST['tahun'] : date('Y');   // Default tahun saat ini
$id_KRY = isset($_POST['id_KRY']) ? $_POST['id_KRY'] : '';
$id_lgb = isset($_POST['id_lgb']) ? $_POST['id_lgb'] : '';        // ID Karyawan dari form

// Validasi input bulan
if ($bulan < 1 || $bulan > 12) {
    die("Bulan tidak valid");
}

// Validasi input tahun
if ($tahun < 2000 || $tahun > date('Y')) {
    die("Tahun tidak valid");
}

// Validasi input id_KRY
if (empty($id_KRY)) {
    die("ID Karyawan tidak boleh kosong");
}

// Koneksi ke database (misalnya menggunakan MySQLi atau PDO)
$conn = new mysqli('localhost', 'root', '', 'hrd_3_genap');
// Ambil data karyawan dan gaji pokok berdasarkan bulan dan tahun yang dipilih
$sql = "
    SELECT k.id_KRY, k.nama_KRY, j.id_jabatan, g.gaji, g.tunjangan
    FROM kry k
    JOIN jabatan j ON k.id_JBT = j.id_jabatan
    JOIN gaji g ON j.id_GJ = g.id_gaji
    WHERE k.status_KRY = 'aktif' 
";

$result = $conn->query($sql);

// Pastikan data ditemukan
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id_karyawan = $row['id_KRY'];
        $nama_karyawan = $row['nama_KRY'];
        $gaji_pokok = $row['gaji'];
        $tunjangan = $row['tunjangan'];

        // Proses selanjutnya di sini
    }
} else {
    echo "Tidak ada karyawan yang ditemukan";
}

$conn->close();

// Koneksi ke database (misalnya menggunakan MySQLi atau PDO)
$conn = new mysqli('localhost', 'root', '', 'hrd_3_genap');

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query untuk mengambil data LHK berdasarkan bulan, tahun, dan id_KRY
$sql_kehadiran = "
    SELECT 
        l.id_KRY,
        SUM(l.jam_kerja) AS total_jam_kerja, 
        COUNT(CASE WHEN sh.sts_hadir = 'Absen' THEN 1 END) AS hari_absen,
        COUNT(CASE WHEN sh.sts_hadir = 'Cuti' THEN 1 END) AS hari_cuti,
        COUNT(CASE WHEN sh.sts_hadir = 'Izin' THEN 1 END) AS hari_izin,
        COUNT(CASE WHEN sh.sts_hadir = 'Telat' THEN 1 END) AS hari_telat
    FROM LHK l
    JOIN sts_hadir sh ON l.id_hadir = sh.id_hadir
    WHERE 
        l.id_KRY = '$id_KRY'
        AND MONTH(l.Wmasuk_LHK) = $bulan 
        AND YEAR(l.Wmasuk_LHK) = $tahun
    GROUP BY l.id_KRY
";

// Eksekusi query dan ambil hasilnya
$result_kehadiran = $conn->query($sql_kehadiran);

// Periksa jika data kehadiran ditemukan
if ($result_kehadiran->num_rows > 0) {
    $kehadiran = $result_kehadiran->fetch_assoc();
    $total_jam_kerja = $kehadiran['total_jam_kerja'];
    $hari_absen = $kehadiran['hari_absen'];
    $hari_cuti = $kehadiran['hari_cuti'];
    $hari_izin = $kehadiran['hari_izin'];
    $hari_telat = $kehadiran['hari_telat'];

    // Proses perhitungan gaji dan potongan disini
    // Misalnya perhitungan gaji berdasarkan jam kerja, potongan hari absen, telat, dsb.
} else {
    die("Data kehadiran tidak ditemukan untuk ID Karyawan: $id_KRY, Bulan: $bulan, Tahun: $tahun");
}

// Tutup koneksi
$conn->close();

// Ambil data lembur karyawan
$conn = new mysqli('localhost', 'root', '', 'hrd_3_genap');

// Ambil data lembur berdasarkan bulan dan tahun
$sql_lembur = "
    SELECT 
        SUM(l.total_jam_lembur) AS total_jam_lembur
    FROM lembur l
    WHERE 
        l.id_kry = '$id_KRY' 
        AND MONTH(l.tgl_lembur) = $bulan 
        AND YEAR(l.tgl_lembur) = $tahun
";

$result_lembur = $conn->query($sql_lembur);

// Ambil data lembur
if ($result_lembur->num_rows > 0) {
    $lembur = $result_lembur->fetch_assoc();
    $total_jam_lembur = $lembur['total_jam_lembur'];
    //$tarif_lembur = $lembur['tarif_lembur'];
} else {
    echo "Data lembur tidak ditemukan";
}

$conn->close();

/*/ Contoh perhitungan potongan
$potongan_absen = $hari_absen * 100000;   // Potongan Rp 100.000 per hari absen
$potongan_telat = $hari_telat * 50000;    // Potongan Rp 50.000 per telat
$potongan_total = $potongan_absen + $potongan_telat;

// Total lembur = Jam lembur * Tarif lembur
$total_lembur = $total_jam_lembur * $tarif_lembur;

// Total gaji = Gaji pokok + Tunjangan + Lembur - Potongan
$total_gaji = $gaji_pokok + $tunjangan + $total_lembur - $potongan_total;*/
// Misalnya: hitung jumlah hari kerja dalam bulan tertentu
$jumlah_hari_kerja = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun); //- $jumlah_hari_libur;

// Koneksi ke database untuk menyimpan laporan gaji bulanan
$conn = new mysqli('localhost', 'root', '', 'hrd_3_genap');

$stmt = $conn->prepare("
    INSERT INTO laporan_gaji_bulanan (id_lgb, id_kry, bulan, tahun, gaji_pokok, tunjangan, jam_kerja, hari_kerja, hari_absen, hari_cuti, hari_izin, hari_telat, potongan, lembur, total_gaji)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("sssssdddddddddd", 
$id_lgb, $id_KRY, $bulan, $tahun,
$gaji_pokok, $tunjangan, $total_jam_kerja, 
$jumlah_hari_kerja, $hari_absen, $hari_cuti, $hari_izin, 
$hari_telat, $potongan_total, $total_lembur, $total_gaji);

//$stmt->execute();
if ($stmt === false) {
    die('Error preparing the statement: ' . $conn->error);
}
if (!$stmt->bind_param("sssssdddddddddd", 
    $id_lgb, $id_KRY, $bulan, $tahun,
    $gaji_pokok, $tunjangan, $total_jam_kerja, 
    $jumlah_hari_kerja, $hari_absen, $hari_cuti, $hari_izin, 
    $hari_telat, $potongan_total, $total_lembur, $total_gaji)) {
    die('Error binding parameters: ' . $stmt->error);
}
if ($stmt->execute()) {
    // Redirect ke halaman sukses setelah data disimpan
    header('Location: input tahun dan bulan.html'); // Ganti dengan halaman yang sesuai
    exit; // Pastikan script berhenti setelah redirect
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>
