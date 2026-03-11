<?php
session_start();
include 'db.php';



if (!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit();
}


$data = [
    'username' => $_SESSION['username'],
    'rescuer_id' => $_SESSION['rescuer_id'],
    'vehicle_username' => $_SESSION['vehicle_username'],
    'vehicle_id' => $_SESSION['vehicle_id'],
    'latitude' => $_SESSION['latitude'],
    'longitude' => $_SESSION['longitude']
];

echo json_encode($data);
?>