<?php
include 'db.php';  

$startDate = $_GET['start_date'];
$endDate = $_GET['end_date'];


$queryPending = "
    SELECT 
        DATE(created_at) AS date,
        COUNT(CASE WHEN status = 'pending' AND type = 'request' THEN 1 END) AS newRequests,
        COUNT(CASE WHEN status = 'pending' AND type = 'offer' THEN 1 END) AS newOffers
    FROM (
        SELECT 'request' AS type, created_at, status FROM requests
        UNION ALL
        SELECT 'offer' AS type, created_at, status FROM offers
    ) AS combined
    WHERE created_at BETWEEN ? AND ?
    GROUP BY DATE(created_at)
    ORDER BY DATE(created_at) ASC
";

$stmtPending = $conn->prepare($queryPending);
$stmtPending->bind_param("ss", $startDate, $endDate);
$stmtPending->execute();
$resultPending = $stmtPending->get_result();

$queryCompleted = "
    SELECT 
        DATE(completed_at) AS date,
        COUNT(CASE WHEN type = 'request' AND status = 'completed' THEN 1 END) AS completedRequests,
        COUNT(CASE WHEN type = 'offer' AND status = 'completed' THEN 1 END) AS completedOffers
    FROM tasks
    WHERE completed_at BETWEEN ? AND ?
    GROUP BY DATE(completed_at)
    ORDER BY DATE(completed_at) ASC
";

$stmtCompleted = $conn->prepare($queryCompleted);
$stmtCompleted->bind_param("ss", $startDate, $endDate);
$stmtCompleted->execute();
$resultCompleted = $stmtCompleted->get_result();

$dates = [];
$newRequests = [];
$completedRequests = [];
$newOffers = [];
$completedOffers = [];


while ($rowPending = $resultPending->fetch_assoc()) {
    $date = $rowPending['date'];
    $dates[] = $date;
    $newRequests[$date] = $rowPending['newRequests'];
    $newOffers[$date] = $rowPending['newOffers'];
}


while ($rowCompleted = $resultCompleted->fetch_assoc()) {
    $date = $rowCompleted['date'];
    if (!in_array($date, $dates)) {
        $dates[] = $date;
    }
    $completedRequests[$date] = $rowCompleted['completedRequests'];
    $completedOffers[$date] = $rowCompleted['completedOffers'];
}


$response = [
    'dates' => $dates,
    'newRequests' => array_values(array_map(function($date) use ($newRequests) { return $newRequests[$date] ?? 0; }, $dates)),
    'completedRequests' => array_values(array_map(function($date) use ($completedRequests) { return $completedRequests[$date] ?? 0; }, $dates)),
    'newOffers' => array_values(array_map(function($date) use ($newOffers) { return $newOffers[$date] ?? 0; }, $dates)),
    'completedOffers' => array_values(array_map(function($date) use ($completedOffers) { return $completedOffers[$date] ?? 0; }, $dates))
];

echo json_encode($response);

$stmtPending->close();
$stmtCompleted->close();
$conn->close();
?>
