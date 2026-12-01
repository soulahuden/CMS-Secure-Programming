<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../upload.php';
require_once __DIR__ . '/../queries/users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /profile/photo.php');
    exit;
}

csrf_check();

require_login();

$user = user_find_by_id($_SESSION['id']);
$filename = save_avatar_file($_FILES['photo'] ?? []);

if ($filename === null) {
    header('Location: /profile/photo.php?error=' . urlencode('Photo must be a PNG or JPG image, max 2 MB.'));
    exit;
}

user_update_avatar($user['id'], $filename);

if ($user['avatar_path']) {
    $old = __DIR__ . '/../../uploads/avatars/' . basename($user['avatar_path']);
    if (is_file($old)) {
        unlink($old);
    }
}

header('Location: /profile/index.php?success=' . urlencode('Photo updated.'));
exit;
