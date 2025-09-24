<?php
header('Content-Type: application/json');

// Database credentials
$host     = "localhost";
$dbname   = "winapp_db";
$username = "root";   // default MySQL user
$password = "";       // leave blank unless you set a password

// Connect to MySQL
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $conn->connect_error
    ]);
    exit();
}

// Get POST data
$user   = isset($_POST['username']) ? trim($_POST['username']) : '';
$answer = isset($_POST['answer']) ? trim($_POST['answer']) : '';

// Validate input
if (empty($user) || empty($answer)) {
    echo json_encode([
        "success" => false,
        "message" => "Username and answer are required."
    ]);
    exit();
}

// Check if user exists
$stmt = $conn->prepare("SELECT username FROM users WHERE username = ?");
if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => "Prepare failed: " . $conn->error
    ]);
    $conn->close();
    exit();
}

$stmt->bind_param("s", $user);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "User not found."
    ]);
    $stmt->close();
    $conn->close();
    exit();
}
$stmt->close();

// Update security answer
$update = $conn->prepare("UPDATE users SET security_answer = ? WHERE username = ?");
if (!$update) {
    echo json_encode([
        "success" => false,
        "message" => "Prepare failed (update): " . $conn->error
    ]);
    $conn->close();
    exit();
}

$update->bind_param("ss", $answer, $user);

if ($update->execute()) {
    if ($update->affected_rows > 0) {
        echo json_encode([
            "success" => true,
            "message" => "Security answer saved successfully."
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "No rows updated. (username mismatch or same value)"
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to save security answer: " . $update->error
    ]);
}

$update->close();
$conn->close();
?>
