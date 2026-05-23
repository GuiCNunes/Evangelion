<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/user.class.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/trainers.tpl.php');

  $db = getDatabaseConnection();

  $activeSpec = isset($_GET['specialization']) ? trim($_GET['specialization']) : '';

  $allTrainers = User::getTrainers($db);

  $specializations = [];
  $classCounts     = [];
  foreach ($allTrainers as $trainer) {
    $classes = FitnessClass::getClasses($db, null, $trainer->id);
    $classCounts[$trainer->id] = count($classes);
    foreach ($classes as $class)
      $specializations[$class->type] = true;
  }
  $specializations = array_keys($specializations);
  sort($specializations);

  $trainers = $activeSpec !== ''
    ? array_filter($allTrainers, fn($t) => !empty(FitnessClass::getClasses($db, $activeSpec, $t->id)))
    : $allTrainers;

  drawHeader($session, 'trainers');
  drawTrainers($trainers, $specializations, $activeSpec, $classCounts);
  drawFooter();
?>


