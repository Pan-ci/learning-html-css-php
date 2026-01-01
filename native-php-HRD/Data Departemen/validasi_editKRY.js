// Fungsi untuk validasi form
function validateForm() {
    // Ambil nilai input nama departemen
    var nama_dept = document.forms["editKaryawan"]["nama_dept"].value;

    // Cek apakah nama departemen kosong
    if (nama_dept == "") {
        alert("Nama Departemen tidak boleh kosong.");
        return false; // Mencegah form untuk dikirim
    }

    // Jika validasi lulus, kembalikan true untuk mengirim form
    return true;
}
