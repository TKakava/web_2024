<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['citizen_id'])) {
    $citizen_id = $_SESSION['citizen_id'];
    $announcement_id = $_POST['announcement_id'];
    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];

   
    $query = $conn->prepare("SELECT latitude, longitude FROM citizens WHERE id = ?");
    $query->bind_param("i", $citizen_id);
    $query->execute();
    $result = $query->get_result();
    $location = $result->fetch_assoc();

    $query = $conn->prepare("INSERT INTO offers (citizen_name, citizen_phone, item_name, quantity, latitude, longitude) 
                             VALUES (?, (SELECT phone FROM citizens WHERE id = ?), ?, ?, ?, ?)");
    $query->bind_param("sisidd", $_SESSION['citizen_name'], $citizen_id, $item_name, $quantity, $location['latitude'], $location['longitude']);

    if ($query->execute()) {
        echo "Η προσφορά καταχωρήθηκε επιτυχώς!";
    } else {
        echo "Σφάλμα κατά την καταχώρηση της προσφοράς.";
    }
}
?>
