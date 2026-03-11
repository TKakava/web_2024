<?php
session_start();

require 'db.php'; 

header('Content-Type: application/json'); 

$result = $conn->query("SELECT id, name FROM categories");

$categories = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
} else {
    $categories = [];
}

echo json_encode($categories); 
?>

