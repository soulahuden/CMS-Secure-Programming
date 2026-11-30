<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/materials/docreate.php';
}

$page_title = 'Create material';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Create material</h1>
    <form method="post" action="create.php" enctype="multipart/form-data">
        <label>Title
            <input type="text" name="title" required>
        </label>
        <label>Body
            <textarea name="body"></textarea>
        </label>
        <label>File
            <input type="file" name="file">
        </label>
        <div class="actions">
            <button type="submit">Create</button>
            <a href="/courses/index.php" role="button" class="secondary">Cancel</a>
        </div>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
