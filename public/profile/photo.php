<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/queries/users.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/profile/dophoto.php';
}

$user = user_find_by_id($_SESSION['id']);

if (!$user) {
    header('Location: /auth/login.php');
    exit;
}

$photo_error = $_GET['error'] ?? '';

$page_title = 'Change photo';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Change photo</h1>
    <?php if ($photo_error !== ''): ?>
        <p class="flash flash-error"><?= htmlspecialchars($photo_error) ?></p>
    <?php endif; ?>
    <p><img class="avatar" src="<?= $user['avatar_path'] ? '/profile/avatar.php' : '/assets/img/default-avatar.png' ?>" alt="" width="96" height="96"></p>
    <form method="post" action="photo.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label>Photo (PNG or JPG, max 2 MB, 2000x2000 pixels)
            <input type="file" name="photo" accept=".png,.jpg,.jpeg" required>
        </label>
        <div class="actions">
            <button type="submit">Upload</button>
            <a href="index.php" role="button" class="secondary">Cancel</a>
        </div>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
