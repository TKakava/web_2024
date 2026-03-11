<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = $conn->prepare("
        SELECT r.id as rescuer_id, r.username, r.password, v.username as vehicle_username, v.id as vehicle_id, v.latitude as latitude, v.longitude as longitude
        FROM rescuers r
        LEFT JOIN vehicles v ON r.username = v.rescuer_username
        WHERE r.username = ?
    ");
    $query->bind_param("s", $username);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['rescuer_id'] = $user['rescuer_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['vehicle_username'] = $user['vehicle_username'];  
            $_SESSION['vehicle_id'] = $user['vehicle_id'];  
            $_SESSION['latitude'] = $user['latitude']; 
            $_SESSION['longitude'] = $user['longitude']; 
            echo "Location: rescuer.html";
        } else {
            echo "Λάθος κωδικός πρόσβασης!";
        }
    } else {
        echo "Ο χρήστης δεν βρέθηκε.";
    }
}
