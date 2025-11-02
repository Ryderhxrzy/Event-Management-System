<?php
include_once('../../includes/config/db_connect.php');
session_start();

if (isset($_POST['year_id'], $_POST['year_name'])) {
    $id = $_POST['year_id'];
    $name = trim($_POST['year_name']);

    // Check if another record has the same year_name
    $check = $conn->prepare("SELECT * FROM year_levels WHERE year_name = ? AND year_id != ?");
    $check->bind_param("si", $name, $id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = "Another year level with the same name already exists!";
        $_SESSION['message_type'] = "warning";
    } else {
        // Update record
        $stmt = $conn->prepare("UPDATE year_levels SET year_name = ? WHERE year_id = ?");
        $stmt->bind_param("si", $name, $id);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Year level updated successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Failed to update year level.";
            $_SESSION['message_type'] = "danger";
        }
    }

    header("Location: ../manage-year.php");
    exit();
}
