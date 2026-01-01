<?php
session_start();
include_once("koneksi.php");

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login12.php");
    exit();
}

// Ambil data jabatan berdasarkan ID yang diberikan
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_jabatan = $_GET['id'];
    $query = "SELECT kry.nama_KRY, c.* 
                FROM kontrak c
                JOIN kry kry ON c.id_KRY_kontrak = kry.id_KRY
              WHERE c.id_kontrak = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_jabatan);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_array($result);
    } else {
        echo "Data tidak ditemukan.";
        exit();
    }
} else {
    echo "ID tidak ditemukan.";
    exit();
}

$deptQuery = "SELECT * FROM kry";
$deptResult = mysqli_query($conn, $deptQuery);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kontrak</title>
    <link rel="stylesheet" href="templet.css">
    <script src="validasi_editKRY.js" defer></script>
</head>
<body>
    <header>
        <img src="rumput.jpg" alt="Sentuh rumput dulu" class="header-image">
        <div class="overlay"></div>
        <h1>HR Management</h1>
    </header>
    <hr>
    <div class="containerBG">
        <div class="containerEstimasi">
            <div class="boxx"><br><br>
                <h2>Edit Kontrak</h2>
                <form method="post" action="proses_edit.php" name="editKaryawan" onsubmit="return validateForm()">
                    <table width="400" style="text-align: center;" cellpadding="2" cellspacing="2">
                        <tr>
                            <td width="130"><label for="id_kontrak">ID Kontrak</label></td>
                            <td><input name="id_kontrak" value="<?php echo $data['id_kontrak']; ?>" readonly/></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="id_KRY">ID Karyawan</label></td>
                            <td><input name="id_KRY" value="<?php echo $data['id_KRY_kontrak']; ?>" readonly/></td>
                        </tr>
                        <tr>
                            <td width="130"><label for="nama_KRY">Nama Karyawan</label></td>
                            <td><input name="nama_KRY" value="<?php echo $data['nama_KRY']; ?>" readonly/></td>
                        </tr>
                        <tr>
                            <td><label for="awal_kontrak">Awal Kontrak:</label></td>
                            <td><input type="date" id="awal_kontrak" name="awal_kontrak" value="<?php echo $data['awal_kontrak'] ?>" required></td>
                        </tr>
                        <tr>
                            <td><label for="akhir_kontrak">Akhir Kontrak:</label></td>
                            <td><input type="date" id="akhir_kontrak" name="akhir_kontrak" value="<?php echo $data['akhir_kontrak'] ?>" required></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: center;">
                                <input type="submit" value="Kirim" class="button kirim">
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </div>
<!--
    <script>
        function updateTunjangan() {
            var gajiId = document.getElementById('id_gaji').value;
            var tunjanganField = document.getElementById('tunjangan');

            // Mengambil tunjangan berdasarkan id_gaji
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'get_tunjangan.php?id_gaji=' + gajiId, true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    tunjanganField.value = response.tunjangan;
                }
            };
            xhr.send();
        }
    </script>-->
</body>
</html>
