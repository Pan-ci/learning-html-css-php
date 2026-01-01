// Fungsi untuk validasi form
function validateForm() {
    var idKRY = document.forms["tambahKaryawan"]["id_KRY"].value;
    var namaKRY = document.forms["tambahKaryawan"]["nama_KRY"].value;
    var alamatKRY = document.forms["tambahKaryawan"]["alamat_KRY"].value;
    var telpKRY = document.forms["tambahKaryawan"]["telp_KRY"].value;
    var emailKRY = document.forms["tambahKaryawan"]["email_KRY"].value;
    var idJBT = document.forms["tambahKaryawan"]["id_JBT"].value;
    var tglMasukKRY = document.forms["tambahKaryawan"]["tglMasuk_KRY"].value;
    var statusKRY = document.forms["tambahKaryawan"]["status_KRY"].value;

    // Validasi ID (ID harus dimulai dengan "KRY" dan diikuti oleh 2 digit angka)
    var idPattern = /^KRY\d{2}$/;
    if (!idKRY.match(idPattern)) {
        alert("ID Karyawan harus dimulai dengan 'KRY' dan diikuti dengan dua digit angka.");
        return false;
    }

    // Validasi Nama (Tidak boleh kosong)
    if (namaKRY == "") {
        alert("Nama Karyawan tidak boleh kosong.");
        return false;
    }

    // Validasi Alamat (Tidak boleh kosong)
    if (alamatKRY == "") {
        alert("Alamat Karyawan tidak boleh kosong.");
        return false;
    }

    // Validasi Telepon (Harus berupa angka dan tidak boleh kosong)
if (telpKRY == "") {
    alert("Telepon Karyawan tidak boleh kosong.");
    return false;
} else if (isNaN(telpKRY)) {
    alert("Telepon Karyawan harus berupa angka.");
    return false;
}


    // Validasi Email (Format harus benar)
    var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (!emailKRY.match(emailPattern)) {
        alert("Email Karyawan tidak valid.");
        return false;
    }

    // Validasi Jabatan (Tidak boleh kosong)
    if (idJBT == "") {
        alert("Jabatan Karyawan tidak boleh kosong.");
        return false;
    }

    // Validasi Tanggal Masuk (Tidak boleh kosong)
    if (tglMasukKRY == "") {
        alert("Tanggal Masuk Karyawan tidak boleh kosong.");
        return false;
    }

    // Validasi Status (Tidak boleh kosong)
    if (statusKRY == "") {
        alert("Status Karyawan tidak boleh kosong.");
        return false;
    }

    // Jika semua validasi lulus, kirim form
    return true;
}
