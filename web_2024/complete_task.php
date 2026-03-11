<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['rescuer_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get POST data
    $task_id = isset($_POST['id']) ? $_POST['id'] : '';
    $type = isset($_POST['type']) ? $_POST['type'] : ''; // 'request' or 'offer'
    $rescuer_id = $_SESSION['rescuer_id']; // Get rescuer ID from session

    // Check if task_id is valid
    if (empty($task_id)) {
        echo json_encode(['error' => 'Invalid task ID.']);
        exit();
    }

    // Fetch the related request_id or offer_id from tasks
    $select_task = $conn->prepare("SELECT request_id, offer_id FROM tasks WHERE id = ?");
    $select_task->bind_param("i", $task_id);
    $select_task->execute();
    $result = $select_task->get_result();
    
    if ($result->num_rows == 0) {
        echo json_encode(['error' => 'Task not found.']);
        exit();
    }
    
    $task = $result->fetch_assoc();
    $request_id = $task['request_id'];
    $offer_id = $task['offer_id'];

    // Update the task status
    $update_task = $conn->prepare("UPDATE tasks SET status = 'completed', completed_at = CURRENT_TIMESTAMP WHERE id = ?");
    $update_task->bind_param("i", $task_id);
    $update_task->execute();
    if ($update_task->affected_rows === -1) {
        echo json_encode(['error' => 'Execute failed: ' . htmlspecialchars($update_task->error)]);
        exit();
    }

    // Update the related request or offer
    if ($type == 'request') {
        if ($request_id) {
            $update_request = $conn->prepare("UPDATE requests SET status = 'completed' WHERE id = ?");
            $update_request->bind_param("i", $request_id);
            $update_request->execute();
            if ($update_request->affected_rows === -1) {
                echo json_encode(['error' => 'Execute failed: ' . htmlspecialchars($update_request->error)]);
                exit();
            }
        }
    } else if ($type == 'offer') {
        if ($offer_id) {
            $update_offer = $conn->prepare("UPDATE offers SET status = 'completed' WHERE id = ?");
            $update_offer->bind_param("i", $offer_id);
            $update_offer->execute();
            if ($update_offer->affected_rows === -1) {
                echo json_encode(['error' => 'Execute failed: ' . htmlspecialchars($update_offer->error)]);
                exit();
            }
        }
    } else {
        echo json_encode(['error' => 'Invalid task type.']);
        exit();
    }

    // Return success message
    echo json_encode(['success' => 'Task successfully completed']);
}
?>
