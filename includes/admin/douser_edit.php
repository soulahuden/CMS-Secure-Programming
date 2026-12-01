<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../queries/users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/user_edit.php');
    exit;
}

csrf_check();

header('Location: /admin/user_edit.php');
exit;
