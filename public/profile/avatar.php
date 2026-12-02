<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/queries/users.php';

require_login();

$user = user_find_by_id($_SESSION['id']);
$avatar = $user['avatar_path'] ?? '';

if (!preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png)$/', $avatar)) {
    header('Location: /assets/img/default-avatar.png');
    exit;
}

$path = __DIR__ . '/../../uploads/avatars/' . $avatar;

if (!is_file($path)) {
    header('Location: /assets/img/default-avatar.png');
    exit;
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($path);

if ($mime !== 'image/png' && $mime !== 'image/jpeg') {
    header('Location: /assets/img/default-avatar.png');
    exit;
}

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
exit;
