<?php
session_start();
header('Content-Type: application/json');

include 'db.php';


if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$itemsToLoad = [];
foreach ($_POST as $key => $value) {
    if (strpos($key, 'item-') === 0) {
        $itemId = intval(substr($key, 5));
        $quantity = intval($value);
        if ($quantity > 0) {
            $itemsToLoad[] = ['id' => $itemId, 'quantity' => $quantity];
        }
    }
}

if (empty($itemsToLoad)) {
    echo json_encode(['success' => false, 'message' => 'Δεν επιλέχθηκαν είδη προς φόρτωση.']);
    exit;
}


$conn->begin_transaction();

try {
    foreach ($itemsToLoad as $item) {
        $itemId = $item['id'];
        $quantity = $item['quantity'];

        $stmt = $conn->prepare("SELECT quantity FROM warehouse_items WHERE id = ? AND location = 'warehouse'");
        $stmt->bind_param("i", $itemId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $availableQuantity = $row['quantity'];

        if ($availableQuantity < $quantity) {
            throw new Exception("Δεν υπάρχει επαρκής ποσότητα για το item ID $itemId.");
        }

        
        $stmt = $conn->prepare("UPDATE warehouse_items SET quantity = quantity - ? WHERE id = ? AND location = 'warehouse'");
        $stmt->bind_param("ii", $quantity, $itemId);
        $stmt->execute();

      
        $vehicleId = $_SESSION['vehicle_id']; 

        $stmt = $conn->prepare("INSERT INTO vehicle_items (vehicle_id, item_name, quantity) 
                                VALUES (?, (SELECT item_name FROM warehouse_items WHERE id = ?), ?) 
                                ON DUPLICATE KEY UPDATE quantity = quantity + ?");
        $stmt->bind_param("iisi", $vehicleId, $itemId, $quantity, $quantity);
        $stmt->execute();
    }


    $conn->commit();
    echo json_encode(['success' => true]);

} catch (Exception $e) {

    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
