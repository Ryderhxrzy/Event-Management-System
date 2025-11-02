<?php
include_once '../includes/config/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar - BCP Event System</title>
    <link rel="shortcut icon" type="image/x-icon" href="../assets/image/bcp.ico">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css">
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="preloader"></div>
    <?php include_once('../includes/faculty_header2.php') ?>

    <div class="mcw">
        <div class="cv">
            <div class="content">
                <div class="page-title-container">
                    <h1><i class="fa fa-calendar" aria-hidden="true"></i> Calendar</h1>
                    <div class="subtitle">Explore the details of the event on the calendar!</div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">Calendar Event</div>
                    <div class="panel-body">
                        <div class="panel-responsive">
                            <div id="calendar"></div>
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
                    <h4 class="modal-title" id="modal-event-title">Event Details</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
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
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.js"></script>
    <script src="../assets/js/script.js"></script>
    
    <script>
    $(document).ready(function() {
        $('#calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay'
            },
            events: function(start, end, timezone, callback) {
                $.ajax({
                    url: 'fetch-events.php',
                    dataType: 'json',
                    data: {
                        start: start.format(),
                        end: end.format()
                    },
                    success: function(response) {
                        var events = [];
                        $.each(response, function(index, eventData) {
                            // Determine background color based on event_type
                            var backgroundColor;
                            switch(eventData.event_type) {
                                case 'seminar':
                                    backgroundColor = 'rgb(4,147,220)';
                                    break;
                                case 'meeting':
                                    backgroundColor = 'rgb(4,147,220)';
                                    break;
                                case 'workshop':
                                    backgroundColor = 'rgb(4,147,220)';
                                    break;
                                case 'lecture':
                                    backgroundColor = 'rgb(4,147,220)';
                                    break;
                                default:
                                backgroundColor = 'rgb(4,147,220)';
                            }
                            
                            events.push({
                                id: eventData.id,
                                title: eventData.title,
                                start: eventData.start,
                                end: eventData.end,
                                backgroundColor: backgroundColor,
                                textColor: 'rgb(255, 255, 255)',
                                eventData: eventData
                            });
                        });
                        callback(events);
                    },
                    error: function() {
                        alert('There was an error while fetching events.');
                    }
                });
            },
            eventRender: function(event, element) {
                element.find('.fc-title').css('font-size', '18px');
                element.css('cursor', 'pointer');
                
                // Add a tooltip showing the event title and time
                element.attr('title', event.title + 
                    '\nStart: ' + moment(event.start).format('MMMM D, YYYY, h:mm A') + 
                    '\nEnd: ' + moment(event.end).format('MMMM D, YYYY, h:mm A'));
            },
            eventClick: function(event) {
    // When an event is clicked, show the modal with event details
    $('#modal-event-title').text(event.title);
    
    // Format dates for display
    const startDate = moment(event.start).format('MMMM D, YYYY, h:mm A');
    const endDate = moment(event.end).format('MMMM D, YYYY, h:mm A');
    
    const eventData = event.eventData;
    
    // Build the event information HTML
    let eventInfoHTML = `
        <div class="row">
            <div class="col-md-6">
                <p><strong>Start Date:</strong> ${startDate}</p>
                <p><strong>End Date:</strong> ${endDate}</p>
                <p><strong>Description:</strong> ${eventData.description || 'N/A'}</p>
                <p><strong>Location:</strong> ${eventData.location || 'N/A'}</p>
                <p><strong>Organizer:</strong> ${eventData.event_organizer || 'N/A'}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Capacity:</strong> ${eventData.event_capacity || 'N/A'}</p>
                <p><strong>Event Type:</strong> ${eventData.event_type || 'N/A'}</p>
                <p><strong>Registration Deadline:</strong> ${eventData.registration_deadline ? moment(eventData.registration_deadline).format('MMMM D, YYYY') : 'N/A'}</p>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4">
                <p><strong>Payment Required:</strong> ${eventData.payment_required == 1 ? 'Yes' : 'No'}</p>
                <p><strong>Price:</strong> ${eventData.price ? '₱' + eventData.price : 'N/A'}</p>
            </div>
            <div class="col-md-4">
                <p><strong>Certificate Issuance:</strong> ${eventData.certificate_issuance == 1 ? 'Yes' : 'No'}</p>
                <p><strong>Certificate Type:</strong> ${eventData.certificate_type || 'N/A'}</p>
            </div>
            <div class="col-md-4">
                <p><strong>Course:</strong> ${eventData.course || 'N/A'}</p>
                <p><strong>Year Level:</strong> ${eventData.year_level || 'N/A'}</p>
                <p><strong>Section:</strong> ${eventData.section || 'N/A'}</p>
            </div>
        </div>
    `;
    
    // Set the HTML content
    $('#event-info').html(eventInfoHTML);
    
    // Show the modal
    $('#eventDetailsModal').modal('show');
    
    return false; // Prevent URL navigation
}

        });
    });
    </script>
</body>
</html>