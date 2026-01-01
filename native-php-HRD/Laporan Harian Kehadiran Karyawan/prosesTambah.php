<?php
session_start();  // Pastikan ini ada di bagian atas file PHP Anda
// Koneksi ke database
include_once("koneksi.php");

// Cek koneksi database
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
//echo "Koneksi ke database berhasil.<br>"; // Debugging koneksi

// Validasi input
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //echo "Form telah disubmit.<br>"; // Debugging form submission

    // Ambil data dari form
    $id_KRY = $_POST['id_KRY'];
    $Wmasuk_LHK = isset($_POST['Wmasuk_LHK']) && !empty($_POST['Wmasuk_LHK']) ? $_POST['Wmasuk_LHK'] : '0000-00-00 00:00:00';
    $Wkeluar_LHK = isset($_POST['Wkeluar_LHK']) && !empty($_POST['Wkeluar_LHK']) ? $_POST['Wkeluar_LHK'] : '0000-00-00 00:00:00';
    $id_hadir = $_POST['id_hadir'];
    $catatan_LHK = $_POST['catatan_LHK'];

    // Cek jika karyawan sudah tercatat masuk atau keluar pada tanggal yang sama
    // Query untuk cek duplikasi, hanya jika **kedua** waktu masuk dan keluar bernilai '0000-00-00 00:00:00'
$check_query = "SELECT * FROM lhk WHERE id_KRY = ? 
                AND (
                    (DATE(Wmasuk_LHK) = DATE(?) AND Wmasuk_LHK != '0000-00-00 00:00:00') OR 
                    (DATE(Wkeluar_LHK) = DATE(?) AND Wkeluar_LHK != '0000-00-00 00:00:00') OR
                    (Wmasuk_LHK = '0000-00-00 00:00:00' AND Wkeluar_LHK = '0000-00-00 00:00:00')
                )";
    $stmt_check = $conn->prepare($check_query);
    $stmt_check->bind_param("sss", $id_KRY, $Wmasuk_LHK, $Wkeluar_LHK);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    // Jika ada hasil, berarti karyawan sudah masuk atau keluar pada tanggal tersebut
    if (mysqli_num_rows($result_check) > 0) {
        echo "Error: Karyawan sudah tercatat masuk atau keluar pada tanggal yang sama.<br>";
        // Pengalihan halaman dilakukan DI SINI, sebelum menutup prepared statement
                    if (isset($_SESSION['id_admin'])) {
                        // Cek apakah id_admin terdaftar di session
                        if ($_SESSION['id_admin'] == '1') {
                            // Jika id_admin adalah ADM1 (Admin), arahkan ke halaman Admin
                            header("refresh:2; url=../HRD.php#LHK");
                        } else {
                            // Jika id_admin bukan ADM1, asumsikan itu adalah Manager atau pengguna lainnya
                            header("refresh:2; url=../HRD - Copy.php#LHK");
                        }
                        exit(); // Pastikan script berhenti setelah redirect
                    }
    }

    // Debugging data yang diterima dari form
    //var_dump($id_KRY, $Wmasuk_LHK, $Wkeluar_LHK, $id_hadir, $catatan_LHK);

    // Cek jika Wmasuk_LHK dan Wkeluar_LHK bernilai '0000-00-00 00:00:00'
    if ($Wmasuk_LHK == '0000-00-00 00:00:00' && $Wkeluar_LHK == '0000-00-00 00:00:00') {
        // Ubah id_status menjadi 5 jika kondisi terpenuhi
        $id_hadir = 5;
    }

    // Tentukan status kehadiran berdasarkan jam masuk
    $wmasuk = new DateTime($Wmasuk_LHK);
    $jam_masuk = $wmasuk->format('H'); // Ambil jam dari Wmasuk_LHK

    if ($Wkeluar_LHK == '0000-00-00 00:00:00' && $id_hadir == 3) {
        // Ubah id_status menjadi 5 jika kondisi terpenuhi
        //$id_hadir = 5;
    } else if ($Wkeluar_LHK == '0000-00-00 00:00:00' && $id_hadir != 5) {
        // Ubah id_status menjadi 5 jika kondisi terpenuhi
        $id_hadir = 5;
    } else if ($jam_masuk >= 8) {
        $id_hadir = 2; // Telat
    }

    // Jika waktu masuk atau keluar kosong, maka jam kerja 0
    if ($Wkeluar_LHK == '0000-00-00 00:00:00' || empty($Wmasuk_LHK)) {
        $jam_kerja = 0;
        $lembur = 0;
    } else {
        // Hitung jam kerja
        $wkeluar = new DateTime($Wkeluar_LHK);
        $interval = $wmasuk->diff($wkeluar);
        $jam_kerja = $interval->h + ($interval->i / 60) + ($interval->days * 24);

        // Tentukan jam kerja normal, misalnya 8 jam per hari
        $jam_kerja_normal = 8;

        // Jika jam kerja melebihi jam kerja normal, sisanya dihitung sebagai lembur
        if ($jam_kerja > $jam_kerja_normal) {
            $lembur = $jam_kerja - $jam_kerja_normal;
            $jam_kerja = $jam_kerja_normal; // Catat jam kerja di tabel LHK hanya 8 jam
        } else {
            $lembur = 0; // Tidak ada lembur jika jam kerja tidak melebihi jam kerja normal
        }
    }

    // Debugging hasil perhitungan jam kerja
    //echo "Jam kerja: $jam_kerja, Lembur: $lembur<br>";

    // Menyimpan data ke tabel lhk
    $stmt_lhk = $conn->prepare("INSERT INTO lhk (id_KRY, Wmasuk_LHK, Wkeluar_LHK, id_hadir, jam_kerja, catatan_LHK) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt_lhk === false) {
        echo "Error preparing statement lhk: " . $conn->error . "<br>"; // Debugging error prepare statement
    } else {
        //echo "Statement lhk prepared successfully.<br>";

    }

    $stmt_lhk->bind_param("sssids", $id_KRY, $Wmasuk_LHK, $Wkeluar_LHK, $id_hadir, $jam_kerja, $catatan_LHK);

    if ($stmt_lhk->execute()) {
        echo "Laporan harian berhasil disimpan.<br>";

//$Wmasuk_LHK = new DateTime($row['Wmasuk_LHK']);
$bulan_wmasuk = $Wmasuk_LHK->format('m'); // Ambil bulan dari Wmasuk_LHK
$tahun_wmasuk = $Wmasuk_LHK->format('Y');

$_SESSION['bulan'] = $bulan_wmasuk;
$_SESSION['tahun'] = $tahun_wmasuk;
$_SESSION['id_KRY'] = $id_KRY;

include("../Laporan Gaji Bulanan/prosesTambah.php");

            if ($lembur > 0) {

                $stmt_lembur = $conn->prepare("INSERT INTO lembur (id_KRY, tgl_lembur, jam_lembur, total_jam_lembur) VALUES (?, ?, ?, ?)");
                if ($stmt_lembur === false) {
                    echo "Error preparing statement lembur: " . $conn->error . "<br>"; // Debugging error prepare statement lembur
                } else {
                    //echo "Statement lembur prepared successfully.<br>";
                }

                $stmt_lembur->bind_param("ssdd", $id_KRY, $Wmasuk_LHK, $lembur, $lembur);

                if ($stmt_lembur->execute()) {
                    echo "Laporan harian dan data lembur berhasil disimpan.<br>";
                    // Pengalihan halaman dilakukan DI SINI, sebelum menutup prepared statement
                    if (isset($_SESSION['id_admin'])) {
                        // Cek apakah id_admin terdaftar di session
                        if ($_SESSION['id_admin'] == '1') {
                            // Jika id_admin adalah ADM1 (Admin), arahkan ke halaman Admin
                            header("refresh:2; url=../HRD.php#LHK");
                        } else {
                            // Jika id_admin bukan ADM1, asumsikan itu adalah Manager atau pengguna lainnya
                            header("refresh:2; url=../HRD - Copy.php#LHK");
                        }
                        exit(); // Pastikan script berhenti setelah redirect
                    }
                } else {
                    echo "Error saat menyimpan data lembur: " . $stmt_lembur->error . "<br>"; // Debugging error eksekusi lembur
                }
                $stmt_lembur->close(); // Menutup prepared statement lembur jika sudah digunakan
            }
         else {
            echo "Laporan harian berhasil disimpan. Karyawan tidak lembur.<br>"; // Debugging karyawan tidak lembur
            // Pengalihan halaman dilakukan DI SINI, sebelum menutup prepared statement
                    if (isset($_SESSION['id_admin'])) {
                        // Cek apakah id_admin terdaftar di session
                        if ($_SESSION['id_admin'] == '1') {
                            // Jika id_admin adalah ADM1 (Admin), arahkan ke halaman Admin
                            header("refresh:2; url=../HRD.php#LHK");
                        } else {
                            // Jika id_admin bukan ADM1, asumsikan itu adalah Manager atau pengguna lainnya
                            header("refresh:2; url=../HRD - Copy.php#LHK");
                        }
                        exit(); // Pastikan script berhenti setelah redirect
                    }
        }
    } else {
        echo "Error saat menyimpan laporan harian: " . $stmt_lhk->error . "<br>"; // Debugging error eksekusi laporan harian
    }

    // Menutup prepared statement
    $stmt_lhk->close();
}
?>
