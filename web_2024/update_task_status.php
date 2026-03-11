<?php
session_start();
require 'db.php'; 

if (!isset($_SESSION['rescuer_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $task_id = isset($_POST['id']) ? $_POST['id'] : '';
    $rescuer_id = $_SESSION['rescuer_id']; 
    $vehicle_id = isset($_SESSION['vehicle_id']) ? $_SESSION['vehicle_id'] : '';
    $type = isset($_POST['type']) ? $_POST['type'] : ''; 
   

    if (empty($task_id) || empty($vehicle_id)) {
        echo json_encode(['error' => 'Invalid task or vehicle ID.']);
        exit();
    }
}

try {
    if ($action === 'complete') {
   
        $updateTask = $conn->prepare("UPDATE tasks SET status = 'completed', completed_at = CURRENT_TIMESTAMP WHERE id = ?");
        $updateTask->execute([$task_id]);

      
        if ($type === 'request') {
            $updateItem = $conn->prepare("UPDATE requests SET status = 'completed' WHERE id = ?");
        } else {
            $updateItem = $conn->prepare("UPDATE offers SET status = 'completed' WHERE id = ?");
        }
        $updateItem->execute([$id]);

        echo json_encode(['success' => true]);
    } elseif ($action === 'cancel') {
      
        $updateTask = $conn->prepare("UPDATE tasks SET status = 'canceled' WHERE id = ?");
        $updateTask->execute([$task_id]);

       
        if ($type === 'request') {
            $updateItem = $conn->prepare("UPDATE requests SET status = 'pending', assigned_at = NULL, vehicle_id = NULL WHERE id = ?");
        } else {
            $updateItem = $conn->prepare("UPDATE offers SET status = 'pending', assigned_at = NULL, vehicle_id = NULL WHERE id = ?");
        }
        $updateItem->execute([$id]);

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Άγνωστη ενέργεια.']);
    }
} catch (PDOException $e) {
  
    echo json_encode(['error' => 'Σφάλμα στη βάση δεδομένων: ' . $e->getMessage()]);
}
?>
