<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/queries/users.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/profile/doedit.php';
}

$user = user_find_by_id($_SESSION['id']);

if (!$user) {
    header('Location: /auth/login.php');
    exit;
}

$profile_error = $_GET['error'] ?? '';

$page_title = 'Edit profile';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Edit profile</h1>
    <?php if ($profile_error !== ''): ?>
        <p class="flash flash-error"><?= htmlspecialchars($profile_error) ?></p>
    <?php endif; ?>
    <form method="post" action="edit.php">
        <?= csrf_field() ?>
        <label>Name
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" minlength="2" maxlength="100" required>
        </label>
        <label>Bio
            <textarea name="bio" maxlength="500"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
        </label>
        <div class="actions">
            <button type="submit">Save</button>
            <a href="index.php" role="button" class="secondary">Cancel</a>
        </div>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
