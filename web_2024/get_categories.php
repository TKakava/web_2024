<?php
include 'db.php'; 
header('Content-Type: application/json'); 
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare('SELECT id, name FROM categories');
    $stmt->execute();
    $result = $stmt->get_result();
    $categories = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode($categories);
}
?>
