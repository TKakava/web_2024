<?php
session_start();

include 'db.php';

$query = "SELECT * FROM announcements ORDER BY created_at DESC";
$result = $conn->query($query);

$announcements = [];
while ($row = $result->fetch_assoc()) {
    $announcements[] = $row;
}

header('Content-Type: application/json');
echo json_encode($announcements);
?>
