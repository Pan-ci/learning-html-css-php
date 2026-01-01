function validateForm() {
    var idGaji = document.forms["tambahGaji"]["id_gaji"].value;
    var gaji = document.forms["tambahGaji"]["gaji"].value;
    var tunjangan = document.forms["tambahGaji"]["tunjangan"].value;

    // Validasi ID Gaji - harus diisi
    if (idGaji == "" || idGaji == null) {
        alert("ID Gaji harus diisi!");
        return false;
    }

    // Validasi Gaji - tidak boleh kosong, tidak boleh negatif, tidak boleh nol
    if (gaji == "" || gaji == null) {
        alert("Gaji harus diisi!");
        return false;
    }

    if (parseFloat(gaji) <= 0) {
        alert("Gaji tidak boleh nol atau negatif!");
        return false;
    }

    // Validasi Tunjangan - tidak boleh kosong, tidak boleh negatif, tidak boleh nol
    if (tunjangan == "" || tunjangan == null) {
        alert("Tunjangan harus diisi!");
        return false;
    }

    if (parseFloat(tunjangan) <= 0) {
        alert("Tunjangan tidak boleh nol atau negatif!");
        return false;
    }

    // Jika semua validasi lolos
    return true;
}
