<?php
session_start();

require_once '../includes/config/db_connect.php';

// Check if registration data exists
if (!isset($_SESSION['registration_data'])) {
    header('Location: ../register.php');
    exit;
}

$userData = $_SESSION['registration_data'];

$coursesQuery = "SELECT course_id, course_code, course_name FROM courses ORDER BY course_code";
$coursesResult = $conn->query($coursesQuery);

// Fetch year levels
$yearLevelsQuery = "SELECT year_id, year_name FROM year_levels ORDER BY year_id";
$yearLevelsResult = $conn->query($yearLevelsQuery);

// Fetch sections
$sectionsQuery = "SELECT section_id, section_number FROM sections ORDER BY section_number";
$sectionsResult = $conn->query($sectionsQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Profile - BCP Event System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .form-select {
    background-color: #fff;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    padding: 0.375rem 2.25rem 0.375rem 0.75rem;
    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
}

.form-select:focus {
    border-color: #86b7fe;
    outline: 0;
    box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25);
}

.form-select:disabled {
    background-color: #e9ecef;
}

.is-valid {
        border: 2px solid #28a745;
    }

    .is-invalid {
        border: 2px solid #dc3545;
    }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="text-center mb-4">Complete Your Profile</h2>
        
        <form action="action/process_information.php" method="POST" enctype="multipart/form-data">
            <!-- Profile Picture Section -->
            <div class="text-center mb-4">
                <div class="profile-picture-container">
                    <?php if (isset($userData['profile_picture']) && !empty($userData['profile_picture'])): ?>
                        <img src="<?php echo $userData['profile_picture']; ?>" alt="Profile Picture" class="profile-picture" id="profilePreview">
                    <?php else: ?>
                        <img src="../assets/images/default_profile.jpg" alt="Default Profile Picture" class="profile-picture" id="profilePreview">
                        <i class="fas fa-user default-profile-icon"></i>
                    <?php endif; ?>
                    <input type="file" class="d-none" id="profilePicture" name="profile_picture" accept="image/*">
                </div>
                <button type="button" class="btn btn-sm btn-primary mt-2" onclick="document.getElementById('profilePicture').click()">
                    <i class="fas fa-camera me-1"></i> Change Profile Picture
                </button>
            </div>

            <div class="row">
                <!-- Basic Information -->
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-header">Basic Information</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Full Name <span class="asterisk">*</span></label>
                                <input type="text" 
                                    class="form-control" 
                                    name="full_name" 
                                    value="<?php echo isset($userData['fullname']) ? htmlspecialchars($userData['fullname']) : ''; ?>" 
                                    required>                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email <span class="asterisk">*</span></label>
                                <input type="email" class="form-control" value="<?php echo $userData['email']; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contact Number <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="contactNumber" name="contact_number" maxlength="11" required>
                                <span class="asterisk">ex. 09123456789</span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address <span class="asterisk">*</span></label>
                                <textarea class="form-control" name="address" rows="3" required></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Academic Information -->
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-header">Academic Information</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">User Type <span class="asterisk">*</span></label>
                                <select class="form-control" name="user_type" id="userType" required>
                                    <option value="" disabled>Select Type</option>
                                    <option value="Student">Student</option>
                                    <option value="Teacher">Teacher</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" id="idLabel">Student Number <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="idNumber" name="id_number" maxlength="9" required>
                                <span class="asterisk">ex. 123456789</span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Course <span class="asterisk">*</span></label>
                                <select class="form-control" name="course" required>
                                    <option value="">Select Course</option>
                                    <?php while($course = $coursesResult->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($course['course_code']); ?>" 
                                                data-course-id="<?php echo htmlspecialchars($course['course_id']); ?>">
                                            <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="row">
                                <!-- Year Level Dropdown -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Year Level <span class="asterisk">*</span></label>
                                    <select class="form-control" name="year_level" required>
                                        <option value="">Select Year Level</option>
                                        <?php while($year = $yearLevelsResult->fetch_assoc()): ?>
                                            <option value="<?php echo htmlspecialchars($year['year_name']); ?>"
                                                    data-year-id="<?php echo htmlspecialchars($year['year_id']); ?>">
                                                <?php echo htmlspecialchars($year['year_name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <!-- Section Dropdown -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Section <span class="asterisk">*</span></label>
                                    <select class="form-control" name="section" required>
                                        <option value="">Select Section</option>
                                        <?php while($section = $sectionsResult->fetch_assoc()): ?>
                                            <option value="<?php echo htmlspecialchars($section['section_number']); ?>"
                                                    data-section-id="<?php echo htmlspecialchars($section['section_id']); ?>">
                                                <?php echo htmlspecialchars($section['section_number']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Document Uploads -->
                <div class="col-12 mb-3">
                    <div class="card">
                        <div class="card-header">Required Documents</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">School ID <span class="asterisk">*</span></label>
                                    <div class="upload-container" id="idContainer">
                                        <input type="file" class="d-none" id="idPicture" name="id_picture" accept="image/*" required>
                                        <div id="idPreviewContainer">
                                            <img id="idPreviewImg" src="#" alt="ID Preview" style="max-width: 100%; display: none;">
                                            <div id="idUploadText">
                                                <i class="fas fa-upload"></i>
                                                <p>Click to upload School ID</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Certificate of Registration <span class="asterisk">*</span></label>
                                    <div class="upload-container" id="corContainer">
                                        <input type="file" class="d-none" id="corPicture" name="cor_picture" accept="image/*" required>
                                        <div id="corPreviewContainer">
                                            <img id="corPreviewImg" src="#" alt="COR Preview" style="max-width: 100%; display: none;">
                                            <div id="corUploadText">
                                                <i class="fas fa-upload"></i>
                                                <p>Click to upload COR</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Submit Information</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const contactInput = document.getElementById('contactNumber');

contactInput.addEventListener('input', function () {
    // Allow only numeric input
    this.value = this.value.replace(/\D/g, '');

    // Validate: exactly 11 digits
    if (this.value.length === 11) {
        this.classList.remove('is-invalid');
        this.classList.add('is-valid');
    } else {
        this.classList.remove('is-valid');
        this.classList.add('is-invalid');
    }
});

        const idInput = document.getElementById('idNumber');

idInput.addEventListener('input', function () {
    // Allow only numbers
    this.value = this.value.replace(/\D/g, '');

    // Validation: must be exactly 9 digits
    if (this.value.length === 9) {
        this.classList.remove('is-invalid');
        this.classList.add('is-valid');
    } else {
        this.classList.remove('is-valid');
        this.classList.add('is-invalid');
    }
});

        const userTypeSelect = document.getElementById('userType');
        const idLabel = document.getElementById('idLabel');

        userTypeSelect.addEventListener('change', function () {
            const selectedType = this.value;
            if (selectedType === 'Student') {
                idLabel.innerHTML = 'Student Number <span class="asterisk">*</span>';
            } else if (selectedType === 'Teacher') {
                idLabel.innerHTML = 'Faculty Number <span class="asterisk">*</span>';
            } else {
                idLabel.innerHTML = 'ID Number <span class="asterisk">*</span>';
            }
        });

document.addEventListener('DOMContentLoaded', function() {
    // File validation function
    function validateFile(file, fileType) {
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        const maxSize = 5 * 1024 * 1024; // 5MB

        if (!allowedTypes.includes(file.type)) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid File Type',
                text: `Please upload a valid image file for your ${fileType} (JPG, PNG, or GIF)`,
                confirmButtonColor: 'rgb(17, 70, 119)'
            });
            return false;
        }

        if (file.size > maxSize) {
            Swal.fire({
                icon: 'error',
                title: 'File Too Large',
                text: `${fileType} file size should be less than 5MB`,
                confirmButtonColor: 'rgb(17, 70, 119)'
            });
            return false;
        }

        return true;
    }

    // Preview function
    function previewFile(input, previewImgId, uploadTextId = null) {
        const preview = document.getElementById(previewImgId);
        const uploadText = uploadTextId ? document.getElementById(uploadTextId) : null;
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (uploadText) {
                    uploadText.style.display = 'none';
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Setup file inputs
    const fileInputConfigs = {
        profilePicture: {
            previewId: 'profilePreview',
            type: 'Profile Picture'
        },
        idPicture: {
            previewId: 'idPreviewImg',
            textId: 'idUploadText',
            type: 'School ID'
        },
        corPicture: {
            previewId: 'corPreviewImg',
            textId: 'corUploadText',
            type: 'Certificate of Registration'
        }
    };

    // Initialize file input handlers
    Object.keys(fileInputConfigs).forEach(inputId => {
        const input = document.getElementById(inputId);
        const config = fileInputConfigs[inputId];

        if (input) {
            input.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    if (validateFile(this.files[0], config.type)) {
                        previewFile(this, config.previewId, config.textId);
                    } else {
                        this.value = '';
                    }
                }
            });
        }
    });

    // Setup upload container clicks
    ['id', 'cor'].forEach(type => {
        const container = document.getElementById(`${type}Container`);
        if (container) {
            container.addEventListener('click', () => {
                document.getElementById(`${type}Picture`).click();
            });
        }
    });

    // Form submission handler
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Check required files
            const requiredFiles = ['idPicture', 'corPicture'];
            const missingFiles = requiredFiles.filter(fileId => {
                const input = document.getElementById(fileId);
                return input && !input.files.length;
            });

            if (missingFiles.length > 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Required Files Missing',
                    text: 'Please upload all required documents',
                    confirmButtonColor: 'rgb(17, 70, 119)'
                });
                return;
            }

            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
            }

            this.submit();
        });
    }

    // Initialize tooltips
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    if (tooltips.length) {
        tooltips.forEach(tooltip => {
            new bootstrap.Tooltip(tooltip);
        });
    }
});

// Show SweetAlert messages if they exist
<?php if (isset($_SESSION['sweet_alert'])): ?>
Swal.fire({
    icon: '<?php echo htmlspecialchars($_SESSION['sweet_alert']['type']); ?>',
    title: '<?php echo htmlspecialchars($_SESSION['sweet_alert']['title']); ?>',
    text: '<?php echo htmlspecialchars($_SESSION['sweet_alert']['text']); ?>',
    confirmButtonColor: 'rgb(17, 70, 119)'
});
<?php unset($_SESSION['sweet_alert']); ?>
<?php endif; ?>
</script>
</body>
</html>