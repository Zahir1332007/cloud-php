<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;
use Throwable;

/**
 * Modelo de pedidos con transacciones ACID y bloqueo pesimista de stock.
 */
final class Order
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Crea un pedido completo descontando stock de forma atómica.
     *
     * @param array<int, array{product_id:int, quantity:int}> $items
     */
    public function createWithItems(int $userId, array $shipping, array $items): int
    {
        if (empty($items)) {
            throw new RuntimeException('El carrito está vacío.');
        }

        $this->db->beginTransaction();

        try {
            $totalAmount = 0.0;
            $resolvedItems = [];

            $lockStmt = $this->db->prepare(
                'SELECT id, name, price, stock FROM products WHERE id = :id AND is_active = 1 FOR UPDATE'
            );

            foreach ($items as $item) {
                $productId = (int) $item['product_id'];
                $quantity = (int) $item['quantity'];

                if ($quantity <= 0) {
                    throw new RuntimeException('Cantidad inválida en el carrito.');
                }

                $lockStmt->execute(['id' => $productId]);
                $product = $lockStmt->fetch();

                if (!$product) {
                    throw new RuntimeException('Uno de los productos ya no está disponible.');
                }

                if ((int) $product['stock'] < $quantity) {
                    throw new RuntimeException('Stock insuficiente para: ' . $product['name']);
                }

                $unitPrice = (float) $product['price'];
                $totalAmount += $unitPrice * $quantity;
                $resolvedItems[] = [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                ];
            }

            $orderStmt = $this->db->prepare(
                'INSERT INTO orders (user_id, total_amount, status, shipping_name, shipping_address, shipping_phone, notes)
                 VALUES (:user_id, :total_amount, :status, :shipping_name, :shipping_address, :shipping_phone, :notes)'
            );
            $orderStmt->execute([
                'user_id' => $userId,
                'total_amount' => round($totalAmount, 2),
                'status' => 'pending',
                'shipping_name' => $shipping['name'],
                'shipping_address' => $shipping['address'],
                'shipping_phone' => $shipping['phone'],
                'notes' => $shipping['notes'] ?? null,
            ]);

            $orderId = (int) $this->db->lastInsertId();

            $itemStmt = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, quantity, unit_price)
                 VALUES (:order_id, :product_id, :quantity, :unit_price)'
            );
            $stockStmt = $this->db->prepare(
                'UPDATE products SET stock = stock - :qty WHERE id = :id'
            );

            foreach ($resolvedItems as $resolved) {
                $itemStmt->execute([
                    'order_id' => $orderId,
                    'product_id' => $resolved['product_id'],
                    'quantity' => $resolved['quantity'],
                    'unit_price' => $resolved['unit_price'],
                ]);
                $stockStmt->execute([
                    'qty' => $resolved['quantity'],
                    'id' => $resolved['product_id'],
                ]);
            }

            $this->db->commit();
            return $orderId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function findByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function findWithItems(int $orderId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT o.*, u.name AS customer_name, u.email AS customer_email
             FROM orders o
             INNER JOIN users u ON u.id = o.user_id
             WHERE o.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $orderId]);
        $order = $stmt->fetch();

        if (!$order) {
            return null;
        }

        $itemsStmt = $this->db->prepare(
            'SELECT oi.*, p.name AS product_name, p.slug AS product_slug
             FROM order_items oi
             INNER JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id = :order_id'
        );
        $itemsStmt->execute(['order_id' => $orderId]);
        $order['items'] = $itemsStmt->fetchAll();

        return $order;
    }

    public function allForAdmin(): array
    {
        $sql = 'SELECT o.*, u.name AS customer_name, u.email AS customer_email
                FROM orders o
                INNER JOIN users u ON u.id = o.user_id
                ORDER BY o.created_at DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function updateStatus(int $orderId, string $status): bool
    {
        $allowed = ['pending', 'paid', 'shipped', 'delivered', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        $stmt = $this->db->prepare('UPDATE orders SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $orderId]);
    }

    public function stats(): array
    {
        $totalOrders = (int) $this->db->query('SELECT COUNT(*) FROM orders')->fetchColumn();
        $totalRevenue = (float) $this->db->query(
            "SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status != 'cancelled'"
        )->fetchColumn();

        return [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
        ];
    }
}
