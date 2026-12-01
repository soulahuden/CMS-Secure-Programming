<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/queries/courses.php';

require_role('lecturer');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/materials/docreate.php';
}

$course_id = (int) ($_GET['course_id'] ?? 0);
$course = course_find_by_id($course_id);

if (!$course || $course['lecturer_id'] != $_SESSION['id']) {
    header('Location: /errors/403.php');
    exit;
}

$page_title = 'Add material';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Add material</h1>
    <form method="post" action="create.php?course_id=<?= (int) $course['id'] ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="course_id" value="<?= (int) $course['id'] ?>">
        <label>Title
            <input type="text" name="title" required>
        </label>
        <label>Content
            <textarea name="body"></textarea>
        </label>
        <label>File (optional)
            <input type="file" name="file">
        </label>
        <div class="actions">
            <button type="submit">Add</button>
            <a href="/courses/view.php?id=<?= (int) $course['id'] ?>" role="button" class="secondary">Cancel</a>
        </div>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
