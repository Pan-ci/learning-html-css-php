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
    
    //=== operator yang hanya menerima nilai sama dan tipe sama (kasus lain, konversi tipe)
    
    // Cek duplikat
    /*objek set, objek yang hanya menyimpan nilai unik, 
    2 nilai sama persis akan dihitung 1
    cek jumlah elemen unik, 
    jika jumlah elemen unik set lebih kecil dari elemen unik mataKuliah
    pastinya ada yang sama persis di mataKuliah*/

    const mata_kuliah_unik = new Set();
/* let index = 0, variabel untuk iterasi (pengulangan) loop untuk setiap elemen array
index < mataKuliah, kondisi yang diperiksa, 
selama nilai index belum menyamai atau lebih dari array yang dicek
loop atau iterasi tetap berjalan
index++, setiap setelah loop, nilai index ditambah 1
array mataKuliah mengakses elemen array index ke-[index], misalnya 1 dalam array mataKuliah
misalnya mataKuliah[0], nilai indeks 0, atau elemen pertama dalam array mataKuliah
*/
for (let index = 0; index < mataKuliah.length; index++) {
    const mata_kuliah = mataKuliah[index].trim();

    // Validasi: cek jika kosong
    if (mata_kuliah === '') {
        message.textContent = `Nama mata kuliah ke ${index + 1} tidak boleh kosong!`;
        hasError = true;
        break; // Hentikan setelah kesalahan pertama
    }
    
    // Validasi: cek panjang karakter
    else if (mata_kuliah.length < 3) {
        message.textContent = `Nama mata kuliah ke ${index + 1} harus terdiri dari minimal 3 karakter!`;
        hasError = true;
        break;
    }
    
    // Cek duplikat
    else if (mata_kuliah_unik.has(mata_kuliah.toLowerCase())) {
        message.textContent = 'Nama mata kuliah tidak boleh sama!';
        hasError = true;
        break;
    } else {
        // Tambahkan mata kuliah ke Set untuk validasi duplikat
        // Agar tidak ada duplikat lagi kedepannya
        // lower case, matematika dan Matematika adalah sama, atau tidak sensitif kasus  
        mata_kuliah_unik.add(mata_kuliah.toLowerCase());
    }
}


// Validasi untuk SKS
for (let index = 0; index < SKSs.length; index++) {
    const SKS = SKSs[index].trim();
    
    if (SKS === '') {
        message.textContent = `SKS ke ${index + 1} tidak boleh kosong!`;
        hasError = true;
        break; // Hentikan setelah kesalahan pertama
    } else if (SKS == 0) {
        message.textContent = `SKS ke ${index + 1} tidak boleh nol!`;
        hasError = true;
        break; // Hentikan setelah kesalahan pertama
    }else if (SKS < 0) {
        message.textContent = `SKS ke ${index + 1} tidak boleh negatif!`;
        hasError = true;
        break; // Hentikan setelah kesalahan pertama
    } else if (SKS > 4) {
        message.textContent = `SKS ke ${index + 1} tidak boleh lebih dari 4!`;
        hasError = true;
        break; // Hentikan setelah kesalahan pertama
        // isNaN, boolean, is Not a Number, true = bukan angka, false = adalah angka
    } else if (isNaN(SKS)) {
        message.textContent = `SKS ke ${index + 1} harus berupa angka!`;
        hasError = true;
        break; // Hentikan setelah kesalahan pertama
    }
}

// Validasi untuk nilaiAngka
for (let index = 0; index < nilaiAngka.length; index++) {
    const nilai_angka = nilaiAngka[index].trim();
    
    if (nilai_angka === '') {
        message.textContent = `Nilai angka ke ${index + 1} tidak boleh kosong!`;
        hasError = true;
        break; // Hentikan setelah kesalahan pertama
    } else if (nilai_angka == 0) {
        message.textContent = `Nilai angka ke ${index + 1} tidak boleh nol!`;
        hasError = true;
        break; // Hentikan setelah kesalahan pertama
    } else if (nilai_angka < 0) {
        message.textContent = `Nilai angka ke ${index + 1} tidak boleh negatif!`;
        hasError = true;
        break; // Hentikan setelah kesalahan pertama
    } else if (nilai_angka > 100) {
        message.textContent = `Nilai angka ke ${index + 1} tidak boleh lebih dari 100!`;
        hasError = true;
        break; // Hentikan setelah kesalahan pertama
    } else if (isNaN(nilai_angka)) {
        message.textContent = `Nilai angka ke ${index + 1} harus berupa angka!`;
        hasError = true;
        break; // Hentikan setelah kesalahan pertama
    }
}
/* hasError saja berarti bernilai true, 
jika false seperti hasError == false*/
    if (hasError) {
        event.preventDefault(); // Mencegah pengiriman form jika ada kesalahan
    }
});
