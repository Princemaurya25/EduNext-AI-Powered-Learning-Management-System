<?php
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/core/Model.php';
require_once dirname(__DIR__) . '/models/Notification.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notifModel = new Notification();
    $notifModel->markAllAsRead($_SESSION['user_id']);
    
    echo json_encode(['success' => true, 'message' => 'All notifications marked as read.']);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method Not Allowed']);
exit;
?>
