<?php
include 'db.php';


$result = $conn->query("SELECT * FROM requests WHERE status = 'pending'");
$requests = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode(['requests' => $requests]);
?>
