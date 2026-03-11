<?php
session_start();

require 'db.php';

$vehicles = [];
$requests = [];
$offers = [];

$result = $conn->query("
    SELECT v.*, vi.item_name, vi.quantity 
    FROM vehicles v
    LEFT JOIN vehicle_items vi ON v.id = vi.vehicle_id
");
$vehicle_data = [];
while ($row = $result->fetch_assoc()) {
    $vehicle_id = $row['id'];
    if (!isset($vehicle_data[$vehicle_id])) {
        $vehicle_data[$vehicle_id] = [
            'id' => $row['id'],
            'username' => $row['username'],
            'status' => $row['status'],
            'load_capacity' => $row['load_capacity'],
            'latitude' => $row['latitude'],
            'longitude' => $row['longitude'],
            'active_tasks' => $row['active_tasks'],
            'items' => []
        ];
    }
    if ($row['item_name']) {
        $vehicle_data[$vehicle_id]['items'][] = [
            'item_name' => $row['item_name'],
            'quantity' => $row['quantity']
        ];
    }
}
$vehicles = array_values($vehicle_data);


$result = $conn->query("
    SELECT r.id, r.item_name, r.quantity, r.latitude, r.longitude, r.status, r.vehicle_id, r.created_at, r.assigned_at, c.fullname AS citizen_name, c.phone AS citizen_phone, v.username AS vehicle_username
    FROM requests r
    LEFT JOIN citizens c ON r.citizen_id = c.id
    LEFT JOIN vehicles v ON r.vehicle_id = v.id
");
while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}


$result = $conn->query("
    SELECT o.id, o.item_name, o.quantity, o.latitude, o.longitude, o.status, o.vehicle_id, o.created_at, o.assigned_at, c.fullname AS citizen_name, c.phone AS citizen_phone, v.username AS vehicle_username
    FROM offers o
    LEFT JOIN citizens c ON o.citizen_id = c.id
    LEFT JOIN vehicles v ON o.vehicle_id = v.id
");
while ($row = $result->fetch_assoc()) {
    $offers[] = $row;
}

echo json_encode([
    'vehicles' => $vehicles,
    'requests' => $requests,
    'offers' => $offers
]);
?>