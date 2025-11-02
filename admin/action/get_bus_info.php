<?php
// action/get_bus_info.php
include_once '../../includes/config/db_connect.php';

// Check if bus_information_id is provided
if (isset($_POST['bus_information_id']) && is_numeric($_POST['bus_information_id'])) {
    $busInformationId = intval($_POST['bus_information_id']);
    
    // Prepare and execute the query to fetch bus information
    $query = "SELECT bi.*, e.title as event_title 
              FROM bus_information bi 
              LEFT JOIN events e ON bi.event_id = e.event_id 
              WHERE bi.bus_information_id = ?";
    
    $stmt = $conn->prepare($query);
    
    if ($stmt) {
        $stmt->bind_param("i", $busInformationId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Fetch the bus data
            $busData = $result->fetch_assoc();
            
            // Prepare the response with bus data
            $response = [
                'success' => true,
                'bus' => $busData
            ];
        } else {
            // No bus found with the given ID
            $response = [
                'success' => false,
                'message' => 'Bus information not found.'
            ];
        }
        
        $stmt->close();
    } else {
        // Error in prepared statement
        $response = [
            'success' => false,
            'message' => 'Database error: ' . $conn->error
        ];
    }
} else {
    // Invalid or missing bus_information_id
    $response = [
        'success' => false,
        'message' => 'Invalid bus information ID.'
    ];
}

// Return the response as JSON
header('Content-Type: application/json');
echo json_encode($response);

$conn->close();
?>