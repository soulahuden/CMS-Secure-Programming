<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../queries/courses.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /courses/create.php');
    exit;
}

header('Location: /courses/create.php');
exit;
