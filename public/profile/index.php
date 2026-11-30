<?php
$page_title = 'Profile';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="profile-head">
    <img class="avatar" src="/assets/img/default-avatar.png" alt="" width="96" height="96">
    <div>
        <h2>Your name</h2>
        <p><span class="badge badge-student">student</span></p>
        <p class="muted">Bio will show here.</p>
        <div class="actions">
            <a href="edit.php" role="button">Edit profile</a>
            <a href="photo.php" role="button" class="secondary">Change photo</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
