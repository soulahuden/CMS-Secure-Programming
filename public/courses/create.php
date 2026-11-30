<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/courses/docreate.php';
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
    <h1>create course</h1>
    <form method="post" action="create.php">
        <label>Title <input type="text" name="title" required></label>
        <label>Description <textarea name="description"></textarea></label>
        <button type="submit">Create</button>
    </form>
</body>
</html>
