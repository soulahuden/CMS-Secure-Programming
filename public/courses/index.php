<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/queries/courses.php';

$courses = course_list_all();

$page_title = 'Courses';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <h1>Courses</h1>
    <?php if (($_SESSION['role'] ?? '') === 'lecturer'): ?>
        <a href="create.php" role="button">New course</a>
    <?php endif; ?>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Lecturer</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$courses): ?>
            <tr>
                <td colspan="3" class="empty">No courses yet.</td>
            </tr>
            <?php else: ?>
                <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?= htmlspecialchars($course['title']) ?></td>
                    <td><?= htmlspecialchars($course['lecturer_name']) ?></td>
                    <td><a href="view.php?id=<?= (int) $course['id'] ?>">View</a></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
