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

  $activeDay     = trim($_GET['day']     ?? '');
  $activeType    = trim($_GET['type']    ?? '');
  $activeTrainer = (int) ($_GET['trainer'] ?? 0);

  $allClasses  = FitnessClass::getClasses($db);
  $types       = [];
  $trainersMap = [];
  foreach ($allClasses as $c) {
    $types[$c->type] = true;
    if ($c->trainerId) $trainersMap[$c->trainerId] = $c->trainerName;
  }
  $types = array_keys($types);
  sort($types);
  asort($trainersMap);

  $classes = FitnessClass::getClasses(
    $db,
    $activeType    ?: null,
    $activeTrainer > 0 ? $activeTrainer : null,
    $activeDay     ?: null
  );

  $enrolledIds = array();
  if ($session->isLoggedIn()) {
    $enrollments = Enrollment::getMemberEnrollments($db, $session->getId());
    foreach ($enrollments as $e)
      $enrolledIds[$e->classId] = true;
  }

  drawHeader($session, 'schedule');
  drawSchedule($classes, $enrolledIds, $activeDay, $activeType, $activeTrainer, $types, $trainersMap, $session);
  drawFooter();
?>
