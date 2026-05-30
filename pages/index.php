<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/user.class.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');

  require_once(__DIR__ . '/../templates/main.tpl.php');

  $db = getDatabaseConnection();

  $today   = date('l');
  $classes = FitnessClass::getClasses($db, null, null, $today);

  $stmt = $db->prepare('SELECT COUNT(*) FROM User WHERE Role = ?');
  $stmt->execute(array('member'));
  $memberCount = (int) $stmt->fetchColumn();

  $trainerCount = count(User::getTrainers($db));

  drawHeader($session, 'home');
  drawHero($classes, $memberCount, $trainerCount);
  drawFooter();
?>
