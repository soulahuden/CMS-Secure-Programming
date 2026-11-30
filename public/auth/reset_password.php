<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/auth/doreset_password.php';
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
    <h1>reset password</h1>
    <form method="post" action="reset_password.php">
        <input type="hidden" name="token" value="">
        <label>Password <input type="password" name="password" required></label>
        <button type="submit">Reset password</button>
    </form>
</body>
</html>
