<?php
// check_seat_occupation.php

// Database connection
include('../includes/config/db_connect.php'); // Assuming db_connection.php contains your database connection setup

// Get the event_id, bus_id, and seat_id from the request
$event_id = isset($_GET['event_id']) ? $_GET['event_id'] : null;
$bus_id = isset($_GET['bus_id']) ? $_GET['bus_id'] : null;
$seat_id = isset($_GET['seat_id']) ? $_GET['seat_id'] : null;

// Validate the inputs
if (!$event_id || !$bus_id || !$seat_id) {
    echo json_encode(['occupied' => true]); // Return occupied if inputs are missing
    exit;
}

// Prepare SQL query to check if the seat is occupied
$query = "SELECT * FROM event_participants WHERE event_id = ? AND bus_number = ? AND bus_seat_number = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("sss", $event_id, $bus_id, $seat_id);

// Execute the query
$stmt->execute();
$result = $stmt->get_result();

// Check if a record is found
if ($result->num_rows > 0) {
    // Seat is occupied
    echo json_encode(['occupied' => true]);
} else {
    // Seat is not occupied
    echo json_encode(['occupied' => false]);
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
