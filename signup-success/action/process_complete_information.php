<?php
session_start();
require_once '../../includes/config/db_connect.php';

// Verify session and request method
if (!isset($_SESSION['registration_data']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['sweet_alert'] = [
        'type' => 'error',
        'title' => 'Invalid Request',
        'text' => 'Please complete the registration process properly.'
    ];
    header('Location: ../register.php');
    exit;
}

// Function to validate image uploads
function validateImage($file) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Invalid file type. Only JPG, PNG and GIF are allowed.');
    }

    if ($file['size'] > $maxSize) {
        throw new Exception('File is too large. Maximum size is 5MB.');
    }

    return true;
}

// Function to encrypt sensitive data
function encryptData($data, $key) {
    if (empty($data)) return '';
    $iv = substr(md5($key), 0, 16);
    $encrypted = openssl_encrypt((string)$data, 'AES-256-CBC', $key, 0, $iv);
    error_log("Encrypting data: " . substr($data, 0, 4) . "... Result: " . substr($encrypted, 0, 10) . "...");
    return $encrypted;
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

    // Validate required fields
    $required_fields = ['full_name', 'contact_number', 'address', 'id_number', 'course', 'year_level', 'section', 'user_type'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("All fields are required. Please fill in " . str_replace('_', ' ', $field));
        }
    }

    if (!preg_match('/^[0-9]{11}$/', $contactNumber)) {
        throw new Exception('Contact number must be 11 digits');
    }

    // Create directories if they don't exist
    $requirementsDir = '../../user_requirements/';
    $profilesDir = '../../user_profiles/';
    foreach ([$requirementsDir, $profilesDir] as $dir) {
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }
    }

    // Handle file uploads
    $profilePictureName = '';
    $idPictureName = '';
    $corPictureName = '';

    // Handle Profile Picture
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
        validateImage($_FILES['profile_picture']);
        $extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $profilePictureName = $email . '_profile.' . $extension;
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profilesDir . $profilePictureName);
    }

    // Handle ID Picture
    if (isset($_FILES['id_picture']) && $_FILES['id_picture']['error'] === 0) {
        validateImage($_FILES['id_picture']);
        $extension = pathinfo($_FILES['id_picture']['name'], PATHINFO_EXTENSION);
        $idPictureName = $email . '_id.' . $extension;
        move_uploaded_file($_FILES['id_picture']['tmp_name'], $requirementsDir . $idPictureName);
    }

    // Handle COR Picture
    if (isset($_FILES['cor_picture']) && $_FILES['cor_picture']['error'] === 0) {
        validateImage($_FILES['cor_picture']);
        $extension = pathinfo($_FILES['cor_picture']['name'], PATHINFO_EXTENSION);
        $corPictureName = $email . '_cor.' . $extension;
        move_uploaded_file($_FILES['cor_picture']['tmp_name'], $requirementsDir . $corPictureName);
    }

    // Encrypt sensitive data with logging
    $encryptionKey = "YsqnXk6q";
    error_log("Starting data encryption...");
    
    $encryptedFullName = encryptData($fullName, $encryptionKey);
    $encryptedAddress = encryptData($address, $encryptionKey);
    $encryptedIdNumber = encryptData($idNumber, $encryptionKey);

    // Start transaction
    $conn->begin_transaction();

    try {
        // Update user_account
        $stmt = $conn->prepare("UPDATE user_account SET user_type = ? WHERE email = ?");
        $stmt->bind_param("ss", $userType, $email);
        $stmt->execute();
        
        // Insert user_information
        $stmt = $conn->prepare("INSERT INTO user_information (email, full_name, contact_number, address, id_number, course, year_level, section, profile_picture, id_picture, cor_picture, user_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssssss", 
            $email,
            $encryptedFullName,
            $contactNumber,
            $encryptedAddress,
            $encryptedIdNumber,
            $course,
            $yearLevel,
            $section,
            $profilePictureName,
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
        // Rollback transaction
        $conn->rollback();

        // Delete uploaded files if they exist
        foreach ([$profilePictureName, $idPictureName, $corPictureName] as $file) {
            if (!empty($file)) {
                @unlink($profilesDir . $file);
                @unlink($requirementsDir . $file);
            }
        }

        throw new Exception("Database Error: " . $e->getMessage());
    }

} catch (Exception $e) {
    error_log("Registration Error: " . $e->getMessage());
    $_SESSION['sweet_alert'] = [
        'type' => 'error',
        'title' => 'Registration Failed',
        'text' => $e->getMessage()
    ];

    header('Location: ../complete_information.php');
    exit;
}
?>