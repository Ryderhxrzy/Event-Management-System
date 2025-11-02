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

    $coursesQuery1 = "SELECT course_id, course_code, course_name FROM courses ORDER BY course_code";
    $coursesResult1 = $conn->query($coursesQuery1);

    // Fetch year levels
    $yearLevelsQuery1 = "SELECT year_id, year_name FROM year_levels ORDER BY year_id";
    $yearLevelsResult1 = $conn->query($yearLevelsQuery1);

    // Fetch sections
    $sectionsQuery1 = "SELECT section_id, section_number FROM sections ORDER BY section_number";
    $sectionsResult1 = $conn->query($sectionsQuery1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Event - BCP Event System</title>
    <link rel="shortcut icon" type="image/x-icon" href="../assets/image/bcp.ico">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="assets/styles.css">

    <style>
        /* Make modal wider */
        #outsideFields .row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        #outsideFields .col-md-6 {
            flex: 1;
            min-width: 300px; /* Set a minimum width to avoid squishing */
        }

        #outsideFields h4 {
            margin-bottom: 15px;
        }

    </style>

</head>
<body>
    <div class="preloader"></div>
    <?php include_once '../includes/admin_header.php' ?>

    <div class="mcw">
        <div class="cv">
            <div class="content">
                <div class="page-title-container">
                    <h1><i class="fa fa-calendar" aria-hidden="true"></i> Manage Event</h1>
                    <p class="subtitle">Create, schedule, and manage upcoming events effectively</p>
                </div>

                <button class="btn btn-primary view-document" style="margin-bottom: 15px;" data-toggle="modal" data-target="#addEventModal">
                    <i class="fa fa-plus"></i> Add Event
                </button>

                <div class="panel panel-default">
                    <div class="panel-heading">
                        List of Events
                    </div>
                    <div class="panel-body">
                        <div class="filter-container"></div>
                        <div class="panel-responsive" id="event">
                            <div class="table-responsive">
                                <table id="eventTable" class="display responsive nowrap" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Organizer</th>
                                            <th>Capacity</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $query = "SELECT * FROM events ORDER BY event_id ASC";
                                        $result = $conn->query($query); 
                                        
                                        if ($result && $result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td>" . htmlspecialchars($row['event_id']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['event_organizer']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['event_capacity']) . "</td>";
                                                echo "<td>";
                                                echo "<div class='btn-group' role='group'>";

                                                // Edit button (with pencil icon for editing)
                                                echo "<button class='btn btn-success btn-sm action-btn edit-btn' data-id='" . $row['event_id'] . "'>
                                                <i class='fa fa-pencil'></i> Edit
                                                </button>";

                                                // Delete button (with trash icon for deleting)
                                                echo "<button class='btn btn-danger btn-sm action-btn delete-btn' data-id='" . $row['event_id'] . "'>
                                                <i class='fa fa-trash'></i> Delete
                                                </button>";

                                                // View Details button (with info-circle icon for details)
                                                echo "<button class='btn btn-info btn-sm action-btn view-details-btn' data-id='" . $row['event_id'] . "' data-toggle='modal' data-target='#eventDetailsModal'>
                                                        <i class='fa fa-info-circle'></i> Details
                                                    </button>";
                                                echo "</div>";
                                                echo "</td>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='6' style='text-align:center;'>No events found.</td></tr>";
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

    <!-- Add Event Modal -->
    <div class="modal fade" id="addEventModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form id="addEventForm" method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title" id="addEventModalLabel">Create New Event</h4>
                        <span style="font-style: italic;">All information with <span class="asterisk">*</span> are required</span>
                    </div>
                    <div class="modal-body">
                        <!-- Event Title -->
                        <div class="form-group">
                            <label>Event Title <span class="asterisk">*</span></label>
                            <input type="text" class="form-control" name="title" required>
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label>Description <span class="asterisk">*</span></label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Event Organizer <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" name="event_organizer" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Event Capacity <span class="asterisk">*</span></label>
                                    <input type="number" class="form-control" name="event_capacity" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Upload Event Poster</label>
                                    <input type="file" class="form-control-file" name="event_poster" accept="image/*">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Registration Deadline <span class="asterisk">*</span></label>
                                    <input type="datetime-local" class="form-control" name="registration_deadline" required>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Required + Price -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Payment Required? <span class="asterisk">*</span></label>
                                    <select class="form-control" name="payment_required" id="payment_required" required>
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6" id="priceField" style="display: none;">
                                <div class="form-group">
                                    <label>Price <span class="asterisk">*</span></label>
                                    <input type="number" class="form-control" name="price" step="0.01">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Certificate Issuance? <span class="asterisk">*</span></label>
                            <select class="form-control" name="certificate_issuance" id="certificate_issuance" required>
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        <div class="form-group" id="certificateTypeField" style="display: none;">
                            <label>Certificate Type <span class="asterisk">*</span></label>
                            <select class="form-control" name="certificate_type">
                                <option value="Digital">Digital</option>
                                <option value="Physical">Physical</option>
                            </select>
                        </div>

                        <!-- Start Date, End Date, and Number of Days -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Start Date <span class="asterisk">*</span></label>
                                    <input type="datetime-local" class="form-control" name="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>End Date <span class="asterisk">*</span></label>
                                    <input type="datetime-local" class="form-control" name="end_date" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Number of Days</label>
                                    <input type="number" class="form-control" name="no_of_days" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Location and Event Outside? -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Location/Venue <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" name="location" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Is the event outside? <span class="asterisk">*</span></label>
                                    <select class="form-control" name="is_outside" id="is_outside" required>
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Event Type -->
                        <div class="form-group">
                            <label>Event Type <span class="asterisk">*</span></label>
                            <select class="form-control" name="event_type" required>
                                <option value="Seminar">Seminar</option>
                                <option value="Workshop">Workshop</option>
                                <option value="Field Trip/Tour">Field Trip/Tour</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>

                        <!-- Courses, Year Levels, and Sections -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Courses <span class="asterisk">*</span></label>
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
                                <span class="asterisk" style="font-style: italic;">
                                    Note: Hover over a course to view the full name.
                                </span>                        
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Year Levels <span class="asterisk">*</span></label>
                                    <select class="form-control" name="year_level[]" multiple required>
                                        <?php while($year = $yearLevelsResult->fetch_assoc()): ?>
                                            <option value="<?php echo htmlspecialchars($year['year_name']); ?>"
                                                    data-year-id="<?php echo htmlspecialchars($year['year_id']); ?>">
                                                <?php echo htmlspecialchars($year['year_name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <span class="asterisk" style="font-style: italic;">
                                    Hold ctrl to select multiple courses
                                </span>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Sections <span class="asterisk">*</span></label>
                                    <select class="form-control" name="section[]" multiple required>
                                        <?php while($section = $sectionsResult->fetch_assoc()): ?>
                                            <option value="<?php echo htmlspecialchars($section['section_number']); ?>"
                                                    data-section-id="<?php echo htmlspecialchars($section['section_id']); ?>">
                                                <?php echo htmlspecialchars($section['section_number']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <span class="asterisk" style="font-style: italic;">
                                    or hold click and drag from top to bottom.
                                </span>
                            </div>
                        </div>

                        <!-- Additional Fields for Outside Events -->
                        <div id="outsideFields" style="display: none;">
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <h4>Bus Provider Details <span class="asterisk">*</span></h4>
                                    <div class="form-group">
                                        <label>Provider Company Name <span class="asterisk">*</span></label>
                                        <input type="text" class="form-control" name="provider_name">
                                    </div>
                                    <div class="form-group">
                                        <label>Provider Contact Person <span class="asterisk">*</span></label>
                                        <input type="text" class="form-control" name="provider_contact_person">
                                    </div>
                                    <div class="form-group">
                                        <label>Provider Contact Number <span class="asterisk">*</span></label>
                                        <input type="text" class="form-control" name="provider_contact_number">
                                    </div>
                                    <div class="form-group">
                                        <label>Provider Email <span class="asterisk">*</span></label>
                                        <input type="text" class="form-control" name="provider_email">
                                    </div>
                                    <div class="form-group">
                                        <label>Provider Address <span class="asterisk">*</span></label>
                                        <input type="text" class="form-control" name="provider_address">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h4>Hotel Provider Details</h4>
                                    <div class="form-group">
                                        <label>Hotel Name <span class="asterisk">*</span></label>
                                        <input type="text" class="form-control" name="hotel_name">
                                    </div>
                                    <div class="form-group">
                                        <label>Hotel Contact Person <span class="asterisk">*</span></label>
                                        <input type="text" class="form-control" name="hotel_contact_person">
                                    </div>
                                    <div class="form-group">
                                        <label>Hotel Contact Number <span class="asterisk">*</span></label>
                                        <input type="text" class="form-control" name="hotel_contact_number">
                                    </div>
                                    <div class="form-group">
                                        <label>Hotel Email <span class="asterisk">*</span></label>
                                        <input type="email" class="form-control" name="hotel_email">
                                    </div>
                                    <div class="form-group">
                                        <label>Hotel Address <span class="asterisk">*</span></label>
                                        <input type="text" class="form-control" name="hotel_address">
                                    </div>
                                    <div class="form-group">
                                        <label>Notes <span class="asterisk">*</span></label>
                                        <textarea class="form-control" name="hotel_notes" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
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
                                </div>
                            </div>
                        </div>

                        <!-- Academic Information Card -->
                        <div class="col-md-6">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Bus Provider Information</h3>
                                </div>
                                <div class="panel-body" id="bus-info">
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Registration Requirements Card -->
                        <div class="col-md-6">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Hotel Provider Information</h3>
                                </div>
                                <div class="panel-body" id="hotel-info">
                                    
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

    <div class="modal fade" id="editEventModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="editEventForm" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="editEventModalLabel">Edit Event</h4>
                    <span style="font-style: italic;">All information with <span class="asterisk">*</span> are required</span>
                </div>
                <div class="modal-body">
                    <!-- Event Title -->
                    <div class="form-group">
                        <input type="hidden" name="event_id" id="event_id">
                        <label>Edit Event Title <span class="asterisk">*</span></label>
                        <input type="text" class="form-control" name="edit_title" required>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label>Edit Description <span class="asterisk">*</span></label>
                        <textarea class="form-control" name="edit_description" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Edit Event Organizer <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" name="edit_event_organizer" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Edit Event Capacity <span class="asterisk">*</span></label>
                                <input type="number" class="form-control" name="edit_event_capacity" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Edit Upload Event Poster</label>
                                <input type="file" class="form-control-file" name="edit_event_poster" accept="image/*" id="edit_event_poster_input">
                            </div>
                            <img id="edit_event_poster_preview" src="" alt="Event Poster" style="max-width: 200px; display: none;">
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Edit Registration Deadline <span class="asterisk">*</span></label>
                                <input type="datetime-local" class="form-control" name="edit_registration_deadline" required>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Required + Price -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Edit Payment Required? <span class="asterisk">*</span></label>
                                <select class="form-control" name="edit_payment_required" id="edit_payment_required" required>
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6" id="editPriceField" style="display: none;">
                            <div class="form-group">
                                <label>Edit Price <span class="asterisk">*</span></label>
                                <input type="number" class="form-control" name="edit_price" step="0.01">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Edit Certificate Issuance? <span class="asterisk">*</span></label>
                        <select class="form-control" name="edit_certificate_issuance" id="edit_certificate_issuance" required>
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>

                    <div class="form-group" id="editCertificateTypeField" style="display: none;">
                        <label>Edit Certificate Type <span class="asterisk">*</span></label>
                        <select class="form-control" name="edit_certificate_type">
                            <option value="Digital">Digital</option>
                            <option value="Physical">Physical</option>
                        </select>
                    </div>

                    <!-- Start Date, End Date, and Number of Days -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Edit Start Date <span class="asterisk">*</span></label>
                                <input type="datetime-local" class="form-control" name="edit_start_date" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Edit End Date <span class="asterisk">*</span></label>
                                <input type="datetime-local" class="form-control" name="edit_end_date" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Edit Number of Days</label>
                                <input type="number" class="form-control" name="edit_no_of_days" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Location and Event Outside? -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Edit Location/Venue <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" name="edit_location" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Edit Is the event outside? <span class="asterisk">*</span></label>
                                <select class="form-control" name="edit_is_outside" id="edit_is_outside" required>
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Event Type -->
                    <div class="form-group">
                        <label>Edit Event Type <span class="asterisk">*</span></label>
                        <select class="form-control" name="edit_event_type" required>
                            <option value="Seminar">Seminar</option>
                            <option value="Workshop">Workshop</option>
                            <option value="Field Trip/Tour">Field Trip/Tour</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>

                    <!-- Courses, Year Levels, and Sections -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Edit Courses <span class="asterisk">*</span></label>
                                <select class="form-control" name="edit_course[]" multiple required>
                                    <?php while($course1 = $coursesResult1->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($course1['course_code']); ?>" 
                                                data-course-id="<?php echo htmlspecialchars($course1['course_id']); ?>"
                                                title="<?php echo htmlspecialchars($course1['course_code'] . ' - ' . $course1['course_name']); ?>">
                                            <?php echo htmlspecialchars($course1['course_code'] . ' - ' . $course1['course_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <span class="asterisk" style="font-style: italic;">
                                Note: Hover over a course to view the full name.
                            </span>                        
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Edit Year Levels <span class="asterisk">*</span></label>
                                <select class="form-control" name="edit_year_level[]" multiple required>
                                    <?php while($year1 = $yearLevelsResult1->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($year1['year_name']); ?>"
                                                data-year-id="<?php echo htmlspecialchars($year1['year_id']); ?>">
                                            <?php echo htmlspecialchars($year1['year_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <span class="asterisk" style="font-style: italic;">
                                Hold ctrl to select multiple courses
                            </span>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Edit Sections <span class="asterisk">*</span></label>
                                <select class="form-control" name="edit_section[]" multiple required>
                                    <?php while($section1 = $sectionsResult1->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($section1['section_number']); ?>"
                                                data-section-id="<?php echo htmlspecialchars($section1['section_id']); ?>">
                                            <?php echo htmlspecialchars($section1['section_number']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <span class="asterisk" style="font-style: italic;">
                                or hold click and drag from top to bottom.
                            </span>
                        </div>
                    </div>

                    <!-- Additional Fields for Outside Events -->
                    <div id="editOutsideFields" style="display: none;">
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <h4>Edit Bus Provider Details <span class="asterisk">*</span></h4>
                                <div class="form-group">
                                    <label>Edit Provider Company Name <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" name="edit_provider_name">
                                </div>
                                <div class="form-group">
                                    <label>Edit Provider Contact Person <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" name="edit_provider_contact_person">
                                </div>
                                <div class="form-group">
                                    <label>Edit Provider Contact Number <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" name="edit_provider_contact_number">
                                </div>
                                <div class="form-group">
                                    <label>Edit Provider Email <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" name="edit_provider_email">
                                </div>
                                <div class="form-group">
                                    <label>Edit Provider Address <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" name="edit_provider_address">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h4>Edit Hotel Provider Details</h4>
                                <div class="form-group">
                                    <label>Edit Hotel Name <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" name="edit_hotel_name">
                                </div>
                                <div class="form-group">
                                    <label>Edit Hotel Contact Person <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" name="edit_hotel_contact_person">
                                </div>
                                <div class="form-group">
                                    <label>Edit Hotel Contact Number <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" name="edit_hotel_contact_number">
                                </div>
                                <div class="form-group">
                                    <label>Edit Hotel Email <span class="asterisk">*</span></label>
                                    <input type="email" class="form-control" name="edit_hotel_email">
                                </div>
                                <div class="form-group">
                                    <label>Edit Hotel Address <span class="asterisk">*</span></label>
                                    <input type="text" class="form-control" name="edit_hotel_address">
                                </div>
                                <div class="form-group">
                                    <label>Edit Hotel Notes</label>
                                    <textarea class="form-control" name="edit_hotel_notes" rows="5"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="editEventBtn">Save Changes</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>



    <script src="../assets/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            // When a Details button is clicked
            $('.view-details-btn').on('click', function () {
                var eventId = $(this).data('id'); // Get event_id from the button data-id attribute
                $('.preloader').show();

                // Send AJAX request to fetch event details
                $.ajax({
                    url: 'get-event-details.php', // File that fetches event details
                    method: 'GET',
                    data: { event_id: eventId },
                    success: function (response) {
                        $('.preloader').hide();

                        // Assuming the response is JSON, parse it
                        var data = JSON.parse(response);

                        $('#event-info').html(`
                            <div class="row">
                                <div class="col-md-6">
                                    <p style="display: none;"><strong>Event ID:</strong> ${data.event_id}</p>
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
                                    <p><strong>Payment Required:</strong> ${data.payment_required ? 'Yes' : 'No'}</p>
                                    <p><strong>Price:</strong> ${data.price ? '₱' + data.price : 'N/A'}</p>
                                    <p><strong>Certificate Issuance:</strong> ${data.certificate_issuance ? 'Yes' : 'No'}</p>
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

                        // Populate Bus provider information
                        $('#bus-info').html(`
                            <p><strong>Bus Name:</strong> ${data.bus_company_name}</p>
                            <p><strong>Contact Person:</strong> ${data.provider_contact_person}</p>
                            <p><strong>Contact Number:</strong> ${data.provider_contact_number}</p>
                            <p><strong>Email:</strong> ${data.provider_email}</p>
                            <p><strong>Address:</strong> ${data.provider_address}</p>
                        `);

                        // Populate Hotel provider information
                        $('#hotel-info').html(`
                            <p><strong>Hotel Name:</strong> ${data.hotel_name}</p>
                            <p><strong>Contact Person:</strong> ${data.hotel_contact_person}</p>
                            <p><strong>Contact Number:</strong> ${data.hotel_contact_number}</p>
                            <p><strong>Email:</strong> ${data.hotel_email}</p>
                            <p><strong>Address:</strong> ${data.hotel_address}</p>
                            <p><strong>Notes:</strong> ${data.notes || 'N/A'}</p>
                        `);
                    },
                    error: function () {
                        alert('Error fetching event details.');
                    }
                });
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            var table = $('#eventTable').DataTable({
                responsive: true
            });

            const addEventForm = document.getElementById("addEventForm");
            
            addEventForm.addEventListener("submit", function(event) {
                event.preventDefault(); // Prevent normal form submission
                
                // Form validation
                let isValid = true;
                const requiredFields = addEventForm.querySelectorAll("[required]");
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add("is-invalid");
                    } else {
                        field.classList.remove("is-invalid");
                    }
                });
                
                // Check if payment is required but price is not set
                if (document.getElementById("payment_required").value === "1" && 
                    (!document.querySelector("input[name='price']").value || 
                    document.querySelector("input[name='price']").value <= 0)) {
                    isValid = false;
                    document.querySelector("input[name='price']").classList.add("is-invalid");
                }
                
                // Validate certificate type if certificate issuance is true
                if (document.getElementById("certificate_issuance").value === "1" && 
                    !document.querySelector("select[name='certificate_type']").value) {
                    isValid = false;
                    document.querySelector("select[name='certificate_type']").classList.add("is-invalid");
                }
                
                // Additional validations for outside events with 2+ days
                if (document.getElementById("is_outside").value === "1" && 
                    parseInt(document.querySelector("input[name='no_of_days']").value) >= 2) {
                    
                    const outsideFields = ["provider_name", "provider_contact_person", "provider_contact_number", 
                                        "provider_email", "provider_address"];
                    
                    outsideFields.forEach(field => {
                        const input = document.querySelector(`input[name='${field}']`);
                        if (!input.value.trim()) {
                            isValid = false;
                            input.classList.add("is-invalid");
                        } else {
                            input.classList.remove("is-invalid");
                        }
                    });
                }
                
                if (!isValid) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Please fill in all required fields correctly.',
                        confirmButtonColor: '#d33'
                    });
                    return;
                }
                
                // Show preloader
                $('.preloader').show();
                
                // Create FormData object from the form
                const formData = new FormData(this);
                
                // Send the AJAX request
                fetch('action/add_events.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    // Hide preloader
                    document.querySelector('.preloader').style.display = 'none';
                    
                    if (data.status === 'success') {
                        // Reset form
                        addEventForm.reset();
                        
                        // Close modal
                        $('#addEventModal').modal('hide');
                        
                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: data.message || 'Event has been successfully added.',
                            confirmButtonColor: '#3085d6'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Reload the page to update the events table
                                location.reload();
                            }
                        });
                    } else {
                        // Show error message
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: data.message || 'There was an error adding the event. Please try again.',
                            confirmButtonColor: '#d33'
                        });
                    }
                })
                .catch(error => {
                    // Hide preloader
                    $('.preloader').hide();
                    
                    // Show error message for network errors
                    Swal.fire({
                        icon: 'error',
                        title: 'Connection Error',
                        text: 'There was a problem connecting to the server. Please check your connection and try again.',
                        confirmButtonColor: '#d33'
                    });
                    console.error('Error:', error);
                });
            });
            
            // Additional form field validation visual cues
            const formFields = addEventForm.querySelectorAll('input, select, textarea');
            formFields.forEach(field => {
                field.addEventListener('input', function() {
                    if (this.hasAttribute('required') && !this.value.trim()) {
                        this.classList.add('is-invalid');
                    } else {
                        this.classList.remove('is-invalid');
                    }
                });
            });
        });


        $(document).ready(function() {
            // Trigger edit button click
            $('.edit-btn').on('click', function() {
                var eventId = $(this).data('id'); // Get event_id from the button's data-id attribute
                $('.preloader').show(); // Show preloader

                // Make AJAX request to fetch event data
                $.ajax({
                    url: 'edit_event_details.php', // PHP file to fetch event details
                    method: 'GET',
                    data: { event_id: eventId },
                    dataType: 'json',
                    success: function(response) {
                        // Hide preloader when the request is successful
                        $('.preloader').hide();

                        if (response.success) {
                            // Populate modal fields with event data
                            $('#event_id').val(response.data.event_id);
                            $('input[name="edit_title"]').val(response.data.title);
                            $('textarea[name="edit_description"]').val(response.data.description);
                            $('input[name="edit_event_organizer"]').val(response.data.event_organizer);
                            $('input[name="edit_event_capacity"]').val(response.data.event_capacity);
                            $('select[name="edit_event_type"]').val(response.data.event_type);
                            $('input[name="edit_registration_deadline"]').val(response.data.registration_deadline);
                            $('select[name="edit_payment_required"]').val(response.data.payment_required);
                            $('input[name="edit_price"]').val(response.data.price);
                            $('select[name="edit_certificate_issuance"]').val(response.data.certificate_issuance);
                            $('select[name="edit_certificate_type"]').val(response.data.certificate_type);
                            $('input[name="edit_start_date"]').val(response.data.start_date);
                            $('input[name="edit_end_date"]').val(response.data.end_date);
                            $('input[name="edit_no_of_days"]').val(response.data.no_of_days);
                            $('input[name="edit_location"]').val(response.data.location);
                            $('select[name="edit_is_outside"]').val(response.data.is_outside);

                            if (response.data.event_poster) {
                                $('#edit_event_poster_preview').attr('src', 'assets/poster/' + response.data.event_poster).show();
                            } else {
                                $('#edit_event_poster_preview').hide();
                            }

                            // Handle file input change to show preview
                            $('#edit_event_poster_input').change(function(event) {
                                const file = event.target.files[0];
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        $('#edit_event_poster_preview').attr('src', e.target.result).show();
                                    };
                                    reader.readAsDataURL(file);
                                }
                            });

                            const editPaymentSelect = document.getElementById("edit_payment_required");
                            const editPriceField = document.getElementById("editPriceField");
                            const editCertIssuanceSelect = document.getElementById("edit_certificate_issuance");
                            const editCertificateTypeField = document.getElementById("editCertificateTypeField");

                            function togglePriceField() {
                                editPriceField.style.display = editPaymentSelect.value === "1" ? "block" : "none";
                            }

                            function toggleCertificateField() {
                                editCertificateTypeField.style.display = editCertIssuanceSelect.value === "1" ? "block" : "none";
                            }

                            editPaymentSelect.addEventListener("change", togglePriceField);
                            editCertIssuanceSelect.addEventListener("change", toggleCertificateField);

                            togglePriceField();          // initial check
                            toggleCertificateField();

                            $.each(response.data.courses, function(index, value) {
                                var selectedCourses = value.split(',');  // Split by comma if it's a string like 'BSIT, BEED'
                                $('select[name="edit_course[]"] option').each(function() {
                                    if (selectedCourses.includes($(this).val())) {
                                        $(this).prop('selected', true);
                                    }
                                });
                            });

                            $.each(response.data.year_levels, function(index, value) {
                                var selectedYearLevels = value.split(',');  // Split by comma if it's a string like '1st Year, 2nd Year'
                                $('select[name="edit_year_level[]"] option').each(function() {
                                    if (selectedYearLevels.includes($(this).val())) {
                                        $(this).prop('selected', true);
                                    }
                                });
                            });

                            $.each(response.data.sections, function(index, value) {
                                var selectedSections = value.split(',');  // Split by comma if it's a string like '1, 4'
                                $('select[name="edit_section[]"] option').each(function() {
                                    if (selectedSections.includes($(this).val())) {
                                        $(this).prop('selected', true);
                                    }
                                });
                            });

                            // If event is outside, show additional fields
                            if (response.data.is_outside == 1) {
                                $('#editOutsideFields').show();
                                $('input[name="edit_provider_name"]').val(response.data.provider_name);
                                $('input[name="edit_provider_contact_person"]').val(response.data.provider_contact_person);
                                $('input[name="edit_provider_contact_number"]').val(response.data.provider_contact_number);
                                $('input[name="edit_provider_email"]').val(response.data.provider_email);
                                $('input[name="edit_provider_address"]').val(response.data.provider_address);
                                $('input[name="edit_hotel_name"]').val(response.data.hotel_name);
                                $('input[name="edit_hotel_contact_person"]').val(response.data.hotel_contact_person);
                                $('input[name="edit_hotel_contact_number"]').val(response.data.hotel_contact_number);
                                $('input[name="edit_hotel_email"]').val(response.data.hotel_email);
                                $('input[name="edit_hotel_address"]').val(response.data.hotel_address);
                                $('textarea[name="edit_hotel_notes"]').val(response.data.hotel_notes);
                            } else {
                                $('#editOutsideFields').hide();
                            }

                            // Show the modal
                            $('#editEventModal').modal('show');
                        } else {
                            // Show SweetAlert error if response.success is false
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed to load event details',
                                text: 'There was an error fetching the event details. Please try again.',
                                confirmButtonText: 'Okay'
                            });
                        }
                    },
                    error: function() {
                        // Hide preloader and show error message using SweetAlert
                        $('.preloader').hide();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error occurred',
                            text: 'An error occurred while fetching event details. Please try again later.',
                            confirmButtonText: 'Close'
                        });
                    }
                });
            });
        });



        document.addEventListener("DOMContentLoaded", function () {
            const paymentSelect = document.getElementById("payment_required");
            const priceField = document.getElementById("priceField");

            const certIssuanceSelect = document.getElementById("certificate_issuance");
            const certificateTypeField = document.getElementById("certificateTypeField");

            function togglePriceField() {
                priceField.style.display = paymentSelect.value === "1" ? "block" : "none";
                editPriceField.style.display = editPaymentSelect.value === "1" ? "block" : "none";
            }

            function toggleCertificateField() {
                certificateTypeField.style.display = certIssuanceSelect.value === "1" ? "block" : "none";
                editCertificateTypeField.style.display = editCertIssuanceSelect.value === "1" ? "block" : "none";
            }

            paymentSelect.addEventListener("change", togglePriceField);
            certIssuanceSelect.addEventListener("change", toggleCertificateField);
            editPaymentSelect.addEventListener("change", togglePriceField);
            editCertIssuanceSelect.addEventListener("change", toggleCertificateField);

            togglePriceField();          // initial check
            toggleCertificateField();    // initial check
        });

        // Add Event Fields
const startDateInput = document.querySelector('input[name="start_date"]');
const endDateInput = document.querySelector('input[name="end_date"]');
const noOfDaysInput = document.querySelector('input[name="no_of_days"]');
const isOutsideSelect = document.getElementById('is_outside');
const outsideFields = document.getElementById('outsideFields');

// Edit Event Fields
const editStartDateInput = document.querySelector('input[name="edit_start_date"]');
const editEndDateInput = document.querySelector('input[name="edit_end_date"]');
const editNoOfDaysInput = document.querySelector('input[name="edit_no_of_days"]');
const editIsOutsideSelect = document.getElementById('edit_is_outside');
const editOutsideFields = document.getElementById('editOutsideFields');

// Function for ADD
function calculateDays() {
    const start = new Date(startDateInput.value);
    const end = new Date(endDateInput.value);
    if (!isNaN(start) && !isNaN(end) && end > start) {
        const timeDiff = end - start;
        const days = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
        noOfDaysInput.value = days;

        toggleOutsideFields(days);
    } else {
        noOfDaysInput.value = '';
        outsideFields.style.display = 'none';
    }
}

function toggleOutsideFields(days) {
    if (isOutsideSelect.value === "1" && days >= 2) {
        outsideFields.style.display = 'block';
    } else {
        outsideFields.style.display = 'none';
    }
}

// Function for EDIT
function calculateEditDays() {
    const start = new Date(editStartDateInput.value);
    const end = new Date(editEndDateInput.value);
    if (!isNaN(start) && !isNaN(end) && end > start) {
        const timeDiff = end - start;
        const days = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
        editNoOfDaysInput.value = days;

        toggleEditOutsideFields(days);
    } else {
        editNoOfDaysInput.value = '';
        editOutsideFields.style.display = 'none';
    }
}

function toggleEditOutsideFields(days) {
    if (editIsOutsideSelect.value === "1" && days >= 2) {
        editOutsideFields.style.display = 'block';
    } else {
        editOutsideFields.style.display = 'none';
    }
}

// Listen to changes - ADD
startDateInput.addEventListener('change', calculateDays);
endDateInput.addEventListener('change', calculateDays);
isOutsideSelect.addEventListener('change', () => {
    if (noOfDaysInput.value !== '') {
        toggleOutsideFields(parseInt(noOfDaysInput.value));
    }
});

// Listen to changes - EDIT
editStartDateInput.addEventListener('change', calculateEditDays);
editEndDateInput.addEventListener('change', calculateEditDays);
editIsOutsideSelect.addEventListener('change', () => {
    if (editNoOfDaysInput.value !== '') {
        toggleEditOutsideFields(parseInt(editNoOfDaysInput.value));
    }
});


        // Initialize if values are pre-filled (optional if editing event)
        window.addEventListener('load', () => {
            calculateDays();
        });
    </script>
</body>
</html>
