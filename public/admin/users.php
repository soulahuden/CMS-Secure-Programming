<?php
$page_title = 'Users';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-head">
    <h1>Users</h1>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="4" class="empty">No users yet.</td>
            </tr>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
