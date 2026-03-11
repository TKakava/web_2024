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
    $type = isset($_POST['type']) ? $_POST['type'] : ''; 
    $status = 'canceled';

    
    if (empty($task_id)) {
        echo json_encode(['error' => 'Invalid task ID.']);
        exit();
    }

  
    $update_task = $conn->prepare("UPDATE tasks SET status = 'canceled', assigned_at = NULL WHERE id = ?");
    if ($update_task === false) {
        echo json_encode(['error' => 'Prepare failed: ' . htmlspecialchars($conn->error)]);
        exit();
    }
    $update_task->bind_param("si", $status, $task_id);
    $update_task->execute();
    if ($update_task->affected_rows === -1) {
        echo json_encode(['error' => 'Execute failed: ' . htmlspecialchars($update_task->error)]);
        exit();
    }

  
    if ($type == 'request') {
        $update_request = $conn->prepare("UPDATE requests SET status = 'pending', assigned_at = NULL WHERE id = ?");
        if ($update_request === false) {
            echo json_encode(['error' => 'Prepare failed: ' . htmlspecialchars($conn->error)]);
            exit();
        }
        $update_request->bind_param("i", $task_id);
        $update_request->execute();
        if ($update_request->affected_rows === -1) {
            echo json_encode(['error' => 'Execute failed: ' . htmlspecialchars($update_request->error)]);
            exit();
        }
    } else if ($type == 'offer') {
        $update_offer = $conn->prepare("UPDATE offers SET status = 'pending', assigned_at = NULL WHERE id = ?");
        if ($update_offer === false) {
            echo json_encode(['error' => 'Prepare failed: ' . htmlspecialchars($conn->error)]);
            exit();
        }
        $update_offer->bind_param("i", $task_id);
        $update_offer->execute();
        if ($update_offer->affected_rows === -1) {
            echo json_encode(['error' => 'Execute failed: ' . htmlspecialchars($update_offer->error)]);
            exit();
        }
    } else {
        echo json_encode(['error' => 'Invalid task type.']);
        exit();
    }

    echo json_encode(['success' => 'Task successfully canceled']);
}
?>
