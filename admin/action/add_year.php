<?php
include_once('../../includes/config/db_connect.php');
session_start();

if (isset($_POST['year_name'])) {
    $year_name = trim($_POST['year_name']);

    // Check if year already exists
    $check = $conn->prepare("SELECT * FROM year_levels WHERE year_name = ?");
    $check->bind_param("s", $year_name);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = "Year level already exists!";
        $_SESSION['message_type'] = "warning";
    } else {
        // Proceed with insert
        $stmt = $conn->prepare("INSERT INTO year_levels (year_name) VALUES (?)");
        $stmt->bind_param("s", $year_name);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Year level added successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Failed to add year level.";
            $_SESSION['message_type'] = "danger";
        }
    }

    header("Location: ../manage-year.php");
    exit();
}
