<?php
session_start();
header('Content-Type: application/json');

include 'db.php'; 

$sql = "SELECT * FROM offers WHERE citizen_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['citizen_id']);
$stmt->execute();
$result = $stmt->get_result();

$offers = array();
while ($row = $result->fetch_assoc()) {
    $offers[] = $row;
}

echo json_encode($offers);

$stmt->close();
$conn->close();
?>
