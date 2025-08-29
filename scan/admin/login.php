<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$host = "localhost";
$user = "u995482075_scan";  
$pass = "Radheylal@321";    
$db   = "u995482075_scan";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // ✅ check against your admins table
    $sql = "SELECT * FROM admins WHERE username=? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        // Agar password plain text me stored hai
        if ($password === $row['password']) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $row['username'];

            header("Location: dashboard.php");
            exit;
        } else {
            echo "❌ Invalid password";
        }
    } else {
        echo "❌ User not found";
    }
}
$conn->close();
?>
