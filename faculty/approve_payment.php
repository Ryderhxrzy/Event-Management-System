<?php
include_once('../includes/config/db_connect.php');
include_once('../qr_code/vendor/autoload.php'); // Include QR Code Library

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\Result\PngResult;
use Endroid\QrCode\Logo\Logo;

// Get the data from the AJAX request
$userId = $_POST['userId'];
$adminMessage = mysqli_real_escape_string($conn, $_POST['adminMessage']); // Escape special characters

// Get the participant's data based on user ID
$query = "SELECT email, event_id, payment_type FROM event_participants WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$participant = $result->fetch_assoc();

if (!$participant) {
    echo json_encode(['success' => false, 'message' => 'Participant not found']);
    exit;
}

// Generate QR code data
$qrData = "Email: " . $participant['email'] . "\n" . 
          "Event ID: " . $participant['event_id'] . "\n" . 
          "Status: Paid\n" . 
          "Payment Type: " . $participant['payment_type'] . "\n" . 
          "Payment Status: Verified";

// Ensure the 'qrcodes/' directory exists and has write permissions
$qrCodeDir = 'qrcodes/';
if (!file_exists($qrCodeDir)) {
    mkdir($qrCodeDir, 0777, true); // Create the directory if it doesn't exist
}

$qrCodeFileName = uniqid() . '.png'; // Generate a unique filename
$qrCodePath = $qrCodeDir . $qrCodeFileName; // Full path for storage
$qrCodeRelativePath = $qrCodeFileName; // Relative path for database

try {
    // Create QR code instance
    $qrCode = new QrCode($qrData);
    $qrCode->setSize(300);
    $qrCode->setMargin(10);

    // Add logo
    $logoPath = '../assets/image/bcp.png'; // Path to your logo
    $logo = Logo::create($logoPath)->setResizeToWidth(50); // Adjust logo size

    // Create writer and write QR code with logo
    $writer = new PngWriter();
    $result = $writer->write($qrCode, $logo); // Include the logo in the QR code
    $result->saveToFile($qrCodePath);

    // Update the payment status in event_participants table
    $updateQuery = "UPDATE event_participants SET 
                    status = 'Paid', 
                    payment_status = 'Verified', 
                    payment_status_message = ?, 
                    qr_code = ? 
                    WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param('ssi', $adminMessage, $qrCodeRelativePath, $userId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Payment approved and QR code generated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update payment status']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error generating QR code: ' . $e->getMessage()]);
}
?>