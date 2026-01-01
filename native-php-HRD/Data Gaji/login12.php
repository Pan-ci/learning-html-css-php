<?php
session_start(); // Panggil session_start() sebelum HTML atau output apapun.
?>
<!DOCTYPE html> <!-- deklarasi HTML5 -->
<html lang="id"> <!-- bahasa konten -->
<head>
    <meta charset="UTF-8"> <!-- kode karakter -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- lebar perangkat, skala tanpa zoom -->
    <title>Login</title>
    <link rel="stylesheet" href="templet.css"> <!-- lembar styling -->
</head>
<body>
    <header>
        <img src="rumput.jpg" alt="sentuh rumput dulu" class="header-image"> <!-- alternative text -->
        <div class="overlay"></div> <!-- elemen kontainer -->
        <h1>HR Management</h1>
    </header>
    <hr>

    <div class="containerBG">
        <div class="containerEstimasi">
            <div class="boxx"><br>
                <h2>Login</h2>

                <!-- Menampilkan pesan error jika ada -->
                <?php
                // Cek apakah ada pesan kesalahan di session
                if (isset($_SESSION['login_error'])) {
                    echo "<div class='alert error'>{$_SESSION['login_error']}</div>";
                    // Hapus pesan setelah ditampilkan sekali
                    unset($_SESSION['login_error']);
                }
                ?>

                <!-- Form login -->
                <form action="login1.php" method="POST">
                    <label for="username">Username:</label><br>
                    <input type="text" id="username" name="username" required><br><br>

                    <label for="password">Password:</label><br>
                    <input type="password" id="password" name="password" required><br><br>

                    <input type="submit" value="Login">
                </form>
            </div>
        </div>
    </div>
</body>
</html>
