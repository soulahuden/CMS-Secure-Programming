<?php
$page_title = $page_title ?? 'CMS';
$layout = $layout ?? 'app';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/css/pico.classless.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header>
    <nav>
        <ul>
            <li>
                <a class="brand" href="/dashboard.php">
                    <img src="/assets/img/logo.png" alt="" width="28" height="28">
                    CMS
                </a>
            </li>
        </ul>
        <ul>
            <?php if ($layout === 'auth'): ?>
                <li><a href="/auth/login.php">Login</a></li>
                <li><a href="/auth/register.php">Register</a></li>
            <?php else: ?>
                <li><a href="/dashboard.php">Dashboard</a></li>
                <li><a href="/courses/index.php">Courses</a></li>
                <li><a href="/profile/index.php">Profile</a></li>
                <li><a href="/admin/users.php">Users</a></li>
                <li><a href="/auth/logout.php">Logout</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main>
