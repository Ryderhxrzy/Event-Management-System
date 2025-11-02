<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');

include_once('../includes/config/db_connect.php');

function decrypt($encryptedText, $key) {
    // Add detailed logging
    error_log('Starting decryption process');
    error_log('Input text: ' . $encryptedText);
    
    if (empty($encryptedText)) {
        error_log('Empty input text');
        return '';
    }

    $method = "AES-256-CBC";
    $iv = substr(md5($key), 0, 16);
    
    // Log decryption parameters
    error_log('Method: ' . $method);
    error_log('IV: ' . bin2hex($iv));
    
    $decrypted = openssl_decrypt($encryptedText, $method, $key, 0, $iv);
    
    if ($decrypted === false) {
        error_log('Decryption failed. OpenSSL error: ' . openssl_error_string());
        return '';
    }
    
    error_log('Decryption successful. Result: ' . $decrypted);
    return $decrypted;
}

if (isset($_POST['userId'])) {
    $userId = $_POST['userId'];
    $decryption_key = "YsqnXk6q";
    
    try {
        $query = "SELECT ua.registration_type, ua.verification_status, ua.email,
                ui.full_name, ui.contact_number, ui.address, ui.id_number,
                ui.course, ui.year_level, ui.section, ui.id_picture, ui.cor_picture
                FROM user_account ua
                LEFT JOIN user_information ui ON ua.email = ui.email
                WHERE ua.user_id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            try {
                error_log('Raw data from DB:');
                error_log('Contact: ' . $row['contact_number']);
                

                $decryptedData = [
                    'registration_type' => $row['registration_type'],
                    'verification_status' => $row['verification_status'],
                    'email' => $row['email'],
                    'fullname' => decrypt($row['full_name'], $decryption_key),
                    'contact_number' => $row['contact_number'], // Use decrypted value directly
                    'address' => decrypt($row['address'], $decryption_key),
                    'id_number' => decrypt($row['id_number'], $decryption_key),
                    'course' => $row['course'],
                    'year_level' => $row['year_level'],
                    'section' => $row['section'],
                    'id_picture' => $row['id_picture'],
                    'cor_picture' => $row['cor_picture']
                ];
            
                // Debug logging
                error_log('Contact in decryptedData: ' . $decryptedData['contact_number']);
                
                echo json_encode($decryptedData);
                exit;
            } catch (Exception $e) {
                error_log('Decryption error: ' . $e->getMessage());
                error_log('Stack trace: ' . $e->getTraceAsString());
                http_response_code(500);
                echo json_encode(['error' => 'Failed to decrypt data']);
                exit;
            }
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
            exit;
        }
    } catch (Exception $e) {
        error_log('Database error: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
        exit;
    }
}