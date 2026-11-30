<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
    <hgroup>
        <h1>Dashboard</h1>
        <p>Course Management System</p>
    </hgroup>
</div>

<div class="stats">
    <article>
        <strong>—</strong>
        <span class="muted">Courses</span>
    </article>
    <article>
        <strong>—</strong>
        <span class="muted">Materials</span>
    </article>
    <article>
        <strong>—</strong>
        <span class="muted">Students</span>
    </article>
</div>

<div class="cards">
    <article>
        <h2>Courses</h2>
        <p>View and manage courses.</p>
        <footer><a href="/courses/index.php" role="button">Open</a></footer>
    </article>
    <article>
        <h2>Profile</h2>
        <p>Update your name, bio, and photo.</p>
        <footer><a href="/profile/index.php" role="button" class="secondary">Open</a></footer>
    </article>
    <article>
        <h2>Users</h2>
        <p>Admin view of accounts and roles.</p>
        <footer><a href="/admin/users.php" role="button" class="secondary">Open</a></footer>
    </article>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
