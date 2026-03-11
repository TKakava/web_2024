<?php
session_start();
include 'db.php'; // Συνδέσου με τη βάση δεδομένων

// Έλεγξε αν υπάρχει vehicle_id στη session
if (!isset($_SESSION['vehicle_id'])) {
    echo json_encode(['error' => 'Vehicle ID not found in session']);
    exit;
}

$vehicle_id = $_SESSION['vehicle_id'];

// Σύνδεση με τη βάση δεδομένων
$conn = new mysqli($servername, $username, $password, $dbname);

// Έλεγξε αν υπήρξε σφάλμα σύνδεσης
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Προετοιμασία των queries για τα ανατεθειμένα αιτήματα και προσφορές με συντεταγμένες
$assignedRequestsQuery = "
    SELECT r.*, v.latitude, v.longitude 
    FROM requests r 
    JOIN vehicles v ON r.vehicle_id = v.id 
    WHERE r.status = 'assigned' AND r.vehicle_id = ?
";

$assignedOffersQuery = "
    SELECT o.*, v.latitude, v.longitude 
    FROM offers o 
    JOIN vehicles v ON o.vehicle_id = v.id 
    WHERE o.status = 'assigned' AND o.vehicle_id = ?
";

// Προετοιμασία δηλώσεων
$stmtRequests = $conn->prepare($assignedRequestsQuery);
$stmtOffers = $conn->prepare($assignedOffersQuery);

// Δέσμευση παραμέτρων
$stmtRequests->bind_param("i", $vehicle_id);
$stmtOffers->bind_param("i", $vehicle_id);

// Εκτέλεση δηλώσεων
$stmtRequests->execute();
$stmtOffers->execute();

// Λήψη αποτελεσμάτων
$resultRequests = $stmtRequests->get_result();
$resultOffers = $stmtOffers->get_result();

// Δημιουργία πίνακα αποτελεσμάτων
$assignedTasks = [
    'assignedRequests' => [],
    'assignedOffers' => []
];

// Γέμισμα των ανατεθειμένων αιτημάτων
while ($row = $resultRequests->fetch_assoc()) {
    $assignedTasks['assignedRequests'][] = $row;
}

// Γέμισμα των ανατεθειμένων προσφορών
while ($row = $resultOffers->fetch_assoc()) {
    $assignedTasks['assignedOffers'][] = $row;
}

// Κλείσιμο δηλώσεων και σύνδεσης
$stmtRequests->close();
$stmtOffers->close();
$conn->close();

// Επιστροφή των δεδομένων σε μορφή JSON
header('Content-Type: application/json');
echo json_encode($assignedTasks);
?>
