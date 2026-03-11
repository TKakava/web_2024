<?php
session_start();
header('Content-Type: application/json');

include 'db.php'; 


if (!isset($_POST['announcement_id']) || !isset($_POST['item_name']) || !isset($_POST['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Λείπουν απαιτούμενα πεδία.']);
    exit;
}

$announcementId = $_POST['announcement_id'];
$itemName = $_POST['item_name'];
$quantity = $_POST['quantity'];
$latitude = floatval($_SESSION['latitude']);
$longitude = floatval($_SESSION['longitude']); 
$citizenName = $_SESSION['citizen_name']; 
$citizenPhone = $_SESSION['citizen_phone']; 


$sql = "INSERT INTO offers (citizen_id, citizen_name, citizen_phone, item_name, quantity, announcement_id, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isssiddd", $_SESSION['citizen_id'], $citizenName, $citizenPhone, $itemName, $quantity, $announcementId, $latitude, $longitude);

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
