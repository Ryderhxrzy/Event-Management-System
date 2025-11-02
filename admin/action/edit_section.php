<?php
include_once('../../includes/config/db_connect.php');
session_start();

if (isset($_POST['section_number'])) {
    $id = $_POST['section_id'];
    $name = trim($_POST['section_number']);

    $checkSql = "SELECT * FROM sections WHERE section_number = ? AND section_id != ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("si", $name, $id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = 'Section number already taken!';
        $_SESSION['message_type'] = 'warning';
    } else {
        $sql = "UPDATE sections SET section_number = ? WHERE section_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $name, $id);

        if ($stmt->execute()) {
            $_SESSION['message'] = 'Section updated successfully!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Failed to update section.';
            $_SESSION['message_type'] = 'error';
        }
    }
}

header("Location: ../manage-section.php");
exit();
