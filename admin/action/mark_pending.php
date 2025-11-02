<?php
// Include the database connection file
include '../../includes/config/db_connect.php'; // Or your own db connection file

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user ID and action from POST data
    $userId = $_POST['user_id'];
    $action = $_POST['action'];

    // Check if the action is 'pending'
    if ($action === 'pending') {
        // Prepare the SQL query to update the verification status
        $query = "UPDATE user_account SET verification_status = 'Pending' WHERE user_id = ?";
        
        // Prepare the statement to prevent SQL injection
        if ($stmt = $conn->prepare($query)) {
            // Bind the user_id parameter to the SQL query
            $stmt->bind_param("i", $userId);
            
            // Execute the query
            $stmt->execute();
            
            // Check if any rows were affected (if the user was found and updated)
            if ($stmt->affected_rows > 0) {
                // Return success response
                echo json_encode(['success' => true, 'message' => 'User status updated to Pending.']);
            } else {
                // Return failure response if no rows were updated
                echo json_encode(['success' => false, 'message' => 'No user found or status already Pending.']);
            }
            
            // Close the statement
            $stmt->close();
        } else {
            // Handle SQL preparation error
            echo json_encode(['success' => false, 'message' => 'Failed to prepare the query.']);
        }
    } else {
        // Handle unsupported actions
        echo json_encode(['success' => false, 'message' => 'Invalid action specified.']);
    }
} else {
    // Handle incorrect request method
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

// Close the database connection
$conn->close();
?>
