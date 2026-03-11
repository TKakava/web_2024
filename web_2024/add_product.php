<?php

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];
    $category_id = $_POST['category_id'];

    
    $stmt = $conn->prepare("INSERT INTO products (name, description, quantity, category_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $product_name, $description, $quantity, $category_id);

    if ($stmt->execute()) {
        echo "Το προϊόν προστέθηκε επιτυχώς!";
    } else {
        echo "Σφάλμα κατά την προσθήκη του προϊόντος!";
    }

    header("Location: inventory.html");
    exit();
}
?>
