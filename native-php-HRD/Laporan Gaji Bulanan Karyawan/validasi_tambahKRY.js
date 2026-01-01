function validateForm() {
    var Wmasuk = document.getElementById("Wmasuk_LHK").value;
    var Wkeluar = document.getElementById("Wkeluar_LHK").value;
    var catatan = document.getElementById('catatan_LHK').value;
    var status = document.getElementById('id_hadir').value;

    
        var wmasukDate = new Date(Wmasuk);
        var wkeluarDate = new Date(Wkeluar);
        
        if (wmasukDate >= wkeluarDate) {
            alert("Waktu masuk harus lebih kecil dari waktu keluar.");
            return false; // Form tidak dikirim
        }

    // Jika status adalah Izin, Cuti, atau Absen, pastikan catatan diisi
    if (status == 3 || status == 4 || status == 5) {
        // Periksa apakah catatan kosong
        if (catatan.trim() === '') {
            alert("Harap mengisi catatan jika status adalah Izin, Cuti, atau Absen.");
            return false; // Mencegah form untuk disubmit
        }
    }

    // Form valid jika tidak ada error
    return true; // Form valid, kirim ke server
}
