<?php
// Include database connection
include('../includes/config/db_connect.php');

// Decrypt function (same as provided earlier)
function decrypt($encryptedText, $key) {
    // Add detailed logging
    error_log('Starting decryption process');
    error_log('Input text: ' . $encryptedText);
    
    if (empty($encryptedText)) {
        error_log('Empty input text');
        return '';
    }

    $method = "AES-256-CBC";
    $iv = substr(md5($key), 0, 16); // Create a 16-byte initialization vector (IV)

    // Log decryption parameters
    error_log('Method: ' . $method);
    error_log('IV: ' . bin2hex($iv));
    
    // Decrypt the text using OpenSSL
    $decrypted = openssl_decrypt($encryptedText, $method, $key, 0, $iv);
    
    if ($decrypted === false) {
        error_log('Decryption failed. OpenSSL error: ' . openssl_error_string());
        return '';
    }
    
    error_log('Decryption successful. Result: ' . $decrypted);
    return $decrypted;
}

// Set response header to JSON
header('Content-Type: application/json');

// Define your decryption key
$decryption_key = "YsqnXk6q"; // Use your decryption key here

// Check if event_id is provided in the GET request
if (isset($_GET['event_id'])) {
    $event_id = $_GET['event_id'];

    // Prepare SQL query to fetch the email, full name, bus details (bus_number and bus_seat_number) for the given event
    $query = "
        SELECT ep.email, ui.full_name, ep.bus_number, ep.bus_seat_number
        FROM event_participants ep
        INNER JOIN user_information ui ON ep.email = ui.email
        WHERE ep.event_id = ? AND ep.user_type = 'Student';
    ";

    // Prepare the query statement
    if ($stmt = $conn->prepare($query)) {
        
        // Bind the event_id parameter
        $stmt->bind_param("i", $event_id);

        // Execute the query
        $stmt->execute();

        // Get the result
        $result = $stmt->get_result();

        // Check if we got any results
        if ($result->num_rows > 0) {
            // Prepare the response array
            $response = [];

            // Fetch all results as an associative array
            while ($student = $result->fetch_assoc()) {
                // Decrypt the full name
                $decrypted_name = decrypt($student['full_name'], $decryption_key);
                
                // Check if bus_number and bus_seat_number are set (indicating the seat is occupied)
                $occupied = (!empty($student['bus_number']) && !empty($student['bus_seat_number'])) ? true : false;
                
                // Push the student data into the response array
                $response[] = [
                    'id' => $student['email'], // Using email as the unique identifier
                    'name' => $decrypted_name,  // Decrypted full name
                    'occupied' => $occupied
                ];
            }

            // Send JSON response back to the client
            echo json_encode($response);
        } else {
            // If no students found for the given event, return an empty array
            echo json_encode([]);
        }

        // Close the statement
        $stmt->close();
    } else {
        // If query preparation fails, return an error message
        echo json_encode(['error' => 'Query preparation failed.']);
    }
} else {
    // If event_id is not provided, return an error message
    echo json_encode(['error' => 'Event ID is required.']);
}
?>
