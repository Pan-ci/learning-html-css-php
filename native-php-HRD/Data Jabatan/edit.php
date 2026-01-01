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
    $query = "SELECT j.id_jabatan, j.jabatan, j.id_dept, j.id_GJ, d.nama_dept, g.gaji, g.tunjangan
              FROM jabatan j
              JOIN departemen d ON j.id_dept = d.id_dept
              JOIN gaji g ON j.id_GJ = g.id_gaji
              WHERE j.id_jabatan = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $id_jabatan);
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

// Ambil data departemen dan gaji untuk pilihan dropdown
$deptQuery = "SELECT * FROM departemen";
$deptResult = mysqli_query($conn, $deptQuery);

$gajiQuery = "SELECT * FROM gaji";
$gajiResult = mysqli_query($conn, $gajiQuery);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jabatan</title>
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
            <div class="boxx">
                <h2>Edit Jabatan</h2>
                <form method="post" action="proses_edit.php" name="editKaryawan" onsubmit="return validateForm()">
                    <table width="400" style="text-align: center;" cellpadding="2" cellspacing="2">
                        <tr>
                            <td width="130"></td>
                            <td><input type="hidden" name="id_jabatan" value="<?php echo $data['id_jabatan']; ?>"/></td>
                        </tr>
                        <tr>
                            <td><label for="jabatan">Nama Jabatan</label></td>
                            <td><input type="text" name="jabatan" class="form-control" value="<?php echo $data['jabatan']; ?>" readonly></td>
                        </tr>
                        <tr>
                            <td><label for="id_dept">Departemen</label></td>
                            <td>
                                <select name="id_dept">
                                    <?php while ($dept = mysqli_fetch_assoc($deptResult)) {
                                        $selected = ($data['id_dept'] == $dept['id_dept']) ? 'selected' : '';
                                        echo "<option value='{$dept['id_dept']}' $selected>{$dept['nama_dept']}</option>";
                                    } ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="id_gaji">Gaji</label></td>
                            <td>
                                <select name="id_gaji" id="id_gaji" onchange="updateTunjangan()">
                                    <?php while ($gaji = mysqli_fetch_assoc($gajiResult)) {
                                        $selected = ($data['id_gaji'] == $gaji['id_gaji']) ? 'selected' : '';
                                        echo "<option value='{$gaji['id_gaji']}' $selected>{$gaji['gaji']}</option>";
                                    } ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="tunjangan">Tunjangan</label></td>
                            <td>
                                <input type="text" name="tunjangan" id="tunjangan" value="<?php echo $data['tunjangan']; ?>" readonly>
                            </td>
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
    </script>
</body>
</html>
