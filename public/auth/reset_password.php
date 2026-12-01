<?php
require_once __DIR__ . '/../../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/auth/doreset_password.php';
}

$reset_error = $_GET['error'] ?? '';

$page_title = 'Reset password';
$layout = 'auth';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Reset password</h1>
    <p class="muted">Answer your security questions to reset your password.</p>
    <?php if ($reset_error != ''): ?>
        <p class="flash flash-error"><?= htmlspecialchars($reset_error) ?></p>
    <?php endif; ?>
    <form method="post" action="reset_password.php">
        <?= csrf_field() ?>
        <label>Email
            <input type="email" name="email" required>
        </label>
        <label>What was your first pet's name?
            <input type="text" name="answer_1" required>
        </label>
        <label>What was the name of your first school?
            <input type="text" name="answer_2" required>
        </label>
        <label>What is your mother's maiden name?
            <input type="text" name="answer_3" required>
        </label>
        <label>New password
            <input type="password" name="password" required>
        </label>
        <button type="submit">Reset password</button>
    </form>
    <p><a href="login.php">Back to login</a></p>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
