<?php
session_start();
require 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['admin_username']) && isset($_POST['password'])) {
        $admin_username = $_POST['admin_username'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM admin WHERE admin_username = ?");
        $stmt->bind_param("s", $admin_username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if ($admin && $password === $admin['password']) { 
            $_SESSION['admin_username'] = $admin['admin_username'];
            echo "Location: map.html";
        } else {
            echo "Λάθος όνομα χρήστη ή κωδικός πρόσβασης!";
        }
    } else {
        echo "Σφάλμα: Λείπουν πεδία από τη φόρμα.";
    }
}
