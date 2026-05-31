<?php
session_start();

// CSRF protection check
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || 
    $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF token validation failed. <a href="login.php">Back</a>');
}

$db = new PDO('sqlite:database.sqlite');
$stmt = $db->prepare('SELECT * FROM users WHERE username = ? AND password = ?');
$stmt->execute([$_POST['username'], $_POST['password']]);
$user = $stmt->fetch();

if ($user) {
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    
    // Generate a new CSRF token after login
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    
    header('Location: index.php');
} else {
    echo "Invalid login. <a href='login.php'>Try again</a>";
}