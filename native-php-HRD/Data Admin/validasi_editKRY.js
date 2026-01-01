// Fungsi untuk validasi form sebelum mengirim data
function validateForm() {
    // Ambil nilai dari input field
    var oldPassword = document.getElementById("old_password").value;
    var newPassword = document.getElementById("new_password").value;
    var confirmPassword = document.getElementById("confirm_password").value;
    var newUsername = document.getElementById("nama_admin").value;

    // Cek jika semua field diisi
    if (oldPassword == "" || newPassword == "" || confirmPassword == "" || newUsername == "") {
        alert("Semua field harus diisi.");
        return false;  // Mencegah form dikirim
    }

    // Cek apakah password baru dan konfirmasi password cocok
    if (newPassword !== confirmPassword) {
        alert("Konfirmasi password baru tidak sesuai.");
        return false;  // Mencegah form dikirim
    }

    // Cek apakah password baru tidak sama dengan password lama
    if (oldPassword === newPassword) {
        alert("Password baru tidak boleh sama dengan password lama.");
        return false;  // Mencegah form dikirim
    }

    // Jika semua validasi berhasil, biarkan form dikirim
    return true;
}
