<?php

declare(strict_types=1);

namespace App\Models;

final class Favorite extends BaseModel
{
    public function toggle(int $userId, int $productId): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM favorites WHERE user_id = :user_id AND product_id = :product_id');
        $stmt->execute(['user_id' => $userId, 'product_id' => $productId]);
        $favorite = $stmt->fetch();

        if ($favorite) {
            $stmt = $this->db->prepare('DELETE FROM favorites WHERE id = :id');
            $stmt->execute(['id' => $favorite['id']]);
            return false; // Removed
        }

        $stmt = $this->db->prepare('INSERT INTO favorites (user_id, product_id) VALUES (:user_id, :product_id)');
        $stmt->execute(['user_id' => $userId, 'product_id' => $productId]);
        return true; // Added
    }

    public function getUserFavorites(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.* FROM products p 
             INNER JOIN favorites f ON p.id = f.product_id 
             WHERE f.user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public function getUserFavoriteIds(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT product_id FROM favorites WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }
}
