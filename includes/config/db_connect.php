<?php
$server = 'localhost';
$username = 'root';
$password = '';
$database = 'bcp_event'; // Replace with your database name

// Using object-oriented approach for better error handling
$conn = new mysqli($server, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
