<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa Terdaftar</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f4f8;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin:0;
        }
        .container {
            width: 85%;
            max-width: 900px;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 15);
            margin-top: 20px;
        }
        h2 {
            text-align: center;
            color: #4a90e2;
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 8px;
        }
        th, td {
            padding: 15px;
            text-align: left;
        }
        th {
            background-color: #00796b;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f0f4f8;
        }
        tr:hover {
            background-color: #b2dfdb;
        }
        /* Responsif untuk layar kecil */
        @media (max-width: 768px) {
            .container {
                width: 95%;
                padding: 15px;
            }
            table, th, td {
                border: 1px solid #dedede;
            }
        /* Desain untuk tombol kembali */
.back-button {
    display: block;
    text-align: center;
    margin-top: 20px;
}

.back-button a {
    background-color: #4a90e2; /* Biru cerah untuk tombol */
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: background-color 0.3s;
}

.back-button a:hover {
    background-color: #357abd;
}

        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Daftar Mahasiswa Terdaftar</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Email</th>
                <th>Program Studi</th>
            </tr>
            <?php
                // Membuka file data.txt dan membaca isinya
                if (file_exists("../apalah/data.txt")) {
                    $file = fopen("../apalah/data.txt", "r");
                    $no = 1;
                    // Membaca setiap baris dalam file dan menampilkannya dalam tabel
                    while (($line = fgets($file)) !== false) {
                        $data = explode(", ", trim($line)); // Memisahkan data berdasarkan koma
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($data[0]) . "</td>";
                        echo "<td>" . htmlspecialchars($data[1]) . "</td>";
                        echo "<td>" . htmlspecialchars($data[2]) . "</td>";
                        echo "<td>" . htmlspecialchars($data[3]) . "</td>";
                        echo "</tr>";
                    }
                    fclose($file);
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Tidak ada data yang tersimpan.</td></tr>";
                }
            ?>
        </table>
    </div>
</body>
</html>
