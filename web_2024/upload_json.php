<?php

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['json_file'])) {
    $file = $_FILES['json_file']['tmp_name'];
    $data = json_decode(file_get_contents($file), true);

    if ($data) {
        foreach ($data['categories'] as $category) {
            
            $stmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
            $stmt->bind_param("s", $category['name']);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
           
                $category_data = $result->fetch_assoc();
                $category_id = $category_data['id'];
            } else {
               
                $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
                $stmt->bind_param("s", $category['name']);
                $stmt->execute();
                $category_id = $conn->insert_id;
            }

            
            foreach ($category['products'] as $product) {
                
                $stmt = $conn->prepare("SELECT id FROM products WHERE name = ? AND category_id = ?");
                $stmt->bind_param("si", $product['name'], $category_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                
                    $stmt = $conn->prepare("UPDATE products SET quantity = quantity + ? WHERE name = ? AND category_id = ?");
                    $stmt->bind_param("isi", $product['quantity'], $product['name'], $category_id);
                    $stmt->execute();
                } else {
                    
                    $stmt = $conn->prepare("INSERT INTO products (name, description, quantity, category_id) 
                                            VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("ssii", $product['name'], $product['description'], $product['quantity'], $category_id);
                    $stmt->execute();
                }
            }
        }
        echo "Τα δεδομένα εισήχθησαν επιτυχώς!";
    } else {
        echo "Σφάλμα κατά την ανάγνωση του αρχείου JSON!";
    }
} else {
    echo "Παρακαλώ επιλέξτε ένα αρχείο JSON.";
}
?>
