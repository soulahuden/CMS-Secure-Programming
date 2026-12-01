<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/queries/courses.php';
require_once __DIR__ . '/../../includes/queries/materials.php';

require_role('lecturer');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/materials/doedit.php';
}

$id = (int) ($_GET['id'] ?? 0);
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

$page_title = 'Edit material';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Edit material</h1>
    <form method="post" action="edit.php?id=<?= (int) $material['id'] ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $material['id'] ?>">
        <label>Title
            <input type="text" name="title" value="<?= htmlspecialchars($material['title']) ?>" required>
        </label>
        <label>Content
            <textarea name="body"><?= htmlspecialchars($material['body'] ?? '') ?></textarea>
        </label>
        <?php if ($material['file_path']): ?>
            <p class="muted">Current file attached. Upload a new one to replace it.</p>
        <?php endif; ?>
        <label>File (optional)
            <input type="file" name="file">
        </label>
        <div class="actions">
            <button type="submit">Save</button>
            <a href="view.php?id=<?= (int) $material['id'] ?>" role="button" class="secondary">Cancel</a>
        </div>
    </form>
    <form method="post" action="delete.php">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $material['id'] ?>">
        <button type="submit" class="danger">Delete material</button>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
