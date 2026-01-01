/* mendapatkan elemen html berdasarkan id
event listener u/ elemen terpilih
parameter event = objek elemen yang disubmit
*/
document.getElementById('EstimasiIPK').addEventListener('submit', function(event) {
    // u/ mengumpulkan data (lebih dari satu) dari formulir
    // event.target = elemen yang memicu parameter event, yaitu form
    // buat instance (objek) formData, nama objeknya FormData
    const formData = new FormData(event.target);
    /*
    document, objek global, mewakili seluruh dokumen HTML
    */
    const message = document.getElementById('pesan');
    message.textContent = ''; // Menghapus pesan sebelumnya, konten teks pada elemen
    let hasError = false; // variabel lokal bisa diubah (var), nama variabel, const kebalikannya (val)

    const mataKuliah = []; // Array untuk menyimpan nilai username
    const SKSs = [];
    const nilaiAngka = [];
    // Mengumpulkan nilai username
    /* setiap indeks diberi key dan value
    key = name, semua dengan nama sama mata_kuliah1 & mata_kuliahw akan diambil
    push, nilai diambil
    value.trim nilai name dihapus spasi kosong di awal dan akhir string
    */
    for (let [key, value] of formData.entries()) {
        if (key.startsWith('mata_kuliah')) {
            mataKuliah.push(value.trim());
        } else if (key.startsWith('SKS')) {
            SKSs.push(value.trim());
        } else if (key.startsWith('nilai_angka')) {
            nilaiAngka.push(value.trim());
        }
    }

    // Validasi: Pastikan tidak ada username yang kosong dan tidak ada duplikat
    /* forEach, u/ menjalankan fungsi untuk tiap elemen array
    elemen mataKuliah disimpan dalam const
    dan diberi indeks
    => definisi
    */
    mataKuliah.forEach((mata_kuliah, index) => {
        //=== operator yang hanya menerima nilai sama dan tipe sama (kasus lain, konversi tipe)
        if (mata_kuliah === '') {
            message.textContent += `Nama mata kuliah ${index + 1} tidak boleh kosong!\n`;
            hasError = true;
        } else if (mata_kuliah.length < 3) {
            message.textContent += `Nama mata kuliah ${index + 1} harus terdiri dari minimal 3 karakter!\n`;
            hasError = true;
        }
    });

    // Cek duplikat
    /*objek set, objek yang hanya menyimpan nilai unik, 
    2 nilai sama persis akan dihitung 1
    cek jumlah elemen unik, 
    jika jumlah elemen unik set lebih kecil dari elemen unik mataKuliah
    pastinya ada yang sama persis di mataKuliah*/
    const mata_kuliah_unik = new Set(mataKuliah);
    if (mata_kuliah_unik.size < mataKuliah.length) {
        message.textContent += 'Nama mata kuliah tidak boleh sama!\n';
        hasError = true;
    }

    SKSs.forEach((SKS, index) => {
        if (SKS === '') {
            message.textContent += `SKS ke ${index + 1} tidak boleh kosong!\n`;
            hasError = true;
        } else if (SKS < 0) {
            message.textContent += `SKS ${index + 1} tidak boleh negatif!\n`;
            hasError = true;
        } else if (SKS > 4) {
            message.textContent += `SKS ${index + 1} tidak boleh lebih dari 4!\n`;
            hasError = true;
        } else if (isNaN(SKS)) {
            message.textContent += `SKS ${index + 1} harus berupa angka!\n`;
            hasError = true;
        }
    });

    nilaiAngka.forEach((nilai_angka, index) => {
        if (nilai_angka === '') {
            message.textContent += `Nilai angka ke ${index + 1} tidak boleh kosong!\n`;
            hasError = true;
        } else if (nilai_angka < 0) {
            message.textContent += `Nilai angka ke ${index + 1} tidak boleh negatif!\n`;
            hasError = true;
        } else if (nilai_angka > 100) {
            message.textContent += `Nilai angka ke ${index + 1} tidak boleh lebih dari 100!\n`;
            hasError = true;
        } else if (isNaN(nilai_angka)) {
            message.textContent += `Nilai angka ke ${index + 1} harus berupa angka!\n`;
            hasError = true;
        }
    });

    if (hasError) {
        event.preventDefault(); // Mencegah pengiriman form jika ada kesalahan
    }
});
