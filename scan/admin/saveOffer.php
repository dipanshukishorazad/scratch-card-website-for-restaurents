<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = "localhost";
$user = "u995482075_scan";   // your DB user
$pass = "Radheylal@321";     // your DB password
$db   = "u995482075_scan";   // your DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get form data
$title = $_POST['title'];
$description = $_POST['description'];

// Insert into offers table
$sql = "INSERT INTO offers (title, description, is_active) VALUES (?, ?, 1)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $title, $description);

if ($stmt->execute()) {
    echo "<h3>✅ Offer saved successfully!</h3>";
    echo "<p><a href='addOffer.html'>Add another offer</a></p>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
