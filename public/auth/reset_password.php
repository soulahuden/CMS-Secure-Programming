<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/auth/doreset_password.php';
}

$page_title = 'Reset password';
$layout = 'auth';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Reset password</h1>
    <form method="post" action="reset_password.php">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="">
        <label>New password
            <input type="password" name="password" required>
        </label>
        <button type="submit">Reset password</button>
    </form>
    <p><a href="login.php">Back to login</a></p>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
