<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "u995482075_scan";  // your DB user
$pass = "Radheylal@321";    // your DB pass
$db   = "u995482075_scan";  // your DB name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["status"=>"error","message"=>"DB connection failed"]));
}

$device_id = $_POST['device_id'] ?? '';
$name      = $_POST['name'] ?? '';
$phone     = $_POST['phone'] ?? '';

if (!$device_id || !$name || !$phone) {
    die(json_encode(["status"=>"error","message"=>"Missing fields"]));
}

// check if already claimed
$sql = "SELECT id FROM claims WHERE device_id=? AND is_claimed=1 LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $device_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // already claimed before
    echo json_encode(["status"=>"error","message"=>"Offer already claimed"]);
} else {
    // update claim with customer details
    $update = $conn->prepare("UPDATE claims SET customer_name=?, phone=?, is_claimed=1 WHERE device_id=? AND is_claimed=0 LIMIT 1");
    $update->bind_param("sss", $name, $phone, $device_id);
    
    if ($update->execute() && $update->affected_rows > 0) {
        echo json_encode([
            "status"=>"success",
            "message"=>"Offer claimed successfully! Next time you scratch, you'll get a new offer."
        ]);
    } else {
        echo json_encode([
            "status"=>"error",
            "message"=>"No active offer to claim or DB update failed"
        ]);
    }
}

$conn->close();
?>
