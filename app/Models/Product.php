<?php

declare(strict_types=1);

namespace App\Models;

final class Product extends BaseModel
{
    public function all(int $limit = 100, int $offset = 0, array $filters = []): array
    {
        $where = [];
        $params = [];

        if (isset($filters['min_price']) && $filters['min_price'] !== '' && $filters['min_price'] !== null) {
            $where[] = 'price >= :min_price';
            $params['min_price'] = (float) $filters['min_price'];
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '' && $filters['max_price'] !== null) {
            $where[] = 'price <= :max_price';
            $params['max_price'] = (float) $filters['max_price'];
        }

        if (!empty($filters['sale'])) {
            $where[] = 'old_price IS NOT NULL AND old_price > price';
        }

        if (isset($filters['category']) && $filters['category'] !== '' && $filters['category'] !== null) {
            $where[] = 'category = :category';
            $params['category'] = trim((string)$filters['category']);
        }

        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $sql = "SELECT id, name, description, price, old_price, image_path, category, created_at, updated_at 
                FROM products {$whereSql} ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $val) {
            $stmt->bindValue(':' . $key, $val, is_float($val) ? \PDO::PARAM_STR : \PDO::PARAM_STR);
        }
        
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function count(array $filters = []): int
    {
        $where = [];
        $params = [];

        if (isset($filters['min_price']) && $filters['min_price'] !== '' && $filters['min_price'] !== null) {
            $where[] = 'price >= :min_price';
            $params['min_price'] = (float) $filters['min_price'];
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '' && $filters['max_price'] !== null) {
            $where[] = 'price <= :max_price';
            $params['max_price'] = (float) $filters['max_price'];
        }

        if (!empty($filters['sale'])) {
            $where[] = 'old_price IS NOT NULL AND old_price > price';
        }

        if (isset($filters['category']) && $filters['category'] !== '' && $filters['category'] !== null) {
            $where[] = 'category = :category';
            $params['category'] = trim((string)$filters['category']);
        }

        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM products {$whereSql}");
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (name, description, price, old_price, image_path, category) VALUES (:name, :description, :price, :old_price, :image_path, :category)'
        );
        $stmt->execute([
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'old_price' => $data['old_price'],
            'image_path' => $data['image_path'],
            'category' => $data['category'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE products SET name = :name, description = :description, price = :price, old_price = :old_price, image_path = :image_path, category = :category WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'old_price' => $data['old_price'],
            'image_path' => $data['image_path'],
            'category' => $data['category'],
        ]);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function getCategories(): array
    {
        $stmt = $this->db->query('SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != "" ORDER BY category');
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
