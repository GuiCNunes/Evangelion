<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn())
    die(header('Location: ../pages/login.php'));

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/user.class.php');

  $db      = getDatabaseConnection();
  $current = $_POST['current_password'] ?? '';
  $new     = $_POST['new_password']     ?? '';
  $confirm = $_POST['confirm_password'] ?? '';

  if ($new !== $confirm) {
    $session->addMessage('error', 'Passwords do not match.');
    die(header('Location: ../pages/profile.php'));
  }

  if (strlen($new) < 8) {
    $session->addMessage('error', 'New password must be at least 8 characters.');
    die(header('Location: ../pages/profile.php'));
  }

  $user = User::getUser($db, $session->getId());

  if (!$user)
    die(header('Location: ../pages/login.php'));

  if (!User::getUserWithPassword($db, $user->email, $current)) {
    $session->addMessage('error', 'Current password is incorrect.');
    die(header('Location: ../pages/profile.php'));
  }

  $user->updatePassword($db, $new);
  $session->addMessage('success', 'Password updated.');
  header('Location: ../pages/profile.php');
?>
