<?php
$servername = "localhost"; // or your hosting server
$username = "root";        // MySQL username
$password = "";            // MySQL password
$dbname = "winapp_db";     // Database name created in Step 1

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
