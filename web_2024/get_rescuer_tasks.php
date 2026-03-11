<?php
session_start();
require 'db.php';

if (!isset($_SESSION['vehicle_id'])) {
    echo json_encode(['error' => 'Δεν υπάρχει διαθέσιμο όχημα. Παρακαλώ συνδεθείτε ξανά.']);
    exit;
}


$vehicle_id = $_SESSION['vehicle_id'];


$query = "
    SELECT 
        t.id,
        t.type,
        t.status,
        t.assigned_at,
        COALESCE(r.item_name, o.item_name) AS item_name,
        COALESCE(r.quantity, o.quantity) AS quantity,
        COALESCE(r.created_at, o.created_at) AS created_at,
        COALESCE(r.citizen_name, o.citizen_name) AS citizen_name,
        COALESCE(r.citizen_phone, o.citizen_phone) AS citizen_phone,
        COALESCE(r.latitude, o.latitude) AS latitude,
        COALESCE(r.longitude, o.longitude) AS longitude
    FROM tasks t
    LEFT JOIN requests r ON t.request_id = r.id AND t.type = 'request'
    LEFT JOIN offers o ON t.offer_id = o.id AND t.type = 'offer'
    WHERE t.vehicle_id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $vehicle_id);
$stmt->execute();
$result = $stmt->get_result();

$tasks = [];
while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

echo json_encode($tasks);
?>
