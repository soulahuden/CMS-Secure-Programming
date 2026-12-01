<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/queries/courses.php';

require_role('lecturer');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/courses/doedit.php';
}

$id = (int) ($_GET['id'] ?? 0);
$course = course_find_by_id($id);

if (!$course || $course['lecturer_id'] != $_SESSION['id']) {
    header('Location: /errors/403.php');
    exit;
}

$page_title = 'Edit course';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Edit course</h1>
    <form method="post" action="edit.php?id=<?= (int) $course['id'] ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $course['id'] ?>">
        <label>Title
            <input type="text" name="title" value="<?= htmlspecialchars($course['title']) ?>" required>
        </label>
        <label>Description
            <textarea name="description"><?= htmlspecialchars($course['description'] ?? '') ?></textarea>
        </label>
        <div class="actions">
            <button type="submit">Save</button>
            <a href="view.php?id=<?= (int) $course['id'] ?>" role="button" class="secondary">Cancel</a>
        </div>
    </form>
    <form method="post" action="delete.php">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $course['id'] ?>">
        <button type="submit" class="danger">Delete course</button>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
