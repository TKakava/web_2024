<?php
session_start();
header('Content-Type: application/json');

include 'db.php'; 


if (!isset($_POST['item_name']) || !isset($_POST['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Λείπουν απαιτούμενα πεδία.']);
    exit;
}


if (!isset($_SESSION['latitude']) || !isset($_SESSION['longitude']) || !isset($_SESSION['citizen_name']) || !isset($_SESSION['citizen_phone']) || !isset($_SESSION['citizen_id'])) {
    echo json_encode(['success' => false, 'message' => 'Λείπουν δεδομένα συνεδρίας.']);
    exit;
}


$itemName = trim($_POST['item_name']);
$quantity = intval($_POST['quantity']); 
$latitude = floatval($_SESSION['latitude']); 
$longitude = floatval($_SESSION['longitude']); 
$citizenName = trim($_SESSION['citizen_name']); 
$citizenPhone = trim($_SESSION['citizen_phone']); 
$citizenId = intval($_SESSION['citizen_id']); 


$sql = "INSERT INTO requests (citizen_id, citizen_name, citizen_phone, item_name, quantity, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isssidd", $citizenId, $citizenName, $citizenPhone, $itemName, $quantity, $latitude, $longitude);

$response = array();
if ($stmt->execute()) {
    $response['success'] = true;
} else {
    $response['success'] = false;
    $response['message'] = 'Σφάλμα κατά την εκτέλεση του SQL ερωτήματος: ' . $stmt->error;
}

echo json_encode($response);

$stmt->close();
$conn->close();
?>
