<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn() || !$session->isTrainer())
    die(header('Location: ../pages/login.php'));

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/user.class.php');

  $db   = getDatabaseConnection();
  $user = User::getUser($db, $session->getId());

  if (!$user)
    die(header('Location: ../pages/login.php'));

  $user->bio            = trim($_POST['bio']            ?? '');
  $user->specialization = trim($_POST['specialization'] ?? '');
  $user->certifications = trim($_POST['certifications'] ?? '');
  $user->save($db);

  $session->addMessage('success', 'Trainer info updated.');
  header('Location: ../pages/profile.php');
?>
