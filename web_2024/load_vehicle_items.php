<?php
session_start();
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $vehicleId = $_SESSION['vehicle_id'];

    $stmt = $conn->prepare('SELECT item_name AS name, quantity FROM vehicle_items WHERE vehicle_id = ?');
    $stmt->bind_param('i', $vehicleId);
    $stmt->execute();
    $result = $stmt->get_result();
    $items = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode($items);
}
?>
