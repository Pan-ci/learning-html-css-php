// Validasi form saat submit
function validateForm() {
    var jabatan = document.forms["tambahJabatan"]["jabatan"].value;
    if (jabatan == "") {
        alert("Nama jabatan tidak boleh kosong!");
        return false;
    }
    var id_jabatan = document.forms["tambahJabatan"]["id_jabatan"].value;
            var idPattern = /^JBT\d{2}$/;  // Pattern "JBT" diikuti 2 digit angka

            // Validasi ID Jabatan
            if (!idPattern.test(id_jabatan)) {
                alert("ID Jabatan harus diawali dengan 'JBT' dan diikuti 2 digit angka.");
                return false;
            }
            return true;
}
