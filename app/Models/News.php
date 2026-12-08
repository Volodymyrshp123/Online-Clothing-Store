<?php

declare(strict_types=1);

namespace App\Models;

final class News extends BaseModel
{
    public function all(int $limit = 100, int $offset = 0): array
    {
        $stmt = $this->db->prepare('SELECT id, title, body, image_path, created_at, updated_at FROM news ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM news')->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO news (title, body, image_path) VALUES (:title, :body, :image_path)');
        $stmt->execute([
            'title' => $data['title'],
            'body' => $data['body'],
            'image_path' => $data['image_path'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE news SET title = :title, body = :body, image_path = :image_path WHERE id = :id');

        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'body' => $data['body'],
            'image_path' => $data['image_path'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM news WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
