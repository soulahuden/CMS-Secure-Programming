<?php
$page_title = 'Change photo';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Change photo</h1>
    <p><img class="avatar" src="/assets/img/default-avatar.png" alt="" width="96" height="96"></p>
    <form method="post" action="photo.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label>Photo
            <input type="file" name="photo" accept="image/*" required>
        </label>
        <div class="actions">
            <button type="submit">Upload</button>
            <a href="index.php" role="button" class="secondary">Cancel</a>
        </div>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
