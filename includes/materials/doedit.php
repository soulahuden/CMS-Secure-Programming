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

$id = (int) ($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$body = trim($_POST['body'] ?? '');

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

if ($title === '') {
    header('Location: /materials/edit.php?id=' . $id . '&error=' . urlencode('Title is required.'));
    exit;
}

$file_path = $material['file_path'];

if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $new_path = save_material_file($_FILES['file']);

    if ($new_path === null) {
        header('Location: /materials/edit.php?id=' . $id . '&error=' . urlencode('Invalid file.'));
        exit;
    }

    if ($material['file_path']) {
        $old = __DIR__ . '/../../uploads/materials/' . $material['file_path'];
        if (is_file($old)) {
            unlink($old);
        }
    }

    $file_path = $new_path;
}

material_update($id, $title, $body, $file_path);
header('Location: /courses/view.php?id=' . $material['course_id']);
exit;
