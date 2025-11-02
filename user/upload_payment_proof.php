<?php
session_start();
include_once('../includes/config/db_connect.php'); // Assuming you have a db_config.php for database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if file is uploaded and if event_id is provided
    if (isset($_FILES['file']) && isset($_POST['event_id']) && !empty($_POST['event_id'])) {
        $file = $_FILES['file'];
        $eventId = $_POST['event_id'];
        $email = $_POST['email'];

        // Check if there was an upload error
        if ($file['error'] === UPLOAD_ERR_OK) {
            // Generate a unique file name to avoid conflicts
            $fileName = uniqid() . '_' . basename($file['name']);
            $targetDir = 'payment/'; // The directory where you want to move the file
            $targetFile = $targetDir . $fileName;

            // Move the uploaded file to the desired directory
            if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                // Prepare SQL query to update the payment proof in the database
                $sql = "UPDATE event_participants SET payment_proof = ?, payment_type = ? WHERE email = ? AND event_id = ?";
                $stmt = $conn->prepare($sql);

                // Assume payment type is sent via POST or can be retrieved from some other source
                $paymentType = isset($_POST['payment_type']) ? $_POST['payment_type'] : 'Unknown'; // Default if not provided

                // Bind the parameters and execute the query
                $stmt->bind_param('sssi', $fileName, $paymentType, $email, $eventId);

                if ($stmt->execute()) {
                    echo json_encode(['success' => true, 'message' => 'Payment proof uploaded successfully!']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Database update failed.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Error with file upload.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'No file uploaded or event ID not provided.']);
    }
}
?>
