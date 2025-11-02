<?php
session_start();

// Get JSON data
$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);

if ($data && isset($data['email'])) {
    // Store only email and registration type in session
    $_SESSION['registration_data'] = [
        'email' => $data['email']
    ];
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>