<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../queries/courses.php';

csrf_check();

require_role('lecturer');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /courses/create.php');
    exit;
}

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($title === '') {
    header('Location: /courses/create.php?error=' . urlencode('Title is required.'));
    exit;
}

course_create($_SESSION['id'], $title, $description);
header('Location: /courses/index.php');
exit;
