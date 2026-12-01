<?php

require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../queries/users.php';
require_once __DIR__ . '/../queries/login_attempts.php';

csrf_check();

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'] ?? '';

if (login_attempt_count_recent($email, $ip, 15) >= 5) {
    header('Location: /auth/login.php?error=' . urlencode('Too many attempts. Try again later.'));
    exit;
}

$user = user_find_by_email($email);

if ($user && $user['is_active'] && password_verify($password, $user['password_hash'])) {
    login_attempt_clear($email, $ip);
    session_regenerate_id(true);

    $_SESSION['loggedin'] = true;
    $_SESSION['id'] = $user['id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    header('Location: /dashboard.php');
    exit;
}

login_attempt_record($email, $ip);
header('Location: /auth/login.php?error=' . urlencode('Invalid email or password.'));
exit;
