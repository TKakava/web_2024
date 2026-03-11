<?php

session_start();

require 'db.php';

$category_id = $_GET['category'] ?? 'all';
$where_clause = $category_id !== 'all' ? "WHERE category_id = $category_id" : "";

$items = [];
$result = $conn->query("SELECT w.*, c.category_name, v.username AS vehicle_name
                        FROM warehouse_items w
                        LEFT JOIN categories c ON w.category_id = c.id
                        LEFT JOIN vehicles v ON w.vehicle_id = v.id
                        $where_clause");

while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

echo json_encode($items);
?>
