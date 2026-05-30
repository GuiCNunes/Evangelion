<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn()) {
    $session->addMessage('error', 'You must be logged in to leave a review.');
    die(header('Location: ../pages/login.php'));
  }

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/review.class.php');
  require_once(__DIR__ . '/../database/enrollment.class.php');

  $db       = getDatabaseConnection();
  $memberId = $session->getId();
  $classId  = (int) ($_POST['class_id'] ?? 0);
  $rating   = (int) ($_POST['rating']   ?? 0);
  $comment  = trim($_POST['comment'] ?? '');

  if ($classId <= 0 || $rating < 1 || $rating > 5) {
    $session->addMessage('error', 'Invalid submission. Please fill in all required fields.');
    die(header('Location: ' . $_SERVER['HTTP_REFERER']));
  }

  if (!Enrollment::isEnrolled($db, $memberId, $classId)) {
    $session->addMessage('error', 'You can only review classes you are enrolled in.');
    die(header('Location: ' . $_SERVER['HTTP_REFERER']));
  }

  if (Review::hasReviewed($db, $memberId, $classId)) {
    $session->addMessage('error', 'You have already reviewed this class.');
    die(header('Location: ' . $_SERVER['HTTP_REFERER']));
  }

  if (Review::submit($db, $memberId, $classId, $rating, $comment !== '' ? $comment : null)) {
    $session->addMessage('success', 'Your review has been submitted. Thank you!');
  } else {
    $session->addMessage('error', 'Something went wrong. Please try again.');
  }

  header('Location: ../pages/reviews.php');
?>
