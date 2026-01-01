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
    $SKs = $_POST['SKS']; //array isi data dikirim dengan POST, kunci SKS
    $nilai = $_POST['nilai_angka'];

    // Melakukan operasi aritmatika
    $jumlahSKS = array_sum($SKs); //total nilai array
    $jumlahNilai = array_sum($nilai);
    $IPKFormat100 = $jumlahNilai / $jumlahSKS;
    $IPKFormat4 = ($IPKFormat100 / 100) * 4;
    $IPKFinal = number_format($IPKFormat4, 1); //format desimal 1
    //$rata_rata = $jumlah / count($angka);

    // Simpan hasil ke dalam sesi
    //$_SESSION['jumlah'] = $jumlah;
    //$_SESSION['rata_rata'] = $rata_rata;
    $_SESSION['jumlah_nilai'] = $jumlahNilai;
    $_SESSION['jumlah_SKS'] = $jumlahSKS;
    $_SESSION['IPK_format_100'] = $IPKFormat100;
    $_SESSION['IPK_format_4'] = $IPKFormat4;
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
