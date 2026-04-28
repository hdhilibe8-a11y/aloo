<?php

require_once __DIR__ . '/../db.php';

function users_find_by_email(string $email): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $u = $stmt->fetch();
    return $u ?: null;
}

function users_find_by_id(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $u = $stmt->fetch();
    return $u ?: null;
}

function users_create(string $name, string $email, string $password, string $role = 'customer'): int
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = db()->prepare('
        INSERT INTO users (name, email, password_hash, role)
        VALUES (:name, :email, :hash, :role)
        RETURNING id
    ');
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':hash' => $hash,
        ':role' => $role,
    ]);
    return (int)$stmt->fetchColumn();
}

function users_list(): array
{
    return db()->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
}

function users_update_role(int $id, string $role): void
{
    $stmt = db()->prepare('UPDATE users SET role = :role WHERE id = :id');
    $stmt->execute([':role' => $role, ':id' => $id]);
}

