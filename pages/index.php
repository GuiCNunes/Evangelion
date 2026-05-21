<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/user.class.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');

  $db = getDatabaseConnection();

  $today   = date('l');
  $classes = FitnessClass::getClasses($db, null, null, $today);

  $stmt = $db->prepare('SELECT COUNT(*) FROM User WHERE Role = ?');
  $stmt->execute(['member']);
  $memberCount = (int) $stmt->fetchColumn();

  $trainerCount = count(User::getTrainers($db));

  require_once(__DIR__ . '/../templates/main.tpl.php');
  drawHeader($session, 'home');
  drawHero($classes, $memberCount, $trainerCount);
  drawFooter();
?>
