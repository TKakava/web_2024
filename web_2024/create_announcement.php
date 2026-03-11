<?php

session_start();

require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO announcements (title, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $description);

    if ($stmt->execute()) {
        echo "Η ανακοίνωση δημιουργήθηκε επιτυχώς.";
    } else {
        echo "Σφάλμα κατά τη δημιουργία της ανακοίνωσης.";
    }

    $stmt->close();
}

$conn->close();
?>
