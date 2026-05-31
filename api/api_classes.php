<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');

  $db = getDatabaseConnection();

  $type      = $_GET['type']    ?? null;
  $trainer   = isset($_GET['trainer']) ? (int) $_GET['trainer'] : null;
  $day       = $_GET['day']     ?? null;

  $classes = FitnessClass::getClasses($db, $type, $trainer, $day);

  echo json_encode($classes);
?>
