function validateStatus() {
    // Ambil nilai status yang dipilih
    var stsHadir = document.getElementById('sts_hadir').value;
    
    // Cek jika status yang dipilih sudah ada di database (validasi server-side diperlukan)
    var statusExists = false;

    // Ambil data yang ada di server dan bandingkan dengan input
    var statuses = ["Hadir", "Telat", "Izin", "Cuti", "Absen"]; // status yang mungkin

    // Cek apakah status yang dipilih sudah ada di dalam list yang ada
    for (var i = 0; i < statuses.length; i++) {
        if (stsHadir == statuses[i]) {
            statusExists = true;
            break;
        }
    }

    // Jika status yang dipilih sudah ada, tampilkan pesan error dan batalkan pengiriman form
    if (statusExists) {
        alert("Status yang Anda pilih sudah ada.");
        return false;
    }
    return true;
}
