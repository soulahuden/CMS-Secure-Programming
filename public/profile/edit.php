<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/profile/doedit.php';
}

$page_title = 'Edit profile';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Edit profile</h1>
    <form method="post" action="edit.php">
        <?= csrf_field() ?>
        <label>Name
            <input type="text" name="name" required>
        </label>
        <label>Bio
            <textarea name="bio"></textarea>
        </label>
        <div class="actions">
            <button type="submit">Save</button>
            <a href="index.php" role="button" class="secondary">Cancel</a>
        </div>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
