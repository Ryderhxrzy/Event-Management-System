<?php
session_start();
require_once 'google_login/vendor/autoload.php';

    try {
    $clientID = '959143095111-rr0adk31dd4ioj51d7l49jhmjge677k4.apps.googleusercontent.com';
    $clientSecret = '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';
    $redirectUri = 'http://localhost/bcp_event_system/register.php';
    
    $client = new Google_Client();
    $client->setClientId($clientID);
    $client->setClientSecret($clientSecret);
    $client->setRedirectUri($redirectUri);
    $client->addScope("email");
    $client->addScope("profile");
    $client->setState('register');

    if (isset($_GET['code'])) {
        try {
            $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
            $client->setAccessToken($token['access_token']);
            
            $google_oauth = new Google_Service_Oauth2($client);
            $google_account_info = $google_oauth->userinfo->get();
            
            // Include database connection
            require_once 'includes/config/db_connect.php';
    
            // Check if email already exists
            $stmt = $conn->prepare("SELECT user_id FROM user_account WHERE email = ?");
            $stmt->bind_param("s", $google_account_info->email);
            $stmt->execute();
            $result = $stmt->get_result();
    
            if ($result->num_rows == 0) {
                // Store registration data in session only
                $_SESSION['registration_data'] = [
                    'email' => $google_account_info->email,
                    'fullname' => $google_account_info->name,
                    'profile_picture' => $google_account_info->picture
                ];

                $_SESSION['sweet_alert'] = [
                    'type' => 'success',
                    'title' => 'Google Sign Up Successful',
                    'text' => 'Please complete your profile information.'
                ];
                
                header('Location: signup-success/information.php');
                exit;
            } else {
                $_SESSION['sweet_alert'] = [
                    'type' => 'error',
                    'title' => 'Registration Failed',
                    'text' => 'This email is already registered. Please login instead.'
                ];
                header('Location: login.php');
                exit;
            }
        } catch(Exception $e) {
            error_log('Google OAuth Error: ' . $e->getMessage());
            $_SESSION['sweet_alert'] = [
                'type' => 'error',
                'title' => 'Registration Error',
                'text' => 'An error occurred during registration. Please try again.'
            ];
            header('Location: register.php');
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
    <title>BCP Event System - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="page-transition" style="transform: translateX(-100%)"></div>
    <div class="main-container">
        <div class="auth-box">
            <!-- Left side - Forms Container -->
            <div class="form-side">
                <div class="forms-container">
                    <!-- Sign Up Form -->
                    <div class="form-section signup-form active">
                        <h2 class="text-center mb-4">Create Account</h2>
                        <form action="action/process_signup.php" method="POST">
                            <div class="mb-3">
                                <label for="signup-email" class="form-label">Email <span class="asterisk">*</span></label>
                                <input type="email" class="form-control" id="signup-email" name="email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="signup-password" class="form-label">Password <span class="asterisk">*</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="signup-password" name="password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggleSignupPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="password-requirements small mt-2">
                                    <div class="requirement" data-requirement="length">
                                        <i class="fas fa-times text-danger"></i>
                                        <i class="fas fa-check text-success d-none"></i>
                                        At least 8 characters
                                    </div>
                                    <div class="requirement" data-requirement="uppercase">
                                        <i class="fas fa-times text-danger"></i>
                                        <i class="fas fa-check text-success d-none"></i>
                                        At least 1 uppercase letter
                                    </div>
                                    <div class="requirement" data-requirement="number">
                                        <i class="fas fa-times text-danger"></i>
                                        <i class="fas fa-check text-success d-none"></i>
                                        At least 1 number
                                    </div>
                                    <div class="requirement" data-requirement="special">
                                        <i class="fas fa-times text-danger"></i>
                                        <i class="fas fa-check text-success d-none"></i>
                                        At least 1 special character
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Sign Up</button>
                        </form>

                        <div class="mt-3 text-center">
                            <p class="mb-0">Already have an account? <a href="login.php" class="text-decoration-none toggle-form" data-form="login">Login</a></p>
                        </div>

                        <div class="separator mt-4">
                            <span class="px-2 bg-white">or</span>
                        </div>

                        <div class="mt-3">
                            <?php $client->setState('register'); ?>
                            <a href="<?php echo $client->createAuthUrl(); ?>" class="btn google-btn w-100">
                                <img src="https://www.google.com/favicon.ico" alt="Google" width="20" class="me-2">
                                Sign up with Google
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

    <script>
        const passwordInput = document.getElementById('signup-password');
        const form = document.querySelector('form');
        const requirements = document.querySelector('.password-requirements');

        const validationRules = {
            length: { 
                regex: /.{8,}/, 
                text: 'At least 8 characters'
            },
            uppercase: { 
                regex: /[A-Z]/, 
                text: 'At least 1 uppercase letter'
            },
            number: { 
                regex: /[0-9]/, 
                text: 'At least 1 number'
            },
            special: { 
                regex: /[^A-Za-z0-9]/, 
                text: 'At least 1 special character'
            }
        };

        // Remove the focus and click event listeners
        // Only keep the real-time validation
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let validCount = 0;

            Object.keys(validationRules).forEach(rule => {
                const isValid = validationRules[rule].regex.test(password);
                const requirement = document.querySelector(`.requirement[data-requirement="${rule}"]`);
                const crossIcon = requirement.querySelector('.fa-times');
                const checkIcon = requirement.querySelector('.fa-check');

                if (isValid) {
                    validCount++;
                    requirement.classList.add('valid');
                    crossIcon.classList.add('d-none');
                    checkIcon.classList.remove('d-none');
                } else {
                    requirement.classList.remove('valid');
                    crossIcon.classList.remove('d-none');
                    checkIcon.classList.add('d-none');
                }
            });

            // Update input border
            passwordInput.classList.remove('is-valid', 'is-invalid');
            if (password.length > 0) { // Only show validation state if there's input
                passwordInput.classList.add(validCount === 4 ? 'is-valid' : 'is-invalid');
            }
        });

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitButton = this.querySelector('button[type="submit"]');
            const email = document.getElementById('signup-email').value;
            const password = passwordInput.value;

            // Email validation
            if (!email || !email.includes('@')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Email',
                    text: 'Please enter a valid email address.',
                    customClass: {
                            confirmButtonColor: 'btn-primary'
                        }
                });
                return;
            }

            // Password validation
            let validCount = 0;
            Object.keys(validationRules).forEach(rule => {
                if (validationRules[rule].regex.test(password)) {
                    validCount++;
                }
            });

            if (validCount !== 4) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Password',
                    text: 'Please ensure all password requirements are met.',
                    customClass: {
                            confirmButtonColor: 'btn-primary'
                        }
                });
                return;
            }

            // Disable button and show loading state
            submitButton.disabled = true;
            submitButton.innerHTML = `
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Processing...
            `;

            // Prepare form data
            const formData = {
                email: email,
                password: password,
                registration_type: 'Email'
            };

            // Send form data
            fetch('action/process_signup.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                // Reset button state
                submitButton.disabled = false;
                submitButton.innerHTML = 'Sign Up';

                if (data.success) {
                    // Store only email in registration data session
                    fetch('set_registration_session.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            email: formData.email
                        })
                    });

                    Swal.fire({
                        icon: 'success',
                        title: 'Registration Success!',
                        html: `
                            <div class="text-center">
                                <div class="mb-3">
                                    <i class="fas fa-envelope-open-text fa-3x text-success"></i>
                                </div>
                                <p>We've sent a verification link to:</p>
                                <p class="fw-bold">${formData.email}</p>
                                <p class="mt-3">Please check your email to complete the registration process.</p>
                                <small class="text-muted">Don't forget to check your spam folder.</small>
                            </div>
                        `,
                        showCloseButton: false,
                        allowOutsideClick: false,
                        confirmButtonText: 'Got it!',
                        confirmButtonColor: 'rgb(17, 70, 119)'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'login.php';
                        }
                    });
                } else {
                    throw new Error(data.message || 'Registration failed');
                }
            })
            .catch(error => {
                // Reset button state
                submitButton.disabled = false;
                submitButton.innerHTML = 'Sign Up';

                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Registration Failed',
                    text: error.message || 'An error occurred during registration. Please try again.',
                    customClass: {
                            confirmButtonColor: 'btn-primary'
                        }
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const transition = document.querySelector('.page-transition');
            
            // Initial state
            transition.style.transform = 'translateX(-100%)';
            
            // Animate out
            requestAnimationFrame(() => {
                transition.style.transform = 'translateX(-100%)';
                transition.style.transition = 'transform 0.5s ease-in-out';
            });
        });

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

        setupPasswordToggle('toggleSignupPassword', 'signup-password');
    </script>
</body>
</html>