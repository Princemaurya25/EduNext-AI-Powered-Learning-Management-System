<?php
require_once dirname(__DIR__) . '/core/Model.php';

class Notification extends Model {
    
    /**
     * Get user's notifications
     */
    public function getNotificationsByUser($userId, $limit = 10) {
        return $this->query(
            "SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit",
            ['user_id' => $userId, 'limit' => (int)$limit]
        )->fetchAll();
    }

    /**
     * Get unread notifications count
     */
    public function getUnreadCount($userId) {
        $stmt = $this->query("SELECT COUNT(*) as count FROM notifications WHERE user_id = :user_id AND is_read = 0", ['user_id' => $userId]);
        return $stmt->fetch()['count'] ?? 0;
    }

    /**
     * Create a notification
     */
    public function add($userId, $title, $message) {
        $this->query(
            "INSERT INTO notifications (user_id, title, message) VALUES (:user_id, :title, :message)",
            [
                'user_id' => $userId,
                'title' => $title,
                'message' => $message
            ]
        );
    }

    /**
     * Mark all as read for user
     */
    public function markAllAsRead($userId) {
        $this->query("UPDATE notifications SET is_read = 1 WHERE user_id = :user_id", ['user_id' => $userId]);
    }
}
?>
