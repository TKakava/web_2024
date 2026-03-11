<?php
session_start();
include 'db.php';


if (!isset($_SESSION['rescuer_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $task_id = isset($_POST['id']) ? $_POST['id'] : '';
    $rescuer_id = $_SESSION['rescuer_id']; 
    $vehicle_id = isset($_SESSION['vehicle_id']) ? $_SESSION['vehicle_id'] : '';
    $type = isset($_POST['type']) ? $_POST['type'] : ''; 
    $status = 'assigned';

  
    if (empty($task_id) || empty($vehicle_id)) {
        echo json_encode(['error' => 'Invalid task or vehicle ID.']);
        exit();
    }

   
    $update_vehicle = $conn->prepare("UPDATE vehicles SET status = 'busy', active_tasks = active_tasks + 1 WHERE id = ?");
    if ($update_vehicle === false) {
        echo json_encode(['error' => 'Prepare failed: ' . htmlspecialchars($conn->error)]);
        exit();
    }
    $update_vehicle->bind_param("i", $vehicle_id);
    $update_vehicle->execute();
    if ($update_vehicle->affected_rows === -1) {
        echo json_encode(['error' => 'Execute failed: ' . htmlspecialchars($update_vehicle->error)]);
        exit();
    }

 
    if ($type == 'request') {
      
        $update_request = $conn->prepare("UPDATE requests SET status = 'assigned', vehicle_id = ?, assigned_at = CURRENT_TIMESTAMP WHERE id = ?");
        if ($update_request === false) {
            echo json_encode(['error' => 'Prepare failed: ' . htmlspecialchars($conn->error)]);
            exit();
        }
        $update_request->bind_param("ii", $vehicle_id, $task_id);
        $update_request->execute();
        if ($update_request->affected_rows === -1) {
            echo json_encode(['error' => 'Execute failed: ' . htmlspecialchars($update_request->error)]);
            exit();
        }

        $insert_task = $conn->prepare("INSERT INTO tasks (type, request_id, rescuer_id, vehicle_id, status) VALUES ('request', ?, ?, ?, 'pending')");
        if ($insert_task === false) {
            echo json_encode(['error' => 'Prepare failed: ' . htmlspecialchars($conn->error)]);
            exit();
        }
        $insert_task->bind_param("iii", $task_id, $rescuer_id, $vehicle_id);
        $insert_task->execute();
        if ($insert_task->affected_rows === -1) {
            echo json_encode(['error' => 'Execute failed: ' . htmlspecialchars($insert_task->error)]);
            exit();
        }

    } else if ($type == 'offer') {
        
        $update_offer = $conn->prepare("UPDATE offers SET status = 'assigned', vehicle_id = ?, assigned_at = CURRENT_TIMESTAMP WHERE id = ?");
        if ($update_offer === false) {
            echo json_encode(['error' => 'Prepare failed: ' . htmlspecialchars($conn->error)]);
            exit();
        }
        $update_offer->bind_param("ii", $vehicle_id, $task_id);
        $update_offer->execute();
        if ($update_offer->affected_rows === -1) {
            echo json_encode(['error' => 'Execute failed: ' . htmlspecialchars($update_offer->error)]);
            exit();
        }

       
        $insert_task = $conn->prepare("INSERT INTO tasks (type, offer_id, rescuer_id, vehicle_id, status) VALUES ('offer', ?, ?, ?, 'pending')");
        if ($insert_task === false) {
            echo json_encode(['error' => 'Prepare failed: ' . htmlspecialchars($conn->error)]);
            exit();
        }
        $insert_task->bind_param("iii", $task_id, $rescuer_id, $vehicle_id);
        $insert_task->execute();
        if ($insert_task->affected_rows === -1) {
            echo json_encode(['error' => 'Execute failed: ' . htmlspecialchars($insert_task->error)]);
            exit();
        }

    } else {
        echo json_encode(['error' => 'Invalid task type.']);
        exit();
    }

 
    echo json_encode(['success' => 'Task successfully assigned']);
}
?>
