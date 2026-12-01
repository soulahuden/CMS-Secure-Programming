<?php

require_once __DIR__ . '/../db.php';

function login_attempt_record(string $email, string $ip): void
{
    $query = db()->prepare('INSERT INTO login_attempts (email, ip_address) VALUES (?, ?)');
    $query->execute([$email, $ip]);
}

function login_attempt_count_recent(string $email, string $ip, int $minutes): int
{
    $query = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE (email = ? OR ip_address = ?) AND attempted_at > (NOW() - INTERVAL ? MINUTE)');
    $query->execute([$email, $ip, $minutes]);

    return (int) $query->fetchColumn();
}

function login_attempt_clear(string $email, string $ip): void
{
    $query = db()->prepare('DELETE FROM login_attempts WHERE email = ? OR ip_address = ?');
    $query->execute([$email, $ip]);
}
