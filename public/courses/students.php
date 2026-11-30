<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/queries/courses.php';
require_once __DIR__ . '/../../includes/queries/enrollments.php';

require_role('lecturer');

$id = (int) ($_GET['id'] ?? 0);
$course = course_find_by_id($id);

if (!$course) {
    header('Location: /errors/404.php');
    exit;
}

if ($course['lecturer_id'] != $_SESSION['id']) {
    header('Location: /errors/403.php');
    exit;
}

$students = enrollment_list_by_course($id);

$page_title = 'Students';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <hgroup>
        <h1>Students</h1>
        <p class="muted">Enrolled in <?= htmlspecialchars($course['title']) ?></p>
    </hgroup>
    <a href="view.php?id=<?= (int) $course['id'] ?>" role="button" class="secondary">Back to course</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$students): ?>
                <tr>
                    <td colspan="2" class="empty">No students enrolled.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= htmlspecialchars($student['name']) ?></td>
                        <td><?= htmlspecialchars($student['email']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>