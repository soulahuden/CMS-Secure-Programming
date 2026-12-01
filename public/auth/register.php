<?php
require_once __DIR__ . '/../../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once __DIR__ . '/../../includes/auth/doregister.php';
}

/*CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,                 -- from PHP password_hash() (bcrypt)
    role          ENUM('admin','lecturer','student') NOT NULL DEFAULT 'student',
    bio           TEXT NULL,
    avatar_path   VARCHAR(255) NULL,                     -- filename inside uploads/avatars/
    is_active     TINYINT(1) NOT NULL DEFAULT 1,         -- admin can deactivate an account
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

php session will store
name
email
role
*/

$register_error = $_GET['error'] ?? '';

$page_title = 'Register';
$layout = 'auth';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Register</h1>
    <?php if ($register_error != ''): ?>
        <p class="flash flash-error"><?= htmlspecialchars($register_error) ?></p>
    <?php endif; ?>
    <form method="post" action="register.php">
        <?= csrf_field() ?>
        <label>Name
            <input type="text" name="name" required>
        </label>
        <label>Email
            <input type="email" name="email" required>
        </label>
        <label>Password
            <input type="password" name="password" required>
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
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
