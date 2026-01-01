function validateForm() {
    // ID Karyawan
    var idKRY = document.forms["editKaryawan"]["id_KRY"].value;
    if (idKRY == "") {
        alert("ID Karyawan tidak boleh kosong");
        return false;
    }
    if (!/^KRY\d{2}$/.test(idKRY)) {
        alert("ID Karyawan harus diawali dengan 'KRY' diikuti dua digit angka.");
        return false;
    }

    // Nama Karyawan
    var namaKRY = document.forms["editKaryawan"]["nama_KRY"].value;
    if (namaKRY == "") {
        alert("Nama Karyawan tidak boleh kosong");
        return false;
    }

    // Alamat Karyawan
    var alamatKRY = document.forms["editKaryawan"]["alamat_KRY"].value;
    if (alamatKRY == "") {
        alert("Alamat Karyawan tidak boleh kosong");
        return false;
    }

    // Telepon Karyawan
    var telpKRY = document.forms["editKaryawan"]["telp_KRY"].value;
    if (telpKRY == "") {
        alert("Telepon Karyawan tidak boleh kosong.");
        return false;
    } else if (isNaN(telpKRY)) {
        alert("Telepon Karyawan harus berupa angka.");
        return false;
    }

    // Email Karyawan
    var emailKRY = document.forms["editKaryawan"]["email_KRY"].value;
    var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (emailKRY == "") {
        alert("Email Karyawan tidak boleh kosong");
        return false;
    }
    if (!emailPattern.test(emailKRY)) {
        alert("Format email tidak valid");
        return false;
    }

    // Jabatan Karyawan
    var jabatanKRY = document.forms["editKaryawan"]["id_JBT"].value;
    if (jabatanKRY == "") {
        alert("Jabatan Karyawan tidak boleh kosong");
        return false;
    }

    // Tanggal Masuk Karyawan
    var tglMasukKRY = document.forms["editKaryawan"]["tglMasuk_KRY"].value;
    if (tglMasukKRY == "") {
        alert("Tanggal Masuk Karyawan tidak boleh kosong");
        return false;
    }

    // Status Karyawan
    var statusKRY = document.forms["editKaryawan"]["status_KRY"].value;
    if (statusKRY == "") {
        alert("Status Karyawan tidak boleh kosong");
        return false;
    }

    // Jika semua validasi lulus, form dapat dikirim
    return true;
}
