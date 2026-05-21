<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/user.class.php');

  $name     = trim($_POST['name']);
  $username = trim($_POST['username']);
  $email    = trim($_POST['email']);
  $password = $_POST['password'];
  $confirm  = $_POST['confirm_password'];

  if ($password !== $confirm) {
    $session->addMessage('error', 'Passwords do not match.');
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
  }

  $db = getDatabaseConnection();

  if (User::emailExists($db, $email)) {
    $session->addMessage('error', 'That email is already registered.');
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
  }

  if (User::usernameExists($db, $username)) {
    $session->addMessage('error', 'That username is already taken.');
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
  }

  if (User::register($db, $username, $email, $name, $password)) {
    $session->addMessage('success', 'Account created! You can now log in.');
    header('Location: ../pages/login.php');
  } else {
    $session->addMessage('error', 'Registration failed. Please try again.');
    header('Location: ' . $_SERVER['HTTP_REFERER']);
  }
?>
