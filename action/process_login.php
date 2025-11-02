<?php
    session_start();
    require_once '../includes/config/db_connect.php';
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = trim($_POST['email']);
        $password_input = trim($_POST['password']);
    
        $stmt = $conn->prepare("SELECT user_id, password, user_type, verification_status, registration_type FROM user_account WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
    
            // If the user registered via Google
            if ($user['registration_type'] === 'Google') {
                $_SESSION['sweet_alert'] = [
                    'type' => 'info',
                    'title' => 'Google Account',
                    'text' => 'This email is linked with Google. Please log in using Google.'
                ];
                header("Location: ../login.php");
                exit;
            }
    
            // If registered via email, verify the password
            if (password_verify($password_input, $user['password'])) {
                if ($user['verification_status'] === 'Approved') {
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['user_email'] = $email;
                    $_SESSION['logged_in'] = true;
    
                    if ($user['user_type'] === 'Student') {
                        header('Location: ../user/home.php');
                    } else if ($user['user_type'] === 'Admin') {
                        header('Location: ../admin/manage-applications.php');
                    } else if ($user['user_type'] === 'Teacher') {
                        header('Location: ../faculty/home.php');
                    } else {
                        header('Location: dashboard.php');
                    }
                    exit;
                } elseif ($user['verification_status'] === 'Declined') {
                    $_SESSION['sweet_alert'] = [
                        'type' => 'error',
                        'title' => 'Account Declined',
                        'text' => 'Your account has been declined. Please contact support.'
                    ];
                    header("Location: ../login.php");
                    exit;
                } else {
                    $_SESSION['sweet_alert'] = [
                        'type' => 'warning',
                        'title' => 'Pending Approval',
                        'text' => 'Your account is pending approval.'
                    ];
                    header("Location: ../login.php");
                    exit;
                }
            } else {
                $_SESSION['sweet_alert'] = [
                    'type' => 'error',
                    'title' => 'Incorrect Password',
                    'text' => 'The password you entered is incorrect.'
                ];
                header("Location: ../login.php");
                exit;
            }
        } else {
            $_SESSION['sweet_alert'] = [
                'type' => 'error',
                'title' => 'Account Not Found',
                'text' => 'No account found with this email.'
            ];
            header("Location: ../login.php");
            exit;
        }
    }    
?>