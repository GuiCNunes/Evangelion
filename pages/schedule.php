<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');
  require_once(__DIR__ . '/../database/enrollment.class.php');

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/schedule.tpl.php');

  $db = getDatabaseConnection();

  $activeDay = isset($_GET['day']) ? trim($_GET['day']) : '';
  $classes   = FitnessClass::getClasses($db, null, null, $activeDay !== '' ? $activeDay : null);

  $enrolledIds = array();
  if ($session->isLoggedIn()) {
    $enrollments = Enrollment::getMemberEnrollments($db, $session->getId());
    foreach ($enrollments as $e)
      $enrolledIds[$e->classId] = true;
  }

  drawHeader($session, 'schedule');
  drawSchedule($classes, $enrolledIds, $activeDay, $session);
  drawFooter();
?>
