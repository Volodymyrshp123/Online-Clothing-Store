<?php

declare(strict_types=1);

namespace App\Models;

final class Order extends BaseModel
{
    public function all(): array
    {
        return $this->db
            ->query(
                'SELECT orders.*, 
                 (SELECT COUNT(*) FROM order_items WHERE order_id = orders.id) as items_count
                 FROM orders
                 ORDER BY orders.created_at DESC'
            )
            ->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch();

        if ($order) {
            $stmt = $this->db->prepare(
                'SELECT oi.*, p.name as product_name, p.image_path as product_image 
                 FROM order_items oi
                 LEFT JOIN products p ON p.id = oi.product_id
                 WHERE oi.order_id = :order_id'
            );
            $stmt->execute(['order_id' => $id]);
            $order['items'] = $stmt->fetchAll();
        }

        return $order ?: null;
    }

    public function findByEmail(string $email): array
    {
        if ($email === '') {
            return [];
        }

        $stmt = $this->db->prepare('SELECT * FROM orders WHERE email = :email ORDER BY created_at DESC');
        $stmt->execute(['email' => $email]);
        $orders = $stmt->fetchAll();

        foreach ($orders as &$order) {
            $stmtItems = $this->db->prepare(
                'SELECT oi.*, p.name as product_name, p.image_path as product_image 
                 FROM order_items oi
                 LEFT JOIN products p ON p.id = oi.product_id
                 WHERE oi.order_id = :order_id'
            );
            $stmtItems->execute(['order_id' => $order['id']]);
            $order['items'] = $stmtItems->fetchAll();
        }

        return $orders;
    }

    public function create(array $data, array $items): int
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO orders
                    (customer_name, phone, email, address, comment, total_price)
                 VALUES
                    (:customer_name, :phone, :email, :address, :comment, :total_price)'
            );
            $stmt->execute([
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'address' => $data['address'],
                'comment' => $data['comment'],
                'total_price' => $data['total_price'],
            ]);

            $orderId = (int) $this->db->lastInsertId();

            $stmtItem = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, price, quantity, size)
                 VALUES (:order_id, :product_id, :price, :quantity, :size)'
            );

            foreach ($items as $item) {
                $stmtItem->execute([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'size' => $item['size'],
                ]);
            }

            $this->db->commit();
            return $orderId;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE orders SET status = :status WHERE id = :id');

        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM orders WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
