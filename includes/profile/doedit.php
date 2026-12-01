<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../queries/users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /profile/edit.php');
    exit;
}

csrf_check();

require_login();

$name = trim($_POST['name'] ?? '');
$bio = trim($_POST['bio'] ?? '');

if ($name === '' || mb_strlen($name) > 100) {
    header('Location: /profile/edit.php?error=' . urlencode('Name is required (max 100 characters).'));
    exit;
}

if (mb_strlen($bio) > 1000) {
    header('Location: /profile/edit.php?error=' . urlencode('Bio is too long (max 1000 characters).'));
    exit;
}

user_update_profile($_SESSION['id'], $name, $bio);
$_SESSION['name'] = $name;

header('Location: /profile/index.php?success=' . urlencode('Profile updated.'));
exit;
