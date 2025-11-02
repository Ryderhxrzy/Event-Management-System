<?php
session_start();
require_once '../../includes/config/db_connect.php';

if (!isset($_SESSION['registration_data']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

try {
    // Get form data and sanitize
    $email = $_SESSION['registration_data']['email'];
    $fullName = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
    $contactNumber = filter_input(INPUT_POST, 'contact_number', FILTER_SANITIZE_STRING);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
    $idNumber = filter_input(INPUT_POST, 'id_number', FILTER_SANITIZE_STRING);
    $course = filter_input(INPUT_POST, 'course', FILTER_SANITIZE_STRING);
    $yearLevel = filter_input(INPUT_POST, 'year_level', FILTER_SANITIZE_STRING);
    $section = filter_input(INPUT_POST, 'section', FILTER_SANITIZE_STRING);
    $userType = filter_input(INPUT_POST, 'user_type', FILTER_SANITIZE_STRING);

    // Create requirements directory if it doesn't exist
    $uploadDir = '../../user_requirements/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Handle ID Picture upload
    $idPictureName = '';
    if (isset($_FILES['id_picture']) && $_FILES['id_picture']['error'] === 0) {
        $extension = pathinfo($_FILES['id_picture']['name'], PATHINFO_EXTENSION);
        $idPictureName = $fullName . '_id.' . $extension;
        move_uploaded_file($_FILES['id_picture']['tmp_name'], $uploadDir . $idPictureName);
    }

    // Handle COR Picture upload
    $corPictureName = '';
    if (isset($_FILES['cor_picture']) && $_FILES['cor_picture']['error'] === 0) {
        $extension = pathinfo($_FILES['cor_picture']['name'], PATHINFO_EXTENSION);
        $corPictureName = $fullName . '_cor.' . $extension;
        move_uploaded_file($_FILES['cor_picture']['tmp_name'], $uploadDir . $corPictureName);
    }

    // Profile picture from Google
    $profilePicture = $_SESSION['registration_data']['profile_picture'];

    // Encrypt sensitive data
    $encryptionKey = "YsqnXk6q"; // Store this securely
    $encryptedAddress = openssl_encrypt($address, 'AES-256-CBC', $encryptionKey, 0, substr(md5($encryptionKey), 0, 16));
    $encryptedContact = openssl_encrypt($contactNumber, 'AES-256-CBC', $encryptionKey, 0, substr(md5($encryptionKey), 0, 16));
    $encryptedIdNumber = openssl_encrypt($idNumber, 'AES-256-CBC', $encryptionKey, 0, substr(md5($encryptionKey), 0, 16));
    $encryptedFullName = openssl_encrypt($fullName, 'AES-256-CBC', $encryptionKey, 0, substr(md5($encryptionKey), 0, 16));

    // Start transaction
    $conn->begin_transaction();

    // Insert into user_account
    $stmt = $conn->prepare("INSERT INTO user_account (email, registration_type, user_type, verification_status) VALUES (?, 'Google', ?, 'Pending')");
    $stmt->bind_param("ss", $email, $userType);
    $stmt->execute();

    // Insert into user_information
    $stmt = $conn->prepare("INSERT INTO user_information (email, full_name, contact_number, address, id_number, course, year_level, section, profile_picture, id_picture, cor_picture, user_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssss", 
        $email,
        $encryptedFullName,
        $encryptedContact,
        $encryptedAddress,
        $encryptedIdNumber,
        $course,
        $yearLevel,
        $section,
        $profilePicture,
        $idPictureName,
        $corPictureName,
        $userType
    );
    $stmt->execute();

    // Commit transaction
    $conn->commit();

    // Clear registration session data
    unset($_SESSION['registration_data']);

    // Set success message
    $_SESSION['sweet_alert'] = [
        'type' => 'success',
        'title' => 'Registration Complete',
        'text' => 'Your account is pending verification. Please wait for admin approval.'
    ];

    header('Location: ../../login.php');
    exit;

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();

    error_log("Registration Error: " . $e->getMessage());
    $_SESSION['sweet_alert'] = [
        'type' => 'error',
        'title' => 'Registration Failed',
        'text' => 'An error occurred during registration. Please try again.'
    ];

    header('Location: information.php');
    exit;
}