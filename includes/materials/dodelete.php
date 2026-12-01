<?php
require_once __DIR__ . '/../init.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../queries/courses.php';
require_once __DIR__ . '/../queries/materials.php';

csrf_check();

require_role('lecturer');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /courses/index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$material = material_find_by_id($id);

if (!$material) {
    header('Location: /errors/404.php');
    exit;
}

$course = course_find_by_id($material['course_id']);

if (!$course || $course['lecturer_id'] != $_SESSION['id']) {
    header('Location: /errors/403.php');
    exit;
}

if ($material['file_path']) {
    $file = __DIR__ . '/../../uploads/materials/' . $material['file_path'];
    if (is_file($file)) {
        unlink($file);
    }
}

material_delete($id);
header('Location: /courses/view.php?id=' . $material['course_id']);
exit;
