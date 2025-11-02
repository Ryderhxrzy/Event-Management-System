<?php
// Include database connection
include_once('../includes/config/db_connect.php');

// Check if event_id is set in the GET request
if (isset($_GET['event_id'])) {
    $event_id = $_GET['event_id'];

    // Prepare SQL query to fetch event data along with bus and hotel contact details
    $query = "
        SELECT e.*, 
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
        WHERE e.event_id = ?
    ";

    // Prepare and execute statement
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("i", $event_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $event = $result->fetch_assoc();

            // Prepare response data
            $response = [
                'success' => true,
                'data' => [
                    'event_id' => $event['event_id'],   
                    'title' => $event['title'],
                    'description' => $event['description'],
                    'event_organizer' => $event['event_organizer'],
                    'event_capacity' => $event['event_capacity'],
                    'event_type' => $event['event_type'],
                    'event_poster' => $event['event_poster'],
                    'registration_deadline' => $event['registration_deadline'],
                    'payment_required' => $event['payment_required'],
                    'price' => $event['price'],
                    'certificate_issuance' => $event['certificate_issuance'],
                    'certificate_type' => $event['certificate_type'],
                    'start_date' => $event['start_date'],
                    'end_date' => $event['end_date'],
                    'no_of_days' => $event['no_of_days'],
                    'location' => $event['location'],
                    'is_outside' => $event['is_outside'],
                    // Directly fetching course, year_level, and section from the event table
                    'courses' => [$event['course']], // As single values, wrap them in an array
                    'year_levels' => [$event['year_level']], // Same as courses
                    'sections' => [$event['section']], // Same as courses
                    // Event outside details
                    'provider_name' => $event['bus_company_name'],
                    'provider_contact_person' => $event['provider_contact_person'],
                    'provider_contact_number' => $event['provider_contact_number'],
                    'provider_email' => $event['provider_email'],
                    'provider_address' => $event['provider_address'],
                    'hotel_name' => $event['hotel_name'],
                    'hotel_contact_person' => $event['hotel_contact_person'],
                    'hotel_contact_number' => $event['hotel_contact_number'],
                    'hotel_email' => $event['hotel_email'],
                    'hotel_address' => $event['hotel_address'],
                    'hotel_notes' => $event['notes']
                ]
            ];

            echo json_encode($response);
        } else {
            echo json_encode(['success' => false, 'message' => 'Event not found']);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Error executing query']);
    }

    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'No event ID provided']);
}
?>
