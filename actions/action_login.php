<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/user.class.php');

  $session->validateCsrf($_POST['csrf'] ?? '');

  $db   = getDatabaseConnection();
  $user = User::getUserWithPassword($db, $_POST['email'], $_POST['password']);

  if ($user) {
    $session->setId($user->id);
    $session->setName($user->name);
    $session->setRole($user->role);
    $session->addMessage('success', 'Welcome back, ' . $user->name . '!');
    header('Location: ../pages/index.php');
  } else {
    $session->addMessage('error', 'Invalid email or password.');
    header('Location: ' . $_SERVER['HTTP_REFERER']);
  }
?>
