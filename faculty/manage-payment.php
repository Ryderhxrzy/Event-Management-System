<?php
// Include your database connection
include_once('../includes/config/db_connect.php'); 

// Query to get event participants where payment status is not 'Verified'
$query = "SELECT ep.id, ep.email, ep.payment_status, ep.payment_type, ep.payment_proof 
          FROM event_participants ep
          WHERE ep.payment_status != 'Verified'";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo "Error retrieving data: " . mysqli_error($conn);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Payment - BCP Event System</title>
    <link rel="shortcut icon" type="image/x-icon" href="../assets/image/bcp.ico">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- Add jQuery before other JS libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="preloader"></div>
    <?php include_once('../includes/faculty_header.php') ?>
    <div class="mcw">
        <div class="cv">
            <div class="content">
                <div class="page-title-container">
                    <h1><i class="fa fa-home" aria-hidden="true"></i> Manage Payment</h1>
                    <div class="subtitle">
                        Review the payment proofs submitted by my students.
                    </div>                
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        List of Proof of Payment
                    </div>
                    <div class="panel-body">
                        <div class="panel-responsive">
                            <div class="table-responsive" id="announcement">
                                <table id="proofTable" class="display responsive nowrap" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th>Type</th>
                                            <th>Receipt</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $idd = 1;
                                        // Loop through the results and display them in the table
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<tr>";
                                            echo "<td>" . $idd++ . "</td>";
                                            echo "<td>" . $row['email'] . "</td>";
                                            echo "<td>" . $row['payment_status'] . "</td>";
                                            echo "<td>" . $row['payment_type'] . "</td>";
                                            echo "<td><a href='../user/payment/" . $row['payment_proof'] . "' target='_blank'>View Receipt</a></td>";
                                            echo "<td>";
                                            echo "<div class='btn-group' role='group'>";

                                            // Approve button (optional: only show if Pending)
                                                echo "<button class='btn btn-success btn-sm action-btn approve-btn' data-id='" . $row['id'] . "'>
                                                        <i class='fa fa-check'></i> Approve
                                                    </button>";

                                            // Reject button (optional: only show if Pending)
                                                echo "<button class='btn btn-danger btn-sm action-btn reject-btn' data-id='" . $row['id'] . "'>
                                                        <i class='fa fa-times'></i> Reject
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

    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="../assets/js/script.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var table = $('#proofTable').DataTable({
                responsive: true
            });
        });

        $(document).on('click', '.approve-btn', function() {
    var userId = $(this).data('id');  // Capture the user ID from the button data-id attribute
    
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
            // Make the AJAX call to approve the payment
            return $.ajax({
                url: 'approve_payment.php',
                method: 'POST',
                data: { 
                    userId: userId,
                    adminMessage: message
                },
                dataType: 'json'  // Explicitly specify we're expecting JSON
            })
            .then(response => {
                // Check if response is a string (possible JSON parsing error)
                if (typeof response === 'string') {
                    try {
                        response = JSON.parse(response);
                    } catch (e) {
                        throw new Error('Invalid server response: ' + response);
                    }
                }
                
                if (!response.success) {
                    throw new Error(response.message || 'Failed to approve payment');
                }
                return response;
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.showValidationMessage(error.message || 'Server error. Please try again.');
            });
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                icon: 'success',
                title: 'Approved!',
                text: 'The payment has been approved and QR code generated.',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                location.reload();  // Reload the page to show updated status
            });
        }
    });
});

    </script>
</body>
</html>
