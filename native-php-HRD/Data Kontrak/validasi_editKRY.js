function validateForm() {
    var awal_kontrak = document.getElementById("awal_kontrak").value;
    var akhir_kontrak = document.getElementById("akhir_kontrak").value;

    if (awal_kontrak !== null && akhir_kontrak !== null && !empty(awal_kontrak) && !empty(akhir_kontrak)) {
        /*/ Validasi waktu masuk dan keluar
        var awal_kontrakYear = new Date(awal_kontrak).getYear();
        var akhir_kontrakYear = new Date(akhir_kontrak).getYear();
        var awal_kontrakMonth = new Date(awal_kontrak).getMonth();
        var akhir_kontrakMonth = new Date(akhir_kontrak).getMonth();
        var awal_kontrakDay = new Date(awal_kontrak).getDay();
        var akhir_kontrakDay = new Date(akhir_kontrak).getDay();*/
        var awal_kontrakTime = new Date(awal_kontrak).getTime();
        var akhir_kontrakTime = new Date(akhir_kontrak).getTime();

        if (awal_kontrakTime >= akhir_kontrakTime) {
            alert("Waktu masuk harus lebih kecil dari waktu keluar.");
            return false; // Form tidak dikirim
        }
    } else {
        alert("Harap isi kedua tanggal.");
        return false; // Form tidak dikirim jika ada input kosong
    }
    
    // Jika salah satu input kosong, form tetap valid
    return true; // Form valid, kirim ke server
}
