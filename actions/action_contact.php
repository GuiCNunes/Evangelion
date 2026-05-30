<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  $session->validateCsrf($_POST['csrf'] ?? '');

  $session->addMessage('success', 'Your message has been received. We\'ll get back to you soon!');
  header('Location: ../pages/contact.php');
  exit;
?>
