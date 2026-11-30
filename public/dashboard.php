<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/queries/courses.php';
require_once __DIR__ . '/../includes/queries/enrollments.php';

require_login();

$role = $_SESSION['role'] ?? '';
$my_courses = [];

if ($role === 'lecturer') {
    $my_courses = course_list_by_lecturer($_SESSION['id']);
} elseif ($role === 'student') {
    $my_courses = enrollment_list_by_student($_SESSION['id']);
}

$page_title = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
    <hgroup>
        <h1>Dashboard</h1>
        <p>
            <?= htmlspecialchars($_SESSION['name']) ?>
            · <?= htmlspecialchars($_SESSION['email']) ?>
            · <?= htmlspecialchars($_SESSION['role']) ?>
        </p>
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

<?php if ($role === 'student' || $role === 'lecturer'): ?>
<div class="page-head">
    <h2><?= $role === 'lecturer' ? 'My courses' : 'My enrolled courses' ?></h2>
</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$my_courses): ?>
            <tr>
                <td colspan="2" class="empty"><?= $role === 'lecturer' ? 'You have no courses yet.' : 'You are not enrolled in any course yet.' ?></td>
            </tr>
            <?php else: ?>
                <?php foreach ($my_courses as $course): ?>
                <tr>
                    <td><?= htmlspecialchars($course['title']) ?></td>
                    <td><a href="/courses/view.php?id=<?= (int) $course['id'] ?>">View</a></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
