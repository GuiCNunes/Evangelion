<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn())
    die(header('Location: ../pages/login.php'));

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');

  $plan = $_POST['plan'] ?? '';

  if (!in_array($plan, array('basic', 'intermediate', 'premium')))
    die(header('Location: ../pages/plans.php'));

  $db = getDatabaseConnection();
  $stmt = $db->prepare('UPDATE User SET Plan = ? WHERE UserId = ?');
  $stmt->execute(array($plan, $session->getId()));

  $session->addMessage('success', 'Plan updated!');
  header('Location: ../pages/plans.php');
?>
