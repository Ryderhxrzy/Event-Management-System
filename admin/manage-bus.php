<?php 
    include_once '../includes/config/db_connect.php';

    $coursesQuery = "SELECT course_id, course_code, course_name FROM courses ORDER BY course_code";
    $coursesResult = $conn->query($coursesQuery);

    // Fetch year levels
    $yearLevelsQuery = "SELECT year_id, year_name FROM year_levels ORDER BY year_id";
    $yearLevelsResult = $conn->query($yearLevelsQuery);

    // Fetch sections
    $sectionsQuery = "SELECT section_id, section_number FROM sections ORDER BY section_number";
    $sectionsResult = $conn->query($sectionsQuery);

    $eventQuery = "SELECT event_id, title FROM events ORDER BY event_id";
    $eventResult = $conn->query($eventQuery);

    $busQuery = "SELECT * FROM bus_information";
    $busResult = $conn->query($busQuery);

    $busCompanyName = "SELECT bus_id, bus_company_name FROM bus_contact";
    $busCompanyResult = $conn->query($busCompanyName);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bus - BCP Event System</title>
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
                    <h1><i class="fa fa-bus" aria-hidden="true"></i> Manage Bus</h1>
                    <p class="subtitle">Add, update, or remove bus information</p>
                </div>
                <button class="btn btn-primary view-document" style="margin-bottom: 15px;" data-toggle="modal" data-target="#addBusModal">
                    <i class="fa fa-plus"></i> Add Bus
                </button>

                <div class="panel panel-default">
                    <div class="panel-heading">
                        List of Bus
                    </div>
                    <div class="panel-body">
                        <div class="panel-responsive" id="bus">
                            <div class="table-responsive">
                                <table id="busTable" class="display responsive nowrap" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Bus Company Name</th>
                                            <th>Plate Number</th>
                                            <th>Driver Name</th>
                                            <th>Driver Contact</th>
                                            <th>Bus Number</th>
                                            <th>Bus Capacity</th>
                                            <th>Allowed Courses</th>
                                            <th>Allowed Year Levels</th>
                                            <th>Allowed Sections</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php while ($bus = $busResult->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($bus['bus_information_id']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_company_name']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_plate_number']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_driver_name']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_driver_contact_number']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_number']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_capacity']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['course_allowed']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['year_level_allowed']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['section_allowed']); ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <!-- Edit Button -->
                                                    <button class="btn btn-success btn-sm action-btn edit-btn" data-id="<?php echo $bus['bus_information_id']; ?>">
                                                        <i class="fa fa-pencil"></i> Edit
                                                    </button>
                                                    <!-- Delete Button -->
                                                    <button class="btn btn-danger btn-sm action-btn delete-btn" data-id="<?php echo $bus['bus_information_id']; ?>">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Adding Bus Information -->
    <div class="modal fade" id="addBusModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="modal-title" id="addBusModalLabel">Add Bus Information</h5>
                </div>
                <div class="modal-body">
                    <form id="addBusForm" type="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bus_company_name">Bus Company Name <span class="asterisk">*</span></label>
                                    <select class="form-control" id="bus_company_name" name="bus_company_name">
                                        <option value="" selected>Select Bus Company Name</option>
                                        <?php while($bus_company_name = $busCompanyResult->fetch_assoc()): ?>
                                            <option value="<?php echo htmlspecialchars($bus_company_name['bus_company_name']); ?>" 
                                                    data-bus-id="<?php echo htmlspecialchars($bus_company_name['bus_id']); ?>">
                                                <?php echo htmlspecialchars($bus_company_name['bus_company_name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bus_plate_number">Bus Plate Number <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" id="bus_plate_number" name="bus_plate_number" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bus_driver_name">Driver Name <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" id="bus_driver_name" name="bus_driver_name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bus_driver_contact_number">Driver Contact Number <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" id="bus_driver_contact_number" name="bus_driver_contact_number" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bus_number">Bus Number <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" id="bus_number" name="bus_number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bus_capacity">Bus Capacity <span class="asterisk">*</span></label>
                                    <input type="number" class="form-control" id="bus_capacity" name="bus_capacity" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="course_allowed">Courses Allowed <span class="asterisk">*</span></label>
                                    <select class="form-control" name="course[]" multiple required>
                                        <?php while($course = $coursesResult->fetch_assoc()): ?>
                                            <option value="<?php echo htmlspecialchars($course['course_code']); ?>" 
                                                    data-course-id="<?php echo htmlspecialchars($course['course_id']); ?>"
                                                    title="<?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>">
                                                <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="year_level_allowed">Year Levels Allowed <span class="asterisk">*</span></label>
                                    <select class="form-control" name="year_level[]" multiple required>
                                        <?php while($year = $yearLevelsResult->fetch_assoc()): ?>
                                            <option value="<?php echo htmlspecialchars($year['year_name']); ?>"
                                                    data-year-id="<?php echo htmlspecialchars($year['year_id']); ?>">
                                                <?php echo htmlspecialchars($year['year_name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="section_allowed">Sections Allowed <span class="asterisk">*</span></label>
                                    <select class="form-control" name="section[]" multiple required>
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
                        
                        <div class="form-group">
                            <label for="event_id">Event</label>
                            <input type="hidden" name="bus_id" id="hidden_bus_id">
                            <input type="hidden" name="event_id" class="form-control" id="event_id" value="" readonly>
                            <input type="text" name="event_title" class="form-control" id="event_title" value="" readonly>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save Bus</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editBusModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="modal-title" id="editBusModalLabel">Edit Bus Information</h5>
                </div>
                <div class="modal-body">
                    <form id="editBusForm">
                        <input type="hidden" id="edit_bus_information_id" name="bus_information_id">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_bus_company_name">Bus Company Name <span class="asterisk">*</span></label>
                                    <select class="form-control" id="edit_bus_company_name" name="bus_company_name">
                                        <option value="" selected>Select Bus Company Name</option>
                                        <?php 
                                        // Reset the pointer of the result set
                                        $busCompanyResult->data_seek(0);
                                        while($bus_company_name = $busCompanyResult->fetch_assoc()): 
                                        ?>
                                            <option value="<?php echo htmlspecialchars($bus_company_name['bus_company_name']); ?>" 
                                                    data-bus-id="<?php echo htmlspecialchars($bus_company_name['bus_id']); ?>">
                                                <?php echo htmlspecialchars($bus_company_name['bus_company_name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_bus_plate_number">Bus Plate Number <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" id="edit_bus_plate_number" name="bus_plate_number" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_bus_driver_name">Driver Name <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" id="edit_bus_driver_name" name="bus_driver_name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_bus_driver_contact_number">Driver Contact Number <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" id="edit_bus_driver_contact_number" name="bus_driver_contact_number" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_bus_number">Bus Number <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" id="edit_bus_number" name="bus_number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_bus_capacity">Bus Capacity <span class="asterisk">*</span></label>
                                    <input type="number" class="form-control" id="edit_bus_capacity" name="bus_capacity" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_course_allowed">Courses Allowed <span class="asterisk">*</span></label>
                                    <select class="form-control" id="edit_course_allowed" name="course[]" multiple required>
                                        <?php 
                                        // Reset the pointer of the result set
                                        $coursesResult->data_seek(0);
                                        while($course = $coursesResult->fetch_assoc()): 
                                        ?>
                                            <option value="<?php echo htmlspecialchars($course['course_code']); ?>" 
                                                    data-course-id="<?php echo htmlspecialchars($course['course_id']); ?>"
                                                    title="<?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>">
                                                <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_year_level_allowed">Year Levels Allowed <span class="asterisk">*</span></label>
                                    <select class="form-control" id="edit_year_level_allowed" name="year_level[]" multiple required>
                                        <?php 
                                        // Reset the pointer of the result set
                                        $yearLevelsResult->data_seek(0);
                                        while($year = $yearLevelsResult->fetch_assoc()): 
                                        ?>
                                            <option value="<?php echo htmlspecialchars($year['year_name']); ?>"
                                                    data-year-id="<?php echo htmlspecialchars($year['year_id']); ?>">
                                                <?php echo htmlspecialchars($year['year_name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_section_allowed">Sections Allowed <span class="asterisk">*</span></label>
                                    <select class="form-control" id="edit_section_allowed" name="section[]" multiple required>
                                        <?php 
                                        // Reset the pointer of the result set
                                        $sectionsResult->data_seek(0);
                                        while($section = $sectionsResult->fetch_assoc()): 
                                        ?>
                                            <option value="<?php echo htmlspecialchars($section['section_number']); ?>"
                                                    data-section-id="<?php echo htmlspecialchars($section['section_id']); ?>">
                                                <?php echo htmlspecialchars($section['section_number']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_event_id">Event</label>
                            <input type="hidden" name="bus_id" id="edit_hidden_bus_id">
                            <input type="hidden" name="event_id" class="form-control" id="edit_event_id" readonly>
                            <input type="text" name="event_title" class="form-control" id="edit_event_title" readonly>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Update Bus</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="../assets/js/script.js"></script>

    <script>
        $(document).ready(function() {
            // Handle the delete button click
            $(".delete-btn").click(function() {
                // Get the bus ID from the data-id attribute
                var busId = $(this).data('id');

                // Show SweetAlert confirmation
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Send AJAX request to delete the bus
                        $.ajax({
                            url: 'delete_bus.php',  // The PHP file that handles deletion
                            type: 'POST',
                            data: { bus_id: busId },
                            success: function(response) {
                                if (response === "success") {
                                    // Success: Show a success alert
                                    Swal.fire(
                                        'Deleted!',
                                        'The bus information has been deleted.',
                                        'success'
                                    ).then(() => {
                                        // Optionally, remove the row from the table after deletion
                                        $("button[data-id='" + busId + "']").closest('tr').remove();
                                    });
                                } else {
                                    // Error: Show an error alert
                                    Swal.fire(
                                        'Error!',
                                        'There was a problem deleting the bus information.',
                                        'error'
                                    );
                                }
                            },
                            error: function() {
                                // If there's an error with the AJAX request
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong with the request.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            var table = $('#busTable').DataTable({
                responsive: true
            });
        });

        $(document).ready(function() {
            // When a bus company is selected
            $('#bus_company_name').on('change', function() {
                var busCompanyName = $(this).val();  // Get the selected bus company name

                // Make an AJAX request to fetch the event_id and event_title based on the bus company
                $.ajax({
                    type: 'POST',
                    url: 'get_event_by_bus.php',  // PHP file to fetch event details
                    data: { bus_company_name: busCompanyName },  // Send bus company name
                    success: function(response) {
                        // Assuming response contains JSON with event_id and event_title
                        var data = JSON.parse(response);

                        if (data.success) {
                            // Populate the event_id input field and show event title
                            $('#event_id').val(data.event_id);  // Set event_id field
                            $('#event_title').val(data.event_title);  // Display event title (if needed)
                            $('#hidden_bus_id').val(data.bus_id);
                        } else {
                            // Handle if no event is found for the selected bus company
                            $('#event_id').val('');  // Clear event_id field
                            $('#event_title').val('');  // Clear event title
                            $('#hidden_bus_id').val('');
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while fetching the event. Please try again.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });
        });

        $(document).ready(function() {
            // Form submission handler
            $('#addBusForm').on('submit', function(e) {
                e.preventDefault();
                
                // Get form data
                var formData = $(this).serialize();
                
                // AJAX request to submit the form
                $.ajax({
                    type: 'POST',
                    url: 'action/add_bus.php', // Save the PHP code above to this file
                    data: formData,
                    dataType: 'json',
                    beforeSend: function() {
                        // Show loading message
                        Swal.fire({
                            title: 'Processing...',
                            text: 'Please wait while we save the bus information.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        if (response.success) {
                            // Show success message
                            Swal.fire({
                                title: 'Success!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Reload the page to refresh the data table
                                    location.reload();
                                }
                            });
                        } else {
                            // Show error message
                            Swal.fire({
                                title: 'Error!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Show error message on AJAX failure
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while processing your request. Please try again.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                        console.error(xhr.responseText);
                    }
                });
            });
            
            // Add validation for the form fields
            $('#bus_company_name, #bus_plate_number, #bus_driver_name, #bus_driver_contact_number, #bus_number, #bus_capacity').on('input', function() {
                // Remove any error styling when user starts typing
                $(this).removeClass('is-invalid');
            });
            
            // Add validation for multiple select fields
            $('select[name="course[]"], select[name="year_level[]"], select[name="section[]"]').on('change', function() {
                // Remove any error styling when user makes a selection
                $(this).removeClass('is-invalid');
            });
        });

    $(document).ready(function() {
        // Edit bus button click handler
        $(document).on('click', '.edit-btn', function() {
            var busId = $(this).data('id');
            
            // Show loading while fetching data
            Swal.fire({
                title: 'Loading...',
                text: 'Fetching bus information',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Make AJAX request to get bus information
            $.ajax({
                url: 'action/get_bus_info.php',
                type: 'POST',
                data: { bus_information_id: busId },
                dataType: 'json',
                success: function(data) {
                    // Close the loading dialog
                    Swal.close();
                    
                    if (data.success) {
                        // Populate the form with the retrieved bus information
                        $('#edit_bus_information_id').val(data.bus.bus_information_id);
                        $('#edit_bus_company_name').val(data.bus.bus_company_name);
                        $('#edit_bus_plate_number').val(data.bus.bus_plate_number);
                        $('#edit_bus_driver_name').val(data.bus.bus_driver_name);
                        $('#edit_bus_driver_contact_number').val(data.bus.bus_driver_contact_number);
                        $('#edit_bus_number').val(data.bus.bus_number);
                        $('#edit_bus_capacity').val(data.bus.bus_capacity);
                        $('#edit_hidden_bus_id').val(data.bus.bus_id);
                        $('#edit_event_id').val(data.bus.event_id);
                        $('#edit_event_title').val(data.bus.event_title || '');
                        
                        // Handle multiple select fields - Courses
                        var courses = data.bus.course_allowed.split(', ');
                        $('#edit_course_allowed').val(courses);
                        
                        // Handle multiple select fields - Year Levels
                        var yearLevels = data.bus.year_level_allowed.split(', ');
                        $('#edit_year_level_allowed').val(yearLevels);
                        
                        // Handle multiple select fields - Sections
                        var sections = data.bus.section_allowed.split(', ');
                        $('#edit_section_allowed').val(sections);
                        
                        // Show the edit modal
                        $('#editBusModal').modal('show');
                    } else {
                        // Show error message
                        Swal.fire({
                            title: 'Error!',
                            text: data.message || 'Could not fetch bus information.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function() {
                    // Close the loading dialog
                    Swal.close();
                    
                    // Show error message
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to fetch bus information. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
        
        // Handle edit bus form submission
        $('#editBusForm').on('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            var formData = $(this).serialize();
            
            // Show loading while processing
            Swal.fire({
                title: 'Processing...',
                text: 'Updating bus information',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Make AJAX request to update bus information
            $.ajax({
                url: 'action/update_bus.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Show success message
                        Swal.fire({
                            title: 'Success!',
                            text: response.message || 'Bus information updated successfully.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Close the modal and reload the page
                                $('#editBusModal').modal('hide');
                                location.reload();
                            }
                        });
                    } else {
                        // Show error message
                        Swal.fire({
                            title: 'Error!',
                            text: response.message || 'Failed to update bus information.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function() {
                    // Show error message
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred while updating the bus information. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
        
        // When bus company is changed in the edit modal
        $('#edit_bus_company_name').on('change', function() {
            var busCompanyName = $(this).val();
            
            // Make AJAX request to fetch the event_id and event_title based on the bus company
            $.ajax({
                type: 'POST',
                url: 'get_event_by_bus.php',
                data: { bus_company_name: busCompanyName },
                success: function(response) {
                    var data = JSON.parse(response);
                    
                    if (data.success) {
                        // Populate the event fields
                        $('#edit_event_id').val(data.event_id);
                        $('#edit_event_title').val(data.event_title);
                        $('#edit_hidden_bus_id').val(data.bus_id);
                    } else {
                        // Clear the event fields
                        $('#edit_event_id').val('');
                        $('#edit_event_title').val('');
                        $('#edit_hidden_bus_id').val('');
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred while fetching the event. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
    });
    </script>
</body>
</html>
