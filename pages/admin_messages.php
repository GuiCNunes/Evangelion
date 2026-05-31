<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn() || !$session->isAdmin())
    die(header('Location: ../pages/index.php'));

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/contactmessage.class.php');
  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/admin_messages.tpl.php');

  $db = getDatabaseConnection();
  $messages = ContactMessage::getAll($db);
  $unreadCount = count(array_filter($messages, fn($m) => $m->status === 'unread'));

  drawHeader($session, 'admin');
  drawAdminMessages($messages, $unreadCount, $session);
  drawFooter();
?>
