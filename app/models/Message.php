<?php

class Message extends Model {

    public function findInbox(int $userId): array {
        return $this->rows(
            'SELECT m.*,
                    u_s.name AS sender_name,   u_s.profile_pic AS sender_pic,
                    u_r.name AS recipient_name, u_r.profile_pic AS recipient_pic,
                    a.id AS application_id, j.title AS job_title
             FROM messages m
             JOIN users u_s ON u_s.id = m.sender_id
             JOIN users u_r ON u_r.id = m.recipient_id
             LEFT JOIN applications a ON a.id = m.application_id
             LEFT JOIN jobs j ON j.id = a.job_id
             WHERE m.recipient_id = ? OR m.sender_id = ?
             ORDER BY m.sent_at DESC',
            'ii', [$userId, $userId]
        );
    }

    public function thread(int $userId, int $otherId, ?int $applicationId = null): array {
        if ($applicationId) {
            return $this->rows(
                'SELECT m.*, u.name AS sender_name
                 FROM messages m
                 JOIN users u ON u.id = m.sender_id
                 WHERE m.application_id = ?
                 ORDER BY m.sent_at ASC',
                'i', [$applicationId]
            );
        }
        return $this->rows(
            'SELECT m.*, u.name AS sender_name
             FROM messages m
             JOIN users u ON u.id = m.sender_id
             WHERE (m.sender_id = ? AND m.recipient_id = ?)
                OR (m.sender_id = ? AND m.recipient_id = ?)
             ORDER BY m.sent_at ASC',
            'iiii', [$userId, $otherId, $otherId, $userId]
        );
    }

    public function send(int $senderId, int $recipientId, string $body, ?int $applicationId = null): int {
        return $this->insert(
            'INSERT INTO messages (sender_id, recipient_id, application_id, body)
             VALUES (?, ?, ?, ?)',
            'iiis',
            [$senderId, $recipientId, $applicationId, $body]
        );
    }

    public function markRead(int $userId, int $senderId): void {
        $this->execute(
            'UPDATE messages SET is_read = 1 WHERE recipient_id = ? AND sender_id = ? AND is_read = 0',
            'ii', [$userId, $senderId]
        );
    }

    public function unreadCount(int $userId): int {
        return (int)$this->scalar(
            'SELECT COUNT(*) FROM messages WHERE recipient_id = ? AND is_read = 0',
            'i', [$userId]
        );
    }

    public function conversations(int $userId): array {
        return $this->rows(
            'SELECT
               CASE WHEN m.sender_id = ? THEN m.recipient_id ELSE m.sender_id END AS other_id,
               u.name AS other_name,
               u.email AS other_email,
               u.profile_pic AS other_pic,
               MAX(m.sent_at) AS last_at,
               SUM(CASE WHEN m.recipient_id = ? AND m.is_read = 0 THEN 1 ELSE 0 END) AS unread,
               (SELECT body FROM messages m2
                WHERE (m2.sender_id = ? AND m2.recipient_id = u.id)
                   OR (m2.sender_id = u.id AND m2.recipient_id = ?)
                ORDER BY m2.sent_at DESC LIMIT 1) AS last_body
             FROM messages m
             JOIN users u ON u.id = CASE WHEN m.sender_id = ? THEN m.recipient_id ELSE m.sender_id END
             WHERE m.sender_id = ? OR m.recipient_id = ?
             GROUP BY other_id, u.name, u.email, u.profile_pic
             ORDER BY last_at DESC',
            'iiiiiii',
            [$userId, $userId, $userId, $userId, $userId, $userId, $userId]
        );
    }
}
