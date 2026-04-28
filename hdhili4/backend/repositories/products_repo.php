<?php

require_once __DIR__ . '/../db.php';

function products_list(?string $category = null): array
{
    // Simple demo: categories derived from name keywords; keep schema small.
    $sql = 'SELECT * FROM products ORDER BY created_at DESC';
    $params = [];
    if ($category) {
        $sql = 'SELECT * FROM products WHERE lower(name) LIKE :q ORDER BY created_at DESC';
        $params[':q'] = '%' . strtolower($category) . '%';
    }
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function products_find(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $p = $stmt->fetch();
    return $p ?: null;
}

function products_create(string $name, string $description, float $price, int $stock, string $imageUrl): int
{
    $stmt = db()->prepare('
        INSERT INTO products (name, description, price, stock, image_url)
        VALUES (:name, :description, :price, :stock, :image_url)
        RETURNING id
    ');
    $stmt->execute([
        ':name' => $name,
        ':description' => $description,
        ':price' => $price,
        ':stock' => $stock,
        ':image_url' => $imageUrl,
    ]);
    return (int)$stmt->fetchColumn();
}

function products_update(int $id, string $name, string $description, float $price, int $stock, string $imageUrl): void
{
    $stmt = db()->prepare('
        UPDATE products
        SET name = :name, description = :description, price = :price, stock = :stock, image_url = :image_url
        WHERE id = :id
    ');
    $stmt->execute([
        ':id' => $id,
        ':name' => $name,
        ':description' => $description,
        ':price' => $price,
        ':stock' => $stock,
        ':image_url' => $imageUrl,
    ]);
}

function products_delete(int $id): void
{
    $stmt = db()->prepare('DELETE FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function products_decrement_stock(int $productId, int $qty): void
{
    $stmt = db()->prepare('
        UPDATE products
        SET stock = stock - :qty
        WHERE id = :id AND stock >= :qty
    ');
    $stmt->execute([':id' => $productId, ':qty' => $qty]);
    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException('Insufficient stock for product ' . $productId);
    }
}

