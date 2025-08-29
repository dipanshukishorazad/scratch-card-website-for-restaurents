<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "u995482075_scan";
$pass = "Radheylal@321";
$db   = "u995482075_scan";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["status"=>"error","message"=>"DB connection failed"]));
}

$device_id = $_POST['device_id'] ?? '';
if (!$device_id) {
    die(json_encode(["status"=>"error","message"=>"No device id"]));
}

// ✅ check if there’s an ACTIVE (not claimed) offer
$sql = "SELECT o.id, o.title 
        FROM claims c 
        JOIN offers o ON c.offer_id = o.id 
        WHERE c.device_id=? AND c.is_claimed=0 
        ORDER BY c.id DESC 
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $device_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    // return existing unclaimed offer
    $row = $result->fetch_assoc();
    echo json_encode(["status"=>"success","offer"=>$row['title']]);
} else {
    // ✅ get the last claimed offer ID for this device
    $lastClaimRes = $conn->prepare("SELECT offer_id FROM claims WHERE device_id=? AND is_claimed=1 ORDER BY id DESC LIMIT 1");
    $lastClaimRes->bind_param("s", $device_id);
    $lastClaimRes->execute();
    $lastClaimRow = $lastClaimRes->get_result()->fetch_assoc();
    $lastOfferId = $lastClaimRow['offer_id'] ?? 0;

    // ✅ pick a random offer EXCLUDING the last one claimed
    $offerRes = $conn->query("SELECT id, title FROM offers WHERE id != $lastOfferId ORDER BY RAND() LIMIT 1");
    if ($offerRes && $offerRes->num_rows > 0) {
        $offer = $offerRes->fetch_assoc();

        // insert new claim record
        $insert = $conn->prepare("INSERT INTO claims (device_id, offer_id, is_claimed) VALUES (?, ?, 0)");
        $insert->bind_param("si", $device_id, $offer['id']);
        $insert->execute();

        echo json_encode(["status"=>"success","offer"=>$offer['title']]);
    } else {
        echo json_encode(["status"=>"error","message"=>"No new offers found"]);
    }
}

$conn->close();
?>
