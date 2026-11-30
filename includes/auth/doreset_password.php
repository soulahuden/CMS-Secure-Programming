<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../queries/users.php';
require_once __DIR__ . '/../queries/password_resets.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /auth/reset_password.php');
    exit;
}

header('Location: /auth/reset_password.php');
exit;
