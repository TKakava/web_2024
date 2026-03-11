<?php
session_start();
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $productId = intval($data['productId']);
    $quantity = intval($data['quantity']);
    $vehicleId = $_SESSION['vehicle_id'];


    $stmt = $conn->prepare('SELECT quantity FROM products WHERE id = ?');
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product && $product['quantity'] >= $quantity) {
  
        $stmt = $conn->prepare('UPDATE products SET quantity = quantity - ? WHERE id = ?');
        $stmt->bind_param('ii', $quantity, $productId);
        $stmt->execute();

  
        $stmt = $conn->prepare('INSERT INTO vehicle_items (vehicle_id, item_name, quantity) VALUES (?, (SELECT name FROM products WHERE id = ?), ?) ON DUPLICATE KEY UPDATE quantity = quantity + ?');
        $stmt->bind_param('iiii', $vehicleId, $productId, $quantity, $quantity);
        $stmt->execute();

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Μη επαρκής ποσότητα προϊόντος.']);
    }
}
?>
