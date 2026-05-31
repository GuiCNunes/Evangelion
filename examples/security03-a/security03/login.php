<?php
session_start();
// Generate CSRF token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css"><title>Login</title></head>
<body>
    <form action="action_login.php" method="post">
        Username: <input name="username" required><br>
        Password: <input name="password" type="password" required><br>
        <!-- CSRF protection token -->
        <input type="hidden" name="csrf_token" value="<?= htmlentities($_SESSION['csrf_token']) ?>">
        <button type="submit">Login</button>
    </form>
</body>
</html>