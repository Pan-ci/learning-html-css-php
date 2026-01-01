<?php
session_start();
/*
$_SERVER, superglobal array, header, jalur, lokasi skrip
REQUEST_METHOD, kunci metode permintaan
POST, metode permintaan
jika sebuah formulir dikirim menggunakan metode POST, 
maka $_SERVER["REQUEST_METHOD"] akan berisi string "POST".
apakah permintaan yang diterima oleh server adalah hasil dari
pengiriman formulir POST
*/
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Mengambil data dari input
    //$angka = $_POST['angka'];
    /*
    variabel untuk simpan data
    kunci, key, atribut name
    */
    $mataKuliah = $_POST['mata_kuliah'];
    $SKs = $_POST['SKS']; //array isi data dikirim dengan POST, kunci SKS
    $nilai = $_POST['nilai_angka'];

    // Melakukan operasi aritmatika
    //total nilai array $jumlahSKS = array_sum($SKs); 

    $totalNilaiSKS = 0;
    $totalSKS= 0;
    $IPKFormat100 = 0;

    for ($i = 0; $i < count($mataKuliah); $i++) {
        $IPKFormat4 = ($nilai[$i] / 100) * 4;

        $IPKFormat100 += $nilai[$i] * $SKs[$i];
        $totalNilaiSKS += $IPKFormat4 * $SKs[$i];
        $totalSKS += $SKs[$i];
    }

    $IPKSkala100 = $IPKFormat100 / $totalSKS;
    $IPKSkala4 = $totalNilaiSKS / $totalSKS;
    $IPKFinal = number_format($IPKSkala4, 1); //format desimal 1
    
    // Simpan hasil ke dalam sesi
    //$_SESSION['jumlah'] = $jumlah;
    //$_SESSION['rata_rata'] = $rata_rata;
    $_SESSION['jumlah_nilai'] = $IPKFormat100;
    $_SESSION['jumlah_SKS'] = $totalSKS;
    $_SESSION['IPK_format_100'] = $IPKSkala100;
    $_SESSION['IPK_format_4'] = $IPKSkala4;
    $_SESSION['IPK_Final'] = $IPKFinal;

    /*echo "Daffa belum buat file nya :(.<br>";
    echo $jumlahSKS;
    echo "<br>jumlah nilai " . $jumlahNilai;
    echo "<br>ipk (100) {$IPKFormat100}";
    echo "<br>ipk (100) " . number_format($IPKFormat4, 1);*/
    // echo "jumlah nilai" . $jumlahNilai[]; array

    // Redirect ke halaman hasil.html
    header("Location: tes daftar_ipk.php");

    exit();
    //exit("eror");
    /*
        // Validasi input
    if (empty($input)) {
        exit("Input tidak boleh kosong!"); // Menghentikan skrip jika input kosong
    }
    */
} else {
    echo "Tidak ada data yang dikirim.";
}
?>
