<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn())
    die(header('Location: ../pages/login.php'));

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/user.class.php');

  $db   = getDatabaseConnection();
  $user = User::getUser($db, $session->getId());

  if (!$user)
    die(header('Location: ../pages/login.php'));

  $name     = trim($_POST['name']     ?? '');
  $username = trim($_POST['username'] ?? '');

  if ($name === '' || $username === '') {
    $session->addMessage('error', 'Name and username cannot be empty.');
    die(header('Location: ../pages/profile.php'));
  }

  if (strtolower($username) !== strtolower($user->username) && User::usernameExists($db, $username)) {
    $session->addMessage('error', 'That username is already taken.');
    die(header('Location: ../pages/profile.php'));
  }

  if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    $mime    = mime_content_type($_FILES['photo']['tmp_name']);

    if (!in_array($mime, $allowed, true)) {
      $session->addMessage('error', 'Photo must be a JPEG, PNG or WebP image.');
      die(header('Location: ../pages/profile.php'));
    }

    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $dir = __DIR__ . '/../imgs/users/';

    if (!is_dir($dir))
      mkdir($dir, 0755, true);

    $filename    = 'user_' . $user->id . '.' . $ext;
    move_uploaded_file($_FILES['photo']['tmp_name'], $dir . $filename);
    $user->photo = '../imgs/users/' . $filename;
  }

  $user->name     = $name;
  $user->username = $username;
  $user->save($db);

  $session->setName($name);
  $session->addMessage('success', 'Profile updated.');
  header('Location: ../pages/profile.php');
?>
