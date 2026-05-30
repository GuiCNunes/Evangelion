<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn() || !$session->isAdmin())
    die(header('Location: ../pages/index.php'));

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');

  $db     = getDatabaseConnection();
  $action = $_POST['_action'] ?? '';

  header('Location: ../pages/admin_analytics.php');
?>
