<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/equipment.class.php');

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/equipment.tpl.php');

  $db = getDatabaseConnection();

  $activeType = isset($_GET['type']) ? trim($_GET['type']) : '';

  $allEquipment = Equipment::getAll($db);

  $types = array();
  foreach ($allEquipment as $item)
    if (!in_array($item->type, $types))
      $types[] = $item->type;
  sort($types);

  $equipment = $activeType !== ''
    ? array_values(array_filter($allEquipment, fn($e) => $e->type === $activeType))
    : $allEquipment;

  drawHeader($session, 'equipment');
  drawEquipment($equipment, $types, $activeType);
  drawFooter();
?>
