<?php

require_once __DIR__ . '/../db.php';

function user_find_by_email(string $email): ?array
{
    $query = db()->prepare('SELECT id, name, email, password_hash, role, is_active FROM users WHERE email = ?');
    $query->execute([$email]);
    $user = $query->fetch();

    return $user ?: null;
}

function user_create(string $name, string $email, string $password_hash, string $answer_1_hash, string $answer_2_hash, string $answer_3_hash): void
{
    $query = db()->prepare('INSERT INTO users (name, email, password_hash, security_answer_1_hash, security_answer_2_hash, security_answer_3_hash) VALUES (?, ?, ?, ?, ?, ?)');
    $query->execute([$name, $email, $password_hash, $answer_1_hash, $answer_2_hash, $answer_3_hash]);
}

function user_find_security(string $email): ?array
{
    $query = db()->prepare('SELECT id, security_answer_1_hash, security_answer_2_hash, security_answer_3_hash FROM users WHERE email = ?');
    $query->execute([$email]);
    $user = $query->fetch();

    return $user ?: null;
}

function user_update_password(int $id, string $password_hash): void
{
    $query = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
    $query->execute([$password_hash, $id]);
}

function user_find_by_id(int $id): ?array
{
    $query = db()->prepare('SELECT id, name, email, role, bio, avatar_path, is_active FROM users WHERE id = ?');
    $query->execute([$id]);
    $user = $query->fetch();

    return $user ?: null;
}

function user_update_profile(int $id, string $name, string $bio): void
{
    $query = db()->prepare('UPDATE users SET name = ?, bio = ? WHERE id = ?');
    $query->execute([$name, $bio, $id]);
}

function user_update_avatar(int $id, string $avatar_path): void
{
    $query = db()->prepare('UPDATE users SET avatar_path = ? WHERE id = ?');
    $query->execute([$avatar_path, $id]);
}
