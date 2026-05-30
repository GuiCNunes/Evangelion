<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn() || !$session->isAdmin())
    die(header('Location: ../pages/index.php'));

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');
  require_once(__DIR__ . '/../database/user.class.php');

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/admin_classes.tpl.php');

  $db        = getDatabaseConnection();
  $classes   = FitnessClass::getClasses($db);
  $trainers  = User::getTrainers($db);
  $editClass = null;

  if (isset($_GET['edit']))
    $editClass = FitnessClass::getClass($db, (int) $_GET['edit']);

  drawHeader($session, 'admin');
  drawAdminClasses($classes, $trainers, $editClass, $session);
  drawFooter();
?>
