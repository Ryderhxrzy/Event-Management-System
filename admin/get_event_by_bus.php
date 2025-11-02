<?php
include_once '../includes/config/db_connect.php';

// Check if the database connection is successful
if ($conn === false) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit();
}

if (isset($_POST['bus_company_name']) && !empty($_POST['bus_company_name'])) {
    $busCompanyName = $_POST['bus_company_name'];

    // Query to fetch event details and bus_id based on bus company name
    $eventQuery = "SELECT e.event_id, e.title, b.bus_id FROM events e 
                   JOIN bus_contact b ON b.event_id = e.event_id 
                   WHERE b.bus_company_name = ?";
    
    // Prepare and execute the statement
    if ($stmt = $conn->prepare($eventQuery)) {
        $stmt->bind_param("s", $busCompanyName);
        $stmt->execute();
        $stmt->bind_result($event_id, $event_title, $bus_id);

        if ($stmt->fetch()) {
            // Return event details along with bus_id as a JSON response
            echo json_encode([
                'success' => true,
                'event_id' => $event_id,
                'event_title' => $event_title,
                'bus_id' => $bus_id
            ]);
        } else {
            // Return error if no event is found
            echo json_encode(['success' => false, 'message' => 'No event found for this bus company.']);
        }

        $stmt->close();
    } else {
        // Handle SQL error
        echo json_encode(['success' => false, 'message' => 'Failed to prepare the query.']);
    }
} else {
    // Handle missing or empty bus company name
    echo json_encode(['success' => false, 'message' => 'Bus company name is required.']);
}
?>
