<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';

require_role('lecturer');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/courses/docreate.php';
}

$page_title = 'Create course';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Create course</h1>
    <form method="post" action="create.php">
        <?= csrf_field() ?>
        <label>Title
            <input type="text" name="title" required>
        </label>
        <label>Description
            <textarea name="description"></textarea>
        </label>
        <div class="actions">
            <button type="submit">Create</button>
            <a href="index.php" role="button" class="secondary">Cancel</a>
        </div>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
