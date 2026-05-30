<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn()) {
    $session->addMessage('error', 'You must be logged in to enroll.');
    die(header('Location: ../pages/login.php'));
  }

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');
  require_once(__DIR__ . '/../database/enrollment.class.php');

  $db      = getDatabaseConnection();
  $classId = (int) ($_POST['class_id'] ?? 0);

  if ($classId <= 0)
    die(header('Location: ../pages/schedule.php'));

  $class = FitnessClass::getClass($db, $classId);

  if (!$class) {
    $session->addMessage('error', 'Class not found.');
    die(header('Location: ../pages/schedule.php'));
  }

  if (!$class->hasSpace()) {
    $session->addMessage('error', 'That class is full.');
    die(header('Location: ../pages/schedule.php'));
  }

  if (Enrollment::isEnrolled($db, $session->getId(), $classId)) {
    $session->addMessage('error', 'You are already enrolled in this class.');
    die(header('Location: ../pages/schedule.php'));
  }

  if (Enrollment::enroll($db, $session->getId(), $classId))
    $session->addMessage('success', 'Enrolled in ' . $class->name . '!');
  else
    $session->addMessage('error', 'Could not enroll. Please try again.');

  header('Location: ../pages/schedule.php');
?>
