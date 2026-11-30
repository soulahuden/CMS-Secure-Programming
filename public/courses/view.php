<?php
$page_title = 'Course';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <hgroup>
        <h1>Course title</h1>
        <p class="muted">Description will show here.</p>
    </hgroup>
    <div class="actions">
        <a href="edit.php" role="button" class="secondary">Edit</a>
        <a href="students.php" role="button" class="secondary">Students</a>
        <form method="post" action="enroll.php">
            <button type="submit">Enroll</button>
        </form>
    </div>
</div>

<h2>Materials</h2>
<p class="empty">No materials yet.</p>
<p><a href="/materials/create.php" role="button">Add material</a></p>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
