<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/queries/courses.php';
require_once __DIR__ . '/../../includes/queries/materials.php';

require_login();

$id = (int) ($_GET['id'] ?? 0);
$material = material_find_by_id($id);

if (!$material || !$material['file_path']) {
    header('Location: /errors/404.php');
    exit;
}

$course = course_find_by_id($material['course_id']);

if (!$course || !can_access_course($course)) {
    header('Location: /errors/403.php');
    exit;
}

$path = __DIR__ . '/../../uploads/materials/' . basename($material['file_path']);

if (!is_file($path)) {
    header('Location: /errors/404.php');
    exit;
}

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($material['file_path']) . '"');
header('Content-Length: ' . filesize($path));
readfile($path);
exit;
