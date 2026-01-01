<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hrd_3_genap";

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
    $sql = "SELECT * FROM admin WHERE nama_admin = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika user ditemukan, cek password
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Setelah login berhasil, lakukan validasi password
        if (password_verify($pass, $row['pass_admin'])) {
            $_SESSION['username'] = $row['nama_admin'];
            $_SESSION['id_admin'] = $row['id_admin'];  // Menyimpan id_admin di session
            $_SESSION['role'] = $row['role'];  // Menyimpan role admin di session

            // Validasi untuk mengarahkan berdasarkan role
            if ($row['role'] == 'admin') {
                // Jika role adalah admin, arahkan ke admin dashboard
                header("Location: index.php");
            } elseif ($row['role'] == 'manager') {
                // Jika role adalah manager, arahkan ke manager dashboard
                header("Location: index - Copy.php");
            }
            exit(); // Pastikan script tidak melanjutkan eksekusi setelah redirect
        } else {
            echo "Password salah!";
        }
    } else {
        echo "Username tidak ditemukan!";
    }
}

$conn->close();
?>
