<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details - BCP Event System</title>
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
        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .event-card {
            background: #fff;
            border: 1px solid rgb(231,231,231);
            border-radius: 2px;
            overflow: hidden;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            /* Remove align-items: center; */
            text-align: center;
        }

        .event-image {
            width: 100%; /* Force the image container full width */
        }

        .event-image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .event-info {
            padding: 15px;
        }

        .event-info h4 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 18px;
            color: #333;
        }

        .event-info p {
            margin: 3px 0;
            font-size: 13px;
            color: #666;
        }

        .btn-primary {
            margin-top: 10px;
            padding: 8px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #45a049;
        }

        .btn-disabled {
            background-color: #cccccc;
            color: #666666;
            cursor: not-allowed;
        }

        .btn-disabled:hover {
            background-color: #cccccc;
        }
    </style>
</head>
<body>
    <div class="preloader"></div>
    <?php include_once ('../includes/student_header.php') ?>

    <div class="mcw">
        <div class="cv">
            <div class="content">
                <div class="page-title-container">
                    <h1><i class="fa fa-file-text" aria-hidden="true"></i> Event Details</h1>
                    <div class="subtitle">
                        Discover the latest event details and stay informed about upcoming activities!
                    </div>             
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        List of Events in Detailed
                    </div>
                    <div class="panel-body">
                        <div class="panel-responsive">
                            <div class="table-responsive" id="announcement">
                            <div class="event-grid">
                            <?php
                            include('../includes/config/db_connect.php'); // adjust path if needed

                            // Get current user email from session
                            $user_email = isset($email) ? $email : '';

                            $query = "SELECT * FROM events ORDER BY created_at DESC";
                            $result = mysqli_query($conn, $query);

                            if(mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_assoc($result)){
                                    $poster = (!empty($row['event_poster'])) ? '../admin/assets/poster/' . $row['event_poster'] : '../assets/image/default_profile.jpg';
                                    $date = date('F d, Y', strtotime($row['created_at']));
                                    $event_id = $row['event_id'];
                                    
                                    // Check if user already joined this event
                                    $already_joined = false;
                                    if(!empty($user_email)) {
                                        $check_query = "SELECT * FROM event_participants WHERE event_id = '$event_id' AND email = '$user_email'";
                                        $check_result = mysqli_query($conn, $check_query);
                                        $already_joined = mysqli_num_rows($check_result) > 0;
                                    }
                            ?>
                                <div class="event-card">
                                    <div class="event-image">
                                        <img src="<?php echo $poster; ?>" alt="Event Poster">
                                    </div>
                                    <div class="event-info">
                                        <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                                        <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
                                        <p><strong>Course:</strong> <?php echo htmlspecialchars($row['course']); ?></p>
                                        <p><strong>Year:</strong> <?php echo htmlspecialchars($row['year_level']); ?></p>
                                        <p><strong>Section:</strong> <?php echo htmlspecialchars($row['section']); ?></p>
                                        <p><small>Posted on <?php echo $date; ?></small></p>
                                        <button class="btn-primary view-details-btn"
                                            data-event_id="<?php echo $event_id; ?>"
                                            data-title="<?php echo htmlspecialchars($row['title']); ?>"
                                            data-description="<?php echo htmlspecialchars($row['description']); ?>"
                                            data-event_organizer="<?php echo htmlspecialchars($row['event_organizer']); ?>"
                                            data-event_capacity="<?php echo $row['event_capacity']; ?>"
                                            data-location="<?php echo htmlspecialchars($row['location']); ?>"
                                            data-start_date="<?php echo $row['start_date']; ?>"
                                            data-end_date="<?php echo $row['end_date']; ?>"
                                            data-no_of_days="<?php echo $row['no_of_days']; ?>"
                                            data-registration_deadline="<?php echo $row['registration_deadline']; ?>"
                                            data-payment_required="<?php echo $row['payment_required']; ?>"
                                            data-price="<?php echo $row['price']; ?>"
                                            data-certificate_issuance="<?php echo $row['certificate_issuance']; ?>"
                                            data-certificate_type="<?php echo htmlspecialchars($row['certificate_type']); ?>"
                                            data-event_type="<?php echo htmlspecialchars($row['event_type']); ?>"
                                            data-course="<?php echo htmlspecialchars($row['course']); ?>"
                                            data-year_level="<?php echo $row['year_level']; ?>"
                                            data-section="<?php echo htmlspecialchars($row['section']); ?>">
                                            View Details
                                        </button>
                                        <?php if($already_joined): ?>
                                            <button type="button" class="btn-primary btn-disabled" disabled>Already Joined</button>
                                        <?php else: ?>
                                            <button type="button" class="btn-primary join-event-btn" 
                                                data-event_id="<?php echo $event_id; ?>">
                                                Join Event
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php
                                }
                            } else {
                                echo "<p>No events available.</p>";
                            }
                            ?>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="eventDetailsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
            
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Event Details</h4>
                </div>
                
                <div class="modal-body">
                    <div class="row">
                        <!-- Basic Information Card -->
                        <div class="col-md-12">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Event Information</h3>
                                </div>
                                <div class="panel-body" id="event-info">
                                    <!-- Event info will be injected here -->
                                </div>
                            </div>
                        </div>
                    </div> <!-- End row -->
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
                
            </div>
        </div>
    </div>

    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="../assets/js/script.js"></script>
    <script>
    $(document).ready(function(){
        // View event details
        $('.view-details-btn').on('click', function(){
            var data = {
                event_id: $(this).data('event_id'),
                title: $(this).data('title'),
                description: $(this).data('description'),
                event_organizer: $(this).data('event_organizer'),
                event_capacity: $(this).data('event_capacity'),
                location: $(this).data('location'),
                start_date: $(this).data('start_date'),
                end_date: $(this).data('end_date'),
                no_of_days: $(this).data('no_of_days'),
                registration_deadline: $(this).data('registration_deadline'),
                payment_required: $(this).data('payment_required'),
                price: $(this).data('price'),
                certificate_issuance: $(this).data('certificate_issuance'),
                certificate_type: $(this).data('certificate_type'),
                event_type: $(this).data('event_type'),
                course: $(this).data('course'),
                year_level: $(this).data('year_level'),
                section: $(this).data('section')
            };

            console.log(data); 

            $('#event-info').html(`
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Title:</strong> ${data.title}</p>
                        <p><strong>Description:</strong> ${data.description}</p>
                        <p><strong>Organizer:</strong> ${data.event_organizer}</p>
                        <p><strong>Capacity:</strong> ${data.event_capacity}</p>
                        <p><strong>Location:</strong> ${data.location}</p>
                        <p><strong>Start Date:</strong> ${data.start_date}</p>
                        <p><strong>End Date:</strong> ${data.end_date}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>No of Days:</strong> ${data.no_of_days}</p>
                        <p><strong>Registration Deadline:</strong> ${data.registration_deadline}</p>
                        <p><strong>Payment Required:</strong> ${data.payment_required == 1 ? 'Yes' : 'No'}</p>
                        <p><strong>Price:</strong> ${data.price ? '₱' + data.price : 'N/A'}</p>
                        <p><strong>Certificate Issuance:</strong> ${data.certificate_issuance == 1 ? 'Yes' : 'No'}</p>
                        <p><strong>Certificate Type:</strong> ${data.certificate_type || 'N/A'}</p>
                        <p><strong>Event Type:</strong> ${data.event_type}</p>
                    </div>
                    
                </div>
                <hr>
                            <div class="row">
                                <div class="col-md-4">
                                    <p><strong>Event for:</strong> ${data.course}</p>
                                </div>
                                <div class="col-md-4">
                                    <p><strong>Year: </strong>${data.year_level}</p>
                                </div>
                                <div class="col-md-4">
                                    <p><strong>Section: </strong>${data.section}</p>
                                </div>
                            </div>
            `);

            $('#eventDetailsModal').modal('show');
        });
        
        // Join Event button click handler
        $('.join-event-btn').on('click', function() {
    var event_id = $(this).data('event_id');
    var button = $(this); // Store reference to the button

    // Get user info (email, user_type) from PHP session variables
    var user_email = "<?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; ?>"; // Ensure session email is set
    var user_type = "<?php echo isset($_SESSION['user_type']) ? $_SESSION['user_type'] : ''; ?>"; // Ensure session user type is set

    // Check if email or user type is empty
    if (user_email === '' || user_type === '') {
        Swal.fire('Error!', 'User is not logged in or email/user_type is not available.', 'error');
        return;
    }

    // Show confirmation modal
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to join this event.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Join it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Perform the AJAX request to join the event
            $.ajax({
                url: 'join_event.php',
                method: 'POST',
                data: {
                    event_id: event_id,
                    email: user_email,
                    user_type: user_type
                },
                success: function(response) {
                    if (response == 'success') {
                        Swal.fire('Joined!', 'Your participation in the event is not valid until your payment is verified. Please upload your payment confirmation on the payment page.', 'success');
                    } else if (response == 'already_joined') {
                        Swal.fire('Error!', 'You have already joined this event.', 'error');
                    } else {
                        Swal.fire('Error!', 'There was an issue joining the event. Please try again.', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Unable to process your request. Please try again.', 'error');
                }
            });
        }
    });
});


    });
    </script>
</body>
</html>