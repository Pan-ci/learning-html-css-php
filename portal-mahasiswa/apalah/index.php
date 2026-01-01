<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Mahasiswa</title>
    <style>
        /* CSS untuk styling form */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            width: 400px;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #2a9d8f;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn {
            width: 100%;
            padding: 10px;
            background-color: #2a9d8f;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #21867a;
        }
        .error {
            color: red;
            font-size: 0.9em;
            margin-top: -10px;
            margin-bottom: 10px;
        }
        .success {
            color: green;
            text-align: center;
        }
    </style>
    <script>
        function validateForm() {
            let isValid = true;
            let name = document.forms["studentForm"]["name"].value;
            let nim = document.forms["studentForm"]["nim"].value;
            let email = document.forms["studentForm"]["email"].value;
            let program = document.forms["studentForm"]["program"].value;
            
            // Clear any previous error messages
            document.getElementById("nameError").innerHTML = "";
            document.getElementById("nimError").innerHTML = "";
            document.getElementById("emailError").innerHTML = "";

            if (name === "") {
                document.getElementById("nameError").innerHTML = "Nama tidak boleh kosong.";
                isValid = false;
            }
            if (nim === "") {
                document.getElementById("nimError").innerHTML = "NIM tidak boleh kosong.";
                isValid = false;
            }
            if (email === "" || !email.includes("@")) {
                document.getElementById("emailError").innerHTML = "Email tidak valid.";
                isValid = false;
            }
            return isValid;
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Formulir Pendaftaran Mahasiswa</h2>
        <form name="studentForm" action="" method="POST" onsubmit="return validateForm()">
            <div class="form-group">
                <label for="name">Nama:</label>
                <input type="text" id="name" name="name">
                <div id="nameError" class="error"></div>
            </div>
            <div class="form-group">
                <label for="nim">NIM:</label>
                <input type="text" id="nim" name="nim">
                <div id="nimError" class="error"></div>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email">
                <div id="emailError" class="error"></div>
            </div>
            <div class="form-group">
                <label for="program">Program Studi:</label>
                <input type="text" id="program" name="program">
            </div>
            <button type="submit" class="btn">Daftar</button>
        </form>
        <hr>
        <h2>Daftar Mahasiswa Terdaftar</h2>
        <div>
            <?php
                // Memproses data form jika form dikirim
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $name = $_POST['name'];
                    $nim = $_POST['nim'];
                    $email = $_POST['email'];
                    $program = $_POST['program'];
                    
                    // Validasi sederhana di sisi server
                    if (!empty($name) && !empty($nim) && !empty($email)) {
                        // Menyimpan data ke file (data.txt)
                        $file = fopen("data.txt", "a");
                        fwrite($file, "$name, $nim, $email, $program\n");
                        fclose($file);

                        echo "<p class='success'>Data berhasil disimpan!</p>";
                    } else {
                        echo "<p class='error'>Lengkapi semua bidang!</p>";
                    }
                }

                // Menampilkan daftar mahasiswa terdaftar
                if (file_exists("data.txt")) {
                    echo "<ul>";
                    $file = fopen("data.txt", "r");
                    while (($line = fgets($file)) !== false) {
                        echo "<li>" . htmlspecialchars($line) . "</li>";
                    }
                    fclose($file);
                    echo "</ul>";
                }
            ?>
        </div>
    </div>
</body>
</html>
