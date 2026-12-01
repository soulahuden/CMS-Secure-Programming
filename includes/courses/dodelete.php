<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../queries/courses.php';

csrf_check();

require_role('lecturer');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /courses/index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$course = course_find_by_id($id);

if (!$course || $course['lecturer_id'] != $_SESSION['id']) {
    header('Location: /errors/403.php');
    exit;
}

course_delete($id);
header('Location: /courses/index.php');
exit;
