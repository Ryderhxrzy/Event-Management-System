<?php 
    include_once ('../includes/config/db_connect.php')
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Application - BCP Event System</title>
    <link rel="shortcut icon" type="image/x-icon" href="../assets/image/bcp.ico">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="preloader"></div>
    <?php include_once('../includes/admin_header.php') ?>
    <div class="mcw">
        <div class="cv">
            <div class="content">
                <div class="page-title-container">
                    <h1><i class="fa fa-user-circle" aria-hidden="true"></i> Manage Application</h1>
                    <p class="subtitle">Review and handle user registrations efficiently</p>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        List of Applicants
                    </div>
                    <div class="panel-body">
                        <div class="filter-container">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="status">Filter by User Type</label>
                                        <select class="form-control" id="filterUserType" name="userType" required>
                                            <option selected disabled>Select User Type</option>
                                            <option value="">All User Type</option>
                                            <option value="Student">Student</option>
                                            <option value="Teacher">Teacher</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="status">Filter by Status</label>
                                        <select class="form-control" id="filterStatus" name="status" required>
                                            <option selected disabled>Select Status</option>
                                            <option value="">All Status</option>
                                            <option value="Pending">Pending</option>
                                            <option value="Declined">Declined</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="registrationType">Filter by Registration Type</label>
                                        <select class="form-control" id="filterRegistrationType" name="registrationType" required>
                                            <option selected disabled>Select Registration Type</option>
                                            <option value="">All Registration Type</option>
                                            <option value="Email">Email</option>
                                            <option value="Google">Google</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="margin-bottom: 10px;">
                                <div class="col-md-6">
                                    <label for="minDate">Filter by Registration Date / From</label>
                                    <input type="datetime-local" id="minDate" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label for="maxDate">To</label>
                                    <input type="datetime-local" id="maxDate" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="panel-responsive" id="studentApplication">
                            <div class="table-responsive">
                                <table id="studentApplicationTable" class="display responsive nowrap" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Email</th>
                                            <th>User Type</th>
                                            <th>Registration Type</th>
                                            <th>Verification Status</th>
                                            <th>Registration Date & Time</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        // Join query to get data from both tables
                                        $query = "SELECT 
                                            ua.user_id,
                                            ua.email,
                                            ua.user_type,
                                            ua.registration_type,
                                            ua.verification_status,
                                            ua.verification_status_message,
                                            ua.created_at,
                                            ui.id_picture,
                                            ui.cor_picture
                                        FROM user_account ua
                                        LEFT JOIN user_information ui ON ua.email = ui.email
                                        WHERE ua.verification_status = 'Pending' OR ua.verification_status = 'Declined'
                                        ORDER BY ua.user_id ASC";

                                        $result = $conn->query($query);

                                        $i = 1;

                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $i++ . "</td>";
                                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['user_type']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['registration_type']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['verification_status']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['created_at']) . "</td>";
                                            
                                            /* Display ID Picture with view button
                                            echo "<td>";
                                            if (!empty($row['id_picture'])) {
                                                echo "<button class='btn btn-primary btn-sm view-document' 
                                                        data-document='../user_requirements/" . htmlspecialchars($row['id_picture']) . "'>
                                                        View ID</button>";
                                            } else {
                                                echo "No ID uploaded";
                                            }
                                            echo "</td>";
                                            
                                            // Display COR Picture with view button
                                            echo "<td>";
                                            if (!empty($row['cor_picture'])) {
                                                echo "<button class='btn btn-primary view-document' 
                                                        data-document='../user_requirements/" . htmlspecialchars($row['cor_picture']) . "'>
                                                        View COR</button>";
                                            } else {
                                                echo "No COR uploaded";
                                            }*/

                                            echo "<td>";
                                            echo "<div class='btn-group' role='group'>";

                                            // Approve button (optional: only show if Pending)
                                            if ($row['verification_status'] === 'Pending') {
                                                echo "<button class='btn btn-success btn-sm action-btn approve-btn' data-id='" . $row['user_id'] . "'>
                                                        <i class='fa fa-check'></i> Approve
                                                    </button>";
                                            }

                                            // Reject button (optional: only show if Pending)
                                            if ($row['verification_status'] === 'Pending') {
                                                echo "<button class='btn btn-danger btn-sm action-btn reject-btn' data-id='" . $row['user_id'] . "'>
                                                        <i class='fa fa-times'></i> Reject
                                                    </button>";
                                            }

                                            // View reason if Declined
                                            if ($row['verification_status'] === 'Declined') {
                                                echo "<button class='btn btn-warning btn-sm action-btn view-reason-btn' 
                                                        data-message='" . htmlspecialchars($row['verification_status_message']) . "'
                                                        data-id='" . $row['user_id'] . "'>
                                                        <i class='fa fa-info-circle'></i> View Reason
                                                    </button>";
                                            }

                                            // Always show view details
                                            echo "<button class='btn btn-info btn-sm action-btn view-details-btn' data-id='" . $row['user_id'] . "'>
                                                    <i class='fa fa-eye'></i> Details
                                                </button>";

                                            echo "</div>";
                                            echo "</td>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Information Modal -->
    <div class="modal fade" id="userDetailsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">User Details</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Basic Information Card -->
                        <div class="col-md-6">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Basic Information</h3>
                                </div>
                                <div class="panel-body">
                                    <p><strong>Full Name:</strong> <span id="user-fullname"></span></p>
                                    <p><strong>Email:</strong> <span id="user-email"></span></p>
                                    <p><strong>Contact Number:</strong> <span id="user-contact"></span></p>
                                    <p><strong>Address:</strong> <span id="user-address"></span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Academic Information Card -->
                        <div class="col-md-6">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Academic Information</h3>
                                </div>
                                <div class="panel-body">
                                    <p><strong>Student Number:</strong> <span id="user-idnumber"></span></p>
                                    <p><strong>Course:</strong> <span id="user-course"></span></p>
                                    <p><strong>Year Level:</strong> <span id="user-yearlevel"></span></p>
                                    <p><strong>Section:</strong> <span id="user-section"></span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Registration Requirements Card -->
                        <div class="col-md-12">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Registration Requirements</h3>
                                </div>
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h4>School ID</h4>
                                            <div id="school-id-preview"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <h4>Certificate of Registration</h4>
                                            <div id="cor-preview"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Declined Reason with Approve/Reject buttons -->
    <div class="modal fade" id="viewReasonModal" tabindex="-1" role="dialog" aria-labelledby="viewReasonModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h5 class="modal-title" id="viewReasonModalLabel">Verification Declined Reason</h5>
                </div>
                <div class="modal-body">
                    <p id="declinedReasonMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="markPending"><i class='fa fa-spinner'></i> Mark as Pending</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class='fa fa-close'></i> Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="../assets/js/script.js"></script>

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var table = $('#studentApplicationTable').DataTable({
                responsive: true
            });

            $('#filterStatus').on('change', function() {
                const status = $(this).val();
                table.column(4).search(status, true, false).draw(); // Index 3 = Verification Status
            });

            $('#filterUserType').on('change', function() {
                const userType = $(this).val();
                table.column(2).search(userType, true, false).draw(); // Index 3 = Verification Status
            });

            $('#filterRegistrationType').on('change', function () {
                const type = $(this).val();
                table.column(3).search(type, true, false).draw(); // Index 2 = Registration Type
            });

            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                var min = $('#minDate').val();
                var max = $('#maxDate').val();
                var dateStr = data[5]; // column index 5: Registration Date & Time

                if (!dateStr) return false;

                var date = new Date(dateStr);

                if (min) {
                    var minDate = new Date(min);
                    if (date < minDate) return false;
                }

                if (max) {
                    var maxDate = new Date(max);
                    if (date > maxDate) return false;
                }

                return true;
            });

            // Trigger redraw when date inputs change
            $('#minDate, #maxDate').on('change', function () {
                table.draw();
            });

            // Document viewer
            document.querySelectorAll('.view-document').forEach(button => {
                button.addEventListener('click', function() {
                    const documentPath = this.getAttribute('data-document');
                    window.open(documentPath, '_blank');
                });
            });

            // Handle view details button click
            // Replace the existing view details click handler
            $('.view-details-btn').on('click', function() {
    const userId = $(this).data('id');
    
    Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: 'get_user_details.php',
        method: 'POST',
        data: { userId: userId },
        dataType: 'json',
        success: function(data) {
            Swal.close();
            
            if (data.error) {
                Swal.fire('Error', data.error, 'error');
                return;
            }

            try {
                console.log('Received data:', data);

                // Handle basic information fields
                $('#user-fullname').text(data.fullname || data.full_name || 'N/A');
                $('#user-email').text(data.email || 'N/A');
                $('#user-contact').text(data.contact_number === false ? 'N/A' : data.contact_number);
                $('#user-address').text(data.address === false ? 'N/A' : data.address);
                $('#user-idnumber').text(data.id_number === false ? 'N/A' : data.id_number);

                // Handle academic information
                $('#user-course').text(data.course || 'N/A');
                $('#user-yearlevel').text(data.year_level || 'N/A');
                $('#user-section').text(data.section || 'N/A');

                // Handle document previews
                if (data.id_picture) {
                    updateDocumentPreview('#school-id-preview', data.id_picture, 'School ID');
                } else {
                    updateDocumentPreview('#school-id-preview', null, 'School ID');
                }

                if (data.cor_picture) {
                    updateDocumentPreview('#cor-preview', data.cor_picture, 'COR');
                } else {
                    updateDocumentPreview('#cor-preview', null, 'COR');
                }

                $('#userDetailsModal').modal('show');
                initializeDocumentViewers();
            } catch (e) {
                console.error('Error processing data:', e);
                Swal.fire('Error', 'Failed to process user data: ' + e.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            Swal.close();
            console.error('AJAX Error:', xhr.responseText);
            Swal.fire('Error', 'Failed to fetch user details', 'error');
        }
    });
});
            // Helper function to update document previews
            function updateDocumentPreview(selector, documentPath, documentType) {
                if (documentPath) {
                    $(selector).html(`
                        <button class="btn btn-primary btn-sm view-document" 
                            data-document="../user_requirements/${documentPath}">
                            View ${documentType}
                        </button>
                        <span class="text-success ml-2">
                            <i class="fa fa-check"></i> Uploaded
                        </span>
                    `);
                } else {
                    $(selector).html(`
                        <span class="text-warning">
                            <i class="fa fa-exclamation-triangle"></i> No ${documentType} uploaded
                        </span>
                    `);
                }
            }

            // Function to initialize document viewers
            function initializeDocumentViewers() {
                $('.view-document').off('click').on('click', function() {
                    const documentPath = $(this).data('document');
                    window.open(documentPath, '_blank');
                });
            }
        });

        $('.view-reason-btn').on('click', function() {
            // Get the declined message from the button's data
            var reasonMessage = $(this).data('message');
            var userId = $(this).data('id'); // Get user ID for approval/rejection

            // Set the reason message in the modal body
            $('#declinedReasonMessage').text(reasonMessage);

            // Open the modal
            $('#viewReasonModal').modal('show');

            // Handle "Mark Pending" button inside modal
            $('#markPending').off('click').on('click', function() {
                // Send the mark as pending action to the server
                $.ajax({
                    url: 'action/mark_pending.php', // Your server-side script to handle changing status
                    method: 'POST',
                    data: { user_id: userId, action: 'pending' }, // 'pending' is the status to change to
                    success: function(response) {
                        // Parse the response as JSON
                        var data = JSON.parse(response);
                        
                        // Check if the response indicates success
                        if (data.success) {
                            // SweetAlert success message
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'The user has been marked as Pending.',
                                timer: 2000,
                                timerProgressBar: true
                            }).then(() => {
                                $('#viewReasonModal').modal('hide'); // Close the modal
                                location.reload(); // Reload the page to reflect changes
                            });
                        } else {
                            // SweetAlert error message
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: data.message || 'Failed to mark as pending.',
                            });
                        }
                    },
                    error: function() {
                        // SweetAlert error message for AJAX failure
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Failed to mark as pending. Please try again later.',
                        });
                    }
                });
            });
        });
        
        $('.approve-btn').on('click', function() {
            const userId = $(this).data('id');
            const btn = $(this);
            
            Swal.fire({
                title: 'Approval Confirmation',
                text: 'Please enter your message for the student:',
                input: 'textarea',
                inputPlaceholder: 'Enter your message here...',
                width: '50em',
                padding: '2em',
                customClass: {
                    input: 'custom-textarea',
                    popup: 'custom-popup-class'
                },
                inputAttributes: {
                    style: 'height: 150px'
                },
                showCancelButton: true,
                confirmButtonText: 'Approve',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#28a745',
                showLoaderOnConfirm: true,
                allowOutsideClick: false,
                preConfirm: (message) => {
                    // Disable approve button
                    btn.prop('disabled', true);
                    btn.html('<i class="fa fa-spinner fa-spin"></i> Approving...');
                    
                    return $.ajax({
                        url: 'action/approve_application.php',
                        method: 'POST',
                        data: { 
                            userId: userId,
                            adminMessage: message
                        }
                    })
                    .then(response => {
                        if (!response.success) {
                            throw new Error(response.message || 'Failed to approve application');
                        }
                        return response;
                    })
                    .catch(error => {
                        // Re-enable button on error
                        btn.prop('disabled', false);
                        btn.html('Approve');
                        Swal.showValidationMessage(error.message);
                    });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Approved!',
                        text: 'The application has been approved and email sent.',
                        timer: 2000,
                        timerProgressBar: true
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    // Re-enable button if cancelled
                    btn.prop('disabled', false);
                    btn.html('Approve');
                }
            });
        });

        // Handle decline/reject button click
        // Handle decline/reject button click
        $('.reject-btn').on('click', function () {
    const userId = $(this).data('id');
    const btn = $(this);

    Swal.fire({
        title: 'Decline Confirmation',
        text: 'Please enter your reason for declining:',
        input: 'textarea',
        inputPlaceholder: 'Enter your message here...',
        width: '50em',
        padding: '2em',
        customClass: {
            input: 'custom-textarea',
            popup: 'custom-popup-class'
        },
        inputAttributes: {
            style: 'height: 150px'
        },
        showCancelButton: true,
        confirmButtonText: 'Decline',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#d33',
        showLoaderOnConfirm: true,
        allowOutsideClick: false,
        preConfirm: (message) => {
            // Disable decline button
            btn.prop('disabled', true);
            btn.html('<i class="fa fa-spinner fa-spin"></i> Declining...');

            return $.ajax({
                url: 'action/declined_application.php',
                method: 'POST',
                data: {
                    userId: userId,
                    adminMessage: message
                }
            })
            .then(response => {
                if (!response.success) {
                    throw new Error(response.message || 'Failed to decline application');
                }
                return response;
            })
            .catch(error => {
                // Re-enable button on error
                btn.prop('disabled', false);
                btn.html('Decline');
                Swal.showValidationMessage(error.message);
            });
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                icon: 'success',
                title: 'Declined!',
                text: 'The application has been declined and email sent.',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                location.reload();
            });
        } else {
            // Re-enable button if cancelled
            btn.prop('disabled', false);
            btn.html('Decline');
        }
    });
});

    </script>
</body>
</html>