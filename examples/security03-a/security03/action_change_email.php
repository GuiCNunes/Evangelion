<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// CSRF protection check
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || 
    $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF token validation failed. <a href="change_email.php">Back</a>');
}

// Process email change
$db = new PDO('sqlite:database.sqlite');
$stmt = $db->prepare('UPDATE users SET email = ? WHERE username = ?');
$stmt->execute([$_POST['email'], $_SESSION['username']]);
$_SESSION['email'] = $_POST['email'];

// Regenerate CSRF token after form submission (optional but recommended)
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

echo "Email changed successfully. <a href='index.php'>Back</a>";