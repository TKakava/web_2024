<?php
session_start();
header('Content-Type: application/json');

include 'db.php';
$offerId = $_POST['offer_id'];


$sql = "DELETE FROM offers WHERE id = ? AND citizen_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $offerId, $_SESSION['citizen_id']);

$response = array();
if ($stmt->execute()) {
    $response['success'] = true;
} else {
    $response['success'] = false;
}

echo json_encode($response);

$stmt->close();
$conn->close();
?>
