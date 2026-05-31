<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Generate CSRF token if it doesn't exist
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css"><title>Change Email</title></head>
<body>
    <p>Current email: <?= htmlentities($_SESSION['email']) ?></p>
    <form action="action_change_email.php" method="post">
        New email: <input name="email" type="email" required><br>
        <!-- CSRF protection token -->
        <input type="hidden" name="csrf_token" value="<?= htmlentities($_SESSION['csrf_token']) ?>">
        <button type="submit">Change</button>
    </form>
    <p><a href="index.php">Back</a></p>
</body>
</html>