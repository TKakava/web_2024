<?php
function load_items($rescuer_id, $items) {
    global $conn;

    
    $check_location = $conn->prepare("SELECT latitude, longitude FROM vehicles WHERE id = ?");
    $check_location->bind_param("i", $rescuer_id);
    $check_location->execute();
    $location = $check_location->get_result()->fetch_assoc();


    if (distance($location['latitude'], $location['longitude'], BASE_LATITUDE, BASE_LONGITUDE) <= 0.1) {
        foreach ($items as $item_id => $quantity) {
   
            $update_warehouse = $conn->prepare("UPDATE warehouse_items SET quantity = quantity - ? WHERE id = ?");
            $update_warehouse->bind_param("ii", $quantity, $item_id);
            $update_warehouse->execute();

            $update_vehicle = $conn->prepare("INSERT INTO warehouse_items (category_id, item_name, quantity, location, vehicle_id)
                                              SELECT category_id, item_name, ?, 'vehicle', ?
                                              FROM warehouse_items WHERE id = ?");
            $update_vehicle->bind_param("iii", $quantity, $rescuer_id, $item_id);
            $update_vehicle->execute();
        }
    } else {
        echo "Vehicle not within range of the base.";
    }
}
?>
