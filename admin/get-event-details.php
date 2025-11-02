<?php
include_once('../includes/config/db_connect.php');

// Check if the event_id is provided
if (isset($_GET['event_id'])) {
    $event_id = $_GET['event_id'];

    // Query to get event details
    $query = "SELECT e.*, 
                     b.bus_company_name, 
                     b.provider_contact_person, 
                     b.provider_contact_number, 
                     b.provider_email, 
                     b.provider_address, 
                     h.hotel_name, 
                     h.hotel_contact_person, 
                     h.hotel_contact_number, 
                     h.hotel_email, 
                     h.hotel_address, 
                     h.notes
              FROM events e
              LEFT JOIN bus_contact b ON e.event_id = b.event_id
              LEFT JOIN hotel_contact h ON e.event_id = h.event_id
              WHERE e.event_id = ?";
    
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param('i', $event_id);  // Bind the event_id as an integer
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $event = $result->fetch_assoc();
            echo json_encode($event); // Return event details as JSON
        } else {
            echo json_encode(['error' => 'Event not found']);
        }
    } else {
        echo json_encode(['error' => 'Failed to prepare query']);
    }
} else {
    echo json_encode(['error' => 'No event_id provided']);
}
?>
