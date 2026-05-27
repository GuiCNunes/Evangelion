<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn() || !$session->isAdmin())
    die(header('Location: ../pages/index.php'));

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/user.class.php');

  $db     = getDatabaseConnection();
  $action = $_POST['_action'] ?? '';

  if ($action === 'create') {
    $name     = trim($_POST['name']     ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';
    $role     = $_POST['role']          ?? 'member';

    if (!in_array($role, array('member', 'trainer', 'admin'), true))
      $role = 'member';

    if (!$name || !$username || !$email || !$password) {
      $session->addMessage('error', 'All fields are required.');
    } elseif (User::emailExists($db, $email)) {
      $session->addMessage('error', 'Email already in use.');
    } elseif (User::usernameExists($db, $username)) {
      $session->addMessage('error', 'Username already taken.');
    } else {
      User::createWithRole($db, $username, $email, $name, $password, $role);
      $session->addMessage('success', 'User created.');
    }

  } elseif ($action === 'role') {
    $userId = (int) ($_POST['user_id'] ?? 0);
    $role   = $_POST['role']           ?? '';

    if ($userId > 0 && in_array($role, array('member', 'trainer', 'admin'), true)) {
      User::updateRole($db, $userId, $role);
      $session->addMessage('success', 'Role updated.');
    } else {
      $session->addMessage('error', 'Invalid request.');
    }

  } elseif ($action === 'delete') {
    $userId = (int) ($_POST['user_id'] ?? 0);

    if ($userId <= 0) {
      $session->addMessage('error', 'Invalid user.');
    } elseif ($userId === $session->getId()) {
      $session->addMessage('error', 'You cannot delete your own account.');
    } else {
      User::delete($db, $userId);
      $session->addMessage('success', 'User deleted.');
    }
  }

  header('Location: ../pages/admin_users.php');
?>
