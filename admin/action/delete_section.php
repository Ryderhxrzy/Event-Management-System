<?php
include_once('../../includes/config/db_connect.php');
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM sections WHERE section_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['message'] = 'Section deleted successfully!';
    } else {
        $_SESSION['message'] = 'Failed to delete course.';
    }
}

header("Location: ../manage-course.php");
exit();
