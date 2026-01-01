document.addEventListener("DOMContentLoaded", function() {
// DOMContentLoaded, dimuat setelah konten
    const form = document.getElementById('EstimasiIPK');
    const buttonTambah = document.getElementById('tambahBaris');
    const tabelEstimasi = document.getElementById('tabel-estimasi-IPK');
    const peringatan = document.getElementById('peringatan');

    peringatan.textContent = ''; // Menghapus pesan sebelumnya, konten teks pada elemen

    buttonTambah.addEventListener('click', function() {
        const jumlahBaris = tabelEstimasi.rows.length;
        const barisBaru = document.createElement('tr');
        barisBaru.classList.add('baris-input'); // class=""

        // manipulasi konten HTML
        barisBaru.innerHTML = `
            <td class="angka">${jumlahBaris}. </td>
            <td><input type="text" name="mata_kuliah[]" class="input-teks"></td> <!--array-->
            <td><input type="text" name="SKS[]" class="inputSKSNilai input-teks"></td>
            <td><input type="text" name="nilai_angka[]" class="inputSKSNilai input-teks"></td>
            <td>
                <button type="button" class="button" style="background-color: darkkhaki; border: 2px ridge chartreuse; color: darkgoldenrod; font-weight: 550;" onClick="hapusBaris(this)">
                Hapus</button>
            </td>
        `; // this, button hapus

        tabelEstimasi.appendChild(barisBaru); // menambahkan elemen ke tabel
    });

    // objek window, button hapus baris
    window.hapusBaris = function(button) {
        const baris = button.parentNode.parentNode; // parentNode elemen induk button td, tambah satu parentNode naik jadi tr
        tabelEstimasi.deleteRow(baris.rowIndex); // mendapatkan index baris
    }

    form.addEventListener("submit", function (event) {
        let validInput = false; // variabel lokal bisa diubah (var), nama variabel, const kebalikannya (val)
        const baris = tabelEstimasi.querySelectorAll("tr.inputBaris");
        // memilih semua elemen tr yang memiliki kelas inputBaris
        // querySelectorAll, mengumpulkan nilai menjadi NodeList, seperti Array
        // DOM, Document Object Model
        baris.forEach(function (row) { // forEach, setiap baris
            const inputs = row.querySelectorAll("input");

            if (inputs[0].value.trim() !== "" && inputs[1].value.trim() !== "" && inputs[2].value.trim() !== "") {
                validInput = true; // input[0], index input. value isinya. trim() potong spasi depan belakang
            }
        });

        if (!validInput) {
            event.preventDefault(); // mencegah pengiriman form
            peringatan.textContent = "Tolong isi setidaknya satu baris";
        } else {
            setTimeout(function() {
                peringatan.textContent = "";
            }, 5000); // 5 detik
        }
    });
});