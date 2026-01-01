// Fungsi untuk validasi form
function validateForm() {
    // Ambil nilai input nama departemen dan id departemen
    var id_dept = document.forms["tambahAdmin"]["id_dept"].value;
    var nama_dept = document.forms["tambahAdmin"]["nama_dept"].value;

    // Cek apakah ID Departemen dan Nama Departemen kosong
    if (id_dept == "") {
        alert("ID Departemen tidak boleh kosong.");
        return false; // Mencegah form untuk dikirim
    }
    if (nama_dept == "") {
        alert("Nama Departemen tidak boleh kosong.");
        return false; // Mencegah form untuk dikirim
    }

    // Jika validasi lulus, kembalikan true untuk mengirim form
    return true;
}
