<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/profile/doedit.php';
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
    <h1>edit profile</h1>
    <form method="post" action="edit.php">
        <label>Name <input type="text" name="name" required></label>
        <label>Bio <textarea name="bio"></textarea></label>
        <button type="submit">Save</button>
    </form>
</body>
</html>
