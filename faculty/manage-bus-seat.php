<?php 
    include_once('../includes/config/db_connect.php');

    $user_course = isset($user_course) ? $user_course : '';
    $user_year_level = isset($user_year_level) ? $user_year_level : '';
    $user_section = isset($user_section) ? $user_section : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bus Seat - BCP Event System</title>
    <link rel="shortcut icon" type="image/x-icon" href="../assets/image/bcp.ico">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="assets/styles.css">
    <link rel="stylesheet" href="assets/bus_design.css">
    <style>
        
    </style>
</head>
<body>
    <div class="preloader"></div>
    <?php include_once('../includes/faculty_header.php') ?>

    <div class="mcw">
        <div class="cv">
            <div class="content">
                <div class="page-title-container">
                    <h1><i class="fa fa-bus" aria-hidden="true"></i> Manage Bus Seat</h1>
                    <p class="subtitle">Assign seat to your students!</p>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Bus Seat Visualization
                    </div>
                    <div class="panel-body">
                        <div class="filter-container">
                                <h4>Your Advisory Class / <?php echo $user_course . ' / ' . $user_year_level . ' / ' . $user_section ?></h4>
                                <hr>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Select Upcoming Event</label>
                                            <select name="event" class="form-control" id="event_select">
                                                <?php 
                                                $event_query = "SELECT event_id, title FROM events 
                                                                WHERE FIND_IN_SET('$user_course', REPLACE(course, ', ', ',')) > 0 
                                                                AND FIND_IN_SET('$user_year_level', REPLACE(year_level, ', ', ',')) > 0 
                                                                AND FIND_IN_SET('$user_section', REPLACE(section, ', ', ',')) > 0";

                                                $event_result = mysqli_query($conn, $event_query);

                                                if ($event_result && mysqli_num_rows($event_result) > 0) {
                                                    echo '<option value="">Select Event</option>';

                                                    while ($event_row = mysqli_fetch_assoc($event_result)) {
                                                        $event_id = $event_row['event_id'];
                                                        $event_title = $event_row['title'];

                                                        // Now check if this event_id exists in bus_information
                                                        $bus_query = "SELECT * FROM bus_information WHERE event_id = '$event_id'";
                                                        $bus_result = mysqli_query($conn, $bus_query);

                                                        if ($bus_result && mysqli_num_rows($bus_result) > 0) {
                                                            // value = event_id, display = event_title
                                                            echo '<option value="' . htmlspecialchars($event_id) . '">' . htmlspecialchars($event_title) . '</option>';
                                                        }
                                                    }
                                                } else {
                                                    echo '<option value="">No available events</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Select Available Bus</label>
                                            <select name="bus" class="form-control" id="bus_number">
                                                <option value="">Select Bus</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            </div>
                        <hr>
                        <div class="panel-responsive" id="bus">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Available Seats: <span id="available-count">0</span> / <span id="total-capacity">0</span></h5>
                                </div>
                            </div>
                            <div class="bus-container">
                                <div class="bus" id="bus-layout">
                                    <div class="bus-front"></div>
                                    <div class="windshield"></div>
                                    <div class="driver-area">
                                        <div class="steering-wheel"></div>
                                    </div>
                                    <div class="driver-label">Driver</div>
                                    
                                    <div class="door front-door"></div>
                                    <div class="door back-door"></div>
                                    
                                    <div class="aisle"></div>
                                    
                                    <!-- Seats will be generated dynamically by JavaScript -->
                                </div>
                                
                                <div class="legend">
                                    <div class="legend-item">
                                        <div class="legend-color legend-available"></div>
                                        <span>Available</span>
                                    </div>
                                    <div class="legend-item">
                                        <div class="legend-color legend-occupied"></div>
                                        <span>Occupied</span>
                                    </div>
                                    <div class="legend-item">
                                        <div class="legend-color legend-selected"></div>
                                        <span>Selected</span>
                                    </div>
                                    <div class="legend-item">
                                        <div class="legend-color legend-teacher"></div>
                                        <span>Teacher</span>
                                    </div>
                                </div>
                                
                                <div class="student-selection">
                                    <h4>Student Assignment</h4>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="student_select">Select Student</label>
                                                <select id="student_select" class="form-control">
                                                    <option value="">Select Student</option>
                                                    <!-- Students will be loaded dynamically based on the selected event and bus -->
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="selected_seat">Selected Seat</label>
                                                <input type="text" id="selected_seat" class="form-control" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="action-buttons">
                                        <button id="assign_seat_btn" class="btn btn-primary" disabled>Assign Seat</button>
                                        <button id="clear_selection_btn" class="btn btn-default">Clear Selection</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
    const busLayout = document.getElementById('bus-layout');
    let busCapacity = 0;
    let availableSeats = 0;
    let selectedSeatId = null;
    let occupiedSeats = [];
    let teacherSeatId = null;
    
    // Event listener for when the event dropdown value changes
    document.getElementById('event_select').addEventListener('change', function() {
        var eventId = this.value;

        // If no event is selected, clear the bus dropdown
        if (!eventId) {
            document.getElementById('bus_number').innerHTML = '<option value="">Select Bus</option>';
            return;
        }

        // Make AJAX request to fetch buses for the selected event
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "get_buses.php?event_id=" + eventId, true);
        xhr.onload = function () {
            if (xhr.status == 200) {
                var buses = JSON.parse(xhr.responseText);
                var busDropdown = document.getElementById('bus_number');
                busDropdown.innerHTML = '<option value="">Select Bus</option>';

                // Populate the bus dropdown with the buses for the selected event
                buses.forEach(function(bus) {
                    var option = document.createElement("option");
                    option.value = bus.id;
                    option.text = bus.bus_number;
                    busDropdown.appendChild(option);
                });
            }
        };
        xhr.send();
        
        // Also load students for this event
        loadStudents(eventId);
    });

    document.getElementById('bus_number').addEventListener('change', function () {
        var busId = this.value;

        // If no bus is selected, clear the bus layout
        if (!busId) {
            document.getElementById('total-capacity').textContent = '0';
            document.getElementById('available-count').textContent = '0';
            clearBusLayout();
            return;
        }

        // Make AJAX request to fetch bus capacity and occupied seats
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "get_bus_details.php?bus_id=" + busId, true);
        xhr.onload = function () {
            if (xhr.status == 200) {
                var busDetails = JSON.parse(xhr.responseText);
                
                // Update the bus capacity
                busCapacity = parseInt(busDetails.bus_capacity);
                document.getElementById('total-capacity').textContent = busCapacity;
                
                // Get occupied seats from the response
                occupiedSeats = busDetails.occupied_seats || [];
                
                // Generate seats based on capacity
                generateBusSeats(busCapacity, occupiedSeats);
                
                // Update available seats count
                availableSeats = busCapacity - occupiedSeats.length;
                document.getElementById('available-count').textContent = availableSeats;
            }
        };
        xhr.send();
    });
    
    function loadStudents(eventId) {
        // Make AJAX request to fetch students for the selected event and class
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "get_students.php?event_id=" + eventId);
        xhr.onload = function () {
            if (xhr.status == 200) {
                console.log(xhr.responseText);  // Log the response to check what it contains
                var students = JSON.parse(xhr.responseText);
                var studentDropdown = document.getElementById('student_select');
                studentDropdown.innerHTML = '<option value="">Select Student</option>';

                // Populate the student dropdown
                students.forEach(function(student) {
                    var option = document.createElement("option");
                    option.value = student.id;
                    option.text = student.name;
                    if (student.occupied) {
                        option.disabled = true;
                        option.text += " (Occupied)";
                    }

                    studentDropdown.appendChild(option);
                });
            }
        };
        xhr.send();
    }
    
    function clearBusLayout() {
        // Remove all seats from the bus layout
        const seats = document.querySelectorAll('.seat');
        seats.forEach(seat => {
            seat.remove();
        });
        
        // Reset teacher seat
        teacherSeatId = null;
    }
    
    function generateBusSeats(capacity, occupiedSeats) {
        // Clear existing seats
        clearBusLayout();
        
        // Calculate layout based on capacity
        const seatsPerRow = capacity <= 30 ? 4 : 5;
        const numRows = Math.ceil((capacity - 1) / seatsPerRow); // -1 for teacher seat
        
        // Set teacher seat (always the first seat after the driver)
        teacherSeatId = 'T';
        
        // Create teacher seat
        const teacherSeat = document.createElement('div');
        teacherSeat.id = `seat-${teacherSeatId}`;
        teacherSeat.className = 'seat teacher-seat';
        teacherSeat.textContent = 'T';
        teacherSeat.style.left = '20%';
        teacherSeat.style.top = '12%';
        teacherSeat.dataset.seatId = teacherSeatId;
        busLayout.appendChild(teacherSeat);
        
        // Create student seats
        let seatCount = 1;
        let leftSide = true;
        
        for (let row = 0; row < numRows; row++) {
            // Calculate top position
            const topPos = 30 + (row * 12);
            
            // Create seats in this row
            for (let col = 0; col < seatsPerRow; col++) {
                // Skip creating more seats if we've reached capacity
                if (seatCount > capacity - 1) break;
                
                // Calculate left position based on whether it's left or right side
                let leftPos;
                if (seatsPerRow === 4) {
                    // 2 seats on each side of aisle
                    if (col < 2) {
                        leftPos = 10 + (col * 10);
                    } else {
                        leftPos = 70 + ((col - 2) * 10);
                    }
                } else {
                    // 2 seats on left, 3 on right of aisle
                    if (col < 2) {
                        leftPos = 10 + (col * 10);
                    } else {
                        leftPos = 60 + ((col - 2) * 10);
                    }
                }
                
                // Create seat element
                const seat = document.createElement('div');
                seat.id = `seat-${seatCount}`;
                seat.className = 'seat';
                seat.textContent = seatCount;
                seat.style.left = `${leftPos}%`;
                seat.style.top = `${topPos}%`;
                seat.dataset.seatId = seatCount;
                
                // Check if this seat is occupied
                if (occupiedSeats.includes(seatCount.toString())) {
                    seat.classList.add('occupied');
                } else {
                    // Add click event directly - no need to use anonymous function
                    seat.onclick = function() {
                        selectSeat(this.dataset.seatId);
                    };
                }
                
                busLayout.appendChild(seat);
                seatCount++;
            }
        }

        // Add remaining seats in the back if needed
        if (seatCount <= capacity - 1) {
            const backRow = numRows;
            const topPos = 30 + (backRow * 12);
            const remainingSeats = capacity - seatCount;
            
            for (let i = 0; i < remainingSeats; i++) {
                const leftPos = 25 + (i * 12);
                
                const seat = document.createElement('div');
                seat.id = `seat-${seatCount}`;
                seat.className = 'seat';
                seat.textContent = seatCount;
                seat.style.left = `${leftPos}%`;
                seat.style.top = `${topPos}%`;
                seat.dataset.seatId = seatCount;
                
                if (occupiedSeats.includes(seatCount.toString())) {
                    seat.classList.add('occupied');
                } else {
                    // Add click event directly
                    seat.onclick = function() {
                        selectSeat(this.dataset.seatId);
                    };
                }
                
                busLayout.appendChild(seat);
                seatCount++;
            }
        }
    }
    
    function selectSeat(seatId) {
        console.log("Selecting seat:", seatId); // Debug

        // Ensure the seat exists before modifying it
        const seat = document.getElementById(`seat-${seatId}`);
        if (!seat) {
            console.error("Seat not found:", seatId);
            return; // Early exit if the seat is not found
        }


        // Check if the seat is already occupied by checking if it has the 'occupied' class
        if (seat.classList.contains('occupied')) {
            Swal.fire({
                title: 'Seat Occupied',
                text: 'This seat has already been assigned to another student.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return; // Exit if the seat is already occupied
        }

        // Check if the seat has already been assigned to a student in event_participants
        const busId = document.getElementById('bus_number').value;
        const eventId = document.getElementById('event_select').value;

        if (busId && eventId) {
            // AJAX request to check if this seat is already assigned
            var xhr = new XMLHttpRequest();
            xhr.open("GET", `check_seat_occupation.php?event_id=${eventId}&bus_id=${busId}&seat_id=${seatId}`, true);
            xhr.onload = function () {
                if (xhr.status == 200) {
                    const response = JSON.parse(xhr.responseText);
                    if (response.occupied) {
                        // If the seat is occupied by another student, show the alert
                        Swal.fire({
                            title: 'Seat Occupied',
                            text: 'This seat has already been assigned to another student.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                        seat.classList.add('occupied'); // Mark the seat as occupied in the UI
                        return; // Exit if the seat is already occupied
                    } else {
                        // Clear previous selection if the seat was not previously selected
                        const previousSelected = document.querySelector('.seat.selected');
                        if (previousSelected) {
                            previousSelected.classList.remove('selected');
                        }

                        // Select the new seat
                        seat.classList.add('selected');
                        selectedSeatId = seatId;

                        // Update the selected seat input field
                        document.getElementById('selected_seat').value = seatId;
                        console.log("Selected seat value set to:", seatId); // Debug

                        // Enable assign button if a student is also selected
                        updateAssignButtonState();
                    }
                }
            };
            xhr.send();
        }
    }


    
    // Event listener for student selection
    document.getElementById('student_select').addEventListener('change', function() {
        updateAssignButtonState();
    });
    
    function updateAssignButtonState() {
        const studentSelected = document.getElementById('student_select').value !== '';
        const seatSelected = selectedSeatId !== null;
        
        document.getElementById('assign_seat_btn').disabled = !(studentSelected && seatSelected);
    }
    
    // Event listener for clear selection button
    document.getElementById('clear_selection_btn').addEventListener('click', function() {
        // Clear selected seat
        const selectedSeat = document.querySelector('.seat.selected');
        if (selectedSeat) {
            selectedSeat.classList.remove('selected');
        }
        
        // Reset selection variables
        selectedSeatId = null;
        document.getElementById('selected_seat').value = '';
        
        // Reset student dropdown
        document.getElementById('student_select').value = '';
        
        // Update assign button state
        updateAssignButtonState();
    });
    
    // Event listener for assign seat button
    document.getElementById('assign_seat_btn').addEventListener('click', function() {
        const studentId = document.getElementById('student_select').value;
        const busId = document.getElementById('bus_number').value;
        const eventId = document.getElementById('event_select').value;
        
        if (!studentId || !selectedSeatId || !busId || !eventId) {
            return;
        }
        
        // Make AJAX request to assign seat
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "assign_seat.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onload = function () {
            if (xhr.status == 200) {
                const response = JSON.parse(xhr.responseText);
                
                if (response.success) {
                    // Show success message
                    Swal.fire({
                        title: 'Success!',
                        text: 'Seat assigned successfully.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                    
                    // Mark seat as occupied
                    const seat = document.getElementById(`seat-${selectedSeatId}`);
                    if (seat) {
                        seat.classList.remove('selected');
                        seat.classList.add('occupied');
                        
                        // Remove click event by replacing it
                        seat.onclick = null;
                        
                        // Update occupied seats array
                        occupiedSeats.push(selectedSeatId.toString());
                        
                        // Update available seats count
                        availableSeats--;
                        document.getElementById('available-count').textContent = availableSeats;
                        
                        // Clear selection
                        selectedSeatId = null;
                        document.getElementById('selected_seat').value = '';
                        document.getElementById('student_select').value = '';
                        updateAssignButtonState();
                    }
                } else {
                    // Show error message
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            }
        };
        xhr.send(`student_id=${studentId}&seat_id=${selectedSeatId}&bus_id=${busId}&event_id=${eventId}`);
    });
});
</script>


</body>
</html>
