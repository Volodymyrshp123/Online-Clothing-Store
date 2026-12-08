<?php

declare(strict_types=1);

namespace App\Models;

final class PrivateChat extends BaseModel
{
    public function users(): array
    {
        return $this->db
            ->query(
                "SELECT u.id, u.name, u.email,
                        c.id AS conversation_id,
                        (SELECT MAX(created_at) FROM private_messages WHERE conversation_id = c.id) AS last_message_at
                 FROM users u
                 LEFT JOIN private_conversations c ON c.user_id = u.id
                 WHERE u.role = 'user'
                 ORDER BY last_message_at DESC, u.name ASC"
            )
            ->fetchAll();
    }

    public function messagesForUser(int $userId): array
    {
        $conversationId = $this->conversationIdForUser($userId);
        $stmt = $this->db->prepare(
            'SELECT private_messages.id, private_messages.sender_id, private_messages.message,
                    private_messages.created_at, users.name AS sender_name
             FROM private_messages
             INNER JOIN users ON users.id = private_messages.sender_id
             WHERE private_messages.conversation_id = :conversation_id
             ORDER BY private_messages.created_at ASC'
        );
        $stmt->execute(['conversation_id' => $conversationId]);

        return $stmt->fetchAll();
    }

    public function send(int $userId, int $senderId, string $message): int
    {
        $conversationId = $this->conversationIdForUser($userId);
        $stmt = $this->db->prepare(
            'INSERT INTO private_messages (conversation_id, sender_id, message)
             VALUES (:conversation_id, :sender_id, :message)'
        );
        $stmt->execute([
            'conversation_id' => $conversationId,
            'sender_id' => $senderId,
            'message' => $message,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function deleteMessage(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM private_messages WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    private function conversationIdForUser(int $userId): int
    {
        $stmt = $this->db->prepare('SELECT id FROM private_conversations WHERE user_id = :user_id LIMIT 1');
        $stmt->execute(['user_id' => $userId]);
        $conversation = $stmt->fetch();

        if ($conversation) {
            return (int) $conversation['id'];
        }

        $stmt = $this->db->prepare('INSERT INTO private_conversations (user_id) VALUES (:user_id)');
        $stmt->execute(['user_id' => $userId]);

        return (int) $this->db->lastInsertId();
    }
}
