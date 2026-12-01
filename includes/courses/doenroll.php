<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../queries/courses.php';
require_once __DIR__ . '/../queries/enrollments.php';

csrf_check();

require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /courses/index.php');
    exit;
}

$course_id = (int) ($_POST['course_id'] ?? 0);
$course = course_find_by_id($course_id);

if (!$course) {
    header('Location: /errors/404.php');
    exit;
}

if (!enrollment_exists($_SESSION['id'], $course_id)) {
    enrollment_create($_SESSION['id'], $course_id);
}

header('Location: /courses/view.php?id=' . $course_id);
exit;
