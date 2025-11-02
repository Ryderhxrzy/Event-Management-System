<?php
session_start();

// Redirect if no registration data
if (!isset($_SESSION['registration_data'])) {
    header('Location: login.php');
    exit;
}

$user_data = $_SESSION['registration_data'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Success - BCP Event System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-5">
                        <img src="<?php echo htmlspecialchars($user_data['profile_picture']); ?>" 
                             alt="Profile Picture" 
                             class="rounded-circle mb-4"
                             style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #fff; box-shadow: 0 0 15px rgba(0,0,0,0.1);">
                        
                        <h1 class="display-6 mb-4">Registration Successful!</h1>
                        
                        <div class="table-responsive mb-4">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>Full Name:</th>
                                        <td><?php echo htmlspecialchars($user_data['fullname']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td><?php echo htmlspecialchars($user_data['email']); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <p class="text-muted mb-4">
                            Your account has been created successfully.<br>
                            Please wait for administrator approval.
                        </p>

                        <a href="login.php" class="btn btn-primary">Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    // Clear the registration data from session
    unset($_SESSION['registration_data']);
    ?>
</body>
</html>