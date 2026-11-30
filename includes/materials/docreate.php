<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../upload.php';
require_once __DIR__ . '/../queries/materials.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /materials/create.php');
    exit;
}

header('Location: /materials/create.php');
exit;
