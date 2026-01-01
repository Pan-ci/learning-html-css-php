// Fungsi untuk melakukan validasi sebelum mengirimkan formulir
function validateForm() {
    // Mendapatkan nilai input
    const oldPassword = document.getElementById('old_password').value;
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const username = document.getElementById('nama_admin').value;

    // Validasi password lama (tidak boleh kosong)
    if (oldPassword === "") {
        alert("Password lama harus diisi.");
        return false;
    }

    // Validasi password baru (tidak boleh kosong)
    if (newPassword === "") {
        alert("Password baru harus diisi.");
        return false;
    }

    // Validasi konfirmasi password (tidak boleh kosong)
    if (confirmPassword === "") {
        alert("Konfirmasi password harus diisi.");
        return false;
    }

    // Validasi apakah password baru sama dengan password lama
    if (oldPassword === newPassword) {
        alert("Password baru tidak boleh sama dengan password lama.");
        return false;
    }

    // Validasi apakah konfirmasi password cocok dengan password baru
    if (newPassword !== confirmPassword) {
        alert("Konfirmasi password baru tidak sesuai dengan password baru.");
        return false;
    }

    // Semua validasi lulus, formulir bisa dikirimkan
    return true;
}
