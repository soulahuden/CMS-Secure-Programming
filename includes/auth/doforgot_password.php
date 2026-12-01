<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../mailer.php';
require_once __DIR__ . '/../queries/users.php';
require_once __DIR__ . '/../queries/password_resets.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /auth/forgot_password.php');
    exit;
}

csrf_check();

header('Location: /auth/forgot_password.php');
exit;
