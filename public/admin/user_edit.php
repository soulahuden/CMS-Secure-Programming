<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/admin/douser_edit.php';
}

$page_title = 'Edit user';
require_once __DIR__ . '/../../includes/header.php';
?>

<article class="narrow">
    <h1>Edit user</h1>
    <form method="post" action="user_edit.php">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="">
        <label>Name
            <input type="text" name="name" required>
        </label>
        <label>Email
            <input type="email" name="email" required>
        </label>
        <label>Role
            <select name="role">
                <option value="student">student</option>
                <option value="lecturer">lecturer</option>
                <option value="admin">admin</option>
            </select>
        </label>
        <div class="actions">
            <button type="submit">Save</button>
            <a href="users.php" role="button" class="secondary">Cancel</a>
        </div>
    </form>
    <form method="post" action="user_delete.php">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="">
        <button type="submit" class="danger">Delete user</button>
    </form>
</article>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
