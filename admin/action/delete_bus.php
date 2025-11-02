<?php
// Include database connection (replace with your actual connection code)
include '../../includes/config/db_connect.php';

if (isset($_POST['bus_id'])) {
    $bus_id = $_POST['bus_id'];

    // Prepare the SQL query to delete the bus information
    $sql = "DELETE FROM bus_information WHERE bus_information_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $bus_id);

    // Execute the query
    if ($stmt->execute()) {
        echo "success";  // Return success response
    } else {
        echo "error";  // Return error response if deletion fails
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
} else {
    echo "error";  // Handle case where bus_id is not passed
}
?>
