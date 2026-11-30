<?php
$page_title = 'Courses';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <h1>Courses</h1>
    <a href="create.php" role="button">New course</a>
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
            <tr>
                <td colspan="3" class="empty">No courses yet.</td>
            </tr>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
