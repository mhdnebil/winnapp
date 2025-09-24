<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');

$host = "localhost";
$dbname = "winapp_db";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'DB connection failed']);
    exit;
}

// Read POST data
$user = trim($_POST['username'] ?? '');
$pass = trim($_POST['password'] ?? '');

if (empty($user) || empty($pass)) {
    echo json_encode(['success' => false, 'message' => 'All fields required']);
    exit;
}

// Prepare SQL
$stmt = $conn->prepare("SELECT username, role, user_type, password FROM users WHERE username=? AND password=?");
$stmt->bind_param("ss", $user, $pass);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result( $usernameDb, $role, $user_type, $passwordDb);
    $stmt->fetch();

    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'user' => [
          
            'username' => $usernameDb,
            'role' => $role,
            'user_type' => $user_type,
            'password' => $passwordDb
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
}

$stmt->close();
$conn->close();
