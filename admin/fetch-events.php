<?php
include_once '../includes/config/db_connect.php';

// Get the start and end dates from the AJAX request
$start = isset($_GET['start']) ? $_GET['start'] : date('Y-m-d', strtotime('-1 month'));
$end = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d', strtotime('+1 month'));

// Prepare query to get events within the date range
$query = "SELECT * FROM events WHERE 
          (start_date BETWEEN ? AND ?) OR 
          (end_date BETWEEN ? AND ?) OR
          (start_date <= ? AND end_date >= ?)
          ORDER BY start_date ASC";
          
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ssssss", $start, $end, $start, $end, $start, $end);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$events = [];

while ($row = mysqli_fetch_assoc($result)) {
    // Ensuring all fields are correctly captured and formatted
    $events[] = [
        'id' => $row['event_id'],
        'title' => htmlspecialchars($row['title']),
        'start' => date('Y-m-d\TH:i:s', strtotime($row['start_date'])),  // ISO format
        'end' => date('Y-m-d\TH:i:s', strtotime($row['end_date'])),      // ISO format
        'description' => htmlspecialchars($row['description']),
        'event_organizer' => htmlspecialchars($row['event_organizer']),
        'event_capacity' => $row['event_capacity'],
        'location' => htmlspecialchars($row['location']),
        'registration_deadline' => $row['registration_deadline'],
        'payment_required' => $row['payment_required'],
        'price' => $row['price'],
        'certificate_issuance' => $row['certificate_issuance'],
        'certificate_type' => htmlspecialchars($row['certificate_type']),
        'event_type' => htmlspecialchars($row['event_type']),
        'course' => htmlspecialchars($row['course']),
        'year_level' => $row['year_level'],
        'section' => htmlspecialchars($row['section'])
    ];
}

// Return events as JSON
header('Content-Type: application/json');
echo json_encode($events);
exit;