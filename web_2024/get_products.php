<?php
session_start();

require 'db.php'; // Σύνδεση με τη βάση δεδομένων

header('Content-Type: application/json'); 

$result = $conn->query("SELECT p.name AS product_name, p.quantity, c.name AS category_name 
                        FROM products p JOIN categories c ON p.category_id = c.id");

$products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
} else {
    $products = []; 
}

echo json_encode($products); 
?>
