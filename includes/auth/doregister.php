<?php

require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../queries/users.php';

csrf_check();

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$answer_1 = $_POST['answer_1'] ?? '';
$answer_2 = $_POST['answer_2'] ?? '';
$answer_3 = $_POST['answer_3'] ?? '';

if ($name == '' || $email == '' || $password == '') {
    header('Location: /auth/register.php?error=' . urlencode('Fill in all fields.'));
    exit;
}

if ($answer_1 == '' || $answer_2 == '' || $answer_3 == '') {
    header('Location: /auth/register.php?error=' . urlencode('Answer all security questions.'));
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

$answer_1_hash = password_hash(strtolower(trim($answer_1)), PASSWORD_DEFAULT);
$answer_2_hash = password_hash(strtolower(trim($answer_2)), PASSWORD_DEFAULT);
$answer_3_hash = password_hash(strtolower(trim($answer_3)), PASSWORD_DEFAULT);

user_create($name, $email, password_hash($password, PASSWORD_DEFAULT), $answer_1_hash, $answer_2_hash, $answer_3_hash);
header('Location: /auth/login.php');
exit;
