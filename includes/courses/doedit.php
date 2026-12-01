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
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

$course = course_find_by_id($id);

if (!$course || $course['lecturer_id'] != $_SESSION['id']) {
    header('Location: /errors/403.php');
    exit;
}

if ($title === '') {
    header('Location: /courses/edit.php?id=' . $id . '&error=' . urlencode('Title is required.'));
    exit;
}

course_update($id, $title, $description);
header('Location: /courses/view.php?id=' . $id);
exit;
