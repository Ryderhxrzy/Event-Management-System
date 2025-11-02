<?php
// action/update_bus.php
include_once '../../includes/config/db_connect.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the submitted form data
    $bus_information_id = isset($_POST['bus_information_id']) ? intval($_POST['bus_information_id']) : 0;
    $bus_id = isset($_POST['bus_id']) ? intval($_POST['bus_id']) : 0;
    $event_id = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;
    $bus_company_name = isset($_POST['bus_company_name']) ? $_POST['bus_company_name'] : '';
    $bus_plate_number = isset($_POST['bus_plate_number']) ? $_POST['bus_plate_number'] : '';
    $bus_driver_name = isset($_POST['bus_driver_name']) ? $_POST['bus_driver_name'] : '';
    $bus_driver_contact_number = isset($_POST['bus_driver_contact_number']) ? $_POST['bus_driver_contact_number'] : '';
    $bus_number = isset($_POST['bus_number']) ? $_POST['bus_number'] : '';
    $bus_capacity = isset($_POST['bus_capacity']) ? intval($_POST['bus_capacity']) : 0;
    
    // Process the multiple selections and convert them to comma-separated strings
    $course_allowed = isset($_POST['course']) ? implode(', ', $_POST['course']) : '';
    $year_level_allowed = isset($_POST['year_level']) ? implode(', ', $_POST['year_level']) : '';
    $section_allowed = isset($_POST['section']) ? implode(', ', $_POST['section']) : '';
    
    // Validate required fields
    if (empty($bus_information_id) || empty($bus_id) || empty($event_id) || empty($bus_company_name) || 
        empty($bus_plate_number) || empty($bus_driver_name) || empty($bus_driver_contact_number) || 
        empty($bus_number) || empty($bus_capacity) || empty($course_allowed) || 
        empty($year_level_allowed) || empty($section_allowed)) {
        
        // Return error response
        echo json_encode([
            'success' => false,
            'message' => 'All fields are required. Please fill in all the information.'
        ]);
        exit;
    }
    
    // Check if the bus number is already used for this bus company in this event (except for this record)
    $checkQuery = "SELECT * FROM bus_information 
                   WHERE bus_id = ? AND bus_number = ? AND event_id = ? AND bus_information_id != ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("isii", $bus_id, $bus_number, $event_id, $bus_information_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows > 0) {
        // Return error response - bus number already exists
        echo json_encode([
            'success' => false,
            'message' => 'This bus number is already registered for this company and event. Please use a different bus number.'
        ]);
        exit;
    }
    
    // Prepare the SQL statement to update data
    $sql = "UPDATE bus_information SET 
                bus_id = ?, 
                event_id = ?, 
                bus_company_name = ?, 
                bus_plate_number = ?, 
                bus_driver_name = ?, 
                bus_driver_contact_number = ?, 
                bus_number = ?, 
                bus_capacity = ?, 
                course_allowed = ?, 
                year_level_allowed = ?, 
                section_allowed = ?
            WHERE bus_information_id = ?";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param(
            "iisssssisssi", 
            $bus_id, 
            $event_id, 
            $bus_company_name, 
            $bus_plate_number, 
            $bus_driver_name, 
            $bus_driver_contact_number, 
            $bus_number, 
            $bus_capacity, 
            $course_allowed, 
            $year_level_allowed, 
            $section_allowed,
            $bus_information_id
        );
        
        // Execute the statement
        if ($stmt->execute()) {
            // Successfully updated
            echo json_encode([
                'success' => true,
                'message' => 'Bus information has been successfully updated!'
            ]);
        } else {
            // Error in execution
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $stmt->error
            ]);
        }
        
        $stmt->close();
    } else {
        // Error in prepared statement
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $conn->error
        ]);
    }
} else {
    // If not a POST request
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
}

$conn->close();
?>