<?php
header('Content-Type: application/json');
include 'db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? 'fetch';
$user_id = $_GET['user_id'] ?? ''; // current user ID
$isAdmin = $_GET['is_admin'] ?? '0'; // "1" = admin, "0" = user

if ($action === 'fetch') {
    $notifications = [];

    if ($isAdmin === '1') {
        // Admin sees only admin notifications
        $stmt = $conn->prepare("SELECT * FROM notifications WHERE notif_user_type='admin' AND status='unread' ORDER BY timestamp DESC");
    } else {
        if (empty($user_id)) {
            echo json_encode([]);
            exit();
        }
        // User sees their notifications + admin notifications
        $stmt = $conn->prepare("
            SELECT * FROM notifications 
            WHERE ((user_id = ? AND notif_user_type = 'user') OR notif_user_type = 'admin')
            AND status = 'unread'
            ORDER BY timestamp DESC
        ");
        $stmt->bind_param("s", $user_id);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }

    echo json_encode($notifications);
    exit();
}

if ($action === 'mark_read') {
    $notificationId = $_POST['notification_id'] ?? '';

    if (empty($notificationId)) {
        echo json_encode(['success' => false, 'message' => 'Notification ID required']);
        exit();
    }

    $stmt = $conn->prepare("UPDATE notifications SET status='read' WHERE id=?");
    $stmt->bind_param("i", $notificationId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Notification marked as read']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update notification']);
    }
    exit();
}

// Invalid action
echo json_encode(['success' => false, 'message' => 'Invalid action']);
?>
