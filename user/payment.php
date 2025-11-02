<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - BCP Event System</title>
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
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Style the container for payment proof */
        #payment_proof_box {
            text-align: center;
            position: relative;
            display: inline-block;
            width: 300px; /* Fixed width */
            height: 300px; /* Fixed height for consistent display */
            border: 2px solid #ccc;
            margin: 20px auto;
            overflow: hidden;
            background-color: #f8f8f8;
        }

        /* Style for the image inside the box */
        #payment_proof_box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain; /* Ensure the image fits inside the div without distortion */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* Style the camera icon */
        #camera_icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 50px;
            color: #777;
            background: rgba(255, 255, 255, 0.5);
            padding: 15px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        #camera_icon:hover {
            color: #337ab7;
            background: rgba(255, 255, 255, 0.8);
        }

        /* Hide file input */
        #file_input {
            display: none;
        }

        /* Style the button for submitting payment proof */
        .btn-upload {
            margin-top: 20px;
        }

        /* Container for status messages */
        .status-container {
            margin-top: 15px;
            text-align: center;
        }

        /* Styling for the payment proof and status */
        .status-message {
            font-size: 14px;
            margin-top: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="preloader"></div>
    <?php include_once('../includes/student_header.php') ?>
    <div class="mcw">
        <div class="cv">
            <div class="content">
                <div class="page-title-container">
                    <h1><i class="fa fa-money" aria-hidden="true"></i> Payment</h1>
                    <div class="subtitle">
                        Your participation in the event will be confirmed once your payment is verified. Please upload your payment confirmation here.
                    </div>                
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Your Payment
                    </div>
                    <div class="panel-body">
                        <div class="filter-container">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="status">Event</label>
                                        <select class="form-control" id="event_select" name="event_id" required>
                                            <option selected disabled>Select Event</option>
                                            <?php foreach ($events as $event) { ?>
                                                <option value="<?= $event['event_id'] ?>" data-status="<?= $event['payment_status'] ?>" data-proof="<?= $event['payment_proof'] ?>" data-type="<?= $event['payment_type'] ?>"><?= $event['title'] ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="payment_status">Payment Status</label>
                                        <input type="text" name="payment_status" id="payment_status" readonly class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="payment_proof">Payment Proof Status</label>
                                        <input type="text" name="payment_proof" id="payment_proof" readonly class="form-control">
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="payment_type">Payment Type</label>
                                        <div id="payment_type_div">
                                            <input type="text" name="payment_type" id="payment_type" readonly class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <!-- Payment proof box -->
                                    <div id="payment_proof_box">
                                        <div id="payment_proof_image"></div>
                                        <i id="camera_icon" class="fa fa-camera" title="Click to upload"></i>
                                        <input type="file" id="file_input" accept="image/*" />
                                    </div>
                                  
                                </div>
                                <!-- Status container below the payment box -->
                                <div class="status-container">
                                    <div id="payment_status_message" class="status-message"></div>
                                    <input type="hidden" name="email" value="<?php echo $user_email ?>">
                                    <button id="submit_payment_proof" class="btn btn-primary view-document">Submit Payment Proof</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/script.js"></script>
    <script>
        $(document).ready(function() {
            // Initially hide the submit button until an event is selected
            $('#submit_payment_proof').hide();

            // Event change
            $('#event_select').on('change', function() {
                var paymentStatus = $(this).find(':selected').data('status');
                var paymentProof = $(this).find(':selected').data('proof');
                var paymentType = $(this).find(':selected').data('type');

                // Update payment status and handle button visibility
                if (paymentStatus === 'Pending') {
                    $('#payment_status').val('Pending');
                    $('#submit_payment_proof').hide(); // Hide button if payment is pending
                } else if (paymentStatus === 'Verified') {
                    $('#payment_status').val('Verified');
                    $('#submit_payment_proof').hide(); // Hide button if payment is verified
                } else {
                    $('#payment_status').val(paymentStatus || 'Not Submitted');
                    $('#submit_payment_proof').show(); // Show button if payment status is other
                }

                // Show payment proof and status message if provided
                if (paymentProof) {
                    $('#payment_proof').val('Submitted');
                    $('#payment_proof_image').html('<img src="payment/' + paymentProof + '" alt="Payment Proof Image">');
                    $('#camera_icon').hide(); // Hide camera icon if proof is already uploaded
                    
                    if (paymentStatus === 'Verified') {
                        $('#payment_status_message').html('<small class="text-success">Payment has been verified.</small>');
                    } else {
                        $('#payment_status_message').html('<small class="text-warning">Payment proof submitted but pending verification.</small>');
                    }

                    // Set payment type input field
                    $('#payment_type').val(paymentType);
                    $('#payment_type').prop('readonly', true); // Keep it readonly when payment proof is uploaded
                } else {
                    $('#payment_proof').val('Not Submitted');
                    $('#payment_proof_image').html(''); // Clear any previous image
                    $('#camera_icon').show(); // Show camera icon if proof is not submitted
                    $('#payment_status_message').html('<small class="text-danger">Payment proof has not been submitted.</small>');

                    // Change payment type field to dropdown if proof is not submitted
                    $('#payment_type').val('');
                    $('#payment_type').prop('readonly', false);
                    $('#payment_type_div').html(`
                        <select class="form-control" name="payment_type" id="payment_type_select">
                            <option value="" disabled selected>Select Payment Type</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Credit Card">Credit Card</option>
                            <option value="PayPal">PayPal</option>
                            <option value="PayPal">Gcash</option>
                            <option value="PayPal">Cashier</option>
                        </select>
                    `);
                }
            });

            // Camera icon click to trigger file input
            $('#camera_icon').click(function(e) {
                e.stopPropagation(); // Prevent event bubbling
                $('#file_input').click();
            });

            // File input change event to show the selected image
            $('#file_input').change(function() {
                var file = this.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#payment_proof_image').html('<img src="' + e.target.result + '" alt="Selected Payment Proof Image">');
                        $('#camera_icon').hide(); // Hide the camera icon once the image is selected
                        $('#payment_status_message').html('<small class="text-info">Image selected. Click Submit to upload.</small>');
                        $('#submit_payment_proof').show(); // Show the submit button once an image is selected
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Submit payment proof
            // Submit payment proof
$('#submit_payment_proof').click(function() {
    var fileInput = $('#file_input')[0];
    var eventId = $('#event_select').val();
    var paymentType = $('#payment_type_select').val();  // Get payment type

    if (!eventId) {
        Swal.fire('Error', 'Please select an event first.', 'error');
        return;
    }

    if (fileInput.files.length > 0) {
        var formData = new FormData();
        formData.append('file', fileInput.files[0]);
        formData.append('event_id', eventId);
        formData.append('payment_type', paymentType);  // Append payment type

        $.ajax({
            url: 'upload_payment_proof.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                try {
                    var result = JSON.parse(response);
                    if (result.success) {
                        Swal.fire('Success', 'Payment proof submitted successfully!', 'success');
                        $('#payment_proof').val('Submitted');
                        $('#payment_status').val('Pending');
                        $('#payment_status_message').html('<small class="text-warning">Payment proof submitted but pending verification.</small>');
                        $('#submit_payment_proof').hide();
                    } else {
                        Swal.fire('Error', result.message || 'There was an error submitting the payment proof.', 'error');
                    }
                } catch (e) {
                    Swal.fire('Error', 'Invalid response from server.', 'error');
                }
            }
        });
    } else {
        Swal.fire('Error', 'Please select an image to upload.', 'error');
    }
});

        });
    </script>
</body>
</html>
