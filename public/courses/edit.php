<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/courses/doedit.php';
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
    <h1>edit course</h1>
    <form method="post" action="edit.php">
        <input type="hidden" name="id" value="">
        <label>Title <input type="text" name="title" required></label>
        <label>Description <textarea name="description"></textarea></label>
        <button type="submit">Save</button>
    </form>
</body>
</html>
