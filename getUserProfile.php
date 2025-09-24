<?php
header('Content-Type: application/json');
include 'db.php';

$username = $_GET['username'] ?? '';

if(empty($username)){
    echo json_encode(["error"=>"Missing username"]);
    exit();
}

$stmt = $conn->prepare("SELECT username, role, user_type, license_no, security_question, security_answer FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    echo json_encode($result->fetch_assoc());
}else{
    echo json_encode(["error"=>"User not found"]);
}
?>
