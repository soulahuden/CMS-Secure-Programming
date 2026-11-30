<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/courses/doedit.php';
}

$page_title = 'Edit course';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Edit course</h1>
    <form method="post" action="edit.php">
        <input type="hidden" name="id" value="">
        <label>Title
            <input type="text" name="title" required>
        </label>
        <label>Description
            <textarea name="description"></textarea>
        </label>
        <div class="actions">
            <button type="submit">Save</button>
            <a href="view.php" role="button" class="secondary">Cancel</a>
        </div>
    </form>
    <form method="post" action="delete.php">
        <input type="hidden" name="id" value="">
        <button type="submit" class="danger">Delete course</button>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
