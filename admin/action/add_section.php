<?php
include_once('../../includes/config/db_connect.php');
session_start();

if (isset($_POST['section_number'])) {
    $name = trim($_POST['section_number']);

    $checkSql = "SELECT * FROM sections WHERE section_number = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $name);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = 'Section already exists!';
        $_SESSION['message_type'] = 'warning';
    } else {
        $sql = "INSERT INTO sections (section_number) VALUES (?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $name);

        if ($stmt->execute()) {
            $_SESSION['message'] = 'Section added successfully!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Failed to add section.';
            $_SESSION['message_type'] = 'error';
        }
    }
}

header("Location: ../manage-section.php");
exit();
