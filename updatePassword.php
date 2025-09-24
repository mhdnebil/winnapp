<?php
header('Content-Type: application/json');
include 'db.php';

// Collect and sanitize input
$username        = trim($_POST['username'] ?? '');
$currentPassword = trim($_POST['currentPassword'] ?? ''); // optional
$newPassword     = trim($_POST['newPassword'] ?? '');
$confirmPassword = trim($_POST['confirmPassword'] ?? ''); // optional but recommended

// Basic validation
if (empty($username) || empty($newPassword)) {
    echo json_encode(["success" => false, "message" => "Missing parameters"]);
    exit();
}

// Optional confirm check
if ($confirmPassword !== '' && $newPassword !== $confirmPassword) {
    echo json_encode(["success" => false, "message" => "New password and confirm password do not match"]);
    exit();
}

// If currentPassword provided, verify it (normal change-password)
if ($currentPassword !== '') {
    $stmt = $conn->prepare("SELECT password FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        echo json_encode(["success" => false, "message" => "User not found"]);
        $stmt->close();
        $conn->close();
        exit();
    }

    $stmt->bind_result($dbPassword);
    $stmt->fetch();
    $stmt->close();

    // If you store hashes, replace the next line with password_verify($currentPassword, $dbPassword)
    if ($dbPassword !== $currentPassword) {
        echo json_encode(["success" => false, "message" => "Current password is incorrect"]);
        $conn->close();
        exit();
    }
}

// Update password (works for both flows)
$stmt = $conn->prepare("UPDATE users SET password=? WHERE username=?");
$stmt->bind_param("ss", $newPassword, $username);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Password updated successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to update password"]);
}

$stmt->close();
$conn->close();
?>
