<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/queries/courses.php';
require_once __DIR__ . '/../../includes/queries/materials.php';

require_login();

$id = (int) ($_GET['id'] ?? 0);
$material = material_find_by_id($id);

if (!$material) {
    header('Location: /errors/404.php');
    exit;
}

$course = course_find_by_id($material['course_id']);

if (!$course || !can_access_course($course)) {
    header('Location: /errors/403.php');
    exit;
}

$is_owner = ($_SESSION['role'] ?? '') === 'lecturer' && $course['lecturer_id'] == $_SESSION['id'];

$page_title = $material['title'];
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <div class="page-head">
        <h1><?= htmlspecialchars($material['title']) ?></h1>
        <?php if ($is_owner): ?>
            <a href="edit.php?id=<?= (int) $material['id'] ?>" role="button" class="secondary">Edit</a>
        <?php endif; ?>
    </div>
    <p class="muted">Course: <?= htmlspecialchars($course['title']) ?></p>
    <p><?= nl2br(htmlspecialchars($material['body'] ?? '')) ?></p>
    <?php if ($material['file_path']): ?>
        <p><a href="download.php?id=<?= (int) $material['id'] ?>" role="button">Download file</a></p>
    <?php endif; ?>
    <a href="/courses/view.php?id=<?= (int) $course['id'] ?>">Back to course</a>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
