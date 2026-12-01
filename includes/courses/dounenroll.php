<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../queries/enrollments.php';

csrf_check();

require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /courses/index.php');
    exit;
}

$course_id = (int) ($_POST['course_id'] ?? 0);

enrollment_delete($_SESSION['id'], $course_id);

header('Location: /courses/view.php?id=' . $course_id);
exit;
