function validateForm() {
    var gaji = document.forms["editKaryawan"]["gaji"].value;
    var tunjangan = document.forms["editKaryawan"]["tunjangan"].value;

    // Cek apakah gaji kosong
    if (gaji == "" || gaji == null) {
        alert("Gaji harus diisi!");
        return false;
    }

    // Cek apakah gaji negatif atau 0
    if (gaji <= 0) {
        alert("Gaji tidak boleh negatif atau 0!");
        return false;
    }

    // Cek apakah tunjangan kosong
    if (tunjangan == "" || tunjangan == null) {
        alert("Tunjangan harus diisi!");
        return false;
    }

    // Cek apakah tunjangan negatif atau 0
    if (tunjangan <= 0) {
        alert("Tunjangan tidak boleh negatif atau 0!");
        return false;
    }

    return true; // Jika validasi lolos, kirimkan form
}
