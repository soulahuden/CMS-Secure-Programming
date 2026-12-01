<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/queries/users.php';

require_login();

$user = user_find_by_id($_SESSION['id']);

if (!$user) {
    header('Location: /auth/logout.php');
    exit;
}

$profile_success = $_GET['success'] ?? '';

$page_title = 'Profile';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if ($profile_success !== ''): ?>
    <p class="flash flash-success"><?= htmlspecialchars($profile_success) ?></p>
<?php endif; ?>

<div class="profile-head">
    <img class="avatar" src="<?= $user['avatar_path'] ? '/profile/avatar.php' : '/assets/img/default-avatar.png' ?>" alt="" width="96" height="96">
    <div>
        <h2><?= htmlspecialchars($user['name']) ?></h2>
        <p><span class="badge badge-<?= htmlspecialchars($user['role']) ?>"><?= htmlspecialchars($user['role']) ?></span></p>
        <p class="muted"><?= htmlspecialchars($user['email']) ?></p>
        <?php if ($user['bio']): ?>
            <p><?= nl2br(htmlspecialchars($user['bio'])) ?></p>
        <?php else: ?>
            <p class="muted">No bio yet.</p>
        <?php endif; ?>
        <div class="actions">
            <a href="edit.php" role="button">Edit profile</a>
            <a href="photo.php" role="button" class="secondary">Change photo</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
