<?php
include_once('../../includes/config/db_connect.php');
session_start();

if (isset($_POST['course_code']) && isset($_POST['course_name'])) {
    $code = trim($_POST['course_code']);
    $name = trim($_POST['course_name']);

    $checkSql = "SELECT * FROM courses WHERE course_code = ? OR course_name = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("ss", $code, $name);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = 'Course code or name already exists!';
        $_SESSION['message_type'] = 'error';
    } else {
        $sql = "INSERT INTO courses (course_code, course_name) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $code, $name);

        if ($stmt->execute()) {
            $_SESSION['message'] = 'Course added successfully!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Failed to add course.';
            $_SESSION['message_type'] = 'error';
        }
    }
}

header("Location: ../manage-course.php");
exit();
