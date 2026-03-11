<?php
include 'db.php'; // Σύνδεση με τη βάση δεδομένων

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $categoryId = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

    if ($categoryId > 0) {
        
        $stmt = $conn->prepare('
            SELECT products.id, products.name, products.quantity, categories.name AS category
            FROM products
            JOIN categories ON products.category_id = categories.id
            WHERE categories.id = ?
        ');
        $stmt->bind_param('i', $categoryId);
    } else {
    
        $stmt = $conn->prepare('
            SELECT products.id, products.name, products.quantity, categories.name AS category
            FROM products
            JOIN categories ON products.category_id = categories.id
        ');
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode($products);
}
?>
