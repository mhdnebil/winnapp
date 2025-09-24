<?php
header('Content-Type: application/json');
include 'db.php';

$username = $_POST['username'] ?? '';
$answer   = $_POST['answer'] ?? '';

if (empty($username) || empty($answer)) {
    echo json_encode(["success"=>false,"message"=>"Missing parameters"]);
    exit();
}

$stmt = $conn->prepare("SELECT security_answer FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row && $answer === $row['security_answer']) {
    echo json_encode(["success"=>true,"message"=>"Answer verified"]);
} else {
    echo json_encode(["success"=>false,"message"=>"Wrong answer"]);
}

$stmt->close();
$conn->close();
