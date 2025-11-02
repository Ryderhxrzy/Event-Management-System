<?php
// Prevent any unwanted output
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Start output buffering
ob_start();

session_start();
require_once '../includes/config/db_connect.php';
require_once '../php mailer/vendor/autoload.php';

date_default_timezone_set('Asia/Manila');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Clear any existing output and set JSON header
ob_clean();
header('Content-Type: application/json');

try {
    // Get and validate JSON data
    $jsonData = file_get_contents('php://input');
    $data = json_decode($jsonData, true);

    if (!$data || !isset($data['email']) || !isset($data['password'])) {
        throw new Exception('Invalid or missing data');
    }

    // Sanitize inputs
    $email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
    $password = $data['password'];

    // Check if email already exists
    $stmt = $conn->prepare("SELECT user_id FROM user_account WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['sweet_alert'] = [
            'type' => 'error',
            'title' => 'Registration Failed',
            'text' => 'Email already registered. Please login instead.'
        ];
        
        echo json_encode([
            'success' => false,
            'message' => 'Email already registered. Please login instead.'
        ]);
        exit;
    }

    // Generate verification token
    $verificationToken = bin2hex(random_bytes(32));
    $tokenExpiry = date('Y-m-d H:i:s', strtotime('+24 hours'));
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Begin transaction
    $conn->begin_transaction();

    try {
        // Insert into user_account
        $stmt = $conn->prepare("INSERT INTO user_account (email, password, registration_type, verification_token, token_expiry, verification_status) VALUES (?, ?, 'Email', ?, ?, 'Pending')");
        $stmt->bind_param("ssss", $email, $hashedPassword, $verificationToken, $tokenExpiry);
        $stmt->execute();

        // Send verification email
        $mail = new PHPMailer(exceptions: true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'jhayrcervantes0981@gmail.com';
        $mail->Password = 'pxkpxcrmgnnrfydy';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('jhayrcervantes0981@gmail.com', 'BCP Event System');
        $mail->addAddress($email);

        // Content
        $verificationLink = "http://localhost/event management system/verify.php?token=" . $verificationToken;
        
        $mail->isHTML(true);
        $mail->Subject = 'Complete Your Registration - BCP Event System';
        
        // Email template
        $mail->Body = "
        <div style='
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        '>
            <div style='
                text-align: center;
                padding: 20px;
                background: white;
                border-radius: 8px;
                margin-bottom: 20px;
            '>
                <img src='https://bcp.edu.ph/img/bcp-logo.png' alt='BCP Logo' style='max-width: 150px; margin-bottom: 15px;'>
                <h2 style='color: #2a136b; margin: 0; padding: 10px 0; font-size: 24px;'>Welcome to BCP Event System!</h2>
            </div>
            
            <div style='background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;'>
                <p style='color: #444; font-size: 16px;'>Dear User,</p>
                <p style='color: #444; font-size: 16px;'>Thank you for registering. Please click the button below to complete your registration:</p>
                
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='{$verificationLink}' 
                    style='
                        background: linear-gradient(135deg, rgb(42,19,107) 0%, rgb(4,147,220) 50%, rgb(42,19,107) 100%);
                        color: white;
                        padding: 12px 24px;
                        text-decoration: none;
                        border-radius: 8px;
                        font-weight: 500;
                        display: inline-block;
                        border: none;
                        transition: all 0.3s ease;
                        background-size: 200% auto;
                        font-size: 16px;
                    '>
                        Verify Email
                    </a>
                </div>
                
                <div style='background: #f8f9fa; padding: 15px; border-radius: 6px; margin-top: 20px;'>
                    <p style='color: #666; font-size: 14px; margin: 0 0 5px 0;'>Or copy and paste this link in your browser:</p>
                    <p style='color: #0066cc; font-size: 14px; margin: 0; word-break: break-all;'>{$verificationLink}</p>
                </div>
                
                <p style='color: #666; font-size: 14px; margin-top: 20px;'>This link will expire in 24 hours.</p>
            </div>
            
            <div style='text-align: center; padding-top: 20px; border-top: 1px solid #e9ecef;'>
                <p style='color: #666; font-size: 14px; margin: 0;'>Best regards,<br>BCP Event System Team</p>
            </div>
        </div>";

        $mail->send();
        
        // Commit transaction
        $conn->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Registration successful. Please check your email to verify your account.'
        ]);

    } catch (Exception $e) {
        $conn->rollback();
        error_log("Mail Error: " . $mail->ErrorInfo);
        throw new Exception('Failed to send verification email.');
    }

} catch (Exception $e) {
    error_log("Registration Error: " . $e->getMessage());
    
    $_SESSION['sweet_alert'] = [
        'type' => 'error',
        'title' => 'Registration Failed',
        'text' => $e->getMessage()
    ];

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

// End output buffering
ob_end_flush();