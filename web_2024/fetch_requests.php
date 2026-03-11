<?php
session_start();

require 'db.php'; 

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT item_name, quantity, status FROM requests WHERE citizen_id = ?";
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
