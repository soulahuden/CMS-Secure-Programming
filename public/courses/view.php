<?php
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/queries/courses.php';
require_once __DIR__ . '/../../includes/queries/enrollments.php';
require_once __DIR__ . '/../../includes/queries/materials.php';

require_login();

$id = (int) ($_GET['id'] ?? 0);
$course = course_find_by_id($id);

if (!$course) {
    header('Location: /errors/404.php');
    exit;
}

$is_owner = ($_SESSION['role'] ?? '') === 'lecturer' && $course['lecturer_id'] == $_SESSION['id'];
$is_student = ($_SESSION['role'] ?? '') === 'student';
$is_enrolled = $is_student && enrollment_exists($_SESSION['id'], $id);
$can_see_materials = $is_owner || $is_enrolled;
$materials = $can_see_materials ? material_list_by_course($id) : [];

$page_title = $course['title'];
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <div class="page-head">
        <h1><?= htmlspecialchars($course['title']) ?></h1>
        <?php if ($is_owner): ?>
            <a href="edit.php?id=<?= (int) $course['id'] ?>" role="button" class="secondary">Edit</a>
            <a href="students.php?id=<?= (int) $course['id'] ?>" role="button" class="secondary">Students</a>
        <?php endif; ?>
    </div>
    <p class="muted">Lecturer: <?= htmlspecialchars($course['lecturer_name']) ?></p>
    <p><?= nl2br(htmlspecialchars($course['description'] ?? '')) ?></p>

    <?php if ($is_student): ?>
        <?php if ($is_enrolled): ?>
            <p class="muted">You are enrolled in this course.</p>
            <form method="post" action="unenroll.php">
        <?= csrf_field() ?>
                <input type="hidden" name="course_id" value="<?= (int) $course['id'] ?>">
                <button type="submit" class="secondary">Unenroll</button>
            </form>
        <?php else: ?>
            <form method="post" action="enroll.php">
        <?= csrf_field() ?>
                <input type="hidden" name="course_id" value="<?= (int) $course['id'] ?>">
                <button type="submit">Enroll</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>

    <a href="index.php">Back to courses</a>
</article>

<?php if ($can_see_materials): ?>
<article class="narrow">
    <div class="page-head">
        <h2>Materials</h2>
        <?php if ($is_owner): ?>
            <a href="/materials/create.php?course_id=<?= (int) $course['id'] ?>" role="button">Add material</a>
        <?php endif; ?>
    </div>
    <?php if (!$materials): ?>
        <p class="empty">No materials yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($materials as $material): ?>
                <li><a href="/materials/view.php?id=<?= (int) $material['id'] ?>"><?= htmlspecialchars($material['title']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</article>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
