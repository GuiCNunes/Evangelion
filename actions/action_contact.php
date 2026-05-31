<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/contactmessage.class.php');

  $name    = trim($_POST['name']    ?? '');
  $email   = trim($_POST['email']   ?? '');
  $subject = trim($_POST['subject'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if (!$name || !$email || !$subject || !$message) {
    $session->addMessage('error', 'Please fill in all fields.');
    header('Location: ../pages/contact.php');
    exit;
  }

  $db = getDatabaseConnection();
  ContactMessage::create($db, $name, $email, $subject, $message);

  $session->addMessage('success', 'Your message has been received. We\'ll get back to you soon!');
  header('Location: ../pages/contact.php');
  exit;
?>
