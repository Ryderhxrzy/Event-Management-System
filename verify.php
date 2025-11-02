<?php
    session_start();
    require_once 'includes/config/db_connect.php';
    
    // Early redirect if no token
    if (!isset($_GET['token'])) {
        header('Location: register.php');
        exit;
    }

    try {
        $token = $_GET['token'];
        $currentTime = date('Y-m-d H:i:s');
    
        // Check token validity
        $stmt = $conn->prepare("SELECT * FROM user_account WHERE verification_token = ? AND token_expiry > ? AND verification_status = 'Pending'");
        $stmt->bind_param("ss", $token, $currentTime);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Begin transaction
            $conn->begin_transaction();
            
            try {
                // Update user verification status
                $stmt = $conn->prepare("UPDATE user_account SET verification_status = 'Pending', verification_token = NULL, token_expiry = NULL WHERE email = ?");
                $stmt->bind_param("s", $user['email']);
                $stmt->execute();
    
                // Store user data in session for information.php
                $_SESSION['registration_data'] = [
                    'email' => $user['email'],
                    'registration_type' => $user['registration_type']
                ];
    
                // Commit transaction
                $conn->commit();
    
                // Set success message
                $_SESSION['sweet_alert'] = [
                    'type' => 'success',
                    'title' => 'Email Verified',
                    'text' => 'Your email has been verified. Please complete your profile information.'
                ];
                
                header('Location: signup-success/complete_information.php');
                exit;
    
            } catch (Exception $e) {
                $conn->rollback();
                throw $e;
            }
        } else {
            $_SESSION['sweet_alert'] = [
                'type' => 'error',
                'title' => 'Invalid or Expired Token',
                'text' => 'The verification link is invalid or has expired. Please register again.'
            ];
            
            header('Location: register.php');
            exit;
        }
    
    } catch (Exception $e) {
        error_log("Verification Error: " . $e->getMessage());
        $_SESSION['sweet_alert'] = [
            'type' => 'error',
            'title' => 'Verification Failed',
            'text' => 'An error occurred during verification. Please try again.'
        ];
        
        header('Location: register.php');
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - BCP Event System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>
    <div class="container mt-5">
        <div class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Verifying your email...</p>
        </div>
    </div>
</body>
</html>