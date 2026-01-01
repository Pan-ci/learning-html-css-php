<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "perpustakaan";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Cek apakah form login sudah di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Query untuk mencari user berdasarkan username
    $sql = "SELECT * FROM admin WHERE admin = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika user ditemukan, cek password
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verifikasi password menggunakan password_hash dan password_verify
        if (password_verify($pass, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            echo "Login sukses! Welcome " . $row['username'];
            // Redirect ke halaman dashboard atau halaman utama
            header("Location: ../Database/index.php");
            exit();
        } else {
            echo "Password salah!";
        }
    } else {
        echo "Username tidak ditemukan!";
    }
}
$conn->close();
?>
