<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn())
    die(header('Location: ../pages/login.php'));

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/enrollment.class.php');

  $db      = getDatabaseConnection();
  $classId = (int) ($_POST['class_id'] ?? 0);

  if ($classId > 0) {
    Enrollment::cancel($db, $session->getId(), $classId);
    $session->addMessage('success', 'Enrollment cancelled.');
  }

  header('Location: ../pages/schedule.php');
?>
