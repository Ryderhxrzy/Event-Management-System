<?php
include_once('../includes/config/db_connect.php');

if (isset($_GET['bus_id'])) {
    $bus_id = $_GET['bus_id'];

    // Fetch the bus capacity and event_id
    $bus_query = "SELECT bus_capacity, event_id FROM bus_information WHERE bus_information_id = '$bus_id'";
    $bus_result = mysqli_query($conn, $bus_query);

    if ($bus_result && mysqli_num_rows($bus_result) > 0) {
        $bus_row = mysqli_fetch_assoc($bus_result);
        $bus_capacity = $bus_row['bus_capacity'];
        $event_id = $bus_row['event_id'];

        // Fetch occupied seats from the event_participants table based on event_id
        $occupied_seats_query = "
            SELECT bus_seat_number 
            FROM event_participants 
            WHERE event_id = '$event_id' AND bus_number = '$bus_id'
        ";
        $occupied_seats_result = mysqli_query($conn, $occupied_seats_query);
        $occupied_seats = [];

        while ($occupied_row = mysqli_fetch_assoc($occupied_seats_result)) {
            $occupied_seats[] = $occupied_row['bus_seat_number'];
        }

        // Return the bus details along with occupied seats as JSON
        echo json_encode([
            'bus_capacity' => $bus_capacity,
            'occupied_seats' => $occupied_seats
        ]);
    }
}
?>
