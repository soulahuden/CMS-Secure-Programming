<?php
require_once __DIR__ . '/../../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/auth/dologin.php';
}

$login_error = $_GET['error'] ?? '';

$page_title = 'Login';
$layout = 'auth';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Login</h1>
    <?php if ($login_error !== ''): ?>
        <p class="flash flash-error"><?= htmlspecialchars($login_error) ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <?= csrf_field() ?>
        <label>Email
            <input type="email" name="email" required>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button type="submit">Login</button>
    </form>
    <p><a href="forgot_password.php">Forgot password?</a></p>
    <p>No account? <a href="register.php">Register</a></p>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
