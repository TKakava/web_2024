<?php
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $categoryIds = isset($_GET['categories']) ? $_GET['categories'] : [];

   
    $query = '
        SELECT c.name AS category_name, p.name AS product_name, 
               SUM(p.quantity) AS stock_quantity,
               IFNULL(SUM(vi.quantity), 0) AS vehicle_quantity
        FROM products p
        LEFT JOIN vehicle_items vi ON p.name = vi.item_name
        JOIN categories c ON p.category_id = c.id
    ';


    if (count($categoryIds) > 0) {
        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $query .= " WHERE p.category_id IN ($placeholders)";
    }

    
    $query .= ' GROUP BY p.id, p.name, c.name';

    
    $stmt = $conn->prepare($query);


    if (count($categoryIds) > 0) {
        $types = str_repeat('i', count($categoryIds)); 
        $stmt->bind_param($types, ...$categoryIds);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode($products);
}
