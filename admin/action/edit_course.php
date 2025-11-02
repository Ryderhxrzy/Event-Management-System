<?php
include_once('../../includes/config/db_connect.php');
session_start();

if (isset($_POST['course_id'], $_POST['course_code'], $_POST['course_name'])) {
    $id = $_POST['course_id'];
    $code = trim($_POST['course_code']);
    $name = trim($_POST['course_name']);

    $checkSql = "SELECT * FROM courses WHERE (course_code = ? OR course_name = ?) AND course_id != ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("ssi", $code, $name, $id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = 'Course code or name already exists!';
        $_SESSION['message_type'] = 'error';
    } else {
        $sql = "UPDATE courses SET course_code = ?, course_name = ? WHERE course_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $code, $name, $id);

        if ($stmt->execute()) {
            $_SESSION['message'] = 'Course updated successfully!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Failed to update course.';
            $_SESSION['message_type'] = 'error';
        }
    }
}

header("Location: ../manage-course.php");
exit();
