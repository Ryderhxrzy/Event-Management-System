<?php
session_start();

file_put_contents('debug_log.txt', print_r($_POST, true) . "\n" . print_r($_FILES, true), FILE_APPEND);




include_once '../../includes/config/db_connect.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../php mailer/vendor/autoload.php';

header('Content-Type: application/json');

// When the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect the form data
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_organizer = $_POST['event_organizer'];
    $event_capacity = $_POST['event_capacity'];
    $registration_deadline = $_POST['registration_deadline'];
    $payment_required = $_POST['payment_required'];
    $price = !empty($_POST['price']) ? $_POST['price'] : null;
    $certificate_issuance = $_POST['certificate_issuance'];
    $certificate_type = !empty($_POST['certificate_type']) ? $_POST['certificate_type'] : null;
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $no_of_days = $_POST['no_of_days'];
    $location = $_POST['location'];
    $is_outside = $_POST['is_outside'];
    $event_type = $_POST['event_type'];

    $course = isset($_POST['course']) ? implode(', ', $_POST['course']) : '';
    $year_level = isset($_POST['year_level']) ? implode(', ', $_POST['year_level']) : '';
    $section = isset($_POST['section']) ? implode(', ', $_POST['section']) : '';

    // Upload event poster
    $poster_name = '';
    if (isset($_FILES['event_poster']) && $_FILES['event_poster']['error'] === 0) {
        $poster_name = time() . '_' . basename($_FILES['event_poster']['name']);
        $target_dir = "../asets/poster/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true); // create directory if not exists
        }
        $target_file = $target_dir . $poster_name;
        move_uploaded_file($_FILES['event_poster']['tmp_name'], $target_file);
    }

    // Fix column names to match database (notice the corrections to match your DB schema)
    $stmt = $mysqli->prepare("INSERT INTO events 
    (title, description, event_organizer, event_capacity, event_poster, registration_deadline, payment_required, certificate_issuance, certificate_type, start_date, end_date, no_of_days, location, is_outside, price, event_type, course, year_level, section) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssississssisisssss", 
        $title, 
        $description, 
        $event_organizer, 
        $event_capacity, 
        $poster_name, 
        $registration_deadline, 
        $payment_required, 
        $certificate_issuance, 
        $certificate_type, 
        $start_date, 
        $end_date, 
        $no_of_days, 
        $location, 
        $is_outside, 
        $price, 
        $event_type, 
        $course, 
        $year_level, 
        $section
    );

    if (!$stmt->execute()) {
        // Log the specific error
        $error = $stmt->error;
        error_log("Database error: " . $error);
        file_put_contents('debug_log.txt', "SQL Error: " . $error . "\n", FILE_APPEND);
        
        echo json_encode([
            'status' => 'error',
            'message' => 'Something went wrong while adding the event. Please try again. Error: ' . $error
        ]);
        exit();
    }

    if ($stmt->execute()) {
        $event_id = $stmt->insert_id; // Get the event ID for inserting into bus_contact and hotel_contact tables

        // If event is outside, insert into bus_contact and hotel_contact
        if ($is_outside == 1) {
            // Bus Contact Details
            $bus_company_name = $_POST['provider_name'] ?? '';
            $provider_contact_person = $_POST['provider_contact_person'] ?? '';
            $provider_contact_number = $_POST['provider_contact_number'] ?? '';
            $provider_email = $_POST['provider_email'] ?? '';
            $provider_address = $_POST['provider_address'] ?? '';

            $bus_stmt = $mysqli->prepare("INSERT INTO bus_contact (event_id, bus_company_name, provider_contact_person, provider_contact_number, provider_email, provider_address) 
                                          VALUES (?, ?, ?, ?, ?, ?)");
            $bus_stmt->bind_param("isssss", $event_id, $bus_company_name, $provider_contact_person, $provider_contact_number, $provider_email, $provider_address);
            $bus_stmt->execute();
            $bus_stmt->close();

            // Hotel Contact Details
            $hotel_name = $_POST['hotel_name'] ?? '';
            $hotel_contact_person = $_POST['hotel_contact_person'] ?? '';
            $hotel_contact_number = $_POST['hotel_contact_number'] ?? '';
            $hotel_email = $_POST['hotel_email'] ?? '';
            $hotel_address = $_POST['hotel_address'] ?? '';
            $hotel_notes = $_POST['hotel_notes'] ?? '';

            $hotel_stmt = $mysqli->prepare("INSERT INTO hotel_contact (event_id, hotel_name, hotel_contact_person, hotel_contact_number, hotel_email, hotel_address, notes) 
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
            $hotel_stmt->bind_param("issssss", $event_id, $hotel_name, $hotel_contact_person, $hotel_contact_number, $hotel_email, $hotel_address, $hotel_notes);
            $hotel_stmt->execute();
            $hotel_stmt->close();
        }

        // =========================
        // SEND EMAIL ANNOUNCEMENT
        // =========================

        // Select students matching the course, year_level, section
        $courseArray = explode(',', $course);
        $yearArray = explode(',', $year_level);
        $sectionArray = explode(',', $section);

        // Prepare the WHERE conditions
        $whereClauses = [];
        foreach ($courseArray as $c) {
            foreach ($yearArray as $y) {
                foreach ($sectionArray as $s) {
                    $whereClauses[] = "(course = '$c' AND year_level = '$y' AND section = '$s')";
                }
            }
        }
        $whereSQL = implode(' OR ', $whereClauses);

        $studentQuery = "SELECT email, full_name FROM user_information WHERE $whereSQL";
        $result = $mysqli->query($studentQuery);

        if ($result && $result->num_rows > 0) {
            while ($student = $result->fetch_assoc()) {
                $studentEmail = $student['email'];
                $studentName = $student['full_name'];

                try {
                    $mail = new PHPMailer(true);
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'jhayrcervantes0981@gmail.com'; 
                    $mail->Password = 'npximqfzrmxgoqva'; 
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom('jhayrcervantes0981@gmail.com', 'BCP Event System');
                    $mail->addAddress($studentEmail, $studentName);

                    $mail->isHTML(true);
                    $mail->Subject = "New Event Announcement: $title";

                    $mail->Body = "
                    <div style='
                        max-width: 600px;
                        margin: 0 auto;
                        padding: 20px;
                        font-family: Arial, sans-serif;
                        background-color: #f8f9fa;
                        border-radius: 10px;
                        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                    '>
                        <div style='
                            text-align: center;
                            padding: 20px;
                            background: white;
                            border-radius: 8px;
                            margin-bottom: 20px;
                        '>
                            <img src='https://bcp.edu.ph/img/bcp-logo.png' alt='BCP Logo' style='max-width: 150px; margin-bottom: 15px;'>
                            <h2 style='color: #2a136b; margin: 0; padding: 10px 0; font-size: 24px;'>New Event Announcement!</h2>
                        </div>
                        
                        <div style='background: white; padding: 20px; border-radius: 8px;'>
                            <p style='color: #444; font-size: 16px;'>Dear {$studentName},</p>
                            <p style='color: #444; font-size: 16px;'>We are excited to invite you to an upcoming event organized by BCP:</p>
                            
                            <ul style='color: #444; font-size: 16px;'>
                                <li><strong>Event:</strong> {$title}</li>
                                <li><strong>Organizer:</strong> {$event_organizer}</li>
                                <li><strong>Date:</strong> {$start_date} to {$end_date}</li>
                                <li><strong>Location:</strong> {$location}</li>
                            </ul>
                            
                            <p style='color: #444; font-size: 16px;'>Details: {$description}</p>
                            
                            <div style='margin: 30px 0; text-align: center;'>
                                <a href='http://localhost/bcp_event_system/event-details.php?id={$event_id}' 
                                style='
                                    background: linear-gradient(135deg, rgb(42,19,107) 0%, rgb(4,147,220) 50%, rgb(42,19,107) 100%);
                                    color: white;
                                    padding: 12px 24px;
                                    text-decoration: none;
                                    border-radius: 8px;
                                    font-weight: 500;
                                    display: inline-block;
                                    border: none;
                                    transition: all 0.3s ease;
                                    background-size: 200% auto;
                                    font-size: 16px;
                                '>
                                    View Event Details
                                </a>
                            </div>

                            <p style='color: #666; font-size: 14px;'>We hope to see you there!</p>
                        </div>
                        
                        <div style='text-align: center; padding-top: 20px; border-top: 1px solid #e9ecef;'>
                            <p style='color: #666; font-size: 14px; margin: 0;'>Best regards,<br>BCP Event System Team</p>
                        </div>
                    </div>";

                    $mail->send();
                } catch (Exception $e) {
                    error_log("Email sending failed: " . $mail->ErrorInfo);
                }
            }
        }

        // SUCCESS!
        echo json_encode([
            'status' => 'success',
            'message' => 'Event created successfully!'
        ]);
        exit();
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to create event. Please try again.'
        ]);
        exit();        
    }
}
?>
