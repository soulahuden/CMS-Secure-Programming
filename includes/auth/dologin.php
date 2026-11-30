<?php

require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../queries/users.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$user = user_find_by_email($email);

if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['loggedin'] = true;
    $_SESSION['id'] = $user['id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    header('Location: /dashboard.php');
    exit;
}

header('Location: /auth/login.php?error=' . urlencode('Invalid email or password.'));
exit;
