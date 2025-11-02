<?php
error_reporting(E_ALL);
ini_set('display_errors', 1); // Enable during development

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../php mailer/vendor/autoload.php';

header('Content-Type: application/json');

// Initialize response
$response = array();

try {
    include_once '../../includes/config/db_connect.php';
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed.'
    ]);
    exit;
}

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new Exception("Invalid request method. Only POST is allowed.");
    }

    $required_fields = ['title', 'description', 'event_organizer', 'event_capacity', 'registration_deadline', 
                        'start_date', 'end_date', 'no_of_days', 'location', 'event_type', 'course', 'year_level', 'section'];

    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || (is_array($_POST[$field]) ? empty(array_filter($_POST[$field])) : empty(trim($_POST[$field])))) {
            throw new Exception("Required field '{$field}' is missing or empty.");
        }
    }

    // Handle file upload
    $poster_filename = NULL;
    if (isset($_FILES['event_poster']) && $_FILES['event_poster']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['event_poster']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            throw new Exception("Invalid file format. Only JPG, JPEG, PNG, or GIF allowed.");
        }

        $upload_dir = '../assets/poster/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $new_filename = uniqid('poster_', true) . '.' . $ext;
        $destination = $upload_dir . $new_filename;

        if (!move_uploaded_file($_FILES['event_poster']['tmp_name'], $destination)) {
            throw new Exception("Failed to upload poster image.");
        }

        $poster_filename = $new_filename;
    }

    // Process inputs
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $event_organizer = $conn->real_escape_string($_POST['event_organizer']);
    $event_capacity = (int)$_POST['event_capacity'];
    $registration_deadline = $conn->real_escape_string($_POST['registration_deadline']);
    $payment_required = isset($_POST['payment_required']) ? (int)$_POST['payment_required'] : 0;
    $certificate_issuance = isset($_POST['certificate_issuance']) ? (int)$_POST['certificate_issuance'] : 0;
    $certificate_type = $certificate_issuance ? $conn->real_escape_string($_POST['certificate_type'] ?? 'Digital') : 'Digital';
    $start_date = $conn->real_escape_string($_POST['start_date']);
    $end_date = $conn->real_escape_string($_POST['end_date']);
    $no_of_days = (int)$_POST['no_of_days'];
    $location = $conn->real_escape_string($_POST['location']);
    $is_outside = isset($_POST['is_outside']) ? (int)$_POST['is_outside'] : 0;
    $price = $payment_required ? (float)($_POST['price'] ?? 0) : null;
    $event_type = $conn->real_escape_string($_POST['event_type']);
    $course = is_array($_POST['course']) ? implode(',', array_map('trim', $_POST['course'])) : '';
    $year_level = is_array($_POST['year_level']) ? implode(',', array_map('trim', $_POST['year_level'])) : '';
    $section = is_array($_POST['section']) ? implode(',', array_map('trim', $_POST['section'])) : '';

    $conn->begin_transaction();

    $sql = "INSERT INTO events (
                title, description, event_organizer, event_capacity, event_poster,
                registration_deadline, payment_required, certificate_issuance, certificate_type,
                start_date, end_date, no_of_days, location, is_outside, price, event_type,
                course, year_level, section
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception("Prepare statement failed: " . $conn->error);
    }

    $stmt->bind_param(
        "sssississssisisssss",
        $title, $description, $event_organizer, $event_capacity, $poster_filename,
        $registration_deadline, $payment_required, $certificate_issuance, $certificate_type,
        $start_date, $end_date, $no_of_days, $location, $is_outside, $price, $event_type,
        $course, $year_level, $section
    );

    if (!$stmt->execute()) {
        throw new Exception("Event insert failed: " . $stmt->error);
    }

    $event_id = $stmt->insert_id;
    $stmt->close();

    // If outside event with hotel/bus info
    if ($is_outside == 1 && $no_of_days >= 2) {
        if (!empty($_POST['provider_name'])) {
            $provider_name = $conn->real_escape_string($_POST['provider_name']);
            $provider_contact_person = $conn->real_escape_string($_POST['provider_contact_person']);
            $provider_contact_number = $conn->real_escape_string($_POST['provider_contact_number']);
            $provider_email = $conn->real_escape_string($_POST['provider_email']);
            $provider_address = $conn->real_escape_string($_POST['provider_address']);

            $bus_sql = "INSERT INTO bus_contact (event_id, bus_company_name, provider_contact_person, provider_contact_number, provider_email, provider_address)
                        VALUES (?, ?, ?, ?, ?, ?)";

            $bus_stmt = $conn->prepare($bus_sql);
            if (!$bus_stmt) {
                throw new Exception("Bus contact prepare failed: " . $conn->error);
            }

            $bus_stmt->bind_param("isssss", $event_id, $provider_name, $provider_contact_person, $provider_contact_number, $provider_email, $provider_address);

            if (!$bus_stmt->execute()) {
                throw new Exception("Bus contact insert failed: " . $bus_stmt->error);
            }

            $bus_stmt->close();
        }

        if (!empty($_POST['hotel_name'])) {
            $hotel_name = $conn->real_escape_string($_POST['hotel_name']);
            $hotel_contact_person = $conn->real_escape_string($_POST['hotel_contact_person']);
            $hotel_contact_number = $conn->real_escape_string($_POST['hotel_contact_number']);
            $hotel_email = $conn->real_escape_string($_POST['hotel_email']);
            $hotel_address = $conn->real_escape_string($_POST['hotel_address']);
            $hotel_notes = $conn->real_escape_string($_POST['hotel_notes']);

            $hotel_sql = "INSERT INTO hotel_contact (event_id, hotel_name, hotel_contact_person, hotel_contact_number, hotel_email, hotel_address, notes)
                          VALUES (?, ?, ?, ?, ?, ?, ?)";

            $hotel_stmt = $conn->prepare($hotel_sql);
            if (!$hotel_stmt) {
                throw new Exception("Hotel contact prepare failed: " . $conn->error);
            }

            $hotel_stmt->bind_param("issssss", $event_id, $hotel_name, $hotel_contact_person, $hotel_contact_number, $hotel_email, $hotel_address, $hotel_notes);

            if (!$hotel_stmt->execute()) {
                throw new Exception("Hotel contact insert failed: " . $hotel_stmt->error);
            }

            $hotel_stmt->close();
        }
    }

    // ===================================
    // SEND ANNOUNCEMENT EMAIL TO STUDENTS
    // ===================================

    $courseArray = explode(',', $course);
    $yearArray = explode(',', $year_level);
    $sectionArray = explode(',', $section);

    $whereClauses = [];
    foreach ($courseArray as $c) {
        foreach ($yearArray as $y) {
            foreach ($sectionArray as $s) {
                $whereClauses[] = "(course = '$c' AND year_level = '$y' AND section = '$s')";
            }
        }
    }
    $whereSQL = implode(' OR ', $whereClauses);

    function decrypt($encryptedText, $key) {
        if (empty($encryptedText)) {
            return '';
        }
    
        $method = "AES-256-CBC";
        $iv = substr(md5($key), 0, 16);
    
        $decrypted = openssl_decrypt($encryptedText, $method, $key, 0, $iv);
    
        if ($decrypted === false) {
            return '';
        }
    
        return $decrypted;
    }
    
    $decryptionKey = 'YsqnXk6q';

    $studentQuery = "SELECT email, full_name FROM user_information WHERE $whereSQL";
    $result = $conn->query($studentQuery);

    if ($result && $result->num_rows > 0) {
        while ($student = $result->fetch_assoc()) {
            $studentEmail = $student['email'];
            $encryptedName = $student['full_name'];

            $studentName = decrypt($encryptedName, $decryptionKey);

            $mail = new PHPMailer(true);
            try {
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
                $mail->AddEmbeddedImage('../../assets/image/bcp.png', 'bcp_logo');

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
                            <img src='cid:bcp_logo' alt='BCP Logo' style='max-width: 150px; margin-bottom: 15px;'>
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
                // Ignore email sending errors to allow process to continue
            }
        }
    }

    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Event created successfully and announcement emails sent.'
    ]);

} catch (Exception $e) {
    if (isset($conn) && $conn->connect_errno === 0) {
        $conn->rollback();
    }

    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

?>
