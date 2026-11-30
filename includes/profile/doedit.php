<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../queries/users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /profile/edit.php');
    exit;
}

header('Location: /profile/edit.php');
exit;
