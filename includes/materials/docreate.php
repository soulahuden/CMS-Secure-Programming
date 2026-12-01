<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../upload.php';
require_once __DIR__ . '/../queries/courses.php';
require_once __DIR__ . '/../queries/materials.php';

csrf_check();

require_role('lecturer');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /courses/index.php');
    exit;
}

$course_id = (int) ($_POST['course_id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$body = trim($_POST['body'] ?? '');

$course = course_find_by_id($course_id);

if (!$course || $course['lecturer_id'] != $_SESSION['id']) {
    header('Location: /errors/403.php');
    exit;
}

if ($title === '') {
    header('Location: /materials/create.php?course_id=' . $course_id . '&error=' . urlencode('Title is required.'));
    exit;
}

$file_path = null;

if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $file_path = save_material_file($_FILES['file']);

    if ($file_path === null) {
        header('Location: /materials/create.php?course_id=' . $course_id . '&error=' . urlencode('Invalid file.'));
        exit;
    }
}

material_create($course_id, $title, $body, $file_path);
header('Location: /courses/view.php?id=' . $course_id);
exit;
