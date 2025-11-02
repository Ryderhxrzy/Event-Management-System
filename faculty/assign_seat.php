<?php
// Include the database connection
include('../includes/config/db_connect.php');



// Check if the required data is set
if (isset($_POST['student_id']) && isset($_POST['seat_id']) && isset($_POST['bus_id']) && isset($_POST['event_id'])) {
    // Get the posted data
    $studentId = $_POST['student_id']; // Student email (used as student ID)
    $seatId = $_POST['seat_id']; // Selected seat ID
    $busId = $_POST['bus_id']; // Bus number
    $eventId = $_POST['event_id']; // Event ID

    // Prepare the SQL query to update the event_participants table
    $query = "UPDATE event_participants 
              SET bus_number = ?, bus_seat_number = ? 
              WHERE email = ? AND event_id = ?";

    // Prepare statement
    if ($stmt = $conn->prepare($query)) {
        // Bind parameters to prevent SQL injection
        $stmt->bind_param('ssss', $busId, $seatId, $studentId, $eventId);

        // Execute the query
        if ($stmt->execute()) {
            // Return success response
            echo json_encode(['success' => true, 'message' => 'Seat assigned successfully.']);
        } else {
            // Return error response if query execution fails
            echo json_encode(['success' => false, 'message' => 'Failed to assign seat. Please try again.']);
        }

        // Close the prepared statement
        $stmt->close();
    } else {
        // Return error response if the statement preparation fails
        echo json_encode(['success' => false, 'message' => 'Error preparing the query.']);
    }
} else {
    // Return error if required POST data is not set
    echo json_encode(['success' => false, 'message' => 'Missing required parameters.']);
}

// Close the database connection
$conn->close();
?>
