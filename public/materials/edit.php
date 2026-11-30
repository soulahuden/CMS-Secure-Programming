<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/materials/doedit.php';
}

$page_title = 'Edit material';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Edit material</h1>
    <form method="post" action="edit.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="">
        <label>Title
            <input type="text" name="title" required>
        </label>
        <label>Body
            <textarea name="body"></textarea>
        </label>
        <label>Replace file
            <input type="file" name="file">
        </label>
        <div class="actions">
            <button type="submit">Save</button>
            <a href="view.php" role="button" class="secondary">Cancel</a>
        </div>
    </form>
    <form method="post" action="delete.php">
        <input type="hidden" name="id" value="">
        <button type="submit" class="danger">Delete material</button>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
