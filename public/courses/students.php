<?php
$page_title = 'Students';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <hgroup>
        <h1>Students</h1>
        <p class="muted">Enrolled in this course.</p>
    </hgroup>
    <a href="view.php" role="button" class="secondary">Back to course</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="3" class="empty">No students enrolled.</td>
            </tr>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
