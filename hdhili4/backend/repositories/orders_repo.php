<?php

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/products_repo.php';

function orders_create(int $userId, array $items): int
{
    // $items: [ ['product_id'=>int, 'quantity'=>int], ... ]
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $total = 0.0;
        $pricedItems = [];

        foreach ($items as $it) {
            $pid = (int)($it['product_id'] ?? 0);
            $qty = (int)($it['quantity'] ?? 0);
            if ($pid <= 0 || $qty <= 0) {
                throw new RuntimeException('Invalid order item.');
            }

            $p = products_find($pid);
            if (!$p) {
                throw new RuntimeException('Product not found: ' . $pid);
            }

            // Lock stock row for consistency.
            $lock = $pdo->prepare('SELECT id, stock, price FROM products WHERE id = :id FOR UPDATE');
            $lock->execute([':id' => $pid]);
            $row = $lock->fetch();
            if (!$row) {
                throw new RuntimeException('Product not found while locking: ' . $pid);
            }
            if ((int)$row['stock'] < $qty) {
                throw new RuntimeException('Not enough stock for: ' . $p['name']);
            }

            $unit = (float)$row['price'];
            $total += $unit * $qty;
            $pricedItems[] = ['product_id' => $pid, 'quantity' => $qty, 'unit_price' => $unit];

            $upd = $pdo->prepare('UPDATE products SET stock = stock - :qty WHERE id = :id');
            $upd->execute([':qty' => $qty, ':id' => $pid]);
        }

        $stmt = $pdo->prepare('
            INSERT INTO orders (user_id, total_price)
            VALUES (:user_id, :total)
            RETURNING id
        ');
        $stmt->execute([':user_id' => $userId, ':total' => $total]);
        $orderId = (int)$stmt->fetchColumn();

        $ins = $pdo->prepare('
            INSERT INTO order_items (order_id, product_id, quantity, unit_price)
            VALUES (:order_id, :product_id, :quantity, :unit_price)
        ');
        foreach ($pricedItems as $pi) {
            $ins->execute([
                ':order_id' => $orderId,
                ':product_id' => $pi['product_id'],
                ':quantity' => $pi['quantity'],
                ':unit_price' => $pi['unit_price'],
            ]);
        }

        $pdo->commit();
        return $orderId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function orders_list_all(): array
{
    $stmt = db()->query('
        SELECT o.id, o.user_id, u.email, u.name, o.total_price, o.created_at
        FROM orders o
        JOIN users u ON u.id = o.user_id
        ORDER BY o.created_at DESC
    ');
    return $stmt->fetchAll();
}

function order_items_for_order(int $orderId): array
{
    $stmt = db()->prepare('
        SELECT oi.id, oi.product_id, p.name, oi.quantity, oi.unit_price
        FROM order_items oi
        JOIN products p ON p.id = oi.product_id
        WHERE oi.order_id = :order_id
        ORDER BY oi.id ASC
    ');
    $stmt->execute([':order_id' => $orderId]);
    return $stmt->fetchAll();
}

