<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);
    $vehicle_username = trim($_POST['vehicle_username']) ?: null; 
    
    $load_capacity = 0; 
    $latitude = 38.2466; 
    $longitude = 21.7346; 

   
    $checkUser = $conn->prepare("SELECT * FROM rescuers WHERE username = ?");
    $checkUser->bind_param("s", $username);
    $checkUser->execute();
    $result = $checkUser->get_result();

    if ($result->num_rows > 0) {
        echo "Το username είναι ήδη σε χρήση. Παρακαλώ επιλέξτε άλλο.";
    } else {
      
        $checkVehicle = $conn->prepare("SELECT * FROM vehicles WHERE username = ?");
        $checkVehicle->bind_param("s", $vehicle_username);
        $checkVehicle->execute();
        $vehicleResult = $checkVehicle->get_result();

        if ($vehicleResult->num_rows > 0) {
            echo "Το username του οχήματος είναι ήδη σε χρήση. Παρακαλώ επιλέξτε άλλο.";
        } else {
           
            $stmt = $conn->prepare("INSERT INTO rescuers (fullname, username, password, vehicle_username) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $fullname, $username, $password, $vehicle_username);

            if ($stmt->execute()) {
              
                $vehicleStmt = $conn->prepare("INSERT INTO vehicles (username, load_capacity, latitude, longitude, rescuer_username) VALUES (?, ?, ?, ?, ?)");
                $vehicleStmt->bind_param("sidds", $vehicle_username, $load_capacity, $latitude, $longitude, $username);

                if ($vehicleStmt->execute()) {
                    echo "Ο λογαριασμός του διασώστη και του οχήματος δημιουργήθηκαν επιτυχώς.";
                } else {
                    echo "Σφάλμα κατά τη δημιουργία του λογαριασμού του οχήματος.";
                }

                $vehicleStmt->close();
            } else {
                echo "Σφάλμα κατά τη δημιουργία του λογαριασμού του διασώστη.";
            }

            $stmt->close();
        }

        $checkVehicle->close();
    }

    $checkUser->close();
}

$conn->close();
?>
