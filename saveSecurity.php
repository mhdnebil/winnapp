<?php
header('Content-Type: application/json');

// DEV: show errors while debugging (remove or disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Database credentials - UPDATE THESE to your actual DB user & pass
$host = "localhost";
$dbname = "winapp_db";
$db_user = "admin";    // <-- change if different
$db_pass = "0000";        // <-- change if different

// Connect
$conn = new mysqli($host, $db_user, $db_pass, $dbname);
if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $conn->connect_error
    ]);
    exit();
}

// DEBUG: log incoming POST (check Apache/PHP error log)
error_log("saveSecurityAnswer POST: " . print_r($_POST, true));

// Get POST data
$user = isset($_POST['username']) ? trim($_POST['username']) : '';
$answer = isset($_POST['answer']) ? trim($_POST['answer']) : '';

// Validate input
if (empty($user) || empty($answer)) {
    echo json_encode(["success" => false, "message" => "Username and answer are required."]);
    exit();
}

// Check user exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Prepare failed: " . $conn->error]);
    $conn->close();
    exit();
}
$stmt->bind_param("s", $user);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "User not found."]);
    $stmt->close();
    $conn->close();
    exit();
}
$stmt->close();

// Update security answer
$update = $conn->prepare("UPDATE users SET security_answer = ? WHERE username = ?");
if (!$update) {
    echo json_encode(["success" => false, "message" => "Prepare failed (update): " . $conn->error]);
    $conn->close();
    exit();
}
$update->bind_param("ss", $answer, $user);

if ($update->execute()) {
    if ($update->affected_rows > 0) {
        echo json_encode(["success" => true, "message" => "Security answer saved successfully."]);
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
