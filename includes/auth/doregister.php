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

if (!str_ends_with($email, '@gmail.com') && !str_ends_with($email, '@outlook.com')) {
    header('Location: /auth/register.php?error=' . urlencode('Email must be Gmail or Outlook.'));
    exit;
}

if (strlen($password) <= 8) {
    header('Location: /auth/register.php?error=' . urlencode('Password must be more than 8 characters.'));
    exit;
}

$upper = false;
$lower = false;
$digit = false;

for ($i = 0; $i < strlen($password); $i++) {
    $char = $password[$i];
    if (ctype_upper($char)) {
        $upper = true;
    }
    if (ctype_lower($char)) {
        $lower = true;
    }
    if (ctype_digit($char)) {
        $digit = true;
    }
}

if (!$upper || !$lower || !$digit) {
    header('Location: /auth/register.php?error=' . urlencode('Password must have an uppercase letter, a lowercase letter, and a digit.'));
    exit;
}

if (user_find_by_email($email)) {
    header('Location: /auth/register.php?error=' . urlencode('Email already used.'));
    exit;
}

user_create($name, $email, password_hash($password, PASSWORD_DEFAULT));
header('Location: /auth/login.php');
exit;
