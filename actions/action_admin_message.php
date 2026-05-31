<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn() || !$session->isAdmin())
    die(header('Location: ../pages/index.php'));

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/contactmessage.class.php');

  $messageId = (int) ($_POST['message_id'] ?? 0);
  $status    = $_POST['status'] ?? '';

  if (!$messageId || !in_array($status, ['unread', 'read', 'replied'])) {
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/admin_messages.php');
    exit;
  }

  $db = getDatabaseConnection();
  ContactMessage::updateStatus($db, $messageId, $status, null);

  $session->addMessage('success', 'Message updated.');
  header('Location: ../pages/admin_messages.php');
  exit;
?>
