<?php

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = $_POST['category_name'];


    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $category_name);

    if ($stmt->execute()) {
        echo "Η κατηγορία προστέθηκε επιτυχώς!";
    } else {
        echo "Σφάλμα κατά την προσθήκη της κατηγορίας!";
    }

    header("Location: inventory.html");
    exit();
}
?>
