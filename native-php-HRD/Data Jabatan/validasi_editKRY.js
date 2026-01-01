function validateForm() {
    // Mendapatkan nilai dari form
    var jabatan = document.forms["editKaryawan"]["jabatan"].value;

    // Validasi: Nama jabatan tidak boleh kosong
    if (jabatan.trim() == "") {
        alert("Nama jabatan tidak boleh kosong.");
        return false;
    }

    // Validasi sukses
    return true;
}
