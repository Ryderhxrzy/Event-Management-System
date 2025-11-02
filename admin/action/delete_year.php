<?php
include_once('../../includes/config/db_connect.php');
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete year level
    $stmt = $conn->prepare("DELETE FROM year_levels WHERE year_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Year level deleted successfully!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Failed to delete year level.";
        $_SESSION['message_type'] = "danger";
    }
}

header("Location: ../manage-year.php");
exit();
