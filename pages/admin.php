<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn() || !$session->isAdmin())
    die(header('Location: ../pages/index.php'));

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/user.class.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');
  require_once(__DIR__ . '/../database/equipment.class.php');

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/admin.tpl.php');

  $db = getDatabaseConnection();

  $memberCount  = User::countByRole($db, 'member');
  $trainerCount = User::countByRole($db, 'trainer');
  $classCount   = count(FitnessClass::getClasses($db));
  $equipCount   = count(Equipment::getAll($db));

  drawHeader($session, 'admin');
  drawAdmin($memberCount, $trainerCount, $classCount, $equipCount, $session);
  drawFooter();
?>
