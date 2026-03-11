<?php
session_start();
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicleId = $_SESSION['vehicle_id'];

    $stmt = $conn->prepare('SELECT item_name, quantity FROM vehicle_items WHERE vehicle_id = ?');
    $stmt->bind_param('i', $vehicleId);
    $stmt->execute();
    $result = $stmt->get_result();
    $items = $result->fetch_all(MYSQLI_ASSOC);

    foreach ($items as $item) {
        $stmt = $conn->prepare('UPDATE products SET quantity = quantity + ? WHERE name = ?');
        $stmt->bind_param('is', $item['quantity'], $item['item_name']);
        $stmt->execute();
    }

    $stmt = $conn->prepare('DELETE FROM vehicle_items WHERE vehicle_id = ?');
    $stmt->bind_param('i', $vehicleId);
    $stmt->execute();

    echo json_encode(['success' => true]);
}
?>
