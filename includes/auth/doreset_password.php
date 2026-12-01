<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../queries/users.php';

csrf_check();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /auth/reset_password.php');
    exit;
}

$email = $_POST['email'] ?? '';
$answer_1 = strtolower(trim($_POST['answer_1'] ?? ''));
$answer_2 = strtolower(trim($_POST['answer_2'] ?? ''));
$answer_3 = strtolower(trim($_POST['answer_3'] ?? ''));
$password = $_POST['password'] ?? '';

if ($email == '' || $answer_1 == '' || $answer_2 == '' || $answer_3 == '' || $password == '') {
    header('Location: /auth/reset_password.php?error=' . urlencode('Fill in all fields.'));
    exit;
}

if (strlen($password) <= 8) {
    header('Location: /auth/reset_password.php?error=' . urlencode('Password must be more than 8 characters.'));
    exit;
}

$user = user_find_security($email);

if (
    !$user
    || !password_verify($answer_1, $user['security_answer_1_hash'])
    || !password_verify($answer_2, $user['security_answer_2_hash'])
    || !password_verify($answer_3, $user['security_answer_3_hash'])
) {
    header('Location: /auth/reset_password.php?error=' . urlencode('Incorrect email or answers.'));
    exit;
}

user_update_password($user['id'], password_hash($password, PASSWORD_DEFAULT));
header('Location: /auth/login.php?error=' . urlencode('Password updated. Please log in.'));
exit;
