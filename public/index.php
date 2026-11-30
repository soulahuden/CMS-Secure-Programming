<?php
session_start();

if ($_SESSION['loggedin'] != true) {
    header('Location: /auth/login.php');
    exit;
}

$page_title = 'Home';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
    <hgroup>
        <h1>Home</h1>
        <p>You are logged in as <?= htmlspecialchars($_SESSION['name']) ?>.</p>
    </hgroup>
    <a href="/dashboard.php" role="button">Go to dashboard</a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
