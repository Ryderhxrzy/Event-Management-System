<?php
session_start();
include('../includes/config/db_connect.php'); // Make sure to include the database connection

if (isset($_POST['email']) && isset($_POST['user_type']) && isset($_POST['event_id'])) {
    $email = $_POST['email']; // Get the email from the POST request
    $user_type = $_POST['user_type']; // Get the user type
    $event_id = $_POST['event_id']; // Get the event ID

    // Check if the user has already joined the event
    $check_query = "SELECT * FROM event_participants WHERE event_id = ? AND email = ?";
    if ($stmt = $conn->prepare($check_query)) {
        $stmt->bind_param("is", $event_id, $email);
        $stmt->execute();
        $stmt->store_result();

        // If a row exists, the user has already joined the event
        if ($stmt->num_rows > 0) {
            echo 'already_joined'; // Return a message indicating the user is already joined
        } else {
            // Insert the join request into the database
            $query = "INSERT INTO event_participants (email, user_type, event_id) VALUES (?, ?, ?)";
            if ($stmt_insert = $conn->prepare($query)) {
                $stmt_insert->bind_param("ssi", $email, $user_type, $event_id);

                if ($stmt_insert->execute()) {
                    echo 'success'; // Return success message if the insert is successful
                } else {
                    echo 'error'; // Return error message if the insert fails
                }

                $stmt_insert->close();
            } else {
                echo 'error'; // Return error if the prepare statement fails
            }
        }

        $stmt->close();
    }

    $conn->close();
}
?>
