<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    $query = $conn->prepare("INSERT INTO citizens (fullname, phone, username, password, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?)");
    $query->bind_param("ssssdd", $fullname, $phone, $username, $password, $latitude, $longitude);

    if ($query->execute()) {
        echo "Εγγραφή επιτυχής!";
        header("Location: citizen.html");
    } else {
        echo "Σφάλμα κατά την εγγραφή.";
    }
}
?>
