<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/equipment.class.php');

  $db = getDatabaseConnection();

  $type = $_GET['type'] ?? null;

  $equipment = Equipment::getAll($db);

  if ($type)
    $equipment = array_filter($equipment, fn($e) => $e->type === $type);

  echo json_encode(array_values($equipment));
?>
