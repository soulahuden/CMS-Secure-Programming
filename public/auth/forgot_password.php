<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/auth/doforgot_password.php';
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
    <h1>forgot password</h1>
    <form method="post" action="forgot_password.php">
        <label>Email <input type="email" name="email" required></label>
        <button type="submit">Send reset link</button>
    </form>
</body>
</html>
