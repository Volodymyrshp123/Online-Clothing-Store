<?php

declare(strict_types=1);

namespace App\Models;

final class GalleryImage extends BaseModel
{
    public function all(): array
    {
        return $this->db
            ->query('SELECT id, title, path, created_at FROM gallery_images ORDER BY created_at DESC')
            ->fetchAll();
    }

    public function create(string $title, string $path): int
    {
        $stmt = $this->db->prepare('INSERT INTO gallery_images (title, path) VALUES (:title, :path)');
        $stmt->execute([
            'title' => $title,
            'path' => $path,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM gallery_images WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
