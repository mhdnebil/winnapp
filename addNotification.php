<?php
header('Content-Type: application/json');
include 'db.php';

$userId   = $_POST['userId'] ?? null;
$userType = $_POST['userType'] ?? '';
$message  = $_POST['message'] ?? '';

if(empty($userType) || empty($message)){
    echo json_encode(["error"=>"Missing parameters"]);
    exit();
}

$stmt = $conn->prepare("INSERT INTO notifications (user_id, notif_user_type, message, status) VALUES (?, ?, ?, 'unread')");
$stmt->bind_param("sss", $userId, $userType, $message);

if($stmt->execute()){
    echo json_encode(["success"=>true]);
}else{
    echo json_encode(["error"=>"Failed to add notification"]);
}
?>
