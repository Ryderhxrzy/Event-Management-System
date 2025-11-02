<?php
include_once('../includes/config/db_connect.php');

if (isset($_GET['event_id'])) {
    $event_id = $_GET['event_id'];

    $bus_query = "SELECT bus_information_id, bus_number, bus_capacity FROM bus_information WHERE event_id = '$event_id'";
    $bus_result = mysqli_query($conn, $bus_query);

    $buses = [];
    if ($bus_result && mysqli_num_rows($bus_result) > 0) {
        while ($bus_row = mysqli_fetch_assoc($bus_result)) {
            $buses[] = [
                'id' => $bus_row['bus_information_id'],
                'bus_number' => $bus_row['bus_number'],
                'bus_capacity' => $bus_row['bus_capacity']
            ];
        }
    }
    echo json_encode($buses);
}
?>
