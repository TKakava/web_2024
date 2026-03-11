<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);


    $query = $conn->prepare("SELECT * FROM citizens WHERE username = ?");
    $query->bind_param("s", $username);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
       
        if (password_verify($password, $user['password'])) {
            
            $_SESSION['citizen_id'] = $user['id'];
            $_SESSION['citizen_name'] = $user['fullname'];
            $_SESSION['citizen_phone'] = $user['phone'];
            $_SESSION['latitude'] = $user['latitude']; 
            $_SESSION['longitude'] = $user['longitude']; 

            header("Location: citizen.html");
            exit();
        } else {
            echo "Λάθος κωδικός.";
            exit();
        }
    } else {
        echo "Ο χρήστης δεν βρέθηκε.";
        exit();
    }

    $query->close();
}

$conn->close();
?>
