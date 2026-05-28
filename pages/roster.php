<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn())
    die(header('Location: login.php'));

  if (!$session->isTrainer() && !$session->isAdmin())
    die(header('Location: index.php'));

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');
  require_once(__DIR__ . '/../database/enrollment.class.php');

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/roster.tpl.php');

  $db = getDatabaseConnection();

  $classId = (int) ($_GET['class'] ?? 0);
  if ($classId <= 0)
    die(header('Location: profile.php'));

  $class = FitnessClass::getClass($db, $classId);
  if (!$class)
    die(header('Location: profile.php'));

  if ($session->isTrainer() && $class->trainerId !== $session->getId())
    die(header('Location: profile.php'));

  $roster = Enrollment::getClassRoster($db, $classId);

  drawHeader($session, '');
  drawRoster($class, $roster);
  drawFooter();
?>
