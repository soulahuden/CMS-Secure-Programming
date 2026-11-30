<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/admin/douser_edit.php';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>edit user</h1>
    <form method="post" action="user_edit.php">
        <input type="hidden" name="id" value="">
        <label>Name <input type="text" name="name" required></label>
        <label>Email <input type="email" name="email" required></label>
        <label>Role
            <select name="role">
                <option value="student">student</option>
                <option value="lecturer">lecturer</option>
                <option value="admin">admin</option>
            </select>
        </label>
        <button type="submit">Save</button>
    </form>
</body>
</html>
