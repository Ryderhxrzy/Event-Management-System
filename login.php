<?php
session_start();
require_once 'google_login/vendor/autoload.php';

// Google OAuth Configuration
try {
    $clientID = '959143095111-rr0adk31dd4ioj51d7l49jhmjge677k4.apps.googleusercontent.com';
    $clientSecret = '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';
    $redirectUri = 'http://localhost/bcp_event_system/login.php';

    $client = new Google_Client();
    $client->setClientId($clientID);
    $client->setClientSecret($clientSecret);
    $client->setRedirectUri($redirectUri);
    $client->addScope("email");
    $client->addScope("profile");
    $client->setState('login');

    if (isset($_GET['code'])) {
        try {
            $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
            $client->setAccessToken($token['access_token']);
            
            $google_oauth = new Google_Service_Oauth2($client);
            $google_account_info = $google_oauth->userinfo->get();
            
            // Include database connection
            require_once 'includes/config/db_connect.php';
    
            // Check if user exists and is verified
            $stmt = $conn->prepare("SELECT user_id, verification_status, user_type FROM user_account WHERE email = ? AND registration_type = 'Google'");
            $stmt->bind_param("s", $google_account_info->email);
            $stmt->execute();
            $result = $stmt->get_result();
    
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                
                // Check verification status
                if ($user['verification_status'] === 'Approved') {
                    // Set session variables
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['user_email'] = $google_account_info->email;
                    $_SESSION['user_name'] = $google_account_info->name;
                    $_SESSION['profile_picture'] = $google_account_info->picture;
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
                } else if ($user['verification_status'] === 'Declined') {
                    $_SESSION['registration_data'] = [
                        'email' => $google_account_info->email
                    ];

                    $_SESSION['sweet_alert'] = [
                        'type' => 'error',
                        'title' => 'Account Declined',
                        'text' => 'Your account has been declined. Please contact support for more information.'
                    ];
                    header('Location: signup-success/complete_information.php');
                    exit;
                } else {
                    $_SESSION['sweet_alert'] = [
                        'type' => 'warning',
                        'title' => 'Account Pending',
                        'text' => 'Your account is pending approval. Please wait for administrator verification.'
                    ];
                    header('Location: login.php');
                    exit;
                }
            } else {
                $_SESSION['sweet_alert'] = [
                    'type' => 'error',
                    'title' => 'Account Not Found',
                    'text' => 'No account found with this Google email. Please register first.'
                ];
                header('Location: login.php');
                exit;
            }
        } catch(Exception $e) {
            error_log('Google OAuth Error: ' . $e->getMessage());
            $_SESSION['sweet_alert'] = [
                'type' => 'error',
                'title' => 'Authentication Error',
                'text' => 'An error occurred during authentication. Please try again.'
            ];
            header('Location: login.php');
            exit;
        }
    }
} catch(Exception $e) {
    error_log('Google OAuth Error: ' . $e->getMessage());
    $error_message = "An error occurred during authentication. Please try again.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BCP Event System - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="page-transition"></div>
    <div class="main-container">
        <div class="auth-box">
            <!-- Left side - Forms Container -->
            <div class="form-side">
                <div class="forms-container">
                    <!-- Login Form -->
                    <div class="form-section login-form active">
                        <h2 class="text-center mb-4">Welcome Back</h2>
                        
                        <?php if(isset($error_message)): ?>
                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                        <?php endif; ?>

                        <form action="action/process_login.php" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="asterisk">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password <span class="asterisk">*</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Your Password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">Remember me</label>
                                </div>
                                <a href="forgot_password.php" class="text-decoration-none">Forgot Password?</a>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>

                        <div class="mt-3 text-center">
                            <p class="mb-0">Don't have an account? <a href="register.php" class="text-decoration-none toggle-form" data-form="signup">Register</a></p>
                        </div>

                        <div class="separator mt-4">
                            <span class="px-2 bg-white">or</span>
                        </div>

                        <div class="mt-3">
                            <a href="<?php echo $client->createAuthUrl(); ?>" class="btn google-btn w-100">
                                <img src="https://www.google.com/favicon.ico" alt="Google" width="20" class="me-2">
                                Sign in with Google
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right side - Image -->
            <div class="image-side">
                <div class="image-overlay">
                    <img src="assets/image/bcp.png" alt="BCP Event System">
                    <h1>BCP Event System</h1>
                    <p>Manage your events with ease</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if(isset($_SESSION['sweet_alert'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: '<?php echo $_SESSION['sweet_alert']['type']; ?>',
                title: '<?php echo $_SESSION['sweet_alert']['title']; ?>',
                text: '<?php echo $_SESSION['sweet_alert']['text']; ?>',
                showConfirmButton: true,
                confirmButtonColor: 'rgb(17, 70, 119)',
                allowOutsideClick: false,
                customClass: {
                    popup: 'animated fadeInDown'
                }
            }).then((result) => {
                <?php if(isset($_SESSION['sweet_alert']['redirect'])): ?>
                if (result.isConfirmed) {
                    window.location.href = '<?php echo $_SESSION['sweet_alert']['redirect']; ?>';
                }
                <?php endif; ?>
            });
        });
    </script>
    <?php 
        unset($_SESSION['sweet_alert']);
    endif; 
    ?>
    <script>
        // Password toggle functionality
        function setupPasswordToggle(buttonId, inputId) {
            document.getElementById(buttonId).addEventListener('click', function() {
                const password = document.getElementById(inputId);
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        }

        document.querySelector('a[href="register.php"]').addEventListener('click', function(e) {
            e.preventDefault();
            const target = this.getAttribute('href');
            const transition = document.querySelector('.page-transition');
            const content = document.querySelector('.main-container');

            // Animate transition layer
            transition.style.transform = 'translateX(0)';
            transition.style.transition = 'transform 0.5s ease-in-out';

            // Fade out content
            content.classList.add('fade-out');

            // Navigate to new page after animation
            setTimeout(() => {
                window.location.href = target;
            }, 500);
        });

        // Setup password toggles
        setupPasswordToggle('togglePassword', 'password');
    </script>
</body>
</html>