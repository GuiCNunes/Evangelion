<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn()) {
    header('Location: login.php');
    exit;
  }

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/user.class.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/profile.tpl.php');
  require_once(__DIR__ . '/../templates/plans.tpl.php');

  $db   = getDatabaseConnection();
  $user = User::getUser($db, $session->getId());

  if (!$user) {
    $session->logout();
    header('Location: login.php');
    exit;
  }

  $trainerClasses = $user->isTrainer()
    ? FitnessClass::getClasses($db, null, $user->id)
    : [];

  drawHeader($session, 'profile');
  drawProfile($user, $trainerClasses, $session);
  drawFooter();
?>
