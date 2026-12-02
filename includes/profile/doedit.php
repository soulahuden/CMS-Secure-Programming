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

$name = $_POST['name'] ?? '';
$bio = $_POST['bio'] ?? '';

if (!is_string($name) || !is_string($bio) || !mb_check_encoding($name, 'UTF-8') || !mb_check_encoding($bio, 'UTF-8')) {
    header('Location: /profile/edit.php?error=' . urlencode('Invalid input.'));
    exit;
}

$name = trim(preg_replace('/\s+/u', ' ', $name));
$bio = trim($bio);

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    header('Location: /profile/edit.php?error=' . urlencode('Name must be between 2 and 100 characters.'));
    exit;
}

if (!preg_match("/^[\p{L}\p{M}' .-]+$/u", $name)) {
    header('Location: /profile/edit.php?error=' . urlencode('Name may only contain letters, spaces, apostrophes, dots and hyphens.'));
    exit;
}

if (mb_strlen($bio) > 500) {
    header('Location: /profile/edit.php?error=' . urlencode('Bio must not exceed 500 characters.'));
    exit;
}

user_update_profile($_SESSION['id'], $name, $bio);
$_SESSION['name'] = $name;

header('Location: /profile/index.php?success=' . urlencode('Profile updated.'));
exit;
