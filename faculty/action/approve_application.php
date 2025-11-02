<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once('../../includes/config/db_connect.php');
require '../../php mailer/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

try {
    // Validate input
    if (!isset($_POST['userId']) || !isset($_POST['adminMessage'])) {
        throw new Exception('Missing required parameters');
    }

    $userId = intval($_POST['userId']);
    $adminMessage = trim($_POST['adminMessage']);

    // Start transaction
    $conn->begin_transaction();

    try {
        // Get user email
        $stmt = $conn->prepare("SELECT email FROM user_account WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!$user) {
            throw new Exception('User not found');
        }

        // Update verification status with prepared statement
        $updateStmt = $conn->prepare("UPDATE user_account SET verification_status = 'Approved', verification_status_message = ? WHERE user_id = ?");
        $updateStmt->bind_param("si", $adminMessage, $userId);
        $updateStmt->execute();

        // Send email
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'jhayrcervantes0981@gmail.com';
        $mail->Password = 'npximqfzrmxgoqva';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->setFrom('jhayrcervantes0981@gmail.com', 'BCP Event System');
        $mail->addAddress($user['email']);
        $mail->isHTML(true);
        $mail->Subject = 'Application Approved - BCP Event System';
        
        // Email template
        $mail->Body = "
        <div style='max-width: 600px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif; background-color: #f8f9fa; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>
            <div style='text-align: center; padding: 20px; background: white; border-radius: 8px; margin-bottom: 20px;'>
                <img src='https://bcp.edu.ph/img/bcp-logo.png' alt='BCP Logo' style='max-width: 150px; margin-bottom: 15px;'>
                <h2 style='color: #2a136b; margin: 0; padding: 10px 0; font-size: 24px;'>Application Approved!</h2>
            </div>
            
            <div style='background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;'>
                <p style='color: #444; font-size: 16px;'>Dear Student,</p>
                <p style='color: #444; font-size: 16px;'>Your application for the BCP Event System has been approved!</p>
                
                <div style='background: #f8f9fa; padding: 15px; border-radius: 6px; margin-top: 20px;'>
                    <p style='color: #666; font-size: 14px; margin: 0 0 5px 0;'>Message from Admin:</p>
                    <p style='color: #444; font-size: 16px; margin: 0;'>" . htmlspecialchars($adminMessage) . "</p>
                </div>
                
                <p style='color: #444; font-size: 16px; margin-top: 20px;'>You can now log in to the system and access all features.</p>

                <div style='text-align: center; margin: 30px 0;'>
                    <a href='http://localhost/bcp_event_system/login.php' 
                        style='
                            background: linear-gradient(135deg, rgb(42,19,107) 0%, rgb(4,147,220) 50%, rgb(42,19,107) 100%);
                            color: white;
                            padding: 12px 30px;
                            text-decoration: none;
                            border-radius: 8px;
                            font-weight: bold;
                            display: inline-block;
                            border: none;
                            transition: all 0.3s ease;
                            background-size: 200% auto;
                            font-size: 16px;
                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                        '>
                        Go to Login
                    </a>
                </div>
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
            'message' => 'Application approved successfully'
        ]);

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        throw $e;
    }

} catch (Exception $e) {
    error_log('Approval Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to approve application: ' . $e->getMessage()
    ]);
}
?>