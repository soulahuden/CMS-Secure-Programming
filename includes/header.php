<?php
$page_title = $page_title ?? '';
$layout = $layout ?? 'app';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title !== '' ? htmlspecialchars($page_title) . ' | ' : '' ?>Kuli Ah!</title>
    <link rel="icon" type="image/png" href="/assets/img/logo.png">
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
                    Kuli Ah!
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
<?php if ($layout === 'auth'): ?>
    <p class="auth-logo"><img src="/assets/img/logo-full.png" alt="Kuli Ah!" width="240" height="101"></p>
<?php endif; ?>
