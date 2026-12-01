<?php

require_once __DIR__ . '/../db.php';

function user_find_by_email(string $email): ?array
{
    $query = db()->prepare('SELECT id, name, email, password_hash, role, is_active FROM users WHERE email = ?');
    $query->execute([$email]);
    $user = $query->fetch();

    return $user ?: null;
}

function user_create(string $name, string $email, string $password_hash): void
{
    $query = db()->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
    $query->execute([$name, $email, $password_hash]);
}
