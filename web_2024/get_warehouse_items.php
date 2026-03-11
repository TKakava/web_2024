<?php
session_start();
header('Content-Type: application/json');

include 'db.php';

$sql = "SELECT id, item_name, quantity FROM warehouse_items WHERE location = 'warehouse'";
$result = $conn->query($sql);

$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

echo json_encode(['items' => $items]);

$conn->close();
?>
