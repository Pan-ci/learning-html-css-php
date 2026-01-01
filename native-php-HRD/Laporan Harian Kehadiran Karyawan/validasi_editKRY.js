function validateForm() {
    var Wmasuk = document.getElementById("Wmasuk_LHK").value;
    var Wkeluar = document.getElementById("Wkeluar_LHK").value;

    if (Wmasuk !== null && Wkeluar !== null && !empty(Wmasuk) && !empty(Wkeluar)) {
        // Validasi waktu masuk dan keluar
        if (wmasukDate >= wkeluarDate) {
            alert("Waktu masuk harus lebih kecil dari waktu keluar.");
            return false; // Form tidak dikirim
        }
    }
    
    // Jika salah satu input kosong, form tetap valid
    return true; // Form valid, kirim ke server
}
