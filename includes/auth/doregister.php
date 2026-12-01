<?php

require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../queries/users.php';

csrf_check();

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($name == '' || $email == '' || $password == '') {
    header('Location: /auth/register.php?error=' . urlencode('Fill in all fields.'));
    exit;
}

if (user_find_by_email($email)) {
    header('Location: /auth/register.php?error=' . urlencode('Email already used.'));
    exit;
}

user_create($name, $email, password_hash($password, PASSWORD_DEFAULT));
header('Location: /auth/login.php');
exit;
