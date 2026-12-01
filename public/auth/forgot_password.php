<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/auth/doforgot_password.php';
}

$page_title = 'Forgot password';
$layout = 'auth';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Forgot password</h1>
    <p class="muted">Enter your email and we will send a reset link.</p>
    <form method="post" action="forgot_password.php">
        <?= csrf_field() ?>
        <label>Email
            <input type="email" name="email" required>
        </label>
        <button type="submit">Send reset link</button>
    </form>
    <p><a href="login.php">Back to login</a></p>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
